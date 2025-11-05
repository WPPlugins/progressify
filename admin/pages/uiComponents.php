<?php

use DaftPlug\Progressify\Plugin;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
?>
<form name="settingsForm" spellcheck="false" autocomplete="off" class="max-w-screen-xl flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl">
  <!-- Navigation Tab Bar -->
  <fieldset id="subsectionNavigationTabBar" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-find-and-highlight-element="#ProPlan' : '' );
?>">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path d="M215.38-160q-23.05 0-39.22-16.16Q160-192.33 160-215.38v-529.24q0-23.05 16.16-39.22Q192.33-800 215.38-800h529.24q23.05 0 39.22 16.16Q800-767.67 800-744.62v529.24q0 23.05-16.16 39.22Q767.67-160 744.62-160H215.38Zm-24.61-175.38h578.46v-409.24q0-9.23-7.69-16.92-7.69-7.69-16.92-7.69H215.38q-9.23 0-16.92 7.69-7.69 7.69-7.69 16.92v409.24Zm0 30.76v89.24q0 9.23 7.69 16.92 7.69 7.69 16.92 7.69h529.24q9.23 0 16.92-7.69 7.69-7.69 7.69-16.92v-89.24H190.77Zm0 0v113.85-113.85Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="-m-0.5 inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
            <?php 
esc_html_e( 'Navigation Tab Bar', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[navigationTabBar][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Navigation tab bar gives an app-like feel by adding a bottom tabbed menu on your web app when viewed on mobile devices.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
        "target": "uiComponents[navigationTabBar][feature]",
        "state": "checked",
        "mode": "availability"
      }'>
      <!-- Supported Devices -->
      <div id="settingNavTabSupportedDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types navigation tab bar feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[navigationTabBar][supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
        }'>
          <?php 
?>
        </select>
      </div>
      <!-- End Supported Devices -->
      <!-- Navigation Items -->
      <div id="settingNavTabNavigationItems">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Navigation Items', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Add items to the navigation tab bar by selecting the icon, label and the page.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <?php 
?>
        <div class="space-y-3">
          <div class="flex gap-2">
            <div class="flex-none w-[70px]">
              <select data-dp-select='{
                  "placeholder": "<?php 
esc_html_e( 'Icon', 'progressify' );
?>",
                  "showIconOnly": true,
                  "hasSearch": true
                }'>
              </select>
            </div>
            <div class="flex-none w-1/3">
              <input type="text" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" placeholder="<?php 
esc_html_e( 'Enter Label', 'progressify' );
?>">
            </div>
            <div class="flex-grow">
              <input type="url" class="py-2 px-3 block w-full border-gray-200 rounded-lg text-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none [&::-webkit-calendar-picker-indicator]:!hidden" placeholder="<?php 
esc_html_e( 'Enter URL', 'progressify' );
?>">
            </div>
            <div class="flex-none flex items-center ml-1.5">
              <button type="button" class="py-1 px-1 inline-flex justify-center items-center gap-x-1.5 font-medium text-sm rounded-full bg-gray-100 border border-transparent text-gray-600 hover:bg-gray-200 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none focus:outline-none focus:bg-gray-200" data-disabled="true">
                <svg class="block flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 6 6 18"></path>
                  <path d="m6 6 12 12"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
        <div class="mt-3 text-end">
          <button type="button" class="py-1.5 px-2 inline-flex items-center gap-x-1 text-xs font-medium rounded-full border border-dashed border-gray-200 bg-white text-gray-800 hover:bg-gray-50 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none focus:outline-none focus:bg-gray-50">
            <svg class="flex-shrink-0 size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14" />
              <path d="M12 5v14" />
            </svg>
            <?php 
esc_html_e( 'Add Navigation Item', 'progressify' );
?>
          </button>
        </div>
        <?php 
?>
      </div>
      <!-- End Navigation Items -->
    </div>
  </fieldset>
  <!-- End Navigation Tab Bar -->
  <!-- Scroll Progress Bar -->
  <fieldset id="subsectionScrollProgressBar" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path
            d="M155.32-407.69q-29.86 0-51.05-21.26-21.19-21.26-21.19-51.12 0-29.85 21.26-51.05 21.26-21.19 51.11-21.19 29.86 0 51.05 21.26 21.19 21.26 21.19 51.12 0 29.85-21.26 51.05-21.26 21.19-51.11 21.19Zm.06-30.62q17.47 0 29.58-12.11 12.12-12.12 12.12-29.58t-12.12-29.58q-12.11-12.11-29.58-12.11-17.46 0-29.57 12.11-12.12 12.12-12.12 29.58t12.12 29.58q12.11 12.11 29.57 12.11Zm215.32 30.62q-30.62 0-51.43-21.26t-20.81-51.12q0-29.85 20.88-51.05 20.87-21.19 51.5-21.19 29.85 0 51.04 21.26 21.2 21.26 21.2 51.12 0 29.85-21.26 51.05-21.26 21.19-51.12 21.19Zm-.32-30.62q17.85 0 29.97-12.11 12.11-12.12 12.11-29.58t-12.11-29.58q-12.12-12.11-29.97-12.11-17.84 0-29.96 12.11-12.11 12.12-12.11 29.58t12.11 29.58q12.12 12.11 29.96 12.11Zm217.24 30.62q-29.85 0-51.04-21.26-21.2-21.26-21.2-51.12 0-29.85 21.27-51.05 21.26-21.19 51.11-21.19 30.62 0 51.43 21.26T660-479.93q0 29.85-20.88 51.05-20.87 21.19-51.5 21.19Zm.46-30.62q17.84 0 29.96-12.11 12.11-12.12 12.11-29.58t-12.11-29.58q-12.12-12.11-29.96-12.11-17.85 0-29.96 12.11Q546-497.46 546-480t12.12 29.58q12.11 12.11 29.96 12.11Zm216.47 30.62q-29.86 0-51.05-21.26-21.19-21.26-21.19-51.12 0-29.85 21.26-51.05 21.26-21.19 51.11-21.19 29.86 0 51.05 21.26 21.19 21.26 21.19 51.12 0 29.85-21.26 51.05-21.26 21.19-51.11 21.19Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
