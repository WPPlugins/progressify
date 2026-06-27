<?php

namespace DaftPlug\Progressify\Features\WebAppManifest;

use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Manifest {
    const MANIFEST_QUERY_VAR = 'progressify_manifest';

    public function __construct() {
        add_filter( 'query_vars', [$this, 'registerQueryVar'] );
        add_action( 'template_redirect', [$this, 'renderManifest'], 0 );
        add_action( 'wp_head', [$this, 'renderMetaTags'], 0 );
    }

    public function registerQueryVar( $vars ) {
        $vars[] = self::MANIFEST_QUERY_VAR;
        return $vars;
    }

    public function renderMetaTags() {
        include path_join( __DIR__, '../views/meta-tags.php' );
    }

    public function renderManifest() {
        if ( !get_query_var( self::MANIFEST_QUERY_VAR ) ) {
            return;
        }
        nocache_headers();
        header( 'X-Robots-Tag: noindex, follow' );
        header( 'Content-Type: application/manifest+json; charset=utf-8' );
        $manifest = $this->buildManifestData();
        wp_send_json( $manifest, 200, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
        exit;
    }

    public function buildManifestData() {
        $homeUrlParts = wp_parse_url( Utils::getHomeUrl() );
        $scope = '/';
        if ( isset( $homeUrlParts['path'] ) ) {
            $scope = trailingslashit( $homeUrlParts['path'] );
        }
        // Defaults from saved settings
        $manifestName = trim( sanitize_text_field( Utils::getSetting( 'appName' ) ) );
        $manifestShortName = trim( sanitize_text_field( substr( (string) Utils::getSetting( 'shortName' ), 0, 30 ) ) );
        $manifestDescription = trim( sanitize_text_field( Utils::getSetting( 'description' ) ) );
        $manifestStartUrlPath = trim( sanitize_text_field( (string) Utils::getSetting( 'startPagePath' ) ) );
        // Build an absolute start URL from the home-relative path so it always stays
        // within the manifest scope, including subdirectory (and subdomain + subdirectory) installs.
        $manifestStartUrl = add_query_arg( 'utm_source', 'pwa', Utils::getHomeUrl( ( $manifestStartUrlPath !== '' ? $manifestStartUrlPath : '/' ), true ) );
        $manifest = [
            'lang'             => ( get_bloginfo( 'language' ) ?: 'en-US' ),
            'id'               => hash( 'crc32', Utils::getDomainFromUrl( Utils::getHomeUrl() ) ),
            'dir'              => ( is_rtl() ? 'rtl' : 'ltr' ),
            'name'             => $manifestName,
            'scope'            => $scope,
            'start_url'        => $manifestStartUrl,
            'short_name'       => $manifestShortName,
            'description'      => $manifestDescription,
            'display'          => ( \DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? Utils::getSetting( 'displayMode' ) : 'standalone' ),
            'orientation'      => ( \DaftPlug\Progressify\progressify_pro()->can_use_premium_code__premium_only() ? Utils::getSetting( 'orientation' ) : 'portrait' ),
            'theme_color'      => Utils::getSetting( 'themeColor' ),
            'background_color' => Utils::getSetting( 'backgroundColor' ),
        ];
        // Icons
        if ( wp_attachment_is_image( intval( Utils::getSetting( 'appIcon' ) ) ) ) {
            $manifest['icons'][] = [
                'src'     => PwaAssets::getPwaIconUrl( 'rounded' ),
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'any',
            ];
            $manifest['icons'][] = [
                'src'     => PwaAssets::getPwaIconUrl( 'maskable', 180 ),
                'sizes'   => '180x180',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ];
            $manifest['icons'][] = [
                'src'     => PwaAssets::getPwaIconUrl( 'maskable', 192 ),
                'sizes'   => '192x192',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ];
            $manifest['icons'][] = [
                'src'     => PwaAssets::getPwaIconUrl( 'maskable' ),
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ];
        }
        return apply_filters( 'progressify_manifest', $manifest );
    }

    public static function getManifestUrl( $encoded = true ) {
        // Trailing-slashed base avoids WordPress's canonical trailing-slash redirect on subdirectory installs.
        $manifestUrl = add_query_arg( self::MANIFEST_QUERY_VAR, '1', Utils::getHomeUrl( '/', true ) );
        return ( $encoded ? wp_json_encode( $manifestUrl ) : $manifestUrl );
    }

}
