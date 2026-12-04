<?php

use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Helpers\Utils;

if (!defined('ABSPATH')) {
  exit();
}
?>

<div class="max-w-6xl 2xl:max-w-7xl w-full mx-auto">
  <div class="grid gap-4 sm:gap-6 xl:grid-cols-2">
    <div class="relative h-full flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl" id="pwaActiveUsers">
      <div class="p-5 pb-3 flex justify-between items-center">
        <h2 class="flex items-center text-lg font-semibold text-gray-800">
          <?php esc_html_e('Active PWA Users', 'progressify'); ?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="shrink-0 size-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10" />
              <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
              <path d="M12 17h.01" />
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php esc_attr_e('Number of users who installed your web app and are actively using it as PWA.', 'progressify'); ?>
            </span>
          </button>
        </h2>
      </div>
      <div class="flex flex-col h-full pb-5 px-5">
        <div class="flex items-center gap-x-6">
          <h4 class="text-5xl md:text-6xl font-medium text-blue-600 flex items-end">
            <span class="bg-clip-text bg-gradient-to-tl from-blue-500 to-blue-800 text-transparent" id="activePwaUsers">0</span>
          </h4>
          <div id="pwaInstallsChart"></div>
        </div>
        <?php if (Utils::hasActivePro()): ?>
        <div class="mt-4 relative grid grid-cols-3 gap-3" id="browserStatsContainer">
          <div class="p-3 border border-dashed border-gray-200 rounded-lg">
            <div class="shrink-0 size-6 mb-4 rounded-full bg-gray-200"></div>
            <p class="mb-1.5 text-sm text-gray-800 bg-gray-200 rounded-full h-2 w-16"></p>
            <p class="font-semibold text-base text-gray-800">
              0
            </p>
          </div>
          <div class="p-3 border border-dashed border-gray-200 rounded-lg">
            <div class="shrink-0 size-6 mb-4 rounded-full bg-gray-200"></div>
            <p class="mb-1.5 text-sm text-gray-800 bg-gray-200 rounded-full h-2 w-16"></p>
            <p class="font-semibold text-base text-gray-800">
              0
            </p>
          </div>
          <div class="p-3 border border-dashed border-gray-200 rounded-lg">
            <div class="shrink-0 size-6 mb-4 rounded-full bg-gray-200"></div>
            <p class="mb-1.5 text-sm text-gray-800 bg-gray-200 rounded-full h-2 w-16"></p>
            <p class="font-semibold text-base text-gray-800">
              0
            </p>
          </div>
        </div>
        <?php else: ?>
        <div class="mt-4 w-full flex flex-col bg-blue-50 rounded-xl p-3">
          <p class="text-wrap text-[13px] text-blue-600">
            <?php esc_html_e('Enable Pro to get detailed analytics on browser usage, device distribution, user engagement patterns and other advanced insights on your PWA users.', 'progressify'); ?>
          </p>
          <button type="button" class="group/pro mt-2.5 py-2 px-3 inline-flex items-center gap-2 text-xs font-medium text-white rounded-lg bg-gradient-to-r from-violet-600 to-indigo-600 shadow-sm transition-shadow duration-200 hover:from-violet-700 hover:to-indigo-700 hover:shadow-md hover:shadow-violet-500/30 w-fit cursor-pointer" data-needs-active-pro="true">
            <span aria-hidden="true" class="relative inline-block h-4 w-7 shrink-0 rounded-full bg-white/25 transition-colors duration-200 group-hover/pro:bg-white/40">
              <span class="absolute left-0.5 top-0.5 size-3 rounded-full bg-white shadow-sm transition-shadow duration-200 group-hover/pro:ring-2 group-hover/pro:ring-white/40"></span>
            </span>
            <?php echo esc_html(Utils::getUpgradeLabel()); ?>
          </button>
        </div>
        <?php endif; ?>
        <!-- The same 30-day series the sparkline draws, read as numbers.
             This space used to hold the platform-support setting, which has moved
             to Settings > General; a rollup of the installs already on screen is
             what actually belongs on a card titled Active PWA Users. -->
        <div class="mt-5 grid grid-cols-3 divide-x divide-gray-200 rounded-xl border border-gray-200" id="pwaInstallsSummary">
          <div class="px-3 py-2.5">
            <p class="text-xs text-gray-500">
              <?php esc_html_e('New (30 days)', 'progressify'); ?>
            </p>
            <p class="mt-0.5 font-semibold text-base text-gray-800 truncate" data-installs-total>&mdash;</p>
          </div>
          <div class="px-3 py-2.5">
            <p class="text-xs text-gray-500">
              <?php esc_html_e('Best Day', 'progressify'); ?>
            </p>
            <p class="mt-0.5 font-semibold text-base text-gray-800 truncate">
              <span data-installs-best>&mdash;</span><span class="ml-1 text-xs font-normal text-gray-500" data-installs-best-count></span>
            </p>
          </div>
          <div class="px-3 py-2.5">
            <p class="text-xs text-gray-500">
              <?php esc_html_e('Last Install', 'progressify'); ?>
            </p>
            <p class="mt-0.5 font-semibold text-base text-gray-800 truncate" data-installs-last>&mdash;</p>
          </div>
        </div>
      </div>
    </div>
    <div class="relative h-full flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl" id="pwaScorecard">
      <div class="p-5 pb-3 flex justify-between items-center">
        <h2 class="flex items-center text-lg font-semibold text-gray-800">
          <?php esc_html_e('PWA Scorecard', 'progressify'); ?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="shrink-0 size-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10" />
              <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
              <path d="M12 17h.01" />
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php esc_attr_e('The scorecard shows the status and overall condition of your PWA setup. Your goal should be to resolve all action items and achieve an excellent score.', 'progressify'); ?>
            </span>
          </button>
        </h2>
      </div>
      <div class="flex flex-col h-full pb-5 px-5">
        <div class="p-3 block border border-gray-200 rounded-xl shrink-0 group">
          <div class="flex items-start justify-between gap-x-4">
            <div class="flex items-center max-w-[70%] gap-x-2">
              <?php echo esc_html(Utils::getSetting('appIcon')) ? '<img class="inline-block shrink-0 size-[55px] rounded-full border border-gray-200 shadow-sm" src="' . esc_url(PwaAssets::getPwaIconUrl('maskable', 180)) . '?v=' . esc_attr(time()) . '">' : '<div class="inline-block shrink-0 size-[55px] rounded-full bg-gray-200"></div>'; ?>
              <div class="space-y-0.5">
                <h3 class="text-base font-semibold text-gray-800 line-clamp-1 empty:bg-gray-300 empty:rounded-full empty:h-1.5 empty:w-20"><?php echo esc_html(Utils::getSetting('appName')); ?></h3>
                <p class="text-xs font-medium text-gray-500 line-clamp-1 empty:bg-gray-200 empty:rounded-full empty:h-1 empty:w-60 empty:!mt-2.5"><?php echo esc_html(Utils::getSetting('description')); ?></p>
              </div>
            </div>
            <div id="pwaScoreResult">
              <span class="py-1.5 ps-1.5 pe-2 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-full bg-gray-200">
                <span class="inline-block shrink-0 size-2.5 rounded-full bg-gray-400"></span>
                <span class="bg-gray-400 h-1.5 w-8 rounded-full animate-pulse"></span>
              </span>
            </div>
          </div>
          <div class="mt-4">
            <div class="mb-1 flex justify-between items-center gap-x-2">
              <div class="inline-flex items-center">
                <span class="inline-block shrink-0 size-2.5 bg-red-500 rounded-sm me-1.5"></span>
                <span class="text-sm text-gray-800">
                  <?php esc_html_e('Bad', 'progressify'); ?>
                </span>
              </div>
              <div class="inline-flex items-center">
                <span class="inline-block shrink-0 size-2.5 bg-orange-500 rounded-sm me-1.5"></span>
                <span class="text-sm text-gray-800">
                  <?php esc_html_e('Average', 'progressify'); ?>
                </span>
              </div>
              <div class="inline-flex items-center">
                <span class="inline-block shrink-0 size-2.5 bg-yellow-200 rounded-sm me-1.5"></span>
                <span class="text-sm text-gray-800">
                  <?php esc_html_e('Good', 'progressify'); ?>
                </span>
              </div>
              <div class="inline-flex items-center">
                <span class="inline-block shrink-0 size-2.5 bg-green-400 rounded-sm me-1.5"></span>
                <span class="text-sm text-gray-800">
                  <?php esc_html_e('Excellent', 'progressify'); ?>
                </span>
              </div>
            </div>
            <div class="relative" id="pwaScoreProgressbar">
              <div class="flex items-center w-full h-2.5 bg-gradient-to-r from-red-500 via-yellow-400 via-90% to-green-400 rounded-full" role="progressbar"></div>
            </div>
          </div>
        </div>
        <?php if (Utils::hasActivePro()): ?>
        <div id="pwaScoreActions">
          <div class="relative mt-6 flex flex-col">
            <p class="mb-2 w-20 h-2.5 bg-gray-200 rounded-full animate-pulse"></p>
            <div class="p-1.5 flex items-center gap-x-2 text-sm font-medium text-gray-800 rounded-lg animate-pulse">
              <div class="flex shrink-0 justify-center items-center size-7 bg-white border border-gray-200 rounded-lg">
                <div class="rounded-full bg-gray-200 size-4"></div>
              </div>
              <div class="w-full h-2.5 bg-gray-200 rounded-full"></div>
              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"></path>
              </svg>
            </div>
            <div class="p-1.5 flex items-center gap-x-2 text-sm font-medium text-gray-800 rounded-lg animate-pulse">
              <div class="flex shrink-0 justify-center items-center size-7 bg-white border border-gray-200 rounded-lg">
                <div class="rounded-full bg-gray-200 size-4"></div>
              </div>
              <div class="w-full h-2.5 bg-gray-200 rounded-full"></div>
              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"></path>
              </svg>
            </div>
          </div>
        </div>
        <?php else: ?>
        <div class="mt-5 w-full flex flex-col bg-blue-50 rounded-xl p-3">
          <p class="text-wrap text-[13px] text-blue-600">
            <?php esc_html_e('Enable Pro to get Android and iOS apps and unlock precise action items that directly improve your PWA score and help your web app feel truly app-like.', 'progressify'); ?>
          </p>
          <button type="button" class="group/pro mt-2.5 py-2 px-3 inline-flex items-center gap-2 text-xs font-medium text-white rounded-lg bg-gradient-to-r from-violet-600 to-indigo-600 shadow-sm transition-shadow duration-200 hover:from-violet-700 hover:to-indigo-700 hover:shadow-md hover:shadow-violet-500/30 w-fit cursor-pointer" data-needs-active-pro="true">
            <span aria-hidden="true" class="relative inline-block h-4 w-7 shrink-0 rounded-full bg-white/25 transition-colors duration-200 group-hover/pro:bg-white/40">
              <span class="absolute left-0.5 top-0.5 size-3 rounded-full bg-white shadow-sm transition-shadow duration-200 group-hover/pro:ring-2 group-hover/pro:ring-white/40"></span>
            </span>
            <?php echo esc_html(Utils::getUpgradeLabel()); ?>
          </button>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="grid grid-cols-1 mt-4 sm:mt-6">
    <div class="relative h-full flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl" id="pushNotificationsSubscribers">
      <div class="px-5 py-4 grid gap-3 md:flex md:justify-between md:items-center border-b border-gray-200">
        <div>
          <h2 class="text-lg font-semibold text-gray-800">
            <?php esc_html_e('Push Notifications Subscribers', 'progressify'); ?>
          </h2>
          <p class="text-sm text-gray-600">
            <?php esc_html_e('List of your users who are subscribed for push notifications.', 'progressify'); ?>
          </p>
        </div>
        <button type="button" id="send-notification-button" class="hidden w-max py-2 px-3 items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="send-notification-popup" data-dp-open-overlay="#send-notification-popup">
          <svg class="flex-shrink-0 size-4" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <?php esc_html_e('Send Push Notification', 'progressify'); ?>
        </button>
      </div>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="hidden bg-gray-50">
          <tr>
            <th scope="col" class="ps-6 py-3 text-start">
              <div class="flex items-center gap-x-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-gray-800">
                  <?php esc_html_e('Country', 'progressify'); ?>
                </span>
              </div>
            </th>
            <th scope="col" class="ps-6 py-3 text-start">
              <div class="flex items-center gap-x-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-gray-800">
                  <?php esc_html_e('Operating System', 'progressify'); ?>
                </span>
              </div>
            </th>
            <th scope="col" class="px-6 py-3 text-start">
              <div class="flex items-center gap-x-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-gray-800">
                  <?php esc_html_e('Browser', 'progressify'); ?>
                </span>
              </div>
            </th>
            <th scope="col" class="px-6 py-3 text-start">
              <div class="flex items-center gap-x-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-gray-800">
                  <?php esc_html_e('Date', 'progressify'); ?>
                </span>
              </div>
            </th>
            <th scope="col" class="px-6 py-3 text-end">
              <div class="flex items-center gap-x-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-gray-800">
                  <?php esc_html_e('Actions', 'progressify'); ?>
                </span>
              </div>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block w-7 h-5 rounded animate-pulse bg-gray-200"></span>
                  <div class="grow">
                    <p class="bg-gray-200 rounded-full h-2 w-18 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block size-5 rounded animate-pulse bg-gray-200"></span>
                  <div class="grow space-y-1">
                    <p class="bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block size-5 rounded-full animate-pulse bg-gray-200"></span>
                  <div class="grow space-y-1">
                    <p class="bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <p class="w-20 h-2.5 bg-gray-200 rounded-full animate-pulse"></p>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-1.5">
                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="1"></circle>
                  <circle cx="19" cy="12" r="1"></circle>
                  <circle cx="5" cy="12" r="1"></circle>
                </svg>
              </div>
            </td>
          </tr>
          <tr>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block w-7 h-5 rounded animate-pulse bg-gray-200"></span>
                  <div class="grow">
                    <p class="bg-gray-200 rounded-full h-2 w-18 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block size-5 rounded animate-pulse bg-gray-200"></span>
                  <div class="grow space-y-1">
                    <p class="bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block size-5 rounded-full animate-pulse bg-gray-200"></span>
                  <div class="grow space-y-1">
                    <p class="bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <p class="w-20 h-2.5 bg-gray-200 rounded-full animate-pulse"></p>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-1.5">
                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="1"></circle>
                  <circle cx="19" cy="12" r="1"></circle>
                  <circle cx="5" cy="12" r="1"></circle>
                </svg>
              </div>
            </td>
          </tr>
          <tr>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block w-7 h-5 rounded animate-pulse bg-gray-200"></span>
                  <div class="grow">
                    <p class="bg-gray-200 rounded-full h-2 w-18 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block size-5 rounded animate-pulse bg-gray-200"></span>
                  <div class="grow space-y-1">
                    <p class="bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <div class="flex items-center gap-x-1.5">
                  <span class="inline-block size-5 rounded-full animate-pulse bg-gray-200"></span>
                  <div class="grow space-y-1">
                    <p class="bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
                  </div>
                </div>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-2.5">
                <p class="w-20 h-2.5 bg-gray-200 rounded-full animate-pulse"></p>
              </div>
            </td>
            <td class="size-px whitespace-nowrap">
              <div class="px-6 py-1.5">
                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="1"></circle>
                  <circle cx="19" cy="12" r="1"></circle>
                  <circle cx="5" cy="12" r="1"></circle>
                </svg>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="px-5 py-4 grid gap-3 md:flex md:justify-between md:items-center border-t border-gray-200">
        <div class="relative flex items-center gap-x-4">
          <p class="text-sm text-gray-600">
            <?php esc_html_e('Total:', 'progressify'); ?>
            <span class="font-semibold text-gray-800" id="totalSubscribers">0</span>
          </p>
        </div>
        <div class="hidden gap-x-2" id="pagination">
          <button type="button" class="py-1.5 px-2 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 data-[disabled=true]::opacity-50 data-[disabled=true]::pointer-events-none" id="prevButton">
            <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="m15 18-6-6 6-6" />
            </svg>
            <?php esc_html_e('Prev', 'progressify'); ?>
          </button>
          <button type="button" class="py-1.5 px-2 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 data-[disabled=true]::opacity-50 data-[disabled=true]::pointer-events-none" id="nextButton">
            <?php esc_html_e('Next', 'progressify'); ?>
            <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="m9 18 6-6-6-6" />
            </svg>
          </button>
        </div>
      </div>
      <?php
      $progressifyPushJobs = [];
      if (Utils::hasActivePro() && class_exists(\DaftPlug\Progressify\Features\PushNotifications\Queue::class)) {
        $progressifyPushJobs = \DaftPlug\Progressify\Features\PushNotifications\Queue::recentJobs();
      }
      if (!empty($progressifyPushJobs)): ?>
      <div class="px-5 py-4 border-t border-gray-200 space-y-2" id="pushSendSummary">
        <h3 class="text-sm font-semibold text-gray-800">
          <?php esc_html_e('Recent notifications', 'progressify'); ?>
        </h3>
        <ul class="space-y-1.5">
          <?php foreach ($progressifyPushJobs as $progressifyPushJob): ?>
          <li class="flex items-center justify-between gap-3 text-sm">
            <span class="min-w-0 truncate text-gray-800"><?php echo esc_html($progressifyPushJob['label']); ?></span>
            <span class="shrink-0 text-gray-500"><?php echo esc_html($progressifyPushJob['summary']); ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif;
      ?>
      <?php if (Utils::hasActivePro() && class_exists('\DaftPlug\Progressify\Features\PushNotifications\DeliveryReport')): ?>
      <?php
      $progressifyDeliveryReport = \DaftPlug\Progressify\Features\PushNotifications\DeliveryReport::last();
      $progressifySubscriberBrowsers = \DaftPlug\Progressify\Features\PushNotifications\DeliveryReport::subscriberCountsByBrowser();
      include __DIR__ . '/push-delivery-report.php';
      ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Send Push Notification Modal -->
