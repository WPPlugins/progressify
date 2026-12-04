<?php
namespace DaftPlug\Progressify\Helpers;

use DeviceDetector\DeviceDetector;

final class Utils
{
  private function __construct() {} // prevent instantiation

  /**
   * Write a diagnostic line only when WP_DEBUG_LOG is enabled.
   *
   * Push failures and anonymous subscriptions used to call error_log() on
   * every occurrence, which fills the PHP error log on a busy site. WordPress
   * already points error_log at the debug log when this constant is true or
   * a file path.
   *
   * @param string $message
   */
  public static function debugLog($message)
  {
    if (!defined('WP_DEBUG_LOG') || !WP_DEBUG_LOG || !function_exists('error_log')) {
      return;
    }

    // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
    error_log($message);
  }

  public static function isPlatform($platform)
  {
    $userAgent = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '';
    $dd = new DeviceDetector($userAgent);
    $dd->parse();

    $platform = strtolower($platform);

    // Device type checks
    if (in_array($platform, ['smartphone', 'tablet', 'desktop'])) {
      return strpos(strtolower(str_replace(' ', '', $dd->getDeviceName('name'))), $platform) !== false;
    }

    // OS checks
    if (in_array($platform, ['android', 'ios', 'windows', 'linux', 'mac', 'ubuntu', 'freebsd', 'chromeos'])) {
      return strpos(strtolower(str_replace(' ', '', $dd->getOs('name'))), $platform) !== false;
    }

    // Browser checks
    if (in_array($platform, ['chrome', 'safari', 'firefox', 'opera', 'edge', 'samsung', 'duckduckgo', 'brave', 'qq', 'uc', 'yandex'])) {
      return strpos(strtolower(str_replace(' ', '', $dd->getClient('name'))), $platform) !== false;
    }

    return false;
  }

  public static function enqueueUaDetector()
  {
    if (!wp_script_is('progressify-ua-detector', 'registered')) {
      wp_register_script('progressify-ua-parser', plugins_url('assets/js/vendor/ua-parser.min.js', PROGRESSIFY_FILE), [], PROGRESSIFY_VERSION, true);
      wp_register_script('progressify-ua-detector', plugins_url('assets/js/uaDetector.js', PROGRESSIFY_FILE), ['progressify-ua-parser'], PROGRESSIFY_VERSION, true);
      wp_localize_script('progressify-ua-detector', 'progressify_ua_detector_vars', [
        'supportAllPlatforms' => self::getSetting('supportAllPlatforms'),
        'supportedPlatforms' => (array) self::getSetting('supportedPlatforms'),
      ]);
    }

    wp_enqueue_script('progressify-ua-detector');
  }

  /**
   * Public route handing out a current wp_rest nonce.
   *
   * The nonce printed into a page is bound to the visitor and expires within a
   * day, but page caches and the service worker replay that HTML to other
   * visitors and for far longer, so anything posting with it eventually gets a
   * 403 from WordPress. Frontend scripts fetch a fresh one from here instead.
   *
   * Safe to call from several features: it only registers once per request.
   */
  public static function registerRestNonceRoute()
  {
    static $registered = false;

    if ($registered) {
      return;
    }

    $registered = true;

    register_rest_route('progressify/v1', '/nonce', [
      'methods' => 'GET',
      'callback' => [self::class, 'getFreshRestNonce'],
      'permission_callback' => '__return_true',
    ]);
  }

  public static function getFreshRestNonce()
  {
    /*
     * WordPress resets the current user to 0 for any REST request that arrives
     * without a nonce (rest_cookie_check_errors()), and this route is by
     * definition that request. Minting the nonce now would bind it to user 0
     * while the request that spends it authenticates as the real user, and
     * wp_verify_nonce() would reject it with a 403 rest_cookie_invalid_nonce.
     * Logged out visitors are user 0 either way, which is why this only bites
     * on sites whose visitors are logged in. Re-resolve the user from the
     * cookie first - it is validated, so this grants nothing the caller did not
     * already prove it holds.
     */
    $userId = wp_validate_auth_cookie('', 'logged_in');

    if ($userId) {
      wp_set_current_user($userId);
    }

    $response = new \WP_REST_Response(['nonce' => wp_create_nonce('wp_rest')], 200);

    // Must never be stored by any cache layer, otherwise we are back to handing
    // out nonces that belong to somebody else.
    $response->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');

    return $response;
  }

