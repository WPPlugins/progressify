<?php

namespace DaftPlug\Progressify\Helpers;

if (!defined('ABSPATH')) {
  exit();
}

/**
 * Device, operating system, browser and country details stored for analytics
 * and push subscribers.
 *
 * Visitors send the device, operating system and browser fields. Icons have to
 * be a file shipped in assets/media/icons. Names have to be a known label or a
 * short string in a tight character set. The same checks run again when a row
 * is read back, and once after update on rows already in the database.
 */
class ClientDetails
{
  const UNKNOWN_NAME = 'Unknown';
  const UNKNOWN_ICON = 'unknown.png';
  const NAME_MAX = 50;
  const COUNTRY_NAME_MAX = 80;
  const CLEANUP_OPTION = 'progressify_client_details_cleanup_1';
  const CLEANUP_LOCK = 'progressify_normalize_lock';

  /**
   * @param mixed $value
   */
  public static function sanitizeName($value, $fallback = self::UNKNOWN_NAME)
  {
    if (!is_string($value)) {
      return $fallback;
    }

    $value = self::collapseWhitespace($value);
    if ($value === '') {
      return $fallback;
    }

    $known = self::knownNames();
    $key = strtolower($value);
    if (isset($known[$key])) {
      return $known[$key];
    }

    return self::matchLabel($value, self::NAME_MAX, '/^[\p{L}\p{N} .()\-\/]+$/u', $fallback);
  }

  /**
   * Country names come from the geo lookup, not from the visitor. A few
   * official names contain an apostrophe or a comma, which the device and
   * browser set does not need. Quotes, brackets and other markup characters
   * are still rejected.
   *
   * @param mixed $value
   */
  public static function sanitizeCountryName($value, $fallback = self::UNKNOWN_NAME)
  {
    if (!is_string($value)) {
      return $fallback;
    }

    $value = self::collapseWhitespace($value);
    if ($value === '') {
      return $fallback;
    }

    return self::matchLabel($value, self::COUNTRY_NAME_MAX, '/^[\p{L}\p{N} .()\-\/\',’]+$/u', $fallback);
  }

  /**
   * Relative icon path, or the unknown icon when the value is not one of the
   * files in assets/media/icons. Full plugin URLs from older rows are reduced
   * to that relative path first.
   *
   * @param mixed $iconPath
   */
  public static function sanitizeIcon($iconPath)
  {
    $relative = self::extractRelativeIcon($iconPath);
    if ($relative === '' || !self::isKnownIconFile($relative)) {
      return self::UNKNOWN_ICON;
    }

    return $relative;
  }

  /**
   * Full URL for an icon, always under this plugin's icon directory.
   *
   * @param mixed $iconPath
   */
  public static function iconUrl($iconPath)
  {
    $relative = self::sanitizeIcon($iconPath);
    $url = esc_url_raw(plugins_url('assets/media/icons/' . $relative, PROGRESSIFY_FILE));
    if ($url === '') {
      $url = esc_url_raw(plugins_url('assets/media/icons/' . self::UNKNOWN_ICON, PROGRESSIFY_FILE));
    }

    return $url;
  }

  /**
   * Name for a JSON response the admin reads with textContent.
   *
   * The value is already limited to the allowed character set. HTML-encoding
   * it here would show the entities in the table, because textContent does not
   * decode them. Callers that print the name in HTML should wrap it in esc_html().
   *
   * @param mixed $value
   */
  public static function presentName($value)
  {
    return self::sanitizeName($value);
  }

  /**
   * @param mixed $value
   */
  public static function presentCountryName($value)
  {
    return self::sanitizeCountryName($value);
  }

  /**
   * @param mixed $iconPath
   */
  public static function presentIconUrl($iconPath)
  {
    $url = esc_url(self::iconUrl($iconPath));
    if ($url === '') {
      $url = esc_url(self::iconUrl(self::UNKNOWN_ICON));
    }

    return $url;
  }

  /**
   * Prefer a visitor-supplied profile when it is present, then the server
   * fallback. Both paths go through the same checks.
   *
   * @param mixed $client
   * @param mixed $fallback
   * @return array{name: string, icon: string}
   */
  public static function resolveProfile($client, $fallback, $country = false)
  {
    $client = is_array($client) ? $client : [];
    $fallback = is_array($fallback) ? $fallback : [];

    $name = '';
    if (!empty($client['name']) && is_string($client['name'])) {
      $name = $client['name'];
    } elseif (!empty($fallback['name']) && is_string($fallback['name'])) {
      $name = $fallback['name'];
    }

    $icon = '';
    if (!empty($client['icon']) && is_string($client['icon'])) {
      $icon = $client['icon'];
    } elseif (!empty($fallback['icon']) && is_string($fallback['icon'])) {
      $icon = $fallback['icon'];
    }

    return [
      'name' => $country ? self::sanitizeCountryName($name) : self::sanitizeName($name),
      'icon' => self::sanitizeIcon($icon),
    ];
  }

