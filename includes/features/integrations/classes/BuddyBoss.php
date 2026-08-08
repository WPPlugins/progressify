<?php

namespace DaftPlug\Progressify\Features\Integrations;

if (!defined('ABSPATH')) {
  exit();
}

class BuddyBoss
{
  /**
   * The routes anonymous visitors have to reach for the frontend to work: the
   * nonce issuer, the push subscription lifecycle (update and remove are also
   * called from the service worker, which has no page context at all) and the
   * PWA usage tracker. Admin routes are deliberately left out - they check
   * manage_options anyway, and an admin is authenticated, so BuddyBoss'
   * restriction never applies to them. Any new route reachable by logged out
   * visitors has to be added here too.
   */
  const PUBLIC_ROUTES = [
    '/progressify/v1/nonce',
    '/progressify/v1/push-subscription/add',
    '/progressify/v1/push-subscription/update',
    '/progressify/v1/push-subscription/sync',
    '/progressify/v1/push-subscription/remove',
    '/progressify/v1/pwa-users/upsert',
  ];

  public function __construct()
  {
    // BuddyBoss Platform's private network mode rejects the entire REST API for
    // logged out visitors on rest_authentication_errors, before a route's own
    // permission_callback runs, so Progressify's public endpoints come back as
    // 401 bb_rest_authorization_required and push subscription silently fails.
    // Both hooks are no-ops unless BuddyBoss Platform is active and restricting.
    add_filter('bb_exclude_endpoints_from_restriction', [$this, 'excludeEndpoints']);
    add_filter('rest_authentication_errors', [$this, 'allowPublicRoutes'], 999);
  }

  /**
   * The supported path: BuddyBoss skips its restriction for whitelisted routes.
   */
  public function excludeEndpoints($endpoints)
  {
    if (!is_array($endpoints)) {
      return $endpoints;
    }

    return array_merge($endpoints, self::PUBLIC_ROUTES);
  }

  /**
   * Fallback for BuddyBoss builds that restrict without honouring the whitelist
   * above. Only BuddyBoss' own restriction error is cleared, and only on the
   * public routes - every other authentication failure is left standing.
   */
  public function allowPublicRoutes($error)
  {
    if (!is_wp_error($error) || $error->get_error_code() !== 'bb_rest_authorization_required') {
      return $error;
    }

    return in_array($this->getCurrentRestRoute(), self::PUBLIC_ROUTES, true) ? null : $error;
  }

  /**
   * The route being served, normalised to a leading slash and no trailing one.
   * Covers pretty permalinks, the ?rest_route= query form and the case where
   * the request is inspected before WP has parsed it into query vars.
   */
  private function getCurrentRestRoute()
  {
    $route = '';

    if (isset($GLOBALS['wp']->query_vars['rest_route'])) {
      $route = $GLOBALS['wp']->query_vars['rest_route'];
    } elseif (isset($_GET['rest_route'])) {
      $route = wp_unslash($_GET['rest_route']);
    } elseif (isset($_SERVER['REQUEST_URI'])) {
      $path = wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH);
      $prefix = '/' . rest_get_url_prefix() . '/';
      $position = $path ? strpos($path, $prefix) : false;

      if ($position !== false) {
        $route = substr($path, $position + strlen($prefix) - 1);
      }
    }

    return '/' . trim(sanitize_text_field($route), '/');
  }
}
