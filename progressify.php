<?php

/*
Plugin Name: Progressify
Description: Empower your website with Progressive Web App (PWA) features and give it a true app-like experience with install prompts, offline access, push notifications, advanced UI components, powerful web capabilities, detailed analytics, & more.
Plugin URI: https://daftplug.com/progressify/
Version: 1.1.1
Author: DaftPlug
Author URI: https://daftplug.com/
License: GPLv3
Text Domain: progressify
Domain Path: /languages
Requires at least: 5.0
Requires PHP: 7.4
*/
namespace DaftPlug\Progressify;

if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( function_exists( '\\DaftPlug\\Progressify\\progressify_pro' ) ) {
    \DaftPlug\Progressify\progressify_pro()->set_basename( false, __FILE__ );
} else {
    $progressify_autoload_path = __DIR__ . '/vendor/autoload.php';
    if ( file_exists( $progressify_autoload_path ) ) {
        require_once $progressify_autoload_path;
    }
    // Init Freemius SDK
    if ( !function_exists( '\\DaftPlug\\Progressify\\progressify_pro' ) ) {
        // Create a helper function for easy SDK access.
        function progressify_pro() {
            global $progressify_pro;
            if ( !isset( $progressify_pro ) ) {
                // Include Freemius SDK.
                // SDK is auto-loaded through composer
                $progressify_pro = \fs_dynamic_init( [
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
                        'pricing'    => true,
                        'contact'    => true,
                        'account'    => true,
                        'support'    => true,
                        'addons'     => false,
                    ],
                    'is_live'                        => true,
                ] );
            }
            return $progressify_pro;
        }

    }
    // Init Freemius.
    \DaftPlug\Progressify\progressify_pro();
    // Signal that SDK was initiated.
    do_action( 'progressify_pro_loaded' );
    // Init Plugin after WordPress is fully loaded
    add_action( 'init', function () {
        // Define plugin constants
        define( 'PROGRESSIFY_VERSION', get_plugin_data( __FILE__ )['Version'] );
        define( 'PROGRESSIFY_FILE', __FILE__ );
        define( 'PROGRESSIFY_BASENAME', plugin_basename( __FILE__ ) );
        define( 'PROGRESSIFY_DIR_URL', plugin_dir_url( __FILE__ ) );
        define( 'PROGRESSIFY_DIR_PATH', plugin_dir_path( __FILE__ ) );
        define( 'PROGRESSIFY_UPLOAD_DIR', trailingslashit( wp_upload_dir()['basedir'] ) . 'progressify/' );
        define( 'PROGRESSIFY_UPLOAD_URL', trailingslashit( wp_upload_dir()['baseurl'] ) . 'progressify/' );
        // Include Helpers
        require_once PROGRESSIFY_DIR_PATH . 'includes/helpers/Utils.php';
        // Init Dashboard
        require_once PROGRESSIFY_DIR_PATH . 'includes/modules/Dashboard.php';
        $Dashboard = new Module\Dashboard();
        // Init Web App Manifest
        require_once PROGRESSIFY_DIR_PATH . 'includes/modules/WebAppManifest.php';
        $WebAppManifest = new Module\WebAppManifest();
        // Init Installation
        require_once PROGRESSIFY_DIR_PATH . 'includes/modules/Installation.php';
        $Installation = new Module\Installation();
        // Init Offline Usage
        require_once PROGRESSIFY_DIR_PATH . 'includes/modules/OfflineUsage.php';
        $OfflineUsage = new Module\OfflineUsage();
        // Init UI Components
        require_once PROGRESSIFY_DIR_PATH . 'includes/modules/UiComponents.php';
        $UiComponents = new Module\UiComponents();
        // Init App Capabilities
        require_once PROGRESSIFY_DIR_PATH . 'includes/modules/AppCapabilities.php';
        $AppCapabilities = new Module\AppCapabilities();
        // Init Push Notifications
        require_once PROGRESSIFY_DIR_PATH . 'includes/modules/PushNotifications.php';
        $PushNotifications = new Module\PushNotifications();
        // Init Admin
        require_once PROGRESSIFY_DIR_PATH . 'includes/admin/Admin.php';
        new Admin(
            $Dashboard ?? null,
            $WebAppManifest ?? null,
            $Installation ?? null,
            $OfflineUsage ?? null,
            $UiComponents ?? null,
            $AppCapabilities ?? null,
            $PushNotifications ?? null
        );
    } );
}