  /**
   * @param mixed $device
   * @param mixed $os
   * @param mixed $browser
   * @param mixed $userData
   * @return array{country: array, device: array, os: array, browser: array}
   */
  public static function profilesFromUserData($device, $os, $browser, $userData)
  {
    $userData = is_array($userData) ? $userData : [];

    return [
      'country' => self::resolveProfile(null, isset($userData['country']) ? $userData['country'] : [], true),
      'device' => self::resolveProfile($device, isset($userData['device']) ? $userData['device'] : []),
      'os' => self::resolveProfile($os, isset($userData['os']) ? $userData['os'] : []),
      'browser' => self::resolveProfile($browser, isset($userData['browser']) ? $userData['browser'] : []),
    ];
  }

  /**
   * Normalize name and icon columns already stored for analytics and subscribers.
   *
   * Runs in small batches and remembers how far it got, so a large table cannot
   * stall a request. Running it again after it finishes does nothing. Rows that
   * already match the rules are left untouched.
   *
   * The plugin reads wp_progressify_pwa_users and
   * wp_progressify_push_notifications_subscribers. Some sites also still have
   * wp_daftplug_progressify_pwa_users and
   * wp_daftplug_progressify_push_notifications_subscribers from the older
   * product line. Those older tables are not read anywhere in this plugin.
   * They are normalized here only so a later copy of those rows cannot bring
   * the old values back.
   */
  public static function maybeNormalizeStoredRows()
  {
    if (wp_doing_ajax() || !current_user_can('manage_options')) {
      return;
    }

    $state = get_option(self::CLEANUP_OPTION, []);
    if (is_array($state) && !empty($state['done'])) {
      return;
    }

    if (!self::acquireNormalizeLock()) {
      return;
    }

    try {
      self::normalizeStoredRowsBatch();
    } finally {
      delete_option(self::CLEANUP_LOCK);
    }
  }

  /**
   * Insert the lock option. add_option() fails when the row already exists,
   * so two requests cannot both proceed. A lock older than a minute is
   * removed and the insert is tried once more.
   */
  private static function acquireNormalizeLock()
  {
    if (add_option(self::CLEANUP_LOCK, time(), '', 'no')) {
      return true;
    }

    $started = get_option(self::CLEANUP_LOCK);
    if (is_numeric($started) && time() - (int) $started < 60) {
      return false;
    }

    delete_option(self::CLEANUP_LOCK);

    return (bool) add_option(self::CLEANUP_LOCK, time(), '', 'no');
  }

  private static function normalizeStoredRowsBatch()
  {
    $state = get_option(self::CLEANUP_OPTION, []);
    if (is_array($state) && !empty($state['done'])) {
      return;
    }

    $tables = self::storedTableNames();
    $tableIndex = 0;
    $afterId = 0;
    if (is_array($state)) {
      $tableIndex = isset($state['table']) ? (int) $state['table'] : 0;
      $afterId = isset($state['after_id']) ? (int) $state['after_id'] : 0;
    }

    $started = microtime(true);
    $guard = 0;
    while ($guard < 40 && microtime(true) - $started < 1.5) {
      $guard++;
      if (!isset($tables[$tableIndex])) {
        update_option(self::CLEANUP_OPTION, ['done' => 1]);
        return;
      }

      $table = $tables[$tableIndex];
      if (!self::canNormalizeTable($table)) {
        $tableIndex++;
        $afterId = 0;
        continue;
      }

      $lastId = self::normalizeTableBatch($table, $afterId, 200);
      if ($lastId === null || $lastId <= $afterId) {
        $tableIndex++;
        $afterId = 0;
        continue;
      }

      $afterId = $lastId;
    }

    if (!isset($tables[$tableIndex])) {
      update_option(self::CLEANUP_OPTION, ['done' => 1]);
      return;
    }

    update_option(self::CLEANUP_OPTION, [
      'table' => $tableIndex,
      'after_id' => $afterId,
    ]);
  }

  /**
   * @return string[]
   */
  private static function storedTableNames()
  {
    global $wpdb;

    $suffixes = ['progressify_pwa_users', 'progressify_push_notifications_subscribers', 'daftplug_progressify_pwa_users', 'daftplug_progressify_push_notifications_subscribers'];
    $names = [];
    foreach ($suffixes as $suffix) {
      $name = $wpdb->prefix . $suffix;
      if (preg_match('/^[A-Za-z0-9_]+$/', $name)) {
        $names[] = $name;
      }
    }

    return $names;
  }

  private static function canNormalizeTable($table)
  {
    if (!self::tableExists($table)) {
      return false;
    }

    $columns = self::tableColumns($table);

    return in_array('id', $columns, true) && !empty(self::normalizableColumns($columns));
  }