esc_html_e( 'Scroll Progress Bar', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[scrollProgressBar][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
checked( Plugin::getSetting( 'uiComponents[scrollProgressBar][feature]' ), 'on' );
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Scroll Progress Bar adds a top bar showing the page\'s scroll progress as a percentage.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
      "target": "uiComponents[scrollProgressBar][feature]",
      "state": "checked",
      "mode": "availability"
    }'>
      <!-- Supported Devices -->
      <div id="settingScrollProgressBarDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types scroll progress bar feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[scrollProgressBar][supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
          }'>
          <option value="smartphone" data-dp-select-option='{
            "icon": "<?php 
echo esc_html( Plugin::escapeSvg( plugins_url( 'admin/assets/media/icons/devices/smartphone.svg', Plugin::$pluginFile ), 'flex-shrink-0 size-4 fill-gray-400 -mr-0.5', true ) );
?>"
          }' <?php 
selected( true, in_array( 'smartphone', (array) Plugin::getSetting( 'uiComponents[scrollProgressBar][supportedDevices]' ) ) );
?>><?php 
esc_html_e( 'Smartphone', 'progressify' );
?></option>
          <option value="tablet" data-dp-select-option='{
            "icon": "<?php 
echo esc_html( Plugin::escapeSvg( plugins_url( 'admin/assets/media/icons/devices/tablet.svg', Plugin::$pluginFile ), 'flex-shrink-0 size-4 fill-gray-400 -mr-0.5', true ) );
?>"}' <?php 
selected( true, in_array( 'tablet', (array) Plugin::getSetting( 'uiComponents[scrollProgressBar][supportedDevices]' ) ) );
?>>
            <?php 
esc_html_e( 'Tablet', 'progressify' );
?>
          </option>
          <option value="desktop" data-dp-select-option='{
            "icon": "<?php 
echo esc_html( Plugin::escapeSvg( plugins_url( 'admin/assets/media/icons/devices/desktop.svg', Plugin::$pluginFile ), 'flex-shrink-0 size-4 fill-gray-400', true ) );
?>"}' <?php 
selected( true, in_array( 'desktop', (array) Plugin::getSetting( 'uiComponents[scrollProgressBar][supportedDevices]' ) ) );
?>>
            <?php 
esc_html_e( 'Desktop', 'progressify' );
?>
          </option>
        </select>
      </div>
      <!-- End Supported Devices -->
    </div>
  </fieldset>
  <!-- End Scroll Progress Bar -->
  <!-- Dark Mode -->
  <fieldset id="subsectionDarkMode" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-find-and-highlight-element="#ProPlan' : '' );
?>">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path d="M482.31-160q-133.08 0-226.54-93.46-93.46-93.46-93.46-226.54 0-97.31 51.81-176.69 51.8-79.39 150.03-120.23 16.16-5.77 27.08-4.46 10.92 1.3 18.15 8.46 6.47 6.92 7.89 17.69 1.42 10.77-2.73 24.61-4.39 17.62-6.31 34.89-1.92 17.28-1.92 35.73 0 106.67 74.66 181.33Q555.64-404 662.31-404q25 0 45.04-3.73 20.03-3.73 35.11-4.04 14.31-1.85 23.39.69 9.07 2.54 14.34 8.23 4.73 5.7 5.04 15.31.31 9.62-4.69 22.92-34.69 90.24-113.69 147.43-79 57.19-184.54 57.19Zm0-30.77q97.46 0 172.69-57.5t101.38-140.81q-21.92 7.93-45.8 11.89-23.89 3.96-48.27 3.96-119.48 0-203.12-83.65-83.65-83.64-83.65-203.12 0-22.46 3.84-45.73 3.85-23.27 13-49.81-87.23 29.31-143.26 105.43-56.04 76.13-56.04 170.11 0 120.54 84.34 204.88 84.35 84.35 204.89 84.35Zm-7.08-282.38Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="-mr-0.5 inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
            <?php 
esc_html_e( 'Dark Mode', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[darkMode][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Dark mode adds a switch to let users toggle a dark version. It can auto-enable based on device dark settings or low battery to help save energy.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
      "target": "uiComponents[darkMode][feature]",
      "state": "checked",
      "mode": "availability"
    }'>
      <!-- Switch Button Type -->
      <div id="settingDarkModeButtonType">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Switch Button Type', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select type of your dark mode switch button.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[darkMode][type]" required="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Switch Button Type', 'progressify' );
?>"
          }'>
          <?php 
?>
        </select>
      </div>
      <!-- End Switch Button Type -->
      <!-- OS Aware Dark Mode -->
      <div id="settingOsAwareDarkMode">
        <div class="mb-1.5 flex items-center text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'OS Aware Dark Mode', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'OS aware dark mode automatically switches your website to a dark mode if your user\'s device OS theme preference is set to Dark in display settings.', 'progressify' );
?>
            </span>
          </button>
        </div>
        <div class="flex gap-x-3 rounded-lg bg-white">
          <label class="flex items-center gap-x-1.5 cursor-pointer">
            <input type="checkbox" name="uiComponents[darkMode][osAware]" class="shrink-0 checked:before:!content-none bg-transparent border-gray-300 [&:not(:checked)]:focus:!border-gray-300 shadow-none rounded text-blue-600 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" <?php 
?>>
            <span class="text-sm"><?php 
