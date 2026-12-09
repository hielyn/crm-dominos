<?php defined('ABSPATH') || exit; ?>
	<footer class="bg-light-surface-container-low border-t border-light-outline-variant mt-auto">
		<div class="max-w-[1200px] mx-auto px-page-margin py-gutter-lg flex flex-col gap-gutter-sm">
			<div class="flex flex-col gap-gutter-xs">
				<p class="font-title text-title-md text-light-primary">Công ty TNHH Pizza Demo CRM</p>
				<p class="font-body text-body-sm text-light-on-surface-variant">123 Nguyễn Văn Cừ, Phường 4, Quận 5, TP. Hồ Chí Minh · Hotline: 1900 6066</p>
			</div>
			<div>
				<a href="<?php echo esc_url(dd_url('policy')); ?>" class="inline-flex items-center min-h-[44px] font-label text-label-md text-light-primary underline underline-offset-4">Chính sách dữ liệu</a>
			</div>
			<p class="font-body text-body-sm text-light-on-surface-variant pt-gutter-xs border-t border-light-outline-variant">
				Website demo phục vụ đồ án môn CRM, không phải website chính thức của Domino's.
			</p>
		</div>
	</footer>
</div>

<div id="cart-toast" role="status" aria-live="polite" class="hidden fixed bottom-4 left-4 right-4 max-w-sm mx-auto bg-light-inverse-surface text-light-inverse-on-surface px-4 py-3 rounded-md shadow-md flex items-center justify-between gap-gutter-sm z-40">
	<span class="font-body text-body-md">Đã thêm món vào giỏ hàng</span>
	<a href="<?php echo esc_url(dd_url('cart')); ?>" class="font-label text-label-md text-light-inverse-primary underline shrink-0">Xem giỏ</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
