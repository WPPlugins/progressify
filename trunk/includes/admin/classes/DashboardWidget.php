<?php

namespace DaftPlug\Progressify\Admin;

use DaftPlug\Progressify\Features\Metrics\PwaScorecard;
use DaftPlug\Progressify\Features\Metrics\PwaUsersAnalytics;
use DaftPlug\Progressify\Features\PushNotifications\Subscription;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * "At a glance" widget on the WordPress dashboard.
 *
 * Condensed mirror of the plugin's Overview screen: how complete the PWA
 * setup is, how many people are actually using it, and how many are
 * subscribed to push. Anything deeper stays on the full screen.
 *
 * Rendered server-side rather than through the plugin's REST endpoints — the
 * dashboard is not the plugin's screen, so it should not pull in the admin
 * bundle (a stylesheet scoped to #daftplugAdmin plus its JS) to print a few
 * numbers. The two counts are object-cached and the score is pure computation
 * over settings.
 */
class DashboardWidget {
    const WIDGET_ID = 'progressify_overview';

    /**
     * Shared per-request registry of dashboard columns already taken by a
     * DaftPlug widget. Plain global rather than a filter because the plugins
     * ship independently and cannot rely on each other's code being present.
     */
    const COLUMN_CLAIM_KEY = 'daftplug_dashboard_columns_claimed';

    /**
     * Columns to try, best first. These map to the four postbox containers
     * WordPress renders on the dashboard.
     *
     * Every DaftPlug plugin wants top-left, so each takes the first column no
     * sibling has claimed yet: install one and it sits top-left; install more
     * and they line up along the top row rather than stacking down column one.
     * Order between them is plugin load order, which is alphabetical.
     *
     * Columns past the user's chosen count aren't hidden — core floats them
     * right so they stack beneath column two — so nothing disappears on a
     * narrower dashboard.
     */
    const WIDGET_COLUMNS = [
        'normal',
        'side',
        'column3',
        'column4'
    ];

    // Matches the sibling plugins' widgets.
    const COLOR_GOOD = '#00cc66';

    const COLOR_OKAY = '#ffaa33';

    const COLOR_POOR = '#ff3333';

    /** Column claimed for this request, set during registration. */
    private $context = null;

    public function __construct() {
        add_action( 'wp_dashboard_setup', [$this, 'registerWidget'] );
        // Promotion runs in its own pass at the very end of the hook. Other
        // plugins (Easy WP SMTP, for one) push their widget to the top from this
        // same hook at the default priority, so whichever runs last wins. Sorting
        // here means we go after everyone else has registered and had their turn.
        add_action( 'wp_dashboard_setup', [$this, 'promoteWidget'], PHP_INT_MAX );
    }

    public function registerWidget() {
        if ( !current_user_can( 'manage_options' ) ) {
            return;
        }
        wp_add_dashboard_widget(
            self::WIDGET_ID,
            $this->widgetTitle(),
            [$this, 'renderWidget'],
            null,
            null,
            $this->claimColumn()
        );
    }

    /**
     * Take the leftmost dashboard column no sibling plugin has claimed yet.
     */
    private function claimColumn() {
        if ( $this->context !== null ) {
            return $this->context;
        }
        $claimed = ( isset( $GLOBALS[self::COLUMN_CLAIM_KEY] ) && is_array( $GLOBALS[self::COLUMN_CLAIM_KEY] ) ? $GLOBALS[self::COLUMN_CLAIM_KEY] : [] );
        foreach ( self::WIDGET_COLUMNS as $column ) {
            if ( !in_array( $column, $claimed, true ) ) {
                $claimed[] = $column;
                $GLOBALS[self::COLUMN_CLAIM_KEY] = $claimed;
                $this->context = $column;
                return $column;
            }
        }
        // More DaftPlug widgets than the dashboard has columns: fall back to the
        // first and stack, which is what would have happened without any of this.
        $this->context = self::WIDGET_COLUMNS[0];
        return $this->context;
    }

    /**
     * Promote the widget to the top of its dashboard column.
     *
     * Only sets the default order. Once a user drags any dashboard box,
     * WordPress stores a per-user meta-box order and replays it at the 'sorted'
     * priority, ahead of 'core' — an explicit user choice should outrank ours.
     */
    public function promoteWidget() {
        global $wp_meta_boxes;
        if ( $this->context === null || empty( $wp_meta_boxes['dashboard'][$this->context]['core'][self::WIDGET_ID] ) ) {
            return;
        }
        $boxes = $wp_meta_boxes['dashboard'][$this->context]['core'];
        $ours = [
            self::WIDGET_ID => $boxes[self::WIDGET_ID],
        ];
        unset($boxes[self::WIDGET_ID]);
        $wp_meta_boxes['dashboard'][$this->context]['core'] = array_merge( $ours, $boxes );
    }

    private function widgetTitle() {
        $title = esc_html__( 'Progressify', 'progressify' );
        return $title;
    }

    public function renderWidget() {
        $score = null;
        $label = '';
        if ( class_exists( PwaScorecard::class ) ) {
            $snapshot = PwaScorecard::getScoreSnapshot();
            $score = ( isset( $snapshot['scorePercent'] ) ? (float) $snapshot['scorePercent'] : null );
            $label = ( isset( $snapshot['scoreResult'] ) ? (string) $snapshot['scoreResult'] : '' );
        }
        $this->renderStyles();
        ?>
    <div id="progressify-dashboard-widget">
      <div class="progressify-dw-top">
        <?php 
        $this->renderScore( $score );
        ?>
        <div class="progressify-dw-summary">
          <strong><?php 
        esc_html_e( 'PWA Scorecard', 'progressify' );
        ?></strong>
          <span><?php 
        echo esc_html( $this->scoreDescription( $score, $label ) );
        ?></span>
        </div>
      </div>

      <div class="progressify-dw-stats">
        <div>
          <span class="progressify-dw-stat-value"><?php 
        echo esc_html( number_format_i18n( ( class_exists( PwaUsersAnalytics::class ) ? PwaUsersAnalytics::countActiveUsers() : 0 ) ) );
        ?></span>
          <span class="progressify-dw-stat-label"><?php 
        esc_html_e( 'Active PWA users', 'progressify' );
        ?></span>
        </div>
        <div>
          <span class="progressify-dw-stat-value"><?php 
        echo esc_html( number_format_i18n( ( class_exists( Subscription::class ) ? Subscription::countSubscribers() : 0 ) ) );
        ?></span>
          <span class="progressify-dw-stat-label"><?php 
        esc_html_e( 'Push subscribers', 'progressify' );
        ?></span>
        </div>
      </div>

      <?php 
        ?>
        <?php 
        $this->renderUpgrade();
        ?>
      <?php 
        ?>

      <div class="progressify-dw-actions">
        <a class="button button-primary" href="<?php 
        echo esc_url( admin_url( 'admin.php?page=progressify-overview' ) );
        ?>">
          <?php 
        esc_html_e( 'Open overview', 'progressify' );
        ?>
        </a>
        <a class="button" href="<?php 
        echo esc_url( admin_url( 'admin.php?page=progressify-settings' ) );
        ?>">
          <?php 
        esc_html_e( 'Settings', 'progressify' );
        ?>
        </a>
      </div>
    </div>
    <?php 
    }

    /**
     * Donut + percentage, same geometry as the sibling plugins' widgets.
     */
    private function renderScore( $score ) {
        $color = ( $score === null ? '#c3c4c7' : $this->scoreColor( $score ) );
        // The path is a circle of circumference 100, so the score doubles as the
        // filled percentage of the stroke.
        $dash = ( $score === null ? 0 : max( 0, min( 100, $score ) ) );
        $arc = 'M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831';
        ?>
    <div class="progressify-dw-score" style="color: <?php 
        echo esc_attr( $color );
        ?>">
      <svg viewBox="0 0 36 36" aria-hidden="true">
        <path d="<?php 
        echo esc_attr( $arc );
        ?>" fill="none" stroke="currentColor" stroke-width="2" opacity="0.15"></path>
        <path d="<?php 
        echo esc_attr( $arc );
        ?>" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-dasharray="<?php 
        echo esc_attr( $dash . ', 100' );
        ?>"></path>
      </svg>
      <strong><?php 
        echo ( $score === null ? esc_html__( 'N/A', 'progressify' ) : esc_html( round( $score ) . '%' ) );
        ?></strong>
    </div>
    <?php 
    }

    private function scoreDescription( $score, $label ) {
        if ( $score === null ) {
            return __( 'Score unavailable.', 'progressify' );
        }
        if ( $score >= 100 ) {
            return __( 'Everything is set up. Nothing left to fix.', 'progressify' );
        }
        /* translators: %s: score band from the scorecard, e.g. "Good". */
        return sprintf( __( '%s — open the overview for what to fix next.', 'progressify' ), $label );
    }

    /**
     * Colour bands follow the scorecard's own labels: Excellent and Good read as
     * healthy, Average as needs-attention, Bad as a problem.
     */
    private function scoreColor( $score ) {
        if ( $score >= 50 ) {
            return self::COLOR_GOOD;
        }
        return ( $score >= 25 ? self::COLOR_OKAY : self::COLOR_POOR );
    }

    /**
     * Upgrade prompt for free installs.
     *
     * URL comes from the SDK rather than being hardcoded, so it follows the
     * install's licence state and stays routed through the `pricing_url` filter
     * that Admin\UI already points at the marketing page. No trial variant: that
     * filter returns one fixed URL, so get_trial_url() would resolve to the same
     * page and the label would promise something the page can't deliver.
     */
    private function renderUpgrade() {
        $url = \DaftPlug\Progressify\progressify_pro()->get_upgrade_url();
        ?>
    <div class="progressify-dw-upgrade">
      <p>
        <strong><?php 
        esc_html_e( 'Make it feel like a real app', 'progressify' );
        ?></strong>
        <?php 
        esc_html_e( 'Native Android and iOS apps, plus deeper analytics on your PWA users.', 'progressify' );
        ?>
      </p>
      <a class="button button-primary" href="<?php 
        echo esc_url( $url );
        ?>">
        <?php 
        esc_html_e( 'Upgrade to Pro 🚀', 'progressify' );
        ?>
      </a>
    </div>
    <?php 
    }

    /**
     * Self-contained styles. The plugin's admin stylesheet is prefixed with
     * #daftplugAdmin by the build, so none of its utilities apply out here.
     */
    private function renderStyles() {
        static $printed = false;
        if ( $printed ) {
            return;
        }
        $printed = true;
        ?>
    <style id="progressify-dashboard-widget-styles">
      #progressify_overview .progressify-dw-badge { display: inline-block; margin-left: 6px; padding: 2px 6px; border-radius: 4px; background: #155DFC; color: #fff; font-size: 10px; font-weight: 600; line-height: 1.4; vertical-align: middle; }
      #progressify-dashboard-widget .progressify-dw-top { display: flex; align-items: center; gap: 14px; }
      #progressify-dashboard-widget .progressify-dw-score { position: relative; flex: 0 0 72px; width: 72px; height: 72px; display: grid; place-items: center; }
      #progressify-dashboard-widget .progressify-dw-score svg { grid-area: 1 / 1; width: 100%; height: 100%; }
      #progressify-dashboard-widget .progressify-dw-score strong { grid-area: 1 / 1; font-size: 17px; font-weight: 600; color: currentColor; }
      #progressify-dashboard-widget .progressify-dw-summary strong { display: block; color: #1d2327; font-size: 13px; }
      #progressify-dashboard-widget .progressify-dw-summary span { color: #646970; font-size: 12px; }
      #progressify-dashboard-widget .progressify-dw-stats { display: flex; gap: 24px; flex-wrap: wrap; margin-top: 12px; padding-top: 12px; border-top: 1px solid #f0f0f1; }
      #progressify-dashboard-widget .progressify-dw-stat-value { display: block; font-size: 18px; font-weight: 600; color: #1d2327; line-height: 1.2; }
      #progressify-dashboard-widget .progressify-dw-stat-label { font-size: 12px; color: #646970; }
      #progressify-dashboard-widget .progressify-dw-upgrade { margin-top: 12px; padding: 10px 12px; border: 1px solid #c3d4fb; border-radius: 8px; background: #f2f6ff; }
      #progressify-dashboard-widget .progressify-dw-upgrade p { margin: 0 0 8px; font-size: 12px; color: #50575e; }
      #progressify-dashboard-widget .progressify-dw-upgrade strong { display: block; color: #1d2327; font-size: 13px; }
      #progressify-dashboard-widget .progressify-dw-actions { display: flex; gap: 8px; margin-top: 14px; }
    </style>
    <?php 
    }

}
