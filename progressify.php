<?php

/*
Plugin Name: Progressify
Description: Empower your website with Progressive Web App (PWA) features and give it a true app-like experience with install prompts, offline access, push notifications, advanced UI components, powerful web capabilities, detailed analytics, and even real mobile apps for Android and iOS.
Plugin URI: https://daftplug.com/progressify/
Version: 1.0.0
Author: DaftPlug
Author URI: https://daftplug.com/
License: GPLv3
Text Domain: progressify
Domain Path: /languages
Requires at least: 5.0
Requires PHP: 7.4
*/

namespace DaftPlug\Progressify;

use DaftPlug\Progressify\{Admin, Frontend};
use DaftPlug\Progressify\Module\{
    Dashboard,
    WebAppManifest,
    Installation,
    OfflineUsage,
    AppCapabilities,
    PushNotifications,
    GenerateMobileApps
};
use DeviceDetector\DeviceDetector;
use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Common\{Version, EccLevel};
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( function_exists( '\\DaftPlug\\Progressify\\progressify_pro' ) ) {
    \DaftPlug\Progressify\progressify_pro()->set_basename( false, __FILE__ );
} else {
    $autoload_path = __DIR__ . '/vendor/autoload.php';
    if ( file_exists( $autoload_path ) ) {
        require_once $autoload_path;
    }
    // Init Freemius SDK
    if ( !function_exists( '\\DaftPlug\\Progressify\\progressify_pro' ) ) {
        // Create a helper function for easy SDK access.
        function progressify_pro() {
            global $progressify_pro;
            if ( !isset( $progressify_pro ) ) {
                // Include Freemius SDK.
                // SDK is auto-loaded through composer
                $progressify_pro = fs_dynamic_init( [
                    'id'                             => '20230',
                    'slug'                           => 'progressify',
                    'premium_slug'                   => 'progressify-pro',
                    'type'                           => 'plugin',
                    'public_key'                     => 'pk_6c0d9aafb11da469a764079f2bce8',
                    'is_premium'                     => false,
                    'premium_suffix'                 => '(Pro)',
                    'has_addons'                     => false,
                    'has_paid_plans'                 => true,
                    'is_org_compliant'               => true,
                    'bundle_id'                      => '20420',
                    'bundle_public_key'              => 'pk_fe5ea0f481c10a8938d37ffed52b9',
                    'bundle_license_auto_activation' => true,
                    'menu'                           => [
                        'slug'       => 'progressify',
                        'first-path' => 'admin.php?page=progressify',
                        'pricing'    => false,
                        'contact'    => false,
                        'account'    => false,
                        'support'    => false,
                        'addons'     => false,
                    ],
                    'is_live'                        => true,
                ] );
            }
            return $progressify_pro;
        }

        // Init Freemius.
        \DaftPlug\Progressify\progressify_pro();
        // Signal that SDK was initiated.
        do_action( 'progressify_pro_loaded' );
    }
    // Plugin Main Class
    class Plugin {
        public $Admin;

        public $Frontend;

        public $Dashboard;

        public $WebAppManifest;

        public $Installation;

        public $OfflineUsage;

        public $AppCapabilities;

        public $PushNotifications;

        public $GenerateMobileApps;

        public static $defaultSettings;

        public static $premiumSettings;

        public static $settings;

        public static $pluginName;

        public static $pluginSlug;

        public static $pluginVersion;

        public static $pluginFile;

        public static $pluginBasename;

        public static $pluginDirUrl;

        public static $pluginDirPath;

        public static $pluginUploadDir;

        public static $pluginUploadUrl;

        public function __construct() {
            // Plugin data
            $pluginData = get_plugin_data( __FILE__ );
            self::$pluginSlug = $pluginData['TextDomain'];
            self::$pluginVersion = $pluginData['Version'];
            self::$pluginFile = __FILE__;
            self::$pluginBasename = plugin_basename( __FILE__ );
            self::$pluginDirUrl = plugin_dir_url( __FILE__ );
            self::$pluginDirPath = plugin_dir_path( __FILE__ );
            self::$pluginUploadDir = trailingslashit( wp_upload_dir()['basedir'] ) . self::$pluginSlug . '/';
            self::$pluginUploadUrl = trailingslashit( wp_upload_dir()['baseurl'] ) . self::$pluginSlug . '/';
            // Init default settings
            self::$defaultSettings = [
                'webAppManifest'    => [
                    'appIdentity'     => [
                        'appIcon'     => ( get_option( 'site_icon' ) && file_exists( get_attached_file( get_option( 'site_icon' ) ) ) ? get_option( 'site_icon' ) : '' ),
                        'appName'     => ( get_bloginfo( 'name' ) ?: '' ),
                        'shortName'   => mb_substr(
                            ( get_bloginfo( 'name' ) ?: '' ),
                            0,
                            30,
                            'UTF-8'
                        ),
                        'description' => ( get_bloginfo( 'description' ) ?: '' ),
                    ],
                    'displaySettings' => [
                        'startPagePath' => '/',
                        'displayMode'   => 'standalone',
                        'orientation'   => 'portrait',
                    ],
                    'appearance'      => [
                        'themeColor'      => '#000000',
                        'backgroundColor' => '#ffffff',
                    ],
                ],
                'installation'      => [
                    'prompts' => [
                        'feature' => 'on',
                        'types'   => [
                            'banner' => [
                                'feature' => 'on',
                                'message' => 'Get our web app. It won\'t take up space on your device.',
                            ],
                        ],
                        'text'    => 'Install Web App',
                        'timeout' => 2,
                    ],
                ],
                'offlineUsage'      => [
                    'cache' => [
                        'feature'        => 'on',
                        'strategy'       => 'NetworkFirst',
                        'expirationTime' => 10,
                    ],
                ],
                'uiComponents'      => [
                    'scrollProgressBar' => [
                        'feature'          => 'off',
                        'supportedDevices' => [],
                    ],
                    'pageLoader'        => [
                        'feature'          => 'on',
                        'type'             => 'default',
                        'supportedDevices' => ['smartphone', 'tablet', 'desktop'],
                    ],
                    'inactiveBlur'      => [
                        'feature'          => 'off',
                        'supportedDevices' => [],
                    ],
                ],
                'appCapabilities'   => [
                    'urlProtocolHandler'      => [
                        'feature'  => 'off',
                        'protocol' => '',
                        'url'      => '',
                    ],
                    'webShareTarget'          => [
                        'feature'  => 'off',
                        'action'   => '',
                        'urlQuery' => '',
                    ],
                    'advancedWebCapabilities' => [
                        'feature'           => 'off',
                        'persistentStorage' => 'off',
                    ],
                ],
                'pushNotifications' => [
                    'settings' => [
                        'timeToLive' => 2419200,
                        'batchSize'  => 1000,
                    ],
                    'button'   => [
                        'feature'  => 'on',
                        'position' => 'bottom-left',
                        'behavior' => 'shown',
                    ],
                ],
            ];
            // Add default settings
            add_option( self::$pluginSlug . '_settings', self::$defaultSettings );
            self::$settings = get_option( self::$pluginSlug . '_settings', [] );
            if ( get_transient( self::$pluginSlug . '_updated' ) ) {
                update_option( self::$pluginSlug . '_settings', $this->arrayMergeRecursiveDistinct( self::$defaultSettings, self::$settings ) );
                delete_transient( self::$pluginSlug . '_updated' );
            }
            // Init Admin
            require_once self::$pluginDirPath . 'admin/Admin.php';
            $this->Admin = new Admin();
            // Init Modules
            require_once self::$pluginDirPath . 'modules/Dashboard.php';
            $this->Dashboard = new Dashboard();
            require_once self::$pluginDirPath . 'modules/WebAppManifest.php';
            $this->WebAppManifest = new WebAppManifest();
            require_once self::$pluginDirPath . 'modules/Installation.php';
            $this->Installation = new Installation();
            require_once self::$pluginDirPath . 'modules/OfflineUsage.php';
            $this->OfflineUsage = new OfflineUsage();
            require_once self::$pluginDirPath . 'modules/AppCapabilities.php';
            $this->AppCapabilities = new AppCapabilities();
            require_once self::$pluginDirPath . 'modules/PushNotifications.php';
            $this->PushNotifications = new PushNotifications();
            // Init Frontend
            require_once self::$pluginDirPath . 'frontend/Frontend.php';
            $this->Frontend = new Frontend();
            add_filter( 'plugin_action_links_' . self::$pluginBasename, [$this, 'addPluginActionLinks'] );
            register_activation_hook( self::$pluginFile, [$this, 'onActivate'] );
            add_action(
                'upgrader_process_complete',
                [$this, 'onUpdate'],
                10,
                2
            );
            register_deactivation_hook( self::$pluginFile, [$this, 'onDeactivate'] );
            \DaftPlug\Progressify\progressify_pro()->add_action( 'after_uninstall', [$this, 'onUninstall'] );
        }

        public function onActivate() {
            wp_safe_redirect( esc_url( admin_url( 'admin.php?page=' . self::$pluginSlug ) ) );
            exit;
        }

        public function onUpdate( $upgraderObject, $options ) {
            if ( $options['action'] == 'update' && $options['type'] == 'plugin' && isset( $options['plugins'] ) ) {
                foreach ( $options['plugins'] as $plugin ) {
                    if ( $plugin == self::$pluginBasename ) {
                        set_transient( self::$pluginSlug . '_updated', 'yes', 3600 );
                    }
                }
            }
        }

        public function onDeactivate() {
            flush_rewrite_rules();
        }

        public function onUninstall() {
            delete_option( self::$pluginSlug . '_settings' );
        }

        public function addPluginActionLinks( $links ) {
            if ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code() ) {
                $links['upgrade-to-pro'] = '<a href="' . esc_url( admin_url( 'admin.php?page=' . self::$pluginSlug ) ) . '#/upgradeToPro" style="color:#2563eb;font-weight:700;display:inline-flex;align-items:center;gap:4px;">' . __( 'Upgrade to Pro 🚀', 'progressify' ) . '</a>';
            }
            return $links;
        }

        public static function getSetting( $key ) {
            $keys = self::parseNestedKey( $key );
            $settings = self::$settings;
            foreach ( $keys as $k ) {
                if ( isset( $settings[$k] ) ) {
                    $settings = $settings[$k];
                } else {
                    return false;
                }
            }
            return $settings;
        }

        public static function isPluginActive( $pluginSlug ) {
            $wp_plugin_lib = path_join( ABSPATH, 'wp-admin/includes/plugin.php' );
            if ( file_exists( $wp_plugin_lib ) ) {
                include_once $wp_plugin_lib;
            }
            $paths = [
                'woocommerce'     => 'woocommerce/woocommerce.php',
                'buddypress'      => 'buddypress/bp-loader.php',
                'fluentcommunity' => 'fluent-community/fluent-community.php',
                'peepso'          => 'peepso-core/peepso.php',
                'ultimatemember'  => 'ultimate-member/ultimate-member.php',
                'onesignal'       => 'onesignal-free-web-push-notifications/onesignal.php',
                'webpushr'        => 'webpushr-web-push-notifications/push.php',
                'wprocket'        => 'wp-rocket/wp-rocket.php',
                'lightspeed'      => 'lightspeed-cache/lightspeed-cache.php',
            ];
            return is_plugin_active( $paths[strtolower( $pluginSlug )] ?? "{$pluginSlug}/{$pluginSlug}.php" );
        }

        public static function isPlatform( $platform ) {
            $userAgent = ( isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '' );
            $dd = new DeviceDetector($userAgent);
            $dd->parse();
            $platform = strtolower( $platform );
            // Device type checks
            if ( in_array( $platform, ['smartphone', 'tablet', 'desktop'] ) ) {
                return strpos( strtolower( str_replace( ' ', '', $dd->getDeviceName( 'name' ) ) ), $platform ) !== false;
            }
            // OS checks
            if ( in_array( $platform, [
                'android',
                'ios',
                'windows',
                'linux',
                'mac',
                'ubuntu',
                'freebsd',
                'chromeos'
            ] ) ) {
                return strpos( strtolower( str_replace( ' ', '', $dd->getOs( 'name' ) ) ), $platform ) !== false;
            }
            // Browser checks
            if ( in_array( $platform, [
                'chrome',
                'safari',
                'firefox',
                'opera',
                'edge',
                'samsung',
                'duckduckgo',
                'brave',
                'qq',
                'uc',
                'yandex'
            ] ) ) {
                return strpos( strtolower( str_replace( ' ', '', $dd->getClient( 'name' ) ) ), $platform ) !== false;
            }
            return false;
        }

        public static function isPageBuilder( $pageBuilder = null ) {
            $currentBuilder = 'unknown';
            $post_id = get_the_ID();
            // Elementor detection
            if ( $currentBuilder === 'unknown' && class_exists( '\\Elementor\\Plugin' ) ) {
                $elementor_data = get_post_meta( $post_id, '_elementor_data', true );
                $is_elementor = false;
                if ( !empty( $elementor_data ) ) {
                    $is_elementor = true;
                } else {
                    try {
                        $elementor = \Elementor\Plugin::instance();
                        if ( $elementor && $elementor->documents && $post_id ) {
                            $document = $elementor->documents->get( $post_id );
                            if ( $document && method_exists( $document, 'is_built_with_elementor' ) ) {
                                $is_elementor = $document->is_built_with_elementor();
                            }
                        }
                    } catch ( \Exception $e ) {
                        // Silently fail if Elementor isn't fully initialized
                    }
                }
                if ( $is_elementor ) {
                    $currentBuilder = 'elementor';
                }
            }
            // Divi detection
            if ( $currentBuilder === 'unknown' && function_exists( 'et_pb_is_pagebuilder_used' ) ) {
                if ( et_pb_is_pagebuilder_used( $post_id ) || !empty( et_theme_builder_get_template_layouts() ) ) {
                    $currentBuilder = 'divi';
                }
            }
            // Oxygen detection
            if ( $currentBuilder === 'unknown' && defined( 'CT_VERSION' ) ) {
                if ( !empty( get_post_meta( $post_id, 'ct_builder_shortcodes', true ) ) || function_exists( 'ct_template_output' ) && ct_template_output( true ) ) {
                    $currentBuilder = 'oxygen';
                }
            }
            // Beaver Builder detection
            if ( $currentBuilder === 'unknown' && class_exists( 'FLBuilder' ) ) {
                if ( class_exists( 'FLBuilderModel' ) && method_exists( 'FLBuilderModel', 'is_builder_enabled' ) && FLBuilderModel::is_builder_enabled( $post_id ) ) {
                    $currentBuilder = 'beaver';
                } elseif ( class_exists( 'FLThemeBuilderLayoutData' ) && method_exists( 'FLThemeBuilderLayoutData', 'get_current_page_content_ids' ) && !empty( FLThemeBuilderLayoutData::get_current_page_content_ids() ) ) {
                    $currentBuilder = 'beaver';
                }
            }
            // Bricks detection
            if ( $currentBuilder === 'unknown' && defined( 'BRICKS_VERSION' ) ) {
                if ( !empty( get_post_meta( $post_id, 'bricks_data', true ) ) ) {
                    $currentBuilder = 'bricks';
                }
            }
            // Block editor detection
            if ( $currentBuilder === 'unknown' && function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() ) {
                $currentBuilder = 'block-editor';
            }
            // If a specific builder is passed, return boolean
            if ( $pageBuilder !== null ) {
                return $currentBuilder === $pageBuilder;
            }
            // Otherwise return the detected builder name
            return $currentBuilder;
        }

        public static function isWpCommentsEnabled() {
            if ( get_option( 'default_comment_status' ) !== 'open' ) {
                return false;
            }
            $third_party_plugins = ['disqus-comment-system/disqus.php', 'jetpack/jetpack.php', 'wpDiscuz/class.WpdiscuzCore.php'];
            foreach ( $third_party_plugins as $plugin ) {
                if ( is_plugin_active( $plugin ) ) {
                    return false;
                }
            }
            return true;
        }

        public static function getCurrentUrl( $clean = false ) {
            $http = 'http';
            if ( isset( $_SERVER['HTTPS'] ) ) {
                $http = 'https';
            }
            $host = ( isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '' );
            $requestUri = ( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '' );
            if ( $clean == true ) {
                return trim( strtok( $http . '://' . htmlentities( $host ) . htmlentities( $requestUri ), '?' ) );
            } else {
                return $http . '://' . htmlentities( $host ) . htmlentities( $requestUri );
            }
        }

        public static function getHomeUrl( $path = '/', $trailingSlash = true ) {
            return ( $trailingSlash ? trailingslashit( home_url( $path, 'https' ) ) : untrailingslashit( home_url( $path, 'https' ) ) );
        }

        public static function getContent( $file ) {
            if ( empty( $file ) || !is_file( $file ) ) {
                return false;
            }
            // Initialize WP Filesystem
            global $wp_filesystem;
            if ( empty( $wp_filesystem ) ) {
                $wp_file_lib = path_join( ABSPATH, 'wp-admin/includes/file.php' );
                if ( file_exists( $wp_file_lib ) ) {
                    require_once $wp_file_lib;
                }
                WP_Filesystem();
            }
            $content = $wp_filesystem->get_contents( $file );
            if ( $content === false ) {
                return false;
            }
            return $content;
        }

        public static function putContent( $file, $content = null ) {
            if ( is_file( $file ) ) {
                wp_delete_file( $file );
            }
            if ( empty( $file ) ) {
                return false;
            }
            // Initialize WP Filesystem
            global $wp_filesystem;
            if ( empty( $wp_filesystem ) ) {
                $wp_file_lib = path_join( ABSPATH, 'wp-admin/includes/file.php' );
                if ( file_exists( $wp_file_lib ) ) {
                    require_once $wp_file_lib;
                }
                WP_Filesystem();
            }
            if ( !$wp_filesystem->put_contents( $file, $content, FS_CHMOD_FILE ) ) {
                return false;
            }
            return true;
        }

        public static function resizeImage(
            $attachId,
            $width,
            $height,
            $ext = '',
            $crop = false
        ) {
            // Ensure attachment ID is an integer
            $attachId = intval( $attachId );
            // Verify that the attachment exists and is an image
            if ( !wp_attachment_is_image( $attachId ) ) {
                return false;
            }
            // Ensure width and height are positive integers
            $width = intval( $width );
            $height = intval( $height );
            if ( $width <= 0 || $height <= 0 ) {
                return false;
                // Invalid dimensions
            }
            // Get the image source and dimensions
            $srcImg = wp_get_attachment_image_src( $attachId, 'full' );
            if ( !$srcImg ) {
                return false;
                // Could not get image src
            }
            $oldWidth = $srcImg[1];
            $oldHeight = $srcImg[2];
            if ( $oldWidth == 0 || $oldHeight == 0 ) {
                return false;
                // Invalid original dimensions
            }
            $srcImgRatio = $oldWidth / $oldHeight;
            // Get the path to the source image
            $srcImgPath = get_attached_file( $attachId );
            if ( !file_exists( $srcImgPath ) ) {
                return false;
            }
            $srcImgInfo = pathinfo( $srcImgPath );
            // Calculate new dimensions
            if ( $crop ) {
                $newWidth = $width;
                $newHeight = $height;
            } else {
                $targetRatio = $width / $height;
                if ( $targetRatio > $srcImgRatio ) {
                    // Fix height, adjust width
                    $newHeight = $height;
                    $newWidth = round( $height * $srcImgRatio );
                } else {
                    // Fix width, adjust height
                    $newWidth = $width;
                    $newHeight = round( $width / $srcImgRatio );
                }
            }
            // Check if we need to change the file type
            $extension = strtolower( $srcImgInfo['extension'] );
            $desiredExtension = strtolower( $ext );
            $changeFiletype = $desiredExtension && $extension != $desiredExtension;
            // If new dimensions are larger than original and not changing file type, return original image
            if ( $newWidth >= $oldWidth && $newHeight >= $oldHeight && !$changeFiletype ) {
                return [
                    'url'    => $srcImg[0],
                    'width'  => $oldWidth,
                    'height' => $oldHeight,
                ];
            }
            // Build the new filename
            $filenameBase = $srcImgInfo['filename'];
            $newExtension = ( $changeFiletype ? $desiredExtension : $extension );
            $newFilename = "{$filenameBase}-{$newWidth}x{$newHeight}.{$newExtension}";
            // Use plugin's upload directory
            $dirname = self::$pluginUploadDir;
            $newImgPath = $dirname . $newFilename;
            // Build the new image URL
            $uploads_base_url = self::$pluginUploadUrl;
            $newImgUrl = $uploads_base_url . $newFilename;
            // If the new image already exists, return it
            if ( file_exists( $newImgPath ) ) {
                return [
                    'url'    => $newImgUrl,
                    'width'  => $newWidth,
                    'height' => $newHeight,
                ];
            }
            // Load the image editor
            $image = wp_get_image_editor( $srcImgPath );
            if ( is_wp_error( $image ) ) {
                return false;
                // Could not load image editor
            }
            // Resize the image
            $result = $image->resize( $width, $height, $crop );
            if ( is_wp_error( $result ) ) {
                return false;
                // Could not resize image
            }
            // Set up save options
            $save_options = [];
            if ( $changeFiletype ) {
                $save_options['mime_type'] = 'image/' . $newExtension;
            }
            // Save the new image
            $result = $image->save( $newImgPath, $save_options );
            if ( is_wp_error( $result ) ) {
                return false;
                // Could not save image
            }
            return [
                'url'    => $newImgUrl,
                'width'  => $newWidth,
                'height' => $newHeight,
            ];
        }

        public static function generateQrCode( $data, $size = '200x200', $logo = false ) {
            if ( empty( $data ) ) {
                return false;
            }
            // Initialize WP Filesystem
            global $wp_filesystem;
            if ( empty( $wp_filesystem ) ) {
                $wp_file_lib = path_join( ABSPATH, 'wp-admin/includes/file.php' );
                if ( file_exists( $wp_file_lib ) ) {
                    require_once $wp_file_lib;
                }
                WP_Filesystem();
            }
            // Define a scaling factor for higher resolution rendering
            $scaleFactor = 4;
            // Parse size input and apply scaling
            [$width, $height] = explode( 'x', strtolower( $size ) );
            $targetWidth = (int) $width;
            $targetHeight = (int) $height;
            $scaledWidth = $targetWidth * $scaleFactor;
            $scaledHeight = $targetHeight * $scaleFactor;
            $targetSize = max( $scaledWidth, $scaledHeight );
            $options = new QROptions([
                'version'         => Version::AUTO,
                'eccLevel'        => EccLevel::M,
                'outputType'      => 'png',
                'returnResource'  => true,
                'outputBase64'    => false,
                'addQuietzone'    => true,
                'quietzoneSize'   => 1,
                'addLogoSpace'    => !empty( $logo ),
                'logoSpaceWidth'  => 0,
                'logoSpaceHeight' => 0,
                'scale'           => max( 1, (int) ($targetSize / 33) ),
            ]);
            try {
                // Process QR code
                $qrImage = ( new QRCode($options) )->render( $data );
                // <-- GdImage now
                if ( !(is_resource( $qrImage ) && get_resource_type( $qrImage ) === 'gd' || class_exists( 'GdImage' ) && $qrImage instanceof \GdImage) ) {
                    throw new \Exception('QR output did not return a GD image');
                }
                // Define scaled dimensions
                $padding = 10 * $scaleFactor;
                $totalPadding = $padding * 2;
                // Create base image at scaled size
                $baseImage = imagecreatetruecolor( $scaledWidth, $scaledHeight );
                // Enable anti-aliasing for smoother edges
                imageantialias( $baseImage, true );
                // Create colors
                $white = imagecolorallocate(
                    $baseImage,
                    255,
                    255,
                    255
                );
                // Enable alpha blending and save full alpha channel information
                imagealphablending( $baseImage, true );
                imagesavealpha( $baseImage, true );
                // Fill background with white
                imagefill(
                    $baseImage,
                    0,
                    0,
                    $white
                );
                // Calculate QR code size to fit within padding
                $qrSize = $scaledWidth - $totalPadding;
                // Ensure the QR code fits within the allocated space
                $qrOriginalWidth = imagesx( $qrImage );
                $qrOriginalHeight = imagesy( $qrImage );
                $qrScale = min( $qrSize / $qrOriginalWidth, $qrSize / $qrOriginalHeight );
                $newQrWidth = (int) ($qrOriginalWidth * $qrScale);
                $newQrHeight = (int) ($qrOriginalHeight * $qrScale);
                // Calculate placement coordinates for QR code
                $qrX = (int) ($padding + ($qrSize - $newQrWidth) / 2);
                $qrY = (int) ($padding + ($qrSize - $newQrHeight) / 2);
                // Resize and place QR code
                imagecopyresampled(
                    $baseImage,
                    $qrImage,
                    $qrX,
                    $qrY,
                    0,
                    0,
                    $newQrWidth,
                    $newQrHeight,
                    $qrOriginalWidth,
                    $qrOriginalHeight
                );
                // If logo is provided, try to add it but continue if it fails
                if ( $logo ) {
                    try {
                        $logoContent = null;
                        // Check if logo is a WordPress attachment ID
                        if ( is_numeric( $logo ) ) {
                            $attachment_path = get_attached_file( $logo );
                            if ( !$attachment_path || !file_exists( $attachment_path ) ) {
                                throw new \Exception('Attachment file not found');
                            }
                            $logoContent = $wp_filesystem->get_contents( $attachment_path );
                            if ( $logoContent === false ) {
                                throw new \Exception('Failed to read attachment file');
                            }
                        } elseif ( is_string( $logo ) && !filter_var( $logo, FILTER_VALIDATE_URL ) && (strncmp( $logo, "\x89PNG\r\n\x1a\n", 8 ) === 0 || strncmp( $logo, "\xff\xd8\xff", 3 ) === 0 || strncmp( $logo, 'GIF', 3 ) === 0) ) {
                            // GIF
                            $logoContent = $logo;
                            // Use directly as binary content
                        } else {
                            // Try to convert URL to local path if it's rounded PWA icon
                            $pwa_icon_url = WebAppManifest::getPwaIconUrl( 'rounded' );
                            $pwa_icon_path = self::$pluginUploadDir . 'pwa-icons/icon-rounded.png';
                            if ( $logo == $pwa_icon_url && file_exists( $pwa_icon_path ) ) {
                                $logoContent = $wp_filesystem->get_contents( $pwa_icon_path );
                                if ( $logoContent === false ) {
                                    throw new \Exception('Failed to read PWA icon file');
                                }
                            } else {
                                // Fallback to direct URL with WordPress filters
                                $logoContent = wp_remote_get( $logo );
                                if ( is_wp_error( $logoContent ) ) {
                                    throw new \Exception('Failed to fetch remote logo');
                                }
                                $logoContent = wp_remote_retrieve_body( $logoContent );
                            }
                        }
                        if ( empty( $logoContent ) ) {
                            throw new \Exception('Empty logo content');
                        }
                        $logoImage = imagecreatefromstring( $logoContent );
                        if ( !$logoImage ) {
                            throw new \Exception('Invalid logo image format');
                        }
                        // Calculate logo size (35% of QR code size) at scaled resolution
                        $logoNewWidth = (int) ($newQrWidth * 0.35);
                        $logoNewHeight = (int) (imagesy( $logoImage ) * ($logoNewWidth / imagesx( $logoImage )));
                        // Center logo on QR code
                        $logoX = $qrX + (int) (($newQrWidth - $logoNewWidth) / 2);
                        $logoY = $qrY + (int) (($newQrHeight - $logoNewHeight) / 2);
                        // Enable transparency for the logo
                        imagealphablending( $logoImage, true );
                        imagesavealpha( $logoImage, true );
                        // Resize and place logo
                        imagecopyresampled(
                            $baseImage,
                            $logoImage,
                            $logoX,
                            $logoY,
                            0,
                            0,
                            $logoNewWidth,
                            $logoNewHeight,
                            imagesx( $logoImage ),
                            imagesy( $logoImage )
                        );
                        imagedestroy( $logoImage );
                    } catch ( \Exception $e ) {
                        // Continue without the logo
                    }
                }
                // Clean up QR code image
                imagedestroy( $qrImage );
                // Create a temporary image for downscaling
                $finalImageScaled = imagecreatetruecolor( $targetWidth, $targetHeight );
                // Enable alpha blending and save alpha for the final image
                imagealphablending( $finalImageScaled, false );
                imagesavealpha( $finalImageScaled, true );
                // Fill the temporary image with transparent background
                $transparent = imagecolorallocatealpha(
                    $finalImageScaled,
                    0,
                    0,
                    0,
                    127
                );
                imagefill(
                    $finalImageScaled,
                    0,
                    0,
                    $transparent
                );
                // Downscale the image to target size
                imagecopyresampled(
                    $finalImageScaled,
                    $baseImage,
                    0,
                    0,
                    0,
                    0,
                    $targetWidth,
                    $targetHeight,
                    $scaledWidth,
                    $scaledHeight
                );
                ob_start();
                imagepng( $finalImageScaled );
                $imageData = ob_get_clean();
                // Clean up
                imagedestroy( $baseImage );
                imagedestroy( $finalImageScaled );
                return $imageData;
            } catch ( \Exception $e ) {
                return false;
            }
        }

        public static function escapeSvg( $svgOrUrl, $classes = 'flex-shrink-0 size-4 fill-gray-400', $isUrl = false ) {
            if ( $isUrl ) {
                $path = self::$pluginDirPath . str_replace( self::$pluginDirUrl, '', $svgOrUrl );
                if ( !file_exists( $path ) ) {
                    return '';
                }
                // Initialize WP Filesystem
                global $wp_filesystem;
                if ( empty( $wp_filesystem ) ) {
                    $wp_file_lib = path_join( ABSPATH, 'wp-admin/includes/file.php' );
                    if ( file_exists( $wp_file_lib ) ) {
                        require_once $wp_file_lib;
                    }
                    WP_Filesystem();
                }
                $svg = $wp_filesystem->get_contents( $path );
                if ( $svg === false ) {
                    return '';
                }
            } else {
                $svg = $svgOrUrl;
            }
            $svg = preg_replace( '/class="[^"]*"/', '', $svg );
            $svg = str_replace( '<svg', '<svg class="' . esc_attr( $classes ) . '"', $svg );
            return str_replace( [
                '\\',
                '"',
                "\n",
                "\r",
                "\t"
            ], [
                '\\\\',
                '\\"',
                '',
                '',
                ''
            ], $svg );
        }

        public static function getUserData() {
            $baseIconPath = plugins_url( 'admin/assets/media/icons/', self::$pluginFile );
            $unknownIcon = $baseIconPath . 'unknown.png';
            // Platform mappings
            $platformData = [
                'devices'  => [
                    'smartphone' => [
                        'name' => 'Smartphone',
                        'icon' => 'devices/smartphone.svg',
                    ],
                    'tablet'     => [
                        'name' => 'Tablet',
                        'icon' => 'devices/tablet.svg',
                    ],
                    'desktop'    => [
                        'name' => 'Desktop',
                        'icon' => 'devices/desktop.svg',
                    ],
                ],
                'os'       => [
                    'android'  => [
                        'name' => 'Android',
                        'icon' => 'operating-systems/android.png',
                    ],
                    'ios'      => [
                        'name' => 'iOS',
                        'icon' => 'operating-systems/ios.png',
                    ],
                    'windows'  => [
                        'name' => 'Windows',
                        'icon' => 'operating-systems/windows.png',
                    ],
                    'mac'      => [
                        'name' => 'Mac',
                        'icon' => 'operating-systems/mac.png',
                    ],
                    'linux'    => [
                        'name' => 'Linux',
                        'icon' => 'operating-systems/linux.png',
                    ],
                    'ubuntu'   => [
                        'name' => 'Ubuntu',
                        'icon' => 'operating-systems/ubuntu.png',
                    ],
                    'freebsd'  => [
                        'name' => 'FreeBSD',
                        'icon' => 'operating-systems/freebsd.png',
                    ],
                    'chromeos' => [
                        'name' => 'Chrome OS',
                        'icon' => 'operating-systems/chromeos.png',
                    ],
                ],
                'browsers' => [
                    'chrome'     => [
                        'name' => 'Chrome',
                        'icon' => 'browsers/chrome.png',
                    ],
                    'safari'     => [
                        'name' => 'Safari',
                        'icon' => 'browsers/safari.png',
                    ],
                    'firefox'    => [
                        'name' => 'Firefox',
                        'icon' => 'browsers/firefox.png',
                    ],
                    'opera'      => [
                        'name' => 'Opera',
                        'icon' => 'browsers/opera.png',
                    ],
                    'edge'       => [
                        'name' => 'Edge',
                        'icon' => 'browsers/edge.png',
                    ],
                    'samsung'    => [
                        'name' => 'Samsung Internet',
                        'icon' => 'browsers/samsunginternet.png',
                    ],
                    'duckduckgo' => [
                        'name' => 'DuckDuckGo',
                        'icon' => 'browsers/duckduckgo.png',
                    ],
                    'brave'      => [
                        'name' => 'Brave',
                        'icon' => 'browsers/brave.png',
                    ],
                    'qq'         => [
                        'name' => 'QQ Browser',
                        'icon' => 'browsers/qq.png',
                    ],
                    'uc'         => [
                        'name' => 'UC Browser',
                        'icon' => 'browsers/uc.png',
                    ],
                    'yandex'     => [
                        'name' => 'Yandex Browser',
                        'icon' => 'browsers/yandex.png',
                    ],
                ],
            ];
            // Get visitor's real IP address
            $visitor_ip = '';
            $ip_headers = [
                'HTTP_CLIENT_IP',
                'HTTP_X_FORWARDED_FOR',
                'HTTP_X_FORWARDED',
                'HTTP_X_CLUSTER_CLIENT_IP',
                'HTTP_FORWARDED_FOR',
                'HTTP_FORWARDED',
                'REMOTE_ADDR'
            ];
            foreach ( $ip_headers as $header ) {
                $headerValue = ( isset( $_SERVER[$header] ) ? sanitize_text_field( wp_unslash( $_SERVER[$header] ) ) : '' );
                if ( !empty( $headerValue ) ) {
                    $ip_array = array_map( 'trim', explode( ',', $headerValue ) );
                    $visitor_ip = $ip_array[0];
                    break;
                }
            }
            // Get country data using visitor's IP
            $response = wp_remote_get( "https://get.geojs.io/v1/ip/country/{$visitor_ip}.json", [
                'timeout'   => 2,
                'sslverify' => true,
            ] );
            $locationData = [];
            if ( !is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) === 200 ) {
                $body = wp_remote_retrieve_body( $response );
                $locationData = ( $body ? json_decode( $body, true ) : [] );
            }
            $userData = [
                'country' => [
                    'name' => 'Unknown',
                    'icon' => $unknownIcon,
                ],
                'device'  => [
                    'name' => 'Unknown',
                    'icon' => $unknownIcon,
                ],
                'os'      => [
                    'name' => 'Unknown',
                    'icon' => $unknownIcon,
                ],
                'browser' => [
                    'name' => 'Unknown',
                    'icon' => $unknownIcon,
                ],
            ];
            // Set country if available
            if ( $locationData && isset( $locationData['name'], $locationData['country'] ) ) {
                $userData['country'] = [
                    'name' => $locationData['name'],
                    'icon' => $baseIconPath . 'flags/4x3/' . strtolower( $locationData['country'] ) . '.svg',
                ];
            }
            // Set device type
            foreach ( $platformData['devices'] as $platform => $data ) {
                if ( self::isPlatform( $platform ) ) {
                    $userData['device'] = [
                        'name' => $data['name'],
                        'icon' => $baseIconPath . $data['icon'],
                    ];
                    break;
                }
            }
            // Set OS
            foreach ( $platformData['os'] as $platform => $data ) {
                if ( self::isPlatform( $platform ) ) {
                    $userData['os'] = [
                        'name' => $data['name'],
                        'icon' => $baseIconPath . $data['icon'],
                    ];
                    break;
                }
            }
            // Set browser
            foreach ( $platformData['browsers'] as $platform => $data ) {
                if ( self::isPlatform( $platform ) ) {
                    $userData['browser'] = [
                        'name' => $data['name'],
                        'icon' => $baseIconPath . $data['icon'],
                    ];
                    break;
                }
            }
            return $userData;
        }

        public static function getDomainFromUrl( $url ) {
            $url = trim( (string) $url );
            if ( $url === '' ) {
                return '';
            }
            // Strip protocol
            $url = preg_replace( '#^\\s*https?://#i', '', $url );
            // Strip path/query/fragment by parsing as host
            $host = wp_parse_url( 'http://' . $url, PHP_URL_HOST );
            // ensure host context
            $host = ( $host ?: $url );
            // Lowercase, strip leading www., trailing dot
            $host = strtolower( $host );
            $host = preg_replace( '#^www\\.#i', '', $host );
            $host = rtrim( $host, '.' );
            // Normalize IDN to ASCII if possible
            if ( function_exists( 'idn_to_ascii' ) ) {
                $idn = idn_to_ascii( $host, 0, ( defined( 'INTL_IDNA_VARIANT_UTS46' ) ? INTL_IDNA_VARIANT_UTS46 : 0 ) );
                if ( $idn ) {
                    $host = $idn;
                }
            }
            return $host;
        }

        private static function parseNestedKey( $key ) {
            $keys = preg_split(
                '/\\]\\[|\\[|\\]/',
                $key,
                -1,
                PREG_SPLIT_NO_EMPTY
            );
            return $keys;
        }

        private function arrayMergeRecursiveDistinct( array &$array1, array &$array2 ) {
            $merged = $array1;
            foreach ( $array2 as $key => &$value ) {
                if ( is_array( $value ) && isset( $merged[$key] ) && is_array( $merged[$key] ) ) {
                    $merged[$key] = $this->arrayMergeRecursiveDistinct( $merged[$key], $value );
                } else {
                    $merged[$key] = $value;
                }
            }
            return $merged;
        }

    }

    // Init Plugin after WordPress is fully loaded
    add_action( 'init', function () {
        new \DaftPlug\Progressify\Plugin();
    } );
}