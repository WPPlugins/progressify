<?php

namespace DaftPlug\Progressify\Admin;

use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Notices {
    const INSTALL_TIME_OPTION = 'progressify_install_time';

    const REVIEW_DISMISS_OPTION = 'progressify_review_notice_dismissed';

    const UPGRADE_DISMISS_OPTION = 'progressify_upgrade_notice_dismissed';

    const REVIEW_DELAY = 7 * DAY_IN_SECONDS;

    const REVIEW_DISMISS_PERIOD = 3 * MONTH_IN_SECONDS;

    const UPGRADE_DELAY = DAY_IN_SECONDS;

    const UPGRADE_DISMISS_PERIOD = MONTH_IN_SECONDS;

    const REVIEW_URL = 'https://wordpress.org/support/plugin/progressify/reviews/?filter=5#new-post';

    public function __construct() {
        add_action( 'admin_init', [$this, 'recordInstallTime'] );
        add_action( 'admin_notices', [$this, 'renderNotices'] );
        add_action( 'wp_ajax_progressify_dismiss_notice', [$this, 'handleDismiss'] );
    }

    public function recordInstallTime() {
        if ( !get_option( self::INSTALL_TIME_OPTION ) ) {
            update_option( self::INSTALL_TIME_OPTION, time() );
        }
    }

    public function renderNotices() {
        if ( !current_user_can( 'manage_options' ) ) {
            return;
        }
        $showReview = $this->shouldShow( self::REVIEW_DISMISS_OPTION, self::REVIEW_DELAY, self::REVIEW_DISMISS_PERIOD );
        $showUpgrade = $this->shouldShow( self::UPGRADE_DISMISS_OPTION, self::UPGRADE_DELAY, self::UPGRADE_DISMISS_PERIOD );
        if ( !$showReview && !$showUpgrade ) {
            return;
        }
        $this->renderStyles();
        $this->renderDismissScript();
        if ( $showReview ) {
            $this->renderReviewNotice();
        }
        if ( $showUpgrade ) {
            $this->renderUpgradeNotice();
        }
    }

    private function shouldShow( $dismissOption, $delay, $dismissPeriod ) {
        $installedAt = (int) get_option( self::INSTALL_TIME_OPTION, 0 );
        if ( !$installedAt || time() - $installedAt < $delay ) {
            return false;
        }
        $dismissedAt = (int) get_option( $dismissOption, 0 );
        if ( $dismissedAt && time() - $dismissedAt < $dismissPeriod ) {
            return false;
        }
        return true;
    }

    private function renderReviewNotice() {
        $nonce = wp_create_nonce( 'progressify_dismiss_notice' );
        $logoUrl = esc_url( plugins_url( 'assets/media/icons/logo.png', PROGRESSIFY_FILE ) );
        ?>
<div class="notice notice-info is-dismissible progressify-notice" data-progressify-notice="review" data-nonce="<?php 
        echo esc_attr( $nonce );
        ?>">
  <div class="progressify-notice-inner">
    <img class="progressify-notice-logo" src="<?php 
        echo $logoUrl;
        ?>" alt="Progressify" />
    <div class="progressify-notice-body">
      <h3 class="progressify-notice-title"><?php 
        esc_html_e( 'Enjoying Progressify?', 'progressify' );
        ?></h3>
      <p><?php 
        esc_html_e( 'If Progressify has been helpful, please take a moment to leave a 5-star review on WordPress.org. It takes less than a minute and helps a lot!', 'progressify' );
        ?></p>
      <p class="progressify-notice-actions">
        <a href="<?php 
        echo esc_url( self::REVIEW_URL );
        ?>" target="_blank" rel="noopener" class="button button-primary progressify-notice-action"><?php 
        esc_html_e( 'Leave a 5-star review ⭐', 'progressify' );
        ?></a>
        <button type="button" class="button button-secondary progressify-notice-dismiss"><?php 
        esc_html_e( 'Maybe later', 'progressify' );
        ?></button>
      </p>
    </div>
  </div>
</div>
<?php 
    }

    private function renderUpgradeNotice() {
        $nonce = wp_create_nonce( 'progressify_dismiss_notice' );
        $logoUrl = esc_url( plugins_url( 'assets/media/icons/logo.png', PROGRESSIFY_FILE ) );
        ?>
<div class="notice notice-info is-dismissible progressify-notice" data-progressify-notice="upgrade" data-nonce="<?php 
        echo esc_attr( $nonce );
        ?>">
  <div class="progressify-notice-inner">
    <img class="progressify-notice-logo" src="<?php 
        echo $logoUrl;
        ?>" alt="Progressify" />
    <div class="progressify-notice-body">
      <h3 class="progressify-notice-title"><?php 
        esc_html_e( 'Unlock the full power of Progressify', 'progressify' );
        ?></h3>
      <p><?php 
        esc_html_e( 'Upgrade to Progressify Pro to unlock advanced features, priority support and other All-in-One Pro plugins from us without extra cost.', 'progressify' );
        ?></p>
      <p class="progressify-notice-actions">
        <a href="<?php 
        echo esc_url( Utils::getUpgradeUrl() );
        ?>" target="_blank" rel="noopener" class="button button-primary"><?php 
        esc_html_e( 'Upgrade to Pro 🚀', 'progressify' );
        ?></a>
        <button type="button" class="button button-secondary progressify-notice-dismiss"><?php 
        esc_html_e( 'Dismiss', 'progressify' );
        ?></button>
      </p>
    </div>
  </div>
</div>
<?php 
    }

    private function renderStyles() {
        static $printed = false;
        if ( $printed ) {
            return;
        }
        $printed = true;
        ?>
<style>
.progressify-notice {
  padding: 16px 38px 16px 16px;
}

.progressify-notice-inner {
  display: flex;
  align-items: flex-start;
  gap: 16px;
}

.progressify-notice-logo {
  width: 56px;
  height: 56px;
  flex: 0 0 56px;
  border-radius: 8px;
  object-fit: contain;
}

.progressify-notice-body {
  flex: 1;
  min-width: 0;
}

.progressify-notice-title {
  margin: 0 0 6px;
  font-size: 18px;
  line-height: 1.3;
  font-weight: 600;
}

.progressify-notice-body p {
  margin: 0 0 10px;
  font-size: 14px;
}

.progressify-notice-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin: 0 !important;
}
</style>
<?php 
    }

    private function renderDismissScript() {
        static $printed = false;
        if ( $printed ) {
            return;
        }
        $printed = true;
        ?>
<script>
(function() {
  document.addEventListener('click', function(e) {
    const notice = e.target.closest('.progressify-notice');
    if (!notice) return;

    const isDismiss = e.target.matches('.notice-dismiss, .progressify-notice-dismiss');
    const isAction = e.target.closest('.progressify-notice-action');
    if (!isDismiss && !isAction) return;

    const key = notice.getAttribute('data-progressify-notice');
    const nonce = notice.getAttribute('data-nonce');
    if (!key || !nonce) return;

    const body = new URLSearchParams();
    body.append('action', 'progressify_dismiss_notice');
    body.append('notice', key);
    body.append('_wpnonce', nonce);

    fetch('<?php 
        echo esc_url( admin_url( 'admin-ajax.php' ) );
        ?>', {
      method: 'POST',
      credentials: 'same-origin',
      body: body,
    });

    if (e.target.matches('.progressify-notice-dismiss')) {
      notice.style.display = 'none';
    }
  });
})();
</script>
<?php 
    }

    public function handleDismiss() {
        check_ajax_referer( 'progressify_dismiss_notice' );
        if ( !current_user_can( 'manage_options' ) ) {
            wp_send_json_error();
        }
        $notice = ( isset( $_POST['notice'] ) ? sanitize_key( wp_unslash( $_POST['notice'] ) ) : '' );
        $map = [
            'review'  => self::REVIEW_DISMISS_OPTION,
            'upgrade' => self::UPGRADE_DISMISS_OPTION,
        ];
        if ( !isset( $map[$notice] ) ) {
            wp_send_json_error();
        }
        update_option( $map[$notice], time() );
        wp_send_json_success();
    }

}
