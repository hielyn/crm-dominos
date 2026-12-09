<?php
/**
 * Trang thông thường. Giỏ hàng, Thanh toán và Cảm ơn (shortcode WooCommerce) cũng hiển thị qua file này;
 * phần nội dung của chúng nằm trong woocommerce/cart, woocommerce/checkout.
 */
defined('ABSPATH') || exit;
get_header();
$is_woo_flow = function_exists('is_cart') && (is_cart() || is_checkout());
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-page-margin py-gutter-md flex flex-col gap-gutter-md">
	<?php while (have_posts()) : the_post(); ?>
		<?php if (!$is_woo_flow) : ?>
			<h1 class="font-headline text-headline-lg text-light-primary"><?php the_title(); ?></h1>
		<?php endif; ?>
		<?php the_content(); ?>
	<?php endwhile; ?>
</main>
<?php get_footer();
