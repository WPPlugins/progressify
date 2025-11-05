import { config } from '../admin.js';
import jQuery from '../components/utils.js';
import generateAndSendPwaAssets from '../components/pwaAssetGenerator.js';
import showToast from '../components/toast.js';
import { handleDependentMarkup } from '../components/dependentMarkup.js';

const { __ } = wp.i18n;

export function initSettings() {
  checkAndGeneratePwaAssetsIfNeeded();

  // Delay setup to avoid initial form population triggering saves
  setTimeout(() => {
    setupFormAutoSave();
  }, 1000);
}

// Debounce timer
let saveTimeout = null;

function setupFormAutoSave() {
  const form = config.daftplugAdminElm.find('form[name="settingsForm"]');

  // Prevent default form submission
  form.on('submit', function (e) {
    e.preventDefault();
  });

  // Save when input elements are changed
  form.on('change input paste', 'input, select, textarea', function (e) {
    const changedForm = jQuery(e.target).closest('form');
    triggerSaveSettings(changedForm);
  });
}

// Separate function that can be called programmatically to save settings
export function triggerSaveSettings(targetForm = null) {
  const form = targetForm || config.daftplugAdminElm.find('form[name="settingsForm"]');

  if (!form[0]) {
    console.error('No form element found!');
    return;
  }

  clearTimeout(saveTimeout);
  saveTimeout = setTimeout(() => {
    saveSettings(form);
  }, 500);
}

export async function saveSettings(form = null) {
  // This handles dynamic required fields based on other field states
  await new Promise((resolve) => setTimeout(resolve, 100));

  // Re-run dependent markup to ensure all dynamic states are current
  handleDependentMarkup();

  // Small additional delay to ensure DOM updates are complete
  await new Promise((resolve) => setTimeout(resolve, 50));

  // Validate the specific form before saving
  if (!form[0].checkValidity()) {
    form[0].reportValidity();
    return;
  }

  // Prevent multiple simultaneous saves
  if (form.attr('data-saving') === 'true') {
    return;
  }

  form.attr('data-saving', 'true');

  // Show loading toast
  const loadingToast = showToast(__('Saving...', config.jsVars.slug), __('Changes are being saved.', config.jsVars.slug), 'loading', 'top-right', false, false);

  try {
    // Prepare settings data
    const settingsData = form.daftplugSerialize();
    const parsedSettings = JSON.parse(settingsData);
    const topLevelKey = Object.keys(parsedSettings)[0];

    // Save settings to server
    const response = await fetch(wpApiSettings.root + config.jsVars.slug + '/saveSettings', {
      method: 'POST',
      headers: {
        'X-WP-Nonce': wpApiSettings.nonce,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        settings: parsedSettings,
        topLevelKey: topLevelKey,
      }),
    });

    if (!response.ok) {
      throw new Error('Network response was not ok');
    }

    const data = await response.json();

    if (data.status === 'success') {
      // Handle PWA asset generation if needed
      await handlePwaAssetGeneration(topLevelKey, parsedSettings, loadingToast);

      // Generate service worker file
      await generateServiceWorkerFile();

      // Hide loading toast and show success message
      loadingToast.css('opacity', '0');
      setTimeout(() => loadingToast.remove(), 200);

      showToast(__('Settings Saved', config.jsVars.slug), __('Changes have been saved.', config.jsVars.slug), 'success', 'top-right', true, false);
    } else {
      // Hide loading toast before throwing error
      loadingToast.css('opacity', '0');
      setTimeout(() => loadingToast.remove(), 200);
      throw new Error('Save failed');
    }
  } catch (error) {
    console.error('Save failed:', error);

    // Hide loading toast and show error message
    loadingToast.css('opacity', '0');
    setTimeout(() => loadingToast.remove(), 200);

    showToast(__('Save Failed', config.jsVars.slug), __('Changes have failed to be saved.', config.jsVars.slug), 'fail', 'top-right', true, false);
  } finally {
    form.removeAttr('data-saving');
  }
}

// Helper function to handle PWA asset generation
async function handlePwaAssetGeneration(topLevelKey, parsedSettings, loadingToast) {
  try {
    // Generate PWA assets if the PWA icon or background color is changed
    if (topLevelKey === 'webAppManifest' && (parsedSettings.webAppManifest.appIdentity.appIcon !== config.jsVars.settings.webAppManifest.appIdentity.appIcon || parsedSettings.webAppManifest.appearance.backgroundColor !== config.jsVars.settings.webAppManifest.appearance.backgroundColor)) {
      const iconUrl = config.daftplugAdminElm.find('#settingAppIcon').find('[data-attachment-holder]').attr('src');
      const backgroundColor = parsedSettings.webAppManifest.appearance.backgroundColor;

      await generateAndSendPwaAssets(iconUrl, backgroundColor);
    }
  } catch (error) {
    console.error('Failed to generate PWA assets:', error);

    // Hide loading toast and show warning
    loadingToast.css('opacity', '0');
    setTimeout(() => loadingToast.remove(), 200);

    showToast(__('Warning', config.jsVars.slug), __('Settings saved but PWA assets generation failed.', config.jsVars.slug), 'warning', 'top-right', true, false);
    throw error; // Re-throw to prevent success message
  }
}

// Helper function to generate service worker file
async function generateServiceWorkerFile() {
  await fetch(wpApiSettings.root + config.jsVars.slug + '/generateServiceWorkerFile', {
    method: 'POST',
    headers: {
      'X-WP-Nonce': wpApiSettings.nonce,
      'Content-Type': 'application/json',
    },
  });
}

export async function checkAndGeneratePwaAssetsIfNeeded() {
  const response = await fetch(wpApiSettings.root + config.jsVars.slug + '/checkPwaAssets', {
    method: 'POST',
    headers: {
      'X-WP-Nonce': wpApiSettings.nonce,
      'Content-Type': 'application/json',
    },
  });

  const data = await response.json();

  if (data.needsToGenerate) {
    try {
      // Get the PWA pwa icons, splash screens and installation QR code
      const iconUrl = config.daftplugAdminElm.find('#settingAppIcon').find('[data-attachment-holder]').attr('src');
      const backgroundColor = config.daftplugAdminElm.find('input[name="webAppManifest[appearance][backgroundColor]"]').val();
      await generateAndSendPwaAssets(iconUrl, backgroundColor);

      // Generate service worker file
      await fetch(wpApiSettings.root + config.jsVars.slug + '/generateServiceWorkerFile', {
        method: 'POST',
        headers: {
          'X-WP-Nonce': wpApiSettings.nonce,
          'Content-Type': 'application/json',
        },
      });
    } catch (error) {
      console.error('Failed to generate PWA assets:', error);
    }
  }
}
