document.addEventListener('DOMContentLoaded', function () {
  if (!window.ProgressifyUADetector || !window.ProgressifyUADetector.isSupported) return;

  const shareButtonJsVars = window['progressify_share_button_js_vars'] || {};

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

  class ProgressifyShareButton extends HTMLElement {
    constructor() {
      super();
      this.attachShadow({ mode: 'open' });
      this.styles = new Set();
      this.position = shareButtonJsVars.shareButtonPosition || 'bottom-right';
    }

    async connectedCallback() {
      this.render();
      this.handleShare();
    }

    static show() {
      let shareButton = document.querySelector('progressify-share-button');

      if (!shareButton) {
        shareButton = document.createElement('progressify-share-button');
        document.body.appendChild(shareButton);
      }

      return shareButton;
    }

    injectStyles(css) {
      this.styles.add(css);
    }

    handleShare() {
      const shareButton = this.shadowRoot.querySelector('.share-button');
      shareButton.addEventListener('click', async () => {
        try {
          await navigator.share({
            title: document.title,
            url: document.querySelector('link[rel=canonical]') ? document.querySelector('link[rel=canonical]').href : document.location.href,
          });
        } catch (error) {
          console.error(error);
        }
      });
    }

    render() {
      const themeColor = shareButtonJsVars.themeColor ?? '#000000';
      const iconColor = getContrastTextColor(themeColor);
      const positionStyles = {
        'bottom-right': document.querySelector('pwa-navigation-tab-bar') ? 'bottom: 70px; right: 20px;' : 'bottom: 20px; right: 20px;',
        'bottom-left': document.querySelector('pwa-navigation-tab-bar') ? 'bottom: 70px; left: 20px;' : 'bottom: 20px; left: 20px;',
        'top-right': 'top: 20px; right: 20px;',
        'top-left': 'top: 20px; left: 20px;',
      }[this.position];

      // Slide the tooltip toward the center of the screen so it never runs off-screen:
      // to the left for right-anchored buttons, to the right for left-anchored buttons.
      const tooltipOnLeft = this.position.endsWith('-right');
      const tooltipStyles = tooltipOnLeft ? 'right: calc(100% + 10px); left: auto; -webkit-transform: translateY(-50%) translateX(5px); -ms-transform: translateY(-50%) translateX(6px); transform: translateY(-50%) translateX(5px);' : 'left: calc(100% + 10px); right: auto; -webkit-transform: translateY(-50%) translateX(-5px); -ms-transform: translateY(-50%) translateX(-6px); transform: translateY(-50%) translateX(-5px);';
      const tooltipShownTransform = 'translateY(-50%) translateX(0)';

      this.injectStyles(`
      .share {
        position: fixed;
        ${positionStyles}
        z-index: 99999;
      }

      .share-button {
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

      .share-button:hover {
        opacity: 0.8;
      }
  
      .share-button_icon {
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

      .share-button-tooltip {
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

      .share-button:hover + .share-button-tooltip,
      .share-button:focus-visible + .share-button-tooltip {
        opacity: 1;
        visibility: visible;
        -webkit-transform: ${tooltipShownTransform};
            -ms-transform: ${tooltipShownTransform};
                transform: ${tooltipShownTransform};
      }
    `);

      const combinedStyles = Array.from(this.styles).join('\n');

      this.shadowRoot.innerHTML = `
      <style>${combinedStyles}</style>
      <div class="share">
        <div class="share-button" aria-label="${wp.i18n.__('Share', 'progressify')}">
          <span class="share-button_icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v13"/><path d="m16 6-4-4-4 4"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/></svg>
          </span>
        </div>
        <div class="share-button-tooltip" role="tooltip">${wp.i18n.__('Share', 'progressify')}</div>
      </div>
    `;
    }
  }

  if (!customElements.get('progressify-share-button')) {
    customElements.define('progressify-share-button', ProgressifyShareButton);
  }

  ProgressifyShareButton.show();
});
