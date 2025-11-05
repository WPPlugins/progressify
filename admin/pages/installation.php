<?php

use DaftPlug\Progressify\Plugin;
use DaftPlug\Progressify\Module\WebAppManifest;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
?>
<form name="settingsForm" spellcheck="false" autocomplete="off" class="max-w-screen-xl flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl">
  <!-- Installation Prompts -->
  <fieldset id="subsectionInstallationPrompts" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path d="M452.31-300h255.38q13.93 0 23.12-9.19 9.19-9.19 9.19-23.12v-163.07q0-13.93-9.19-23.12-9.19-9.19-23.12-9.19H452.31q-13.93 0-23.12 9.19-9.19 9.19-9.19 23.12v163.07q0 13.93 9.19 23.12 9.19 9.19 23.12 9.19ZM184.62-200q-27.62 0-46.12-18.5Q120-237 120-264.62v-430.76q0-27.62 18.5-46.12Q157-760 184.62-760h590.76q27.62 0 46.12 18.5Q840-723 840-695.38v430.76q0 27.62-18.5 46.12Q803-200 775.38-200H184.62Zm0-40h590.76q9.24 0 16.93-7.69 7.69-7.69 7.69-16.93v-430.76q0-9.24-7.69-16.93-7.69-7.69-16.93-7.69H184.62q-9.24 0-16.93 7.69-7.69 7.69-7.69 16.93v430.76q0 9.24 7.69 16.93 7.69 7.69 16.93 7.69ZM160-240v-480 480Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
esc_html_e( 'Installation Prompts', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="installation[prompts][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
checked( Plugin::getSetting( 'installation[prompts][feature]' ), 'on' );
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Installation prompts help users add your web app to their home screens with a click on install buttons, appearing in key spots to boost installation chances.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
        "target": "installation[prompts][feature]",
        "state": "checked",
        "mode": "availability"
      }'>
      <!-- Installation Overlays -->
      <div id="settingPromptsOverlays">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Installation Overlays', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Enable installation overlays to display to users, such as a banner, menu, feed, blog, or snackbar, to encourage them to add your web app to their home screens. Try not to enable them all to avoid spamming users with the installation banners.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <div class="grid grid-cols-2 xl:grid-cols-3 gap-6">
          <!-- Banner -->
          <label class="h-max relative block text-sm bg-white text-gray-800 rounded-xl cursor-pointer border border-gray-200 has-[:checked]:ring-2 has-[:checked]:ring-blue-600">
            <input type="checkbox" name="installation[prompts][types][banner][feature]" class="hidden" <?php 
checked( Plugin::getSetting( 'installation[prompts][types][banner][feature]' ), 'on' );
?>>
            <div class="pt-[50%] relative">
              <img class="size-full absolute top-0 start-0 object-cover rounded-t-xl" src="<?php 
echo esc_url( plugins_url( 'admin/assets/media/icons/installation-prompts/banner.png', Plugin::$pluginFile ) );
?>" />
            </div>
            <div class="relative flex items-center justify-between gap-x-2 bg-white p-3 rounded-b-xl">
              <h3 class="text-xs sm:text-sm text-gray-900 font-medium"><?php 
esc_html_e( 'Banner', 'progressify' );
?></h3>
              <button type="button" class="inline-flex py-0.5 px-2 items-center gap-x-1 text-[12px] font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-sm hover:bg-gray-50 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" data-dp-open-overlay="#edit-banner-popup">
                <svg class="flex-shrink-0 size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                  <path d="m15 5 4 4" />
                </svg>
                <?php 
esc_html_e( 'Edit', 'progressify' );
?>
              </button>
            </div>
          </label>
          <!-- End Banner -->
          <!-- Snackbar -->
          <label class="h-max relative block text-sm bg-white text-gray-800 rounded-xl cursor-pointer border border-gray-200 has-[:checked]:ring-2 has-[:checked]:ring-blue-600 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto" data-find-and-highlight-element="#ProPlan' : '' );
?>">
            <input type="checkbox" name="installation[prompts][types][snackbar][feature]" class="hidden" <?php 
?>>
            <div class="pt-[50%] relative">
              <img class="size-full absolute top-0 start-0 object-cover rounded-t-xl" src="<?php 
