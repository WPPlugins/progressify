<?php

use DaftPlug\Progressify\Plugin;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
?>
<aside id="sidebar" class="data-[open=true]:translate-x-0 data-[open=true]:z-[9999] transition-[transform] -translate-x-full duration-300 transform w-[225px] absolute h-[calc(100dvh-32px)] inset-y-0 start-0 xl:z-[50] bg-white border-e border-gray-200 xl:block xl:translate-x-0 xl:end-auto xl:bottom-0" data-dp-overlay="#sidebar">
  <div class="flex flex-col h-full max-h-full py-3">
    <header class="h-[46px] mt-0 mx-6 mb-4">
      <!-- Logo -->
      <a class="flex items-center gap-x-2 flex-none rounded-xl text-xl font-semibold focus:outline-none [&.disabled]:pointer-events-none [&.disabled]:opacity-50" aria-label="<?php 
echo esc_attr( ucfirst( Plugin::$pluginSlug ) );
?>" href="#/dashboard" id="daftplugAdminLogo">
        <img class="flex-none" src="<?php 
echo esc_url( plugins_url( 'admin/assets/media/icons/logo.png', Plugin::$pluginFile ) );
?>" alt="<?php 
echo esc_attr( ucfirst( Plugin::$pluginSlug ) );
?>" />
        <span class="flex-none text-xl font-semibold"><?php 
echo esc_html( ucfirst( Plugin::$pluginSlug ) );
?></span>
      </a>
      <!-- End Logo -->
    </header>

    <!-- Content -->
    <div class="h-[calc(100%-35px)] xl:h-[calc(100%-93px)] overflow-y-auto">
      <!-- Nav -->
      <nav class="pb-3 w-full flex flex-col flex-wrap" id="daftplugAdminMenu">
        <ul>
          <?php 
foreach ( $this->adminPages() as $page ) {
    ?>
          <?php 
    if ( isset( $page['menuTitle'] ) ) {
        ?>
          <!-- Page Link -->
          <li class="px-5 mb-1.5">
            <a class="w-full flex items-center gap-x-2 py-2 px-2.5 text-sm text-gray-800 rounded-lg hover:bg-gray-100 focus:outline-none focus:bg-gray-100 data-[active=true]:bg-neutral-100 [&.disabled]:pointer-events-none [&.disabled]:opacity-50" href="#/<?php 
        echo esc_attr( $page['id'] );
        ?>" data-page-id="<?php 
        echo esc_attr( $page['id'] );
        ?>">
              <svg class="size-5 flex-shrink-0">
                <use href="#icon<?php 
        echo esc_attr( ucfirst( $page['id'] ) );
        ?>"></use>
              </svg>
              <?php 
        echo esc_html( $page['menuTitle'] );
        ?>
            </a>
          </li>
          <!-- End Page Link -->
          <?php 
    }
    ?>
          <?php 
}
?>
          <?php 
?>
          <!-- Upgrade to Pro Link -->
          <li class="px-5 mb-0">
            <a class="w-full flex items-center gap-x-2 py-2 px-2.5 text-sm text-gray-800 rounded-lg hover:bg-gray-100 focus:outline-none focus:bg-gray-100 data-[active=true]:bg-neutral-100 [&.disabled]:pointer-events-none [&.disabled]:opacity-50" href="#/upgradeToPro" data-page-id="upgradeToPro">
              <svg class="size-5 flex-shrink-0 stroke-blue-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z" />
                <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z" />
                <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0" />
                <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5" />
              </svg>
              <span class="text-blue-600 font-semibold flex items-center gap-1">
                <?php 
esc_html_e( 'Upgrade to ', 'progressify' );
?>
                <span class="inline-flex items-center gap-1.5 py-[3px] px-1.5 rounded-lg text-[11px] leading-none font-medium bg-blue-600 text-white">Pro</span>
              </span>
            </a>
          </li>
          <!-- End Upgrade to Pro Link -->
          <?php 
?>
        </ul>
        <div class="m-5 h-px bg-gray-200"></div>
        <ul>
          <?php 
if ( \DaftPlug\Progressify\progressify_pro()->is_registered() ) {
    ?>
          <li class="px-5">
            <a class="w-full flex items-center gap-x-2 py-2 px-2.5 text-sm text-gray-800 rounded-lg hover:bg-gray-100 focus:outline-none focus:bg-gray-100 data-[active=true]:bg-neutral-100 [&.disabled]:pointer-events-none [&.disabled]:opacity-50" href="<?php 
    echo esc_url( \DaftPlug\Progressify\progressify_pro()->get_account_url() );
    ?>">
              <svg class="size-4 flex-shrink-0 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
              </svg>
              <?php 
    esc_html_e( 'Account', 'progressify' );
    ?>
            </a>
          </li>
          <?php 
}
?>
          <li class="px-5 mb-1.5">
            <a class="w-full flex items-center gap-x-2 py-2 px-2.5 text-sm text-gray-800 rounded-lg hover:bg-gray-100 focus:outline-none focus:bg-gray-100 data-[active=true]:bg-neutral-100 [&.disabled]:pointer-events-none [&.disabled]:opacity-50" href="<?php 
echo esc_url( \DaftPlug\Progressify\progressify_pro()->contact_url() );
?>">
              <svg class="size-4 flex-shrink-0 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                <path d="M12 17h.01"></path>
              </svg>
              <?php 
esc_html_e( 'Contact Us', 'progressify' );
?>
            </a>
          </li>
          <li class="px-5">
            <a class="w-full flex items-center gap-x-2 py-2 px-2.5 text-sm text-gray-800 rounded-lg hover:bg-gray-100 focus:outline-none focus:bg-gray-100 data-[active=true]:bg-neutral-100 [&.disabled]:pointer-events-none [&.disabled]:opacity-50" href="#/changelog" data-page-id="changelog">
              <svg class="size-4 flex-shrink-0 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                <path d="M3 3v5h5" />
                <path d="M12 7v5l4 2" />
              </svg>
              <?php 
esc_html_e( 'What\'s New', 'progressify' );
?>
              <span class="ms-auto inline-flex items-center gap-1.5 py-px px-1.5 rounded-lg text-[10px] leading-4 font-medium bg-white border border-gray-200 text-gray-800"><?php 
printf( 'v%s', esc_html( Plugin::$pluginVersion ) );
?></span>
            </a>
          </li>
        </ul>
      </nav>
      <!-- End Nav -->
    </div>
    <!-- End Content -->
    <div class="xl:hidden absolute top-3 -end-3 z-10">
      <!-- Sidebar Close -->
      <button type="button" class="w-6 h-7 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-md border border-gray-200 bg-white text-gray-500 hover:bg-gray-50 focus:outline-none focus:bg-gray-100 data-[disabled=true]:opacity-50 data-[disabled=true]:pointer-events-none" data-dp-open-overlay="#sidebar" aria-controls="sidebar" aria-label="Toggle navigation">
        <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="m15 18-6-6 6-6" />
        </svg>
      </button>
      <!-- End Sidebar Close -->
    </div>
  </div>
</aside>