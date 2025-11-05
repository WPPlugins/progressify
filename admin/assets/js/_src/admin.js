export const config = (() => {
  const daftplugAdminElm = jQuery('#daftplugAdmin');
  const jsVars = window['progressify_admin_js_vars'] || {};

  return {
    daftplugAdminElm,
    jsVars,
  };
})();

// Navigation function
import { navigateToPage, findAndHighlightElement } from './components/utils.js';

// Components
import { initCopyMarkup } from './components/copyMarkup.js';
import { initDependentMarkup } from './components/dependentMarkup.js';
import { initSelect } from './components/select.js';
import { initCopy } from './components/copy.js';
import { initInputValidation } from './components/inputValidation.js';
import { initTooltip } from './components/tooltip.js';
import { initOverlay } from './components/overlay.js';
import { initDropdown } from './components/dropdown.js';
import { initPagePathInput } from './components/pagePathInput.js';
// Modules
import { initSettings } from './modules/settings.js';
import { initSearch } from './modules/search.js';
import { initPwaUsersData } from './modules/pwaUsersData.js';
import { initPwaScoreData } from './modules/pwaScoreData.js';
import { initAppIconUpload } from './modules/appIconUpload.js';
import { initCustomCssJsEditor } from './modules/customCssJsEditor.js';
import { initPushSubscribers } from './modules/pushSubscribers.js';
import { initModalPushNotifications } from './modules/modalPushNotifications.js';
import { initChangelog } from './modules/changelog.js';
import { initUpgradeToPro } from './modules/upgradeToPro.js';


// Track which modules have been initialized
const initializedModules = new Set();

// Core modules that should always be initialized
const coreModules = [
  { init: initTooltip, name: 'tooltip' },
  { init: initOverlay, name: 'overlay' },
  { init: initInputValidation, name: 'inputValidation' },
  { init: initDropdown, name: 'dropdown' },
  { init: initSelect, name: 'select' },
  { init: initPagePathInput, name: 'pagePathInput' },
];

// Common modules that should be loaded on all pages
const commonModules = [
  { init: initSearch, name: 'search' },
  { init: initSettings, name: 'settings' },
  { init: initCopy, name: 'copy' },
  { init: initCopyMarkup, name: 'copyMarkup' },
  { init: initDependentMarkup, name: 'dependentMarkup' },
];

// Hash-based module mapping
const moduleMap = {
  '#/dashboard': [
    { init: initPwaUsersData, name: 'pwaUsersData' },
    { init: initPwaScoreData, name: 'pwaScoreData' },
  ],
  '#/webAppManifest': [
    { init: initAppIconUpload, name: 'appIconUpload' },
    
  ],
  '#/pushNotifications': [
    
    { init: initPushSubscribers, name: 'pushSubscribers' },
    { init: initModalPushNotifications, name: 'modalPushNotifications' },
  ],
  '#/uiComponents': [{ init: initCustomCssJsEditor, name: 'customCssJsEditor' }],
  '#/changelog': [{ init: initChangelog, name: 'changelog' }],
  '#/upgradeToPro': [{ init: initUpgradeToPro, name: 'upgradeToPro' }],
  
};

const initializeNavigation = () => {
  if (location.hash) {
    const hashValue = location.hash.replace(/#|\//g, '');
    const [pageId, subPageId] = hashValue.split('-');
    return navigateToPage(pageId, subPageId);
  } else {
    return navigateToPage('dashboard');
  }
};

// Initialize modules in the desired order
const initializeModules = () => {
  const normalizeHash = (hash) => {
    if (!hash || hash === '#/' || hash === '#') return '#/dashboard';
    return hash.replace(/\/$/, '');
  };

  // Get current hash after possible update
  const currentHash = normalizeHash(window.location.hash);

  // Initialize common modules
  commonModules.forEach((module) => {
    if (!initializedModules.has(module.name)) {
      module.init();
      initializedModules.add(module.name);
    }
  });

  // Initialize core modules
  coreModules.forEach((module) => {
    if (!initializedModules.has(module.name)) {
      module.init();
      initializedModules.add(module.name);
    }
  });

  // Initialize hash-specific modules
  Object.entries(moduleMap).forEach(([hash, modules]) => {
    if (currentHash.startsWith(hash)) {
      modules.forEach((module) => {
        if (!initializedModules.has(module.name)) {
          module.init();
          initializedModules.add(module.name);
        }
      });
    }
  });
};

const initializeLoaderRemoving = () => {
  document.querySelector('#daftplugAdminWrapper').classList.remove('-daftplugLoading');
};

const initializeMenuFolding = () => {
  const wpAdminMenu = document.querySelector('#adminmenumain');
  if (wpAdminMenu) {
    wpAdminMenu.addEventListener('mouseenter', () => {
      document.body.classList.remove('folded');
    });
    wpAdminMenu.addEventListener('mouseleave', () => {
      document.body.classList.add('folded');
    });
  }
};

if (config.daftplugAdminElm.length) {
  window.addEventListener('DOMContentLoaded', () => {
    initializeNavigation().then(() => {
      initializeModules();
      initializeLoaderRemoving();
      initializeMenuFolding();
    });
  });

  window.addEventListener('hashchange', () => {
    initializeNavigation().then(() => {
      initializeModules();
    });
  });

  config.daftplugAdminElm.on('click', '[data-find-and-highlight-element]', function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();
    const target = jQuery(this).data('find-and-highlight-element');
    if (target) {
      findAndHighlightElement(target);
    }
  });
}