esc_html_e( 'Auto-enable Dark Mode if the user\'s device is set to Dark Mode.', 'progressify' );
?></span>
          </label>
        </div>
      </div>
      <!-- End OS Aware Dark Mode -->
      <!-- Battery Low Dark Mode -->
      <div id="settingBatteryLowDarkMode">
        <div class="mb-1.5 flex items-center text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Battery Low Dark Mode', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Battery low dark mode automatically switches your website to a dark mode if your user\'s device battery level is less than 10%, thus saving their battery from draining fast.', 'progressify' );
?>
            </span>
          </button>
        </div>
        <div class="flex gap-x-3 rounded-lg bg-white">
          <label class="flex items-center gap-x-1.5 cursor-pointer">
            <input type="checkbox" name="uiComponents[darkMode][batteryLow]" class="shrink-0 checked:before:!content-none bg-transparent border-gray-300 [&:not(:checked)]:focus:!border-gray-300 shadow-none rounded text-blue-600 focus:ring-blue-500 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" <?php 
?>>
            <span class="text-sm"><?php 
esc_html_e( 'Auto-enable Dark Mode if your user\'s device battery level is low.', 'progressify' );
?></span>
          </label>
        </div>
      </div>
      <!-- End Battery Low Dark Mode -->
      <!-- Supported Devices -->
      <div id="settingDarkModeDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types dark mode feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[darkMode][supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
          }'>
          <?php 
?>
        </select>
      </div>
      <!-- End Supported Devices -->
    </div>
  </fieldset>
  <!-- End Dark Mode -->
  <!-- Share Button -->
  <fieldset id="subsectionShareButton" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-find-and-highlight-element="#ProPlan' : '' );
?>">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path d="M255.38-80q-23.05 0-39.22-16.16Q200-112.33 200-135.38v-422.85q0-23.06 16.16-39.22 16.17-16.17 39.22-16.17h92.08q6.58 0 10.98 4.46 4.41 4.46 4.41 11.12 0 6.66-4.41 10.92-4.4 4.27-10.98 4.27h-92.08q-9.23 0-16.92 7.7-7.69 7.69-7.69 16.92v422.85q0 9.23 7.69 16.92 7.69 7.69 16.92 7.69h449.24q9.23 0 16.92-7.69 7.69-7.69 7.69-16.92v-422.85q0-9.23-7.69-16.92-7.69-7.7-16.92-7.7h-92.54q-6.58 0-10.98-4.45-4.41-4.46-4.41-11.12 0-6.66 4.41-10.93 4.4-4.27 10.98-4.27h92.54q23.05 0 39.22 16.17Q760-581.29 760-558.23v422.85q0 23.05-16.16 39.22Q727.67-80 704.62-80H255.38Zm209-712.46-84.69 83.92q-3.61 4.39-10.23 4.77-6.61.39-11.39-4.77-4.76-4.38-4.76-10.73 0-6.35 5.15-11.5l101.85-102.08q8.16-8.23 19.04-8.23 10.88 0 19.88 8.23l102.08 102.08q4.38 4.39 4.77 11.16.38 6.77-4.38 11-5.65 4.99-11.53 4.99-5.87 0-11.09-5.15l-83.93-83.69v424.69q0 6.58-4.45 10.98-4.46 4.41-11.12 4.41-6.66 0-10.93-4.41-4.27-4.4-4.27-10.98v-424.69Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="-m-0.5 inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
            <?php 
esc_html_e( 'Share Button', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[shareButton][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Share Button adds a floating button using the Web Share API, letting users share your content through their device\'s native options.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
        "target": "uiComponents[shareButton][feature]",
        "state": "checked",
        "mode": "availability"
      }'>
      <!-- Button Position -->
      <div id="settingShareButtonPosition">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Button Position', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select position of your share button on your website.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[shareButton][position]" required="true" data-dp-select='{
            "placeholder": "<?php 
esc_html_e( 'Select Button Position', 'progressify' );
?>"
          }'>
          <?php 
?>
        </select>
      </div>
      <!-- End Button Position -->
      <!-- Supported Devices -->
      <div id="settingShareButtonDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types share button feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[shareButton][supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
          }'>
          <?php 
?>
        </select>
      </div>
      <!-- End Supported Devices -->
    </div>
  </fieldset>
  <!-- End Share Button -->
  <!-- Pull Down Refresh -->
  <fieldset id="subsectionPullDownRefresh" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-find-and-highlight-element="#ProPlan' : '' );
?>">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path
            d="M179.85-423.08q-9.54-37.38-14.7-74.38-5.15-37-5.15-75.16 0-68.69 20.62-132.88 20.61-64.19 59.84-120.65 3.46-4.93 9.39-6.93 5.92-2 9.61 2.46 4.69 4.7 4.58 11-.12 6.31-3.58 11.24-35 52.76-54.65 112.38-19.66 59.62-19.66 123.38 0 39.39 5.62 78.16 5.61 38.77 16.69 76.92l77.08-76.84q3.69-3.7 9.38-4.08 5.7-.39 9.39 4.08 3.69 2.92 3.31 9-.39 6.07-4.08 9l-87.16 87.15q-8.23 9-19.46 9t-19.46-9l-87.92-87.92q-3.69-2.93-3.69-8.62 0-5.69 3.69-8.61 3.69-4.47 9.38-4.08 5.7.38 9.39 4.08l71.54 71.3ZM646-167.54q-16.92 6.46-35.85 5.85-18.92-.62-36.61-9.08L334.92-280.69q-6.92-3.46-9.5-11.04-2.57-7.58.43-14.73l-.77.31q3.46-10.54 11.69-16.77t19.77-7.46l128.23-13.39-117-318.46q-2.69-6.62.5-12.12 3.19-5.5 9.81-7.42 5.84-2.69 11.46.12 5.61 2.8 8.31 9.42l117.92 322.38q5 12.47-2.62 24.2-7.61 11.73-21.07 13.73l-127.46 11.07 221.84 103q11.31 5.54 24.39 5.54 13.07 0 25.15-3.77l138.23-51.07q42.85-15.54 62.27-56.12t3.88-83.42l-58.15-159q-2.69-6.62-.27-11.85 2.42-5.23 9.04-7.92 6.62-2.69 12.23-.27 5.62 2.42 8.31 9.04l57.15 159q20.69 55.31-3.73 107.5t-79.73 72.11L646-167.54ZM532.23-599.15q5.85-2.7 11.35.5 5.5 3.19 8.19 9.03l51.08 140.47q2.69 5.61-.12 11.23-2.81 5.61-8.65 8.3-5.62 2.7-11.62-.61-6-3.31-8.69-8.92l-51.85-140.47q-2.69-6.61.5-11.73 3.2-5.11 9.81-7.8ZM655-601.31q6.62-1.92 12.12.5 5.5 2.43 7.42 9.04l38.08 101.69q2.69 5.85-.62 12.23-3.31 6.39-9.92 9.08-5.85 1.69-11.35-1t-8.19-9.31l-37.08-102.46q-2.69-6.61.12-11.84 2.8-5.24 9.42-7.93Zm25.08 254.23Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="-m-0.5 inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
            <?php 
