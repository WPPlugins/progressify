<?php

namespace DaftPlug\Progressify\Features;

if (!defined('ABSPATH')) {
  exit();
}

require_once __DIR__ . '/classes/BuddyBoss.php';

class Integrations
{
  public function __construct()
  {
    new Integrations\BuddyBoss();
  }
}
