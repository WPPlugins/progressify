<?php

/*
Plugin Name: Progressify
Description: Empower your website with Progressive Web App (PWA) features and give it a true app-like experience with install prompts, offline access, push notifications, advanced UI components, powerful web capabilities, detailed analytics, & more.
Plugin URI: https://daftplug.com/progressify/
Version: 1.6.1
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
    /*
     * Composer dedupes its autoloaded function files through
     * $GLOBALS['__composer_autoload_files'], a global every plugin on the site
     * shares, keyed by a hash of the package and file rather than of the vendor
     * directory. So if another plugin claims symfony/deprecation-contracts' key
     * first with a scoped vendor build - one that renames the function into its
     * own namespace - our copy is skipped and the global trigger_deprecation()
     * never gets defined. guzzlehttp/psr7 calls it while building any request
     * carrying a non-string header, which is every push send, and the whole
     * request dies with "Call to undefined function trigger_deprecation()".
     * Loading our copy directly costs nothing: the file guards itself.
     */
    if ( !function_exists( 'trigger_deprecation' ) ) {
        $progressify_deprecation_contracts_path = __DIR__ . '/vendor/symfony/deprecation-contracts/function.php';
        if ( file_exists( $progressify_deprecation_contracts_path ) ) {
            require_once $progressify_deprecation_contracts_path;
        }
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
                    'premium_suffix'                 => 'Pro',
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
    // No trials anywhere: Pro is enabled from daftplug.com. Removing the
    // 'trial' config only clears the SDK's own trial-days value — it still
    // offers a trial whenever the API has told it the plan has one, which is
    // what kept the "Start Trial" menu item and its counter alive. This is the
    // supported way to refuse, and it also stops the promotion re-arming.
    \DaftPlug\Progressify\progressify_pro()->add_filter( 'show_trial', '__return_false' );
    // The promotion is a sticky notice, so an install that already saw one
    // keeps it until it is retracted. Clear it once rather than waiting for a
    // user to dismiss something we no longer offer.
    add_action( 'admin_init', function () {
        if ( get_option( 'progressify_trial_retracted' ) ) {
            return;
        }
        // FS_Admin_Notices::instance() is a singleton keyed on the slug, so this
        // is the same manager the SDK built during init; Freemius keeps its own
        // reference private and exposes no getter.
        if ( class_exists( 'FS_Admin_Notices' ) ) {
            \FS_Admin_Notices::instance( 'progressify' )->remove_sticky( 'trial_promotion' );
        }
        update_option( 'progressify_trial_retracted', 1, false );
    } );
    // Signal that SDK was initiated.
    do_action( 'progressify_pro_loaded' );
    // Define Constants
    define( 'PROGRESSIFY_VERSION', '1.6.1' );
    define( 'PROGRESSIFY_FILE', __FILE__ );
    define( 'PROGRESSIFY_BASENAME', plugin_basename( __FILE__ ) );
    define( 'PROGRESSIFY_DIR_URL', plugin_dir_url( __FILE__ ) );
    define( 'PROGRESSIFY_DIR_PATH', plugin_dir_path( __FILE__ ) );
    define( 'PROGRESSIFY_UPLOAD_DIR', trailingslashit( wp_upload_dir()['basedir'] ) . 'progressify/' );
    define( 'PROGRESSIFY_UPLOAD_URL', trailingslashit( wp_upload_dir()['baseurl'] ) . 'progressify/' );
    // Include Helpers
    require_once PROGRESSIFY_DIR_PATH . 'includes/helpers/ClientDetails.php';
    require_once PROGRESSIFY_DIR_PATH . 'includes/helpers/Utils.php';
    // Include Admin
    require_once PROGRESSIFY_DIR_PATH . 'includes/admin/Admin.php';
    // Include Features
    require_once PROGRESSIFY_DIR_PATH . 'includes/features/Features.php';
    // Activation
    register_activation_hook( PROGRESSIFY_FILE, function () {
        Features\Metrics\PwaUsersAnalytics::createPwaUsersTable();
        Features\PushNotifications\Subscription::createSubscribersTable();
    } );
    // Deactivation
    register_deactivation_hook( PROGRESSIFY_FILE, function () {
        flush_rewrite_rules();
        wp_clear_scheduled_hook( 'progressify_process_push_queue' );
        wp_clear_scheduled_hook( 'progressify_push_queue_watch' );
    } );
    // The batch sender is Pro-only. If a site drops back to the free build, the
    // custom cron interval goes with it, so clear any events left behind before
    // WP-Cron runs.
    add_action( 'plugins_loaded', function () {
        if ( class_exists( \DaftPlug\Progressify\Features\PushNotifications\Queue::class, false ) ) {
            return;
        }
        wp_clear_scheduled_hook( 'progressify_process_push_queue' );
        wp_clear_scheduled_hook( 'progressify_push_queue_watch' );
    }, 0 );
    // One pass over stored analytics and subscriber rows, from wp-admin only so
    // a front-end visit does not wait on it. The option stops it once every
    // table has been visited. A short lock keeps two admin requests from
    // walking the same rows together.
    add_action( 'admin_init', ['\\DaftPlug\\Progressify\\Helpers\\ClientDetails', 'maybeNormalizeStoredRows'] );
    // Initialize Admin and Features
    add_action( 'init', function () {
        new Admin();
        new Features();
    } );
}