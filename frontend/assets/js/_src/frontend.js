import { isReturningVisitor, getCookie, setCookie, isPwa } from './components/utils.js';
import PushNotificationsSubscription from './components/pushNotificationsSubscription.js';

export const config = (() => {
  const jsVars = window['progressify_frontend_js_vars'] || {};
  return {
    jsVars,
  };
})();

const { settings, userData, pluginsData, pageData } = config.jsVars;

// Initialize modules on DOMContentLoaded
document.addEventListener('DOMContentLoaded', async function () {
  // Page Loader
  if (settings?.appCapabilities?.smoothPageTransitions?.feature === 'off' && settings?.uiComponents?.pageLoader?.feature === 'on' && settings?.uiComponents?.pageLoader?.supportedDevices.some((supported) => (supported === 'smartphone' && userData?.device?.isSmartphone) || (supported === 'tablet' && userData?.device?.isTablet) || (supported === 'desktop' && userData?.device?.isDesktop))) {
    const { initPageLoader } = await import('./modules/pageLoader.js');
    await initPageLoader();
  }

  // PWA-specific modules
  if (isPwa()) {
    // PWA Tracker
    const { initPwaTracker } = await import('./modules/pwaTracker.js');
    await initPwaTracker();

    
  }

  // Non-PWA-specific modules (installation)
  if (!isPwa() && settings?.installation?.prompts?.feature === 'on') {
    // Install Url
    const { initInstallUrl } = await import('./modules/installUrl.js');
    await initInstallUrl();

    // Installation Button
    const { initInstallButton } = await import('./modules/installButton.js');
    await initInstallButton();

    let shouldSkipFirstVisit = false;

    

    if (!shouldSkipFirstVisit) {
      // Installation Overlay - Banner
      if (settings?.installation?.prompts?.types?.banner?.feature === 'on' && !getCookie('pwa_banner_overlay_shown')) {
        const { initInstallOverlayBanner } = await import('./modules/installOverlayBanner.js');
        await initInstallOverlayBanner();
        setCookie(`pwa_banner_overlay_shown`, 'true', settings?.installation?.prompts?.timeout ?? 1);
      }

      
    }
  }

  // Scroll Progress Bar
  if (settings?.uiComponents?.scrollProgressBar?.feature === 'on' && settings?.uiComponents?.scrollProgressBar?.supportedDevices.some((supported) => (supported === 'smartphone' && userData?.device?.isSmartphone) || (supported === 'tablet' && userData?.device?.isTablet) || (supported === 'desktop' && userData?.device?.isDesktop))) {
    const { initScrollProgressBar } = await import('./modules/scrollProgressBar.js');
    await initScrollProgressBar();
  }

  // Inactive Blur
  if (settings?.uiComponents?.inactiveBlur?.feature === 'on' && settings?.uiComponents?.inactiveBlur?.supportedDevices.some((supported) => (supported === 'smartphone' && userData?.device?.isSmartphone) || (supported === 'tablet' && userData?.device?.isTablet))) {
    const { initInactiveBlur } = await import('./modules/inactiveBlur.js');
    await initInactiveBlur();
  }

  // Persistent Storage
  if (settings?.appCapabilities?.advancedWebCapabilities?.feature === 'on' && settings?.appCapabilities?.advancedWebCapabilities?.persistentStorage === 'on' && 'storage' in navigator && 'persist' in navigator.storage) {
    const { initPersistentStorage } = await import('./modules/persistentStorage.js');
    await initPersistentStorage();
  }

  // Push Notifications Button
  if (settings?.pushNotifications?.button?.feature === 'on' && 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window && (await PushNotificationsSubscription.getSubscriptionState()) !== 'blocked' && ((await PushNotificationsSubscription.getSubscriptionState()) !== 'subscribed' || settings?.pushNotifications?.button?.behavior === 'shown')) {
    const { initPushNotificationsButton } = await import('./modules/pushNotificationsButton.js');
    await initPushNotificationsButton();
  }

  
});
