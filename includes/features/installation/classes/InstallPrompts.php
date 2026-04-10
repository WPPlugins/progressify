<?php

namespace DaftPlug\Progressify\Features\Installation;

use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class InstallPrompts {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [$this, 'loadInstallPromptsAssets'] );
        add_shortcode( 'progressify-install-button', [$this, 'renderInstallButton'] );
    }

    public function loadInstallPromptsAssets() {
        Utils::enqueueUaDetector();
        $dependencies = ['progressify-ua-detector'];
        // Load Install Prompt
        wp_enqueue_script(
            'progressify-install-prompt',
            plugins_url( 'assets/js/installPrompt.js', PROGRESSIFY_FILE ),
            $dependencies,
            PROGRESSIFY_VERSION,
            true
        );
        $dependencies[] = 'progressify-install-prompt';
        wp_set_script_translations( 'progressify-install-prompt', 'progressify' );
        wp_localize_script( 'progressify-install-prompt', 'progressify_install_prompt_js_vars', [
            'homeUrl'                 => esc_url( Utils::getHomeUrl( '/', false ) ),
            'iconUrl'                 => PwaAssets::getPwaIconUrl( 'maskable', 180 ),
            'appName'                 => Utils::getSetting( 'appName' ),
            'description'             => Utils::getSetting( 'description' ),
            'startPagePath'           => Utils::getSetting( 'startPagePath' ),
            'themeColor'              => Utils::getSetting( 'themeColor' ),
            'installationPromptsText' => Utils::getSetting( 'installationPromptsText' ),
        ] );
        // Load Install URL
        wp_enqueue_script(
            'progressify-install-url',
            plugins_url( 'assets/js/installUrl.js', PROGRESSIFY_FILE ),
            $dependencies,
            PROGRESSIFY_VERSION,
            true
        );
        $dependencies[] = 'progressify-install-url';
        // Load Install Button
        wp_enqueue_script(
            'progressify-install-button',
            plugins_url( 'assets/js/installButton.js', PROGRESSIFY_FILE ),
            $dependencies,
            PROGRESSIFY_VERSION,
            true
        );
        $dependencies[] = 'progressify-install-button';
        wp_set_script_translations( 'progressify-install-button', 'progressify' );
        wp_localize_script( 'progressify-install-button', 'progressify_install_button_js_vars', [
            'themeColor'              => Utils::getSetting( 'themeColor' ),
            'installationPromptsText' => Utils::getSetting( 'installationPromptsText' ),
        ] );
        // Load Header Banner Overlay
        if ( Utils::getSetting( 'installationPromptsOverlayBanner' ) == 'on' ) {
            wp_enqueue_script(
                'progressify-install-overlay-banner',
                plugins_url( 'assets/js/installOverlayBanner.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            $dependencies[] = 'progressify-install-overlay-banner';
            wp_set_script_translations( 'progressify-install-overlay-banner', 'progressify' );
            wp_localize_script( 'progressify-install-overlay-banner', 'progressify_install_overlay_banner_js_vars', [
                'iconUrl'                                 => PwaAssets::getPwaIconUrl( 'maskable', 180 ),
                'appName'                                 => Utils::getSetting( 'appName' ),
                'themeColor'                              => Utils::getSetting( 'themeColor' ),
                'installationPromptsOverlayBannerMessage' => Utils::getSetting( 'installationPromptsOverlayBannerMessage' ),
                'installationPromptsText'                 => Utils::getSetting( 'installationPromptsText' ),
                'installationPromptsTimeout'              => Utils::getSetting( 'installationPromptsTimeout' ),
            ] );
        }
    }

    public function renderInstallButton( $atts ) {
        $installButton = '<progressify-install-button></progressify-install-button>';
        return $installButton;
    }

}
