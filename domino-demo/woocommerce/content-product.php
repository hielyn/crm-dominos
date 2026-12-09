<?php
/**
 * Thẻ sản phẩm trên trang Thực đơn.
 * Nút "Thêm vào giỏ" là nút AJAX chuẩn của WooCommerce (ajax_add_to_cart), không phải nút HTML tĩnh.
 */
defined('ABSPATH') || exit;
$product = wc_get_product(get_the_ID());
if (!$product || !$product->is_visible()) {
    return;
}
$terms = get_the_terms($product->get_id(), 'product_cat');
$cats  = $terms && !is_wp_error($terms) ? implode(' ', wp_list_pluck($terms, 'slug')) : '';
$link  = get_permalink($product->get_id());
?>
        <article data-category="<?php echo esc_attr($cats); ?>" data-sku="<?php echo esc_attr($product->get_sku()); ?>" class="product-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col justify-between shadow-sm">
          <a href="<?php echo esc_url($link); ?>" class="block aspect-square bg-light-surface-container-lowest overflow-hidden">
            <img src="<?php echo esc_url(dd_product_image($product, 'woocommerce_single')); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" class="w-full h-full object-cover" loading="lazy">
          </a>
          <div class="p-gutter-sm flex flex-col gap-gutter-sm flex-1 justify-between">
            <header class="flex flex-col gap-gutter-xs">
              <a href="<?php echo esc_url($link); ?>" class="font-title text-title-md text-light-on-surface hover:text-light-primary">
                <?php echo esc_html($product->get_name()); ?>
              </a>
              <p class="font-headline text-title-lg text-light-primary tabular-nums"><?php echo wp_kses_post($product->get_price_html()); ?></p>
            </header>
            <footer>
              <?php if ($product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) : ?>
                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" data-quantity="1" data-product_id="<?php echo esc_attr($product->get_id()); ?>" data-product_sku="<?php echo esc_attr($product->get_sku()); ?>" aria-label="<?php echo esc_attr(sprintf('Thêm "%s" vào giỏ hàng', $product->get_name())); ?>" rel="nofollow" class="add-to-cart-btn add_to_cart_button ajax_add_to_cart product_type_simple w-full inline-flex items-center justify-center min-h-[44px] px-3 py-2 bg-light-secondary text-light-on-secondary rounded font-label text-label-md hover:bg-light-secondary-container transition-colors duration-state-change">
                  <span>Thêm vào giỏ</span>
                </a>
              <?php else : ?>
                <a href="<?php echo esc_url($link); ?>" class="add-to-cart-btn w-full inline-flex items-center justify-center min-h-[44px] px-3 py-2 bg-light-secondary text-light-on-secondary rounded font-label text-label-md hover:bg-light-secondary-container transition-colors duration-state-change">
                  <span>Xem chi tiết</span>
                </a>
              <?php endif; ?>
            </footer>
          </div>
        </article>
