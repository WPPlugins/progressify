<?php

use DaftPlug\Progressify\Plugin;
use DaftPlug\Progressify\Module\WebAppManifest;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
$manifestUrl = WebAppManifest::getManifestUrl( false );
$appName = trim( Plugin::getSetting( 'webAppManifest[appIdentity][appName]' ) );
$smallMaskableAppIcon = WebAppManifest::getPwaIconUrl( 'maskable', 180 );
$themeColor = Plugin::getSetting( 'webAppManifest[appearance][themeColor]' );
?>

<!-- Web App Manifest -->
<link rel="manifest" crossorigin="use-credentials" href="<?php 
echo esc_url( $manifestUrl );
?>">

<!-- Basic PWA Meta Tags -->
<meta name="theme-color" content="<?php 
echo esc_attr( $themeColor );
?>">
<meta name="mobile-web-app-capable" content="yes">
<meta name="application-name" content="<?php 
echo esc_attr( $appName );
?>">

<!-- Apple Specific Meta Tags -->
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="<?php 
echo esc_attr( $appName );
?>">
<meta name="apple-touch-fullscreen" content="yes">
<link rel="apple-touch-icon" sizes="180x180" href="<?php 
echo esc_url( $smallMaskableAppIcon );
?>">

