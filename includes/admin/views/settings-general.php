<?php
use DaftPlug\Progressify\Helpers\Utils;

if (!defined('ABSPATH')) {
  exit();
}
?>
<form name="settingsForm" spellcheck="false" autocomplete="off" class="w-full flex flex-col">
  <!-- Platform Support -->
  <fieldset id="subsectionPlatformSupport" class="relative p-10 space-y-8 before:absolute before:inset-x-10 before:top-0 before:h-px before:bg-gray-200 first:before:hidden">
    <div>
      <h5 class="text-base font-semibold text-gray-800">
        <?php esc_html_e('Platform Support', 'progressify'); ?>
      </h5>
      <p class="text-sm text-gray-500">
        <?php esc_html_e('Choose which platforms the PWA and the rest of the plugin features apply to.', 'progressify'); ?>
      </p>
    </div>
    <div class="!mt-5 space-y-6">
      <div id="settingSupportAllPlatforms" class="relative bg-white border border-gray-200 rounded-xl py-2 px-3">
        <label for="supportAllPlatforms" class="cursor-pointer flex gap-x-3">
          <div class="grow">
            <h3 class="flex items-center text-sm text-gray-800 font-semibold">
              <?php esc_html_e('Support All Platforms', 'progressify'); ?>
              <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
                <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                  <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
                </svg>
                <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
                  <?php esc_html_e('The feature controls whether all platforms are supported by the PWA features. If turned off, PWA and plugin features will only apply to selected platforms.', 'progressify'); ?>
                </span>
              </button>
            </h3>
            <p class="mt-0.5 text-xs text-gray-500">
              <?php esc_html_e('Enable PWA and plugin features for all platforms.', 'progressify'); ?>
            </p>
          </div>
          <div class="flex justify-between items-center">
            <div class="relative inline-block">
              <input type="checkbox" id="supportAllPlatforms" name="supportAllPlatforms" class="relative w-11 h-6 !p-px bg-gray-100 !border-transparent !border text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-blue-600 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none checked:bg-none checked:text-blue-600 checked:border-blue-600 focus:checked:border-blue-600 before:inline-block before:!size-5 before:bg-white checked:before:bg-white checked:before:m-0 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 text-start" <?php checked(Utils::getSetting('supportAllPlatforms'), 'on'); ?>>
            </div>
          </div>
        </label>
        <div class="!mt-3 -mx-3 -mb-2 space-y-5 rounded-b-xl border-t border-gray-200 bg-gray-50 px-3 py-4" data-dp-dependant-markup='{
          "field": "supportAllPlatforms",
          "value": "off",
          "mode": "visibility"
        }'>
          <div id="settingSupportedPlatforms">
            <label class="inline-flex items-center mb-1.5 text-sm font-medium text-gray-800">
              <?php esc_html_e('Supported Platforms', 'progressify'); ?>
              <button type="button" class="group/tooltip relative cursor-help ms-1 flex" tabindex="-1" data-dp-tooltip='{"trigger": "hover", "placement": "top"}'>
                <svg class="inline-block size-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                  <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
                </svg>
                <span class="dp-tooltip-content group-data-[shown=true]/tooltip:opacity-100 group-data-[shown=true]/tooltip:visible opacity-0 transition-opacity inline-block absolute w-max invisible max-w-xs sm:max-w-lg z-[99999999999999] text-center py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded shadow-sm" role="tooltip">
                  <?php esc_html_e('Select platform types that will support plugin features.', 'progressify'); ?>
                </span>
              </button>
            </label>
            <select name="supportedPlatforms" required="true" multiple="true" data-dp-select='{
              "placeholder": "<?php esc_html_e('Select Supported Platforms', 'progressify'); ?>"
            }'>
              <option value="mobile-browsers" data-dp-select-option='{
                "icon": "<svg class=\"flex-shrink-0 size-4 text-gray-500 -mr-0.5\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect width=\"14\" height=\"20\" x=\"5\" y=\"2\" rx=\"2\" ry=\"2\"/><path d=\"M12 18h.01\"/></svg>"}' <?php selected(true, in_array('mobile-browsers', (array) Utils::getSetting('supportedPlatforms'))); ?>>
                <?php esc_html_e('Mobile Browsers', 'progressify'); ?>
              </option>
              <option value="desktop-browsers" data-dp-select-option='{
                "icon": "<svg class=\"flex-shrink-0 size-4 text-gray-500 -mr-0.5\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect width=\"18\" height=\"12\" x=\"3\" y=\"4\" rx=\"2\" ry=\"2\"/><line x1=\"2\" x2=\"22\" y1=\"20\" y2=\"20\"/></svg>"}' <?php selected(true, in_array('desktop-browsers', (array) Utils::getSetting('supportedPlatforms'))); ?>>
                <?php esc_html_e('Desktop Browsers', 'progressify'); ?>
              </option>
              <option value="installed-pwas" data-dp-select-option='{
                "icon": "<svg class=\"flex-shrink-0 size-4 text-gray-500 -mr-0.5\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M12 15V3\"/><path d=\"M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4\"/><path d=\"m7 10 5 5 5-5\"/></svg>"}' <?php selected(true, in_array('installed-pwas', (array) Utils::getSetting('supportedPlatforms'))); ?>>
                <?php esc_html_e('Installed PWAs', 'progressify'); ?>
              </option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </fieldset>
</form>