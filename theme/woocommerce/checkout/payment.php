<?php
/**
 * Phương thức thanh toán. Phần tử gốc phải giữ id="payment" và class woocommerce-checkout-payment
 * (WooCommerce thay thế bằng AJAX). Nút "Đặt hàng" và nonce nằm trong form-checkout.php.
 * $available_gateways do WooCommerce truyền vào.
 */
defined('ABSPATH') || exit;
?>
<div id="payment" class="woocommerce-checkout-payment">
  <?php if (WC()->cart && WC()->cart->needs_payment()) : ?>
    <ul class="wc_payment_methods payment_methods methods flex flex-col gap-gutter-sm">
      <?php if (!empty($available_gateways)) : ?>
        <?php foreach ($available_gateways as $gateway) : ?>
          <li class="wc_payment_method payment_method_<?php echo esc_attr($gateway->id); ?>">
            <label for="payment_method_<?php echo esc_attr($gateway->id); ?>" class="flex items-center gap-gutter-sm min-h-[44px] p-gutter-sm rounded border border-light-primary bg-light-surface-container-low cursor-pointer">
              <input id="payment_method_<?php echo esc_attr($gateway->id); ?>" type="radio" name="payment_method" value="<?php echo esc_attr($gateway->id); ?>" <?php checked($gateway->chosen, true); ?> data-order_button_text="<?php echo esc_attr($gateway->order_button_text); ?>" class="input-radio w-5 h-5 text-light-primary focus:ring-light-primary">
              <span class="font-title text-title-md text-light-on-surface"><?php echo wp_kses_post($gateway->get_title()); ?></span>
            </label>
            <?php if ($gateway->has_fields()) : ?>
              <div class="payment_box payment_method_<?php echo esc_attr($gateway->id); ?>"><?php $gateway->payment_fields(); ?></div>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      <?php else : ?>
        <li class="woocommerce-notice woocommerce-info font-body text-body-md">Chưa có phương thức thanh toán. Hãy bật "Thanh toán khi nhận hàng" trong WooCommerce → Cài đặt → Thanh toán.</li>
      <?php endif; ?>
    </ul>
  <?php endif; ?>
</div>
