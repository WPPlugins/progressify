import { driver } from 'driver.js';

const $daftplugAdmin = document.getElementById('daftplugAdmin');
const jsVars = window[`progressify_admin_js_vars`] || {};

// Deliberately shared between the free and the Pro version: someone who already
// walked through the tour on the free version should not be shown it again
// after upgrading.
const STORAGE_KEY = 'progressify_tour_completed_v1';

class TourManager {
  constructor() {
    this.tour = null;
  }

  init() {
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

  // The upgrade call to action the last free step points at is the one in the
  // admin menu below Settings — the Freemius pricing item, restyled into a
  // button by Admin\UI. With a folded or hidden admin menu it cannot be
  // highlighted, so fall back to the header button.
  getUpgradeElement() {
    const menuItem = document.querySelector('#toplevel_page_progressify .fs-submenu-item.pricing');
    const candidates = [menuItem ? menuItem.closest('a') || menuItem : null, $daftplugAdmin.querySelector('#upgradeToProButton')];

    return candidates.find((element) => this.isVisible(element)) || null;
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
    ];

    // Free version only: the Pro version has nothing to upgrade to, so there
    // the tour simply ends on the Settings step.
    if (!jsVars.hasActivePro) {
      const upgradeElement = this.getUpgradeElement();

      if (upgradeElement) {
        const isMenuItem = !!upgradeElement.closest('#toplevel_page_progressify');

        steps.push({
          element: upgradeElement,
          popover: {
            title: wp.i18n.__('Ready for more?', 'progressify'),
            description: wp.i18n.__('Pro adds native Android and iOS app packages, detailed user analytics, notification automations and every advanced setting, plus our other Pro plugins at no extra cost.', 'progressify'),
            side: isMenuItem ? 'right' : 'bottom',
            align: isMenuItem ? 'start' : 'end',
          },
        });
      }
    }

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
      // A no-op instead of the default 'close': clicking the dimmed backdrop
      // must not dismiss the tour, since that is easy to do by accident. It
      // ends on the popover's own close button or on the last step. Note this
      // has to stay a function — 'allowClose: false' would also drop that
      // close button and the Escape key.
      overlayClickBehavior: () => {},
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