esc_html_e( 'Pull Down Refresh', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[pullDownRefresh][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Pull down refresh lets users drag and release the screen to signal the app to refresh its content.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
      "target": "uiComponents[pullDownRefresh][feature]",
      "state": "checked",
      "mode": "availability"
    }'>
      <!-- Supported Devices -->
      <div id="settingPullDownRefreshDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types pull down navigation feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[pullDownRefresh][supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
          }'>
          <?php 
?>
        </select>
      </div>
      <!-- End Supported Devices -->
    </div>
  </fieldset>
  <!-- End Pull Down Refresh -->
  <!-- Shake Refresh -->
  <fieldset id="subsectionShakeRefresh" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-find-and-highlight-element="#ProPlan' : '' );
?>">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path
            d="M655.38-89.23q-6.9 0-11.52-4.39-4.63-4.39-4.63-11.11 0-6.73 4.65-11 4.64-4.27 11.5-4.27 77.39-.77 130.62-54.5 53.23-53.73 54-130.12 0-7.25 4.39-11.7 4.4-4.45 10.62-4.45 6.22 0 10.99 4.47 4.77 4.46 4.77 11.68 0 89.85-62.54 152.62-62.55 62.77-152.85 62.77ZM104.59-639q-7.03 0-11.19-4.4-4.17-4.41-4.17-10.98 0-89.7 63.01-153.05 63-63.34 152.38-63.34 6.79 0 11.58 4.81 4.8 4.81 4.8 10.93 0 6.11-4.45 10.57t-11.7 4.46q-76.7.77-130.39 54.5-53.69 53.73-54.46 130.12 0 6.96-4.43 11.67T104.59-639ZM722-740.58q5.15 5.26 5.15 11 0 5.73-5.15 10.89L481.62-478.31q-4.39 4.39-10.57 4.16-6.17-.22-10.67-5.16-5.15-3.41-4.76-9.97.38-6.57 4.76-11.26L700-740.69q5.29-5.16 11.07-5.16t10.93 5.27Zm66.77 122.5q5.15 5.3 5.15 11.15 0 5.85-5.15 11.01L576.38-384.31q-4.38 4.39-11 4.66-6.61.27-11-4.83-4.38-4.44-3.61-10.9.77-6.47 5.15-11.16l211.39-211.38q4.45-4.39 10.76-4.39t10.7 4.23ZM220.38-224q-80.23-79.85-79.96-191.46.27-111.62 81.27-192.62l95.62-95.61q8.37-8.23 19.53-8.23 11.16 0 19.39 8.23l12.54 12.54q13.54 13.53 20.65 30.69 7.12 17.15 6.58 34.23l152.23-152.46q4.45-4.39 10.61-4.39 6.16 0 11.62 4.44 4.39 5.51 4.39 11.65 0 6.14-4.39 10.53L382.85-568.85l-53.47 54.23 22.93 23.7q35.84 35.84 35.88 87.42.04 51.58-36.67 88.28l-15.57 15.58q-4.33 4.33-10.8 4.22-6.46-.12-11.15-4.88-3.62-5.08-3.62-11.26t3.62-10.36l16.38-16.39q27.31-27.31 27.04-65.42-.27-38.12-27.34-65.96l-25.46-25.46q-8.24-8.46-8.24-20.08 0-11.62 8-19.58l44.7-42.96q17.77-18.54 17.77-45.19 0-26.66-17.77-45.19l-11.54-11.54-93.85 93.07q-71.46 70.92-72.11 170.12-.66 99.19 70.04 170.27 71.69 72.08 172 72.81 100.3.73 171.76-70.73l214.08-214.08q4.45-4.39 10.61-4.39 6.16 0 11.62 4.23 4.39 5.3 4.39 11.16 0 5.85-4.39 11L606.91-222.95q-80.29 81.03-192.91 80.3-112.62-.73-193.62-81.35Zm192.39-192.77Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="-m-0.5 inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
            <?php 
esc_html_e( 'Shake Refresh', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[shakeRefresh][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Shake refresh lets users refresh the screen content by simply shaking their phone, creating a smooth UX experience.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
      "target": "uiComponents[shakeRefresh][feature]",
      "state": "checked",
      "mode": "availability"
    }'>
      <!-- Supported Devices -->
      <div id="settingShakeRefreshDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types swipe navigation feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[shakeRefresh][supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
          }'>
          <?php 
