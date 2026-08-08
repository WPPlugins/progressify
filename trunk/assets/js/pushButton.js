document.addEventListener('DOMContentLoaded', async function () {
  if (!window.ProgressifyUADetector || !window.ProgressifyUADetector.isSupported) return;

  const pushButtonJsVars = window['progressify_push_button_js_vars'] || {};

  const getContrastTextColor = (backgroundColor) => {
    const temp = document.createElement('div');
    temp.style.backgroundColor = backgroundColor;
    temp.style.display = 'none';
    document.body.appendChild(temp);

    const computedColor = window.getComputedStyle(temp).backgroundColor;
    document.body.removeChild(temp);

    const [r, g, b] = computedColor.match(/\d+/g).map(Number);
    const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;

    return luminance > 0.5 ? '#000000' : '#ffffff';
  };

  const PushNotificationsSubscription = window.PushNotificationsSubscription;

  if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window) || (await PushNotificationsSubscription.getSubscriptionState()) == 'blocked' || ((await PushNotificationsSubscription.getSubscriptionState()) == 'subscribed' && pushButtonJsVars.behavior == 'hidden')) {
    return;
  }

  class ProgressifyPushNotificationsButton extends HTMLElement {
    constructor() {
      super();
      this.attachShadow({ mode: 'open' });
      this.styles = new Set();
      this.position = pushButtonJsVars.position;
      this.behavior = 'shown';
      
      this.icons = {
        subscribe: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/></svg>',
        unsubscribe: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M17 17H4a1 1 0 0 1-.74-1.673C4.59 13.956 6 12.499 6 8a6 6 0 0 1 .258-1.742"/><path d="m2 2 20 20"/><path d="M8.668 3.01A6 6 0 0 1 18 8c0 2.687.77 4.653 1.707 6.05"/></svg>',
      };
    }

    async connectedCallback() {
      this.render();
      this.unsubscribe = PushNotificationsSubscription.subscribe(this.handleStateChange.bind(this));
      this.handleSubscription();
    }

    static show() {
      let pushNotificationsButton = document.querySelector('progressify-push-notifications-button');

      if (!pushNotificationsButton) {
        pushNotificationsButton = document.createElement('progressify-push-notifications-button');
        document.body.appendChild(pushNotificationsButton);
      }

      return pushNotificationsButton;
    }

    injectStyles(css) {
      this.styles.add(css);
    }

    handleStateChange(state) {
      const iconSpan = this.shadowRoot.querySelector('.push-notifications-button_icon');
      const spinner = this.shadowRoot.querySelector('.push-notifications-button_spinner');
      const pushButton = this.shadowRoot.querySelector('.push-notifications-button');
      const tooltip = this.shadowRoot.querySelector('.push-notifications-tooltip');

      switch (state) {
        case 'loading':
          iconSpan.style.display = 'none';
          spinner.style.display = 'block';
          pushButton.classList.add('-disabled');
          break;
        case 'subscribed':
          iconSpan.style.display = 'flex';
          spinner.style.display = 'none';
          pushButton.classList.remove('-disabled');
          iconSpan.innerHTML = this.icons.unsubscribe;
          tooltip.textContent = wp.i18n.__('Disable Notifications', 'progressify');
          
          break;
        case 'unsubscribed':
          iconSpan.style.display = 'flex';
          spinner.style.display = 'none';
          pushButton.classList.remove('-disabled');
          iconSpan.innerHTML = this.icons.subscribe;
          tooltip.textContent = wp.i18n.__('Enable Notifications', 'progressify');
          break;
        case 'blocked':
          iconSpan.style.display = 'flex';
          spinner.style.display = 'none';
          iconSpan.innerHTML = this.icons.subscribe;
          tooltip.textContent = wp.i18n.__('Enable Notifications', 'progressify');
          if (Notification.permission === 'denied') {
            this.remove();
          }
          break;
      }
    }

    handleSubscription() {
      const pushButton = this.shadowRoot.querySelector('.push-notifications-button');
      pushButton.addEventListener('click', async () => {
        try {
          if (PushNotificationsSubscription.currentState === 'subscribed') {
            await PushNotificationsSubscription.removeSubscription();
          } else if (PushNotificationsSubscription.currentState === 'unsubscribed') {
            await PushNotificationsSubscription.addSubscription();
          }
        } catch (error) {
          console.error(error);
        }
      });
    }

    render() {
      const themeColor = pushButtonJsVars.themeColor ?? '#000000';
      const iconColor = getContrastTextColor(themeColor);
      const positionStyles = {
        'bottom-right': document.querySelector('progressify-navigation-tab-bar') ? 'bottom: 70px; right: 20px;' : 'bottom: 20px; right: 20px;',
        'bottom-left': document.querySelector('progressify-navigation-tab-bar') ? 'bottom: 70px; left: 20px;' : 'bottom: 20px; left: 20px;',
        'top-right': 'top: 20px; right: 20px;',
        'top-left': 'top: 20px; left: 20px;',
      }[this.position];

      // Slide the tooltip toward the center of the screen so it never runs off-screen:
      // to the left for right-anchored buttons, to the right for left-anchored buttons.
      const tooltipOnLeft = this.position.endsWith('-right');
      const tooltipStyles = tooltipOnLeft ? 'right: calc(100% + 10px); left: auto; -webkit-transform: translateY(-50%) translateX(5px); -ms-transform: translateY(-50%) translateX(6px); transform: translateY(-50%) translateX(5px);' : 'left: calc(100% + 10px); right: auto; -webkit-transform: translateY(-50%) translateX(-5px); -ms-transform: translateY(-50%) translateX(-6px); transform: translateY(-50%) translateX(-5px);';
      const tooltipShownTransform = 'translateY(-50%) translateX(0)';

      this.injectStyles(`
      .push-notifications {
        position: fixed;
        ${positionStyles}
        z-index: 99999;
      }

      .push-notifications-button {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-align: center;
            -ms-flex-align: center;
                align-items: center;
        -webkit-box-pack: center;
            -ms-flex-pack: center;
                justify-content: center;
        width: 50px;
        height: 50px;
        background: ${themeColor};
        border: none;
        border-radius: 50%;
        cursor: pointer;
        -webkit-box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      }

      .push-notifications-button:hover {
        opacity: 0.95;
      }

      .push-notifications-button.-disabled {
        pointer-events: none !important;
      }
  
      .push-notifications-button_icon {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-align: center;
            -ms-flex-align: center;
                align-items: center;
        -webkit-box-pack: center;
            -ms-flex-pack: center;
                justify-content: center;
        width: 1.25rem;
        height: 1.25rem;
        color: ${iconColor};
      }

      .push-notifications-button_spinner {
        display: none;
        width: 1rem;
        height: 1rem;
        border: 2px solid ${iconColor}40;
        border-top-color: ${iconColor};
        border-radius: 50%;
        -webkit-animation: spinner 0.8s linear infinite;
                animation: spinner 0.8s linear infinite;
      }

      .push-notifications-tooltip {
        position: absolute;
        top: 50%;
        ${tooltipStyles}
        white-space: nowrap;
        background: ${themeColor};
        color: ${iconColor};
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 13px;
        line-height: 1;
        -webkit-box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        -webkit-transition: opacity 0.15s ease-out, visibility 0.15s ease-out, -webkit-transform 0.15s ease-out;
        transition: opacity 0.15s ease-out, visibility 0.15s ease-out, -webkit-transform 0.15s ease-out;
        -o-transition: opacity 0.15s ease-out, visibility 0.15s ease-out, transform 0.15s ease-out;
        transition: opacity 0.15s ease-out, visibility 0.15s ease-out, transform 0.15s ease-out;
        transition: opacity 0.15s ease-out, visibility 0.15s ease-out, transform 0.15s ease-out, -webkit-transform 0.15s ease-out;
      }

      .push-notifications-button:hover + .push-notifications-tooltip,
      .push-notifications-button:focus-visible + .push-notifications-tooltip {
        opacity: 1;
        visibility: visible;
        -webkit-transform: ${tooltipShownTransform};
            -ms-transform: ${tooltipShownTransform};
                transform: ${tooltipShownTransform};
      }

      @-webkit-keyframes spinner {
        to {
          -webkit-transform: rotate(360deg);
                  transform: rotate(360deg);
        }
      }

      @keyframes spinner {
        to {
          -webkit-transform: rotate(360deg);
                  transform: rotate(360deg);
        }
      }
    `);

      const combinedStyles = Array.from(this.styles).join('\n');

      this.shadowRoot.innerHTML = `
      <style>${combinedStyles}</style>
      <div class="push-notifications">
        <div class="push-notifications-button" aria-label="${wp.i18n.__('Enable / Disable Notifications')}">
          <span class="push-notifications-button_spinner"></span>
          <span class="push-notifications-button_icon"></span>
        </div>
        <div class="push-notifications-tooltip" role="tooltip">${wp.i18n.__('Enable Notifications', 'progressify')}</div>
      </div>
    `;
    }
  }

  if (!customElements.get('progressify-push-notifications-button')) {
    customElements.define('progressify-push-notifications-button', ProgressifyPushNotificationsButton);
  }

  ProgressifyPushNotificationsButton.show();
});
