<?php
/**
 * Template dự phòng (bắt buộc có trong mọi theme).
 */
defined('ABSPATH') || exit;
get_header();
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-page-margin py-gutter-md flex flex-col gap-gutter-md">
	<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
		<h1 class="font-headline text-headline-lg text-light-primary"><?php the_title(); ?></h1>
		<div class="font-body text-body-md"><?php the_content(); ?></div>
	<?php endwhile; else : ?>
		<h1 class="font-headline text-headline-lg text-light-primary">Không tìm thấy nội dung</h1>
	<?php endif; ?>
</main>
<?php get_footer();
