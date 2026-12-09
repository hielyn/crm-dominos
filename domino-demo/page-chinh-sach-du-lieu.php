<?php
/**
 * Template Name: Chính sách dữ liệu
 * Tự áp dụng cho trang có đường dẫn (slug) chinh-sach-du-lieu.
 */
defined('ABSPATH') || exit;
get_header();
?>
<main class="flex-1 max-w-[720px] w-full mx-auto px-page-margin py-gutter-md flex flex-col gap-gutter-md">
      <h1 class="font-headline text-headline-lg text-light-primary">Chính sách bảo vệ dữ liệu cá nhân</h1>

      <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
        <section class="flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-md text-light-on-surface">1. Dữ liệu cá nhân thu thập</h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
            Khi đặt hàng hoặc gửi yêu cầu đặt tiệc, hệ thống thu thập các thông tin cần thiết bao gồm: họ và tên, số điện thoại, địa chỉ email, địa chỉ giao hàng và ngày sinh (nếu bạn tự nguyện cung cấp).
          </p>
        </section>

        <section class="flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-md text-light-on-surface">2. Mục đích sử dụng dữ liệu</h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
            Thông tin được sử dụng để xác nhận và giao đơn hàng, liên hệ tư vấn đặt tiệc doanh nghiệp, và hỗ trợ chăm sóc khách hàng trên hệ thống CRM. Việc nhận tin khuyến mãi qua Email hoặc SMS là hoàn toàn tùy chọn và chỉ được kích hoạt khi bạn chủ động đánh dấu đồng ý.
          </p>
        </section>

        <section class="flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-md text-light-on-surface">3. Quyền của khách hàng</h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
            Bạn có quyền yêu cầu xem lại, chỉnh sửa, xóa dữ liệu cá nhân hoặc rút lại sự đồng ý nhận tin khuyến mãi bất kỳ lúc nào mà không ảnh hưởng đến quyền đặt hàng.
          </p>
        </section>

        <section class="flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-md text-light-on-surface">4. Thông tin liên hệ</h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
            Bộ phận Quản lý Dữ liệu — Công ty TNHH Pizza Demo CRM. Địa chỉ: 123 Nguyễn Văn Cừ, Phường 4, Quận 5, TP. Hồ Chí Minh. Email: privacy@pizzacrm-demo.vn · Hotline: 1900 6066.
          </p>
        </section>
      </article>
    </main>
<?php get_footer();
