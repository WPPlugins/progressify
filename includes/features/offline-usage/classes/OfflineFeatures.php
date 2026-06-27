<?php

namespace DaftPlug\Progressify\Features\OfflineUsage;

use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class OfflineFeatures {
    const OFFLINE_FALLBACK_QUERY_VAR = 'progressify_offline_fallback';

    public function __construct() {
        add_filter( 'query_vars', [$this, 'registerQueryVar'] );
        add_action( 'template_redirect', [$this, 'renderOfflineFallbackPage'], 0 );
    }

    public function registerQueryVar( $vars ) {
        $vars[] = self::OFFLINE_FALLBACK_QUERY_VAR;
        return $vars;
    }

    public function renderOfflineFallbackPage() {
        if ( !get_query_var( self::OFFLINE_FALLBACK_QUERY_VAR ) ) {
            return;
        }
        nocache_headers();
        header( 'X-Robots-Tag: noindex, follow' );
        header( 'Content-Type: text/html; charset=utf-8' );
        include path_join( __DIR__, '../views/offline-fallback-page.php' );
        exit;
    }

    public static function getOfflineFallbackUrl( $encoded = true ) {
        // Trailing-slashed base avoids WordPress's canonical trailing-slash redirect on subdirectory installs.
        $url = add_query_arg( self::OFFLINE_FALLBACK_QUERY_VAR, '1', Utils::getHomeUrl( '/', true ) );
        return ( $encoded ? wp_json_encode( $url ) : $url );
    }

}
