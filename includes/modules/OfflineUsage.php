<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\Helper\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class OfflineUsage {
    public function __construct() {
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
        add_action( 'parse_request', [$this, 'renderServiceWorker'] );
        add_action( 'parse_request', [$this, 'renderOfflineFallbackPage'] );
        add_action( 'wp_head', [$this, 'renderRegisterServiceWorker'] );
    }

    public function registerRoutes() {
        register_rest_route( 'progressify/v1', '/service-worker/generate', [
            'methods'             => 'POST',
            'callback'            => [$this, 'generateServiceWorkerFile'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function renderOfflineFallbackPage() {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        global $wp;
        global $wp_query;
        if ( !$wp_query->is_main_query() ) {
            return;
        }
        if ( isset( $wp->request ) && $wp->request === 'offline-fallback' ) {
            $wp_query->set( 'offline-fallback', 1 );
            nocache_headers();
            header( 'X-Robots-Tag: noindex, follow' );
            header( 'Content-Type: text/html; charset=utf-8' );
            include path_join( PROGRESSIFY_DIR_PATH, 'includes/views/offline-fallback-page.php' );
            exit;
        }
    }

    public function renderServiceWorker() {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        global $wp;
        global $wp_query;
        if ( !$wp_query->is_main_query() ) {
            return;
        }
        if ( isset( $wp->request ) && $wp->request === 'serviceworker.webworker' ) {
            $wp_query->set( 'serviceworker.webworker', 1 );
            nocache_headers();
            header( 'X-Robots-Tag: noindex, follow' );
            header( 'Content-Type: application/javascript; charset=utf-8' );
            header( 'Service-Worker-Allowed: /' );
            include PROGRESSIFY_UPLOAD_DIR . 'scripts/serviceworker.js';
            exit;
        }
    }

    public function generateServiceWorkerFile() {
        try {
            // Verify REST nonce
            $headers = ( function_exists( 'getallheaders' ) ? getallheaders() : [] );
            $nonce = '';
            if ( isset( $headers['X-WP-Nonce'] ) ) {
                $nonce = sanitize_text_field( $headers['X-WP-Nonce'] );
            } elseif ( isset( $_SERVER['HTTP_X_WP_NONCE'] ) ) {
                // Some environments pass headers via $_SERVER
                $nonce = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_WP_NONCE'] ) );
            }
            if ( empty( $nonce ) || !wp_verify_nonce( $nonce, 'wp_rest' ) ) {
                return new \WP_Error('invalid_nonce', 'Invalid nonce', [
                    'status' => 403,
                ]);
            }
            // Build the service worker content.
            $serviceWorkerContent = $this->buildServiceWorkerData();
            // Generate a cache key based on content and plugin version.
            $cacheKey = hash( 'crc32', $serviceWorkerContent . PROGRESSIFY_VERSION );
            $safe_slug = sanitize_key( 'progressify' );
            // Create header variables (they will be part of the file).
            $header = "const CACHE_VERSION = '" . esc_js( $cacheKey ) . "';\n";
            $header .= "const CACHE_PREFIX = '" . esc_js( $safe_slug ) . "';\n";
            $finalContent = $header . $serviceWorkerContent;
            if ( !file_exists( PROGRESSIFY_UPLOAD_DIR . 'scripts/' ) ) {
                wp_mkdir_p( PROGRESSIFY_UPLOAD_DIR . 'scripts/' );
            }
            $serviceWorkerPath = PROGRESSIFY_UPLOAD_DIR . 'scripts/serviceworker.js';
            Utils::putContent( $serviceWorkerPath, $finalContent );
            return new \WP_REST_Response([
                'status'  => 'success',
                'message' => 'Service worker file generated successfully',
            ], 200);
        } catch ( \Exception $e ) {
            return new \WP_Error('save_failed', $e->getMessage(), [
                'status' => 500,
            ]);
        }
    }

    public function buildServiceWorkerData() {
        $offlineFallbackPage = Utils::getHomeUrl( '/offline-fallback', false );
        $cachingStrategy = 'NetworkFirst';
        $cacheExpiration = ( intval( Utils::getSetting( 'offlineCacheExpirationTime' ) ) ?: 10 );
        $serviceworker = $this->loadWorkbox( '7.3.0' );
        $serviceworker .= $this->getBasicEventListeners();
        $serviceworker .= $this->getOfflinePageCaching( $offlineFallbackPage );
        $serviceworker .= $this->getRoutingRules( $cachingStrategy, $cacheExpiration );
        $serviceworker .= $this->getCacheCleanupLogic();
        $serviceworker .= $this->getThirdPartyIntegrations();
        return apply_filters( 'progressify_serviceworker', $serviceworker );
    }

    private function loadWorkbox( $workboxVersion ) {
        return "importScripts('https://storage.googleapis.com/workbox-cdn/releases/{$workboxVersion}/workbox-sw.js');";
    }

    private function getBasicEventListeners() {
        return "\r\n      self.addEventListener('install', () => self.skipWaiting());\r\n      self.addEventListener('activate', () => self.clients.claim());\r\n      self.addEventListener('message', (event) => {\r\n        if (event.data?.type === 'SKIP_WAITING') {\r\n          self.skipWaiting();\r\n        }\r\n      });\r\n    ";
    }

    private function getOfflinePageCaching( $offlineFallbackPage ) {
        return "\r\n      workbox.loadModule('workbox-cacheable-response');\r\n      workbox.loadModule('workbox-range-requests');\r\n\r\n      if (workbox.navigationPreload.isSupported()) {\r\n          workbox.navigationPreload.enable();\r\n      }\r\n\r\n      const cacheName = {\r\n        pages: CACHE_PREFIX + '-pages-' + CACHE_VERSION,\r\n        resources: CACHE_PREFIX + '-resources-' + CACHE_VERSION\r\n      };\r\n  \r\n      self.addEventListener('install', async(event) => {\r\n        event.waitUntil(\r\n          caches.open(cacheName.pages).then((cache) => {\r\n            return Promise.resolve(fetch('{$offlineFallbackPage}', {credentials: 'same-origin'}).then(response => response))\r\n              .then(response => cache.put('offline-fallback', response))\r\n              .catch(error => console.error('Failed to cache offline page:', error));\r\n          })\r\n        );\r\n      });\r\n    ";
    }

    private function getRoutingRules( $cachingStrategy, $cacheExpiration ) {
        return "\r\n      workbox.routing.registerRoute(/wp-admin(.*)|wp-json(.*)|(.*)preview=true(.*)/,\r\n        new workbox.strategies.NetworkOnly()\r\n      );\r\n\r\n      workbox.routing.registerRoute(({event}) => event.request.destination === 'document',\r\n        async (params) => {\r\n          try {\r\n            const response = await new workbox.strategies.{$cachingStrategy}({\r\n              cacheName: cacheName.pages,\r\n              plugins: [\r\n                new workbox.expiration.ExpirationPlugin({\r\n                  maxEntries: 50,\r\n                  maxAgeSeconds: 60 * 60 * 24 * {$cacheExpiration},\r\n                }),\r\n                new workbox.cacheableResponse.CacheableResponsePlugin({\r\n                  statuses: [0, 200]\r\n                }),\r\n              ],\r\n            }).handle(params);\r\n            \r\n            if (response) return response;\r\n            \r\n            console.log('Page not in cache, returning offline fallback');\r\n            const cache = await caches.open(cacheName.pages);\r\n            const fallback = await cache.match('offline-fallback');\r\n            \r\n            if (!fallback) {\r\n              console.error('Offline fallback not found in cache');\r\n              return new Response('Site is offline', {\r\n                status: 200,\r\n                headers: {'Content-Type': 'text/html'}\r\n              });\r\n            }\r\n            \r\n            return fallback;\r\n          } catch (error) {\r\n            console.error('Cache handling error:', error);\r\n            const cache = await caches.open(cacheName.pages);\r\n            return await cache.match('offline-fallback') || new Response('Site is offline', {\r\n              status: 200,\r\n              headers: {'Content-Type': 'text/html'}\r\n            });\r\n          }\r\n        }\r\n      );\r\n\r\n      workbox.routing.registerRoute(({event}) => event.request.destination !== 'document',\r\n        new workbox.strategies.{$cachingStrategy}({\r\n          cacheName: cacheName.resources,\r\n          plugins: [\r\n            new workbox.expiration.ExpirationPlugin({\r\n              maxEntries: 30,\r\n              maxAgeSeconds: 60 * 60 * 24 * {$cacheExpiration},\r\n            }),\r\n            new workbox.cacheableResponse.CacheableResponsePlugin({\r\n              statuses: [0, 200]\r\n            }),\r\n            new workbox.rangeRequests.RangeRequestsPlugin(),\r\n          ],\r\n        })\r\n      );\r\n    ";
    }

    private function getCacheCleanupLogic() {
        return "\r\n      self.addEventListener('activate', event => {\r\n        event.waitUntil(\r\n          (async () => {\r\n            // Claim clients immediately\r\n            clients.claim();\r\n\r\n            const cacheNames = await caches.keys();\r\n            const expectedCacheNames = [cacheName.pages, cacheName.resources];\r\n\r\n            // Delete all caches that don't match the current version\r\n            await Promise.all(\r\n              cacheNames.map(name => {\r\n                if (name.startsWith(CACHE_PREFIX) && !expectedCacheNames.includes(name)) {\r\n                  console.log('Deleting old cache:', name);\r\n                  return caches.delete(name);\r\n                }\r\n              })\r\n            );\r\n          })()\r\n        );\r\n      });\r\n    ";
    }

    private function getThirdPartyIntegrations() {
        if ( Utils::isPluginActive( 'onesignal' ) ) {
            return "importScripts('https://cdn.onesignal.com/sdks/OneSignalSDKWorker.js');";
        }
        if ( Utils::isPluginActive( 'webpushr' ) ) {
            return "importScripts('https://cdn.webpushr.com/sw-server.min.js');";
        }
    }

    public function renderRegisterServiceWorker() {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        wp_print_inline_script_tag( "if ('serviceWorker' in navigator) {\r\n          window.addEventListener('load', async () => {\r\n            try {\r\n              const registration = await navigator.serviceWorker.register(\r\n                '" . esc_url( $this->getServiceWorkerUrl( true ) ) . "', {\r\n                  scope: '" . esc_url( $this->getServiceWorkerScope() ) . "'\r\n                }\r\n              );\r\n            } catch (error) {\r\n              console.error('ServiceWorker registration failed:', error);\r\n            }\r\n          });\r\n      }", [
            'id'    => 'serviceworker',
            'async' => true,
        ] );
    }

    private function getServiceWorkerScope() {
        $homeUrlParts = wp_parse_url( Utils::getHomeUrl() );
        return ( isset( $homeUrlParts['path'] ) ? wp_json_encode( $homeUrlParts['path'] ) : '/' );
    }

    public static function getServiceWorkerUrl( $encoded = true ) {
        return ( $encoded ? wp_json_encode( Utils::getHomeUrl( '/serviceworker.webworker', false ) ) : Utils::getHomeUrl( '/serviceworker.webworker', false ) );
    }

}
