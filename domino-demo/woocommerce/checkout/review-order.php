<?php
/**
 * Tóm tắt đơn ở trang thanh toán. Phần tử gốc phải giữ class woocommerce-checkout-review-order-table
 * vì WooCommerce thay thế nó bằng AJAX khi cập nhật đơn.
 */
defined('ABSPATH') || exit;
?>
<div class="woocommerce-checkout-review-order-table flex flex-col gap-gutter-sm">
  <ul class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
    <?php
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
        if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key)) {
            ?>
            <li class="flex items-center justify-between gap-gutter-sm font-body text-body-md">
              <span><?php echo esc_html($cart_item['quantity'] . '× ' . $_product->get_name()); ?></span>
              <span class="tabular-nums shrink-0"><?php echo wp_kses_post(apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key)); ?></span>
            </li>
            <?php
        }
    }
    ?>
  </ul>
  <?php do_action('woocommerce_review_order_before_order_total'); ?>
  <div class="flex items-center justify-between">
    <span class="font-title text-title-lg text-light-on-surface">Tổng cộng</span>
    <span class="font-headline text-headline-md text-light-primary tabular-nums"><?php wc_cart_totals_order_total_html(); ?></span>
  </div>
  <?php do_action('woocommerce_review_order_after_order_total'); ?>
</div>
