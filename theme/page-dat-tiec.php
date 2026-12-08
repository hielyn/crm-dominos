<?php
/**
 * Template Name: Đặt tiệc / Đơn doanh nghiệp
 * Tự áp dụng cho trang có slug dat-tiec. Nội dung trang (trong trình soạn thảo) là shortcode Contact Form 7.
 */
defined('ABSPATH') || exit;
get_header();
?>
<main class="flex-1 max-w-[720px] w-full mx-auto px-page-margin py-gutter-md flex flex-col gap-gutter-md">
      <header class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-headline-lg text-light-primary">Đặt tiệc / Đơn doanh nghiệp</h1>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
          Điền thông tin sự kiện của bạn để đội ngũ tư vấn báo giá và lên thực đơn phù hợp.
        </p>
      </header>
      <div class="dd-form bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md shadow-sm">
        <?php
        while (have_posts()) {
            the_post();
            $content = trim(get_the_content());
            if ($content !== '') {
                the_content();
            } elseif (current_user_can('manage_options')) {
                echo '<p class="font-body text-body-md text-light-error">Chưa gắn form. Vào Trang → Đặt tiệc và dán shortcode Contact Form 7 (xem cf7/dat-tiec-form.txt).</p>';
            }
        }
        ?>
      </div>
    </main>
<?php get_footer();
