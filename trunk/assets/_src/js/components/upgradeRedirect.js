const $daftplugAdmin = jQuery('#daftplugAdmin');
const jsVars = window[`progressify_admin_js_vars`] || {};

export function initUpgradeRedirect() {
  const $daftplugAdminWrapper = $daftplugAdmin.find('#daftplugAdminWrapper');
  $daftplugAdminWrapper.on('click', '[data-needs-active-pro]', function (e) {
    e.preventDefault();
    e.stopPropagation();
    window.open(jsVars.upgradeUrl, '_blank', 'noopener noreferrer');
  });
}
