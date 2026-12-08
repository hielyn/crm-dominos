<?php
/**
 * Giỏ hàng (shortcode [woocommerce_cart]).
 * Vẫn dùng form và nonce chuẩn của WooCommerce; đổi số lượng/xóa món do cart.js của Woo xử lý bằng AJAX.
 */
defined('ABSPATH') || exit;

do_action('woocommerce_before_cart');
?>
<h1 class="font-headline text-headline-lg text-light-primary">Giỏ hàng của bạn</h1>

<form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
  <?php do_action('woocommerce_before_cart_table'); ?>
  <section aria-label="Danh sách món trong giỏ" id="cart-items-list" class="woocommerce-cart-form__contents flex flex-col gap-gutter-sm">
    <?php
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
        $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
        if (!$_product || !$_product->exists() || $cart_item['quantity'] <= 0 || !apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
            continue;
        }
        $name = $_product->get_name();
        ?>
        <article class="cart_item cart-item bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm shadow-sm">
          <div class="flex items-start justify-between gap-gutter-sm">
            <div class="flex items-start gap-gutter-sm">
              <img src="<?php echo esc_url(dd_product_image($product_id, 'thumbnail')); ?>" alt="<?php echo esc_attr($name); ?>" class="w-16 h-16 rounded object-cover shrink-0 border border-light-outline-variant">
              <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-md text-light-on-surface"><a href="<?php echo esc_url($_product->get_permalink($cart_item)); ?>"><?php echo esc_html($name); ?></a></h2>
                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Đơn giá: <?php echo wp_kses_post(apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key)); ?></p>
              </div>
            </div>
            <div class="product-remove">
              <a href="<?php echo esc_url(wc_get_cart_remove_url($cart_item_key)); ?>" class="remove remove-item-btn inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded bg-light-surface-container-low text-light-on-surface-variant hover:text-light-error" aria-label="<?php echo esc_attr(sprintf('Xóa %s', $name)); ?>" data-product_id="<?php echo esc_attr($product_id); ?>" data-product_sku="<?php echo esc_attr($_product->get_sku()); ?>" data-cart_item_key="<?php echo esc_attr($cart_item_key); ?>">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">delete</span>
              </a>
            </div>
          </div>
          <div class="flex items-center justify-between pt-gutter-xs border-t border-light-outline-variant">
            <div class="inline-flex items-center border border-light-outline-variant rounded bg-light-surface-container-lowest">
              <button type="button" aria-label="Giảm số lượng" class="qty-minus min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-light-on-surface">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">remove</span>
              </button>
              <input type="number" inputmode="numeric" min="1" step="1" name="cart[<?php echo esc_attr($cart_item_key); ?>][qty]" value="<?php echo esc_attr($cart_item['quantity']); ?>" aria-label="<?php echo esc_attr(sprintf('Số lượng %s', $name)); ?>" class="qty item-qty w-12 text-center border-0 bg-transparent px-0 focus:ring-0 px-3 font-title text-title-md text-light-on-surface tabular-nums">
              <button type="button" aria-label="Tăng số lượng" class="qty-plus min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-light-on-surface">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              </button>
            </div>
            <p class="item-subtotal font-headline text-title-lg text-light-primary tabular-nums"><?php echo wp_kses_post(apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key)); ?></p>
          </div>
        </article>
        <?php
    }
    ?>
  </section>
  <button type="submit" class="hidden" name="update_cart" value="Cập nhật giỏ hàng" disabled aria-disabled="true">Cập nhật giỏ hàng</button>
  <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
  <?php do_action('woocommerce_after_cart_table'); ?>
</form>

<section aria-label="Tổng tiền và thanh toán" class="cart_totals bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md shadow-sm">
  <div class="flex items-center justify-between">
    <span class="font-title text-title-lg text-light-on-surface">Tổng tiền</span>
    <span id="cart-total" class="font-headline text-headline-lg text-light-primary tabular-nums"><?php echo wp_kses_post(WC()->cart->get_total()); ?></span>
  </div>
  <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="checkout-button w-full inline-flex items-center justify-center min-h-[44px] px-6 py-3 bg-light-secondary text-light-on-secondary rounded font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
    <span>Tiến hành thanh toán</span>
  </a>
</section>

<?php do_action('woocommerce_after_cart'); ?>