echo esc_url( plugins_url( 'admin/assets/media/icons/installation-prompts/snackbar.png', Plugin::$pluginFile ) );
?>" />
            </div>
            <div class="relative flex items-center justify-between gap-x-2 bg-white p-3 rounded-b-xl">
              <h3 class="flex items-center gap-x-1.5 text-xs sm:text-sm text-gray-900 font-medium">
                <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
                <?php 
esc_html_e( 'Snackbar', 'progressify' );
?>
              </h3>
              <?php 
?>
            </div>
          </label>
          <!-- End Snackbar -->
          <!-- Menu -->
          <label class="h-max relative block text-sm bg-white text-gray-800 rounded-xl cursor-pointer border border-gray-200 has-[:checked]:ring-2 has-[:checked]:ring-blue-600 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto" data-find-and-highlight-element="#ProPlan' : '' );
?>">
            <input type="checkbox" name="installation[prompts][types][menu][feature]" class="hidden" <?php 
?>>
            <div class="pt-[50%] relative">
              <img class="size-full absolute top-0 start-0 object-cover rounded-t-xl" src="<?php 
echo esc_url( plugins_url( 'admin/assets/media/icons/installation-prompts/menu.png', Plugin::$pluginFile ) );
?>" />
            </div>
            <div class="relative flex items-center justify-between gap-x-2 bg-white p-3 rounded-b-xl">
              <h3 class="flex items-center gap-x-1.5 text-xs sm:text-sm text-gray-900 font-medium">
                <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
                <?php 
esc_html_e( 'Menu', 'progressify' );
?>
              </h3>
              <?php 
?>
            </div>
          </label>
          <!-- End Menu -->
          <!-- Feed -->
          <label class="h-max relative block text-sm bg-white text-gray-800 rounded-xl cursor-pointer border border-gray-200 has-[:checked]:ring-2 has-[:checked]:ring-blue-600 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto" data-find-and-highlight-element="#ProPlan' : '' );
?>">
            <input type="checkbox" name="installation[prompts][types][feed][feature]" class="hidden" <?php 
?>>
            <div class="pt-[50%] relative">
              <img class="size-full absolute top-0 start-0 object-cover rounded-t-xl" src="<?php 
echo esc_url( plugins_url( 'admin/assets/media/icons/installation-prompts/feed.png', Plugin::$pluginFile ) );
?>" />
            </div>
            <div class="relative flex items-center justify-between gap-x-2 bg-white p-3 rounded-b-xl">
              <h3 class="flex items-center gap-x-1.5 text-xs sm:text-sm text-gray-900 font-medium">
                <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
                <?php 
esc_html_e( 'Feed', 'progressify' );
?>
              </h3>
              <?php 
?>
            </div>
          </label>
          <!-- End Feed -->
          <!-- Blog -->
          <label class="h-max relative block text-sm bg-white text-gray-800 rounded-xl cursor-pointer border border-gray-200 has-[:checked]:ring-2 has-[:checked]:ring-blue-600 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto" data-find-and-highlight-element="#ProPlan' : '' );
?>">
            <input type="checkbox" name="installation[prompts][types][blog][feature]" class="hidden" <?php 
?>>
            <div class="pt-[50%] relative">
              <img class="size-full absolute top-0 start-0 object-cover rounded-t-xl" src="<?php 
echo esc_url( plugins_url( 'admin/assets/media/icons/installation-prompts/blog.png', Plugin::$pluginFile ) );
?>" />
            </div>
            <div class="relative flex items-center justify-between gap-x-2 bg-white p-3 rounded-b-xl">
              <h3 class="flex items-center gap-x-1.5 text-xs sm:text-sm text-gray-900 font-medium">
                <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
                <?php 
esc_html_e( 'Blog', 'progressify' );
?>
              </h3>
            </div>
          </label>
          <!-- End Blog -->
          <!-- Checkout -->
          <?php 