?>
        </select>
      </div>
      <!-- End Supported Devices -->
    </div>
  </fieldset>
  <!-- End Shake Refresh -->
  <!-- Page Loader -->
  <fieldset id="subsectionPageLoader" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path
            d="M598.28-760.77q-10.66 0-18.7-8.22t-8.04-18.89q0-10.66 8.22-18.7t18.89-8.04q10.66 0 18.7 8.23 8.03 8.22 8.03 18.88 0 10.66-8.22 18.7t-18.88 8.04Zm-2.31 615.39q-10.66 0-18.7-8.23-8.04-8.22-8.04-18.88 0-10.66 8.22-18.7 8.23-8.04 18.89-8.04t18.7 8.22q8.04 8.22 8.04 18.89 0 10.66-8.23 18.7-8.22 8.04-18.88 8.04Zm160-484.62q-10.66 0-18.7-8.22-8.04-8.23-8.04-18.89t8.22-18.7q8.23-8.04 18.89-8.04t18.7 8.23q8.04 8.22 8.04 18.88 0 10.66-8.23 18.7-8.22 8.04-18.88 8.04Zm-2.31 356.15q-10.66 0-18.7-8.22t-8.04-18.88q0-10.67 8.23-18.7 8.22-8.04 18.88-8.04 10.66 0 18.7 8.22t8.04 18.89q0 10.66-8.22 18.7-8.23 8.03-18.89 8.03Zm54.62-179.23q-10.66 0-18.7-8.22t-8.04-18.88q0-10.67 8.22-18.7 8.22-8.04 18.89-8.04 10.66 0 18.7 8.22 8.03 8.22 8.03 18.88 0 10.67-8.22 18.7-8.22 8.04-18.88 8.04ZM120-479.96q0-144.96 98.69-248.58 98.69-103.61 242.16-111.23 7.61-.23 13.38 4.25 5.77 4.47 5.77 11.12 0 6.4-4.87 10.55-4.87 4.16-11.59 4.85-131.23 6.38-222 101.59-90.77 95.21-90.77 227.49 0 133.38 90.38 227.96Q331.54-157.38 463.54-151q6.72.71 11.59 5.11t4.87 10.53q0 6.57-5.77 10.97-5.77 4.39-13.38 4.16-143.47-7.62-242.16-111.19T120-479.96Zm359.91 55.34q-23.53 0-39.41-15.94-15.88-15.95-15.88-39.44 0-7.48 1.38-14.39 1.38-6.92 4.92-13.02L365-573.77q-4.38-4.38-4-10.61.38-6.24 4.77-10.62 4.38-4.38 10.23-4.27 5.85.12 10.23 4.27l66.92 65.92q5.77-2.77 26.85-6.3 23.49 0 39.44 15.97 15.94 15.97 15.94 39.5t-15.97 39.41q-15.97 15.88-39.5 15.88Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
esc_html_e( 'Page Loader', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[pageLoader[feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
checked( Plugin::getSetting( 'uiComponents[pageLoader[feature]' ), 'on' );
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Page Loader shows an animation during page loads, appearing at the start and disappearing once the page fully loads.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
      "target": "uiComponents[pageLoader[feature]",
      "state": "checked",
      "mode": "availability"
    }'>
      <!-- Page Loader Type -->
      <div id="settingPageLoaderType">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Page Loader Type', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select the type of page loader you want on your website.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[pageLoader[type]" required="true" data-dp-select='{
            "placeholder": "<?php 
esc_html_e( 'Select Page Loader Type', 'progressify' );
?>"
          }'>
          <option value="default" <?php 
echo 'selected="selected"';
?> data-dp-select-option='{
            "description": "<?php 
esc_html_e( 'Your PWA icon (your website logo) bounces in the middle of the screen, providing a simple and recognizable loading animation.', 'progressify' );
?>"
          }'><?php 
esc_html_e( 'Default', 'progressify' );
?></option>
          <option value="skeleton" <?php 
?> data-dp-select-option='{
            "needsActivePro": true,
            "description": "<?php 
esc_html_e( 'Shows a skeleton loading screen, providing a placeholder layout that mimics the structure of the content being loaded, enhancing perceived performance.', 'progressify' );
?>"
          }'><?php 
esc_html_e( 'Skeleton', 'progressify' );
?></option>
          <option value="spinner" <?php 
?> data-dp-select-option='{
            "needsActivePro": true,
            "description": "<?php 
esc_html_e( 'Displays spinning circles as the loading animation, indicating that the page is loading with a familiar, straightforward visual.', 'progressify' );
?>"
          }'><?php 
esc_html_e( 'Spinner', 'progressify' );
?></option>
          <option value="redirect" <?php 
?> data-dp-select-option='{
            "needsActivePro": true,
            "description": "<?php 
esc_html_e( 'Features a flying man icon moving across a yellow background, offering a fun and playful loading experience that entertains users while they wait.', 'progressify' );
?>"
          }'><?php 
esc_html_e( 'Redirect', 'progressify' );
?></option>
          <option value="percent" <?php 
?> data-dp-select-option='{
            "needsActivePro": true,
            "description": "<?php 
esc_html_e( 'Displays the loading percentage and a progress bar, giving users a clear and precise indication of the page loading progress.', 'progressify' );
?>"
          }'><?php 
esc_html_e( 'Percent', 'progressify' );
?></option>
          <option value="fade" <?php 
?> data-dp-select-option='{
            "needsActivePro": true,
            "description": "<?php 
esc_html_e( 'Smooth transition with fade in and fade out effects, creating a seamless and visually appealing loading experience.', 'progressify' );
?>"
          }'><?php 
esc_html_e( 'Fade', 'progressify' );
?></option>
        </select>
      </div>
      <!-- End Page Loader Type -->
      <!-- Supported Devices -->
      <div id="settingPageLoaderDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types page loader feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[pageLoader[supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
          }'>
          <option value="smartphone" data-dp-select-option='{
            "icon": "<?php 
