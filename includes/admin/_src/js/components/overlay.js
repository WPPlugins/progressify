const $daftplugAdmin = jQuery('#daftplugAdmin');
const overlayStack = []; // Track open overlays in order (stack)

export function initOverlay() {
  $daftplugAdmin.find('[data-dp-overlay]').each(function () {
    const self = jQuery(this);
    const target = self.attr('data-dp-overlay');
    const triggerElement = jQuery('[data-dp-open-overlay="' + target + '"]');
    const closeElement = jQuery('[data-dp-close-overlay="' + target + '"]');

    const updateOverlayZIndex = () => {
      // Update z-index for all open overlays based on their position in the stack
      overlayStack.forEach((overlayId, index) => {
        const overlay = jQuery(`[data-dp-overlay="${overlayId}"]`);
        const zIndex = 100 + index * 10;
        overlay.css('z-index', zIndex);
      });

      // Update backdrop z-index to be just below the topmost overlay
      if (overlayStack.length > 0) {
        const backdropZIndex = 100 + (overlayStack.length - 1) * 10 - 1;
        jQuery('#dp-overlay-backdrop').css('z-index', backdropZIndex);
      }
    };

    const showOverlay = () => {
      self.attr('data-open', true);

      // Add this overlay to the stack
      overlayStack.push(target);

      // Create backdrop if it doesn't exist
      if ($daftplugAdmin.find('#dp-overlay-backdrop').length === 0) {
        $daftplugAdmin.append(`
          <div id="dp-overlay-backdrop" class="transition duration-300 fixed inset-0 bg-gray-900 bg-opacity-30 backdrop-blur-sm"></div>  
        `);

        // Backdrop click closes only the topmost overlay
        jQuery('#dp-overlay-backdrop').on('click', function () {
          closeTopmostOverlay();
        });
      }

      updateOverlayZIndex();
    };

    const hideOverlay = () => {
      self.attr('data-open', false);

      // Remove from stack
      const index = overlayStack.indexOf(target);
      if (index > -1) {
        overlayStack.splice(index, 1);
      }

      updateOverlayZIndex();

      // Remove backdrop if no overlays are open
      if (overlayStack.length === 0) {
        $daftplugAdmin.find('#dp-overlay-backdrop').remove();
      }
    };

    triggerElement.on('click', (event) => {
      event.stopPropagation();
      if (self.attr('data-open') === 'true') {
        hideOverlay();
      } else {
        showOverlay();
      }
    });

    closeElement.on('click', (event) => {
      event.stopPropagation();
      hideOverlay();
    });
  });

  // Handle clicks outside overlays
  let mouseDownTarget = null;

  $daftplugAdmin.on('mousedown', function (event) {
    mouseDownTarget = event.target;
  });

  $daftplugAdmin.on('mouseup', function (event) {
    if (!mouseDownTarget || overlayStack.length === 0) {
      mouseDownTarget = null;
      return;
    }

    // Get the topmost (most recently opened) overlay
    const topmostOverlayId = overlayStack[overlayStack.length - 1];
    const topmostOverlay = jQuery(`[data-dp-overlay="${topmostOverlayId}"]`);
    const triggerElement = jQuery('[data-dp-open-overlay="' + topmostOverlayId + '"]');

    // Check if click was outside the topmost overlay and its trigger
    const isOutsideOverlay = !jQuery.contains(topmostOverlay[0], mouseDownTarget) && !topmostOverlay.is(mouseDownTarget) && !jQuery.contains(topmostOverlay[0], event.target) && !topmostOverlay.is(event.target);

    const isOutsideTrigger = !jQuery.contains(triggerElement[0], mouseDownTarget) && !triggerElement.is(mouseDownTarget) && !jQuery.contains(triggerElement[0], event.target) && !triggerElement.is(event.target);

    // Close topmost overlay only if clicked outside it and its trigger, but not on backdrop
    if (isOutsideOverlay && isOutsideTrigger && !jQuery(mouseDownTarget).is('#dp-overlay-backdrop') && !jQuery(event.target).is('#dp-overlay-backdrop')) {
      closeTopmostOverlay();
    }

    mouseDownTarget = null;
  });
}

function closeTopmostOverlay() {
  if (overlayStack.length === 0) return;

  const topmostOverlayId = overlayStack[overlayStack.length - 1];
  const topmostOverlay = jQuery(`[data-dp-overlay="${topmostOverlayId}"]`);
  topmostOverlay.attr('data-open', false);

  overlayStack.pop();

  // Update z-indexes
  overlayStack.forEach((overlayId, index) => {
    const overlay = jQuery(`[data-dp-overlay="${overlayId}"]`);
    const zIndex = 100 + index * 10;
    overlay.css('z-index', zIndex);
  });

  // Update backdrop z-index or remove it
  if (overlayStack.length === 0) {
    $daftplugAdmin.find('#dp-overlay-backdrop').remove();
  } else {
    const backdropZIndex = 100 + (overlayStack.length - 1) * 10 - 1;
    jQuery('#dp-overlay-backdrop').css('z-index', backdropZIndex);
  }
}
