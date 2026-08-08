<?php

namespace DaftPlug\Progressify\Features\UiComponents;

use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class FrontendComponents {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [$this, 'loadFrontendComponents'] );
    }

    public function loadFrontendComponents() {
        Utils::enqueueUaDetector();
        $dependencies = ['progressify-ua-detector'];
        // Swipe Navigation
        if ( Utils::getSetting( 'swipeNavigation' ) == 'on' ) {
            wp_enqueue_script(
                'progressify-swipe-navigation',
                plugins_url( 'assets/js/swipeNavigation.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            $dependencies[] = 'progressify-swipe-navigation';
            wp_localize_script( 'progressify-swipe-navigation', 'progressify_swipe_navigation_js_vars', [
                'themeColor' => Utils::getSetting( 'themeColor' ),
            ] );
        }
        // Scroll Progress Bar
        if ( Utils::getSetting( 'scrollProgressBar' ) == 'on' ) {
            wp_enqueue_script(
                'progressify-scroll-progress-bar',
                plugins_url( 'assets/js/scrollProgressBar.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            $dependencies[] = 'progressify-scroll-progress-bar';
            wp_localize_script( 'progressify-scroll-progress-bar', 'progressify_scroll_progress_bar_js_vars', [
                'themeColor' => Utils::getSetting( 'themeColor' ),
            ] );
        }
        // Inactive Blur
        if ( Utils::getSetting( 'inactiveBlur' ) == 'on' ) {
            wp_enqueue_script(
                'progressify-inactive-blur',
                plugins_url( 'assets/js/inactiveBlur.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            $dependencies[] = 'progressify-inactive-blur';
        }
        // Page Loader
        if ( Utils::getSetting( 'pageLoader' ) == 'on' && (!\DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() || Utils::getSetting( 'smoothPageTransitions' ) == 'off') ) {
            wp_enqueue_script(
                'progressify-page-loader',
                plugins_url( 'assets/js/pageLoader.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                false
            );
            $dependencies[] = 'progressify-page-loader';
            wp_localize_script( 'progressify-page-loader', 'progressify_page_loader_js_vars', [
                'iconUrl'         => PwaAssets::getPwaIconUrl( 'maskable', 180 ),
                'backgroundColor' => Utils::getSetting( 'backgroundColor' ),
                'pageLoaderType'  => Utils::getSetting( 'pageLoaderType' ),
                'hasActivePro'    => \DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only(),
            ] );
        }
        // Share Button
        if ( Utils::getSetting( 'shareButton' ) == 'on' ) {
            wp_enqueue_script(
                'progressify-share-button',
                plugins_url( 'assets/js/shareButton.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            $dependencies[] = 'progressify-share-button';
            wp_set_script_translations( 'progressify-share-button', 'progressify' );
            wp_localize_script( 'progressify-share-button', 'progressify_share_button_js_vars', [
                'themeColor'          => Utils::getSetting( 'themeColor' ),
                'shareButtonPosition' => Utils::getSetting( 'shareButtonPosition' ),
            ] );
        }
    }

}