echo esc_html( Plugin::escapeSvg( plugins_url( 'admin/assets/media/icons/devices/smartphone.svg', Plugin::$pluginFile ), 'flex-shrink-0 size-4 fill-gray-400 -mr-0.5', true ) );
?>"}' <?php 
selected( true, in_array( 'smartphone', (array) Plugin::getSetting( 'uiComponents[pageLoader[supportedDevices]' ) ) );
?>>
            <?php 
esc_html_e( 'Smartphone', 'progressify' );
?>
          </option>
          <option value="tablet" data-dp-select-option='{
            "icon": "<?php 
echo esc_html( Plugin::escapeSvg( plugins_url( 'admin/assets/media/icons/devices/tablet.svg', Plugin::$pluginFile ), 'flex-shrink-0 size-4 fill-gray-400 -mr-0.5', true ) );
?>"}' <?php 
selected( true, in_array( 'tablet', (array) Plugin::getSetting( 'uiComponents[pageLoader[supportedDevices]' ) ) );
?>>
            <?php 
esc_html_e( 'Tablet', 'progressify' );
?>
          </option>
          <option value="desktop" data-dp-select-option='{
            "icon": "<?php 
echo esc_html( Plugin::escapeSvg( plugins_url( 'admin/assets/media/icons/devices/desktop.svg', Plugin::$pluginFile ), 'flex-shrink-0 size-4 fill-gray-400', true ) );
?>"}' <?php 
selected( true, in_array( 'desktop', (array) Plugin::getSetting( 'uiComponents[pageLoader[supportedDevices]' ) ) );
?>>
            <?php 
esc_html_e( 'Desktop', 'progressify' );
?>
          </option>
        </select>
      </div>
      <!-- End Supported Devices -->
    </div>
  </fieldset>
  <!-- End Page Loader -->
  <!-- Inactive Blur -->
  <fieldset id="subsectionInactiveBlur" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path
            d="M120.23-380.23q-8.23 0-14.23-5.89-6-5.88-6-14.73 0-8.84 6-14.73 6-5.88 14.23-5.88 9 0 15 5.88 6 5.89 6 14.73 0 8.85-6 14.73-6 5.89-15 5.89Zm0-158.31q-8.23 0-14.23-5.88-6-5.89-6-14.73 0-8.85 6-14.73 6-5.89 14.23-5.89 9 0 15 5.89 6 5.88 6 14.73 0 8.84-6 14.73-6 5.88-15 5.88Zm119.88 331.16q-13.82 0-23.27-9.35-9.46-9.35-9.46-23.16 0-13.82 9.35-23.27 9.35-9.46 23.16-9.46 13.82 0 23.27 9.35 9.46 9.35 9.46 23.16 0 13.82-9.35 23.27-9.35 9.46-23.16 9.46Zm0-160.47q-13.82 0-23.27-9.56-9.46-9.57-9.46-23.72 0-13.81 9.35-23.26 9.35-9.46 23.16-9.46 13.82 0 23.27 9.44 9.46 9.44 9.46 23.38 0 13.95-9.35 23.57-9.35 9.61-23.16 9.61Zm0-158.3q-13.82 0-23.27-9.44-9.46-9.44-9.46-23.38 0-13.95 9.35-23.57 9.35-9.61 23.16-9.61 13.82 0 23.27 9.56 9.46 9.57 9.46 23.72 0 13.81-9.35 23.26-9.35 9.46-23.16 9.46Zm0-161.23q-13.82 0-23.27-9.35-9.46-9.35-9.46-23.16 0-13.82 9.35-23.27 9.35-9.46 23.16-9.46 13.82 0 23.27 9.35 9.46 9.35 9.46 23.16 0 13.82-9.35 23.27-9.35 9.46-23.16 9.46Zm160.92 331.69q-18.45 0-31.9-13.23-13.44-13.23-13.44-32.13 0-18.07 13.23-31.51Q382.15-446 401.05-446q18.07 0 31.51 13.26Q446-419.48 446-401.03q0 18.45-13.26 31.9-13.26 13.44-31.71 13.44Zm0-158.31q-18.45 0-31.9-13.26-13.44-13.26-13.44-31.71 0-18.45 13.23-31.9 13.23-13.44 32.13-13.44 18.07 0 31.51 13.23Q446-577.85 446-558.95q0 18.07-13.26 31.51Q419.48-514 401.03-514Zm0 306.62q-13.95 0-23.57-9.35-9.61-9.35-9.61-23.16 0-13.82 9.56-23.27 9.57-9.46 23.72-9.46 13.81 0 23.26 9.35 9.46 9.35 9.46 23.16 0 13.82-9.44 23.27-9.44 9.46-23.38 9.46Zm0-480q-13.95 0-23.57-9.35-9.61-9.35-9.61-23.16 0-13.82 9.56-23.27 9.57-9.46 23.72-9.46 13.81 0 23.26 9.35 9.46 9.35 9.46 23.16 0 13.82-9.44 23.27-9.44 9.46-23.38 9.46Zm.2 587.38q-9 0-15-5.88-6-5.89-6-14.74 0-8.84 6-14.73 6-5.88 15-5.88 8.23 0 14.23 5.88 6 5.89 6 14.73 0 8.85-6 14.74-6 5.88-14.23 5.88Zm0-718.77q-9 0-15-5.88-6-5.89-6-14.73 0-8.85 6-14.74 6-5.88 15-5.88 8.23 0 14.23 5.88 6 5.89 6 14.74 0 8.84-6 14.73-6 5.88-14.23 5.88Zm157.72 463.08q-18.07 0-31.51-13.23Q514-382.15 514-401.05q0-18.07 13.26-31.51Q540.52-446 558.97-446q18.45 0 31.9 13.26 13.44 13.26 13.44 31.71 0 18.45-13.23 31.9-13.23 13.44-32.13 13.44Zm0-158.31q-18.07 0-31.51-13.26Q514-540.52 514-558.97q0-18.45 13.26-31.9 13.26-13.44 31.71-13.44 18.45 0 31.9 13.23 13.44 13.23 13.44 32.13 0 18.07-13.23 31.51Q577.85-514 558.95-514Zm-.08 306.62q-13.81 0-23.26-9.35-9.46-9.35-9.46-23.16 0-13.82 9.44-23.27 9.44-9.46 23.38-9.46 13.95 0 23.57 9.35 9.61 9.35 9.61 23.16 0 13.82-9.56 23.27-9.57 9.46-23.72 9.46Zm0-480q-13.81 0-23.26-9.35-9.46-9.35-9.46-23.16 0-13.82 9.44-23.27 9.44-9.46 23.38-9.46 13.95 0 23.57 9.35 9.61 9.35 9.61 23.16 0 13.82-9.56 23.27-9.57 9.46-23.72 9.46ZM561.69-100q-8.23 0-14.23-5.88-6-5.89-6-14.74 0-8.84 6-14.73 6-5.88 14.23-5.88 9 0 15 5.88 6 5.89 6 14.73 0 8.85-6 14.74-6 5.88-15 5.88Zm-2.92-718.77q-8.23 0-14.23-5.88-6-5.89-6-14.73 0-8.85 6-14.74 6-5.88 14.23-5.88 9 0 15 5.88 6 5.89 6 14.74 0 8.84-6 14.73-6 5.88-15 5.88Zm161.34 611.39q-13.82 0-23.27-9.35-9.46-9.35-9.46-23.16 0-13.82 9.35-23.27 9.35-9.46 23.16-9.46 13.82 0 23.27 9.35 9.46 9.35 9.46 23.16 0 13.82-9.35 23.27-9.35 9.46-23.16 9.46Zm0-160.47q-13.82 0-23.27-9.56-9.46-9.57-9.46-23.72 0-13.81 9.35-23.26 9.35-9.46 23.16-9.46 13.82 0 23.27 9.44 9.46 9.44 9.46 23.38 0 13.95-9.35 23.57-9.35 9.61-23.16 9.61Zm0-158.3q-13.82 0-23.27-9.44-9.46-9.44-9.46-23.38 0-13.95 9.35-23.57 9.35-9.61 23.16-9.61 13.82 0 23.27 9.56 9.46 9.57 9.46 23.72 0 13.81-9.35 23.26-9.35 9.46-23.16 9.46Zm0-161.23q-13.82 0-23.27-9.35-9.46-9.35-9.46-23.16 0-13.82 9.35-23.27 9.35-9.46 23.16-9.46 13.82 0 23.27 9.35 9.46 9.35 9.46 23.16 0 13.82-9.35 23.27-9.35 9.46-23.16 9.46Zm119.66 307.15q-9 0-15-5.89-6-5.88-6-14.73 0-8.84 6-14.73 6-5.88 15-5.88 8.23 0 14.23 5.88 6 5.89 6 14.73 0 8.85-6 14.73-6 5.89-14.23 5.89Zm0-158.31q-9 0-15-5.88-6-5.89-6-14.73 0-8.85 6-14.73 6-5.89 15-5.89 8.23 0 14.23 5.89 6 5.88 6 14.73 0 8.84-6 14.73-6 5.88-14.23 5.88Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
