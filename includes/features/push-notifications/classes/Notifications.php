<?php

namespace DaftPlug\Progressify\Features\PushNotifications;

use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Features\PushNotifications;
use DaftPlug\Progressify\Helpers\ClientDetails;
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
        $serviceWorker .= "\n        /**\n         * Handle the 'push' event.\n         * - Show the new notification.\n         */\n        self.addEventListener('push', (event) => {\n          if (!event.data) {\n            console.log('No push data fetched');\n            return;\n          }\n\n          const notificationData = event.data.json();\n\n          event.waitUntil((async () => {\n            // Show the notification\n            await self.registration.showNotification(notificationData.title, notificationData);\n          })());\n        });\n\n        /**\n         * Handle notification click.\n         */\n        self.addEventListener('notificationclick', (event) => {\n          event.notification.close();\n          let urlToOpen = event.notification.data.url;\n          event.waitUntil((async () => {\n            if (clients.openWindow && urlToOpen) {\n              await clients.openWindow(urlToOpen);\n            }\n          })());\n        });\n\n        /**\n         * Listen for push subscription changes\n         */\n        self.addEventListener('pushsubscriptionchange', function(event) {\n          event.waitUntil(\n            fetch('" . get_rest_url() . "progressify/v1/push-subscription/update', {\n              method: 'PUT',\n              headers: {\n                'Content-Type': 'application/json',\n              },\n              body: JSON.stringify({\n                oldEndpoint: event.oldSubscription ? event.oldSubscription.endpoint : null,\n                newEndpoint: event.newSubscription ? event.newSubscription.endpoint : null,\n                newAuthKey: event.newSubscription ? event.newSubscription.toJSON().keys.auth : null,\n                newP256dhKey: event.newSubscription ? event.newSubscription.toJSON().keys.p256dh : null,\n              })\n            })\n            .then(response => {\n              if (!response.ok) {\n                throw new Error('Network response was not ok');\n              }\n              return response.json();\n            })\n            .then(data => {\n              if (data.status === 'success') {\n                return data;\n              }\n              throw new Error('Subscription updating failed');\n            })\n          );\n        });\n      ";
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
        if ( !is_array( $clientOptions ) ) {
            $clientOptions = [];
        }
        // A push service that redirects must not be followed off the allowlisted host.
        if ( !array_key_exists( 'allow_redirects', $clientOptions ) ) {
            $clientOptions['allow_redirects'] = false;
        }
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
                        // Free tier: the 20 most recent subscribers whose endpoint is still
                        // on an allowlisted push service. Newest first, so leftover junk
                        // rows from before that check cannot occupy the free send list.
                        // Ordered by id, not date: date holds display-formatted strings on
                        // rows from older versions, which sort alphabetically.
                        list( $allowWhere, $allowArgs ) = \DaftPlug\Progressify\Features\PushNotifications\Subscription::getEndpointAllowlistWhere();
                        $freeSql = "SELECT * FROM {$wpdb->progressify_push_notifications_subscribers_table} WHERE {$allowWhere} ORDER BY id DESC LIMIT 20";
                        if ( empty( $allowArgs ) ) {
                            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.NotPrepared
                            $subscribers = $wpdb->get_results( $freeSql, ARRAY_A );
                        } else {
                            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                            $subscribers = $wpdb->get_results( call_user_func_array( [$wpdb, 'prepare'], array_merge( [$freeSql], $allowArgs ) ), ARRAY_A );
                        }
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
            $result = self::sendToSubscriberRows( $subscribers, $notificationData );
            if ( !empty( $result['error'] ) && empty( $result['reports'] ) ) {
                return $result;
            }
            return $result['reports'] ?? [];
        } catch ( \Throwable $e ) {
            // Throwable, not Exception: a PHP Error raised anywhere in the web-push
            // or guzzle stack (a missing function on a site with a conflicting
            // vendor bundle, say) would otherwise escape and take the whole request
            // down with it. Sending a notification is never worth 500ing the caller,
            // and the caller here is often subscribe itself.
            Utils::debugLog( 'Progressify: push notification send failed: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() );
            return [
                'error'   => true,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Deliver one payload to an already-loaded set of subscriber rows.
     *
     * Rows whose endpoint or keys would be rejected on subscribe are skipped,
     * so a later send cannot call a URL that was stored before that check.
     *
     * `$recordReport` is false for a queue batch. The queue writes one report
     * when the whole job finishes, so a batch must not replace that report
     * with its own slice. Immediate sends (the welcome notification) record
     * themselves.
     *
     * @return array{sent: int, failed: int, pruned: int, browsers: array, reports: array, error?: bool, message?: string}
     */
    public static function sendToSubscriberRows( $subscribers, $notificationData = [], $recordReport = true ) {
        global $wpdb;
        $wpdb->progressify_push_notifications_subscribers_table = $wpdb->prefix . 'progressify_push_notifications_subscribers';
        $subscribers = array_values( array_filter( (array) $subscribers, function ( $subscriber ) {
            return is_array( $subscriber ) && \DaftPlug\Progressify\Features\PushNotifications\Subscription::isAllowedPushEndpoint( $subscriber['endpoint'] ?? '' ) && \DaftPlug\Progressify\Features\PushNotifications\Subscription::hasValidSubscriptionKeys( $subscriber['auth_key'] ?? '', $subscriber['p256dh_key'] ?? '' );
        } ) );
        if ( empty( $subscribers ) ) {
            return [
                'sent'    => 0,
                'failed'  => 0,
                'reports' => [],
                'error'   => true,
                'message' => 'No subscribers found for the specified target',
            ];
        }
        $payload = wp_json_encode( $notificationData );
        if ( !is_string( $payload ) ) {
            return [
                'sent'    => 0,
                'failed'  => 0,
                'reports' => [],
                'error'   => true,
                'message' => 'Notification payload could not be encoded',
            ];
        }
        try {
            $webPush = self::setupWebPush();
            foreach ( $subscribers as $subscriber ) {
                $subscription = Subscription::create( [
                    'endpoint'        => $subscriber['endpoint'],
                    'publicKey'       => $subscriber['p256dh_key'],
                    'authToken'       => $subscriber['auth_key'],
                    'contentEncoding' => $subscriber['content_encoding'] ?? 'aesgcm',
                ] );
                $webPush->queueNotification( $subscription, $payload );
            }
            $reports = [];
            $sent = 0;
            $failed = 0;
            $pruned = 0;
            $browsers = [];
            $removedExpired = false;
            $browserByEndpoint = [];
            foreach ( $subscribers as $subscriber ) {
                $browserName = ClientDetails::presentName( $subscriber['browser_name'] ?? '' );
                if ( $browserName === '' ) {
                    $browserName = ClientDetails::UNKNOWN_NAME;
                }
                $browserByEndpoint[$subscriber['endpoint']] = $browserName;
            }
            foreach ( $webPush->flush() as $report ) {
                $endpoint = $report->getRequest()->getUri()->__toString();
                $browserName = ( isset( $browserByEndpoint[$endpoint] ) ? $browserByEndpoint[$endpoint] : ClientDetails::UNKNOWN_NAME );
                if ( !isset( $browsers[$browserName] ) ) {
                    $browsers[$browserName] = [
                        'sent'   => 0,
                        'failed' => 0,
                    ];
                }
                if ( $report->isSuccess() ) {
                    $sent++;
                    $browsers[$browserName]['sent']++;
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
                        $pruned++;
                    }
                    $failed++;
                    $browsers[$browserName]['failed']++;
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
            return [
                'sent'     => $sent,
                'failed'   => $failed,
                'pruned'   => $pruned,
                'browsers' => $browsers,
                'reports'  => $reports,
            ];
        } catch ( \Throwable $e ) {
            Utils::debugLog( 'Progressify: push notification send failed: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() );
            return [
                'sent'    => 0,
                'failed'  => 0,
                'reports' => [],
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
        if ( is_array( $sentReport ) && isset( $sentReport[0] ) && is_array( $sentReport[0] ) ) {
            return new \WP_REST_Response([
                'status'  => '1',
                'message' => esc_html__( 'The notification was sent.', 'progressify' ),
            ], 200);
        }
        return new \WP_Error('sending_failed', ( is_array( $sentReport ) ? $sentReport['message'] ?? esc_html__( 'Sending failed. There was an error on server.', 'progressify' ) : esc_html__( 'Sending failed. There was an error on server.', 'progressify' ) ), [
            'status' => 500,
        ]);
    }

    /**
     * Audience for a manual send. Everyone, unless a logged-in, role, device,
     * operating system, or country filter was chosen.
     */
    private function manualPushTarget( $notificationData ) {
        $audience = sanitize_key( $notificationData['notificationAudience'] ?? 'everyone' );
        if ( !in_array( $audience, [
            'everyone',
            'logged_in',
            'logged_out',
            'role'
        ], true ) ) {
            $audience = 'everyone';
        }
        $device = sanitize_text_field( $notificationData['notificationDevice'] ?? '' );
        $os = sanitize_text_field( $notificationData['notificationOs'] ?? '' );
        $country = sanitize_text_field( $notificationData['notificationCountry'] ?? '' );
        if ( !in_array( $device, ['Smartphone', 'Tablet', 'Desktop'], true ) ) {
            $device = '';
        }
        if ( !in_array( $os, [
            'Android',
            'iOS',
            'Windows',
            'Mac',
            'Linux',
            'Ubuntu',
            'FreeBSD',
            'Chrome OS'
        ], true ) ) {
            $os = '';
        }
        $country = \DaftPlug\Progressify\Helpers\Utils::limitChars( $country, 100 );
        $role = sanitize_key( $notificationData['notificationRole'] ?? '' );
        if ( $audience === 'role' && ($role === '' || !get_role( $role )) ) {
            return new \WP_Error('invalid_audience', __( 'Choose a valid role.', 'progressify' ), [
                'status' => 400,
            ]);
        }
        if ( $audience === 'everyone' && $device === '' && $os === '' && $country === '' ) {
            return [
                'type' => 'everyone',
            ];
        }
        return [
            'type'    => 'segment',
            'segment' => [
                'audience' => $audience,
                'role'     => $role,
                'device'   => $device,
                'os'       => $os,
                'country'  => $country,
            ],
        ];
    }

    /**
     * Unix time for a manual send. "now" is the current time; "later" is parsed
     * in the site timezone.
     */
    private function manualPushRunAt( $notificationData ) {
        $when = sanitize_key( $notificationData['notificationSchedule'] ?? 'now' );
        if ( $when !== 'later' ) {
            return time();
        }
        $raw = sanitize_text_field( $notificationData['notificationScheduleAt'] ?? '' );
        $scheduled = ( $raw !== '' ? date_create_immutable( $raw, wp_timezone() ) : false );
        if ( !$scheduled ) {
            return new \WP_Error('invalid_schedule', __( 'Choose a date and time.', 'progressify' ), [
                'status' => 400,
            ]);
        }
        $runAt = $scheduled->getTimestamp();
        if ( $runAt < time() - MINUTE_IN_SECONDS ) {
            return new \WP_Error('invalid_schedule', __( 'Choose a time in the future.', 'progressify' ), [
                'status' => 400,
            ]);
        }
        return $runAt;
    }

}
