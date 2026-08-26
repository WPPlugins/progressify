const $daftplugAdmin = jQuery('#daftplugAdmin');
const jsVars = window[`progressify_admin_js_vars`] || {};

// Only the free build ever offers a trial. PHP decides (Utils::canOfferTrial),
// so an expired trial and an expired licence both land on the paid variant.
const trialAvailable = !!jsVars.trialAvailable;

export function initFreemiusCheckout() {
  const $daftplugAdminWrapper = $daftplugAdmin.find('#daftplugAdminWrapper');

  const check = (text) => `
    <div class="flex items-center gap-2">
      <span class="inline-flex items-center justify-center size-5 rounded-full bg-emerald-600 text-white shrink-0">
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none">
          <path d="M5 12l5 5 9-11" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </span>
      <span class="text-sm font-medium text-gray-950">${text}</span>
    </div>
  `;

  // What Pro unlocks, shared by both variants; each then adds its own terms.
  const features = [
    "All Pro features and options unlocked",
    "Native Android and iOS app packages",
    "Push notification automations and user analytics",
    "Advanced PWA capabilities and every advanced setting",
  ];

  // Trial terms must match the Freemius config: 14 days, is_require_payment
  // true. A card IS collected up front, so this cannot claim otherwise — it is
  // a billing term, not marketing copy.
  const copy = trialAvailable
    ? {
        eyebrow: 'Free Trial',
        heading: 'Try Progressify <span class="proGlow">Pro</span> Free',
        points: [...features, 'Card required — nothing charged for 14 days', "You'll receive a reminder before your trial ends"],
        cta: 'Start 14-Day Free Trial',
      }
    : {
        eyebrow: 'Upgrade',
        heading: 'Upgrade to Progressify <span class="proGlow">Pro</span>',
        points: [...features, 'One year of updates and priority support', '14-day money-back guarantee'],
        cta: 'Upgrade to Pro',
      };

  $daftplugAdminWrapper.append(`
    <div id="pro-feature-popup" class="group hidden pointer-events-none fixed inset-0 z-[100000] items-center justify-center bg-gray-900/70 p-5 opacity-0 backdrop-blur-sm transition duration-300 data-[open=true]:pointer-events-auto data-[open=true]:flex data-[open=true]:opacity-100">
      <div id="pro-feature-popup-card" class="pointer-events-auto relative w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex items-center gap-3 mb-5 pr-10">
          <img class="shrink-0 size-12 lg:size-14" src="${jsVars.pluginDirUrl}assets/media/icons/logo.png" />
          <div class="inline-flex flex-col justify-center">
            <span class="inline-block uppercase text-[10px] tracking-wider px-1.5 py-0.5 rounded-md bg-blue-50 text-blue-700 w-max">${copy.eyebrow}</span>
            <h2 class="text-xl lg:text-2xl font-semibold !leading-none mt-1">${copy.heading}</h2>
          </div>
        </div>
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-5 space-y-4">
          ${copy.points.map(check).join('')}
        </div>
        <button type="button" id="checkoutButton" class="text-base block w-full text-center px-5 py-3.5 rounded-xl bg-blue-600 text-white font-medium cursor-pointer hover:bg-blue-700">
          ${copy.cta}
        </button>
        <div class="mt-4 pt-3 border-t border-gray-200 text-center">
          <a href="https://daftplug.com/pricing/" class="inline-flex items-center gap-1.5 text-xs text-gray-600 hover:text-gray-950" target="_blank">
            Or become a member and get all our Pro plugins
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="M14 4h6v6m0-6l-10 10M5 5v14h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
          </a>
        </div>
        <button type="button" class="focus:outline-hidden cursor-pointer absolute right-2.5 top-2.5 inline-flex size-7 items-center justify-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:bg-gray-200 disabled:pointer-events-none disabled:opacity-50 sm:size-8" id="pro-feature-popup-close">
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

  // Auto-open on either entry point; PHP picks which one the CTAs link to.
  const params = new URLSearchParams(window.location.search);
  if (params.get('tryProFree') === 'true' || params.get('upgradeToPro') === 'true') {
    openPopup();
  }

  // Checkout Button Click Handler
  const checkoutButton = $proFeaturePopup.find('#checkoutButton');
  checkoutButton.on('click', function (e) {
    e.preventDefault();

    const options = {
      product_id: '20230',
      plan_id: '33570',
      public_key: 'pk_6c0d9aafb11da469a764079f2bce8',
      licenses: 1,
      image: jsVars.pluginDirUrl + 'assets/media/icons/logo.png',
      disable_licenses_selector: true,
      hide_coupon: true,
      hide_licenses: true,
      hide_license_key: true,
      show_refund_badge: true,
    };

    // Omitting `trial` entirely is what makes this a straight paid checkout.
    if (trialAvailable) {
      options.trial = 'paid';
    }

    new FS.Checkout(options).open();
  });
}
