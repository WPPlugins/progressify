<?php

use DaftPlug\Progressify\Plugin;
use DaftPlug\Progressify\Module\WebAppManifest;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="grid gap-4 sm:gap-6 xl:grid-cols-2">
  <div class="relative h-full flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl">
    <div class="p-5 pb-3 flex justify-between items-center">
      <h2 class="flex items-center text-lg font-semibold text-gray-800">
        <?php 
esc_html_e( 'Active PWA Users', 'progressify' );
?>
        <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
          <svg class="shrink-0 size-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
            <path d="M12 17h.01" />
          </svg>
          <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
            <?php 
esc_attr_e( 'Number of users who installed your web app and are actively using it as PWA.', 'progressify' );
?>
          </span>
        </button>
      </h2>
    </div>
    <div class="flex flex-col h-full pb-5 px-5">
      <h4 class="text-5xl md:text-6xl font-medium text-blue-600 flex items-end">
        <span class="bg-clip-text bg-gradient-to-tl from-blue-500 to-blue-800 text-transparent" id="activePwaUsers">0</span>
      </h4>
      <?php 
?>
      <div class="mt-5 w-full flex flex-col bg-blue-50 rounded-xl p-3">
        <p class="text-wrap text-[13px] truncate line-clamp-1 text-blue-600">
          <?php 
echo wp_kses_post( __( '<span class="font-bold hover:underline cursor-pointer" data-find-and-highlight-element="#ProPlan">Upgrade to Pro 🚀</span> to unlock advanced insights on your PWA users.', 'progressify' ) );
?>
        </p>
      </div>
      <?php 
?>
      <div class="mt-5 grid grid-cols-3 gap-3" id="browserStatsContainer">
        <div class="p-3 border border-dashed border-gray-200 rounded-lg">
          <div class="shrink-0 size-7 mb-5 rounded-full bg-gray-200 animate-pulse"></div>
          <p class="text-sm text-gray-800 bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
          <p class="mt-1 font-semibold text-lg text-gray-800">
            0
          </p>
        </div>
        <div class="p-3 border border-dashed border-gray-200 rounded-lg">
          <div class="shrink-0 size-7 mb-5 rounded-full bg-gray-200 animate-pulse"></div>
          <p class="text-sm text-gray-800 bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
          <p class="mt-1 font-semibold text-lg text-gray-800">
            0
          </p>
        </div>
        <div class="p-3 border border-dashed border-gray-200 rounded-lg">
          <div class="shrink-0 size-7 mb-5 rounded-full bg-gray-200 animate-pulse"></div>
          <p class="text-sm text-gray-800 bg-gray-200 rounded-full h-2 w-16 animate-pulse"></p>
          <p class="mt-1 font-semibold text-lg text-gray-800">
            0
          </p>
        </div>
      </div>
    </div>
  </div>
  <div class="relative h-full flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl" id="pwaScorecard">
    <div class="p-5 pb-3 flex justify-between items-center">
      <h2 class="flex items-center text-lg font-semibold text-gray-800">
        <?php 
esc_html_e( 'PWA Scorecard', 'progressify' );
?>
        <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
          <svg class="shrink-0 size-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
            <path d="M12 17h.01" />
          </svg>
          <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
            <?php 
esc_attr_e( 'The scorecard shows the status and overall condition of your PWA setup. Your goal should be to resolve all action items and achieve an excellent score.', 'progressify' );
?>
          </span>
        </button>
      </h2>
    </div>
    <div class="flex flex-col h-full pb-5 px-5">
      <div class="p-3 block border border-gray-200 rounded-xl shrink-0 group">
        <div class="flex items-start justify-between gap-x-4">
          <div class="flex items-center max-w-[70%] gap-x-2">
            <?php 
echo ( esc_html( Plugin::getSetting( 'webAppManifest[appIdentity][appIcon]' ) ) ? '<img class="inline-block shrink-0 size-[55px] rounded-full border border-gray-200 shadow-sm" src="' . esc_url( WebAppManifest::getPwaIconUrl( 'maskable', 180 ) ) . '?v=' . esc_attr( time() ) . '">' : '<div class="inline-block shrink-0 size-[55px] rounded-full bg-gray-200"></div>' );
?>
            <div class="space-y-0.5">
              <h3 class="text-base font-semibold text-gray-800 line-clamp-1 empty:bg-gray-300 empty:rounded-full empty:h-1.5 empty:w-20"><?php 
