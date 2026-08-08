<?php

namespace DaftPlug\Progressify\Features\PushNotifications;

use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Features\PushNotifications;
use DaftPlug\Progressify\Helpers\Utils;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Notifications {
    public function __construct() {
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
        add_filter( 'progressify_serviceworker', [$this, 'addPushJsToServiceWorker'] );
    }

    public function registerRoutes() {
        register_rest_route( 'progressify/v1', '/push-subscribers/send', [
            'methods'             => 'POST',
            'callback'            => [$this, 'doModalPushNotification'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function addPushJsToServiceWorker( $serviceWorker ) {
        $serviceWorker .= "\r\n        /**\r\n         * Handle the 'push' event.\r\n         * - Show the new notification.\r\n         */\r\n        self.addEventListener('push', (event) => {\r\n          if (!event.data) {\r\n            console.log('No push data fetched');\r\n            return;\r\n          }\r\n\r\n          const notificationData = event.data.json();\r\n\r\n          event.waitUntil((async () => {\r\n            // Show the notification\r\n            await self.registration.showNotification(notificationData.title, notificationData);\r\n          })());\r\n        });\r\n\r\n        /**\r\n         * Handle notification click.\r\n         */\r\n        self.addEventListener('notificationclick', (event) => {\r\n          event.notification.close();\r\n          let urlToOpen = event.notification.data.url;\r\n          event.waitUntil((async () => {\r\n            if (clients.openWindow && urlToOpen) {\r\n              await clients.openWindow(urlToOpen);\r\n            }\r\n          })());\r\n        });\r\n\r\n        /**\r\n         * Listen for push subscription changes\r\n         */\r\n        self.addEventListener('pushsubscriptionchange', function(event) {\r\n          event.waitUntil(\r\n            fetch('" . get_rest_url() . "progressify/v1/push-subscription/update', {\r\n              method: 'PUT',\r\n              headers: {\r\n                'Content-Type': 'application/json',\r\n              },\r\n              body: JSON.stringify({\r\n                oldEndpoint: event.oldSubscription ? event.oldSubscription.endpoint : null,\r\n                newEndpoint: event.newSubscription ? event.newSubscription.endpoint : null,\r\n                newAuthKey: event.newSubscription ? event.newSubscription.toJSON().keys.auth : null,\r\n                newP256dhKey: event.newSubscription ? event.newSubscription.toJSON().keys.p256dh : null,\r\n              })\r\n            })\r\n            .then(response => {\r\n              if (!response.ok) {\r\n                throw new Error('Network response was not ok');\r\n              }\r\n              return response.json();\r\n            })\r\n            .then(data => {\r\n              if (data.status === 'success') {\r\n                return data;\r\n              }\r\n              throw new Error('Subscription updating failed');\r\n            })\r\n          );\r\n        });\r\n      ";
        return $serviceWorker;
    }

    public static function setupWebPush() {
        $vapidKeys = PushNotifications::getVapidKeys();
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
            'TTL'       => (string) (int) Utils::getSetting( 'pushTimeToLive' ),
            'batchSize' => (int) Utils::getSetting( 'pushBatchSize' ),
        ];
        // Verify push-service TLS against the CA bundle WordPress ships, instead of
        // disabling verification. Filter allows opting out on hosts with broken CA setups.
        $clientOptions = apply_filters( 'progressify_webpush_client_options', [
            'verify' => ABSPATH . WPINC . '/certificates/ca-bundle.crt',
        ] );
        $webPush = new WebPush(
            $auth,
            $defaultOptions,
            6,
            $clientOptions
        );
        $webPush->setDefaultOptions( $defaultOptions );
        $webPush->setAutomaticPadding( false );
        $webPush->setReuseVAPIDHeaders( true );
        return $webPush;
    }

    public static function sendPushNotification( $to = 'everyone', $notificationData = [] ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        try {
            $webPush = self::setupWebPush();
            // Default notification data
            $notificationData = wp_parse_args( $notificationData, [
                'title'              => '',
                'badge'              => '',
                'body'               => '',
                'icon'               => esc_url_raw( PwaAssets::getPwaIconUrl( 'rounded' ) ),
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
            // Plugin's Subscription class fully qualified - the bare name is taken by the WebPush library import.
            $cache_version = \DaftPlug\Progressify\Features\PushNotifications\Subscription::getSubscribersCacheVersion();
            // A single push endpoint URL targets exactly one subscription
            // (used by the welcome notification right after subscribing).
            $isEndpointTarget = is_string( $to ) && strpos( $to, 'http' ) === 0;
            switch ( true ) {
                case $to === 'everyone':
                    $subscribers_cache_key = 'progressify_push_subscribers_' . $cache_version . '_everyone_limited';
                    break;
                case $isEndpointTarget:
                    $subscribers_cache_key = 'progressify_push_subscribers_' . $cache_version . '_endpoint_' . md5( $to );
                    break;
                case is_numeric( $to ):
                    $subscribers_cache_key = 'progressify_push_subscribers_' . $cache_version . '_user_' . $to;
                    break;
                case is_array( $to ):
                    $subscribers_cache_key = 'progressify_push_subscribers_' . $cache_version . '_users_' . md5( implode( ',', $to ) );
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
                        // Free tier: the 20 earliest subscribers. Ordered by id, not date -
                        // date holds display-formatted strings on rows from older versions,
                        // which sort alphabetically.
                        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                        $subscribers = $wpdb->get_results( "SELECT * FROM {$wpdb->progressify_push_notifications_subscribers_table} ORDER BY id ASC LIMIT 20", ARRAY_A );
                        break;
                    case $isEndpointTarget:
                        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                        $subscribers = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->progressify_push_notifications_subscribers_table} WHERE endpoint = %s", $to ), ARRAY_A );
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
            $reports = [];
            $removedExpired = false;
            foreach ( $webPush->flush() as $report ) {
                $endpoint = $report->getRequest()->getUri()->__toString();
                if ( $report->isSuccess() ) {
                    $reports[] = [
                        'status'   => 'success',
                        'endpoint' => $endpoint,
                        'message'  => 'Notification sent successfully',
                    ];
                } else {
                    // Remove the subscription only when the push service says it's gone
                    // (404/410). Transient failures (rate limits, 5xx, network errors)
                    // must not permanently delete the subscriber.
                    if ( $report->isSubscriptionExpired() ) {
                        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                        $wpdb->delete( $wpdb->progressify_push_notifications_subscribers_table, [
                            'endpoint' => $endpoint,
                        ], ['%s'] );
                        $removedExpired = true;
                    }
                    $reports[] = [
                        'status'   => 'failed',
                        'endpoint' => $endpoint,
                        'message'  => $report->getReason(),
                    ];
                }
            }
            if ( $removedExpired ) {
                \DaftPlug\Progressify\Features\PushNotifications\Subscription::bumpSubscribersCacheVersion();
            }
            return $reports;
        } catch ( \Throwable $e ) {
            // Throwable, not Exception: a PHP Error raised anywhere in the web-push
            // or guzzle stack (a missing function on a site with a conflicting
            // vendor bundle, say) would otherwise escape and take the whole request
            // down with it. Sending a notification is never worth 500ing the caller,
            // and the caller here is often subscribe itself.
            // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
            error_log( 'Progressify: push notification send failed: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() );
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
            'image'              => ( !empty( $notificationData['notificationImage'] ) ? wp_get_attachment_url( $notificationData['notificationImage'] ) : '' ),
            'title'              => sanitize_text_field( $notificationData['notificationTitle'] ?? '' ),
            'body'               => sanitize_textarea_field( $notificationData['notificationMessage'] ?? '' ),
            'data'               => [
                'url' => esc_url_raw( $notificationData['notificationUrl'] ?? '' ),
            ],
            'requireInteraction' => ($notificationData['notificationPersistent'] ?? '') === 'on',
            'vibrate'            => ( ($notificationData['notificationVibration'] ?? '') === 'on' ? [200, 100, 200] : [] ),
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
                'message' => esc_html__( 'The notification was sent.', 'progressify' ),
            ], 200);
        }
        // Handle error case
        return new \WP_Error('sending_failed', $sentReport['message'] ?? esc_html__( 'Sending failed. There was an error on server.', 'progressify' ), [
            'status' => 500,
        ]);
    }

}
