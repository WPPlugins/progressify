<?php

namespace DaftPlug\Progressify\Module;

use DaftPlug\Progressify\{Plugin};
use DaftPlug\Progressify\Module\WebAppManifest;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class AppCapabilities {
    public function __construct() {
        add_filter( Plugin::$pluginSlug . '_manifest', [$this, 'addUrlProtocolHandlerToManifest'] );
        add_filter( Plugin::$pluginSlug . '_manifest', [$this, 'addWebShareTargetToManifest'] );
    }

    public function addUrlProtocolHandlerToManifest( $manifest ) {
        if ( Plugin::getSetting( 'appCapabilities[urlProtocolHandler][feature]' ) !== 'on' ) {
            return $manifest;
        }
        $manifest['protocol_handlers'][] = [
            'protocol' => 'web+' . Plugin::getSetting( 'appCapabilities[urlProtocolHandler][protocol]' ),
            'url'      => Plugin::getSetting( 'appCapabilities[urlProtocolHandler][url]' ),
        ];
        return $manifest;
    }

    public function addWebShareTargetToManifest( $manifest ) {
        if ( Plugin::getSetting( 'appCapabilities[webShareTarget][feature]' ) !== 'on' ) {
            return $manifest;
        }
        $manifest['share_target'] = [
            'action'  => Plugin::getSetting( 'appCapabilities[webShareTarget][action]' ),
            'method'  => 'GET',
            'enctype' => 'application/x-www-form-urlencoded',
            'params'  => [
                'title' => 'title',
                'text'  => 'text',
                'url'   => Plugin::getSetting( 'appCapabilities[webShareTarget][urlQuery]' ),
            ],
        ];
        return $manifest;
    }

}
