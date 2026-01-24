<?php

namespace DaftPlug\Progressify;

use DaftPlug\Progressify\Helper\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class Admin {
    public $Dashboard;

    public $WebAppManifest;

    public $Installation;

    public $OfflineUsage;

    public $UiComponents;

    public $AppCapabilities;

    public $PushNotifications;

    public function __construct(
        $Dashboard = null,
        $WebAppManifest = null,
        $Installation = null,
        $OfflineUsage = null,
        $UiComponents = null,
        $AppCapabilities = null,
        $PushNotifications = null
    ) {
        $this->Dashboard = $Dashboard;
        $this->WebAppManifest = $WebAppManifest;
        $this->Installation = $Installation;
        $this->OfflineUsage = $OfflineUsage;
        $this->UiComponents = $UiComponents;
        $this->AppCapabilities = $AppCapabilities;
        $this->PushNotifications = $PushNotifications;
        // Init default settings
        $defaultSettings = [
            'supportAllDevices'                       => 'on',
            'supportedDevices'                        => ['smartphone', 'tablet', 'desktop'],
            'appIcon'                                 => ( get_option( 'site_icon' ) && file_exists( get_attached_file( get_option( 'site_icon' ) ) ) ? get_option( 'site_icon' ) : '' ),
            'appName'                                 => ( get_bloginfo( 'name' ) ?: '' ),
            'shortName'                               => mb_substr(
                ( get_bloginfo( 'name' ) ?: '' ),
                0,
                30,
                'UTF-8'
            ),
            'description'                             => ( get_bloginfo( 'description' ) ?: '' ),
            'startPagePath'                           => '/',
            'displayMode'                             => 'standalone',
            'orientation'                             => 'portrait',
            'themeColor'                              => '#000000',
            'backgroundColor'                         => '#ffffff',
            'installationPromptsText'                 => 'Install Web App',
            'installationPromptsTimeout'              => 2,
            'installationPromptsOverlayBanner'        => 'on',
            'installationPromptsOverlayBannerMessage' => 'Get our web app. It won\'t take up space on your device.',
            'offlineCacheStrategy'                    => 'NetworkFirst',
            'offlineCacheExpirationTime'              => 10,
            'scrollProgressBar'                       => 'off',
            'pageLoader'                              => 'on',
            'pageLoaderType'                          => 'default',
            'inactiveBlur'                            => 'off',
            'shareButton'                             => 'off',
            'shareButtonPosition'                     => 'bottom-right',
            'persistentStorage'                       => 'off',
            'urlProtocolHandler'                      => 'off',
            'urlProtocolHandlerProtocol'              => '',
            'urlProtocolHandlerUrl'                   => '',
            'webShareTarget'                          => 'off',
            'webShareTargetAction'                    => '',
            'webShareTargetUrlQuery'                  => '',
            'idleDetection'                           => 'off',
            'idleDetectionThreshold'                  => 10,
            'pushButton'                              => 'on',
            'pushButtonPosition'                      => 'bottom-right',
            'pushButtonBehavior'                      => 'shown',
            'pushControlsLoggedInOnly'                => 'off',
            'pushTimeToLive'                          => 2419200,
            'pushBatchSize'                           => 1000,
        ];
        // Get existing settings
        $existingSettings = get_option( 'progressify_settings', [] );
        // Add default settings (only adds if option doesn't exist)
        add_option( 'progressify_settings', $defaultSettings );
        // Handle plugin update - add any new default settings that don't exist yet
        if ( get_transient( 'progressify_updated' ) ) {
            $currentSettings = get_option( 'progressify_settings', [] );
            $allDefaults = ( \DaftPlug\Progressify\progressify_pro()->is__premium_only() ? array_merge( $defaultSettings, $premiumSettings ?? [] ) : $defaultSettings );
            // Only add settings that don't exist, preserving user's existing values
            $newSettings = array_diff_key( $allDefaults, $currentSettings );
            if ( !empty( $newSettings ) ) {
                update_option( 'progressify_settings', array_merge( $currentSettings, $newSettings ) );
            }
            delete_transient( 'progressify_updated' );
        }
        add_filter( 'plugin_action_links_' . PROGRESSIFY_BASENAME, [$this, 'addPluginActionLinks'] );
        register_activation_hook( PROGRESSIFY_FILE, [$this, 'onActivate'] );
        add_action(
            'upgrader_process_complete',
            [$this, 'onUpdate'],
            10,
            2
        );
        register_deactivation_hook( PROGRESSIFY_FILE, [$this, 'onDeactivate'] );
        \DaftPlug\Progressify\progressify_pro()->add_action( 'after_uninstall', [$this, 'onUninstall'] );
        add_action( 'admin_enqueue_scripts', [$this, 'loadAssets'] );
        add_action( 'rest_api_init', [$this, 'registerRoutes'] );
        add_action( 'admin_menu', [$this, 'addMenuPages'] );
        \DaftPlug\Progressify\progressify_pro()->add_filter( 'pricing_url', [$this, 'customizePricingUrl'] );
        \DaftPlug\Progressify\progressify_pro()->add_filter(
            'is_submenu_visible',
            [$this, 'showContactOrSupportForum'],
            10,
            2
        );
        if ( \DaftPlug\Progressify\progressify_pro()->is_premium() ) {
            \DaftPlug\Progressify\progressify_pro()->add_filter( 'connect/before', [$this, 'customizeActivationScreen'] );
        }
    }

    public function customizeActivationScreen( $activation_state ) {
        $pluginIconUrl = esc_url( plugins_url( 'assets/media/icons/logo.png', PROGRESSIFY_FILE ) );
        echo '
      <script>
        document.addEventListener("DOMContentLoaded", function() {
          const pluginIconUrl = "' . esc_js( $pluginIconUrl ) . '";
          const pluginIconImg = document.querySelector("#fs_connect .fs-header .fs-plugin-icon img");
          if (pluginIconImg) {
            pluginIconImg.src = pluginIconUrl;
          }
        });
      </script>
    ';
        if ( $activation_state['is_license_activation'] ) {
            $envatoPurchaseCode = get_option( 'daftplug_progressify_license_key' );
            $migrateEnvatoLicenseUrl = '';
            if ( $envatoPurchaseCode !== false && $envatoPurchaseCode !== '' ) {
                $migrateEnvatoLicenseUrl = "https://daftplug.com/migrate-envato-license/?purchaseCode={$envatoPurchaseCode}";
            }
            echo '
        <style>
          #fs_connect {
            width: 530px;
            margin: 80px auto 20px;
          }

          #fs_connect .fs-box-container {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            border-radius: 0.75rem;
          }

          #fs_connect .fs-content {
            padding: 20px;
          }

          #fs_connect .fs-header .fs-plugin-icon {
            top: -50px;
          }

          #fs_connect .fs-license-key-container {
            width: auto;
            margin-top: 15px;
          }

          #fs_connect #fs_license_key {
            padding: 0.5rem 0.75rem;
            width: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            color: #000000;
            background-color: #ffffff;
            line-height: 1.25rem;
          }

          #fs_connect #fs_license_key:focus {
            border-color: #3b82f6;
            outline: none;
          }

          #fs_connect .dashicons-admin-network {
            display: none;
          }

          #fs_connect a.show-license-resend-modal,
          #fs_connect #license_issues_link {
            margin-top: 5px;
            font-size: 0.75rem;
            line-height: 1.25rem;
            color: #6b7280;
            cursor: pointer;
            text-decoration: none;
            outline: none;
          }

          #fs_connect a.show-license-resend-modal:hover,
          #fs_connect #license_issues_link:hover {
            color: #374151;
            text-decoration: underline;
          }

          #fs_connect .fs-actions .button-primary {
            padding: 0.625rem 1.5rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
            font-weight: 600;
            border-radius: 0.5rem;
            background-color: #2563eb;
            color: #ffffff;
            cursor: pointer;
            height: auto;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
          }

          #fs_connect .fs-actions .button-primary:hover {
            background-color: #1d4ed8;
          }

          #fs_connect .fs-actions .button-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
          }

          #fs_connect .migrateEnvatoBtn {
            width: 100%;
            margin-top: 8px;
            padding: 0.625rem 1.5rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
            font-weight: 500;
            border-radius: 0.5rem;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 0.375rem;
            border: 1px solid #e5e7eb;
            background-color: #ffffff;
            color: #1f2937;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            text-decoration: none !important;
            cursor: pointer;
            box-sizing: border-box;
          }

          #fs_connect .migrateEnvatoBtn:hover {
            background-color: #f9fafb;
            text-decoration: none !important;
          }

          #fs_connect .migrateEnvatoBtn svg {
            width: 1rem;
            height: auto;
            border-radius: 4px;
          }
        </style>
        <script>
          document.addEventListener("DOMContentLoaded", function() {
            const migrateEnvatoLicenseUrl = "' . esc_js( $migrateEnvatoLicenseUrl ) . '";
            const activateButton = document.querySelector(".button.button-primary");
            if (activateButton && migrateEnvatoLicenseUrl) {
              activateButton.insertAdjacentHTML("afterend", `
                <a class="migrateEnvatoBtn" href="' . esc_attr( $migrateEnvatoLicenseUrl ) . '" target="_blank" rel="noopener noreferrer">
                  <svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 472 472"> <defs> <style> .cls-1 { fill: #87e64b; } .cls-2 { fill: #1d1d1b; } </style> </defs> <g> <g id="katman_1"> <rect class="cls-1" width="472" height="472" rx="25.3" ry="25.3"/> <g> <path class="cls-2" d="M253.3,423.8c9.3,0,16.8-7.5,16.8-16.8s-7.5-16.8-16.8-16.8-16.8,7.5-16.8,16.8,7.5,16.8,16.8,16.8Z"/> <path class="cls-2" d="M349.8,292.6l-94.6,10.1c-1.7.2-2.6-2-1.2-3.1l92.6-72.1c6-4.9,9.8-12.6,8.2-20.8-1.6-12.6-12-20.8-25.1-19.1l-100.6,14.7c-1.8.3-2.7-2-1.3-3.1l99.7-76.2c19.7-15.3,21.3-45.4,3.3-62.9-16.4-16.4-42.6-15.9-59,.5L110.9,224.3c-6,6.6-8.7,15.3-7.1,24.6,2.7,14.8,17.5,24.6,32.3,21.9l86.6-17.7c1.9-.4,2.9,2.1,1.3,3.2l-96.1,61.5c-12,7.7-17.5,21.3-13.7,35,3.8,18,21.9,28.4,39.4,24.1l143.7-35.4c1.6-.4,2.8,1.5,1.8,2.8l-22.4,27.7c-6,7.7,3.8,18,12,12l73.8-60.7c13.1-10.9,4.4-32.3-12.6-30.6h0Z"/> </g> </g> </g> </svg>
                  Migrate Envato License
                </a>
              `);
            }
          });
        </script>
      ';
        }
    }

    public function customizePricingUrl( $url ) {
        return Utils::getPricingUrl();
    }

    public function showContactOrSupportForum( $is_visible, $menu_id ) {
        if ( $menu_id === 'contact' ) {
            return \DaftPlug\Progressify\progressify_pro()->can_use_premium_code();
        }
        if ( $menu_id === 'support' ) {
            return !\DaftPlug\Progressify\progressify_pro()->can_use_premium_code();
        }
        return $is_visible;
    }

    public function onActivate() {
        wp_safe_redirect( esc_url( admin_url( 'admin.php?page=progressify' ) ) );
        exit;
    }

    public function onUpdate( $upgraderObject, $options ) {
        if ( $options['action'] == 'update' && $options['type'] == 'plugin' && isset( $options['plugins'] ) ) {
            foreach ( $options['plugins'] as $plugin ) {
                if ( $plugin == PROGRESSIFY_BASENAME ) {
                    set_transient( 'progressify_updated', 'yes', 3600 );
                }
            }
        }
    }

    public function onDeactivate() {
        flush_rewrite_rules();
    }

    public function onUninstall() {
        delete_option( 'progressify_settings' );
    }

    public function addPluginActionLinks( $links ) {
        $links['upgrade'] = '<a href="' . Utils::getPricingUrl() . '" target="_blank" rel="noopener noreferrer" style="color:#2563eb;font-weight:700;display:inline-flex;align-items:center;gap:4px;">' . __( 'Upgrade to Pro 🚀', 'progressify' ) . '</a>';
        $links['settings'] = '<a href="' . esc_url( admin_url( 'admin.php?page=progressify' ) ) . '">' . __( 'Settings', 'progressify' ) . '</a>';
        return $links;
    }

    public function addMenuPages() {
        add_menu_page(
            'Progressify',
            'Progressify',
            'manage_options',
            'progressify',
            [$this, 'renderDashboardPage'],
            plugins_url( 'assets/media/icons/menu.png', PROGRESSIFY_FILE ),
            55
        );
        add_submenu_page(
            'progressify',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'progressify-dashboard',
            [$this, 'renderDashboardPage'],
            1
        );
        add_submenu_page(
            'progressify',
            'Push Notifications',
            'Push Notifications',
            'manage_options',
            'progressify-push-notifications',
            [$this, 'renderPushNotificationsPage'],
            2
        );
        add_submenu_page(
            'progressify',
            'Settings',
            'Settings',
            'manage_options',
            'progressify-settings',
            [$this, 'renderSettingsPage'],
            3
        );
        remove_submenu_page( 'progressify', 'progressify' );
        $this->addMenuSeparators();
    }

    private function addMenuSeparators() {
        global $menu;
        $position = null;
        foreach ( $menu as $key => $item ) {
            if ( isset( $item[2] ) && $item[2] === 'progressify' ) {
                $position = $key;
                break;
            }
        }
        if ( $position !== null ) {
            if ( !isset( $menu[(int) ($position - 1)] ) ) {
                $menu[(int) ($position - 1)] = [
                    '',
                    'read',
                    'separator-progressify-top',
                    '',
                    'wp-menu-separator progressify'
                ];
            }
            if ( !isset( $menu[(int) ($position + 1)] ) ) {
                $menu[(int) ($position + 1)] = [
                    '',
                    'read',
                    'separator-progressify-bottom',
                    '',
                    'wp-menu-separator progressify'
                ];
            }
            ksort( $menu );
        }
    }

    public function loadAssets( $hook ) {
        wp_register_script(
            'progressify-upgrade-menu-item-edit',
            false,
            [],
            PROGRESSIFY_VERSION,
            true
        );
        wp_enqueue_script( 'progressify-upgrade-menu-item-edit' );
        $js = "\r\n        document.addEventListener('DOMContentLoaded', function () {\r\n          const fsUpgradeItems = document.querySelectorAll(\r\n            'span.fs-submenu-item.pricing.upgrade-mode'\r\n          );\r\n\r\n          fsUpgradeItems.forEach(function(fsUpgradeItem) {\r\n            fsUpgradeItem.textContent = 'Upgrade to Pro 🚀';\r\n            fsUpgradeItem.style.color = '#fff';\r\n            fsUpgradeItem.style.fontWeight = '500';\r\n            fsUpgradeItem.style.fontSize = '12px';\r\n            fsUpgradeItem.style.lineHeight = '1';\r\n            fsUpgradeItem.style.background = '#155dfc';\r\n            fsUpgradeItem.style.padding = '9px';\r\n            fsUpgradeItem.style.display = 'flex';\r\n            fsUpgradeItem.style.alignItems = 'center';\r\n            fsUpgradeItem.style.justifyContent = 'center';\r\n            fsUpgradeItem.style.borderRadius = '6px';\r\n            fsUpgradeItem.style.border = '1px solid transparent';\r\n            fsUpgradeItem.style.textDecoration = 'none';\r\n            fsUpgradeItem.style.boxShadow = 'none';\r\n          });\r\n        });\r\n      ";
        wp_add_inline_script( 'progressify-upgrade-menu-item-edit', $js );
        if ( $hook && strpos( $hook, 'progressify' ) !== false ) {
            remove_all_actions( 'admin_notices' );
            remove_all_actions( 'all_admin_notices' );
            $dependencies = [];
            $dependencies[] = 'wp-i18n';
            $dependencies[] = 'jquery';
            // load admin styles and scripts
            wp_enqueue_style(
                'progressify-admin',
                plugins_url( 'assets/css/admin.min.css', PROGRESSIFY_FILE ),
                [],
                PROGRESSIFY_VERSION
            );
            // Load admin script
            wp_enqueue_script(
                'progressify-admin',
                plugins_url( 'assets/js/admin.min.js', PROGRESSIFY_FILE ),
                $dependencies,
                PROGRESSIFY_VERSION,
                true
            );
            wp_set_script_translations( 'progressify-admin', 'progressify' );
            $dependencies[] = 'progressify-admin';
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
            wp_localize_script( 'progressify-admin', 'progressify_admin_js_vars', apply_filters( 'progressify_admin_js_vars', [
                'siteName'     => get_bloginfo( 'name' ),
                'homeUrl'      => Utils::getHomeUrl( '/', false ),
                'pluginDirUrl' => PROGRESSIFY_DIR_URL,
                'iconUrl'      => $this->WebAppManifest::getPwaIconUrl( 'maskable', 180 ),
                'adminUrl'     => trailingslashit( admin_url( '/', 'https' ) ),
                'pricingUrl'   => Utils::getPricingUrl(),
                'hasActivePro' => \DaftPlug\Progressify\progressify_pro()->can_use_premium_code(),
                'settings'     => get_option( 'progressify_settings', [] ),
            ] ) );
        }
    }

    public function renderPage( $pageId ) {
        ?>
<style>
#wpfooter {
  display: none !important;
}

