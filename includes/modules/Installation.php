<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\Helper\Utils;
use DaftPlug\Progressify\Module\WebAppManifest;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Installation {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [$this, 'loadAssets'] );
        add_action( 'parse_request', [$this, 'renderInstallPage'] );
        add_shortcode( 'progressify-install-button', [$this, 'renderInstallButton'] );
    }

    public function loadAssets() {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        $dependencies = [];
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
            'iconUrl'                 => WebAppManifest::getPwaIconUrl( 'maskable', 180 ),
            'appName'                 => Utils::getSetting( 'appName' ),
            'description'             => Utils::getSetting( 'description' ),
            'startPagePath'           => Utils::getSetting( 'startPagePath' ),
            'themeColor'              => Utils::getSetting( 'themeColor' ),
            'installationPromptsText' => Utils::getSetting( 'installationPromptsText' ),
            'userData'                => [
                'device'  => [
                    'isSmartphone' => Utils::isPlatform( 'smartphone' ),
                    'isTablet'     => Utils::isPlatform( 'tablet' ),
                    'isDesktop'    => Utils::isPlatform( 'desktop' ),
                ],
                'os'      => [
                    'isAndroid'  => Utils::isPlatform( 'android' ),
                    'isIos'      => Utils::isPlatform( 'ios' ),
                    'isWindows'  => Utils::isPlatform( 'windows' ),
                    'isLinux'    => Utils::isPlatform( 'linux' ),
                    'isMac'      => Utils::isPlatform( 'mac' ),
                    'isUbuntu'   => Utils::isPlatform( 'ubuntu' ),
                    'isFreebsd'  => Utils::isPlatform( 'freebsd' ),
                    'isChromeos' => Utils::isPlatform( 'chromeos' ),
                ],
                'browser' => [
                    'isChrome'     => Utils::isPlatform( 'chrome' ),
                    'isSafari'     => Utils::isPlatform( 'safari' ),
                    'isFirefox'    => Utils::isPlatform( 'firefox' ),
                    'isOpera'      => Utils::isPlatform( 'opera' ),
                    'isEdge'       => Utils::isPlatform( 'edge' ),
                    'isSamsung'    => Utils::isPlatform( 'samsung' ),
                    'isDuckduckgo' => Utils::isPlatform( 'duckduckgo' ),
                    'isBrave'      => Utils::isPlatform( 'brave' ),
                    'isQq'         => Utils::isPlatform( 'qq' ),
                    'isUc'         => Utils::isPlatform( 'uc' ),
                    'isYandex'     => Utils::isPlatform( 'yandex' ),
                ],
            ],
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
                'iconUrl'                                 => WebAppManifest::getPwaIconUrl( 'maskable', 180 ),
                'appName'                                 => Utils::getSetting( 'appName' ),
                'themeColor'                              => Utils::getSetting( 'themeColor' ),
                'installationPromptsOverlayBannerMessage' => Utils::getSetting( 'installationPromptsOverlayBannerMessage' ),
                'installationPromptsText'                 => Utils::getSetting( 'installationPromptsText' ),
                'installationPromptsTimeout'              => Utils::getSetting( 'installationPromptsTimeout' ),
            ] );
        }
    }

    public function renderInstallPage() {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        global $wp;
        global $wp_query;
        if ( !$wp_query->is_main_query() ) {
            return;
        }
        if ( isset( $wp->request ) && $wp->request === 'install-page' ) {
            $wp_query->set( 'install-page', 1 );
            nocache_headers();
            header( 'X-Robots-Tag: noindex, follow' );
            header( 'Content-Type: text/html; charset=utf-8' );
            include path_join( PROGRESSIFY_DIR_PATH, 'includes/views/install-page.php' );
            exit;
        }
    }

    public function renderInstallButton( $atts ) {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        $installButton = '<progressify-install-button></progressify-install-button>';
        return $installButton;
    }

}
