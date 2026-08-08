<?php

namespace DaftPlug\Progressify\Admin;

use DaftPlug\Progressify\Features\WebAppManifest\PwaAssets;
use DaftPlug\Progressify\Helpers\Utils;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
class UI {
    public function __construct() {
        add_filter( 'plugin_action_links_' . PROGRESSIFY_BASENAME, [$this, 'addPluginActionLinks'] );
        add_action( 'admin_enqueue_scripts', [$this, 'loadAssets'] );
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

          #fs_connect .fs-license-key-container {
            width: auto;
            margin-top: 15px;
          }

          #fs_connect .fs-header .fs-plugin-icon {
            top: -50px;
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
        </style>
      ';
        }
    }

    public function customizePricingUrl( $url ) {
        return Utils::getUpgradeUrl();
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

    public function addPluginActionLinks( $links ) {
        $links['upgrade'] = '<a href="' . Utils::getUpgradeUrl() . '" target="_blank" rel="noopener noreferrer" style="color:#2563eb;font-weight:700;display:inline-flex;align-items:center;gap:4px;">' . __( 'Upgrade to Pro 🚀', 'progressify' ) . '</a>';
        $links['settings'] = '<a href="' . esc_url( admin_url( 'admin.php?page=progressify' ) ) . '">' . __( 'Settings', 'progressify' ) . '</a>';
        return $links;
    }

    public function addMenuPages() {
        $menu_label = 'Progressify';
        add_menu_page(
            $menu_label,
            $menu_label,
            'manage_options',
            'progressify',
            [$this, 'renderOverviewPage'],
            plugins_url( 'assets/media/icons/menu.png', PROGRESSIFY_FILE ),
            55
        );
        add_submenu_page(
            'progressify',
            'Overview',
            'Overview',
            'manage_options',
            'progressify-overview',
            [$this, 'renderOverviewPage'],
            1
        );
        add_submenu_page(
            'progressify',
            'Settings',
            'Settings',
            'manage_options',
            'progressify-settings',
            [$this, 'renderSettingsPage'],
            2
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
        $js = "\r\n        document.addEventListener('DOMContentLoaded', function () {\r\n          const fsUpgradeItems = document.querySelectorAll(\r\n            'span.fs-submenu-item.pricing.upgrade-mode'\r\n          );\r\n\r\n          fsUpgradeItems.forEach(function(fsUpgradeItem) {\r\n            const parentLink = fsUpgradeItem.closest('a');\r\n\r\n            fsUpgradeItem.textContent = 'Upgrade to Pro 🚀';\r\n            fsUpgradeItem.style.color = '#fff';\r\n            fsUpgradeItem.style.fontWeight = '500';\r\n            fsUpgradeItem.style.fontSize = '12px';\r\n            fsUpgradeItem.style.lineHeight = '1';\r\n            fsUpgradeItem.style.background = '#155dfc';\r\n            fsUpgradeItem.style.padding = '9px';\r\n            fsUpgradeItem.style.display = 'flex';\r\n            fsUpgradeItem.style.alignItems = 'center';\r\n            fsUpgradeItem.style.justifyContent = 'center';\r\n            fsUpgradeItem.style.borderRadius = '6px';\r\n            fsUpgradeItem.style.border = '1px solid transparent';\r\n            fsUpgradeItem.style.textDecoration = 'none';\r\n            fsUpgradeItem.style.boxShadow = 'none';\r\n          });\r\n        });\r\n      ";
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
                'upgradeUrl'   => Utils::getUpgradeUrl(),
                'pluginDirUrl' => PROGRESSIFY_DIR_URL,
                'iconUrl'      => PwaAssets::getPwaIconUrl( 'maskable', 180 ),
                'adminUrl'     => trailingslashit( admin_url( '/', 'https' ) ),
                'hasActivePro' => \DaftPlug\Progressify\progressify_pro()->can_use_premium_code(),
                'settings'     => get_option( 'progressify_settings', [] ),
            ] ) );
        }
    }

    public function renderPage( $pageId ) {
        ?>
<style id="progressify-admin-css">
#wpfooter {
  display: none !important;
}

