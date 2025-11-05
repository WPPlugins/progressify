<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\Plugin;

if (!defined('ABSPATH')) {
  exit();
}

class Installation
{
  public function __construct()
  {
    add_shortcode('pwa-install-button', [$this, 'renderInstallationButton']);
  }

  public function renderInstallationButton($atts)
  {
    if (Plugin::getSetting('installation[prompts][feature]') !== 'on') {
      return;
    }

    $installButton = '<pwa-install-button></pwa-install-button>';

    return $installButton;
  }
}