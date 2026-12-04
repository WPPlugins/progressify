<?php

namespace DaftPlug\Progressify\Features;

use DaftPlug\Progressify\Features\OfflineUsage\ServiceWorker;
use DaftPlug\Progressify\Features\WebAppManifest\Manifest;

if (!defined('ABSPATH')) {
  exit();
}

/**
 * Site Health tests for the pieces a PWA needs before it can install or push.
 *
 * Direct tests, so they show on Tools > Site Health without a custom REST route.
 */
class SiteHealth
{
  /**
   * @param array $tests
   * @return array
   */
  public static function registerTests($tests)
  {
    if (!is_array($tests)) {
      $tests = [];
    }
    if (!isset($tests['direct']) || !is_array($tests['direct'])) {
      $tests['direct'] = [];
    }

    $tests['direct']['progressify_https'] = [
      'label' => __('Progressify site is on HTTPS', 'progressify'),
      'test' => [self::class, 'testHttps'],
    ];
    $tests['direct']['progressify_manifest'] = [
      'label' => __('Progressify web app manifest is reachable', 'progressify'),
      'test' => [self::class, 'testManifest'],
    ];
    $tests['direct']['progressify_service_worker'] = [
      'label' => __('Progressify service worker is served with its scope', 'progressify'),
      'test' => [self::class, 'testServiceWorker'],
    ];
    $tests['direct']['progressify_vapid'] = [
      'label' => __('Progressify push keys are present', 'progressify'),
      'test' => [self::class, 'testVapid'],
    ];

    return $tests;
  }

  public static function testHttps()
  {
    $test = 'progressify_https';
    $label = __('Progressify site is on HTTPS', 'progressify');
    $home = wp_parse_url(home_url());
    $scheme = isset($home['scheme']) ? strtolower((string) $home['scheme']) : '';
    $host = isset($home['host']) ? strtolower((string) $home['host']) : '';

    if ($scheme === 'https') {
      return self::result($test, $label, 'good', __('The site address uses HTTPS. Installed web apps and push notifications require it on a public site.', 'progressify'));
    }

    if (self::isLocalHost($host)) {
      return self::result($test, $label, 'good', __('This site is on localhost, which browsers treat as a secure context. A public address still needs HTTPS before a PWA can install or receive push notifications.', 'progressify'));
    }

    return self::result($test, $label, 'critical', __('The site address uses HTTP. Browsers refuse to install a PWA or subscribe to push on a public site that is not served over HTTPS.', 'progressify'), self::settingsAction());
  }

  public static function testManifest()
  {
    $test = 'progressify_manifest';
    $label = __('Progressify web app manifest is reachable', 'progressify');
    $url = Manifest::getManifestUrl(false);
    $response = self::request($url, 2);

    if (is_wp_error($response)) {
      return self::result(
        $test,
        $label,
        'recommended',
        sprintf(
          /* translators: %s: error message */
          __('Progressify could not request the manifest from this server. Browsers may still reach it. The error was: %s', 'progressify'),
          $response->get_error_message(),
        ),
        self::settingsAction(),
      );
    }

    $code = (int) wp_remote_retrieve_response_code($response);
    if ($code !== 200) {
      return self::result(
        $test,
        $label,
        'critical',
        sprintf(
          /* translators: %d: HTTP status code */
          __('The manifest URL responded with HTTP %d. Browsers need a 200 response before they can install the web app.', 'progressify'),
          $code,
        ),
        self::settingsAction(),
      );
    }

    $body = wp_remote_retrieve_body($response);
    $manifest = json_decode($body, true);
    if (!is_array($manifest)) {
      return self::result($test, $label, 'critical', __('The manifest URL responded, but the body is not JSON.', 'progressify'), self::settingsAction());
    }

    $name = isset($manifest['name']) ? trim((string) $manifest['name']) : '';
    $startUrl = isset($manifest['start_url']) ? trim((string) $manifest['start_url']) : '';
    $scope = isset($manifest['scope']) ? trim((string) $manifest['scope']) : '';
    $display = isset($manifest['display']) ? trim((string) $manifest['display']) : '';
    if ($name === '' || $startUrl === '' || $scope === '' || $display === '') {
      return self::result($test, $label, 'recommended', __('The manifest is reachable, but name, start URL, scope, or display is empty. Set them under Web App Manifest.', 'progressify'), self::settingsAction('admin.php?page=progressify-settings#/web-app-manifest/'));
    }

    return self::result(
      $test,
      $label,
      'good',
      sprintf(
        /* translators: 1: app name, 2: scope path */
        __('The manifest is reachable and names "%1$s" with scope %2$s.', 'progressify'),
        $name,
        $scope,
      ),
    );
  }

