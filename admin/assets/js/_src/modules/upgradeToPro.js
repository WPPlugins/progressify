import { config } from '../admin.js';

export function initUpgradeToPro() {
  config.daftplugAdminElm.find('#proSites').on('change', doProPriceCalculation);
  config.daftplugAdminElm.find('#upgradeToProBtn').on('click', handleCheckout);
}

function doProPriceCalculation(e) {
  const proSitesSelect = config.daftplugAdminElm.find('#proSites');
  const proSitesAmount = proSitesSelect.val();
  const proSitesPrice = config.daftplugAdminElm.find('#proSitesPrice');
  const proSitesOriginalPrice = config.daftplugAdminElm.find('#proSitesOriginalPrice');

  switch (proSitesAmount) {
    case '1':
      proSitesPrice.text('2');
      proSitesOriginalPrice.text('4');
      break;
    case '3':
      proSitesPrice.text('5');
      proSitesOriginalPrice.text('9');
      break;
    case '10':
      proSitesPrice.text('6');
      proSitesOriginalPrice.text('11');
      break;
    case '50':
      proSitesPrice.text('14');
      proSitesOriginalPrice.text('24');
      break;
    case '100':
      proSitesPrice.text('19');
      proSitesOriginalPrice.text('33');
      break;
    case '500':
      proSitesPrice.text('29');
      proSitesOriginalPrice.text('49');
      break;
    default:
      proSitesPrice.text('2');
      proSitesOriginalPrice.text('4');
      break;
  }
}

function handleCheckout(e) {
  e.preventDefault();
  new FS.Checkout({
    product_id: '20420',
    plan_id: '33934',
    public_key: 'pk_fe5ea0f481c10a8938d37ffed52b9',
    licenses: config.daftplugAdminElm.find('#proSites').val(),
    title: 'DaftPlug Pro Plugins',
    image: config.jsVars.pluginDirUrl + 'admin/assets/media/icons/daftplug.png',
    is_bundle_collapsed: false,
    show_refund_badge: true,
    multisite_discount: true,
  }).open();
}
