<?php
/**
 * Chi tiết sản phẩm.
 */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $product = wc_get_product(get_the_ID());
    if (!$product) { continue; }
    $desc = trim($product->get_short_description());
    if ($desc === '') { $desc = trim(wp_strip_all_tags($product->get_description())); }
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-page-margin py-gutter-md flex flex-col gap-gutter-md">
      <?php wc_print_notices(); ?>
      <a href="<?php echo esc_url(dd_url('shop')); ?>" class="inline-flex items-center gap-gutter-xs min-h-[44px] self-start font-label text-label-md text-light-primary">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
        <span>Quay lại thực đơn</span>
      </a>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-start">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden aspect-square">
          <img src="<?php echo esc_url(dd_product_image($product, 'large')); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" class="w-full h-full object-cover">
        </div>

        <section aria-label="Thông tin sản phẩm" class="flex flex-col gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface">
              <?php echo esc_html($product->get_name()); ?>
            </h1>
            <p class="font-headline text-headline-lg text-light-primary tabular-nums">
              <?php echo wp_kses_post($product->get_price_html()); ?>
            </p>
          </div>

          <?php if ($desc !== '') : ?>
          <div class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose"><?php echo wp_kses_post(wpautop($desc)); ?></div>
          <?php endif; ?>

          <?php if ($product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) : ?>
          <form class="cart flex flex-col gap-gutter-md" action="<?php echo esc_url($product->get_permalink()); ?>" method="post" enctype="multipart/form-data">
          <!-- Quantity Selector -->
          <div class="flex flex-col gap-gutter-xs">
            <label for="product-qty" class="font-label text-label-md text-light-on-surface">Số lượng</label>
            <div class="inline-flex items-center border border-light-outline-variant rounded bg-light-surface-container-lowest self-start">
              <button type="button" id="qty-minus" aria-label="Giảm số lượng" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">remove</span>
              </button>
              <input id="product-qty" name="quantity" type="number" min="1" value="1" aria-label="Số lượng sản phẩm" class="w-14 min-h-[44px] text-center border-0 bg-transparent font-title text-title-md text-light-on-surface tabular-nums focus:ring-0">
              <button type="button" id="qty-plus" aria-label="Tăng số lượng" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
              </button>
            </div>
          </div>

          <!-- Single Primary CTA -->
          <div class="pt-gutter-xs">
            <button type="submit" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>" id="detail-add-to-cart" class="single_add_to_cart_button w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-6 py-3 bg-light-secondary text-light-on-secondary rounded font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
              <span>Thêm vào giỏ</span>
            </button>
          </div>

          </form>
          <?php else : ?>
          <p class="font-body text-body-md text-light-error">Sản phẩm tạm hết hàng.</p>
          <?php endif; ?>
        </section>
      </div>
    </main>
<?php endwhile; ?>
<?php get_footer();