  public static function enqueueRestNonce()
  {
    if (!wp_script_is('progressify-rest-nonce', 'registered')) {
      wp_register_script('progressify-rest-nonce', plugins_url('assets/js/restNonce.js', PROGRESSIFY_FILE), [], PROGRESSIFY_VERSION, true);
      wp_localize_script('progressify-rest-nonce', 'progressify_rest_nonce_js_vars', [
        'restUrl' => esc_url_raw(get_rest_url()),
      ]);
    }

    wp_enqueue_script('progressify-rest-nonce');
  }

  public static function isPluginActive($pluginSlug)
  {
    $wp_plugin_lib = path_join(ABSPATH, 'wp-admin/includes/plugin.php');
    if (file_exists($wp_plugin_lib)) {
      include_once $wp_plugin_lib;
    }

    $paths = [
      'woocommerce' => 'woocommerce/woocommerce.php',
      'buddypress' => 'buddypress/bp-loader.php',
      'peepso' => 'peepso-core/peepso.php',
      'yoastseo' => 'wordpress-seo/wp-seo.php',
      'rankmathseo' => 'seo-by-rank-math/rank-math.php',
      'allinoneseo' => 'all-in-one-seo-pack/all_in_one_seo_pack.php',
      'ultimatemember' => 'ultimate-member/ultimate-member.php',
      'wprocket' => 'wp-rocket/wp-rocket.php',
      'lightspeed' => 'lightspeed-cache/lightspeed-cache.php',
      'fluentcommunity' => 'fluent-community/fluent-community.php',
    ];

    return is_plugin_active($paths[strtolower($pluginSlug)] ?? "{$pluginSlug}/{$pluginSlug}.php");
  }

  public static function isPageBuilder($pageBuilder = null)
  {
    $currentBuilder = 'unknown';
    $post_id = get_the_ID();

    // Elementor detection
    if ($currentBuilder === 'unknown' && class_exists('\Elementor\Plugin')) {
      $elementor_data = get_post_meta($post_id, '_elementor_data', true);
      $is_elementor = false;

      if (!empty($elementor_data)) {
        $is_elementor = true;
      } else {
        try {
          $elementor = \Elementor\Plugin::instance();
          if ($elementor && $elementor->documents && $post_id) {
            $document = $elementor->documents->get($post_id);
            if ($document && method_exists($document, 'is_built_with_elementor')) {
              $is_elementor = $document->is_built_with_elementor();
            }
          }
        } catch (\Exception $e) {
          // Silently fail if Elementor isn't fully initialized
        }
      }

      if ($is_elementor) {
        $currentBuilder = 'elementor';
      }
    }

    // Divi detection
    if ($currentBuilder === 'unknown' && function_exists('et_pb_is_pagebuilder_used')) {
      if (et_pb_is_pagebuilder_used($post_id) || !empty(et_theme_builder_get_template_layouts())) {
        $currentBuilder = 'divi';
      }
    }

    // Oxygen detection
    if ($currentBuilder === 'unknown' && defined('CT_VERSION')) {
      if (!empty(get_post_meta($post_id, 'ct_builder_shortcodes', true)) || (function_exists('ct_template_output') && ct_template_output(true))) {
        $currentBuilder = 'oxygen';
      }
    }

    // Beaver Builder detection
    if ($currentBuilder === 'unknown' && class_exists('FLBuilder')) {
      if (class_exists('FLBuilderModel') && method_exists('FLBuilderModel', 'is_builder_enabled') && FLBuilderModel::is_builder_enabled($post_id)) {
        $currentBuilder = 'beaver';
      } elseif (class_exists('FLThemeBuilderLayoutData') && method_exists('FLThemeBuilderLayoutData', 'get_current_page_content_ids') && !empty(FLThemeBuilderLayoutData::get_current_page_content_ids())) {
        $currentBuilder = 'beaver';
      }
    }

    // Bricks detection
    if ($currentBuilder === 'unknown' && defined('BRICKS_VERSION')) {
      if (!empty(get_post_meta($post_id, 'bricks_data', true))) {
        $currentBuilder = 'bricks';
      }
    }

    // Block editor detection
    if ($currentBuilder === 'unknown' && function_exists('wp_is_block_theme') && wp_is_block_theme()) {
      $currentBuilder = 'block-editor';
    }

    // If a specific builder is passed, return boolean
    if ($pageBuilder !== null) {
      return $currentBuilder === $pageBuilder;
    }

    // Otherwise return the detected builder name
    return $currentBuilder;
  }

