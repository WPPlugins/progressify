<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\{Plugin};
use DaftPlug\Progressify\Module\WebAppManifest;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\VAPID;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class PushNotifications {
    public function __construct() {
        add_action( 'admin_init', [$this, 'createSubscribersTable'] );
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
        add_filter( Plugin::$pluginSlug . '_frontend_js_vars', [$this, 'addPublicVapidKeyToFrontJs'] );
        add_filter( Plugin::$pluginSlug . '_serviceworker', [$this, 'addPushJsToServiceWorker'] );
    }

    public function registerRoutes() {
        // Public endpoint - users subscribe to push notifications from frontend
        register_rest_route( Plugin::$pluginSlug, '/addSubscription', [
            'methods'             => 'POST',
            'callback'            => [$this, 'addSubscription'],
            'permission_callback' => '__return_true',
        ] );
        // Public endpoint - subscription updates happen automatically in background when users visit frontend
        register_rest_route( Plugin::$pluginSlug, '/updateSubscription', [
            'methods'             => 'PUT',
            'callback'            => [$this, 'updateSubscription'],
            'permission_callback' => '__return_true',
        ] );
        // Public endpoint - users unsubscribe from frontend, admins can also remove subscriptions
        register_rest_route( Plugin::$pluginSlug, '/removeSubscription', [
            'methods'             => 'DELETE',
            'callback'            => [$this, 'removeSubscription'],
            'permission_callback' => '__return_true',
        ] );
        register_rest_route( Plugin::$pluginSlug, '/doModalPushNotification', [
            'methods'             => 'POST',
            'callback'            => [$this, 'doModalPushNotification'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
        register_rest_route( Plugin::$pluginSlug, '/fetchPushNotificationsSubscribers', [
            'methods'             => 'GET',
            'callback'            => [$this, 'fetchPushNotificationsSubscribers'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function createSubscribersTable() {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_push_notifications_subscribers';
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->progressify_push_notifications_subscribers_table} (\r\n      id bigint(20) NOT NULL AUTO_INCREMENT,\r\n      endpoint varchar(500) NOT NULL,\r\n      auth_key varchar(255) NOT NULL,\r\n      p256dh_key varchar(255) NOT NULL,\r\n      content_encoding varchar(50) NULL,\r\n      country_name varchar(100) NULL,\r\n      country_icon varchar(255) NULL,\r\n      device_name varchar(100) NULL,\r\n      device_icon varchar(255) NULL,\r\n      os_name varchar(100) NULL,\r\n      os_icon varchar(255) NULL,\r\n      browser_name varchar(100) NULL,\r\n      browser_icon varchar(255) NULL,\r\n      wp_user_id bigint(20) NULL,\r\n      date varchar(20) NULL,\r\n      PRIMARY KEY (id),\r\n      UNIQUE KEY unique_endpoint (endpoint(191)),\r\n      KEY wp_user_id (wp_user_id)\r\n    ) {$charset_collate};";
        $wp_upgrade_lib = path_join( ABSPATH, 'wp-admin/includes/upgrade.php' );
        if ( file_exists( $wp_upgrade_lib ) ) {
            require_once $wp_upgrade_lib;
        }
        dbDelta( $sql );
    }

    public function generateVapidKeys() {
        if ( !version_compare( PHP_VERSION, '7.3', '<' ) && extension_loaded( 'mbstring' ) && extension_loaded( 'openssl' ) ) {
            $existingKeys = get_option( Plugin::$pluginSlug . '_vapid_keys' );
            if ( !empty( $existingKeys ) ) {
                return $existingKeys;
            }
            try {
                $vapidKeys = VAPID::createVapidKeys();
                $added = add_option( Plugin::$pluginSlug . '_vapid_keys', [
                    'publicKey'  => $vapidKeys['publicKey'],
                    'privateKey' => $vapidKeys['privateKey'],
                ] );
                if ( !$added ) {
                    throw new \Exception('Failed to save VAPID keys');
                }
                return $vapidKeys;
            } catch ( \Exception $e ) {
                return false;
            }
        }
        return false;
    }

    public function fetchPushNotificationsSubscribers( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_push_notifications_subscribers';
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
                // Cache total count
                $total_cache_key = 'progressify_push_subscribers_total';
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
                $subscribers_cache_key = 'progressify_push_subscribers_' . md5( $page . $per_page . $offset );
                $subscribers = wp_cache_get( $subscribers_cache_key, 'progressify' );
                if ( false === $subscribers ) {
                    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                    $subscribers = ( $wpdb->get_results( $wpdb->prepare( "SELECT id, endpoint, auth_key, p256dh_key, content_encoding, country_name, country_icon, device_name, device_icon, os_name, os_icon, browser_name, browser_icon, wp_user_id, date FROM {$wpdb->progressify_push_notifications_subscribers_table} ORDER BY date DESC LIMIT %d OFFSET %d", $per_page, $offset ), ARRAY_A ) ?: [] );
                    // Format dates for existing records that might be in MySQL datetime format
                    foreach ( $subscribers as &$subscriber ) {
                        if ( isset( $subscriber['date'] ) && !empty( $subscriber['date'] ) ) {
                            // Check if the date is in MySQL datetime format (YYYY-MM-DD HH:MM:SS)
                            if ( preg_match( '/^\\d{4}-\\d{2}-\\d{2} \\d{2}:\\d{2}:\\d{2}$/', $subscriber['date'] ) ) {
                                $subscriber['date'] = wp_date( 'M j, Y', strtotime( $subscriber['date'] ) );
                            }
                        }
                    }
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

    public function getVapidKeys() {
        $keys = get_option( Plugin::$pluginSlug . '_vapid_keys' );
        if ( empty( $keys ) ) {
            $keys = $this->generateVapidKeys();
        }
        return $keys;
    }

    public function addPublicVapidKeyToFrontJs( $jsVars ) {
        $vapidKeys = $this->getVapidKeys();
        if ( $vapidKeys ) {
            $jsVars['vapidPublicKey'] = $vapidKeys['publicKey'];
        }
        return $jsVars;
    }

    public function addPushJsToServiceWorker( $serviceWorker ) {
        $serviceWorker .= "\r\n        /**\r\n         * Handle notification click.\r\n         */\r\n        self.addEventListener('notificationclick', (event) => {\r\n          event.notification.close();\r\n          let urlToOpen = event.notification.data.url;\r\n          event.waitUntil((async () => {\r\n            if (clients.openWindow && urlToOpen) {\r\n              await clients.openWindow(urlToOpen);\r\n            }\r\n          })());\r\n        });\r\n\r\n        /**\r\n         * Listen for push subscription changes\r\n         */\r\n        self.addEventListener('pushsubscriptionchange', function(event) {\r\n          event.waitUntil(\r\n            fetch('" . get_rest_url() . Plugin::$pluginSlug . "/updateSubscription', {\r\n              method: 'PUT',\r\n              headers: {\r\n                'Content-Type': 'application/json',\r\n              },\r\n              body: JSON.stringify({\r\n                oldEndpoint: event.oldSubscription ? event.oldSubscription.endpoint : null,\r\n                newEndpoint: event.newSubscription ? event.newSubscription.endpoint : null,\r\n                newAuthKey: event.newSubscription ? event.newSubscription.toJSON().keys.auth : null,\r\n                newP256dhKey: event.newSubscription ? event.newSubscription.toJSON().keys.p256dh : null,\r\n              })\r\n            })\r\n            .then(response => {\r\n              if (!response.ok) {\r\n                throw new Error('Network response was not ok');\r\n              }\r\n              return response.json();\r\n            })\r\n            .then(data => {\r\n              if (data.status === 'success') {\r\n                return data;\r\n              }\r\n              throw new Error('Subscription updating failed');\r\n            })\r\n          );\r\n        });\r\n      ";
        return $serviceWorker;
    }

    public function setupWebPush() {
        $vapidKeys = $this->getVapidKeys();
        if ( !$vapidKeys ) {
            throw new \Exception('VAPID keys not available');
        }
        $auth = [
            'VAPID' => [
                'subject'    => get_bloginfo( 'wpurl' ),
                'publicKey'  => $vapidKeys['publicKey'],
                'privateKey' => $vapidKeys['privateKey'],
            ],
        ];
        $defaultOptions = [
            'TTL'       => (int) Plugin::getSetting( 'pushNotifications[settings][timeToLive]' ),
            'batchSize' => (int) Plugin::getSetting( 'pushNotifications[settings][batchSize]' ),
        ];
        $webPush = new WebPush(
            $auth,
            $defaultOptions,
            6,
            [
                'verify' => false,
            ]
        );
        $webPush->setDefaultOptions( $defaultOptions );
        $webPush->setAutomaticPadding( false );
        $webPush->setReuseVAPIDHeaders( true );
        return $webPush;
    }

    public function addSubscription( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_push_notifications_subscribers';
        $endpoint = sanitize_text_field( $request->get_param( 'endpoint' ) );
        $authKey = sanitize_text_field( $request->get_param( 'authKey' ) );
        $p256dhKey = sanitize_text_field( $request->get_param( 'p256dhKey' ) );
        $contentEncoding = sanitize_text_field( $request->get_param( 'contentEncoding' ) );
        $userData = Plugin::getUserData();
        $data = [
            'endpoint'         => $endpoint,
            'auth_key'         => $authKey,
            'p256dh_key'       => $p256dhKey,
            'content_encoding' => $contentEncoding,
            'country_name'     => $userData['country']['name'],
            'country_icon'     => $userData['country']['icon'],
            'device_name'      => $userData['device']['name'],
            'device_icon'      => $userData['device']['icon'],
            'os_name'          => $userData['os']['name'],
            'os_icon'          => $userData['os']['icon'],
            'browser_name'     => $userData['browser']['name'],
            'browser_icon'     => $userData['browser']['icon'],
            'wp_user_id'       => get_current_user_id(),
            'date'             => current_time( 'M j, Y' ),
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
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $inserted = $wpdb->insert( $wpdb->progressify_push_notifications_subscribers_table, $data, $formats );
        if ( $inserted ) {
            // Clear relevant caches after insert
            wp_cache_delete( 'progressify_push_subscribers_total', 'progressify' );
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'Successfully subscribed to push notifications',
            ], 200);
        }
        return new \WP_Error('subscription_failed', 'Failed to save subscription: ' . $wpdb->last_error, [
            'status' => 500,
        ]);
    }

    public function updateSubscription( \WP_REST_Request $request ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_push_notifications_subscribers';
        $oldEndpoint = sanitize_text_field( $request->get_param( 'oldEndpoint' ) );
        $newEndpoint = sanitize_text_field( $request->get_param( 'newEndpoint' ) );
        $newAuthKey = sanitize_text_field( $request->get_param( 'newAuthKey' ) );
        $newP256dhKey = sanitize_text_field( $request->get_param( 'newP256dhKey' ) );
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $updated = $wpdb->update(
            $wpdb->progressify_push_notifications_subscribers_table,
            [
                'endpoint'   => $newEndpoint,
                'auth_key'   => $newAuthKey,
                'p256dh_key' => $newP256dhKey,
            ],
            [
                'endpoint' => $oldEndpoint,
            ],
            ['%s', '%s', '%s'],
            ['%s']
        );
        if ( $updated !== false ) {
            // Clear relevant caches after update
            wp_cache_delete( 'progressify_push_subscribers_total', 'progressify' );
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
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_push_notifications_subscribers';
        $endpoint = sanitize_text_field( $request->get_param( 'endpoint' ) );
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $deleted = $wpdb->delete( $wpdb->progressify_push_notifications_subscribers_table, [
            'endpoint' => $endpoint,
        ], ['%s'] );
        if ( $deleted ) {
            // Clear relevant caches after delete
            wp_cache_delete( 'progressify_push_subscribers_total', 'progressify' );
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'Subscription removed successfully',
            ], 200);
        }
        return new \WP_Error('delete_failed', 'Failed to remove subscription: ' . $wpdb->last_error, [
            'status' => 500,
        ]);
    }

    public function sendPushNotification( $to = 'everyone', $notificationData = [] ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . sanitize_key( Plugin::$pluginSlug ) . '_push_notifications_subscribers';
        try {
            $webPush = $this->setupWebPush();
            // Default notification data
            $notificationData = wp_parse_args( $notificationData, [
                'title'              => '',
                'badge'              => '',
                'body'               => '',
                'icon'               => esc_url_raw( WebAppManifest::getPwaIconUrl( 'rounded' ) ),
                'image'              => '',
                'data'               => '',
                'tag'                => 'notification',
                'renotify'           => true,
                'requireInteraction' => false,
                'vibrate'            => [],
            ] );
            // Get subscribers based on target with caching
            $subscribers = [];
            $subscribers_cache_key = '';
            switch ( true ) {
                case $to === 'everyone':
                    $subscribers_cache_key = 'progressify_push_subscribers_everyone_limited';
                    break;
                case is_numeric( $to ):
                    $subscribers_cache_key = 'progressify_push_subscribers_user_' . $to;
                    break;
                case is_array( $to ):
                    $subscribers_cache_key = 'progressify_push_subscribers_users_' . md5( implode( ',', $to ) );
                    break;
                default:
                    return [
                        'error' => 'Invalid target specified',
                    ];
            }
            $subscribers = wp_cache_get( $subscribers_cache_key, 'progressify' );
            if ( false === $subscribers ) {
                switch ( true ) {
                    case $to === 'everyone':
                        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                        $subscribers = $wpdb->get_results( "SELECT * FROM {$wpdb->progressify_push_notifications_subscribers_table} ORDER BY date ASC LIMIT 20", ARRAY_A );
                        break;
                    case is_numeric( $to ):
                        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                        $subscribers = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->progressify_push_notifications_subscribers_table} WHERE wp_user_id = %d", $to ), ARRAY_A );
                        break;
                    case is_array( $to ):
                        $ids = array_map( 'absint', (array) $to );
                        $ids = array_filter( $ids );
                        if ( empty( $ids ) ) {
                            return [];
                        }
                        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                        $subscribers = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->progressify_push_notifications_subscribers_table} WHERE FIND_IN_SET(wp_user_id, %s)", implode( ',', $ids ) ), ARRAY_A );
                        break;
                }
                wp_cache_set(
                    $subscribers_cache_key,
                    $subscribers,
                    'progressify',
                    300
                );
                // Cache for 5 minutes
            }
            if ( empty( $subscribers ) ) {
                return [
                    'error' => 'No subscribers found for the specified target',
                ];
            }
            // Queue notifications
            foreach ( $subscribers as $subscriber ) {
                $subscription = Subscription::create( [
                    'endpoint'        => $subscriber['endpoint'],
                    'publicKey'       => $subscriber['p256dh_key'],
                    'authToken'       => $subscriber['auth_key'],
                    'contentEncoding' => $subscriber['content_encoding'] ?? 'aesgcm',
                ] );
                $webPush->queueNotification( $subscription, json_encode( $notificationData ) );
            }
            foreach ( $webPush->flush() as $report ) {
                $endpoint = $report->getRequest()->getUri()->__toString();
                if ( $report->isSuccess() ) {
                    $reports[] = [
                        'status'   => 'success',
                        'endpoint' => $endpoint,
                        'message'  => 'Notification sent successfully',
                    ];
                } else {
                    // If failed due to expired subscription, remove it
                    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                    $wpdb->delete( $wpdb->progressify_push_notifications_subscribers_table, [
                        'endpoint' => $endpoint,
                    ], ['%s'] );
                    // Clear relevant caches after delete
                    wp_cache_delete( 'progressify_push_subscribers_total', 'progressify' );
                    $reports[] = [
                        'status'   => 'failed',
                        'endpoint' => $endpoint,
                        'message'  => $report->getReason(),
                    ];
                }
            }
            return $reports;
        } catch ( \Exception $e ) {
            return [
                'error'   => true,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function doModalPushNotification( \WP_REST_Request $request ) {
        if ( !wp_verify_nonce( $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
            return new \WP_Error('invalid_nonce', 'Invalid nonce', [
                'status' => 403,
            ]);
        }
        $notificationData = $request->get_param( 'notificationData' );
        if ( empty( $notificationData ) ) {
            return new \WP_Error('invalid_data', 'Invalid notification data', [
                'status' => 400,
            ]);
        }
        $pushNotificationData = [
            'image'              => ( !empty( $notificationData['image'] ) ? wp_get_attachment_url( $notificationData['image'] ) : '' ),
            'title'              => sanitize_text_field( $notificationData['title'] ),
            'body'               => sanitize_textarea_field( $notificationData['message'] ),
            'data'               => [
                'url' => esc_url_raw( $notificationData['url'] ),
            ],
            'requireInteraction' => $notificationData['persistent'] === 'on',
            'vibrate'            => ( $notificationData['vibration'] === 'on' ? [200, 100, 200] : [] ),
            'actions'            => [],
        ];
        $sentReport = $this->sendPushNotification( 'everyone', $pushNotificationData );
        // Process the report
        $sent = 0;
        $failed = 0;
        if ( is_array( $sentReport ) ) {
            foreach ( $sentReport as $report ) {
                if ( $report['status'] === 'success' ) {
                    $sent++;
                } else {
                    $failed++;
                }
            }
            return new \WP_REST_Response([
                'status'  => '1',
                'message' => sprintf(
                    // translators: %1$d - number of sent notifications, %2$d - total number of recipients, %3$d - number of failed notifications
                    esc_html__( 'The notification was sent to %1$d out of %2$d recipients, with %3$d failure.', 'progressify' ),
                    $sent,
                    $sent + $failed,
                    $failed
                ),
            ], 200);
        }
        // Handle error case
        return new \WP_Error('sending_failed', $sentReport['message'] ?? esc_html__( 'Sending failed. There was an error on server.', 'progressify' ), [
            'status' => 500,
        ]);
    }

    public function doFluentCommunityNewPostPush( $feed ) {
        if ( !Plugin::isPluginActive( 'fluentcommunity' ) || Plugin::getSetting( 'pushNotifications[automation][fluentCommunity][newPost]' ) != 'on' || !$feed ) {
            return;
        }
        // Get the feed space and author
        $space = $feed->space;
        $author = $feed->user;
        if ( !$space || !$author ) {
            return;
        }
        // Get space role to determine notification behavior
        $spaceRole = $author->getSpaceRole( $space );
        $types = ['np_by_member_mail'];
        if ( in_array( $spaceRole, ['admin', 'moderator'] ) ) {
            $types[] = 'np_by_admin_mail';
        }
        // Get users who are subscribed to new post notifications in this space
        // Using the same logic as Fluent Community's email notifications
        $users = \FluentCommunity\App\Models\User::query()->where( function ( $query ) use($types, $space, $feed) {
            $query->whereHas( 'notificationSubscriptions', function ( $query ) use($types, $space) {
                $query->whereIn( 'notification_type', $types )->where( 'object_id', $space->id )->where( 'is_read', 1 );
            } );
            // Include mentioned users
            $mentionedUserIds = ( isset( $feed->meta['mentioned_user_ids'] ) ? $feed->meta['mentioned_user_ids'] : [] );
            if ( !empty( $mentionedUserIds ) ) {
                $query->orWhereIn( 'ID', $mentionedUserIds );
            }
            return $query;
        } )->whereHas( 'space_pivot', function ( $query ) use($space) {
            $query->where( 'space_id', $space->id )->where( 'status', 'active' );
        } )->whereHas( 'xprofile', function ( $query ) {
            return $query->where( 'status', 'active' );
        } )->where( 'ID', '!=', $author->ID )->pluck( 'ID' )->toArray();
        if ( empty( $users ) ) {
            return;
        }
        // Prepare notification data
        $notificationData = [
            'title' => sprintf( __( 'New Post by %1$s', 'progressify' ), $author->display_name ),
            'body'  => $feed->getHumanExcerpt( 100 ),
            'data'  => [
                'url' => $feed->getPermalink(),
            ],
        ];
        // Add space name to help users identify where the post is from
        if ( !empty( $space->title ) ) {
            $notificationData['badge'] = $space->title;
        }
        // Check if feed has a featured image
        if ( !empty( $feed->meta['featured_image'] ) ) {
            $notificationData['image'] = $feed->meta['featured_image'];
        }
        // Send push notification to all subscribed users
        $this->sendPushNotification( $users, $notificationData );
    }

    public function doFluentCommunityNewCommentPush( $comment, $feed ) {
        if ( !Plugin::isPluginActive( 'fluentcommunity' ) || Plugin::getSetting( 'pushNotifications[automation][fluentCommunity][newComment]' ) != 'on' || !$comment || !$feed ) {
            return;
        }
        $commentAuthor = $comment->user;
        if ( !$commentAuthor ) {
            return;
        }
        // Determine notification recipients based on comment type
        $notificationUserIds = [];
        // 1. Notify the post author if someone commented on their post
        if ( $comment->user_id != $feed->user_id ) {
            $notificationUserIds[] = $feed->user_id;
        }
        // 2. If this is a reply to another comment, notify the parent comment authors
        if ( $comment->parent_id ) {
            $parentUserIds = $comment->getCommentParentUserIds();
            if ( !empty( $parentUserIds ) ) {
                $notificationUserIds = array_merge( $notificationUserIds, $parentUserIds );
            }
        }
        // 3. Include mentioned users in the comment
        $mentionedUserIds = ( isset( $comment->meta['mentioned_user_ids'] ) ? $comment->meta['mentioned_user_ids'] : [] );
        if ( !empty( $mentionedUserIds ) ) {
            $notificationUserIds = array_merge( $notificationUserIds, $mentionedUserIds );
        }
        // Remove duplicates and exclude the comment author
        $notificationUserIds = array_unique( $notificationUserIds );
        $notificationUserIds = array_diff( $notificationUserIds, [$comment->user_id] );
        if ( empty( $notificationUserIds ) ) {
            return;
        }
        // Filter to only active users
        $users = \FluentCommunity\App\Models\User::query()->whereIn( 'ID', $notificationUserIds )->whereHas( 'xprofile', function ( $query ) {
            return $query->where( 'status', 'active' );
        } )->pluck( 'ID' )->toArray();
        if ( empty( $users ) ) {
            return;
        }
        // Prepare notification data
        $commentContent = wp_strip_all_tags( $comment->message );
        $commentExcerpt = mb_substr( $commentContent, 0, 100 );
        if ( mb_strlen( $commentContent ) > 100 ) {
            $commentExcerpt .= '...';
        }
        // Determine the notification title based on context
        if ( $comment->parent_id ) {
            // translators: %1$s - comment author display name
            $notificationTitle = sprintf( __( 'New Reply by %1$s', 'progressify' ), $commentAuthor->display_name );
        } else {
            // translators: %1$s - comment author display name
            $notificationTitle = sprintf( __( 'New Comment by %1$s', 'progressify' ), $commentAuthor->display_name );
        }
        $notificationData = [
            'title' => $notificationTitle,
            'body'  => $commentExcerpt,
            'data'  => [
                'url' => $feed->getPermalink() . '?comment_id=' . $comment->id,
            ],
        ];
        // Add space context
        if ( !empty( $feed->space->title ) ) {
            $notificationData['badge'] = $feed->space->title;
        }
        // Add commenter's avatar if available
        if ( !empty( $commentAuthor->avatar ) ) {
            $notificationData['icon'] = $commentAuthor->avatar;
        }
        // Tag by feed ID to group notifications from the same post
        $notificationData['tag'] = 'fluent_feed_' . $feed->id;
        $notificationData['renotify'] = true;
        // Send push notification to all relevant users
        $this->sendPushNotification( $users, $notificationData );
    }

}
