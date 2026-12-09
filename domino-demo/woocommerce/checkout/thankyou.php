<?php
/**
 * Trang cảm ơn sau khi đặt hàng (WooCommerce truyền biến $order).
 */
defined('ABSPATH') || exit;
?>
<?php if (!$order) : ?>
<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm">
  <h1 class="font-headline text-headline-lg text-light-primary">Cảm ơn bạn đã đặt hàng</h1>
</section>
<?php return; endif; ?>
<?php if ($order->has_status('failed')) : ?>
<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm shadow-sm">
  <h1 class="font-headline text-headline-lg text-light-error">Đặt hàng chưa thành công</h1>
  <p class="font-body text-body-md text-light-on-surface-variant">Đơn hàng chưa được ghi nhận. Vui lòng <a class="text-light-primary underline underline-offset-4" href="<?php echo esc_url(dd_url('checkout')); ?>">thử đặt lại</a>.</p>
</section>
<?php return; endif; ?>
<section aria-label="Xác nhận đặt hàng thành công" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm shadow-sm">
        <div class="flex items-center gap-gutter-sm text-success">
          <span class="material-symbols-outlined text-[32px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">check_circle</span>
          <h1 class="font-headline text-headline-lg text-light-on-surface">Cảm ơn bạn đã đặt hàng</h1>
        </div>
        <p class="font-body text-body-md text-light-on-surface-variant">
          Đơn hàng của bạn đã được ghi nhận và đang được chuẩn bị.
        </p>
        <div class="bg-light-surface-container-low rounded p-gutter-md flex items-center justify-between">
          <span class="font-label text-label-md text-light-on-surface-variant">Mã đơn hàng</span>
          <span class="font-mono text-mono-md text-light-primary">#<?php echo esc_html($order->get_order_number()); ?></span>
        </div>
      </section>

      <!-- Order Summary -->
      <section aria-label="Tóm tắt đơn hàng" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
        <h2 class="font-headline text-headline-md text-light-primary">Tóm tắt đơn hàng</h2>

        <ul class="flex flex-col gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
          <?php foreach ($order->get_items() as $item) : ?>
            <li class="flex items-center justify-between gap-gutter-sm font-body text-body-md">
                <span><?php echo esc_html($item->get_quantity() . '× ' . $item->get_name()); ?></span>
                <span class="tabular-nums shrink-0"><?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>

        <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-md">
          <span class="font-title text-title-lg text-light-on-surface">Tổng cộng<?php echo 'cod' === $order->get_payment_method() ? ' (COD)' : ''; ?></span>
          <span class="font-headline text-headline-md text-light-primary tabular-nums"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></span>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <h3 class="font-title text-title-md text-light-on-surface">Địa chỉ giao hàng</h3>
          <p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html(trim($order->get_formatted_billing_full_name() . ' · ' . $order->get_billing_phone(), ' ·')); ?></p>
          <p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html($order->get_billing_address_1()); ?></p>
        </div>
      </section>
    
<?php
do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id());
do_action('woocommerce_thankyou', $order->get_id());