  public static function testServiceWorker()
  {
    $test = 'progressify_service_worker';
    $label = __('Progressify service worker is served with its scope', 'progressify');
    $page = self::request(home_url('/'), 2);
    if (is_wp_error($page)) {
      return self::result(
        $test,
        $label,
        'recommended',
        sprintf(
          /* translators: %s: error message */
          __('Progressify could not request the front page from this server, so it could not confirm the registration script. The error was: %s', 'progressify'),
          $page->get_error_message(),
        ),
      );
    }

    $pageCode = (int) wp_remote_retrieve_response_code($page);
    $pageBody = wp_remote_retrieve_body($page);
    if ($pageCode !== 200 || strpos($pageBody, 'serviceWorker.register') === false || strpos($pageBody, 'progressify_serviceworker') === false) {
      return self::result($test, $label, 'critical', __('The front page does not include the Progressify service worker registration script. Browsers will not register it.', 'progressify'), self::settingsAction());
    }

    $url = ServiceWorker::getServiceWorkerUrl(false);
    // A redirect breaks registration. Do not follow one.
    $response = self::request($url, 0);
    if (is_wp_error($response)) {
      return self::result(
        $test,
        $label,
        'recommended',
        sprintf(
          /* translators: %s: error message */
          __('The front page registers a service worker, but this server could not request that URL. The error was: %s', 'progressify'),
          $response->get_error_message(),
        ),
      );
    }

    $code = (int) wp_remote_retrieve_response_code($response);
    if ($code !== 200) {
      return self::result(
        $test,
        $label,
        'critical',
        sprintf(
          /* translators: %d: HTTP status code */
          __('The service worker URL responded with HTTP %d. A redirect or an error here stops browsers from registering it.', 'progressify'),
          $code,
        ),
        self::settingsAction(),
      );
    }

    $contentType = (string) wp_remote_retrieve_header($response, 'content-type');
    if (stripos($contentType, 'javascript') === false) {
      return self::result($test, $label, 'critical', __('The service worker URL did not respond with JavaScript.', 'progressify'), self::settingsAction());
    }

    $expectedScope = ServiceWorker::getAllowedScopePath();
    $allowed = trim((string) wp_remote_retrieve_header($response, 'service-worker-allowed'));
    if ($allowed !== $expectedScope) {
      return self::result(
        $test,
        $label,
        'critical',
        sprintf(
          /* translators: 1: header value, 2: expected scope */
          __('The Service-Worker-Allowed header is "%1$s", but the web app scope is %2$s. The worker cannot control the scope the manifest declares.', 'progressify'),
          $allowed === '' ? __('missing', 'progressify') : $allowed,
          $expectedScope,
        ),
        self::settingsAction(),
      );
    }

    $body = wp_remote_retrieve_body($response);
    if ($body === '' || strpos($body, 'importScripts') === false) {
      return self::result($test, $label, 'critical', __('The service worker response is empty or is not the Progressify worker.', 'progressify'), self::settingsAction());
    }

    return self::result(
      $test,
      $label,
      'good',
      sprintf(
        /* translators: %s: scope path */
        __('The front page registers the service worker, and the response allows scope %s.', 'progressify'),
        $expectedScope,
      ),
    );
  }

  public static function testVapid()
  {
    $test = 'progressify_vapid';
    $label = __('Progressify push keys are present', 'progressify');

    if (!extension_loaded('openssl') || !extension_loaded('mbstring')) {
      return self::result($test, $label, 'critical', __('PHP is missing the OpenSSL or mbstring extension, so Progressify cannot create the keys push notifications need.', 'progressify'));
    }

    $keys = get_option('progressify_vapid_keys');
    $publicKey = is_array($keys) ? trim((string) ($keys['publicKey'] ?? '')) : '';
    $privateKey = is_array($keys) ? trim((string) ($keys['privateKey'] ?? '')) : '';
    if ($publicKey === '' || $privateKey === '') {
      return self::result($test, $label, 'recommended', __('Push keys have not been created yet. Progressify creates them the first time a visitor loads the site.', 'progressify'));
    }

    return self::result($test, $label, 'good', __('Push keys are stored. Progressify can send notifications to subscribers.', 'progressify'));
  }

  /**
   * @param string $host
   */
  private static function isLocalHost($host)
  {
    if ($host === 'localhost' || $host === '127.0.0.1' || $host === '::1') {
      return true;
    }

    $length = strlen('.localhost');
    return strlen($host) > $length && substr($host, -$length) === '.localhost';
  }

  /**
   * @param string $url
   * @param int    $redirection
   * @return array|\WP_Error
   */
  private static function request($url, $redirection)
  {
    return wp_remote_get($url, [
      'timeout' => 10,
      'redirection' => $redirection,
      'limit_response_size' => 262144,
      'headers' => [
        'User-Agent' => 'Progressify Site Health',
      ],
    ]);
  }

  /**
   * @param string $url
   */
  private static function settingsAction($url = 'admin.php?page=progressify-settings')
  {
    return sprintf('<p><a href="%1$s">%2$s</a></p>', esc_url(admin_url($url)), esc_html__('Open Progressify settings', 'progressify'));
  }

  /**
   * @param string $test
   * @param string $label
   * @param string $status
   * @param string $description
   * @param string $actions
   */
  private static function result($test, $label, $status, $description, $actions = '')
  {
    return [
      'label' => $label,
      'status' => $status,
      'badge' => [
        'label' => __('Progressify', 'progressify'),
        'color' => 'blue',
      ],
      'description' => '<p>' . esc_html($description) . '</p>',
      'actions' => $actions,
      'test' => $test,
    ];
  }
}

add_filter('site_status_tests', ['\\DaftPlug\\Progressify\\Features\\SiteHealth', 'registerTests']);
