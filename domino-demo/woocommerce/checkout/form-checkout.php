<?php
/**
 * Thanh toán (shortcode [woocommerce_checkout]).
 * Dùng form chuẩn của WooCommerce: tên trường billing_*, order_comments, nonce và nút place_order được giữ nguyên.
 * Hai hộp tick đồng ý và ngày sinh được xử lý trong functions.php.
 */
defined('ABSPATH') || exit;

do_action('woocommerce_before_checkout_form', $checkout);

if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
    echo '<p class="font-body text-body-md text-light-error">' . esc_html('Bạn cần đăng nhập để thanh toán.') . '</p>';
    return;
}
?>
<h1 class="font-headline text-headline-lg text-light-primary">Thanh toán</h1>
<form name="checkout" method="post" class="checkout woocommerce-checkout grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-start" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" novalidate>
        <!-- Customer & Delivery Fields (WooCommerce standard names) -->
        <section aria-label="Thông tin nhận hàng" class="lg:col-span-2 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md shadow-sm">
          <h2 class="font-headline text-headline-md text-light-on-surface">Thông tin giao hàng</h2>

          <!-- 1. billing_email -->
          <label id="billing_email_field" for="billing_email" class="form-row validate-required validate-email flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Email <span class="text-light-secondary">*</span></span>
            <input id="billing_email" name="billing_email" value="<?php echo esc_attr($checkout->get_value('billing_email')); ?>" type="email" required inputmode="email" placeholder="khachhang@domain.vn" class="w-full min-h-[44px] px-3 py-2.5 bg-light-surface-container-lowest text-light-on-surface font-body text-body-md border border-light-outline rounded placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <span id="err-billing_email" role="alert" class="dd-err font-body text-body-sm text-light-error">Vui lòng nhập địa chỉ email hợp lệ.</span>
          </label>

          <!-- 2. billing_phone -->
          <label id="billing_phone_field" for="billing_phone" class="form-row validate-required validate-phone flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Số điện thoại <span class="text-light-secondary">*</span></span>
            <input id="billing_phone" name="billing_phone" value="<?php echo esc_attr($checkout->get_value('billing_phone')); ?>" type="tel" required inputmode="tel" placeholder="0901234567 hoặc +84901234567" class="w-full min-h-[44px] px-3 py-2.5 bg-light-surface-container-lowest text-light-on-surface font-body text-body-md border border-light-outline rounded placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <span id="err-billing_phone" role="alert" class="dd-err font-body text-body-sm text-light-error">Vui lòng nhập số điện thoại hợp lệ (0xxxxxxxxx hoặc +84xxxxxxxxx).</span>
          </label>

          <!-- 3 & 4. billing_last_name & billing_first_name -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <label id="billing_last_name_field" for="billing_last_name" class="form-row validate-required flex flex-col gap-gutter-xs w-full">
              <span class="font-label text-label-md text-light-on-surface">Họ <span class="text-light-secondary">*</span></span>
              <input id="billing_last_name" name="billing_last_name" value="<?php echo esc_attr($checkout->get_value('billing_last_name')); ?>" type="text" required placeholder="Nguyễn" class="w-full min-h-[44px] px-3 py-2.5 bg-light-surface-container-lowest text-light-on-surface font-body text-body-md border border-light-outline rounded placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <span id="err-billing_last_name" role="alert" class="dd-err font-body text-body-sm text-light-error">Vui lòng nhập họ.</span>
            </label>

            <label id="billing_first_name_field" for="billing_first_name" class="form-row validate-required flex flex-col gap-gutter-xs w-full">
              <span class="font-label text-label-md text-light-on-surface">Tên <span class="text-light-secondary">*</span></span>
              <input id="billing_first_name" name="billing_first_name" value="<?php echo esc_attr($checkout->get_value('billing_first_name')); ?>" type="text" required placeholder="Minh Anh" class="w-full min-h-[44px] px-3 py-2.5 bg-light-surface-container-lowest text-light-on-surface font-body text-body-md border border-light-outline rounded placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <span id="err-billing_first_name" role="alert" class="dd-err font-body text-body-sm text-light-error">Vui lòng nhập tên.</span>
            </label>
          </div>

          <!-- 5. billing_address_1 -->
          <label id="billing_address_1_field" for="billing_address_1" class="form-row validate-required flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Địa chỉ giao hàng <span class="text-light-secondary">*</span></span>
            <input id="billing_address_1" name="billing_address_1" value="<?php echo esc_attr($checkout->get_value('billing_address_1')); ?>" type="text" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện" class="w-full min-h-[44px] px-3 py-2.5 bg-light-surface-container-lowest text-light-on-surface font-body text-body-md border border-light-outline rounded placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <span id="err-billing_address_1" role="alert" class="dd-err font-body text-body-sm text-light-error">Vui lòng nhập địa chỉ giao hàng.</span>
          </label>

          <!-- 6. x_dom_birthday (optional) -->
          <label for="x_dom_birthday" class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Ngày sinh (tùy chọn)</span>
            <input id="x_dom_birthday" name="x_dom_birthday" value="<?php echo esc_attr($checkout->get_value('x_dom_birthday')); ?>" type="date" class="w-full min-h-[44px] px-3 py-2.5 bg-light-surface-container-lowest text-light-on-surface font-body text-body-md border border-light-outline rounded focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </label>

          <!-- 7. order_comments (optional) -->
          <label for="order_comments" class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Ghi chú đơn hàng (tùy chọn)</span>
            <textarea id="order_comments" name="order_comments" rows="2" placeholder="Ví dụ: Giao giờ trưa, không lấy tương ớt..." class="w-full px-3 py-2.5 bg-light-surface-container-lowest text-light-on-surface font-body text-body-md border border-light-outline rounded placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"><?php echo esc_textarea($checkout->get_value('order_comments')); ?></textarea>
          </label>
        </section>

        <!-- Order Summary, Payment Method (COD), Consents & Submit -->
        <aside id="order_review" class="woocommerce-checkout-review-order flex flex-col gap-gutter-md">
          <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm shadow-sm">
            <h2 class="font-headline text-headline-md text-light-on-surface">Đơn hàng của bạn</h2>
            <?php woocommerce_order_review(); ?>
          </section>
          <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm shadow-sm">
            <h2 class="font-headline text-headline-md text-light-on-surface">Phương thức thanh toán</h2>
            <?php woocommerce_checkout_payment(); ?>
          </section>
          <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md shadow-sm">
            <div class="flex flex-col gap-gutter-xs">
              <label for="consent_data" class="flex items-start gap-gutter-sm min-h-[44px] cursor-pointer">
                <input id="consent_data" name="consent_data" type="checkbox" value="1" required class="mt-1 w-5 h-5 rounded border-light-outline text-light-primary focus:ring-light-primary shrink-0">
                <span class="font-body text-body-md text-light-on-surface">
                  Tôi đồng ý cho phép xử lý dữ liệu cá nhân theo
                  <a href="<?php echo esc_url(dd_url('policy')); ?>" class="text-light-primary underline underline-offset-4">Chính sách dữ liệu</a>
                  <span class="text-light-secondary">*</span>
                </span>
              </label>
            </div>
            <label for="x_dom_consent_marketing" class="flex items-start gap-gutter-sm min-h-[44px] cursor-pointer">
              <input id="x_dom_consent_marketing" name="x_dom_consent_marketing" type="checkbox" value="1" class="mt-1 w-5 h-5 rounded border-light-outline text-light-primary focus:ring-light-primary shrink-0">
              <span class="font-body text-body-md text-light-on-surface">
                Tôi đồng ý nhận tin khuyến mãi và ưu đãi qua Email / SMS (tùy chọn)
              </span>
            </label>
            <?php wp_nonce_field('woocommerce-process_checkout', 'woocommerce-process-checkout-nonce'); ?>
            <button type="submit" name="woocommerce_checkout_place_order" id="place_order" value="Đặt hàng" data-value="Đặt hàng" class="w-full inline-flex items-center justify-center min-h-[44px] px-6 py-3 bg-light-secondary text-light-on-secondary rounded font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
              <span>Đặt hàng</span>
            </button>
          </section>
        </aside>
</form>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>