esc_html_e( 'Inactive Blur', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[inactiveBlur][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
checked( Plugin::getSetting( 'uiComponents[inactiveBlur][feature]' ), 'on' );
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Inactive Blur blurs your site when it loses focus, such as when users switch tabs or minimize it in the background.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
      "target": "uiComponents[inactiveBlur][feature]",
      "state": "checked",
      "mode": "availability"
    }'>
      <!-- Supported Devices -->
      <div id="settingInactiveBlurDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types inactive blur feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[inactiveBlur][supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
          }'>
          <option value="smartphone" data-dp-select-option='{
            "icon": "<?php 
echo esc_html( Plugin::escapeSvg( plugins_url( 'admin/assets/media/icons/devices/smartphone.svg', Plugin::$pluginFile ), 'flex-shrink-0 size-4 fill-gray-400 -mr-0.5', true ) );
?>"}' <?php 
selected( true, in_array( 'smartphone', (array) Plugin::getSetting( 'uiComponents[inactiveBlur][supportedDevices]' ) ) );
?>>
            <?php 
esc_html_e( 'Smartphone', 'progressify' );
?>
          </option>
          <option value="tablet" data-dp-select-option='{
            "icon": "<?php 
echo esc_html( Plugin::escapeSvg( plugins_url( 'admin/assets/media/icons/devices/tablet.svg', Plugin::$pluginFile ), 'flex-shrink-0 size-4 fill-gray-400 -mr-0.5', true ) );
?>"}' <?php 
selected( true, in_array( 'tablet', (array) Plugin::getSetting( 'uiComponents[inactiveBlur][supportedDevices]' ) ) );
?>>
            <?php 
esc_html_e( 'Tablet', 'progressify' );
?>
          </option>
        </select>
      </div>
      <!-- End Supported Devices -->
    </div>
  </fieldset>
  <!-- End Inactive Blur -->
  <!-- Toast Messages -->
  <fieldset id="subsectionToastMessages" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8 <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-find-and-highlight-element="#ProPlan' : '' );
