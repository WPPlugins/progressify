 <?php 
use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Features\WebAppManifest\Manifest;
use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
$progressifyManifestUrl = Manifest::getManifestUrl( false );
$progressifyAppName = trim( Utils::getSetting( 'appName' ) );
$progressifySmallMaskableAppIcon = PwaAssets::getPwaIconUrl( 'maskable', 180 );
$progressifyThemeColor = Utils::getSetting( 'themeColor' );
?>
 <!-- Web App Manifest -->
 <link rel="manifest" crossorigin="use-credentials" href="<?php 
echo esc_url( $progressifyManifestUrl );
?>">

 <!-- Basic PWA Meta Tags -->
 <meta name="theme-color" content="<?php 
echo esc_attr( $progressifyThemeColor );
?>">
 <meta name="mobile-web-app-capable" content="yes">
 <meta name="application-name" content="<?php 
echo esc_attr( $progressifyAppName );
?>">

 <!-- Apple Specific Meta Tags -->
 <meta name="apple-mobile-web-app-capable" content="yes">
 <meta name="apple-mobile-web-app-title" content="<?php 
echo esc_attr( $progressifyAppName );
?>">
 <meta name="apple-touch-fullscreen" content="yes">
 <link rel="apple-touch-icon" sizes="180x180" href="<?php 
echo esc_url( $progressifySmallMaskableAppIcon );
?>">

 