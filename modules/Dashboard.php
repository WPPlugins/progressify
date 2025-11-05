<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\Plugin;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Dashboard {
    public function __construct() {
        add_action( 'admin_init', [$this, 'createPwaUsersTable'] );
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
    }

    public function createPwaUsersTable() {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_pwa_users';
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
        register_rest_route( Plugin::$pluginSlug, '/upsertPwaUser', [
            'methods'             => 'PUT',
            'callback'            => [$this, 'upsertPwaUser'],
            'permission_callback' => '__return_true',
        ] );
        register_rest_route( Plugin::$pluginSlug, '/fetchPwaUsersData', [
            'methods'             => 'GET',
            'callback'            => [$this, 'fetchPwaUsersData'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
        register_rest_route( Plugin::$pluginSlug, '/fetchPwaScoreData', [
            'methods'             => 'GET',
            'callback'            => [$this, 'fetchPwaScoreData'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function upsertPwaUser( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_pwa_users';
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
        $userData = Plugin::getUserData();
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
        $wpdb->progressify_pwa_users_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_pwa_users';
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
            'generateMobileApps'              => [
                'weight'    => 10,
                'condition' => !Plugin::getSetting( 'webAppManifest[advancedFeatures][relatedApplications][0][platform]' ) || !Plugin::getSetting( 'webAppManifest[advancedFeatures][relatedApplications][0][id]' ),
                'title'     => esc_html__( 'Generate Android and iOS mobile apps', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-5 fill-current text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M256 32C132.26 32 32 132.26 32 256s100.26 224 224 224 224-100.26 224-224S379.74 32 256 32zm-85 321.89a15.48 15.48 0 01-13.46 7.65 14.91 14.91 0 01-7.86-2.16 15.48 15.48 0 01-5.6-21.21l15.29-25.42a8.73 8.73 0 017.54-4.3h2.26c11.09 0 18.85 6.67 21.11 13.13zm129.45-50l-100.13.11h-66.55a15.46 15.46 0 01-15.51-16.15c.32-8.4 7.65-14.76 16-14.76h48.24l57.19-97.35-18.52-31.55C217 137 218.85 127.52 226 123a15.57 15.57 0 0121.87 5.17l9.9 16.91h.11l9.91-16.91A15.58 15.58 0 01289.6 123c7.11 4.52 8.94 14 4.74 21.22l-18.52 31.55-18 30.69-39.09 66.66v.11h57.61c7.22 0 16.27 3.88 19.93 10.12l.32.65c3.23 5.49 5.06 9.26 5.06 14.75a13.82 13.82 0 01-1.17 5.17zm77.75.11h-27.11v.11l19.82 33.71a15.8 15.8 0 01-5.17 21.53 15.53 15.53 0 01-8.08 2.27A15.71 15.71 0 01344.2 354l-29.29-49.86-18.2-31L273.23 233a38.35 38.35 0 01-.65-38c4.64-8.19 8.19-10.34 8.19-10.34L333 273h44.91c8.4 0 15.61 6.46 16 14.75A15.65 15.65 0 01378.23 304z" /></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#androidAndIosPlan',
                ],
            ],
            'https'                           => [
                'weight'    => 10,
                'condition' => !is_ssl(),
                'title'     => esc_html__( 'Enable secure HTTPS on your server', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>',
                'action'    => [
                    'tooltip' => esc_html__( 'It appears you do not have a secure HTTPS server and PWA requires HTTPS connection to function correctly. Please set up it on your server or contact to your hosting provider to enable it for you.', 'progressify' ),
                ],
            ],
            'appIcon'                         => [
                'weight'    => 10,
                'condition' => !Plugin::getSetting( 'webAppManifest[appIdentity][appIcon]' ),
                'title'     => esc_html__( 'Upload or select your PWA App Icon', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#settingAppIcon',
                ],
            ],
            'appName'                         => [
                'weight'    => 10,
                'condition' => !Plugin::getSetting( 'webAppManifest[appIdentity][appName]' ),
                'title'     => esc_html__( 'Define your PWA web app Name', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 7 4 4 20 4 20 7"/><line x1="9" x2="15" y1="20" y2="20"/><line x1="12" x2="12" y1="4" y2="20"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#settingAppName',
                ],
            ],
            'shortName'                       => [
                'weight'    => 10,
                'condition' => !Plugin::getSetting( 'webAppManifest[appIdentity][shortName]' ),
                'title'     => esc_html__( 'Define your PWA web app Short Name', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 15 4-8 4 8"/><path d="M4 13h6"/><circle cx="18" cy="12" r="3"/><path d="M21 9v6"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#settingShortName',
                ],
            ],
            'categories'                      => [
                'weight'    => 5,
                'condition' => !Plugin::getSetting( 'webAppManifest[appIdentity][categories]' ),
                'title'     => esc_html__( 'Choose your PWA web app categories', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.3 10a.7.7 0 0 1-.626-1.079L11.4 3a.7.7 0 0 1 1.198-.043L16.3 8.9a.7.7 0 0 1-.572 1.1Z"/><rect x="3" y="14" width="7" height="7" rx="1"/><circle cx="17.5" cy="17.5" r="3.5"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#settingCategories',
                ],
            ],
            'appShortcuts'                    => [
                'weight'    => 5,
                'condition' => !Plugin::getSetting( 'webAppManifest[advancedFeatures][appShortcuts][0][name]' ) || !Plugin::getSetting( 'webAppManifest[advancedFeatures][appShortcuts][0][path]' ),
                'title'     => esc_html__( 'Add Shortcuts to your PWA web app', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"/><path d="m21 3-9 9"/><path d="M15 3h6v6"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#settingAppShortcuts',
                ],
            ],
            'installationPrompts'             => [
                'weight'    => 5,
                'condition' => Plugin::getSetting( 'installation[prompts][feature]' ) !== 'on',
                'title'     => esc_html__( 'Enable PWA Installation Prompts', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#subsectionInstallationPrompts',
                ],
            ],
            'installationOverlays'            => [
                'condition' => Plugin::getSetting( 'installation[prompts][feature]' ) == 'on' && (Plugin::getSetting( 'installation[prompts][types][banner][feature]' ) !== 'on' && Plugin::getSetting( 'installation[prompts][types][snackbar][feature]' ) !== 'on' && Plugin::getSetting( 'installation[prompts][types][menu][feature]' ) !== 'on' && Plugin::getSetting( 'installation[prompts][types][feed][feature]' ) !== 'on' && Plugin::getSetting( 'installation[prompts][types][blog][feature]' ) !== 'on' && Plugin::getSetting( 'installation[prompts][types][checkout][feature]' ) !== 'on'),
                'title'     => esc_html__( 'Enable one of the PWA Installation Overlays', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M12 7v6"/><path d="M9 10h6"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#settingPromptsOverlays',
                ],
            ],
            'offlineCache'                    => [
                'weight'    => 5,
                'condition' => Plugin::getSetting( 'offlineUsage[cache][feature]' ) !== 'on',
                'title'     => esc_html__( 'Enable Offline Cache for your PWA', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h.01"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/><path d="M5 12.859a10 10 0 0 1 5.17-2.69"/><path d="M19 12.859a10 10 0 0 0-2.007-1.523"/><path d="M2 8.82a15 15 0 0 1 4.177-2.643"/><path d="M22 8.82a15 15 0 0 0-11.288-3.764"/><path d="m2 2 20 20"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#subsectionOfflineCache',
                ],
            ],
            'advancedWebCapabilities'         => [
                'weight'    => 5,
                'condition' => Plugin::getSetting( 'appCapabilities[advancedWebCapabilities][feature]' ) !== 'on',
                'title'     => esc_html__( 'Enable Advanced Web Capabilities for your PWA', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 17v4"/><path d="m15.2 4.9-.9-.4"/><path d="m15.2 7.1-.9.4"/><path d="m16.9 3.2-.4-.9"/><path d="m16.9 8.8-.4.9"/><path d="m19.5 2.3-.4.9"/><path d="m19.5 9.7-.4-.9"/><path d="m21.7 4.5-.9.4"/><path d="m21.7 7.5-.9-.4"/><path d="M22 13v2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7"/><path d="M8 21h8"/><circle cx="18" cy="6" r="3"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#subsectionAdvancedWebCapabilities',
                ],
            ],
            'backgroundSync'                  => [
                'weight'    => 5,
                'condition' => Plugin::getSetting( 'appCapabilities[advancedWebCapabilities][feature]' ) == 'on' && Plugin::getSetting( 'appCapabilities[advancedWebCapabilities][backgroundSync]' ) !== 'on',
                'title'     => esc_html__( 'Enable the Background Sync feature', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#settingBackgroundSync',
                ],
            ],
            'periodicBackgroundSync'          => [
                'weight'    => 5,
                'condition' => Plugin::getSetting( 'appCapabilities[advancedWebCapabilities][feature]' ) == 'on' && Plugin::getSetting( 'appCapabilities[advancedWebCapabilities][periodicBackgroundSync]' ) !== 'on',
                'title'     => esc_html__( 'Enable the Periodic Background Sync feature', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v6h6"/><path d="M21 12A9 9 0 0 0 6 5.3L3 8"/><path d="M21 22v-6h-6"/><path d="M3 12a9 9 0 0 0 15 6.7l3-2.7"/><circle cx="12" cy="12" r="1"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#settingPeriodicBackgroundSync',
                ],
            ],
            'pushNotificationsPromptOrButton' => [
                'weight'    => 5,
                'condition' => Plugin::getSetting( 'pushNotifications[prompt][feature]' ) !== 'on' && Plugin::getSetting( 'pushNotifications[button][feature]' ) !== 'on',
                'title'     => esc_html__( 'Enable Push Notifications Prompt or Button', 'progressify' ),
                'icon'      => '<svg class="shrink-0 size-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/></svg>',
                'action'    => [
                    'findAndHighlightElement' => '#subsectionPushPrompt',
                ],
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
