<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\Helper\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Dashboard {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [$this, 'loadAsset'] );
        add_action( 'admin_init', [$this, 'createPwaUsersTable'] );
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
    }

    public function loadAsset() {
        $dependencies = [];
        wp_enqueue_script(
            'progressify-pwa-tracker',
            plugins_url( 'assets/js/pwaTracker.js', PROGRESSIFY_FILE ),
            $dependencies,
            PROGRESSIFY_VERSION,
            false
        );
        $dependencies[] = 'progressify-pwa-tracker';
        wp_localize_script( 'progressify-pwa-tracker', 'progressify_pwa_tracker_js_vars', [
            'restUrl'   => esc_url_raw( get_rest_url() ),
            'restNonce' => wp_create_nonce( 'wp_rest' ),
        ] );
    }

    public function createPwaUsersTable() {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . 'progressify_pwa_users';
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->progressify_pwa_users_table} (\r\n          id bigint(20) NOT NULL AUTO_INCREMENT,\r\n          pwa_user_id varchar(191) NULL,\r\n          country_name varchar(100) NULL,\r\n          country_icon varchar(255) NULL,\r\n          device_name varchar(100) NULL,\r\n          device_icon varchar(255) NULL,\r\n          os_name varchar(100) NULL,\r\n          os_icon varchar(255) NULL,\r\n          browser_name varchar(100) NULL,\r\n          browser_icon varchar(255) NULL,\r\n          wp_user_id bigint(20) UNSIGNED NULL,\r\n          first_open_date datetime DEFAULT CURRENT_TIMESTAMP,\r\n          last_open_date datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,\r\n          PRIMARY KEY (id),\r\n          UNIQUE KEY unique_pwa_user_id (pwa_user_id),\r\n          KEY idx_last_open_date (last_open_date),\r\n          KEY idx_wp_user (wp_user_id)\r\n        ) {$charset_collate};";
        $wp_upgrade_lib = path_join( ABSPATH, 'wp-admin/includes/upgrade.php' );
        if ( file_exists( $wp_upgrade_lib ) ) {
            require_once $wp_upgrade_lib;
        }
        dbDelta( $sql );
    }

    public function registerRoutes() {
        // Public endpoint - The user is automatically added to the database from frontend when they visit the site in PWA mode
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
        register_rest_route( 'progressify/v1', '/pwa-score/fetch', [
            'methods'             => 'GET',
            'callback'            => [$this, 'fetchPwaScoreData'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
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
        $userData = Utils::getUserData();
        $data = [
            'pwa_user_id'     => $pwaUserId,
            'country_name'    => $userData['country']['name'],
            'country_icon'    => $userData['country']['icon'],
            'device_name'     => $userData['device']['name'],
            'device_icon'     => $userData['device']['icon'],
            'os_name'         => $userData['os']['name'],
            'os_icon'         => $userData['os']['icon'],
            'browser_name'    => $userData['browser']['name'],
            'browser_icon'    => $userData['browser']['icon'],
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
            // Check if table exists with caching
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
                // Cache for 1 hour
            }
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
                // Cache installations data
                $installations_cache_key = 'progressify_installations' . md5( $ninetyDaysAgo );
                $installations = wp_cache_get( $installations_cache_key, 'progressify' );
                if ( false === $installations ) {
                    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                    $installations = ( $wpdb->get_results( "SELECT DATE(first_open_date) as date, COUNT(*) as count FROM {$wpdb->progressify_pwa_users_table} GROUP BY DATE(first_open_date) ORDER BY date ASC" ) ?: [] );
                    wp_cache_set(
                        $installations_cache_key,
                        $installations,
                        'progressify',
                        300
                    );
                    // Cache for 5 minutes
                }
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

    public function fetchPwaScoreData() {
        $allActionItems = [
            'getMobileApps'                   => [
                'weight'    => 10,
                'condition' => empty( Utils::getSetting( 'relatedApplications' ) ) || count( Utils::getSetting( 'relatedApplications' ) ) === 1 && empty( Utils::getSetting( 'relatedApplications' )[0]['platform'] ) && empty( Utils::getSetting( 'relatedApplications' )[0]['id'] ),
                'title'     => esc_html__( 'Get Android and iOS mobile apps', 'progressify' ),
                'icon'      => '<img class="size-4" src="' . plugins_url( 'assets/media/icons/operating-systems/androios.png', PROGRESSIFY_FILE ) . '" alt="Androios"/>',
                'link'      => admin_url( 'admin.php?page=progressify-get-mobile-apps' ),
            ],
            'https'                           => [
                'weight'    => 10,
                'condition' => !is_ssl(),
                'title'     => esc_html__( 'Enable secure HTTPS on your server', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>',
                'tooltip'   => esc_html__( 'It appears you do not have a secure HTTPS server and PWA requires HTTPS connection to function correctly. Please set up it on your server or contact to your hosting provider to enable it for you.', 'progressify' ),
            ],
            'appIcon'                         => [
                'weight'    => 10,
                'condition' => !Utils::getSetting( 'appIcon' ),
                'title'     => esc_html__( 'Upload or select your PWA App Icon', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>',
                'link'      => admin_url( 'admin.php?page=progressify-settings#/web-app-manifest/' ),
            ],
            'appName'                         => [
                'weight'    => 10,
                'condition' => !Utils::getSetting( 'appName' ),
                'title'     => esc_html__( 'Define your PWA App Name', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 7 4 4 20 4 20 7"/><line x1="9" x2="15" y1="20" y2="20"/><line x1="12" x2="12" y1="4" y2="20"/></svg>',
                'link'      => admin_url( 'admin.php?page=progressify-settings#/web-app-manifest/' ),
            ],
            'pwaAssets'                       => [
                'weight'    => 10,
                'condition' => !Utils::getContent( PROGRESSIFY_UPLOAD_DIR . 'pwa-icons/icon-rounded.png' ),
                'title'     => esc_html__( 'Generate PWA Assets (Maskable Icon, Splash Screens, QR Installation)', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M14 2v5a1 1 0 0 0 1 1h5"/><circle cx="10" cy="12" r="2"/><path d="m20 17-1.296-1.296a2.41 2.41 0 0 0-3.408 0L9 22"/></svg>',
                'link'      => admin_url( 'admin.php?page=progressify-settings#/web-app-manifest/' ),
                'tooltip'   => esc_html__( 'It appears PWA assets are not generated. Please go to the Web App Manifest settings and choose App Icon and Background Color so that Progressify will try to re-generate your PWA assets.', 'progressify' ),
            ],
            'serviceWorker'                   => [
                'weight'    => 10,
                'condition' => !Utils::getContent( PROGRESSIFY_UPLOAD_DIR . 'scripts/serviceworker.js' ),
                'title'     => esc_html__( 'Generate ServiceWorker and make it accessible', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.852 14.772-.383.923"/><path d="M13.148 14.772a3 3 0 1 0-2.296-5.544l-.383-.923"/><path d="m13.148 9.228.383-.923"/><path d="m13.53 15.696-.382-.924a3 3 0 1 1-2.296-5.544"/><path d="m14.772 10.852.923-.383"/><path d="m14.772 13.148.923.383"/><path d="M4.5 10H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-.5"/><path d="M4.5 14H4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2h-.5"/><path d="M6 18h.01"/><path d="M6 6h.01"/><path d="m9.228 10.852-.923-.383"/><path d="m9.228 13.148-.923.383"/></svg>',
                'link'      => admin_url( 'admin.php?page=progressify-settings' ),
                'tooltip'   => esc_html__( 'It appears the ServiceWorker is not generated and accessible. Please go to the settings and Progressify will automatically try to re-generate ServiceWorker.', 'progressify' ),
            ],
            'categories'                      => [
                'weight'    => 5,
                'condition' => !Utils::getSetting( 'categories' ),
                'title'     => esc_html__( 'Choose your PWA web app categories', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.3 10a.7.7 0 0 1-.626-1.079L11.4 3a.7.7 0 0 1 1.198-.043L16.3 8.9a.7.7 0 0 1-.572 1.1Z"/><rect x="3" y="14" width="7" height="7" rx="1"/><circle cx="17.5" cy="17.5" r="3.5"/></svg>',
                'link'      => admin_url( 'admin.php?page=progressify-settings#/web-app-manifest/' ),
            ],
            'installationOverlays'            => [
                'condition' => Utils::getSetting( 'installationPromptsOverlayBanner' ) !== 'on' && Utils::getSetting( 'installationPromptsOverlaySnackbar' ) !== 'on' && Utils::getSetting( 'installationPromptsOverlayMenu' ) !== 'on' && Utils::getSetting( 'installationPromptsOverlayFeed' ) !== 'on' && Utils::getSetting( 'installationPromptsOverlayBlog' ) !== 'on' && Utils::getSetting( 'installationPromptsOverlayCheckout' ) !== 'on',
                'title'     => esc_html__( 'Enable one of the Installation Prompts', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M12 7v6"/><path d="M9 10h6"/></svg>',
                'link'      => admin_url( 'admin.php?page=progressify-settings#/installation/' ),
            ],
            'pushNotificationsPromptOrButton' => [
                'weight'    => 5,
                'condition' => Utils::getSetting( 'pushPrompt' ) !== 'on' && Utils::getSetting( 'pushButton' ) !== 'on',
                'title'     => esc_html__( 'Enable Push Notification Prompt or Button', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/></svg>',
                'link'      => admin_url( 'admin.php?page=progressify-settings#/push-notifications/' ),
            ],
        ];
        $definedWeight = 0;
        $itemsWithoutWeight = 0;
        foreach ( $allActionItems as $item ) {
            if ( isset( $item['weight'] ) ) {
                $definedWeight += $item['weight'];
            } else {
                $itemsWithoutWeight++;
            }
        }
        // Calculate default weight for remaining items
        $remainingWeight = 100 - $definedWeight;
        $defaultWeight = ( $itemsWithoutWeight > 0 ? $remainingWeight / $itemsWithoutWeight : 0 );
        // Assign default weight to items without defined weight
        foreach ( $allActionItems as $key => &$item ) {
            if ( !isset( $item['weight'] ) ) {
                $item['weight'] = $defaultWeight;
            }
        }
        // Filter action items that need attention (where condition is true)
        $actionItems = array_filter( $allActionItems, function ( $item ) {
            return $item['condition'];
        } );
        // Calculate weighted score
        $completedWeight = array_reduce( array_keys( $allActionItems ), function ( $carry, $key ) use($actionItems, $allActionItems) {
            // If item is not in actionItems (meaning condition is false/completed),
            // add its weight to the completed weight
            if ( !isset( $actionItems[$key] ) ) {
                $carry += $allActionItems[$key]['weight'];
            }
            return $carry;
        }, 0 );
        // Calculate score percentage based on weights
        $scorePercent = $completedWeight;
        // Round to 2 decimal places to avoid floating point precision issues
        $scorePercent = round( $scorePercent, 2 );
        // Determine score result based on percentage
        if ( $scorePercent >= 100 ) {
            $scoreResult = 'Excellent';
        } elseif ( $scorePercent >= 50 ) {
            $scoreResult = 'Good';
        } elseif ( $scorePercent >= 25 ) {
            $scoreResult = 'Average';
        } else {
            $scoreResult = 'Bad';
        }
        $response = [
            'status' => 'success',
            'data'   => [
                'scoreResult'  => $scoreResult,
                'scorePercent' => $scorePercent,
            ],
        ];
        return new \WP_REST_Response($response, 200);
    }

}
