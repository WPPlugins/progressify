<?php

namespace DaftPlug\Progressify\Features\PushNotifications;

use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Features\PushNotifications;
use DaftPlug\Progressify\Features\PushNotifications\Notifications;
use DaftPlug\Progressify\Helpers\ClientDetails;
use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Subscription {
    public function __construct() {
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
        add_action( 'wp_enqueue_scripts', [$this, 'loadSubscriptionAssets'] );
    }

    public function registerRoutes() {
        Utils::registerRestNonceRoute();
        register_rest_route( 'progressify/v1', '/push-subscription/add', [
            'methods'             => 'POST',
            'callback'            => [$this, 'addSubscription'],
            'permission_callback' => '__return_true',
        ] );
        register_rest_route( 'progressify/v1', '/push-subscription/update', [
            'methods'             => 'PUT',
            'callback'            => [$this, 'updateSubscription'],
            'permission_callback' => '__return_true',
        ] );
        register_rest_route( 'progressify/v1', '/push-subscription/sync', [
            'methods'             => 'POST',
            'callback'            => [$this, 'syncSubscription'],
            'permission_callback' => '__return_true',
        ] );
        register_rest_route( 'progressify/v1', '/push-subscription/remove', [
            'methods'             => 'DELETE',
            'callback'            => [$this, 'removeSubscription'],
            'permission_callback' => '__return_true',
        ] );
        register_rest_route( 'progressify/v1', '/push-subscribers/fetch', [
            'methods'             => 'GET',
            'callback'            => [$this, 'fetchPushNotificationsSubscribers'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function loadSubscriptionAssets() {
        if ( Utils::getSetting( 'pushControlsLoggedInOnly' ) == 'on' && !is_user_logged_in() ) {
            return;
        }
        Utils::enqueueUaDetector();
        Utils::enqueueRestNonce();
        $dependencies = ['progressify-ua-detector', 'progressify-rest-nonce'];
        wp_enqueue_script(
            'progressify-push-subscription-manager',
            plugins_url( 'assets/js/pushSubscriptionManager.js', PROGRESSIFY_FILE ),
            $dependencies,
            PROGRESSIFY_VERSION,
            true
        );
        $dependencies[] = 'progressify-push-subscription-manager';
        wp_localize_script( 'progressify-push-subscription-manager', 'progressify_push_subscription_manager_js_vars', [
            'restUrl'        => esc_url_raw( get_rest_url() ),
            'vapidPublicKey' => PushNotifications::getVapidKeys()['publicKey'],
            'wpUserId'       => get_current_user_id(),
        ] );
        // Push Button
        if ( Utils::getSetting( 'pushButton' ) == 'on' ) {
            wp_enqueue_script(
                'progressify-push-button',
                plugins_url( 'assets/js/pushButton.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            $dependencies[] = 'progressify-push-button';
            wp_set_script_translations( 'progressify-push-button', 'progressify' );
            wp_localize_script( 'progressify-push-button', 'progressify_push_button_js_vars', [
                'themeColor'   => Utils::getSetting( 'themeColor' ),
                'position'     => Utils::getSetting( 'pushButtonPosition' ),
                'behavior'     => Utils::getSetting( 'pushButtonBehavior' ),
                'hasActivePro' => \DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only(),
            ] );
        }
    }

    /**
     * Version salt for all subscriber-related cache keys. Bumping it on any
     * subscriber mutation invalidates every derived cache at once (paginated
     * admin lists, per-target send lists, totals) — individually deleting keys
     * missed the paginated and per-target ones, so sends and the admin list
     * could use a 5-minute-stale subscriber set.
     */
    public static function getSubscribersCacheVersion() {
        $version = wp_cache_get( 'progressify_push_subscribers_cache_version', 'progressify' );
        if ( false === $version ) {
            $version = 1;
            wp_cache_set( 'progressify_push_subscribers_cache_version', $version, 'progressify' );
        }
        return (int) $version;
    }

    public static function bumpSubscribersCacheVersion() {
        if ( false === wp_cache_get( 'progressify_push_subscribers_cache_version', 'progressify' ) ) {
            wp_cache_set( 'progressify_push_subscribers_cache_version', 1, 'progressify' );
        }
        wp_cache_incr( 'progressify_push_subscribers_cache_version', 1, 'progressify' );
        wp_cache_delete( 'progressify_push_browser_counts', 'progressify' );
    }

    /**
     * Push-service hosts a stored endpoint is allowed to use.
     *
     * `exact` matches the host itself. `suffix` matches that host and any
     * subdomain. WNS (Edge on Windows) and Apple both use a subdomain, so a
     * single exact host would reject a real endpoint.
     *
     * Checked against the push services browsers actually issue:
     * fcm.googleapis.com (Chrome, Edge off Windows, Opera, current Brave),
     * jmt17.google.com and android.googleapis.com (the other Google hosts seen
     * on live subscriptions), updates.push.services.mozilla.com (Firefox),
     * updates.push.services.brave.com (older Brave), any host under
     * push.apple.com (Safari, web.push.apple.com today), and any host under
     * notify.windows.com (Edge on Windows). Mozilla's staging hosts are left
     * out. There is no separate regional FCM host to add.
     *
     * @return array{exact: string[], suffix: string[]}
     */
    public static function getAllowedPushEndpointHosts() {
        $hosts = [
            'exact'  => [
                'fcm.googleapis.com',
                'jmt17.google.com',
                'android.googleapis.com',
                'updates.push.services.mozilla.com',
                'updates.push.services.brave.com'
            ],
            'suffix' => ['push.apple.com', 'notify.windows.com'],
        ];
        $filtered = apply_filters( 'progressify_push_endpoint_hosts', $hosts );
        if ( !is_array( $filtered ) || !isset( $filtered['exact'], $filtered['suffix'] ) || !is_array( $filtered['exact'] ) || !is_array( $filtered['suffix'] ) ) {
            return $hosts;
        }
        $normalize = function ( $list ) {
            $out = [];
            foreach ( $list as $host ) {
                if ( !is_string( $host ) ) {
                    continue;
                }
                $host = strtolower( trim( $host ) );
                $host = ltrim( $host, '.' );
                if ( $host === '' || strpos( $host, '/' ) !== false || strpos( $host, '%' ) !== false || strpos( $host, ' ' ) !== false ) {
                    continue;
                }
                $out[] = $host;
            }
            return array_values( array_unique( $out ) );
        };
        return [
            'exact'  => $normalize( $filtered['exact'] ),
            'suffix' => $normalize( $filtered['suffix'] ),
        ];
    }

    /**
     * Whether a push endpoint is an https URL on an allowlisted push service.
     */
    public static function isAllowedPushEndpoint( $endpoint ) {
        $endpoint = trim( (string) $endpoint );
        if ( $endpoint === '' || strlen( $endpoint ) > 500 ) {
            return false;
        }
        $parts = wp_parse_url( $endpoint );
        if ( !is_array( $parts ) || empty( $parts['scheme'] ) || empty( $parts['host'] ) ) {
            return false;
        }
        if ( strtolower( $parts['scheme'] ) !== 'https' ) {
            return false;
        }
        if ( !empty( $parts['user'] ) || !empty( $parts['pass'] ) ) {
            return false;
        }
        if ( isset( $parts['port'] ) && (int) $parts['port'] !== 443 ) {
            return false;
        }
        $host = strtolower( $parts['host'] );
        if ( filter_var( $host, FILTER_VALIDATE_IP ) ) {
            return false;
        }
        $hosts = self::getAllowedPushEndpointHosts();
        $allowed = in_array( $host, $hosts['exact'], true );
        if ( !$allowed ) {
            foreach ( $hosts['suffix'] as $suffix ) {
                if ( $host === $suffix ) {
                    $allowed = true;
                    break;
                }
                $needle = '.' . $suffix;
                $needleLength = strlen( $needle );
                if ( strlen( $host ) > $needleLength && substr( $host, -$needleLength ) === $needle ) {
                    $allowed = true;
                    break;
                }
            }
        }
        return (bool) apply_filters( 'progressify_is_allowed_push_endpoint', $allowed, $endpoint );
    }

    /**
     * SQL fragment that keeps only allowlisted https endpoints.
     *
     * @return array{0: string, 1: string[]}
     */
    public static function getEndpointAllowlistWhere() {
        $hosts = self::getAllowedPushEndpointHosts();
        $clauses = [];
        $args = [];
        foreach ( $hosts['exact'] as $host ) {
            $clauses[] = 'endpoint LIKE %s';
            $args[] = 'https://' . $host . '/%';
        }
        foreach ( $hosts['suffix'] as $suffix ) {
            $clauses[] = 'endpoint LIKE %s';
            $args[] = 'https://' . $suffix . '/%';
            $clauses[] = 'endpoint LIKE %s';
            $args[] = 'https://%.' . $suffix . '/%';
        }
        if ( empty( $clauses ) ) {
            return ['1=0', []];
        }
        return ['(' . implode( ' OR ', $clauses ) . ')', $args];
    }

    /**
     * auth is 16 bytes and p256dh is the 65-byte uncompressed P-256 point.
     * Browsers send both as base64 or base64url.
     */
    public static function hasValidSubscriptionKeys( $authKey, $p256dhKey ) {
        $auth = self::decodeWebPushKey( $authKey );
        $p256dh = self::decodeWebPushKey( $p256dhKey );
        // 0x04 is the uncompressed-point marker. The push library rejects anything else.
        return $auth !== false && strlen( $auth ) === 16 && $p256dh !== false && strlen( $p256dh ) === 65 && isset( $p256dh[0] ) && $p256dh[0] === "\x04";
    }

    private static function decodeWebPushKey( $key ) {
        $key = trim( (string) $key );
        if ( $key === '' || strlen( $key ) > 200 ) {
            return false;
        }
        if ( !preg_match( '/^[A-Za-z0-9+\\/=_-]+$/', $key ) ) {
            return false;
        }
        $padded = strtr( $key, '-_', '+/' );
        $remainder = strlen( $padded ) % 4;
        if ( $remainder ) {
            $padded .= str_repeat( '=', 4 - $remainder );
        }
        $raw = base64_decode( $padded, true );
        if ( $raw === false ) {
            return false;
        }
        return $raw;
    }

    /**
     * Per-IP cap on public subscribe and update calls.
     */
    public static function isPushSubscribeRateLimited() {
        $ip = ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
        $ip = apply_filters( 'progressify_push_subscribe_ip', $ip );
        if ( !is_string( $ip ) || $ip === '' ) {
            $ip = 'unknown';
        }
        $limit = (int) apply_filters( 'progressify_push_subscribe_rate_limit', 8 );
        $window = (int) apply_filters( 'progressify_push_subscribe_rate_window', 10 * MINUTE_IN_SECONDS );
        if ( $limit < 1 ) {
            $limit = 8;
        }
        if ( $window < 1 ) {
            $window = 10 * MINUTE_IN_SECONDS;
        }
        $key = 'progressify_push_rl_' . md5( $ip );
        $count = (int) get_transient( $key );
        if ( $count >= $limit ) {
            return true;
        }
        set_transient( $key, $count + 1, $window );
        return false;
    }

    public static function createSubscribersTable() {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->progressify_push_notifications_subscribers_table} (\n      id bigint(20) NOT NULL AUTO_INCREMENT,\n      endpoint varchar(500) NOT NULL,\n      auth_key varchar(255) NOT NULL,\n      p256dh_key varchar(255) NOT NULL,\n      content_encoding varchar(50) NULL,\n      country_name varchar(100) NULL,\n      country_icon varchar(255) NULL,\n      device_name varchar(100) NULL,\n      device_icon varchar(255) NULL,\n      os_name varchar(100) NULL,\n      os_icon varchar(255) NULL,\n      browser_name varchar(100) NULL,\n      browser_icon varchar(255) NULL,\n      wp_user_id bigint(20) NULL,\n      date varchar(20) NULL,\n      PRIMARY KEY (id),\n      UNIQUE KEY unique_endpoint (endpoint(191)),\n      KEY wp_user_id (wp_user_id)\n    ) {$charset_collate};";
        $wp_upgrade_lib = path_join( ABSPATH, 'wp-admin/includes/upgrade.php' );
        if ( file_exists( $wp_upgrade_lib ) ) {
            require_once $wp_upgrade_lib;
        }
        dbDelta( $sql );
    }

    /**
     * Total push subscribers.
     *
     * Exposed for surfaces that only need the count (the dashboard widget)
     * rather than a page of rows. Unlike the REST handler this never creates
     * the table — it just reports 0 when there isn't one yet.
     */
    public static function countSubscribers() {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        $table_exists_cache_key = 'progressify_push_table_exists_' . md5( $wpdb->progressify_push_notifications_subscribers_table );
        $tableExists = wp_cache_get( $table_exists_cache_key, 'progressify' );
        if ( false === $tableExists ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $tableExists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->progressify_push_notifications_subscribers_table ) );
            wp_cache_set(
                $table_exists_cache_key,
                $tableExists,
                'progressify',
                3600
            );
        }
        if ( !$tableExists ) {
            return 0;
        }
        // Keyed on the same cache version the listing uses, so adding or removing
        // a subscriber invalidates this count too.
        $cache_key = 'progressify_subscribers_total_' . self::getSubscribersCacheVersion();
        $total = wp_cache_get( $cache_key, 'progressify' );
        if ( false === $total ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->progressify_push_notifications_subscribers_table}" );
            wp_cache_set(
                $cache_key,
                $total,
                'progressify',
                300
            );
        }
        return (int) $total;
    }

    public function fetchPushNotificationsSubscribers( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        try {
            // First verify the table exists with caching
            $table_exists_cache_key = 'progressify_push_table_exists_' . md5( $wpdb->progressify_push_notifications_subscribers_table );
            $tableExists = wp_cache_get( $table_exists_cache_key, 'progressify' );
            if ( false === $tableExists ) {
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                $tableExists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->progressify_push_notifications_subscribers_table ) );
                wp_cache_set(
                    $table_exists_cache_key,
                    $tableExists,
                    'progressify',
                    3600
                );
                // Cache for 1 hour
            }
            if ( !$tableExists ) {
                // Create table if it doesn't exist
                $this->createSubscribersTable();
            }
            // Default empty response
            $response = [
                'status' => 'success',
                'data'   => [
                    'subscribers' => [],
                    'total'       => 0,
                    'pages'       => 1,
                ],
            ];
            $page = max( 1, (int) sanitize_text_field( $request->get_param( 'page' ) ) );
            $per_page = 7;
            $offset = ($page - 1) * $per_page;
            // Only query if table exists
            if ( $tableExists ) {
                $cache_version = self::getSubscribersCacheVersion();
                // Cache total count
                $total_cache_key = 'progressify_push_subscribers_total_' . $cache_version;
                $total = wp_cache_get( $total_cache_key, 'progressify' );
                if ( false === $total ) {
                    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                    $total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->progressify_push_notifications_subscribers_table}" );
                    wp_cache_set(
                        $total_cache_key,
                        $total,
                        'progressify',
                        300
                    );
                    // Cache for 5 minutes
                }
                // Cache subscribers data with pagination
                $subscribers_cache_key = 'progressify_push_subscribers_safe_' . $cache_version . '_' . md5( $page . $per_page . $offset );
                $subscribers = wp_cache_get( $subscribers_cache_key, 'progressify' );
                if ( false === $subscribers ) {
                    // Newest first. Ordered by id, not date: date holds display-formatted
                    // strings on rows from older versions, which sort alphabetically.
                    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                    $subscribers = ( $wpdb->get_results( $wpdb->prepare( "SELECT id, endpoint, auth_key, p256dh_key, content_encoding, country_name, country_icon, device_name, device_icon, os_name, os_icon, browser_name, browser_icon, wp_user_id, date FROM {$wpdb->progressify_push_notifications_subscribers_table} ORDER BY id DESC LIMIT %d OFFSET %d", $per_page, $offset ), ARRAY_A ) ?: [] );
                    // Format dates and convert icon paths to full URLs
                    foreach ( $subscribers as &$subscriber ) {
                        if ( isset( $subscriber['date'] ) && !empty( $subscriber['date'] ) ) {
                            // Check if the date is in MySQL datetime format (YYYY-MM-DD HH:MM:SS)
                            if ( preg_match( '/^\\d{4}-\\d{2}-\\d{2} \\d{2}:\\d{2}:\\d{2}$/', $subscriber['date'] ) ) {
                                $subscriber['date'] = wp_date( 'M j, Y', strtotime( $subscriber['date'] ) );
                            }
                        }
                        $subscriber['country_name'] = ClientDetails::presentCountryName( $subscriber['country_name'] ?? '' );
                        $subscriber['device_name'] = ClientDetails::presentName( $subscriber['device_name'] ?? '' );
                        $subscriber['os_name'] = ClientDetails::presentName( $subscriber['os_name'] ?? '' );
                        $subscriber['browser_name'] = ClientDetails::presentName( $subscriber['browser_name'] ?? '' );
                        $subscriber['country_icon'] = ClientDetails::presentIconUrl( $subscriber['country_icon'] ?? '' );
                        $subscriber['device_icon'] = ClientDetails::presentIconUrl( $subscriber['device_icon'] ?? '' );
                        $subscriber['os_icon'] = ClientDetails::presentIconUrl( $subscriber['os_icon'] ?? '' );
                        $subscriber['browser_icon'] = ClientDetails::presentIconUrl( $subscriber['browser_icon'] ?? '' );
                        $subscriber['endpoint'] = esc_url_raw( (string) ($subscriber['endpoint'] ?? '') );
                        if ( isset( $subscriber['date'] ) ) {
                            $subscriber['date'] = sanitize_text_field( (string) $subscriber['date'] );
                        }
                    }
                    unset($subscriber);
                    wp_cache_set(
                        $subscribers_cache_key,
                        $subscribers,
                        'progressify',
                        300
                    );
                    // Cache for 5 minutes
                }
                $response['data'] = [
                    'subscribers' => $subscribers,
                    'total'       => $total,
                    'pages'       => ( $total > 0 ? ceil( $total / $per_page ) : 1 ),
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

    public function addSubscription( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        if ( self::isPushSubscribeRateLimited() ) {
            return new \WP_Error('subscription_rate_limited', __( 'Too many subscription attempts. Please try again later.', 'progressify' ), [
                'status' => 429,
            ]);
        }
        $endpoint = sanitize_text_field( $request->get_param( 'endpoint' ) );
        $authKey = sanitize_text_field( $request->get_param( 'authKey' ) );
        $p256dhKey = sanitize_text_field( $request->get_param( 'p256dhKey' ) );
        $contentEncoding = sanitize_text_field( $request->get_param( 'contentEncoding' ) );
        $contentEncoding = ( in_array( $contentEncoding, ['aes128gcm', 'aesgcm'], true ) ? $contentEncoding : 'aes128gcm' );
        // The endpoint is both the delivery address and the key every other query
        // in here matches on, so a row without one can never be pushed to, updated
        // or removed - it just accumulates. Reject instead of storing it.
        if ( empty( $endpoint ) || !self::isAllowedPushEndpoint( $endpoint ) ) {
            return new \WP_Error('subscription_invalid', __( 'That push endpoint is not supported.', 'progressify' ), [
                'status' => 400,
            ]);
        }
        if ( !self::hasValidSubscriptionKeys( $authKey, $p256dhKey ) ) {
            return new \WP_Error('subscription_invalid', __( 'The subscription keys are not valid.', 'progressify' ), [
                'status' => 400,
            ]);
        }
        // Device fields come from the visitor. Country stays server-side.
        $userData = Utils::getUserData();
        $profiles = ClientDetails::profilesFromUserData(
            $request->get_param( 'device' ),
            $request->get_param( 'os' ),
            $request->get_param( 'browser' ),
            $userData
        );
        $currentUserId = get_current_user_id();
        // Visibility: surface the silent "bound to user 0" case. This happens when a public
        // request arrives without valid cookie auth (e.g. a stale X-WP-Nonce baked into a
        // service-worker-cached app shell), so WordPress treats the request as anonymous.
        if ( $currentUserId === 0 ) {
            Utils::debugLog( 'Progressify: push subscription added with wp_user_id=0 (request was not authenticated). Endpoint: ' . $endpoint );
        }
        $data = [
            'endpoint'         => $endpoint,
            'auth_key'         => $authKey,
            'p256dh_key'       => $p256dhKey,
            'content_encoding' => $contentEncoding,
            'country_name'     => $profiles['country']['name'],
            'country_icon'     => $profiles['country']['icon'],
            'device_name'      => $profiles['device']['name'],
            'device_icon'      => $profiles['device']['icon'],
            'os_name'          => $profiles['os']['name'],
            'os_icon'          => $profiles['os']['icon'],
            'browser_name'     => $profiles['browser']['name'],
            'browser_icon'     => $profiles['browser']['icon'],
            'wp_user_id'       => $currentUserId,
            'date'             => current_time( 'mysql' ),
        ];
        $formats = [
            '%s',
            // endpoint
            '%s',
            // auth_key
            '%s',
            // p256dh_key
            '%s',
            // content_encoding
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
        ];
        // The browser returns the same push endpoint for a given device/origin, so a re-subscribe
        // (e.g. after re-granting permission, or a second user on the same device) hits the unique
        // endpoint key. Treat this as an upsert instead of erroring with a duplicate-entry: refresh
        // the keys/device data and re-bind the user. This self-heals a row previously stored with
        // wp_user_id=0 once the same device subscribes again while authenticated.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $existing = $wpdb->get_row( $wpdb->prepare( "SELECT id FROM {$wpdb->progressify_push_notifications_subscribers_table} WHERE endpoint = %s", $endpoint ) );
        if ( $existing ) {
            // Never clobber an existing good binding with 0 if this request happens to be anonymous.
            if ( $currentUserId === 0 ) {
                unset($data['wp_user_id']);
            }
            // Endpoint is the match key; don't rewrite it or the creation date.
            unset($data['endpoint'], $data['date']);
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $result = $wpdb->update( $wpdb->progressify_push_notifications_subscribers_table, $data, [
                'endpoint' => $endpoint,
            ] );
            if ( $result === false ) {
                return new \WP_Error('subscription_failed', 'Failed to update subscription: ' . $wpdb->last_error, [
                    'status' => 500,
                ]);
            }
            self::bumpSubscribersCacheVersion();
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'Subscription already existed and was refreshed',
            ], 200);
        }
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $inserted = $wpdb->insert( $wpdb->progressify_push_notifications_subscribers_table, $data, $formats );
        if ( $inserted ) {
            // Send welcome notification if enabled
            if ( Utils::getSetting( 'pushAutomationWelcome' ) == 'on' ) {
                $notificationData = [
                    'icon'  => esc_url_raw( PwaAssets::getPwaIconUrl( 'rounded' ) ),
                    'title' => __( 'Welcome to Notifications!', 'progressify' ),
                    'body'  => __( 'Thank you for subscribing. You’ll now receive important updates from us.', 'progressify' ),
                    'data'  => [
                        'url' => Utils::getHomeUrl(),
                    ],
                ];
                Notifications::sendPushNotification( $endpoint, $notificationData );
            }
            // Clear relevant caches after insert
            self::bumpSubscribersCacheVersion();
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'Successfully subscribed to push notifications',
            ], 200);
        }
        return new \WP_Error('subscription_failed', 'Failed to save subscription: ' . $wpdb->last_error, [
            'status' => 500,
        ]);
    }

    /**
     * Lightweight re-bind of an existing subscription to the current logged-in user.
     *
     * Called by the client on each authenticated page load for an already-subscribed device.
     * This self-heals three cases that the one-time subscribe flow cannot:
     *   - a row that was stored with wp_user_id=0 (stale-nonce / cached-shell subscribe),
     *   - a user who subscribed while logged out and later logged in,
     *   - a different user logging in on a device whose browser subscription is reused as-is.
     * Only ever writes a real (non-zero) user id, so an anonymous call can never wipe a binding.
     */
    public function syncSubscription( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        $endpoint = sanitize_text_field( $request->get_param( 'endpoint' ) );
        $currentUserId = get_current_user_id();
        if ( empty( $endpoint ) || $currentUserId === 0 ) {
            // Nothing to bind (no endpoint, or request not authenticated).
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'No sync needed',
            ], 200);
        }
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $updated = $wpdb->update(
            $wpdb->progressify_push_notifications_subscribers_table,
            [
                'wp_user_id' => $currentUserId,
            ],
            [
                'endpoint' => $endpoint,
            ],
            ['%d'],
            ['%s']
        );
        if ( $updated === false ) {
            return new \WP_Error('sync_failed', 'Failed to sync subscription: ' . $wpdb->last_error, [
                'status' => 500,
            ]);
        }
        if ( $updated > 0 ) {
            // A row actually changed - bust the subscriber caches so targeted sends pick it up.
            self::bumpSubscribersCacheVersion();
        }
        return new \WP_REST_Response([
            'status'  => 'success',
            'message' => 'Subscription synced',
        ], 200);
    }

    public function updateSubscription( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        if ( self::isPushSubscribeRateLimited() ) {
            return new \WP_Error('subscription_rate_limited', __( 'Too many subscription attempts. Please try again later.', 'progressify' ), [
                'status' => 429,
            ]);
        }
        $oldEndpoint = sanitize_text_field( $request->get_param( 'oldEndpoint' ) );
        $newEndpoint = sanitize_text_field( $request->get_param( 'newEndpoint' ) );
        $newAuthKey = sanitize_text_field( $request->get_param( 'newAuthKey' ) );
        $newP256dhKey = sanitize_text_field( $request->get_param( 'newP256dhKey' ) );
        if ( empty( $oldEndpoint ) || !self::isAllowedPushEndpoint( $newEndpoint ) ) {
            return new \WP_Error('subscription_invalid', __( 'That push endpoint is not supported.', 'progressify' ), [
                'status' => 400,
            ]);
        }
        if ( !self::hasValidSubscriptionKeys( $newAuthKey, $newP256dhKey ) ) {
            return new \WP_Error('subscription_invalid', __( 'The subscription keys are not valid.', 'progressify' ), [
                'status' => 400,
            ]);
        }
        $updateData = [
            'endpoint'   => $newEndpoint,
            'auth_key'   => $newAuthKey,
            'p256dh_key' => $newP256dhKey,
        ];
        $updateFormats = ['%s', '%s', '%s'];
        // Re-bind to the current user only when the request is authenticated. The service worker's
        // pushsubscriptionchange handler calls this anonymously, so it will preserve the existing
        // binding rather than overwrite it with 0.
        $currentUserId = get_current_user_id();
        if ( $currentUserId > 0 ) {
            $updateData['wp_user_id'] = $currentUserId;
            $updateFormats[] = '%d';
        }
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $updated = $wpdb->update(
            $wpdb->progressify_push_notifications_subscribers_table,
            $updateData,
            [
                'endpoint' => $oldEndpoint,
            ],
            $updateFormats,
            ['%s']
        );
        if ( $updated !== false ) {
            // Clear relevant caches after update
            self::bumpSubscribersCacheVersion();
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'Subscription updated successfully',
            ], 200);
        }
        return new \WP_Error('update_failed', 'Failed to update subscription: ' . $wpdb->last_error, [
            'status' => 500,
        ]);
    }

    public function removeSubscription( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        $endpoint = sanitize_text_field( $request->get_param( 'endpoint' ) );
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $deleted = $wpdb->delete( $wpdb->progressify_push_notifications_subscribers_table, [
            'endpoint' => $endpoint,
        ], ['%s'] );
        if ( $deleted ) {
            // Clear relevant caches after delete
            self::bumpSubscribersCacheVersion();
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'Subscription removed successfully',
            ], 200);
        }
        return new \WP_Error('delete_failed', 'Failed to remove subscription: ' . $wpdb->last_error, [
            'status' => 500,
        ]);
    }

}
