<?php

namespace DaftPlug\Progressify\Features;

if (!defined('ABSPATH')) {
  exit();
}

require_once __DIR__ . '/classes/PwaUsersAnalytics.php';
require_once __DIR__ . '/classes/PwaScorecard.php';

class Dashboard
{
  public function __construct()
  {
    new Dashboard\PwaUsersAnalytics();
    new Dashboard\PwaScorecard();
  }
}