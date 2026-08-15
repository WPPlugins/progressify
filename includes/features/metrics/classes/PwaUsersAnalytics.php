<?php

namespace DaftPlug\Progressify\Features\Metrics;

use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class PwaUsersAnalytics {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [$this, 'loadPwaTracker'] );
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
    }

    public function loadPwaTracker() {
        Utils::enqueueUaDetector();
        Utils::enqueueRestNonce();
        $dependencies = ['progressify-ua-detector', 'progressify-rest-nonce'];
        wp_enqueue_script(
            'progressify-pwa-tracker',
            plugins_url( 'assets/js/pwaTracker.js', PROGRESSIFY_FILE ),
            $dependencies,
            PROGRESSIFY_VERSION,
            false
        );
        $dependencies[] = 'progressify-pwa-tracker';
        wp_localize_script( 'progressify-pwa-tracker', 'progressify_pwa_tracker_js_vars', [
            'restUrl' => esc_url_raw( get_rest_url() ),
        ] );
    }

    public function registerRoutes() {
        Utils::registerRestNonceRoute();
        register_rest_route( 'progressify/v1', '/pwa-users/upsert', [
            'methods'             => 'PUT',
            'callback'            => [$this, 'upsertPwaUser'],
            'permission_callback' => '__return_true',
        ] );
        register_rest_route( 'progressify/v1', '/pwa-users/fetch', [
            'methods'             => 'GET',
            'callback'            => [$this, 'fetchPwaUsersData'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public static function createPwaUsersTable() {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . 'progressify_pwa_users';
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->progressify_pwa_users_table} (\n          id bigint(20) NOT NULL AUTO_INCREMENT,\n          pwa_user_id varchar(191) NULL,\n          country_name varchar(100) NULL,\n          country_icon varchar(255) NULL,\n          device_name varchar(100) NULL,\n          device_icon varchar(255) NULL,\n          os_name varchar(100) NULL,\n          os_icon varchar(255) NULL,\n          browser_name varchar(100) NULL,\n          browser_icon varchar(255) NULL,\n          wp_user_id bigint(20) UNSIGNED NULL,\n          first_open_date datetime DEFAULT CURRENT_TIMESTAMP,\n          last_open_date datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,\n          PRIMARY KEY (id),\n          UNIQUE KEY unique_pwa_user_id (pwa_user_id),\n          KEY idx_last_open_date (last_open_date),\n          KEY idx_wp_user (wp_user_id)\n        ) {$charset_collate};";
        $wp_upgrade_lib = path_join( ABSPATH, 'wp-admin/includes/upgrade.php' );
        if ( file_exists( $wp_upgrade_lib ) ) {
            require_once $wp_upgrade_lib;
        }
        dbDelta( $sql );
    }

    /**
     * Whether the PWA users table has been created yet.
     *
     * Cached for an hour, the same bucket every caller here has always used.
     */
    private static function tableExists() {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . 'progressify_pwa_users';
        $table_exists_cache_key = 'progressify_table_exists_' . md5( $wpdb->progressify_pwa_users_table );
        $tableExists = wp_cache_get( $table_exists_cache_key, 'progressify' );
        if ( false === $tableExists ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $tableExists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->progressify_pwa_users_table ) );
            wp_cache_set(
                $table_exists_cache_key,
                $tableExists,
                'progressify',
                3600
            );
        }
        return !empty( $tableExists );
    }

    /**
     * Count of PWA users seen in the last N days.
     *
     * Same window, query and cache bucket the REST endpoint uses, exposed for
     * surfaces that only need the number (the dashboard widget) and shouldn't
     * pay for the browser/installation breakdowns alongside it. Returns 0 when
     * the table hasn't been created yet.
     */
    public static function countActiveUsers( $days = 90 ) {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . 'progressify_pwa_users';
        if ( !self::tableExists() ) {
            return 0;
        }
        $since = gmdate( 'Y-m-d H:i:s', strtotime( '-' . (int) $days . ' days', current_time( 'timestamp' ) ) );
        $cache_key = 'progressify_active_users_' . md5( $since );
        $activeUsers = wp_cache_get( $cache_key, 'progressify' );
        if ( false === $activeUsers ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $activeUsers = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->progressify_pwa_users_table} WHERE last_open_date >= %s", $since ) );
            wp_cache_set(
                $cache_key,
                $activeUsers,
                'progressify',
                300
            );
        }
        return (int) $activeUsers;
    }

    /**
     * Daily first-open counts for the last N days, as returned by the database.
     *
     * Only days that saw an install come back, oldest first. Empty when the
     * table hasn't been created yet.
     */
    public static function getInstallationRows( $days = 30 ) {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . 'progressify_pwa_users';
        if ( !self::tableExists() ) {
            return [];
        }
        $since = gmdate( 'Y-m-d H:i:s', strtotime( '-' . max( 1, (int) $days ) . ' days', current_time( 'timestamp' ) ) );
        $cache_key = 'progressify_installations' . md5( $since );
        $installations = wp_cache_get( $cache_key, 'progressify' );
        if ( false === $installations ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $installations = ( $wpdb->get_results( $wpdb->prepare( "SELECT DATE(first_open_date) as date, COUNT(*) as count FROM {$wpdb->progressify_pwa_users_table} WHERE first_open_date >= %s GROUP BY DATE(first_open_date) ORDER BY date ASC", $since ) ) ?: [] );
            wp_cache_set(
                $cache_key,
                $installations,
                'progressify',
                300
            );
            // Cache for 5 minutes
        }
        return $installations;
    }

    /**
     * New PWA users per day over the last N days, zero-filled and oldest first.
     *
     * The raw rows skip days with no installs, which makes for a misleading
     * chart, so the gaps are filled here. Shares the query and cache bucket with
     * the REST payload's `installations`.
     *
     * @return array<string, int> Site-local Y-m-d date => number of new users.
     */
    public static function getDailyInstalls( $days = 30 ) {
        $days = max( 1, (int) $days );
        $now = current_time( 'timestamp' );
        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $series[gmdate( 'Y-m-d', strtotime( '-' . $i . ' days', $now ) )] = 0;
        }
        foreach ( self::getInstallationRows( $days ) as $row ) {
            $date = ( isset( $row->date ) ? (string) $row->date : '' );
            if ( isset( $series[$date] ) ) {
                $series[$date] = (int) $row->count;
            }
        }
        return $series;
    }

    public function upsertPwaUser( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . 'progressify_pwa_users';
        $pwaUserId = sanitize_text_field( $request->get_param( 'pwaUserId' ) );
        $currentDate = current_time( 'mysql' );
        if ( empty( $pwaUserId ) ) {
            return new \WP_Error('invalid_data', 'PWA user ID is required', [
                'status' => 400,
            ]);
        }
        // Check if user exists with caching
        $cache_key = 'progressify_pwa_user_' . md5( $pwaUserId );
        $existing_pwa_user = wp_cache_get( $cache_key, 'progressify' );
        if ( false === $existing_pwa_user ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $existing_pwa_user = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->progressify_pwa_users_table} WHERE pwa_user_id = %s", $pwaUserId ) );
            wp_cache_set(
                $cache_key,
                $existing_pwa_user,
                'progressify',
                300
            );
            // Cache for 5 minutes
        }
        if ( $existing_pwa_user ) {
            // Update last_open_date for existing user
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $updated = $wpdb->update(
                $wpdb->progressify_pwa_users_table,
                [
                    'last_open_date' => $currentDate,
                ],
                [
                    'pwa_user_id' => $pwaUserId,
                ],
                ['%s'],
                ['%s']
            );
            if ( $updated === false ) {
                return new \WP_Error('update_failed', 'Failed to update PWA user: ' . $wpdb->last_error, [
                    'status' => 500,
                ]);
            }
            // Clear cache after update
            wp_cache_delete( $cache_key, 'progressify' );
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'Successfully updated PWA user',
                'type'    => 'update',
            ], 200);
        }
        // Get device data from client-side detection (avoids server-side caching issues)
        $clientDevice = $request->get_param( 'device' );
        $clientOs = $request->get_param( 'os' );
        $clientBrowser = $request->get_param( 'browser' );
        // Get country data server-side (IP-based, not affected by caching)
        $userData = Utils::getUserData();
        $data = [
            'pwa_user_id'     => $pwaUserId,
            'country_name'    => $userData['country']['name'],
            'country_icon'    => $userData['country']['icon'],
            'device_name'     => ( !empty( $clientDevice['name'] ) ? sanitize_text_field( $clientDevice['name'] ) : $userData['device']['name'] ),
            'device_icon'     => ( !empty( $clientDevice['icon'] ) ? sanitize_text_field( $clientDevice['icon'] ) : $userData['device']['icon'] ),
            'os_name'         => ( !empty( $clientOs['name'] ) ? sanitize_text_field( $clientOs['name'] ) : $userData['os']['name'] ),
            'os_icon'         => ( !empty( $clientOs['icon'] ) ? sanitize_text_field( $clientOs['icon'] ) : $userData['os']['icon'] ),
            'browser_name'    => ( !empty( $clientBrowser['name'] ) ? sanitize_text_field( $clientBrowser['name'] ) : $userData['browser']['name'] ),
            'browser_icon'    => ( !empty( $clientBrowser['icon'] ) ? sanitize_text_field( $clientBrowser['icon'] ) : $userData['browser']['icon'] ),
            'wp_user_id'      => ( get_current_user_id() ?: null ),
            'first_open_date' => $currentDate,
            'last_open_date'  => $currentDate,
        ];
        $formats = [
            '%s',
            // pwa_user_id
            '%s',
            // country_name
            '%s',
            // country_icon
            '%s',
            // device_name
            '%s',
            // device_icon
            '%s',
            // os_name
            '%s',
            // os_icon
            '%s',
            // browser_name
            '%s',
            // browser_icon
            '%d',
            // wp_user_id
            '%s',
            // first_open_date
            '%s',
        ];
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $inserted = $wpdb->insert( $wpdb->progressify_pwa_users_table, $data, $formats );
        if ( $inserted === false ) {
            return new \WP_Error('insert_failed', 'Failed to insert PWA user: ' . $wpdb->last_error, [
                'status' => 500,
            ]);
        }
        // Clear cache after insert
        wp_cache_delete( $cache_key, 'progressify' );
        return new \WP_REST_Response([
            'status'  => 'success',
            'message' => 'Successfully added new PWA user',
            'type'    => 'insert',
        ], 200);
    }

    public function fetchPwaUsersData() {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . 'progressify_pwa_users';
        try {
            $tableExists = self::tableExists();
            // Default empty response
            $response = [
                'status' => 'success',
                'data'   => [
                    'installations' => [],
                    'browsers'      => [],
                    'activeUsers'   => 0,
                ],
            ];
            // Only query if table exists
            if ( $tableExists ) {
                $nowTimestamp = current_time( 'timestamp' );
                $ninetyDaysAgo = gmdate( 'Y-m-d H:i:s', strtotime( '-90 days', $nowTimestamp ) );
                // Cache active users count
                $active_users_cache_key = 'progressify_active_users_' . md5( $ninetyDaysAgo );
                $activeUsers = wp_cache_get( $active_users_cache_key, 'progressify' );
                if ( false === $activeUsers ) {
                    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                    $activeUsers = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->progressify_pwa_users_table} WHERE last_open_date >= %s", $ninetyDaysAgo ) );
                    wp_cache_set(
                        $active_users_cache_key,
                        $activeUsers,
                        'progressify',
                        300
                    );
                    // Cache for 5 minutes
                }
                $installations = self::getInstallationRows( 30 );
                $response['data'] = [
                    'activeUsers'   => $activeUsers,
                    'installations' => $installations,
                ];
            }
            return new \WP_REST_Response($response, 200);
        } catch ( \Exception $e ) {
            return new \WP_REST_Response([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

}