#wpbody-content {
  padding-bottom: 0 !important;
}
</style>
<div id="daftplugAdmin">
  <div id="daftplugAdminWrapper" class="relative flex flex-col -ml-2.5 sm:-ml-5 [&_*::-webkit-scrollbar]:w-2 [&_*::-webkit-scrollbar-thumb]:rounded-full [&_*::-webkit-scrollbar-track]:bg-transparent [&_*::-webkit-scrollbar-thumb]:bg-gray-400 [&_*::-webkit-scrollbar-thumb:hover]:bg-gray-500 -daftplugLoading">
    <main id="content" class="flex flex-col w-full py-5 px-2 sm:px-5">
      <?php 
        include_once path_join( PROGRESSIFY_DIR_PATH, 'includes/admin/pages/' . $pageId . '.php' );
        ?>
    </main>
  </div>
</div>
<?php 
    }

    public function renderDashboardPage() {
        return $this->renderPage( 'dashboard' );
    }

    public function renderPushNotificationsPage() {
        return $this->renderPage( 'push-notifications' );
    }

    public function renderSettingsPage() {
        return $this->renderPage( 'settings' );
    }

    public function registerRoutes() {
        register_rest_route( 'progressify/v1', '/settings', [
            'methods'             => 'PUT',
            'callback'            => [$this, 'updateSettings'],
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
        ] );
    }

    public function updateSettings( \WP_REST_Request $request ) {
        if ( !wp_verify_nonce( $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
            return new \WP_Error('invalid_nonce', 'Invalid nonce', [
                'status' => 403,
            ]);
        }
        $newSettings = $request->get_param( 'settings' );
        if ( !is_array( $newSettings ) ) {
            return new \WP_Error('invalid_settings', 'Invalid settings format', [
                'status' => 400,
            ]);
        }
        $currentSettings = get_option( 'progressify_settings', [] );
        $settings = wp_parse_args( $newSettings, $currentSettings );
        $saved = update_option( 'progressify_settings', $settings );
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
