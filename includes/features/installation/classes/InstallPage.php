<?php

namespace DaftPlug\Progressify\Features\Installation;

use DaftPlug\Progressify\Helpers\Utils;

if (!defined('ABSPATH')) {
  exit();
}

class InstallPage
{
  const INSTALL_PAGE_QUERY_VAR = 'progressify_install_page';

  public function __construct()
  {
    add_filter('query_vars', [$this, 'registerQueryVar']);
    add_action('template_redirect', [$this, 'renderInstallPage'], 0);
  }

  public function registerQueryVar($vars)
  {
    $vars[] = self::INSTALL_PAGE_QUERY_VAR;
    return $vars;
  }

  public function renderInstallPage()
  {
    if (!get_query_var(self::INSTALL_PAGE_QUERY_VAR)) {
      return;
    }

    nocache_headers();
    header('X-Robots-Tag: noindex, follow');
    header('Content-Type: text/html; charset=utf-8');

    include path_join(__DIR__, '../views/install-page.php');

    exit();
  }

  public static function getInstallPageUrl($encoded = true)
  {
    // Trailing-slashed base avoids WordPress's canonical trailing-slash redirect on subdirectory installs.
    $url = add_query_arg(self::INSTALL_PAGE_QUERY_VAR, '1', Utils::getHomeUrl('/', true));
    return $encoded ? wp_json_encode($url) : $url;
  }
}
