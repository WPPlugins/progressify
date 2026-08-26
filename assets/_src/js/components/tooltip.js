const $daftplugAdmin = jQuery('#daftplugAdmin');

/**
 * How far the bubble sits from the trigger, and how close it may get to the
 * edge of the viewport before it is pushed back.
 */
const OFFSET = 8;
const MARGIN = 8;

export function initTooltip() {
  // Initial setup for existing elements
  setupTooltips();

  // Setup MutationObserver for dynamically added elements
  const observer = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
      if (mutation.addedNodes && mutation.addedNodes.length > 0) {
        mutation.addedNodes.forEach((node) => {
          if (node.nodeType === 1) {
            // Only process Element nodes
            const $element = jQuery(node);
            if ($element.is('[data-dp-tooltip]') || $element.find('[data-dp-tooltip]').length > 0) {
              setupTooltips($element);
            }
          }
        });
      }
    });
  });

  // Make sure element exists and is a Node before observing
  if ($daftplugAdmin && $daftplugAdmin[0] instanceof Node) {
    observer.observe($daftplugAdmin[0], { childList: true, subtree: true });
  }

  bindReposition();
}

function setupTooltips(container = $daftplugAdmin) {
  const tooltips = container.is('[data-dp-tooltip]') ? container : container.find('[data-dp-tooltip]');

  tooltips.each(function () {
    const self = jQuery(this);

    // Skip if already initialized
    if (self.data('tooltip-initialized')) {
      return;
    }

    const content = self.find('.dp-tooltip-content');
    let tooltipConfig = {};

    try {
      tooltipConfig = JSON.parse(self.attr('data-dp-tooltip')) || {};
    } catch (error) {
      tooltipConfig = {};
    }

    const trigger = tooltipConfig.trigger || 'hover';

    self.data('tooltip-placement', tooltipConfig.placement || 'top');

    // Fixed, not absolute. An absolutely positioned bubble is laid out inside
    // whatever scroll container it happens to sit in, so a wide tooltip in a
    // narrow modal made the modal itself scroll sideways. Fixed positioning
    // takes it out of that box entirely and lets it be clamped to the viewport.
    content.css({ position: 'fixed', top: 0, left: 0, margin: 0 });

    const showTooltip = () => {
      self.attr('data-shown', true);
      position(self, content);
    };

    const hideTooltip = () => {
      self.attr('data-shown', false);
    };

    if (trigger === 'hover') {
      self.on('mouseenter focusin', showTooltip);
      self.on('mouseleave focusout', hideTooltip);
    } else if (trigger === 'click') {
      self.on('click', (event) => {
        event.stopPropagation();
        if (self.attr('data-shown') === 'true') {
          hideTooltip();
        } else {
          hideAllTooltips();
          showTooltip();
        }
      });

      jQuery(document).on('click', function (event) {
        if (!self.is(event.target) && self.has(event.target).length === 0) {
          hideTooltip();
        }
      });
    }

    // Mark as initialized
    self.data('tooltip-initialized', true);
  });
}

/**
 * Place the bubble against the trigger, then pull it back inside the viewport.
 *
 * The bubble is measured rather than assumed: it is `visibility: hidden` until
 * shown, which still reserves layout, so its real size is readable here.
 */
function position($trigger, $content) {
  const triggerEl = $trigger[0];
  const contentEl = $content[0];

  if (!triggerEl || !contentEl) {
    return;
  }

  const placement = $trigger.data('tooltip-placement') || 'top';
  const anchor = triggerEl.getBoundingClientRect();

  // Let the max-w-* classes decide the width, and only override them when even
  // that does not fit the viewport — capping unconditionally would quietly
  // throw away the sm:max-w-lg the markup asks for.
  contentEl.style.maxWidth = '';

  let box = contentEl.getBoundingClientRect();
  const available = Math.max(120, window.innerWidth - 2 * MARGIN);

  if (box.width > available) {
    contentEl.style.maxWidth = `${available}px`;
    box = contentEl.getBoundingClientRect();
  }

  let top;
  let left;

  switch (placement) {
    case 'bottom':
      top = anchor.bottom + OFFSET;
      left = anchor.left + anchor.width / 2 - box.width / 2;
      break;
    case 'left':
      top = anchor.top + anchor.height / 2 - box.height / 2;
      left = anchor.left - box.width - OFFSET;
      break;
    case 'right':
      top = anchor.top + anchor.height / 2 - box.height / 2;
      left = anchor.right + OFFSET;
      break;
    default:
      top = anchor.top - box.height - OFFSET;
      left = anchor.left + anchor.width / 2 - box.width / 2;
  }

  // Flip a top-placed tooltip below the trigger when there is no room above,
  // rather than letting it sit half off the top of the screen.
  if ('top' === placement && top < MARGIN) {
    top = anchor.bottom + OFFSET;
  } else if ('bottom' === placement && top + box.height > window.innerHeight - MARGIN) {
    top = anchor.top - box.height - OFFSET;
  }

  left = Math.min(Math.max(left, MARGIN), window.innerWidth - box.width - MARGIN);
  top = Math.min(Math.max(top, MARGIN), window.innerHeight - box.height - MARGIN);

  contentEl.style.top = `${Math.round(top)}px`;
  contentEl.style.left = `${Math.round(left)}px`;
}

/**
 * A fixed bubble does not travel with its trigger, so anything that moves the
 * trigger has to move the bubble too. Capture phase because scroll does not
 * bubble — without it, scrolling inside a modal would leave the tooltip behind.
 */
function bindReposition() {
  const reposition = () => {
    $daftplugAdmin.find('[data-dp-tooltip][data-shown="true"]').each(function () {
      const self = jQuery(this);
      position(self, self.find('.dp-tooltip-content'));
    });
  };

  window.addEventListener('scroll', reposition, { passive: true, capture: true });
  window.addEventListener('resize', reposition, { passive: true });
}

function hideAllTooltips() {
  $daftplugAdmin.find('[data-dp-tooltip]').each(function () {
    const self = jQuery(this);
    self.attr('data-shown', false);
  });
}
