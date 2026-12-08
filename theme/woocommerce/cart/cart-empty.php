<?php
/**
 * Giỏ hàng trống.
 */
defined('ABSPATH') || exit;
do_action('woocommerce_cart_is_empty');
?>
<h1 class="font-headline text-headline-lg text-light-primary">Giỏ hàng của bạn</h1>
<section class="wc-empty-cart-message bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md shadow-sm">
  <p class="cart-empty font-body text-body-md text-light-on-surface-variant">Giỏ hàng của bạn đang trống.</p>
  <a href="<?php echo esc_url(dd_url('shop')); ?>" class="w-full inline-flex items-center justify-center min-h-[44px] px-6 py-3 bg-light-secondary text-light-on-secondary rounded font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
    <span>Xem thực đơn</span>
  </a>
</section>
