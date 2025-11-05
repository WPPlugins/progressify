<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\{Plugin, Frontend};
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class WebAppManifest {
    public function __construct() {
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
        add_action( 'parse_request', [$this, 'renderManifest'] );
        add_action( 'wp_head', [$this, 'renderMetaTagsInHeader'], 0 );
    }

    public function registerRoutes() {
        register_rest_route( Plugin::$pluginSlug, '/checkPwaAssets', [
            'methods'             => 'POST',
            'callback'            => [$this, 'checkPwaAssets'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
        register_rest_route( Plugin::$pluginSlug, '/savePwaAssets', [
            'methods'             => 'POST',
            'callback'            => [$this, 'savePwaAssets'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function checkPwaAssets() {
        $needsToGenerate = false;
        if ( (!file_exists( Plugin::$pluginUploadDir . 'pwa-icons/icon-rounded.png' ) || !file_exists( Plugin::$pluginUploadDir . 'scripts/serviceworker.js' )) && Plugin::getSetting( 'webAppManifest[appIdentity][appIcon]' ) !== '' && Plugin::getSetting( 'webAppManifest[appearance][backgroundColor]' ) !== '' ) {
            $needsToGenerate = true;
        }
        return new \WP_REST_Response([
            'status'          => 'success',
            'needsToGenerate' => $needsToGenerate,
        ], 200);
    }

    public function savePwaAssets( \WP_REST_Request $request ) {
        try {
            // Check nonce
            if ( !wp_verify_nonce( $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
                return new \WP_Error('invalid_nonce', 'Invalid nonce', [
                    'status' => 403,
                ]);
            }
            // Get uploaded files
            $files = $request->get_file_params();
            // Ensure upload directories exist
            $dirs = [Plugin::$pluginUploadDir . 'splash-screens/', Plugin::$pluginUploadDir . 'pwa-icons/', Plugin::$pluginUploadDir . 'qr-codes/'];
            foreach ( $dirs as $dir ) {
                if ( !file_exists( $dir ) ) {
                    wp_mkdir_p( $dir );
                }
            }
            // If we got icons this time, save them
            $iconPaths = [
                'rounded'  => Plugin::$pluginUploadDir . 'pwa-icons/icon-rounded.png',
                'maskable' => Plugin::$pluginUploadDir . 'pwa-icons/icon-maskable.png',
            ];
            // -- (a) Rounded Icon --
            if ( !empty( $files['roundedIcon']['tmp_name'] ) ) {
                $roundedContent = Plugin::getContent( $files['roundedIcon']['tmp_name'] );
                if ( $roundedContent === false ) {
                    throw new \Exception('Failed to read rounded icon temporary file');
                }
                Plugin::putContent( $iconPaths['rounded'], $roundedContent );
            }
            // -- (b) Maskable Icon --
            if ( !empty( $files['maskableIcon']['tmp_name'] ) ) {
                $maskableContent = Plugin::getContent( $files['maskableIcon']['tmp_name'] );
                if ( $maskableContent === false ) {
                    throw new \Exception('Failed to read maskable icon temporary file');
                }
                Plugin::putContent( $iconPaths['maskable'], $maskableContent );
                // Generate any maskable variants if present
                $this->processMaskableIconVariants( $iconPaths['maskable'] );
            }
            // Save splash screens if provided in this request
            if ( !empty( $files['splashScreens']['tmp_name'] ) && is_array( $files['splashScreens']['tmp_name'] ) ) {
                foreach ( $files['splashScreens']['tmp_name'] as $name => $tmpName ) {
                    if ( empty( $tmpName ) ) {
                        continue;
                    }
                    $orientation = ( substr( $name, -10 ) === '_landscape' ? 'landscape' : 'portrait' );
                    $deviceName = str_replace( ['_landscape', '_portrait'], '', $name );
                    $filename = sprintf( '%s-%s.png', $deviceName, $orientation );
                    $path = Plugin::$pluginUploadDir . 'splash-screens/' . $filename;
                    $splashContent = Plugin::getContent( $tmpName );
                    if ( $splashContent === false ) {
                        throw new \Exception("Failed to read splash screen temporary file for {$name}");
                    }
                    Plugin::putContent( $path, $splashContent );
                }
            }
            if ( !empty( $files['roundedIcon']['tmp_name'] ) ) {
                $roundedIconContent = Plugin::getContent( $iconPaths['rounded'] );
                if ( $roundedIconContent === false ) {
                    throw new \Exception('Failed to read rounded icon for QR code generation');
                }
                $installationQrCodeData = Plugin::generateQrCode( add_query_arg( 'performInstallation', 'true', Plugin::getHomeUrl() ), '160x160', $roundedIconContent );
                Plugin::putContent( Plugin::$pluginUploadDir . 'qr-codes/qr-pwa-installation.png', $installationQrCodeData );
            }
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'PWA assets saved successfully.',
            ], 200);
        } catch ( \Exception $e ) {
            return new \WP_Error('save_failed', $e->getMessage(), [
                'status' => 500,
            ]);
        }
    }

    private function processMaskableIconVariants( $sourcePath ) {
        if ( !file_exists( $sourcePath ) ) {
            throw new \Exception('Source maskable icon not found');
        }
        $editor = wp_get_image_editor( $sourcePath );
        if ( is_wp_error( $editor ) ) {
            throw new \Exception('Failed to create image editor for maskable icon');
        }
        // Define maskable icon sizes
        $sizes = [[
            'width'  => 192,
            'height' => 192,
            'crop'   => true,
        ], [
            'width'  => 180,
            'height' => 180,
            'crop'   => true,
        ], [
            'width'  => 512,
            'height' => 512,
            'crop'   => true,
        ]];
        // Generate variants
        $resized = $editor->multi_resize( $sizes );
        if ( is_wp_error( $resized ) ) {
            throw new \Exception('Failed to generate maskable icon variants');
        }
        return true;
    }

    public function renderManifest() {
        global $wp;
        global $wp_query;
        if ( !$wp_query->is_main_query() ) {
            return;
        }
        if ( isset( $wp->request ) && $wp->request === 'manifest.webmanifest' ) {
            $wp_query->set( 'manifest.webmanifest', 1 );
            nocache_headers();
            header( 'X-Robots-Tag: noindex, follow' );
            header( 'Content-Type: application/manifest+json; charset=utf-8' );
            $manifest = $this->buildManifestData();
            wp_send_json( $manifest, 200, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
            exit;
        }
    }

    public function buildManifestData() {
        $homeUrlParts = wp_parse_url( Plugin::getHomeUrl() );
        $scope = '/';
        if ( isset( $homeUrlParts['path'] ) ) {
            $scope = $homeUrlParts['path'];
        }
        // Defaults from saved settings
        $manifestName = trim( sanitize_text_field( Plugin::getSetting( 'webAppManifest[appIdentity][appName]' ) ) );
        $manifestShortName = trim( sanitize_text_field( substr( (string) Plugin::getSetting( 'webAppManifest[appIdentity][shortName]' ), 0, 30 ) ) );
        $manifestDescription = trim( sanitize_text_field( Plugin::getSetting( 'webAppManifest[appIdentity][description]' ) ) );
        $manifestStartUrlPath = trim( sanitize_text_field( (string) Plugin::getSetting( 'webAppManifest[displaySettings][startPagePath]' ) ) );
        $manifest = [
            'lang'             => ( get_bloginfo( 'language' ) ?: 'en-US' ),
            'id'               => hash( 'crc32', Plugin::getDomainFromUrl( Plugin::getHomeUrl() ) ),
            'dir'              => ( is_rtl() ? 'rtl' : 'ltr' ),
            'name'             => $manifestName,
            'scope'            => $scope,
            'start_url'        => add_query_arg( 'utm_source', 'pwa', ( $manifestStartUrlPath !== '' ? $manifestStartUrlPath : '/' ) ),
            'short_name'       => $manifestShortName,
            'description'      => $manifestDescription,
            'display'          => ( \DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? Plugin::getSetting( 'webAppManifest[displaySettings][displayMode]' ) : 'standalone' ),
            'orientation'      => ( \DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? Plugin::getSetting( 'webAppManifest[displaySettings][orientation]' ) : 'portrait' ),
            'theme_color'      => Plugin::getSetting( 'webAppManifest[appearance][themeColor]' ),
            'background_color' => Plugin::getSetting( 'webAppManifest[appearance][backgroundColor]' ),
        ];
        // Icons
        if ( wp_attachment_is_image( intval( Plugin::getSetting( 'webAppManifest[appIdentity][appIcon]' ) ) ) ) {
            $manifest['icons'][] = [
                'src'     => self::getPwaIconUrl( 'rounded' ),
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'any',
            ];
            $manifest['icons'][] = [
                'src'     => self::getPwaIconUrl( 'maskable', 180 ),
                'sizes'   => '180x180',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ];
            $manifest['icons'][] = [
                'src'     => self::getPwaIconUrl( 'maskable', 192 ),
                'sizes'   => '192x192',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ];
            $manifest['icons'][] = [
                'src'     => self::getPwaIconUrl( 'maskable' ),
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ];
        }
        return apply_filters( Plugin::$pluginSlug . '_manifest', $manifest );
    }

    public function renderMetaTagsInHeader() {
        Frontend::renderPartial( 'metaTags' );
    }

    public static function getManifestUrl( $encoded = true ) {
        $manifestUrl = Plugin::getHomeUrl( '/manifest.webmanifest', false );
        return ( $encoded ? wp_json_encode( $manifestUrl ) : $manifestUrl );
    }

    public static function getPwaIconUrl( $type = 'maskable', $size = '' ) {
        // Check if we have a valid app icon set
        if ( !wp_attachment_is_image( intval( Plugin::getSetting( 'webAppManifest[appIdentity][appIcon]' ) ) ) ) {
            return '';
        }
        // Construct the filename
        if ( $type === 'maskable' && $size !== '' ) {
            $filename = sprintf(
                'icon-%s-%sx%s.png',
                $type,
                $size,
                $size
            );
        } else {
            $filename = sprintf( 'icon-%s.png', $type );
        }
        // Build paths
        $iconPath = Plugin::$pluginUploadDir . 'pwa-icons/' . $filename;
        $iconUrl = Plugin::$pluginUploadUrl . 'pwa-icons/' . $filename;
        // Check if file exists and return URL
        return ( file_exists( $iconPath ) ? $iconUrl : '' );
    }

    public static function getSplashScreenUrl( $name ) {
        // Check if we have a valid app icon set (required for splash screens)
        if ( !wp_attachment_is_image( intval( Plugin::getSetting( 'webAppManifest[appIdentity][appIcon]' ) ) ) ) {
            return '';
        }
        // Parse device name and orientation from the provided name
        $orientation = ( substr( $name, -10 ) === '_landscape' ? 'landscape' : 'portrait' );
        $deviceName = str_replace( ['_landscape', '_portrait'], '', $name );
        // Construct the filename
        $filename = sprintf( '%s-%s.png', $deviceName, $orientation );
        // Build paths
        $splashScreenPath = Plugin::$pluginUploadDir . 'splash-screens/' . $filename;
        $splashScreenUrl = Plugin::$pluginUploadUrl . 'splash-screens/' . $filename;
        // Check if file exists and return URL
        return ( file_exists( $splashScreenPath ) ? $splashScreenUrl : '' );
    }

    public static function getInstallationQrCodeUrl() {
        // Check if we have a valid app icon set (required for splash screens)
        if ( !wp_attachment_is_image( intval( Plugin::getSetting( 'webAppManifest[appIdentity][appIcon]' ) ) ) ) {
            return '';
        }
        // Build paths
        $qrCodePath = Plugin::$pluginUploadDir . 'qr-codes/qr-pwa-installation.png';
        $qrCodeUrl = Plugin::$pluginUploadUrl . 'qr-codes/qr-pwa-installation.png';
        // Check if file exists and return URL with version hash
        return ( file_exists( $qrCodePath ) ? $qrCodeUrl : '' );
    }

}
