<?php

namespace DaftPlug\Progressify\Features\WebAppManifest;

use DaftPlug\Progressify\Helpers\Utils;
use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Common\{EccLevel, Mode, Version};
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class PwaAssets {
    public function __construct() {
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
    }

    public function registerRoutes() {
        register_rest_route( 'progressify/v1', '/pwa-assets/check', [
            'methods'             => 'POST',
            'callback'            => [$this, 'checkPwaAssets'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
        register_rest_route( 'progressify/v1', '/pwa-assets/save', [
            'methods'             => 'POST',
            'callback'            => [$this, 'savePwaAssets'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function checkPwaAssets() {
        $needsToGenerate = false;
        if ( (!file_exists( PROGRESSIFY_UPLOAD_DIR . 'pwa-icons/icon-rounded.png' ) || !file_exists( PROGRESSIFY_UPLOAD_DIR . 'scripts/serviceworker.js' )) && Utils::getSetting( 'appIcon' ) !== '' && Utils::getSetting( 'backgroundColor' ) !== '' ) {
            $needsToGenerate = true;
        }
        return new \WP_REST_Response([
            'status'          => 'success',
            'needsToGenerate' => $needsToGenerate,
        ], 200);
    }

    public function savePwaAssets( \WP_REST_Request $request ) {
        // Buffer any stray PHP output (notices/warnings) to prevent corrupting JSON response
        ob_start();
        try {
            // Check nonce
            if ( !wp_verify_nonce( $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
                ob_end_clean();
                return new \WP_Error('invalid_nonce', 'Invalid nonce', [
                    'status' => 403,
                ]);
            }
            // Get uploaded files
            $files = $request->get_file_params();
            // Ensure upload directories exist
            $dirs = [PROGRESSIFY_UPLOAD_DIR . 'splash-screens/', PROGRESSIFY_UPLOAD_DIR . 'pwa-icons/', PROGRESSIFY_UPLOAD_DIR . 'qr-codes/'];
            foreach ( $dirs as $dir ) {
                if ( !file_exists( $dir ) ) {
                    wp_mkdir_p( $dir );
                }
            }
            // If we got icons this time, save them
            $iconPaths = [
                'rounded'  => PROGRESSIFY_UPLOAD_DIR . 'pwa-icons/icon-rounded.png',
                'maskable' => PROGRESSIFY_UPLOAD_DIR . 'pwa-icons/icon-maskable.png',
            ];
            // -- (a) Rounded Icon --
            if ( !empty( $files['roundedIcon']['tmp_name'] ) ) {
                $roundedContent = Utils::getContent( $files['roundedIcon']['tmp_name'] );
                if ( $roundedContent === false ) {
                    throw new \Exception('Failed to read rounded icon temporary file');
                }
                Utils::putContent( $iconPaths['rounded'], $roundedContent );
            }
            // -- (b) Maskable Icon --
            if ( !empty( $files['maskableIcon']['tmp_name'] ) ) {
                $maskableContent = Utils::getContent( $files['maskableIcon']['tmp_name'] );
                if ( $maskableContent === false ) {
                    throw new \Exception('Failed to read maskable icon temporary file');
                }
                Utils::putContent( $iconPaths['maskable'], $maskableContent );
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
                    $path = PROGRESSIFY_UPLOAD_DIR . 'splash-screens/' . $filename;
                    $splashContent = Utils::getContent( $tmpName );
                    if ( $splashContent === false ) {
                        throw new \Exception("Failed to read splash screen temporary file for {$name}");
                    }
                    Utils::putContent( $path, $splashContent );
                }
            }
            if ( !empty( $files['roundedIcon']['tmp_name'] ) ) {
                $roundedIconContent = Utils::getContent( $iconPaths['rounded'] );
                if ( $roundedIconContent === false ) {
                    throw new \Exception('Failed to read rounded icon for QR code generation');
                }
                $installationQrCodeData = self::generateQrCode( add_query_arg( 'performInstallation', 'true', Utils::getHomeUrl() ), '160x160', $roundedIconContent );
                Utils::putContent( PROGRESSIFY_UPLOAD_DIR . 'qr-codes/qr-pwa-installation.png', $installationQrCodeData );
            }
            ob_end_clean();
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'PWA assets saved successfully.',
            ], 200);
        } catch ( \Exception $e ) {
            ob_end_clean();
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

    public static function getPwaIconUrl( $type = 'maskable', $size = '' ) {
        // Check if we have a valid app icon set
        if ( !wp_attachment_is_image( intval( Utils::getSetting( 'appIcon' ) ) ) ) {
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
        $iconPath = PROGRESSIFY_UPLOAD_DIR . 'pwa-icons/' . $filename;
        $iconUrl = PROGRESSIFY_UPLOAD_URL . 'pwa-icons/' . $filename;
        // Check if file exists and return URL
        return ( file_exists( $iconPath ) ? $iconUrl : '' );
    }

    public static function getSplashScreenUrl( $name ) {
        // Check if we have a valid app icon set (required for splash screens)
        if ( !wp_attachment_is_image( intval( Utils::getSetting( 'appIcon' ) ) ) ) {
            return '';
        }
        // Parse device name and orientation from the provided name
        $orientation = ( substr( $name, -10 ) === '_landscape' ? 'landscape' : 'portrait' );
        $deviceName = str_replace( ['_landscape', '_portrait'], '', $name );
        // Construct the filename
        $filename = sprintf( '%s-%s.png', $deviceName, $orientation );
        // Build paths
        $splashScreenPath = PROGRESSIFY_UPLOAD_DIR . 'splash-screens/' . $filename;
        $splashScreenUrl = PROGRESSIFY_UPLOAD_URL . 'splash-screens/' . $filename;
        // Check if file exists and return URL
        return ( file_exists( $splashScreenPath ) ? $splashScreenUrl : '' );
    }

    public static function getInstallationQrCodeUrl() {
        // Check if we have a valid app icon set (required for splash screens)
        if ( !wp_attachment_is_image( intval( Utils::getSetting( 'appIcon' ) ) ) ) {
            return '';
        }
        self::ensureInstallationQrCode();
        $qrCodePath = PROGRESSIFY_UPLOAD_DIR . 'qr-codes/qr-pwa-installation.png';
        $qrCodeUrl = PROGRESSIFY_UPLOAD_URL . 'qr-codes/qr-pwa-installation.png';
        return ( file_exists( $qrCodePath ) ? $qrCodeUrl : '' );
    }

    /**
     * Rewrite a QR saved by an older build.
     *
     * Asset generation is the only other writer, and it does not run again
     * just because this file changed. The stamp skips the work once the
     * file matches this renderer and the current install URL.
     */
    private static function ensureInstallationQrCode() {
        $iconPath = PROGRESSIFY_UPLOAD_DIR . 'pwa-icons/icon-rounded.png';
        $qrDir = PROGRESSIFY_UPLOAD_DIR . 'qr-codes/';
        $qrPath = $qrDir . 'qr-pwa-installation.png';
        $stampPath = $qrDir . 'qr-pwa-installation.rev';
        if ( !is_file( $iconPath ) ) {
            return;
        }
        $data = add_query_arg( 'performInstallation', 'true', Utils::getHomeUrl() );
        $stamp = '2:' . md5( $data );
        if ( is_file( $qrPath ) && is_file( $stampPath ) && Utils::getContent( $stampPath ) === $stamp ) {
            return;
        }
        if ( !file_exists( $qrDir ) ) {
            wp_mkdir_p( $qrDir );
        }
        $icon = Utils::getContent( $iconPath );
        if ( !is_string( $icon ) || $icon === '' ) {
            return;
        }
        $png = self::generateQrCode( $data, '160x160', $icon );
        if ( !is_string( $png ) || $png === '' ) {
            return;
        }
        Utils::putContent( $qrPath, $png );
        Utils::putContent( $stampPath, $stamp );
    }

    /**
     * PNG of $data, at least $size ("200x200").
     *
     * A logo uses error correction H and covers about a quarter of the
     * matrix, with one light module around it. Level M and a logo a third
     * of the matrix wide does not scan. Modules are drawn on whole pixels.
     */
    public static function generateQrCode( $data, $size = '200x200', $logo = false ) {
        if ( empty( $data ) ) {
            return false;
        }
        $logoImage = null;
        $qrImage = null;
        $bufferOpen = false;
        try {
            $logoImage = self::createQrLogoImage( $logo );
            $hasLogo = self::isGdImage( $logoImage );
            [$targetWidth, $targetHeight] = self::parseQrSize( $size );
            $quietZone = 4;
            $ecc = ( $hasLogo ? EccLevel::H : EccLevel::M );
            $dimension = self::qrMatrixDimension( $data, $ecc );
            $logoSpace = 0;
            $iconModules = 0;
            if ( $hasLogo ) {
                [$iconModules, $logoSpace] = self::qrLogoModuleSize( $dimension );
            }
            $moduleCount = $dimension + 2 * $quietZone;
            $requested = min( $targetWidth, $targetHeight );
            // Four pixels is the smallest module that still survives a phone
            // camera. The requested size only makes modules larger than that.
            $modulePx = max( 4, (int) ceil( $requested / $moduleCount ) );
            try {
                $qrImage = self::renderQrMatrix(
                    $data,
                    $ecc,
                    $quietZone,
                    $modulePx,
                    $logoSpace
                );
            } catch ( \Exception $e ) {
                // Logo space was rejected. A plain code is still useful.
                if ( !$hasLogo ) {
                    throw $e;
                }
                $hasLogo = false;
                $ecc = EccLevel::M;
                $dimension = self::qrMatrixDimension( $data, $ecc );
                $moduleCount = $dimension + 2 * $quietZone;
                $modulePx = max( 4, (int) ceil( $requested / $moduleCount ) );
                $qrImage = self::renderQrMatrix(
                    $data,
                    $ecc,
                    $quietZone,
                    $modulePx,
                    0
                );
            }
            if ( !self::isGdImage( $qrImage ) ) {
                throw new \Exception('QR output did not return a GD image');
            }
            if ( $hasLogo ) {
                self::compositeQrLogo(
                    $qrImage,
                    $logoImage,
                    $modulePx,
                    $iconModules,
                    $logoSpace
                );
            }
            ob_start();
            $bufferOpen = true;
            imagepng( $qrImage );
            $imageData = ob_get_clean();
            $bufferOpen = false;
            return $imageData;
        } catch ( \Exception $e ) {
            if ( $bufferOpen ) {
                ob_end_clean();
            }
            return false;
        } finally {
            if ( self::isGdImage( $logoImage ) ) {
                imagedestroy( $logoImage );
            }
            if ( self::isGdImage( $qrImage ) ) {
                imagedestroy( $qrImage );
            }
        }
    }

    /**
     * Version dimension for $data at $ecc, before quiet zone or logo space.
     */
    private static function qrMatrixDimension( $data, $ecc ) {
        $qr = new QRCode(new QROptions([
            'version'      => Version::AUTO,
            'eccLevel'     => $ecc,
            'addQuietzone' => false,
            'addLogoSpace' => false,
        ]));
        self::addQrDataSegment( $qr, $data );
        return $qr->getQRMatrix()->getVersion()->getDimension();
    }

    /**
     * Icon and cleared-space size in modules.
     *
     * The icon is about 24% of the matrix on each side, with one light
     * module around it. That is roughly 8% of the modules, inside ECC H
     * (30%). chillerlan refuses a logo space above 25% of the matrix.
     */
    private static function qrLogoModuleSize( $dimension ) {
        $iconModules = (int) round( $dimension * 0.24 );
        if ( $iconModules % 2 === 0 ) {
            $iconModules++;
        }
        $iconModules = max( 5, $iconModules );
        $space = $iconModules + 2;
        $maxArea = (int) ($dimension * $dimension * 0.25);
        while ( $space * $space > $maxArea && $iconModules > 5 ) {
            $iconModules -= 2;
            $space = $iconModules + 2;
        }
        if ( $space > $dimension ) {
            $space = ( $dimension % 2 === 0 ? $dimension - 1 : $dimension );
            $iconModules = max( 5, $space - 2 );
        }
        return [$iconModules, $space];
    }

    /**
     * Crisp GD render. $logoSpace 0 skips the cleared center.
     */
    private static function renderQrMatrix(
        $data,
        $ecc,
        $quietZone,
        $modulePx,
        $logoSpace
    ) {
        $options = new QROptions([
            'version'          => Version::AUTO,
            'eccLevel'         => $ecc,
            'outputType'       => 'png',
            'returnResource'   => true,
            'outputBase64'     => false,
            'addQuietzone'     => true,
            'quietzoneSize'    => $quietZone,
            'addLogoSpace'     => $logoSpace > 0,
            'logoSpaceWidth'   => $logoSpace,
            'logoSpaceHeight'  => $logoSpace,
            'scale'            => $modulePx,
            'drawLightModules' => true,
            'imageTransparent' => false,
        ]);
        $qr = new QRCode($options);
        self::addQrDataSegment( $qr, $data );
        return $qr->renderMatrix( $qr->getQRMatrix() );
    }

    /**
     * Same mode choice as QRCode::render(), so the matrix matches a direct render.
     */
    private static function addQrDataSegment( QRCode $qr, $data ) {
        foreach ( Mode::INTERFACES as $dataInterface ) {
            if ( $dataInterface::validateString( $data ) ) {
                $qr->addSegment( new $dataInterface($data) );
                return;
            }
        }
        $qr->addByteSegment( $data );
    }

    /**
     * Draw $logo inside the cleared center, one module in from its edge.
     */
    private static function compositeQrLogo(
        $qrImage,
        $logoImage,
        $modulePx,
        $iconModules,
        $logoSpace
    ) {
        $moduleCount = (int) (imagesx( $qrImage ) / $modulePx);
        $spaceStart = (int) (($moduleCount - $logoSpace) / 2);
        $box = $iconModules * $modulePx;
        $originX = ($spaceStart + 1) * $modulePx;
        $originY = ($spaceStart + 1) * $modulePx;
        $logoW = imagesx( $logoImage );
        $logoH = imagesy( $logoImage );
        if ( $logoW < 1 || $logoH < 1 || $box < 1 ) {
            return;
        }
        $fitted = min( $box / $logoW, $box / $logoH );
        $drawW = max( 1, (int) round( $logoW * $fitted ) );
        $drawH = max( 1, (int) round( $logoH * $fitted ) );
        $drawX = $originX + (int) (($box - $drawW) / 2);
        $drawY = $originY + (int) (($box - $drawH) / 2);
        imagealphablending( $qrImage, true );
        imagesavealpha( $logoImage, true );
        imagecopyresampled(
            $qrImage,
            $logoImage,
            $drawX,
            $drawY,
            0,
            0,
            $drawW,
            $drawH,
            $logoW,
            $logoH
        );
    }

    /**
     * GD image from an attachment id, raw image bytes, or a URL.
     * Failure returns null so the code is still emitted without a logo.
     */
    private static function createQrLogoImage( $logo ) {
        if ( empty( $logo ) ) {
            return null;
        }
        try {
            $logoContent = self::readQrLogoContent( $logo );
            if ( $logoContent === null || $logoContent === '' ) {
                return null;
            }
            $logoImage = imagecreatefromstring( $logoContent );
            if ( !self::isGdImage( $logoImage ) ) {
                return null;
            }
            return $logoImage;
        } catch ( \Exception $e ) {
            return null;
        }
    }

    private static function readQrLogoContent( $logo ) {
        global $wp_filesystem;
        if ( is_numeric( $logo ) ) {
            self::initQrFilesystem();
            $attachmentPath = get_attached_file( $logo );
            if ( !$attachmentPath || !file_exists( $attachmentPath ) || empty( $wp_filesystem ) ) {
                throw new \Exception('Attachment file not found');
            }
            $logoContent = $wp_filesystem->get_contents( $attachmentPath );
            if ( $logoContent === false ) {
                throw new \Exception('Failed to read attachment file');
            }
            return $logoContent;
        }
        if ( is_string( $logo ) && !filter_var( $logo, FILTER_VALIDATE_URL ) && (strncmp( $logo, "\x89PNG\r\n\x1a\n", 8 ) === 0 || strncmp( $logo, "\xff\xd8\xff", 3 ) === 0 || strncmp( $logo, 'GIF', 3 ) === 0) ) {
            return $logo;
        }
        $pwaIconUrl = self::getPwaIconUrl( 'rounded' );
        $pwaIconPath = PROGRESSIFY_UPLOAD_DIR . 'pwa-icons/icon-rounded.png';
        if ( $logo == $pwaIconUrl && file_exists( $pwaIconPath ) ) {
            self::initQrFilesystem();
            if ( empty( $wp_filesystem ) ) {
                throw new \Exception('Failed to read PWA icon file');
            }
            $logoContent = $wp_filesystem->get_contents( $pwaIconPath );
            if ( $logoContent === false ) {
                throw new \Exception('Failed to read PWA icon file');
            }
            return $logoContent;
        }
        $response = wp_remote_get( $logo );
        if ( is_wp_error( $response ) ) {
            throw new \Exception('Failed to fetch remote logo');
        }
        return wp_remote_retrieve_body( $response );
    }

    private static function initQrFilesystem() {
        global $wp_filesystem;
        if ( !empty( $wp_filesystem ) ) {
            return;
        }
        $wpFileLib = path_join( ABSPATH, 'wp-admin/includes/file.php' );
        if ( file_exists( $wpFileLib ) ) {
            require_once $wpFileLib;
        }
        if ( function_exists( 'WP_Filesystem' ) ) {
            WP_Filesystem();
        }
    }

    private static function parseQrSize( $size ) {
        $parts = explode( 'x', strtolower( (string) $size ) );
        $width = ( isset( $parts[0] ) ? (int) $parts[0] : 200 );
        $height = ( isset( $parts[1] ) ? (int) $parts[1] : $width );
        if ( $width < 1 ) {
            $width = 200;
        }
        if ( $height < 1 ) {
            $height = $width;
        }
        return [$width, $height];
    }

    private static function isGdImage( $image ) {
        return is_resource( $image ) && get_resource_type( $image ) === 'gd' || class_exists( 'GdImage' ) && $image instanceof \GdImage;
    }

}
