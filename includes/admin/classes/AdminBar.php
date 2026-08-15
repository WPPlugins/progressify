<?php

namespace DaftPlug\Progressify\Admin;

use DaftPlug\Progressify\Features\Metrics\PwaScorecard;
use DaftPlug\Progressify\Features\Metrics\PwaUsersAnalytics;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Progressify entry in the WordPress admin bar.
 *
 * Navigation and status only — the PWA has nothing that makes sense as a
 * one-click action from a dropdown.
 */
class AdminBar {
    public function __construct() {
        add_action( 'admin_bar_menu', [$this, 'addMenuItems'], 10000 );
        add_action( 'wp_head', [$this, 'injectStyles'] );
        add_action( 'admin_head', [$this, 'injectStyles'] );
    }

    public function injectStyles() {
        if ( !is_admin_bar_showing() || !current_user_can( 'manage_options' ) ) {
            return;
        }
        echo '<style id="progressify-admin-bar-styles">#wp-admin-bar-progressify-upgrade > .ab-item { color: #fff !important; font-weight: 500 !important; font-size: 12px !important; line-height: 1 !important; background: #155DFC !important; padding: 10px !important; height: auto !important; margin: 7px 10px 5px 10px !important; display: flex !important; align-items: center !important; justify-content: center !important; border-radius: 6px !important; border: 1px solid transparent !important; text-decoration: none !important; }</style>';
    }

    public function addMenuItems( $adminBar ) {
        if ( !current_user_can( 'manage_options' ) ) {
            return;
        }
        $adminBar->add_menu( [
            'id'    => 'progressify',
            'title' => 'Progressify',
            'href'  => admin_url( 'admin.php?page=progressify-overview' ),
        ] );
        $adminBar->add_menu( [
            'id'     => 'progressify-users',
            'parent' => 'progressify',
            'title'  => $this->usersTitle(),
            'href'   => admin_url( 'admin.php?page=progressify-overview' ),
        ] );
        $adminBar->add_menu( [
            'id'     => 'progressify-status',
            'parent' => 'progressify',
            'title'  => $this->statusTitle(),
            'href'   => admin_url( 'admin.php?page=progressify-overview' ),
        ] );
        $adminBar->add_menu( [
            'id'     => 'progressify-settings',
            'parent' => 'progressify',
            'title'  => __( 'Settings', 'progressify' ),
            'href'   => admin_url( 'admin.php?page=progressify-settings' ),
        ] );
        $adminBar->add_menu( [
            'id'     => 'progressify-upgrade',
            'parent' => 'progressify',
            'title'  => __( 'Upgrade to Pro 🚀', 'progressify' ),
            'href'   => \DaftPlug\Progressify\progressify_pro()->get_upgrade_url(),
        ] );
    }

    private function statusTitle() {
        if ( !class_exists( PwaScorecard::class ) ) {
            return __( 'PWA scorecard', 'progressify' );
        }
        $snapshot = PwaScorecard::getScoreSnapshot();
        $score = ( isset( $snapshot['scorePercent'] ) ? round( (float) $snapshot['scorePercent'] ) : null );
        if ( $score === null ) {
            return __( 'PWA scorecard', 'progressify' );
        }
        /* translators: 1: PWA score percentage, 2: score band, e.g. "Good". */
        return sprintf( __( 'PWA score %1$d%% · %2$s', 'progressify' ), $score, $snapshot['scoreResult'] ?? '' );
    }

    private function usersTitle() {
        $users = ( class_exists( PwaUsersAnalytics::class ) ? PwaUsersAnalytics::countActiveUsers() : 0 );
        /* translators: %s: number of active PWA users in the last 90 days. */
        return sprintf( _n(
            '%s active PWA user',
            '%s active PWA users',
            $users,
            'progressify'
        ), number_format_i18n( $users ) );
    }

}
