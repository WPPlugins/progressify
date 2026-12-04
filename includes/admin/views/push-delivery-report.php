<?php

use DaftPlug\Progressify\Helpers\ClientDetails;

if (!defined('ABSPATH')) {
  exit();
}

$progressifyDeliveryReport = isset($progressifyDeliveryReport) && is_array($progressifyDeliveryReport) ? $progressifyDeliveryReport : [];
$progressifySubscriberBrowsers = isset($progressifySubscriberBrowsers) && is_array($progressifySubscriberBrowsers) ? $progressifySubscriberBrowsers : [];
$progressifyReportBrowsers = isset($progressifyDeliveryReport['browsers']) && is_array($progressifyDeliveryReport['browsers']) ? $progressifyDeliveryReport['browsers'] : [];
?>
<div class="px-5 py-4 border-t border-gray-200 space-y-2" id="pushDeliveryReport">
  <div>
    <h3 class="text-sm font-semibold text-gray-800">
      <?php esc_html_e('Push delivery', 'progressify'); ?>
    </h3>
    <?php if (empty($progressifyDeliveryReport)): ?>
    <p class="mt-1 text-sm text-gray-600">
      <?php esc_html_e('No push notification has been sent yet.', 'progressify'); ?>
    </p>
    <?php else: ?>
    <p class="mt-1 text-sm text-gray-600">
      <?php
      $progressifyReportLabel = (string) ($progressifyDeliveryReport['label'] ?? '');
      $progressifyReportWhen = date_i18n(get_option('date_format') . ' ' . get_option('time_format'), (int) $progressifyDeliveryReport['finished']);
      if ($progressifyReportLabel !== '') {
        echo esc_html(
          sprintf(
            /* translators: 1: notification label, 2: local date and time, 3: sent count, 4: failed count */
            __('%1$s on %2$s. %3$s sent, %4$s failed.', 'progressify'),
            $progressifyReportLabel,
            $progressifyReportWhen,
            number_format_i18n((int) $progressifyDeliveryReport['sent']),
            number_format_i18n((int) $progressifyDeliveryReport['failed']),
          ),
        );
      } else {
        echo esc_html(
          sprintf(
            /* translators: 1: local date and time, 2: sent count, 3: failed count */
            __('Last send on %1$s. %2$s sent, %3$s failed.', 'progressify'),
            $progressifyReportWhen,
            number_format_i18n((int) $progressifyDeliveryReport['sent']),
            number_format_i18n((int) $progressifyDeliveryReport['failed']),
          ),
        );
      }
      ?>
    </p>
    <p class="mt-1 text-sm text-gray-600">
      <?php
      $progressifyPruned = (int) ($progressifyDeliveryReport['pruned'] ?? 0);
      if ($progressifyPruned === 1) {
        esc_html_e('1 expired subscription was removed. The push service returned 404 or 410.', 'progressify');
      } else {
        echo esc_html(
          sprintf(
            /* translators: %s: number of removed subscriptions */
            __('%s expired subscriptions were removed. The push service returned 404 or 410.', 'progressify'),
            number_format_i18n($progressifyPruned),
          ),
        );
      }
      ?>
    </p>
    <?php if (!empty($progressifyReportBrowsers)): ?>
    <ul class="mt-2 space-y-1">
      <?php foreach ($progressifyReportBrowsers as $progressifyBrowserName => $progressifyBrowserCounts): ?>
      <?php if (!is_array($progressifyBrowserCounts)) {
        continue;
      } ?>
      <li class="flex items-center justify-between gap-3 text-sm">
        <span class="min-w-0 truncate text-gray-800">
          <?php
          $progressifyBrowserLabel = (string) $progressifyBrowserName;
          if ($progressifyBrowserLabel === ClientDetails::UNKNOWN_NAME) {
            $progressifyBrowserLabel = __('Unknown', 'progressify');
          }
          echo esc_html($progressifyBrowserLabel);
          ?>
        </span>
        <span class="shrink-0 text-gray-500">
          <?php echo esc_html(
            sprintf(
              /* translators: 1: sent count, 2: failed count */
              __('%1$s sent, %2$s failed', 'progressify'),
              number_format_i18n((int) ($progressifyBrowserCounts['sent'] ?? 0)),
              number_format_i18n((int) ($progressifyBrowserCounts['failed'] ?? 0)),
            ),
          ); ?>
        </span>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <?php endif; ?>
  </div>
  <div>
    <h3 class="text-sm font-semibold text-gray-800">
      <?php esc_html_e('Subscribers by browser', 'progressify'); ?>
    </h3>
    <?php if (empty($progressifySubscriberBrowsers)): ?>
    <p class="mt-1 text-sm text-gray-600">
      <?php esc_html_e('No push subscribers yet.', 'progressify'); ?>
    </p>
    <?php else: ?>
    <ul class="mt-2 space-y-1">
      <?php foreach ($progressifySubscriberBrowsers as $progressifySubscriberBrowser): ?>
      <?php if (!is_array($progressifySubscriberBrowser)) {
        continue;
      } ?>
      <li class="flex items-center justify-between gap-3 text-sm">
        <span class="min-w-0 truncate text-gray-800">
          <?php
          $progressifySubscriberBrowserName = (string) ($progressifySubscriberBrowser['name'] ?? '');
          if ($progressifySubscriberBrowserName === ClientDetails::UNKNOWN_NAME) {
            $progressifySubscriberBrowserName = __('Unknown', 'progressify');
          }
          echo esc_html($progressifySubscriberBrowserName);
          ?>
        </span>
        <span class="shrink-0 text-gray-500"><?php echo esc_html(number_format_i18n((int) ($progressifySubscriberBrowser['total'] ?? 0))); ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
</div>