  public static function isWpCommentsEnabled()
  {
    if (get_option('default_comment_status') !== 'open') {
      return false;
    }

    $third_party_plugins = ['disqus-comment-system/disqus.php', 'jetpack/jetpack.php', 'wpDiscuz/class.WpdiscuzCore.php'];

    foreach ($third_party_plugins as $plugin) {
      if (is_plugin_active($plugin)) {
        return false;
      }
    }

    return true;
  }

  public static function getCurrentUrl($clean = false)
  {
    $http = 'http';
    if (isset($_SERVER['HTTPS'])) {
      $http = 'https';
    }
    $host = isset($_SERVER['HTTP_HOST']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST'])) : '';
    $requestUri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';

    if ($clean == true) {
      return trim(strtok($http . '://' . htmlentities($host) . htmlentities($requestUri), '?'));
    } else {
      return $http . '://' . htmlentities($host) . htmlentities($requestUri);
    }
  }

  public static function getHomeUrl($path = '/', $trailingSlash = true)
  {
    return $trailingSlash ? trailingslashit(home_url($path, 'https')) : untrailingslashit(home_url($path, 'https'));
  }

  public static function getDomainFromUrl($url)
  {
    $url = trim((string) $url);
    if ($url === '') {
      return '';
    }
    // Strip protocol
    $url = preg_replace('#^\s*https?://#i', '', $url);
    // Strip path/query/fragment by parsing as host
    $host = wp_parse_url('http://' . $url, PHP_URL_HOST); // ensure host context
    $host = $host ?: $url;
    // Lowercase, strip leading www., trailing dot
    $host = strtolower($host);
    $host = preg_replace('#^www\.#i', '', $host);
    $host = rtrim($host, '.');
    // Normalize IDN to ASCII if possible
    if (function_exists('idn_to_ascii')) {
      $idn = idn_to_ascii($host, 0, defined('INTL_IDNA_VARIANT_UTS46') ? INTL_IDNA_VARIANT_UTS46 : 0);
      if ($idn) {
        $host = $idn;
      }
    }

    return $host;
  }

  /**
   * Whether the running build can actually execute Pro code.
   *
   * Deliberately mirrors the SDK's premium-only licence check, but without the
   * suffix in the name. Freemius' deployment processor strips the body of any
   * `if` that calls a suffixed method, and it does not understand the `!`, so a
   * negated branch written that way would silently vanish from the free build.
   * The admin UI decides what to *show* and must behave identically in both
   * builds, so it uses this; includes/features/ decides what to *run* and keeps
   * the suffixed call so Freemius strips it.
   */
  public static function hasActivePro()
  {
    $fs = \DaftPlug\Progressify\progressify_pro();

    return $fs->is_premium() && $fs->can_use_premium_code();
  }

  /**
   * Where the in-admin "Enable Pro" CTAs point.
   *
   * Still the plugin's own page rather than the store: the click opens the Pro
   * popup in place, and only the button inside it leaves for daftplug.com.
   */
  public static function getUpgradeUrl()
  {
    return admin_url('admin.php?page=progressify&upgradeToPro=true');
  }

  /** The store page the popup's button opens. */
  public static function getPricingUrl($utmSource = 'plugin-admin-area')
  {
    return "https://daftplug.com/pricing/?utm_source={$utmSource}&utm_medium=progressify-admin-page&utm_campaign=upgrade-to-pro";
  }

  /** This plugin's own marketing page, for readers who want detail before price. */
  public static function getProInfoUrl($utmSource = 'plugin-admin-area')
  {
    return "https://daftplug.com/progressify/?utm_source={$utmSource}&utm_medium=progressify-admin-page&utm_campaign=learn-more";
  }

  /**
   * "Enable", not "Upgrade": Pro reads as a switch the site owner turns on
   * rather than purely a transaction, and every CTA now says the same thing.
   */
  public static function getUpgradeLabel()
  {
    return __('Enable Pro', 'progressify');
  }

  public static function getContent($file)
  {
    if (empty($file) || !is_file($file)) {
      return false;
    }

    // Initialize WP Filesystem
    global $wp_filesystem;
    if (empty($wp_filesystem)) {
      $wp_file_lib = path_join(ABSPATH, 'wp-admin/includes/file.php');
      if (file_exists($wp_file_lib)) {
        require_once $wp_file_lib;
      }
      WP_Filesystem();
    }

    $content = $wp_filesystem->get_contents($file);

    if ($content === false) {
      return false;
    }

    return $content;
  }

  public static function putContent($file, $content = null)
  {
    if (is_file($file)) {
      wp_delete_file($file);
    }

    if (empty($file)) {
      return false;
    }

    // Initialize WP Filesystem
    global $wp_filesystem;
    if (empty($wp_filesystem)) {
      $wp_file_lib = path_join(ABSPATH, 'wp-admin/includes/file.php');
      if (file_exists($wp_file_lib)) {
        require_once $wp_file_lib;
      }
      WP_Filesystem();
    }

    if (!$wp_filesystem->put_contents($file, $content, FS_CHMOD_FILE)) {
      return false;
    }

    return true;
  }

  public static function resizeImage($attachId, $width, $height, $ext = '', $crop = false)
  {
    // Ensure attachment ID is an integer
    $attachId = intval($attachId);

    // Verify that the attachment exists and is an image
    if (!wp_attachment_is_image($attachId)) {
      return false;
    }

    // Ensure width and height are positive integers
    $width = intval($width);
    $height = intval($height);

    if ($width <= 0 || $height <= 0) {
      return false; // Invalid dimensions
    }

    // Get the image source and dimensions
    $srcImg = wp_get_attachment_image_src($attachId, 'full');

    if (!$srcImg) {
      return false; // Could not get image src
    }

    $oldWidth = $srcImg[1];
    $oldHeight = $srcImg[2];

    if ($oldWidth == 0 || $oldHeight == 0) {
      return false; // Invalid original dimensions
    }

    $srcImgRatio = $oldWidth / $oldHeight;

    // Get the path to the source image
    $srcImgPath = get_attached_file($attachId);

    if (!file_exists($srcImgPath)) {
      return false;
    }

    $srcImgInfo = pathinfo($srcImgPath);

    // Calculate new dimensions
    if ($crop) {
      $newWidth = $width;
      $newHeight = $height;
    } else {
      $targetRatio = $width / $height;
      if ($targetRatio > $srcImgRatio) {
        // Fix height, adjust width
        $newHeight = $height;
        $newWidth = round($height * $srcImgRatio);
      } else {
        // Fix width, adjust height
        $newWidth = $width;
        $newHeight = round($width / $srcImgRatio);
      }
    }

    // Check if we need to change the file type
    $extension = strtolower($srcImgInfo['extension']);
    $desiredExtension = strtolower($ext);
    $changeFiletype = $desiredExtension && $extension != $desiredExtension;

    // If new dimensions are larger than original and not changing file type, return original image
    if ($newWidth >= $oldWidth && $newHeight >= $oldHeight && !$changeFiletype) {
      return [
        'url' => $srcImg[0],
        'width' => $oldWidth,
        'height' => $oldHeight,
      ];
    }

    // Build the new filename
    $filenameBase = $srcImgInfo['filename'];
    $newExtension = $changeFiletype ? $desiredExtension : $extension;
    $newFilename = "{$filenameBase}-{$newWidth}x{$newHeight}.{$newExtension}";

    // Use plugin's upload directory
    $dirname = PROGRESSIFY_UPLOAD_DIR;
    $newImgPath = $dirname . $newFilename;

    // Build the new image URL
    $uploads_base_url = PROGRESSIFY_UPLOAD_URL;
    $newImgUrl = $uploads_base_url . $newFilename;

    // If the new image already exists, return it
    if (file_exists($newImgPath)) {
      return [
        'url' => $newImgUrl,
        'width' => $newWidth,
        'height' => $newHeight,
      ];
    }

    // Load the image editor
    $image = wp_get_image_editor($srcImgPath);
    if (is_wp_error($image)) {
      return false; // Could not load image editor
    }

    // Resize the image
    $result = $image->resize($width, $height, $crop);
    if (is_wp_error($result)) {
      return false; // Could not resize image
    }

    // Set up save options
    $save_options = [];
    if ($changeFiletype) {
      $save_options['mime_type'] = 'image/' . $newExtension;
    }

    // Save the new image
    $result = $image->save($newImgPath, $save_options);

    if (is_wp_error($result)) {
      return false; // Could not save image
    }

    return [
      'url' => $newImgUrl,
      'width' => $newWidth,
      'height' => $newHeight,
    ];
  }

  /**
   * Full URL for an icon under assets/media/icons.
   *
   * Unknown paths, including older full URLs that do not point at one of those
   * files, resolve to the unknown icon.
   *
   * @param string $iconPath Relative path or legacy full URL.
   * @return string
   */
  public static function getIconUrl($iconPath)
  {
    return ClientDetails::iconUrl($iconPath);
  }

  public static function getUserData()
  {
    // Store relative paths only (without base URL) to avoid issues when plugin folder name changes
    $unknownIcon = 'unknown.png';

    // Platform mappings (already using relative paths)
    $platformData = [
      'devices' => [
        'smartphone' => ['name' => 'Smartphone', 'icon' => 'devices/smartphone.svg'],
        'tablet' => ['name' => 'Tablet', 'icon' => 'devices/tablet.svg'],
        'desktop' => ['name' => 'Desktop', 'icon' => 'devices/desktop.svg'],
      ],
      'os' => [
        'android' => ['name' => 'Android', 'icon' => 'operating-systems/android.png'],
        'ios' => ['name' => 'iOS', 'icon' => 'operating-systems/ios.png'],
        'windows' => ['name' => 'Windows', 'icon' => 'operating-systems/windows.png'],
        'mac' => ['name' => 'Mac', 'icon' => 'operating-systems/mac.png'],
        'linux' => ['name' => 'Linux', 'icon' => 'operating-systems/linux.png'],
        'ubuntu' => ['name' => 'Ubuntu', 'icon' => 'operating-systems/ubuntu.png'],
        'freebsd' => ['name' => 'FreeBSD', 'icon' => 'operating-systems/freebsd.png'],
        'chromeos' => ['name' => 'Chrome OS', 'icon' => 'operating-systems/chromeos.png'],
      ],
      'browsers' => [
        'chrome' => ['name' => 'Chrome', 'icon' => 'browsers/chrome.png'],
        'safari' => ['name' => 'Safari', 'icon' => 'browsers/safari.png'],
        'firefox' => ['name' => 'Firefox', 'icon' => 'browsers/firefox.png'],
        'opera' => ['name' => 'Opera', 'icon' => 'browsers/opera.png'],
        'edge' => ['name' => 'Edge', 'icon' => 'browsers/edge.png'],
        'samsung' => ['name' => 'Samsung Internet', 'icon' => 'browsers/samsunginternet.png'],
        'duckduckgo' => ['name' => 'DuckDuckGo', 'icon' => 'browsers/duckduckgo.png'],
        'brave' => ['name' => 'Brave', 'icon' => 'browsers/brave.png'],
        'qq' => ['name' => 'QQ Browser', 'icon' => 'browsers/qq.png'],
        'uc' => ['name' => 'UC Browser', 'icon' => 'browsers/uc.png'],
        'yandex' => ['name' => 'Yandex Browser', 'icon' => 'browsers/yandex.png'],
      ],
    ];

    // Get visitor's real IP address
    $visitor_ip = '';
    $ip_headers = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
    foreach ($ip_headers as $header) {
      $headerValue = isset($_SERVER[$header]) ? sanitize_text_field(wp_unslash($_SERVER[$header])) : '';
      if (!empty($headerValue)) {
        $ip_array = array_map('trim', explode(',', $headerValue));
        $visitor_ip = $ip_array[0];
        break;
      }
    }

    // Get country data using visitor's IP
    $response = wp_remote_get("https://get.geojs.io/v1/ip/country/{$visitor_ip}.json", [
      'timeout' => 2,
      'sslverify' => true,
    ]);

    $locationData = [];
    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
      $body = wp_remote_retrieve_body($response);
      $locationData = $body ? json_decode($body, true) : [];
    }

    $userData = [
      'country' => [
        'name' => 'Unknown',
        'icon' => $unknownIcon,
      ],
      'device' => [
        'name' => 'Unknown',
        'icon' => $unknownIcon,
      ],
      'os' => [
        'name' => 'Unknown',
        'icon' => $unknownIcon,
      ],
      'browser' => [
        'name' => 'Unknown',
        'icon' => $unknownIcon,
      ],
    ];

    // Set country if available (store relative path only)
    if ($locationData && isset($locationData['name'], $locationData['country'])) {
      $userData['country'] = [
        'name' => $locationData['name'],
        'icon' => 'flags/4x3/' . strtolower($locationData['country']) . '.svg',
      ];
    }

    // Set device type (store relative path only)
    foreach ($platformData['devices'] as $platform => $data) {
      if (self::isPlatform($platform)) {
        $userData['device'] = [
          'name' => $data['name'],
          'icon' => $data['icon'],
        ];
        break;
      }
    }

    // Set OS (store relative path only)
    foreach ($platformData['os'] as $platform => $data) {
      if (self::isPlatform($platform)) {
        $userData['os'] = [
          'name' => $data['name'],
          'icon' => $data['icon'],
        ];
        break;
      }
    }

    // Set browser (store relative path only)
    foreach ($platformData['browsers'] as $platform => $data) {
      if (self::isPlatform($platform)) {
        $userData['browser'] = [
          'name' => $data['name'],
          'icon' => $data['icon'],
        ];
        break;
      }
    }

    $userData['country']['name'] = ClientDetails::sanitizeCountryName(isset($userData['country']['name']) ? $userData['country']['name'] : '');
    $userData['country']['icon'] = ClientDetails::sanitizeIcon(isset($userData['country']['icon']) ? $userData['country']['icon'] : '');
    foreach (['device', 'os', 'browser'] as $part) {
      $userData[$part]['name'] = ClientDetails::sanitizeName(isset($userData[$part]['name']) ? $userData[$part]['name'] : '');
      $userData[$part]['icon'] = ClientDetails::sanitizeIcon(isset($userData[$part]['icon']) ? $userData[$part]['icon'] : '');
    }

    return $userData;
  }

