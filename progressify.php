<?php

/*
Plugin Name: Progressify
Description: Empower your website with Progressive Web App (PWA) features and give it a true app-like experience with install prompts, offline access, push notifications, advanced UI components, powerful web capabilities, detailed analytics, & more.
Plugin URI: https://daftplug.com/progressify/
Version: 1.2.4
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
    // Define Constants
    define( 'PROGRESSIFY_VERSION', '1.2.4' );
    define( 'PROGRESSIFY_FILE', __FILE__ );
    define( 'PROGRESSIFY_BASENAME', plugin_basename( __FILE__ ) );
    define( 'PROGRESSIFY_DIR_URL', plugin_dir_url( __FILE__ ) );
    define( 'PROGRESSIFY_DIR_PATH', plugin_dir_path( __FILE__ ) );
    define( 'PROGRESSIFY_UPLOAD_DIR', trailingslashit( wp_upload_dir()['basedir'] ) . 'progressify/' );
    define( 'PROGRESSIFY_UPLOAD_URL', trailingslashit( wp_upload_dir()['baseurl'] ) . 'progressify/' );
    // Include Helpers
    require_once PROGRESSIFY_DIR_PATH . 'includes/helpers/Utils.php';
    // Include Admin
    require_once PROGRESSIFY_DIR_PATH . 'includes/admin/Admin.php';
    // Include Features
    require_once PROGRESSIFY_DIR_PATH . 'includes/features/Features.php';
    // Activation
    register_activation_hook( PROGRESSIFY_FILE, function () {
        Features\Dashboard\PwaUsersAnalytics::createPwaUsersTable();
        Features\PushNotifications\Subscription::createSubscribersTable();
    } );
    // Deactivation
    register_deactivation_hook( PROGRESSIFY_FILE, function () {
        flush_rewrite_rules();
    } );
    // Initialize Admin and Features
    add_action( 'init', function () {
        new Admin();
        new Features();
    } );
}