if ( Plugin::isPluginActive( 'woocommerce' ) ) {
    ?>
          <label class="h-max relative block text-sm bg-white text-gray-800 rounded-xl cursor-pointer border border-gray-200 has-[:checked]:ring-2 has-[:checked]:ring-blue-600 <?php 
    echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto" data-find-and-highlight-element="#ProPlan' : '' );
    ?>">
            <input type="checkbox" name="installation[prompts][types][checkout][feature]" class="hidden" <?php 
    ?>>
            <div class="pt-[50%] relative">
              <img class="size-full absolute top-0 start-0 object-cover rounded-t-xl" src="<?php 
    echo esc_url( plugins_url( 'admin/assets/media/icons/installation-prompts/checkout.png', Plugin::$pluginFile ) );
    ?>" />
            </div>
            <div class="relative flex items-center justify-between gap-x-2 bg-white p-3 rounded-b-xl">
              <h3 class="flex items-center gap-x-1.5 text-xs sm:text-sm text-gray-900 font-medium">
                <?php 
    echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
    ?>
                <?php 
    esc_html_e( 'Checkout', 'progressify' );
    ?>
              </h3>
              <?php 
    ?>
            </div>
          </label>
          <?php 
}
?>
          <!-- End Checkout -->
        </div>
      </div>
      <!-- End Installation Overlays -->
      <!-- Installation Button -->
      <div id="settingPromptsButton">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Installation Button', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Installation button is a customizable button that can be placed anywhere on your site using a shortcode. When clicked, it triggers an installation prompt, allowing users to easily add your web app to their home screens. You can insert an installation button anywhere on your website using the shortcode below.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <button type="button" class="group/tooltip relative py-2 px-3 flex justify-center items-center gap-x-2 text-sm font-mono rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" tabindex="-1" data-dp-tooltip='{"trigger": "click", "placement": "top"}' data-clipboard-content="[pwa-install-button]">
          [pwa-install-button]
          <span class="border-s ps-3.5">
            <svg class="clipboard-default size-4 transition" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
              <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
            </svg>
            <svg class="clipboard-success hidden size-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
          </span>
          <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm !bottom-10" role="tooltip">
            <?php 
esc_html_e( 'Copied', 'progressify' );
?>
          </span>
        </button>
      </div>
      <!-- End Installation Button -->
      <!-- Installation URL -->
      <div id="settingPromptsUrl">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Installation URL', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Installation URL is a link to the homepage of your web app with an additional parameter to trigger the installation prompt as soon as the user lands on your website. You can share this URL with your users who wants to install your web app or use it in your marketing materials, like buttons on your website, social media posts, or emails.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <button type="button" class="group/tooltip relative py-2 px-3 flex justify-center items-center gap-x-2 text-sm font-mono rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" tabindex="-1" data-dp-tooltip='{"trigger": "click", "placement": "top"}' data-clipboard-content="<?php 
echo esc_url( Plugin::getHomeUrl( '/?performInstallation=true', false ) );
?>">
          <?php 
echo esc_url( Plugin::getHomeUrl( '/?performInstallation=true', false ) );
?>
          <span class="border-s ps-3.5">
            <svg class="clipboard-default size-4 transition" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
              <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
            </svg>
            <svg class="clipboard-success hidden size-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
          </span>
          <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm !bottom-10" role="tooltip">
            <?php 
esc_html_e( 'Copied', 'progressify' );
?>
          </span>
        </button>
      </div>
      <!-- End Installation URL -->
      <!-- Installation QR Code -->
      <div id="settingPromptsQrCode">
        <div class="mb-1.5 flex items-center text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Installation QR Code', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'This QR code directs users to your homepage, where they can access the installation prompt and set up your PWA effortlessly.', 'progressify' );
?>
            </span>
          </button>
        </div>
        <div class="flex gap-x-3 rounded-lg bg-white">
          <div class="border border-gray-200 shadow-sm rounded-xl bg-white overflow-hidden">
            <img src="<?php 
echo esc_url( WebAppManifest::getInstallationQrCodeUrl() . '?v=' . time() );
?>" alt="<?php 
esc_html_e( 'Installation QR Code', 'progressify' );
?>" />
            <a href="<?php 
echo esc_url( WebAppManifest::getInstallationQrCodeUrl() . '?v=' . time() );
?>" download="installation-qr-code" class="w-full py-2 px-3 inline-flex items-center justify-center gap-x-1.5 text-xs font-medium border border-transparent border-t-gray-200 bg-gray-50 text-gray-800 hover:bg-gray-100 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none">
              <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" x2="12" y1="15" y2="3" />
              </svg>
              <?php 