  public static function escapeSvg($svgOrUrl, $classes = 'flex-shrink-0 size-4 fill-gray-400', $isUrl = false)
  {
    if ($isUrl) {
      $path = PROGRESSIFY_DIR_PATH . str_replace(PROGRESSIFY_DIR_URL, '', $svgOrUrl);
      if (!file_exists($path)) {
        return '';
      }

      // Initialize WP Filesystem
      global $wp_filesystem;
      if (empty($wp_filesystem)) {
        $wp_file_lib = path_join(ABSPATH, 'wp-admin/includes/file.php');
        if (file_exists($wp_file_lib)) {
          require_once $wp_file_lib;
        }
        WP_Filesystem();
      }

      $svg = $wp_filesystem->get_contents($path);
      if ($svg === false) {
        return '';
      }
    } else {
      $svg = $svgOrUrl;
    }

    $svg = preg_replace('/class="[^"]*"/', '', $svg);
    $svg = str_replace('<svg', '<svg class="' . esc_attr($classes) . '"', $svg);

    return str_replace(['\\', '"', "\n", "\r", "\t"], ['\\\\', '\\"', '', '', ''], $svg);
  }

  /**
   * Cut a string on a character boundary. Byte substr() splits non-Latin
   * characters and then json_encode() refuses the payload.
   */
  public static function limitChars($text, $length)
  {
    $text = (string) $text;
    $length = (int) $length;
    if ($length < 1 || $text === '') {
      return '';
    }

    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
      if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
      }

