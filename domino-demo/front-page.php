<?php
/**
 * Trang chủ (tự động dùng cho trang chủ của website).
 */
defined('ABSPATH') || exit;
get_header();
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-page-margin py-gutter-md flex flex-col gap-section">
      <!-- Hero Promo Banner -->
      <section aria-label="Khuyến mãi nổi bật" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden shadow-sm">
        <div class="relative aspect-[16/9] w-full bg-light-surface-container-low">
          <img src="<?php echo esc_url(dd_seed_hero_image()); ?>" alt="Pizza nóng giòn giao nhanh tận nơi" class="w-full h-full object-cover">
        </div>
        <div class="p-gutter-md flex flex-col gap-gutter-sm">
          <span class="inline-flex self-start px-2.5 py-1 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm">ƯU ĐÃI HÔM NAY</span>
          <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">
            Pizza Nóng Giòn Giao Nhanh 30 Phút
          </h1>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Thưởng thức đế bánh tươi nhào tay mỗi ngày cùng combo tiết kiệm đến 30% khi đặt trực tuyến.
          </p>
          <div class="pt-gutter-xs">
            <a href="<?php echo esc_url(dd_url('shop')); ?>" class="inline-flex items-center justify-center w-full sm:w-auto min-h-[44px] px-6 py-2.5 bg-light-secondary text-light-on-secondary rounded font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
              <span>Xem thực đơn</span>
            </a>
          </div>
        </div>
      </section>

      <!-- 6 Categories -->
      <section aria-labelledby="categories-heading" class="flex flex-col gap-gutter-md">
        <h2 id="categories-heading" class="font-headline text-headline-lg text-light-primary">
          Danh mục thực đơn
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-gutter-sm">
          <a href="<?php echo esc_url(dd_shop_url(dd_cat_slug('pizza'))); ?>" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
            <div class="aspect-square bg-light-surface-container-lowest overflow-hidden">
              <img src="<?php echo esc_url(dd_category_image('pizza')); ?>" alt="Pizza" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-sm text-center">
              <h3 class="font-title text-title-md text-light-on-surface">Pizza</h3>
            </div>
          </a>

          <a href="<?php echo esc_url(dd_shop_url(dd_cat_slug('combo'))); ?>" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
            <div class="aspect-square bg-light-surface-container-lowest overflow-hidden">
              <img src="<?php echo esc_url(dd_category_image('combo')); ?>" alt="Combo" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-sm text-center">
              <h3 class="font-title text-title-md text-light-on-surface">Combo</h3>
            </div>
          </a>

          <a href="<?php echo esc_url(dd_shop_url(dd_cat_slug('mon-phu'))); ?>" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
            <div class="aspect-square bg-light-surface-container-lowest overflow-hidden">
              <img src="<?php echo esc_url(dd_category_image('mon-phu')); ?>" alt="Món phụ" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-sm text-center">
              <h3 class="font-title text-title-md text-light-on-surface">Món phụ</h3>
            </div>
          </a>

          <a href="<?php echo esc_url(dd_shop_url(dd_cat_slug('ga'))); ?>" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
            <div class="aspect-square bg-light-surface-container-lowest overflow-hidden">
              <img src="<?php echo esc_url(dd_category_image('ga')); ?>" alt="Gà" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-sm text-center">
              <h3 class="font-title text-title-md text-light-on-surface">Gà</h3>
            </div>
          </a>

          <a href="<?php echo esc_url(dd_shop_url(dd_cat_slug('do-uong'))); ?>" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
            <div class="aspect-square bg-light-surface-container-lowest overflow-hidden">
              <img src="<?php echo esc_url(dd_category_image('do-uong')); ?>" alt="Đồ uống" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-sm text-center">
              <h3 class="font-title text-title-md text-light-on-surface">Đồ uống</h3>
            </div>
          </a>

          <a href="<?php echo esc_url(dd_shop_url(dd_cat_slug('trang-mieng'))); ?>" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
            <div class="aspect-square bg-light-surface-container-lowest overflow-hidden">
              <img src="<?php echo esc_url(dd_category_image('trang-mieng')); ?>" alt="Tráng miệng" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-sm text-center">
              <h3 class="font-title text-title-md text-light-on-surface">Tráng miệng</h3>
            </div>
          </a>
        </div>
      </section>

      <!-- Party / Corporate Order Block -->
      <section aria-labelledby="catering-heading" class="bg-light-primary text-light-on-primary rounded-lg p-gutter-lg flex flex-col gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-[28px]" aria-hidden="true">celebration</span>
          <h2 id="catering-heading" class="font-headline text-headline-md">
            Đặt tiệc / Đơn doanh nghiệp
          </h2>
        </div>
        <p class="font-body text-body-md text-light-on-primary-container text-pretty">
          Tổ chức liên hoan văn phòng, sinh nhật hoặc sự kiện từ 10 suất trở lên với ưu đãi riêng và xuất hóa đơn đầy đủ.
        </p>
        <div class="pt-gutter-xs">
          <a href="<?php echo esc_url(dd_url('tiec')); ?>" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-light-surface-container-lowest text-light-primary rounded font-label text-label-lg hover:bg-light-surface-variant transition-colors duration-state-change">
            <span>Đặt tiệc ngay</span>
          </a>
        </div>
      </section>
    </main>
<?php get_footer();