?>">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path d="M275.38-260h409.24q6.57 0 10.98-4.46 4.4-4.46 4.4-11.11 0-6.66-4.4-10.93-4.41-4.27-10.98-4.27H275.38q-6.57 0-10.98 4.46-4.4 4.46-4.4 11.11 0 6.66 4.4 10.93 4.41 4.27 10.98 4.27Zm-60 100q-23.05 0-39.22-16.16Q160-192.33 160-215.38v-529.24q0-23.05 16.16-39.22Q192.33-800 215.38-800h529.24q23.05 0 39.22 16.16Q800-767.67 800-744.62v529.24q0 23.05-16.16 39.22Q767.67-160 744.62-160H215.38Zm0-30.77h529.24q9.23 0 16.92-7.69 7.69-7.69 7.69-16.92v-529.24q0-9.23-7.69-16.92-7.69-7.69-16.92-7.69H215.38q-9.23 0-16.92 7.69-7.69 7.69-7.69 16.92v529.24q0 9.23 7.69 16.92 7.69 7.69 16.92 7.69Zm-24.61-578.46v578.46-578.46Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="-m-0.5 inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
            <?php 
esc_html_e( 'Toast Messages', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[toastMessages][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'Toast messages give brief feedback in a small popup, keeping the current activity visible and interactive. They auto-disappear after a timeout.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
        "target": "uiComponents[toastMessages][feature]",
        "state": "checked",
        "mode": "availability"
      }'>
      <!-- Supported Devices -->
      <div id="settingToastMessagesDevices">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'Supported Devices', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Select on what device types toast messages feature should be active and running.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <select name="uiComponents[toastMessages][supportedDevices]" required="true" multiple="true" data-dp-select='{
          "placeholder": "<?php 
esc_html_e( 'Select Devices', 'progressify' );
?>"
          }'>
          <?php 
?>
        </select>
      </div>
      <!-- End Supported Devices -->
    </div>
  </fieldset>
  <!-- End Toast Messages -->
  <!-- PWA Custom CSS and JS -->
  <fieldset id="subsectionPwaCustomCssAndJs" class="py-10 px-5 border-t border-gray-200 first:border-t-0 xl:grid xl:grid-cols-3 xl:gap-14 max-xl:space-y-8 [&_.CodeMirror]:w-full [&_.CodeMirror]:border [&_.CodeMirror]:border-gray-200 [&_.CodeMirror]:rounded-lg [&_.CodeMirror-scroll]:!overflow-x-hidden <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '*:pointer-events-none [&_[data-dp-tooltip]]:pointer-events-auto cursor-pointer" data-find-and-highlight-element="#ProPlan' : '' );
?>">
    <div class="xl:col-span-1">
      <div class="flex gap-x-2 sticky top-6">
        <svg class="fill-gray-400 size-9 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
          <path d="m152.15-481.23 179.08 179.08q4.39 4.38 4.65 10.61.27 6.23-4.88 11.39-5.15 5.15-11.12 5.15-5.96 0-11.11-5.15L127.15-461.77q-4.23-4.23-6.23-8.85-2-4.61-2-10.61 0-5.23 2-9.85 2-4.61 6.23-9.61L310.23-683q4.39-4.38 10.73-4.77 6.35-.38 11.5 4.77 4.39 4.38 4.39 10.73 0 6.35-4.39 10.73L152.15-481.23Zm655.7.77L628.77-660.31q-4.39-4.38-4.65-10.61-.27-6.23 4.88-10.62 5.15-5.15 11.12-5.15 5.96 0 11.11 5.15l181.62 180.85q4.23 5 6.61 9.61 2.39 4.62 2.39 9.85 0 6-2.39 10.61-2.38 4.62-6.61 8.85L649.77-278.69q-4.39 4.38-10.62 4.65-6.23.27-10.61-4.88-5.16-5.16-5.16-11.12 0-5.96 5.16-11.11l179.31-179.31Z" />
        </svg>
        <div class="grow">
          <label class="cursor-pointer flex items-center gap-x-2 text-base font-semibold text-gray-800 w-max">
            <?php 
echo ( !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? '<span class="-m-0.5 inline-flex items-center gap-1.5 pt-[3px] pb-1 px-1.5 rounded-lg text-[10px] leading-none font-medium bg-blue-600 text-white">Pro</span>' : '' );
?>
            <?php 
esc_html_e( 'PWA Custom CSS and JS', 'progressify' );
?>
            <div class="relative inline-flex">
              <input type="checkbox" name="uiComponents[pwaCustomCssAndJs][feature]" class="inline-flex relative w-[36px] h-[20px] !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-4 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php 
?>>
            </div>
          </label>
          <p class="mt-1 text-sm text-gray-500">
            <?php 
esc_html_e( 'PWA Custom CSS and JS let you apply styles and scripts only in PWA mode. These changes won\'t affect the site when viewed in a regular browser.', 'progressify' );
?>
          </p>
        </div>
      </div>
    </div>
    <div class="xl:col-span-2 ml-11 xl:m-0 space-y-8" data-dp-dependant-markup='{
        "target": "uiComponents[pwaCustomCssAndJs][feature]",
        "state": "checked",
        "mode": "availability"
      }'>
      <!-- Custom CSS -->
      <div id="settingPwaCustomCss">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'PWA Custom CSS', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Apply custom stylings (CSS) to your PWA.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <textarea name="uiComponents[pwaCustomCssAndJs][css]" id="uiComponents[pwaCustomCssAndJs][css]" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" rows="4"><?php 
?></textarea>
      </div>
      <!-- End Custom CSS -->
      <!-- Custom JS -->
      <div id="settingPwaCustomJs">
        <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
          <?php 
esc_html_e( 'PWA Custom JS', 'progressify' );
?>
          <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
            <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
              <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
            </svg>
            <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
              <?php 
esc_html_e( 'Apply custom code (JS) to your PWA.', 'progressify' );
?>
            </span>
          </button>
        </label>
        <textarea name="uiComponents[pwaCustomCssAndJs][js]" id="uiComponents[pwaCustomCssAndJs][js]" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" rows="4"><?php 
?></textarea>
      </div>
      <!-- End Custom JS -->
    </div>
  </fieldset>
  <!-- End PWA Custom CSS and JS -->
</form>