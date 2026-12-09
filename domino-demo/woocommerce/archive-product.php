<?php
/**
 * Thực đơn (trang Cửa hàng + trang danh mục sản phẩm).
 */
defined('ABSPATH') || exit;
get_header();

$tabs    = array('all' => 'Tất cả') + dd_categories();
$active  = 'all';
if (isset($_GET['danh-muc'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $req = sanitize_title(wp_unslash($_GET['danh-muc'])); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if (isset($tabs[$req])) { $active = $req; }
} elseif (function_exists('is_product_category') && is_product_category()) {
    $term = get_queried_object();
    if ($term && isset($tabs[$term->slug])) { $active = $term->slug; }
}
$tab_on  = 'filter-tab min-h-[44px] px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md whitespace-nowrap shrink-0';
$tab_off = 'filter-tab min-h-[44px] px-4 py-2 rounded-full bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label text-label-md whitespace-nowrap shrink-0';
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-page-margin py-gutter-md flex flex-col gap-gutter-md">
      <header class="flex flex-col gap-gutter-xs">
        <?php wc_print_notices(); ?>
        <h1 class="font-headline text-headline-lg text-light-primary">Thực đơn</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Chọn món yêu thích và thêm nhanh vào giỏ hàng.</p>
      </header>

      <!-- 6 Category Filter Tabs + Tất cả -->
      <div class="w-full">
        <div role="tablist" aria-label="Lọc theo danh mục" data-active="<?php echo esc_attr($active); ?>" class="flex items-center gap-gutter-sm overflow-x-auto pb-gutter-xs">
          <?php foreach ($tabs as $slug => $label) : $on = ($slug === $active); ?>
            <button type="button" role="tab" data-category="<?php echo esc_attr($slug); ?>" aria-selected="<?php echo $on ? 'true' : 'false'; ?>" class="filter-tab <?php echo esc_attr($on ? $tab_on : $tab_off); ?>">
              <span><?php echo esc_html($label); ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Product Grid: 2 cols mobile, 3 cols tablet, 4 cols desktop -->
      <section aria-label="Danh sách sản phẩm" id="product-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter-sm items-stretch">
        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                wc_get_template_part('content', 'product');
            }
        }
        ?>
      </section>
      <?php if (!have_posts()) : ?>
        <p class="font-body text-body-md text-light-on-surface-variant">Thực đơn đang được cập nhật.</p>
      <?php endif; ?>
    </main>
<?php get_footer();
