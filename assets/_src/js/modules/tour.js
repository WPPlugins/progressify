import { driver } from 'driver.js';

const $daftplugAdmin = document.getElementById('daftplugAdmin');
const jsVars = window[`progressify_admin_js_vars`] || {};

const STORAGE_KEY = 'progressify_tour_completed_v1';

class TourManager {
  constructor() {
    this.tour = null;
  }

  init() {
    // The intro tour is a free-version onboarding aid only.
    if (jsVars.hasActivePro) {
      return;
    }

    if (this.hasSeenTour()) {
      return;
    }

    // Give the overview cards time to swap their skeletons for real data so the
    // highlighted areas are measured at their final size.
    window.setTimeout(() => this.start(), 1200);
  }

  hasSeenTour() {
    try {
      return window.localStorage.getItem(STORAGE_KEY) === 'true';
    } catch (e) {
      // Private mode or blocked storage: never nag, just skip the tour.
      return true;
    }
  }

  markTourAsSeen() {
    try {
      window.localStorage.setItem(STORAGE_KEY, 'true');
    } catch (e) {}
  }

  isVisible(element) {
    return !!element && element.getClientRects().length > 0;
  }

  getSteps() {
    const steps = [
      {
        element: $daftplugAdmin.querySelector('#pwaActiveUsers'),
        popover: {
          title: wp.i18n.__('Your active PWA users', 'progressify'),
          description: wp.i18n.__('The number of visitors who installed your site as an app and keep using it that way. The chart next to it shows how installs are trending, so you can tell whether your install prompts are working.', 'progressify'),
          side: 'bottom',
          align: 'start',
        },
      },
      {
        element: $daftplugAdmin.querySelector('#pwaScorecard'),
        popover: {
          title: wp.i18n.__('Your PWA scorecard', 'progressify'),
          description: wp.i18n.__('A health check of your setup: app name, icon, manifest and service worker. Work your way up to an excellent score and your site will behave like a real app on every device.', 'progressify'),
          side: 'bottom',
          align: 'end',
        },
      },
      {
        element: $daftplugAdmin.querySelector('#pushNotificationsSubscribers'),
        popover: {
          title: wp.i18n.__('Your push subscribers', 'progressify'),
          description: wp.i18n.__('Everyone who opted in to push notifications shows up here, with their country, system and browser. Once you have subscribers, the button above the table sends a notification to all of them.', 'progressify'),
          side: 'top',
          align: 'start',
        },
      },
      {
        element: document.querySelector('#toplevel_page_progressify a[href*="page=progressify-settings"]'),
        popover: {
          title: wp.i18n.__('Where everything is configured', 'progressify'),
          description: wp.i18n.__('The Settings page holds all of it: your web app manifest, install prompts, offline usage, push notifications, UI components and app capabilities.', 'progressify'),
          side: 'right',
          align: 'start',
        },
      },
      {
        element: $daftplugAdmin.querySelector('#upgradeToProButton'),
        popover: {
          title: wp.i18n.__('Ready for more?', 'progressify'),
          description: wp.i18n.__('Pro adds native Android and iOS app packages, detailed user analytics, notification automations and every advanced setting, plus our other Pro plugins at no extra cost.', 'progressify'),
          side: 'bottom',
          align: 'end',
        },
      },
    ];

    // A step whose target is missing or hidden (a collapsed admin menu, for
    // instance) would highlight nothing, so drop it instead.
    return steps.filter((step) => this.isVisible(step.element));
  }

  start() {
    const steps = this.getSteps();

    if (!steps.length) {
      return;
    }

    // Mark it seen as soon as it opens: the tour is meant to run exactly once,
    // whether the user walks through it or closes it right away.
    this.markTourAsSeen();

    this.tour = driver({
      steps: steps,
      showProgress: true,
      progressText: wp.i18n.__('{{current}} of {{total}}', 'progressify'),
      nextBtnText: wp.i18n.__('Next', 'progressify'),
      prevBtnText: wp.i18n.__('Back', 'progressify'),
      doneBtnText: wp.i18n.__('Got it', 'progressify'),
      overlayColor: '#111827',
      overlayOpacity: 0.7,
      stagePadding: 6,
      stageRadius: 12,
      popoverClass: 'progressify-tour',
      disableActiveInteraction: true,
      onDestroyed: () => this.markTourAsSeen(),
    });

    this.tour.drive();
  }
}

export function initTour() {
  const manager = new TourManager();

  // Exposed so the tour can be replayed from the console for support cases.
  window.progressifyStartTour = () => manager.start();

  manager.init();
}
