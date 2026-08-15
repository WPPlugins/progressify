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
 * Condensed mirror of the plugin's Overview screen, led by the number that
 * says whether any of this is working: how many people actually use the site
 * as an app. Setup completeness and push subscribers sit underneath it as
 * supporting figures, and anything deeper stays on the full screen.
 *
 * Rendered server-side rather than through the plugin's REST endpoints — the
 * dashboard is not the plugin's screen, so it should not pull in the admin
 * bundle (a stylesheet scoped to #daftplugAdmin plus its JS) to print a few
 * numbers. The counts and the daily series are object-cached and the score is
 * pure computation over settings.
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

    /**
     * Windows behind the two headline numbers. Both match the Overview screen —
     * its active-users count and its installs chart — so the widget and the full
     * screen can never disagree.
     */
    const ACTIVE_DAYS = 90;

    const TREND_DAYS = 30;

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
        $hasAnalytics = class_exists( PwaUsersAnalytics::class );
        $activeUsers = ( $hasAnalytics ? PwaUsersAnalytics::countActiveUsers( self::ACTIVE_DAYS ) : 0 );
        $installs = ( $hasAnalytics ? PwaUsersAnalytics::getDailyInstalls( self::TREND_DAYS ) : [] );
        $newUsers = array_sum( $installs );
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
        <div class="progressify-dw-headline">
          <span class="progressify-dw-value"><?php 
        echo esc_html( number_format_i18n( $activeUsers ) );
        ?></span>
          <strong><?php 
        esc_html_e( 'Active PWA users', 'progressify' );
        ?></strong>
          <span class="progressify-dw-sub"><?php 
        echo esc_html( $this->usersDescription( $activeUsers ) );
        ?></span>
        </div>
        <?php 
        $this->renderTrend( $installs, $newUsers );
        ?>
      </div>

      <div class="progressify-dw-stats">
        <div>
          <span class="progressify-dw-stat-value" style="color: <?php 
        echo esc_attr( ( $score === null ? '#1d2327' : $this->scoreColor( $score ) ) );
        ?>">
            <?php 
        echo ( $score === null ? esc_html__( 'N/A', 'progressify' ) : esc_html( round( $score ) . '%' ) );
        ?>
          </span>
          <span class="progressify-dw-stat-label"><?php 
        esc_html_e( 'PWA score', 'progressify' );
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
        if ( $score !== null && $score < 100 ) {
            ?>
        <p class="progressify-dw-note"><?php 
            echo esc_html( $this->scoreDescription( $label ) );
            ?></p>
      <?php 
        }
        ?>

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
     * Sub-line under the headline count.
     *
     * Kept to a few words: it sits on one line beside the sparkline, and the
     * widget is narrow in the side columns.
     */
    private function usersDescription( $activeUsers ) {
        if ( $activeUsers < 1 ) {
            return __( 'No app installs yet', 'progressify' );
        }
        /* translators: %d: number of days in the active-users window. */
        return sprintf( __( 'In the last %d days', 'progressify' ), self::ACTIVE_DAYS );
    }

    /**
     * Sparkline of new users per day, with the period total beneath it.
     *
     * Takes the place the score donut used to hold: same visual weight, but it
     * says something about the headline number rather than about the setup.
     * Skipped entirely when nobody has installed yet — a flat line along the
     * bottom reads as a broken chart rather than as an empty one.
     */
    private function renderTrend( $installs, $newUsers ) {
        if ( empty( $installs ) || $newUsers < 1 ) {
            return;
        }
        ?>
    <div class="progressify-dw-trend">
      <?php 
        $this->renderSparkline( array_values( $installs ) );
        ?>
      <span>
        <?php 
        /* translators: 1: number of new PWA users, 2: number of days in the trend window. */
        echo esc_html( sprintf( __( '%1$s new in %2$d days', 'progressify' ), number_format_i18n( $newUsers ), self::TREND_DAYS ) );
        ?>
      </span>
    </div>
    <?php 
    }

    /**
     * Filled line chart of the daily counts.
     *
     * Drawn in a fixed 100x30 user-space box and stretched to whatever width the
     * column gives it, so the geometry never has to know the rendered size. The
     * stroke opts out of that stretch, otherwise a wide widget would smear the
     * line horizontally.
     */
    private function renderSparkline( $values ) {
        $count = count( $values );
        if ( $count < 2 ) {
            // A single day has no shape to plot; repeat it so the line comes out level.
            $only = ( isset( $values[0] ) ? (int) $values[0] : 0 );
            $values = [$only, $only];
            $count = 2;
        }
        $peak = max( 1, max( $values ) );
        $points = [];
        foreach ( $values as $index => $value ) {
            $x = round( $index / ($count - 1) * 100, 2 );
            // 2 units of headroom top and bottom keeps the stroke inside the box.
            $y = round( 28 - $value / $peak * 26, 2 );
            $points[] = $x . ',' . $y;
        }
        $line = implode( ' ', $points );
        $area = '0,30 ' . $line . ' 100,30';
        ?>
    <svg class="progressify-dw-sparkline" viewBox="0 0 100 30" preserveAspectRatio="none" role="img"
      aria-label="<?php 
        esc_attr_e( 'New PWA users per day', 'progressify' );
        ?>">
      <polygon points="<?php 
        echo esc_attr( $area );
        ?>" fill="currentColor" opacity="0.12"></polygon>
      <polyline points="<?php 
        echo esc_attr( $line );
        ?>" fill="none" stroke="currentColor" stroke-width="1.5"
        stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"></polyline>
    </svg>
    <?php 
    }

    private function scoreDescription( $label ) {
        if ( $label === '' ) {
            return __( 'Open the overview for what to fix next.', 'progressify' );
        }
        /* translators: %s: score band from the scorecard, e.g. "Good". */
        return sprintf( __( 'PWA score is %s — open the overview for what to fix next.', 'progressify' ), $label );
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
      #progressify-dashboard-widget .progressify-dw-top { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
      #progressify-dashboard-widget .progressify-dw-headline { flex: 1 1 160px; }
      #progressify-dashboard-widget .progressify-dw-value { display: block; font-size: 42px; font-weight: 700; line-height: 1; letter-spacing: -0.02em; color: #1d2327; }
      #progressify-dashboard-widget .progressify-dw-headline strong { display: block; margin-top: 6px; color: #1d2327; font-size: 13px; }
      #progressify-dashboard-widget .progressify-dw-sub { display: block; color: #646970; font-size: 12px; white-space: nowrap; }
      #progressify-dashboard-widget .progressify-dw-trend { flex: 1 1 120px; max-width: 190px; color: #155DFC; text-align: right; }
      #progressify-dashboard-widget .progressify-dw-sparkline { display: block; width: 100%; height: 46px; overflow: visible; }
      #progressify-dashboard-widget .progressify-dw-trend span { display: block; margin-top: 4px; font-size: 12px; color: #646970; }
      #progressify-dashboard-widget .progressify-dw-stats { display: flex; gap: 24px; flex-wrap: wrap; margin-top: 12px; padding-top: 12px; border-top: 1px solid #f0f0f1; }
      #progressify-dashboard-widget .progressify-dw-stat-value { display: block; font-size: 18px; font-weight: 600; color: #1d2327; line-height: 1.2; }
      #progressify-dashboard-widget .progressify-dw-stat-label { font-size: 12px; color: #646970; }
      #progressify-dashboard-widget .progressify-dw-note { margin: 10px 0 0; font-size: 12px; color: #646970; }
      #progressify-dashboard-widget .progressify-dw-upgrade { margin-top: 12px; padding: 10px 12px; border: 1px solid #c3d4fb; border-radius: 8px; background: #f2f6ff; }
      #progressify-dashboard-widget .progressify-dw-upgrade p { margin: 0 0 8px; font-size: 12px; color: #50575e; }
      #progressify-dashboard-widget .progressify-dw-upgrade strong { display: block; color: #1d2327; font-size: 13px; }
      #progressify-dashboard-widget .progressify-dw-actions { display: flex; gap: 8px; margin-top: 14px; }
    </style>
    <?php 
    }

}