      return mb_substr($text, 0, $length, 'UTF-8');
    }

    return wp_html_excerpt($text, $length, '');
  }

  /**
   * Same as limitChars(), appending $more only when the text was actually cut.
   */
  public static function excerptChars($text, $length, $more = '...')
  {
    $text = (string) $text;
    $cut = self::limitChars($text, $length);
    if ($cut === $text) {
      return $text;
    }

    return $cut . $more;
  }

  /**
   * English source copy for front-end prompts. Stored settings that are empty
   * or still equal to these are treated as "use the translation", so a .po
   * file can change them after activation.
   */
  public static function getPromptTextSources()
  {
    return [
      'installationPromptsText' => 'Install Web App',
      'installationPromptsOverlayBannerMessage' => 'Get our web app. It won\'t take up space on your device.',
      'installationPromptsOverlaySnackbarMessage' => 'Installing uses no storage and offers a quick way back to our web app.',
      'installationPromptsOverlayMenuMessage' => 'Find what you need faster by installing our web app!',
      'installationPromptsOverlayFeedMessage' => 'Keep reading, even when you\'re on the train!',
      'installationPromptsOverlayCheckoutMessage' => 'Keep track of your orders. Our web app is fast, small and works offline.',
      'pushPromptMessage' => 'Would you like to enable notifications to stay updated with important alerts and updates?',
    ];
  }

  /**
   * Translated defaults. The literal __() calls are what Loco and .po files pick up.
   */
  public static function getPromptTextDefaults()
  {
    return [
      'installationPromptsText' => __('Install Web App', 'progressify'),
      'installationPromptsOverlayBannerMessage' => __('Get our web app. It won\'t take up space on your device.', 'progressify'),
      'installationPromptsOverlaySnackbarMessage' => __('Installing uses no storage and offers a quick way back to our web app.', 'progressify'),
      'installationPromptsOverlayMenuMessage' => __('Find what you need faster by installing our web app!', 'progressify'),
      'installationPromptsOverlayFeedMessage' => __('Keep reading, even when you\'re on the train!', 'progressify'),
      'installationPromptsOverlayCheckoutMessage' => __('Keep track of your orders. Our web app is fast, small and works offline.', 'progressify'),
      'pushPromptMessage' => __('Would you like to enable notifications to stay updated with important alerts and updates?', 'progressify'),
    ];
  }

  /**
   * Value to show and to send to the front end.
   * An empty setting, the "default" sentinel, or the original English copy
   * resolves through __(). Anything the site owner wrote is registered with
   * WPML and Polylang so they can translate that custom copy too.
   */
  public static function resolvePromptText($key)
  {
    $sources = self::getPromptTextSources();
    $defaults = self::getPromptTextDefaults();
    if (!isset($sources[$key])) {
      $value = self::getSetting($key);
      return is_string($value) ? $value : '';
    }

    $stored = self::getSetting($key);
    if (!is_string($stored) || $stored === '' || $stored === 'default' || $stored === $sources[$key]) {
      return $defaults[$key];
    }

    return self::translateCustomPromptString($key, $stored);
  }

  /**
   * Register a site-written prompt with WPML or Polylang and return the
   * translation for the current language when one exists.
   */
  public static function translateCustomPromptString($key, $value)
  {
    $name = 'prompt_' . $key;
    $value = (string) $value;

    if (has_filter('wpml_translate_single_string') || has_action('wpml_register_single_string')) {
      do_action('wpml_register_single_string', 'progressify', $name, $value);
      $translated = apply_filters('wpml_translate_single_string', $value, 'progressify', $name);
      if (is_string($translated) && $translated !== '') {
        return $translated;
      }
    }

    if (function_exists('pll_register_string')) {
      pll_register_string($name, $value, 'Progressify', true);
    }
    if (function_exists('pll__')) {
      $translated = pll__($value);
      if (is_string($translated) && $translated !== '') {
        return $translated;
      }
    }

    return $value;
  }

  /**
   * Collapse a saved prompt back to the empty sentinel when it is still the
   * default in the current language, so the next request can translate it.
   */
  public static function normalizePromptTextSetting($key, $value)
  {
    $sources = self::getPromptTextSources();
    $defaults = self::getPromptTextDefaults();
    if (!isset($sources[$key])) {
      return $value;
    }

    $value = is_string($value) ? trim($value) : '';
    if ($value === '' || $value === 'default' || $value === $sources[$key] || $value === $defaults[$key]) {
      return '';
    }

    return sanitize_textarea_field($value);
  }

  public static function getSetting($key)
  {
    $keys = preg_split('/\]\[|\[|\]/', $key, -1, PREG_SPLIT_NO_EMPTY);
    $settings = get_option('progressify_settings', []);

    foreach ($keys as $k) {
      if (isset($settings[$k])) {
        $settings = $settings[$k];
      } else {
        return false;
      }
    }

    return $settings;
  }
}