  /**
   * @return int|null Last row id in this batch, or null when the table is finished.
   */
  private static function normalizeTableBatch($table, $afterId, $limit)
  {
    global $wpdb;

    $columns = self::normalizableColumns(self::tableColumns($table));
    $select = ['`id`'];
    foreach ($columns as $column) {
      $select[] = '`' . $column . '`';
    }

    $sql = 'SELECT ' . implode(', ', $select) . " FROM `{$table}` WHERE id > %d ORDER BY id ASC LIMIT %d";
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
    $rows = $wpdb->get_results($wpdb->prepare($sql, (int) $afterId, (int) $limit), ARRAY_A);
    if (!is_array($rows) || empty($rows)) {
      return null;
    }

    $lastId = (int) $afterId;
    foreach ($rows as $row) {
      $lastId = isset($row['id']) ? (int) $row['id'] : $lastId;
      $changes = [];
      $formats = [];
      foreach ($columns as $column) {
        if (!array_key_exists($column, $row) || $row[$column] === null) {
          continue;
        }
        $current = (string) $row[$column];
        $clean = self::cleanStoredValue($column, $current);
        if ($clean === $current) {
          continue;
        }
        $changes[$column] = $clean;
        $formats[] = '%s';
      }

      if (empty($changes) || $lastId < 1) {
        continue;
      }

      // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
      $wpdb->update($table, $changes, ['id' => $lastId], $formats, ['%d']);
    }

    return $lastId;
  }

  private static function cleanStoredValue($column, $value)
  {
    if ($column === 'country_name') {
      return self::sanitizeCountryName($value);
    }
    if (substr($column, -5) === '_icon') {
      return self::sanitizeIcon($value);
    }

    return self::sanitizeName($value);
  }

  /**
   * @param string[] $available
   * @return string[]
   */
  private static function normalizableColumns($available)
  {
    $wanted = ['country_name', 'device_name', 'os_name', 'browser_name', 'country_icon', 'device_icon', 'os_icon', 'browser_icon'];
    $available = array_flip($available);
    $columns = [];
    foreach ($wanted as $column) {
      if (isset($available[$column])) {
        $columns[] = $column;
      }
    }

    return $columns;
  }

  private static function tableExists($table)
  {
    global $wpdb;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
    $found = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table)));

    return !empty($found);
  }

  /**
   * @return string[]
   */
  private static function tableColumns($table)
  {
    static $cache = [];
    if (isset($cache[$table])) {
      return $cache[$table];
    }

    global $wpdb;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
    $columns = $wpdb->get_col('SHOW COLUMNS FROM `' . $table . '`', 0);
    $cache[$table] = is_array($columns) ? $columns : [];

    return $cache[$table];
  }

  private static function collapseWhitespace($value)
  {
    $value = sanitize_text_field($value);
    $collapsed = preg_replace('/\s+/u', ' ', $value);
    if (!is_string($collapsed)) {
      return '';
    }

    return trim($collapsed);
  }

  private static function matchLabel($value, $maxLength, $pattern, $fallback)
  {
    $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    if ($length > $maxLength || !preg_match($pattern, $value)) {
      return $fallback;
    }

    return $value;
  }

  /**
   * @return array<string, string>
   */
  private static function knownNames()
  {
    static $names = null;
    if ($names !== null) {
      return $names;
    }

    $labels = ['Smartphone', 'Tablet', 'Desktop', 'Android', 'iOS', 'Windows', 'Mac', 'Linux', 'Ubuntu', 'FreeBSD', 'Chrome OS', 'Chrome', 'Safari', 'Firefox', 'Opera', 'Edge', 'Samsung Internet', 'DuckDuckGo', 'Brave', 'QQ Browser', 'UC Browser', 'Yandex Browser', 'Unknown'];
    $names = [];
    foreach ($labels as $label) {
      $names[strtolower($label)] = $label;
    }
    $names['chromeos'] = 'Chrome OS';
    $names['macos'] = 'Mac';
    $names['mac os'] = 'Mac';

    return $names;
  }

  /**
   * @param mixed $iconPath
   */
  private static function extractRelativeIcon($iconPath)
  {
    if (!is_string($iconPath)) {
      return '';
    }

    $iconPath = trim($iconPath);
    if ($iconPath === '') {
      return '';
    }

    if (preg_match('#^[a-z][a-z0-9+.-]*://#i', $iconPath) || strpos($iconPath, '//') === 0) {
      $path = wp_parse_url($iconPath, PHP_URL_PATH);
      if (!is_string($path) || !preg_match('#/assets/media/icons/(.+)$#', $path, $matches)) {
        return '';
      }
      $iconPath = rawurldecode($matches[1]);
    }

    $iconPath = str_replace('\\', '/', $iconPath);
    $iconPath = ltrim($iconPath, '/');
    $iconPath = strtolower($iconPath);
    if (!preg_match('#^[a-z0-9_-]+(?:/[a-z0-9_-]+)*\.(png|svg)$#', $iconPath)) {
      return '';
    }

    return $iconPath;
  }

  private static function isKnownIconFile($relative)
  {
    $root = wp_normalize_path(PROGRESSIFY_DIR_PATH . 'assets/media/icons');
    $realRoot = realpath($root);
    if ($realRoot === false) {
      return false;
    }

    $realFile = realpath($realRoot . '/' . $relative);
    if ($realFile === false) {
      return false;
    }

    $prefix = rtrim(wp_normalize_path($realRoot), '/') . '/';

    return strpos(wp_normalize_path($realFile), $prefix) === 0;
  }
}
