<?php defined('ABSPATH') || exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class('bg-light-surface text-light-on-surface font-body'); ?>>
<?php wp_body_open(); ?>
<div class="min-h-screen flex flex-col">
	<header class="sticky top-0 z-30 bg-light-primary text-light-on-primary shadow-sm">
		<div class="max-w-[1200px] mx-auto px-page-margin h-16 flex items-center justify-between gap-gutter-sm">
			<div class="flex items-center gap-gutter-sm">
				<button type="button" id="mobile-menu-toggle" aria-label="Mở menu điều hướng" aria-expanded="false" aria-controls="mobile-nav-drawer" class="md:hidden inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded text-light-on-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary">
					<span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
				</button>
				<a href="<?php echo esc_url(dd_url('home')); ?>" class="inline-flex items-center gap-gutter-xs min-h-[44px] px-1">
					<span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">local_pizza</span>
					<span class="font-headline text-title-lg tracking-tight">PizzaCRM</span>
				</a>
			</div>

			<nav aria-label="Menu chính" class="hidden md:flex items-center gap-gutter-lg">
				<?php foreach (dd_nav_items() as $item) : ?>
					<a href="<?php echo esc_url($item['url']); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?> class="font-label text-label-lg <?php echo $item['current'] ? 'text-light-on-primary underline underline-offset-4' : 'text-light-on-primary-container hover:text-light-on-primary'; ?>"><?php echo esc_html($item['label']); ?></a>
				<?php endforeach; ?>
			</nav>

			<?php echo dd_cart_link_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>

		<nav id="mobile-nav-drawer" aria-label="Menu di động" class="hidden md:hidden bg-light-primary-container border-t border-light-primary px-page-margin py-gutter-sm">
			<ul class="flex flex-col gap-gutter-xs">
				<?php foreach (dd_nav_items() as $item) : ?>
					<li>
						<a href="<?php echo esc_url($item['url']); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?> class="flex items-center min-h-[44px] px-gutter-sm rounded <?php echo $item['current'] ? 'bg-light-primary text-light-on-primary' : 'text-light-on-primary hover:bg-light-primary'; ?> font-label text-label-lg"><?php echo esc_html($item['label']); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</header>
