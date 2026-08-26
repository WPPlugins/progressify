<?php
if (!defined('ABSPATH')) {
  exit();
} ?>


<div class="max-w-6xl 2xl:max-w-7xl w-full mx-auto flex flex-col lg:flex-row bg-white border border-gray-200 shadow-sm rounded-xl" data-dp-tabs='{
  "useHash": true
}'>
  <nav class="w-full lg:w-56 xl:w-64 shrink-0 bg-gray-50 max-lg:rounded-t-xl lg:rounded-s-xl" role="tablist">
    <div class="flex lg:flex-col justify-center lg:justify-start gap-1 p-5 lg:sticky lg:top-24 overflow-x-auto lg:overflow-visible [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
      <button type="button" class="data-[active]:bg-gray-200 data-[active]:text-gray-900 data-[active]:font-medium py-2 px-2.5 lg:px-3 inline-flex shrink-0 lg:w-full whitespace-nowrap items-center justify-center lg:justify-start gap-x-2 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg cursor-pointer disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden" data-dp-tab-toggle="general">
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
          <circle cx="12" cy="12" r="3" />
        </svg>
        <span class="hidden lg:block"><?php esc_html_e('General', 'progressify'); ?></span>
      </button>
      <button type="button" class="data-[active]:bg-gray-200 data-[active]:text-gray-900 data-[active]:font-medium py-2 px-2.5 lg:px-3 inline-flex shrink-0 lg:w-full whitespace-nowrap items-center justify-center lg:justify-start gap-x-2 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg cursor-pointer disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden" data-dp-tab-toggle="web-app-manifest">
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M15 12h-5" />
          <path d="M15 8h-5" />
          <path d="M19 17V5a2 2 0 0 0-2-2H4" />
          <path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3" />
        </svg>
        <span class="hidden lg:block"><?php esc_html_e('Web App Manifest', 'progressify'); ?></span>
      </button>
      <button type="button" class="data-[active]:bg-gray-200 data-[active]:text-gray-900 data-[active]:font-medium py-2 px-2.5 lg:px-3 inline-flex shrink-0 lg:w-full whitespace-nowrap items-center justify-center lg:justify-start gap-x-2 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg cursor-pointer disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden" data-dp-tab-toggle="installation">
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10" />
          <path d="M8 12h8" />
          <path d="M12 8v8" />
        </svg>
        <span class="hidden lg:block"><?php esc_html_e('Installation', 'progressify'); ?></span>
      </button>
      <button type="button" class="data-[active]:bg-gray-200 data-[active]:text-gray-900 data-[active]:font-medium py-2 px-2.5 lg:px-3 inline-flex shrink-0 lg:w-full whitespace-nowrap items-center justify-center lg:justify-start gap-x-2 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg cursor-pointer disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden" data-dp-tab-toggle="offline-usage">
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 20h.01" />
          <path d="M8.5 16.429a5 5 0 0 1 7 0" />
          <path d="M5 12.859a10 10 0 0 1 5.17-2.69" />
          <path d="M19 12.859a10 10 0 0 0-2.007-1.523" />
          <path d="M2 8.82a15 15 0 0 1 4.177-2.643" />
          <path d="M22 8.82a15 15 0 0 0-11.288-3.764" />
          <path d="m2 2 20 20" />
        </svg>
        <span class="hidden lg:block"><?php esc_html_e('Offline Usage', 'progressify'); ?></span>
      </button>
      <button type="button" class="data-[active]:bg-gray-200 data-[active]:text-gray-900 data-[active]:font-medium py-2 px-2.5 lg:px-3 inline-flex shrink-0 lg:w-full whitespace-nowrap items-center justify-center lg:justify-start gap-x-2 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg cursor-pointer disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden" data-dp-tab-toggle="ui-components">
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M15.536 11.293a1 1 0 0 0 0 1.414l2.376 2.377a1 1 0 0 0 1.414 0l2.377-2.377a1 1 0 0 0 0-1.414l-2.377-2.377a1 1 0 0 0-1.414 0z" />
          <path d="M2.297 11.293a1 1 0 0 0 0 1.414l2.377 2.377a1 1 0 0 0 1.414 0l2.377-2.377a1 1 0 0 0 0-1.414L6.088 8.916a1 1 0 0 0-1.414 0z" />
          <path d="M8.916 17.912a1 1 0 0 0 0 1.415l2.377 2.376a1 1 0 0 0 1.414 0l2.377-2.376a1 1 0 0 0 0-1.415l-2.377-2.376a1 1 0 0 0-1.414 0z" />
          <path d="M8.916 4.674a1 1 0 0 0 0 1.414l2.377 2.376a1 1 0 0 0 1.414 0l2.377-2.376a1 1 0 0 0 0-1.414l-2.377-2.377a1 1 0 0 0-1.414 0z" />
        </svg>
        <span class="hidden lg:block"><?php esc_html_e('UI Components', 'progressify'); ?></span>
      </button>
      <button type="button" class="data-[active]:bg-gray-200 data-[active]:text-gray-900 data-[active]:font-medium py-2 px-2.5 lg:px-3 inline-flex shrink-0 lg:w-full whitespace-nowrap items-center justify-center lg:justify-start gap-x-2 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg cursor-pointer disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden" data-dp-tab-toggle="app-capabilities">
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" />
        </svg>
        <span class="hidden lg:block"><?php esc_html_e('App Capabilities', 'progressify'); ?></span>
      </button>
      <button type="button" class="data-[active]:bg-gray-200 data-[active]:text-gray-900 data-[active]:font-medium py-2 px-2.5 lg:px-3 inline-flex shrink-0 lg:w-full whitespace-nowrap items-center justify-center lg:justify-start gap-x-2 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg cursor-pointer disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden" data-dp-tab-toggle="push-notifications">
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.268 21a2 2 0 0 0 3.464 0" />
          <path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326" />
        </svg>
        <span class="hidden lg:block"><?php esc_html_e('Push Notifications', 'progressify'); ?></span>
      </button>
    </div>
  </nav>
  <div class="min-w-0 grow">
    <section class="space-y-5 w-full hidden data-[active=true]:block animate-[pageFade_.15s]" data-dp-tab-content="general">
      <?php include_once path_join(PROGRESSIFY_DIR_PATH, 'includes/admin/views/settings-general.php'); ?>
    </section>
    <section class="space-y-5 w-full hidden data-[active=true]:block animate-[pageFade_.15s]" data-dp-tab-content="web-app-manifest">
      <?php include_once path_join(PROGRESSIFY_DIR_PATH, 'includes/admin/views/settings-web-app-manifest.php'); ?>
    </section>
    <section class="space-y-5 w-full hidden data-[active=true]:block animate-[pageFade_.15s]" data-dp-tab-content="installation">
      <?php include_once path_join(PROGRESSIFY_DIR_PATH, 'includes/admin/views/settings-installation.php'); ?>
    </section>
    <section class="space-y-5 w-full hidden data-[active=true]:block animate-[pageFade_.15s]" data-dp-tab-content="offline-usage">
      <?php include_once path_join(PROGRESSIFY_DIR_PATH, 'includes/admin/views/settings-offline-usage.php'); ?>
    </section>
    <section class="space-y-5 w-full hidden data-[active=true]:block animate-[pageFade_.15s]" data-dp-tab-content="ui-components">
      <?php include_once path_join(PROGRESSIFY_DIR_PATH, 'includes/admin/views/settings-ui-components.php'); ?>
    </section>
    <section class="space-y-5 w-full hidden data-[active=true]:block animate-[pageFade_.15s]" data-dp-tab-content="app-capabilities">
      <?php include_once path_join(PROGRESSIFY_DIR_PATH, 'includes/admin/views/settings-app-capabilities.php'); ?>
    </section>
    <section class="space-y-5 w-full hidden data-[active=true]:block animate-[pageFade_.15s]" data-dp-tab-content="push-notifications">
      <?php include_once path_join(PROGRESSIFY_DIR_PATH, 'includes/admin/views/settings-push-notifications.php'); ?>
    </section>
  </div>
</div>