<form id="send-notification-popup" class="fixed inset-0 z-[100000] invisible data-[open=true]:visible data-[open=true]:opacity-100 data-[open=true]:duration-300 opacity-0 ease-out transition-all max-w-xl w-full !m-auto h-max flex items-center" role="dialog" tabindex="-1" aria-labelledby="send-notification-popup-label" data-dp-overlay="#send-notification-popup">
  <div class="w-full max-h-[calc(100vh-6rem)] flex flex-col bg-white rounded-xl pointer-events-auto shadow-[0_10px_40px_10px_rgba(0,0,0,0.08)]">
    <div class="py-2.5 px-4 flex justify-between items-center border-b">
      <div class="flex items-center gap-x-1.5">
        <h3 id="send-notification-popup-label" class="text-base font-medium text-gray-800">
          <?php esc_html_e('Send Push Notification', 'progressify'); ?>
        </h3>
        <button type="button" class="group/tooltip relative cursor-help mt-0.5 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
          <svg class="shrink-0 size-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
            <path d="M12 17h.01"></path>
          </svg>
          <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
            <?php esc_html_e('Free manual sends go to the 20 most recent subscribers. Pro unlocks full audience targeting.', 'progressify'); ?>
          </span>
        </button>
      </div>
      <button type="button" class="size-6 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" aria-label="Close" data-dp-close-overlay="#send-notification-popup">
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 6 6 18" />
          <path d="m6 6 12 12" />
        </svg>
      </button>
    </div>
    <div class="p-4 space-y-7 overflow-x-hidden [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300">
      <?php if (!Utils::hasActivePro()): ?>
      <div class="w-full flex items-start bg-blue-50 rounded-xl p-3">
        <div class="shrink-0 relative size-14">
          <?php echo esc_html(Utils::getSetting('appIcon')) ? '<img class="size-full rounded-xl shadow-sm" src="' . esc_url(PwaAssets::getPwaIconUrl('maskable', 180)) . '">' : '<div class="size-full rounded-xl shadow-sm bg-gray-200"></div>'; ?>
          <span class="flex absolute top-0 end-0 -mt-1.5 -me-1.5">
            <span class="animate-ping absolute inline-flex size-full rounded-full bg-red-400 opacity-75"></span>
            <span class="relative inline-flex items-center justify-center size-[18px] text-[11px] leading-none bg-red-500 text-white rounded-full">
              1
            </span>
          </span>
        </div>
        <div class="ms-4">
          <span class="text-wrap text-[13px] text-blue-600">
            <?php esc_html_e('Enable Pro to unlock notification badging that shows unopened notifications on users’ home screens, just like a native mobile app.', 'progressify'); ?>
          </span>
          <button type="button" class="group/pro mt-2.5 py-2 px-3 inline-flex items-center gap-2 text-xs font-medium text-white rounded-lg bg-gradient-to-r from-violet-600 to-indigo-600 shadow-sm transition-shadow duration-200 hover:from-violet-700 hover:to-indigo-700 hover:shadow-md hover:shadow-violet-500/30 w-fit cursor-pointer" data-needs-active-pro="true">
            <span aria-hidden="true" class="relative inline-block h-4 w-7 shrink-0 rounded-full bg-white/25 transition-colors duration-200 group-hover/pro:bg-white/40">
              <span class="absolute left-0.5 top-0.5 size-3 rounded-full bg-white shadow-sm transition-shadow duration-200 group-hover/pro:ring-2 group-hover/pro:ring-white/40"></span>
            </span>
            <?php echo esc_html(Utils::getUpgradeLabel()); ?>
          </button>
        </div>
      </div>
      <?php endif; ?>
      <div class="<?php echo !Utils::hasActivePro() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-needs-active-pro="true' : ''; ?>">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php echo !Utils::hasActivePro() ? '<span class="mr-1.5 inline-flex items-center gap-1.5 pt-[3px] pb-[2px] pl-[5px] pr-[4px] rounded-lg text-[11px] leading-none font-semibold border border-gray-200 proGlow">Pro</span>' : ''; ?>
          <?php esc_html_e('Notification Image', 'progressify'); ?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php esc_html_e('Adds a large image to notification.', 'progressify'); ?>
            </span>
          </button>
        </label>
        <div class="group/attachment relative flex items-center justify-start" data-dp-image-attachment='{
          "mimes": "png,jpg,jpeg,webp"
        }'>
          <div class="relative hidden group-has-[[data-attachment-input]:placeholder-shown]/attachment:flex flex-col items-center justify-center text-center rounded-xl w-full h-40 border border-dashed border-gray-300 overflow-hidden cursor-pointer" data-attachment-placeholder>
            <svg class="w-14 text-gray-400 mx-auto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
              <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect>
              <circle cx="9" cy="9" r="2"></circle>
              <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
            </svg>
            <div class="mt-1 flex flex-wrap justify-center text-sm leading-6 font-medium text-gray-800">
              <?php esc_html_e('Click to select an image', 'progressify'); ?>
            </div>
            <p class="text-xs text-gray-400">
              <?php esc_html_e('Select an image to display in your notification.', 'progressify'); ?>
            </p>
          </div>
          <div class="group group-has-[[data-attachment-input]:placeholder-shown]/attachment:hidden flex relative items-center justify-center rounded-xl w-full h-40 overflow-hidden">
            <img class="flex-shrink-0 size-full object-cover" src="" alt="<?php esc_html_e('Notification Image', 'progressify'); ?>" data-attachment-image />
            <span class="opacity-0 group-hover:opacity-100 flex absolute size-full items-center justify-center bg-black/45 transition cursor-pointer" data-attachment-delete>
              <span class="size-5 inline-flex justify-center items-center gap-x-1.5 font-medium text-sm rounded-full border border-gray-200 bg-white text-gray-600 shadow-sm hover:bg-gray-50 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none focus:outline-none focus:bg-gray-50">
                <svg class="flex-shrink-0 size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 6 6 18"></path>
                  <path d="M6 6 18 18"></path>
                </svg>
              </span>
            </span>
          </div>
          <input type="text" name="notificationImage" class="!block absolute pointer-events-none w-px left-0 appearance-none opacity-0" placeholder="" data-attachment-input />
        </div>
      </div>
      <div>
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php esc_html_e('Notification Title', 'progressify'); ?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php esc_html_e('Enter the title of your notification.', 'progressify'); ?>
            </span>
          </button>
        </label>
        <input name="notificationTitle" type="text" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" placeholder="<?php esc_html_e('Enter Notification Title', 'progressify'); ?>" autocomplete="off" autofocus required>
      </div>
      <div>
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php esc_html_e('Notification Message', 'progressify'); ?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php esc_html_e('Enter the message of your notification.', 'progressify'); ?>
            </span>
          </button>
        </label>
        <textarea name="notificationMessage" class="overflow-hidden resize-none py-2 px-3 block w-full min-h-24 border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none [field-sizing:content]" placeholder="<?php esc_html_e('Enter Notification Message', 'progressify'); ?>" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" required></textarea>
      </div>
      <div>
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php esc_html_e('Notification URL', 'progressify'); ?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php esc_html_e('Enter the URL of your notification. Your users will be redirected to this URL after they click on your notification.', 'progressify'); ?>
            </span>
          </button>
        </label>
        <input name="notificationUrl" type="url" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" placeholder="<?php esc_html_e('Enter Notification URL', 'progressify'); ?>" value="<?php echo esc_url(Utils::getHomeUrl()); ?>" autocomplete="off" required>
      </div>
      <div class="<?php echo !Utils::hasActivePro() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-needs-active-pro="true' : ''; ?>">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php echo !Utils::hasActivePro() ? '<span class="mr-1.5 inline-flex items-center gap-1.5 pt-[3px] pb-[2px] pl-[5px] pr-[4px] rounded-lg text-[11px] leading-none font-semibold border border-gray-200 proGlow">Pro</span>' : ''; ?>
          <?php esc_html_e('Action Buttons', 'progressify'); ?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php esc_html_e('Adds action buttons to your notification. You can add up to two action buttons per notification. However, not all browsers support action buttons, so they will only be displayed for users with compatible browsers.', 'progressify'); ?>
            </span>
          </button>
        </label>
        <div class="space-y-3" data-dp-copy-markup-wrapper="notificationActionButtons">
          <div class="flex gap-2" data-dp-copy-markup-target="notificationActionButton">
            <div class="flex-grow">
              <input name="notificationActionButtons[text]" type="text" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" placeholder="<?php esc_html_e('Enter Action Button Text', 'progressify'); ?>">
            </div>
            <div class="flex-grow">
              <input name="notificationActionButtons[url]" type="url" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" placeholder="<?php esc_html_e('Enter Action Button URL', 'progressify'); ?>">
            </div>
            <div class="flex-none flex items-center ml-1.5">
              <button type="button" class="py-1 px-1 inline-flex justify-center items-center gap-x-1.5 font-medium text-sm rounded-full bg-gray-100 border border-transparent text-gray-600 hover:bg-gray-200 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none focus:outline-none focus:bg-gray-200" data-dp-copy-markup-delete="notificationActionButton" aria-label="<?php esc_html_e('Delete Action Button', 'progressify'); ?>">
                <svg class="block flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 6 6 18"></path>
                  <path d="m6 6 12 12"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
        <div class="mt-3 text-end">
          <button type="button" data-dp-copy-markup='{
            "wrapper": "notificationActionButtons",
            "target": "notificationActionButton",
            "firstShown": true,
            "limit": 2
          }' class="py-1.5 px-2 inline-flex items-center gap-x-1 text-xs font-medium rounded-full border border-dashed border-gray-200 bg-white text-gray-800 hover:bg-gray-50 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none focus:outline-none focus:bg-gray-50">
            <svg class="flex-shrink-0 size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14" />
              <path d="M12 5v14" />
            </svg>
            <?php esc_html_e('Add Action Button', 'progressify'); ?>
          </button>
        </div>
      </div>
      <div class="relative bg-white border border-gray-200 rounded-xl py-2 px-3 <?php echo !Utils::hasActivePro() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-needs-active-pro="true' : ''; ?>">
        <label for="notificationVibration" class="cursor-pointer flex gap-x-3">
          <div class="grow">
            <h3 class="flex items-center text-sm text-gray-800 font-semibold">
              <?php echo !Utils::hasActivePro() ? '<span class="mr-1.5 inline-flex items-center gap-1.5 pt-[3px] pb-[2px] pl-[5px] pr-[4px] rounded-lg text-[11px] leading-none font-semibold border border-gray-200 proGlow">Pro</span>' : ''; ?>
              <?php esc_html_e('Vibration', 'progressify'); ?>
              <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
                <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                  <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
                </svg>
                <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
                  <?php esc_html_e('Allows notification to vibrate the user\'s device as soon as it\'s delivered. This will only work on the mobile and tablet devices as desktop devices do not have vibrations.', 'progressify'); ?>
                </span>
              </button>
            </h3>
            <p class="mt-0.5 text-xs text-gray-500">
              <?php esc_html_e('If enabled, your notification will vibrate the user\'s device upon delivery.', 'progressify'); ?>
            </p>
          </div>
          <div class="flex justify-between items-center">
            <div class="relative inline-block">
              <input type="checkbox" id="notificationVibration" name="notificationVibration" class="relative w-11 h-6 !p-px bg-gray-200 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-5 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start">
            </div>
          </div>
        </label>
      </div>
      <div class="relative bg-white border border-gray-200 rounded-xl py-2 px-3 <?php echo !Utils::hasActivePro() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-needs-active-pro="true' : ''; ?>">
        <label for="notificationPersistent" class="cursor-pointer flex gap-x-3">
          <div class="grow">
            <h3 class="flex items-center text-sm text-gray-800 font-semibold">
              <?php echo !Utils::hasActivePro() ? '<span class="mr-1.5 inline-flex items-center gap-1.5 pt-[3px] pb-[2px] pl-[5px] pr-[4px] rounded-lg text-[11px] leading-none font-semibold border border-gray-200 proGlow">Pro</span>' : ''; ?>
              <?php esc_html_e('Persistent', 'progressify'); ?>
              <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
                <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                  <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
                </svg>
                <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
                  <?php esc_html_e('Your notification will not hide automatically after some time and it will require user interaction to be dismissed.', 'progressify'); ?>
                </span>
              </button>
            </h3>
            <p class="mt-0.5 text-xs text-gray-500">
              <?php esc_html_e('If enabled, the notification will remain visible until the user interacts with it.', 'progressify'); ?>
            </p>
          </div>
          <div class="flex justify-between items-center">
            <div class="relative inline-block">
              <input type="checkbox" id="notificationPersistent" name="notificationPersistent" class="relative w-11 h-6 !p-px bg-gray-200 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-5 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start">
            </div>
          </div>
        </label>
      </div>
      <div class="space-y-5 <?php echo !Utils::hasActivePro() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-needs-active-pro="true' : ''; ?>">
      <div>
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php echo !Utils::hasActivePro() ? '<span class="mr-1.5 inline-flex items-center gap-1.5 pt-[3px] pb-[2px] pl-[5px] pr-[4px] rounded-lg text-[11px] leading-none font-semibold border border-gray-200 proGlow">Pro</span>' : ''; ?>
          <?php esc_html_e('Audience', 'progressify'); ?>
        </label>
        <select name="notificationAudience" data-dp-select='{"placeholder": "<?php echo esc_attr__('Everyone', 'progressify'); ?>"}'>
          <option value="everyone" selected><?php esc_html_e('Everyone', 'progressify'); ?></option>
          <option value="logged_in"><?php esc_html_e('Logged-in users', 'progressify'); ?></option>
          <option value="logged_out"><?php esc_html_e('Logged-out visitors', 'progressify'); ?></option>
          <option value="role"><?php esc_html_e('A role', 'progressify'); ?></option>
        </select>
      </div>
      <div data-dp-dependant-markup='{"field": "notificationAudience", "value": "role", "mode": "visibility"}'>
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php esc_html_e('Role', 'progressify'); ?>
        </label>
        <select name="notificationRole" data-dp-select='{"placeholder": "<?php echo esc_attr__('Select a role', 'progressify'); ?>"}' required>
          <option value=""></option>
          <?php foreach (wp_roles()->get_names() as $progressifyRoleKey => $progressifyRoleName): ?>
          <option value="<?php echo esc_attr($progressifyRoleKey); ?>"><?php echo esc_html(translate_user_role($progressifyRoleName)); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
            <?php esc_html_e('Device', 'progressify'); ?>
          </label>
          <select name="notificationDevice" data-dp-select='{"placeholder": "<?php echo esc_attr__('Any device', 'progressify'); ?>"}'>
            <option value="" selected><?php esc_html_e('Any device', 'progressify'); ?></option>
            <option value="Smartphone"><?php esc_html_e('Smartphone', 'progressify'); ?></option>
            <option value="Tablet"><?php esc_html_e('Tablet', 'progressify'); ?></option>
            <option value="Desktop"><?php esc_html_e('Desktop', 'progressify'); ?></option>
          </select>
        </div>
        <div>
          <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
            <?php esc_html_e('Operating system', 'progressify'); ?>
          </label>
          <select name="notificationOs" data-dp-select='{"placeholder": "<?php echo esc_attr__('Any operating system', 'progressify'); ?>"}'>
            <option value="" selected><?php esc_html_e('Any operating system', 'progressify'); ?></option>
            <option value="Android">Android</option>
            <option value="iOS">iOS</option>
            <option value="Windows">Windows</option>
            <option value="Mac">Mac</option>
            <option value="Linux">Linux</option>
            <option value="Chrome OS">Chrome OS</option>
          </select>
        </div>
      </div>
      <div>
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php esc_html_e('Country', 'progressify'); ?>
        </label>
        <input name="notificationCountry" type="text" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" placeholder="<?php esc_attr_e('Any country', 'progressify'); ?>" autocomplete="off">
      </div>
      <div>
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php esc_html_e('When to send', 'progressify'); ?>
        </label>
        <select name="notificationSchedule" data-dp-select='{"placeholder": "<?php echo esc_attr__('Send now', 'progressify'); ?>"}'>
          <option value="now" selected><?php esc_html_e('Send now', 'progressify'); ?></option>
          <option value="later"><?php esc_html_e('Schedule for later', 'progressify'); ?></option>
        </select>
      </div>
      <div data-dp-dependant-markup='{"field": "notificationSchedule", "value": "later", "mode": "visibility"}'>
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php esc_html_e('Date and time', 'progressify'); ?>
        </label>
        <input name="notificationScheduleAt" type="datetime-local" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" required>
        <p class="mt-1.5 text-xs text-gray-500">
          <?php esc_html_e('Uses the site timezone. Delivery runs in the background, and the sent and failed counts show under subscribers.', 'progressify'); ?>
        </p>
      </div>
      </div>
    </div>
    <div class="py-3 px-4 flex justify-end items-center gap-x-2 border-t">
      <button type="button" class="py-2 px-3 inline-flex justify-center items-center text-start bg-white border border-gray-200 text-gray-800 text-sm font-medium rounded-lg shadow-sm align-middle hover:bg-gray-50 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" id="previewPushNotification">
        <?php esc_html_e('Preview', 'progressify'); ?>
      </button>
      <button type="submit" class="group py-2 px-3 inline-flex justify-center items-center gap-x-2 text-start bg-blue-600 border border-blue-600 text-white text-sm font-medium rounded-lg shadow-sm align-middle hover:bg-blue-700 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none focus:outline-none focus:ring-1 focus:ring-blue-300">
        <span class="hidden group-data-[sending=true]:inline-block animate-spin size-4 border-[3px] border-current border-t-transparent text-white rounded-full transition" role="status" aria-label="loading">
          <span class="sr-only"><?php esc_html_e('Sending...', 'progressify'); ?></span>
        </span>
        <span data-push-submit-label><?php esc_html_e('Send Notification', 'progressify'); ?></span>
      </button>
    </div>
  </div>
</form>