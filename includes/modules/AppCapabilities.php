<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\Helper\Utils;
use DaftPlug\Progressify\Module\WebAppManifest;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class AppCapabilities {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [$this, 'loadAssets'] );
        add_filter( 'progressify_manifest', [$this, 'addUrlProtocolHandlerToManifest'] );
        add_filter( 'progressify_manifest', [$this, 'addWebShareTargetToManifest'] );
    }

    public function loadAssets() {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        $dependencies = [];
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
        if ( Utils::getSetting( 'idleDetection' ) == 'on' && (Utils::isPlatform( 'smartphone' ) || Utils::isPlatform( 'tablet' )) ) {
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

    public function addUrlProtocolHandlerToManifest( $manifest ) {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        if ( Utils::getSetting( 'urlProtocolHandler' ) !== 'on' ) {
            return $manifest;
        }
        $manifest['protocol_handlers'][] = [
            'protocol' => 'web+' . Utils::getSetting( 'urlProtocolHandlerProtocol' ),
            'url'      => Utils::getSetting( 'urlProtocolHandlerUrl' ),
        ];
        return $manifest;
    }

    public function addWebShareTargetToManifest( $manifest ) {
        if ( !Utils::isCurrentDeviceSupported() ) {
            return;
        }
        if ( Utils::getSetting( 'webShareTarget' ) !== 'on' ) {
            return $manifest;
        }
        $manifest['share_target'] = [
            'action'  => Utils::getSetting( 'webShareTargetAction' ),
            'method'  => 'GET',
            'enctype' => 'application/x-www-form-urlencoded',
            'params'  => [
                'title' => 'title',
                'text'  => 'text',
                'url'   => Utils::getSetting( 'webShareTargetUrlQuery' ),
            ],
        ];
        return $manifest;
    }

}