#wpbody-content {
  padding-top: 0 !important;
  padding-bottom: 0 !important;
}
</style>
<div id="daftplugAdmin">
  <div id="daftplugAdminWrapper" class="relative flex flex-col min-h-[calc(100vh-46px)] md:min-h-[calc(100vh-32px)] -ml-2.5 sm:-ml-5 [&_*::-webkit-scrollbar]:w-2 [&_*::-webkit-scrollbar-thumb]:rounded-full [&_*::-webkit-scrollbar-track]:bg-transparent [&_*::-webkit-scrollbar-thumb]:bg-gray-400 [&_*::-webkit-scrollbar-thumb:hover]:bg-gray-500 -daftplugLoading">
    <header id="header" class="sticky w-full bg-white top-0 md:top-8 z-[9999] border-b border-gray-200 shadow-lg">
      <div class="flex items-center justify-between w-full py-1.5 px-2 sm:px-5">
        <a href="<?php 
        echo esc_url( admin_url( 'admin.php?page=progressify' ) );
        ?>" class="flex items-center gap-2">
          <img src="<?php 
        echo esc_url( plugins_url( 'assets/media/icons/logo.png', PROGRESSIFY_FILE ) );
        ?>" alt="Progressify Logo" class="size-10">
          <span class="hidden md:block text-base font-semibold text-gray-800">
            <?php 
        esc_html_e( 'Progressify', 'progressify' );
        ?>
            <?php 
        ?>
          </span>
        </a>
        <?php 
        ?>
        <a id="upgradeToProButton" href="<?php 
        echo esc_url( Utils::getUpgradeUrl() );
        ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs md:text-sm font-medium px-3.5 py-2 rounded-lg bg-blue-600 text-gray-50 hover:bg-blue-700">
          <span class="hidden md:block">
            <?php 
        esc_html_e( 'Upgrade to Pro', 'progressify' );
        ?>
          </span>
          🚀
        </a>
        <?php 
        ?>
      </div>
    </header>
    <main id="content" class="flex flex-col w-full py-5 px-2 sm:px-5">
      <?php 
        include_once path_join( PROGRESSIFY_DIR_PATH, 'includes/admin/views/' . $pageId . '.php' );
        ?>
    </main>
    <footer id="footer" class="mt-auto w-full">
      <div class="flex items-center justify-between w-full pb-3 px-2 sm:px-5">
        <span class="text-xs sm:text-sm text-gray-500">
          © <?php 
        echo date( 'Y' );
        ?> <a href="https://daftplug.com/" target="_blank" rel="noopener noreferrer" class="hover:text-blue-600 focus:outline-hidden focus:underline">DaftPlug</a>. <?php 
        esc_html_e( 'All rights reserved.', 'progressify' );
        ?>
        </span>
        <ul>
          <li class="m-0 p-0 inline-block relative pe-5 text-xs sm:text-sm text-text-gray-500 align-middle last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-2 before:-translate-y-1/2 before:w-px before:h-3.5 before:rotate-12 before:bg-gray-400">
            <a class="hover:text-blue-600 focus:outline-hidden focus:underline" href="<?php 
        echo esc_url( Utils::getUpgradeUrl() );
        ?>">
              About
            </a>
          </li>
          <?php 
        ?>
          <li class="m-0 p-0 inline-block relative pe-5 text-xs sm:text-sm text-text-gray-500 align-middle last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-2 before:-translate-y-1/2 before:w-px before:h-3.5 before:rotate-12 before:bg-gray-400">
            <a class="hover:text-blue-600 focus:outline-hidden focus:underline" href="<?php 
        echo esc_url( 'https://wordpress.org/support/plugin/progressify/' );
        ?>">
              Support Forum
            </a>
          </li>
          <?php 
        ?>
        </ul>
      </div>
    </footer>
  </div>
</div>
<?php 
    }

    public function renderOverviewPage() {
        return $this->renderPage( 'overview' );
    }

    public function renderSettingsPage() {
        return $this->renderPage( 'settings' );
    }

}
