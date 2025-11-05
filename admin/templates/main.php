<?php
if (!defined('ABSPATH')) {
  exit();
} ?>
<main id="content" class="flex flex-col w-full bg-gray-50 rounded-xl xl:ps-[225px] pt-[59px] overflow-y-auto">
  <?php foreach ($this->adminPages() as $page): ?>
  <section class="p-2 sm:p-5 space-y-5 hidden data-[active=true]:block animate-[pageFade_.15s]" data-page-id="<?php echo esc_attr($page['id']); ?>">
    <?php include_once $page['template']; ?>
  </section>
  <?php endforeach; ?>
</main>