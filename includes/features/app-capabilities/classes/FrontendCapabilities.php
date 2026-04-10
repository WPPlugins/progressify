<?php

namespace DaftPlug\Progressify\Features\AppCapabilities;

if ( !defined( 'ABSPATH' ) ) {
    exit;
}
use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Helpers\Utils;
class FrontendCapabilities {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [$this, 'loadFrontendCapabilities'] );
    }

    public function loadFrontendCapabilities() {
        Utils::enqueueUaDetector();
        $dependencies = ['progressify-ua-detector'];
        // Persistent Storage
        if ( Utils::getSetting( 'persistentStorage' ) == 'on' ) {
            wp_enqueue_script(
                'progressify-persistent-storage',
                plugins_url( 'assets/js/persistentStorage.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            $dependencies[] = 'progressify-persistent-storage';
        }
        // Idle Detection
        if ( Utils::getSetting( 'idleDetection' ) == 'on' ) {
            wp_enqueue_script(
                'progressify-idle-detection',
                plugins_url( 'assets/js/idleDetection.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            $dependencies[] = 'progressify-idle-detection';
            wp_set_script_translations( 'progressify-idle-detection', 'progressify' );
            wp_localize_script( 'progressify-idle-detection', 'progressify_idle_detection_js_vars', [
                'themeColor' => Utils::getSetting( 'themeColor' ),
                'threshold'  => Utils::getSetting( 'idleDetectionThreshold' ),
            ] );
        }
    }

}