echo esc_html( Plugin::getSetting( 'webAppManifest[appIdentity][appName]' ) );
?></h3>
              <p class="text-xs font-medium text-gray-500 line-clamp-1 empty:bg-gray-200 empty:rounded-full empty:h-1 empty:w-60 empty:!mt-2.5"><?php 
echo esc_html( Plugin::getSetting( 'webAppManifest[appIdentity][description]' ) );
?></p>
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
                <?php 
esc_html_e( 'Bad', 'progressify' );
?>
              </span>
            </div>
            <div class="inline-flex items-center">
              <span class="inline-block shrink-0 size-2.5 bg-orange-500 rounded-sm me-1.5"></span>
              <span class="text-sm text-gray-800">
                <?php 
esc_html_e( 'Average', 'progressify' );
?>
              </span>
            </div>
            <div class="inline-flex items-center">
              <span class="inline-block shrink-0 size-2.5 bg-yellow-200 rounded-sm me-1.5"></span>
              <span class="text-sm text-gray-800">
                <?php 
esc_html_e( 'Good', 'progressify' );
?>
              </span>
            </div>
            <div class="inline-flex items-center">
              <span class="inline-block shrink-0 size-2.5 bg-green-400 rounded-sm me-1.5"></span>
              <span class="text-sm text-gray-800">
                <?php 
esc_html_e( 'Excellent', 'progressify' );
?>
              </span>
            </div>
          </div>
          <div class="relative" id="pwaScoreProgressbar">
            <div class="flex items-center w-full h-2.5 bg-gradient-to-r from-red-500 via-yellow-400 via-90% to-green-400 rounded-full" role="progressbar"></div>
          </div>
        </div>
      </div>
      <?php 
?>
      <div class="mt-5 w-full flex flex-col bg-blue-50 rounded-xl p-3">
        <p class="text-wrap text-[13px] text-blue-600">
          <?php 
echo wp_kses_post( __( '<span class="font-bold hover:underline cursor-pointer" data-find-and-highlight-element="#ProPlan">Upgrade to Pro 🚀</span> to unlock precise action items that directly improve your PWA score and help your web app run faster, smoother, and feel truly app-like.', 'progressify' ) );
?>
        </p>
        <button type="button" class="mt-2.5 py-2 px-3 inline-flex items-center gap-x-1.5 rounded-lg bg-blue-600 w-fit cursor-pointer" data-find-and-highlight-element="#ProPlan">
          <svg class="size-4 shrink-0 text-white" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z" />
            <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z" />
            <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0" />
            <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5" />
          </svg>
          <span class="text-xs text-transparent font-medium text-white">
            <?php 
esc_html_e( 'Upgrade to Pro', 'progressify' );
?>
          </span>
        </button>
      </div>
      <?php 
?>
    </div>
  </div>
</div>
<div class="grid grid-cols-1">
  <div class="relative h-full flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl" id="pwaInstallations">
    <div class="p-5 pb-3 flex justify-between items-center">
      <h2 class="flex items-center text-lg font-semibold text-gray-800">
        <?php 
esc_html_e( 'PWA Installations', 'progressify' );
?>
        <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
          <svg class="shrink-0 size-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
            <path d="M12 17h.01" />
          </svg>
          <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
            <?php 
esc_attr_e( 'The chart displays the historical data of your web app installations over time.', 'progressify' );
?>
          </span>
        </button>
      </h2>
      <?php 
?>
      <div class="absolute top-5 right-5 p-3 flex flex-col bg-blue-50 rounded-xl">
        <p class="text-wrap text-[13px] text-blue-600">
          <?php 
echo wp_kses_post( __( 'Install chart shows data for the last 7 days. <span class="font-bold hover:underline cursor-pointer" data-find-and-highlight-element="#ProPlan">Upgrade to Pro 🚀</span> to unlock monthly and yearly analytics.', 'progressify' ) );
?>
        </p>
      </div>
      <?php 
?>
    </div>
    <div id="pwaInstallsChart" class="min-h-[215px] md:min-h-[315px] pb-3 px-1">
      <div class="flex items-center justify-center w-auto h-[calc(100%-0.5rem)] bg-gray-50 rounded-lg mx-4">
        <svg class="size-14 text-gray-200 animate-pulse" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
          <path d="M18 0H2a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2Zm-5.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm4.376 10.481A1 1 0 0 1 16 15H4a1 1 0 0 1-.895-1.447l3.5-7A1 1 0 0 1 7.468 6a.965.965 0 0 1 .9.5l2.775 4.757 1.546-1.887a1 1 0 0 1 1.618.1l2.541 4a1 1 0 0 1 .028 1.011Z" />
        </svg>
      </div>
    </div>
  </div>
</div>