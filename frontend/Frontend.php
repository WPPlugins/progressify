<?php

namespace DaftPlug\Progressify;

use DaftPlug\Progressify\Module\WebAppManifest;

if (!defined('ABSPATH')) {
  exit();
}

class Frontend
{
  private static $partials;

  public function __construct()
  {
    self::$partials = $this->generatePartials();

    add_action('wp_enqueue_scripts', [$this, 'loadAssets']);
  }

  public function loadAssets()
  {
    $dependencies = [];
    $dependencies[] = 'wp-i18n';

    wp_enqueue_script(Plugin::$pluginSlug . '-frontend', plugins_url('frontend/assets/js/frontend.min.js', Plugin::$pluginFile), $dependencies, Plugin::$pluginVersion, true);
    wp_set_script_translations(Plugin::$pluginSlug . '-frontend', Plugin::$pluginSlug);
    $dependencies[] = Plugin::$pluginSlug . '-frontend';

    // Other localizations
    wp_localize_script(
      Plugin::$pluginSlug . '-frontend',
      Plugin::$pluginSlug . '_frontend_js_vars',
      apply_filters(Plugin::$pluginSlug . '_frontend_js_vars', [
        'homeUrl' => esc_url(Plugin::getHomeUrl('/', false)),
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'restUrl' => esc_url_raw(get_rest_url()),
        'restNonce' => wp_create_nonce('wp_rest'),
        'iconUrl' => WebAppManifest::getPwaIconUrl('maskable', 180),
        'hasActivePro' => \DaftPlug\Progressify\progressify_pro()->can_use_premium_code(),
        'slug' => Plugin::$pluginSlug,
        'settings' => Plugin::$settings,
        'userData' => [
          'device' => [
            'isSmartphone' => Plugin::isPlatform('smartphone'),
            'isTablet' => Plugin::isPlatform('tablet'),
            'isDesktop' => Plugin::isPlatform('desktop'),
          ],
          'os' => [
            'isAndroid' => Plugin::isPlatform('android'),
            'isIos' => Plugin::isPlatform('ios'),
            'isWindows' => Plugin::isPlatform('windows'),
            'isLinux' => Plugin::isPlatform('linux'),
            'isMac' => Plugin::isPlatform('mac'),
            'isUbuntu' => Plugin::isPlatform('ubuntu'),
            'isFreebsd' => Plugin::isPlatform('freebsd'),
            'isChromeos' => Plugin::isPlatform('chromeos'),
          ],
          'browser' => [
            'isChrome' => Plugin::isPlatform('chrome'),
            'isSafari' => Plugin::isPlatform('safari'),
            'isFirefox' => Plugin::isPlatform('firefox'),
            'isOpera' => Plugin::isPlatform('opera'),
            'isEdge' => Plugin::isPlatform('edge'),
            'isSamsung' => Plugin::isPlatform('samsung'),
            'isDuckduckgo' => Plugin::isPlatform('duckduckgo'),
            'isBrave' => Plugin::isPlatform('brave'),
            'isQq' => Plugin::isPlatform('qq'),
            'isUc' => Plugin::isPlatform('uc'),
            'isYandex' => Plugin::isPlatform('yandex'),
          ],
        ],
        'pluginsData' => [
          'dirUrl' => Plugin::$pluginDirUrl,
          'isActive' => [
            'woocommerce' => Plugin::isPluginActive('woocommerce'),
          ],
        ],
        'pageData' => [
          'builder' => Plugin::isPageBuilder(),
          'type' => [
            'isHome' => is_front_page() || is_home(),
            'isSingle' => is_single(),
            'isSingular' => is_singular(),
            'isBlogPost' => is_singular('post'),
            'isPage' => is_page(),
            'isSearch' => is_search(),
            'is404' => is_404(),
            'isCategory' => is_category(),
            'isTag' => is_tag(),
            'isAuthor' => is_author(),
            'isWooShop' => function_exists('is_shop') && is_shop(),
            'isWooProduct' => function_exists('is_product') && is_product(),
            'isWooCart' => function_exists('is_cart') && is_cart(),
            'isWooCheckout' => function_exists('is_checkout') && is_checkout(),
          ],
        ],
      ]),
    );
  }

  private static function generatePartials()
  {
    $partials = [
      'metaTags' => path_join(Plugin::$pluginDirPath, 'frontend/partials/metatags.php'),
      'offlineFallbackPage' => path_join(Plugin::$pluginDirPath, 'frontend/partials/offlinefallbackpage.php'),
    ];

    return $partials;
  }

  public static function renderPartial($key)
  {
    include self::$partials[$key];
  }
}