<?php

namespace DaftPlug\Progressify;

use DaftPlug\Progressify\Plugin;
use DaftPlug\Progressify\Module\WebAppManifest;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Admin {
    public $menuId;

    public function __construct() {
        $this->menuId = null;
        add_action( 'admin_menu', [$this, 'addMenuPage'] );
        add_action( 'admin_enqueue_scripts', [$this, 'loadAssets'] );
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
        add_filter( 'admin_body_class', [$this, 'foldAdminMenu'] );
        \DaftPlug\Progressify\progressify_pro()->add_filter( 'pricing_url', function ( $url ) {
            return admin_url( 'admin.php?page=' . Plugin::$pluginSlug ) . '/#upgradeToPro';
        } );
    }

    public function addMenuPage() {
        $this->menuId = add_menu_page(
            'Progressify',
            'Progressify',
            'manage_options',
            Plugin::$pluginSlug,
            [$this, 'createAdminPage'],
            plugins_url( 'admin/assets/media/icons/menu.png', Plugin::$pluginFile ),
            55
        );
        add_submenu_page(
            Plugin::$pluginSlug,
            'Dashboard',
            'Dashboard',
            'manage_options',
            Plugin::$pluginSlug . '#/dashboard',
            [$this, 'createAdminPage']
        );
        add_submenu_page(
            Plugin::$pluginSlug,
            'Web App Manifest',
            'Web App Manifest',
            'manage_options',
            Plugin::$pluginSlug . '#/webAppManifest',
            [$this, 'createAdminPage']
        );
        add_submenu_page(
            Plugin::$pluginSlug,
            'Installation',
            'Installation',
            'manage_options',
            Plugin::$pluginSlug . '#/installation',
            [$this, 'createAdminPage']
        );
        add_submenu_page(
            Plugin::$pluginSlug,
            'Offline Usage',
            'Offline Usage',
            'manage_options',
            Plugin::$pluginSlug . '#/offlineUsage',
            [$this, 'createAdminPage']
        );
        add_submenu_page(
            Plugin::$pluginSlug,
            'UI Components',
            'UI Components',
            'manage_options',
            Plugin::$pluginSlug . '#/uiComponents',
            [$this, 'createAdminPage']
        );
        add_submenu_page(
            Plugin::$pluginSlug,
            'App Capabilities',
            'App Capabilities',
            'manage_options',
            Plugin::$pluginSlug . '#/appCapabilities',
            [$this, 'createAdminPage']
        );
        add_submenu_page(
            Plugin::$pluginSlug,
            'Push Notifications',
            'Push Notifications',
            'manage_options',
            Plugin::$pluginSlug . '#/pushNotifications',
            [$this, 'createAdminPage']
        );
        remove_submenu_page( Plugin::$pluginSlug, Plugin::$pluginSlug );
        $this->addMenuSeparators();
    }

    private function addMenuSeparators() {
        global $menu;
        $position = null;
        foreach ( $menu as $key => $item ) {
            if ( isset( $item[2] ) && $item[2] === Plugin::$pluginSlug ) {
                $position = $key;
                break;
            }
        }
        if ( $position !== null ) {
            if ( !isset( $menu[(int) ($position - 1)] ) ) {
                $menu[(int) ($position - 1)] = [
                    '',
                    'read',
                    'separator-' . Plugin::$pluginSlug . '-top',
                    '',
                    'wp-menu-separator ' . Plugin::$pluginSlug
                ];
            }
            if ( !isset( $menu[(int) ($position + 1)] ) ) {
                $menu[(int) ($position + 1)] = [
                    '',
                    'read',
                    'separator-' . Plugin::$pluginSlug . '-bottom',
                    '',
                    'wp-menu-separator ' . Plugin::$pluginSlug
                ];
            }
            ksort( $menu );
        }
    }

    public function loadAssets( $hook ) {
        if ( $hook && $hook == $this->menuId ) {
            remove_all_actions( 'admin_notices' );
            remove_all_actions( 'all_admin_notices' );
            $dependencies = [];
            $dependencies[] = 'wp-i18n';
            $dependencies[] = 'jquery';
            // load Freemius script
            wp_enqueue_script(
                Plugin::$pluginSlug . '-freemius',
                'https://checkout.freemius.com/js/v1/',
                $dependencies,
                Plugin::$pluginVersion,
                true
            );
            $dependencies[] = Plugin::$pluginSlug . '-freemius';
            // load admin styles and scripts
            wp_enqueue_style(
                Plugin::$pluginSlug . '-admin',
                plugins_url( 'admin/assets/css/admin.min.css', Plugin::$pluginFile ),
                [],
                Plugin::$pluginVersion
            );
            wp_add_inline_style( Plugin::$pluginSlug . '-admin', '
          html,body {
            overflow: hidden !important;
          }
          #wpcontent {
            padding-left: 0 !important;
          }
          #wpfooter {
            display: none !important;
          }
          #wpbody-content {
            padding-bottom: 0 !important;
          }
          #adminmenu {
            overflow: auto;
            max-height: calc(100dvh - 32px);
            -ms-overflow-style: none;
            scrollbar-width: none;
          }
        ' );
            // Load admin script
            wp_enqueue_script(
                Plugin::$pluginSlug . '-admin',
                plugins_url( 'admin/assets/js/admin.min.js', Plugin::$pluginFile ),
                $dependencies,
                Plugin::$pluginVersion,
                true
            );
            wp_set_script_translations( Plugin::$pluginSlug . '-admin', Plugin::$pluginSlug );
            $dependencies[] = Plugin::$pluginSlug . '-admin';
            // WP media
            wp_enqueue_media();
            // Load code editor assets
            wp_enqueue_code_editor( [
                'type' => 'text/css',
            ] );
            wp_enqueue_code_editor( [
                'type' => 'text/javascript',
            ] );
            // Pass PHP variables to JS
            wp_localize_script( Plugin::$pluginSlug . '-admin', Plugin::$pluginSlug . '_admin_js_vars', apply_filters( Plugin::$pluginSlug . '_admin_js_vars', [
                'homeUrl'      => esc_url( Plugin::getHomeUrl( '/', false ) ),
                'adminUrl'     => trailingslashit( admin_url( '/', 'https' ) ),
                'pluginDirUrl' => Plugin::$pluginDirUrl,
                'iconUrl'      => WebAppManifest::getPwaIconUrl( 'maskable', 180 ),
                'hasActivePro' => \DaftPlug\Progressify\progressify_pro()->can_use_premium_code(),
                'slug'         => Plugin::$pluginSlug,
                'settings'     => Plugin::$settings,
            ] ) );
        }
    }

    public function foldAdminMenu( $classes ) {
        $screen = get_current_screen();
        if ( $screen && $screen->id === $this->menuId ) {
            $classes .= ' folded';
        }
        return $classes;
    }

    public function adminPages() {
        $pages = [
            [
                'id'        => 'dashboard',
                'menuTitle' => esc_html__( 'Dashboard', 'progressify' ),
                'template'  => path_join( Plugin::$pluginDirPath, 'admin/pages/dashboard.php' ),
            ],
            [
                'id'        => 'webAppManifest',
                'menuTitle' => esc_html__( 'Web App Manifest', 'progressify' ),
                'template'  => path_join( Plugin::$pluginDirPath, 'admin/pages/webAppManifest.php' ),
            ],
            [
                'id'        => 'installation',
                'menuTitle' => esc_html__( 'Installation', 'progressify' ),
                'template'  => path_join( Plugin::$pluginDirPath, 'admin/pages/installation.php' ),
            ],
            [
                'id'        => 'offlineUsage',
                'menuTitle' => esc_html__( 'Offline Usage', 'progressify' ),
                'template'  => path_join( Plugin::$pluginDirPath, 'admin/pages/offlineUsage.php' ),
            ],
            [
                'id'        => 'uiComponents',
                'menuTitle' => esc_html__( 'UI Components', 'progressify' ),
                'template'  => path_join( Plugin::$pluginDirPath, 'admin/pages/uiComponents.php' ),
            ],
            [
                'id'        => 'appCapabilities',
                'menuTitle' => esc_html__( 'App Capabilities', 'progressify' ),
                'template'  => path_join( Plugin::$pluginDirPath, 'admin/pages/appCapabilities.php' ),
            ],
            [
                'id'        => 'pushNotifications',
                'menuTitle' => esc_html__( 'Push Notifications', 'progressify' ),
                'template'  => path_join( Plugin::$pluginDirPath, 'admin/pages/pushNotifications.php' ),
            ],
            [
                'id'       => 'changelog',
                'template' => path_join( Plugin::$pluginDirPath, 'admin/pages/changelog.php' ),
            ]
        ];
        if ( \DaftPlug\Progressify\progressify_pro()->is_not_paying() ) {
            $pages[] = [
                'id'       => 'upgradeToPro',
                'template' => path_join( Plugin::$pluginDirPath, 'admin/pages/upgradeToPro.php' ),
            ];
        }
        if ( \DaftPlug\Progressify\progressify_pro()->is_paying() ) {
            $pages[] = [
                'id'       => 'generateMobileApps',
                'template' => path_join( Plugin::$pluginDirPath, 'admin/pages/generateMobileApps__premium_only.php' ),
            ];
        }
        return $pages;
    }

    public function createAdminPage() {
        ?>
<div id="daftplugAdmin" data-slug="<?php 
        echo esc_attr( Plugin::$pluginSlug );
        ?>">
  <div id="daftplugAdminWrapper" class="relative flex h-[calc(100dvh-30px)] bg-gray-50 [&_*::-webkit-scrollbar]:w-2 [&_*::-webkit-scrollbar-thumb]:rounded-full [&_*::-webkit-scrollbar-track]:bg-transparent [&_*::-webkit-scrollbar-thumb]:bg-gray-400 [&_*::-webkit-scrollbar-thumb:hover]:bg-gray-500 -daftplugLoading">
    <?php 
        include_once path_join( Plugin::$pluginDirPath, 'admin/templates/header.php' );
        ?>
    <?php 
        include_once path_join( Plugin::$pluginDirPath, 'admin/templates/sidebar.php' );
        ?>
    <?php 
        include_once path_join( Plugin::$pluginDirPath, 'admin/templates/main.php' );
        ?>
    <?php 
        include_once path_join( Plugin::$pluginDirPath, 'admin/templates/footer.php' );
        ?>
  </div>
</div>
<?php 
    }

    public function registerRoutes() {
        register_rest_route( Plugin::$pluginSlug, '/saveSettings', [
            'methods'             => 'POST',
            'callback'            => [$this, 'saveSettings'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function saveSettings( \WP_REST_Request $request ) {
        if ( !wp_verify_nonce( $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
            return new \WP_Error('invalid_nonce', 'Invalid nonce', [
                'status' => 403,
            ]);
        }
        $newSettings = $request->get_param( 'settings' );
        $topLevelKey = $request->get_param( 'topLevelKey' );
        if ( !is_array( $newSettings ) || !is_string( $topLevelKey ) ) {
            return new \WP_Error('invalid_settings', 'Invalid settings format', [
                'status' => 400,
            ]);
        }
        $currentSettings = Plugin::$settings;
        // Replace the entire top-level key
        $currentSettings[$topLevelKey] = $newSettings[$topLevelKey];
        $saved = update_option( Plugin::$pluginSlug . '_settings', $currentSettings );
        if ( $saved ) {
            return new \WP_REST_Response([
                'status' => 'success',
            ], 200);
        } else {
            return new \WP_Error('save_failed', 'Failed to save settings', [
                'status' => 500,
            ]);
        }
    }

    public function getPostTypes() {
        $excludes = ['attachment'];
        $postTypes = get_post_types( [
            'public' => true,
        ], 'names' );
        foreach ( $excludes as $exclude ) {
            unset($postTypes[$exclude]);
        }
        return array_values( $postTypes );
    }

}
