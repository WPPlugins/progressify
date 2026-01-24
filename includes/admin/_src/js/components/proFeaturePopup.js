const $daftplugAdmin = jQuery('#daftplugAdmin');
const jsVars = window[`progressify_admin_js_vars`] || {};

export function initProFeaturePopup() {
  const $daftplugAdminWrapper = $daftplugAdmin.find('#daftplugAdminWrapper');

  $daftplugAdminWrapper.append(`
    <div id="pro-feature-popup" class="group pointer-events-none fixed inset-0 z-[99999] hidden items-center justify-center bg-gray-900/30 p-5 opacity-0 backdrop-blur-sm transition duration-300 data-[open=true]:pointer-events-auto data-[open=true]:flex data-[open=true]:opacity-100">
      <div id="pro-feature-popup-card" class="pointer-events-auto relative max-w-xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-7">
        <h3 class="block text-center text-xl font-semibold text-gray-800 sm:text-2xl">${wp.i18n.__('Advanced Feature', 'progressify')}</h3>
        <p class="mx-auto mt-1.5 max-w-sm text-center text-sm text-gray-600">${wp.i18n.__('This feature is only available in the Pro version', 'progressify')}</p>
        <div class="mt-5 flex items-center justify-center text-center">
          <a class="focus:outline-hidden inline-flex items-center gap-x-2 rounded-lg border border-transparent bg-blue-600 px-6 sm:px-8 py-3 text-sm font-medium text-white hover:bg-blue-700 focus:bg-blue-700 disabled:pointer-events-none disabled:opacity-50" href="${jsVars.pricingUrl}" target="_blank" rel="noopener noreferrer">
            <svg class="shrink-0 size-4 hidden sm:block" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
            </svg>
            <span class="hidden sm:block">${wp.i18n.__('Upgrade and Unlock All Pro 🚀 Features', 'progressify')}</span>
            <span class="block sm:hidden">${wp.i18n.__('Upgrade to Pro 🚀', 'progressify')}</span>
          </a>
        </div>
        <div class="mt-8 divide-y divide-gray-200 sm:mt-10">
          <div class="flex gap-x-4 sm:gap-x-5 py-5 first:pt-0 last:pb-0">
            <svg class="mt-1 size:6 sm:size-7 shrink-0 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
              <circle cx="12" cy="12" r="3" />
            </svg>
            <div class="grow">
              <h3 class="text-sm sm:text-base font-semibold text-gray-800">${wp.i18n.__('Unlock All Features', 'progressify')}</h3>
              <p class="text-xs sm:text-sm text-gray-500">${wp.i18n.__('Unlock and gain full access to every feature, setting, and customization option without limitations.', 'progressify')}</p>
            </div>
          </div>
          <div class="flex gap-x-4 sm:gap-x-5 py-5 first:pt-0 last:pb-0">
            <svg class="mt-1 size:6 sm:size-7 shrink-0 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M19.414 14.414C21 12.828 22 11.5 22 9.5a5.5 5.5 0 0 0-9.591-3.676.6.6 0 0 1-.818.001A5.5 5.5 0 0 0 2 9.5c0 2.3 1.5 4 3 5.5l5.535 5.362a2 2 0 0 0 2.879.052 2.12 2.12 0 0 0-.004-3 2.124 2.124 0 1 0 3-3 2.124 2.124 0 0 0 3.004 0 2 2 0 0 0 0-2.828l-1.881-1.882a2.41 2.41 0 0 0-3.409 0l-1.71 1.71a2 2 0 0 1-2.828 0 2 2 0 0 1 0-2.828l2.823-2.762" />
              <circle cx="12" cy="12" r="3" />
            </svg>
            <div class="grow">
              <h3 class="text-sm sm:text-base font-semibold text-gray-800">${wp.i18n.__('Get Dedicated Support', 'progressify')}</h3>
              <p class="text-xs sm:text-sm text-gray-500">${wp.i18n.__('Get support from friendly, top-tier professionals ready to answer your questions and provide hands-on assistance.', 'progressify')}</p>
            </div>
          </div>
          <div class="flex gap-x-4 sm:gap-x-5 py-5 first:pt-0 last:pb-0">
            <svg class="mt-1 size:6 sm:size-7 shrink-0 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22v-5" />
              <path d="M15 8V2" />
              <path d="M17 8a1 1 0 0 1 1 1v4a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1z" />
              <path d="M9 8V2" />
            </svg>
            <div class="grow">
              <h3 class="text-sm sm:text-base font-semibold text-gray-800">${wp.i18n.__('Free Pro Plugins', 'progressify')}</h3>
              <p class="text-xs sm:text-sm text-gray-500">${wp.i18n.__('The Pro plan includes access to all existing and future Pro plugins developed by DaftPlug at no additional cost.', 'progressify')}</p>
            </div>
          </div>
        </div>
        <button type="button" class="focus:outline-hidden absolute right-2.5 top-2.5 inline-flex size-7 items-center justify-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:bg-gray-200 disabled:pointer-events-none disabled:opacity-50 sm:size-8" id="pro-feature-popup-close">
          <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
    </div>
  `);

  const $proFeaturePopup = $daftplugAdminWrapper.find('#pro-feature-popup');

  const openPopup = () => {
    $proFeaturePopup.removeClass('hidden');

    // Next frame so the browser can apply `display` before we transition opacity.
    requestAnimationFrame(() => {
      $proFeaturePopup.attr('data-open', 'true');
    });
  };

  const closePopup = () => {
    $proFeaturePopup.removeAttr('data-open');
    $proFeaturePopup.addClass('hidden');
  };

  $daftplugAdminWrapper.on('click', '[data-needs-active-pro]', function (e) {
    e.preventDefault();
    e.stopPropagation();
    openPopup();
  });

  // Close when clicking anywhere on the overlay EXCEPT inside the card.
  // Close button should still close even though it's inside the card.
  $proFeaturePopup.on('click', function (e) {
    const $target = jQuery(e.target);
    const clickedInsideCard = $target.closest('#pro-feature-popup-card').length > 0;
    const clickedCloseButton = $target.is('#pro-feature-popup-close') || $target.closest('#pro-feature-popup-close').length > 0;

    if (clickedInsideCard && !clickedCloseButton) {
      return;
    }

    closePopup();
  });
}