esc_html_e( 'Download Image', 'progressify' );
?>
            </a>
          </div>
        </div>
      </div>
      <!-- End Installation QR Code -->
      <!-- Text -->
      <div id="settingPromptsTitle">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Text', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Set the text to display as the title on installation prompts and as the label on the installation button. ', 'progressify' );
?>
            </span>
          </button>
        </label>
        <input name="installation[prompts][text]" type="text" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" placeholder="<?php 
esc_html_e( 'Enter Text', 'progressify' );
?>" value="<?php 
echo esc_attr( Plugin::getSetting( 'installation[prompts][text]' ) );
?>" autocomplete="off" required>
      </div>
      <!-- End Text -->
      <!-- Skip First Visit -->
      <div id="settingPromptsSkipFirstVisit" class="<?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-find-and-highlight-element="#ProPlan' : '' );
?>">
        <div class="mb-1.5 flex items-center text-sm font-medium text-gray-800">
          <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="mr-1.5 inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
          <?php 
esc_html_e( 'Skip First Visit', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Skips first-time visitors and only shows installation overlays to returning users.', 'progressify' );
?>
            </span>
          </button>
        </div>
        <div class="flex gap-x-3 rounded-lg bg-white">
          <label class="flex items-center gap-x-1.5 cursor-pointer">
            <input type="checkbox" name="installation[prompts][skipFirstVisit]" class="shrink-0 checked:before:!content-none bg-transparent border-gray-300 [&:not(:checked)]:focus:!border-gray-300 shadow-none rounded text-blue-600 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" <?php 
?>>
            <span class="text-sm"><?php 
esc_html_e( 'Show installation overlays to returning visitors only.', 'progressify' );
?></span>
          </label>
        </div>
      </div>
      <!-- End Skip First Visit -->
      <!-- Timeout -->
      <div id="settingPromptsTimeout">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Timeout', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Choose how many days to wait to show installation overlays again if they were dismissed.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <input name="installation[prompts][timeout]" type="number" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" type="number" aria-roledescription="Number field" placeholder="<?php 
esc_html_e( 'Enter Timeout', 'progressify' );
?>" value="<?php 
echo esc_attr( Plugin::getSetting( 'installation[prompts][timeout]' ) );
?>" step="1" max="10" min="1" required>
      </div>
      <!-- End Timeout -->
    </div>
  </fieldset>
  <!-- End Installation Prompts -->
  <!-- Edit Banner Modal -->
  <div id="edit-banner-popup" class="fixed inset-0 z-[99999] invisible data-[open=true]:visible data-[open=true]:opacity-100 data-[open=true]:duration-300 opacity-0 ease-out transition-all max-w-xl w-full !m-auto h-max flex items-center" role="dialog" tabindex="-1" data-dp-overlay="#edit-banner-popup">
    <div class="w-full max-h-[calc(100vh-2rem)] flex flex-col bg-white rounded-xl pointer-events-auto shadow-[0_10px_40px_10px_rgba(0,0,0,0.08)]">
      <div class="py-2.5 px-4 flex justify-between items-center border-b">
        <div class="flex items-center gap-x-1.5">
          <h3 id="edit-banner-popup-label" class="text-base font-medium text-gray-800">
            <?php 
esc_html_e( 'Edit Banner', 'progressify' );
?>
          </h3>
        </div>
        <button type="button" class="size-6 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" aria-label="Close" data-dp-close-overlay="#edit-banner-popup">
          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18" />
            <path d="m6 6 12 12" />
          </svg>
        </button>
      </div>
      <div class="p-4 space-y-7 overflow-x-hidden [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300">
        <div>
          <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
            <?php 
esc_html_e( 'Message', 'progressify' );
?>
          </label>
          <textarea name="installation[prompts][types][banner][message]" class="overflow-hidden resize-none py-2 px-3 block w-full min-h-24 border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none [field-sizing:content]" placeholder="<?php 
esc_html_e( 'Enter Banner Message', 'progressify' );
?>" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"><?php 
echo esc_textarea( Plugin::getSetting( 'installation[prompts][types][banner][message]' ) );
?></textarea>
        </div>
      </div>
    </div>
  </div>
  <!-- End Edit Banner Modal -->
  <?php 
?>
</form>