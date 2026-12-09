<?php
/**
 * Domino Demo – chức năng của theme.
 * Chỉ đổi giao diện; logic giỏ hàng/thanh toán/tạo đơn vẫn do WooCommerce xử lý.
 */
defined('ABSPATH') || exit;

define('DD_VERSION', '1.0.0');

require_once get_theme_file_path('inc/seed-data.php');

/* ---------- Thiết lập theme ---------- */
add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', array('search-form', 'comment-form', 'gallery', 'caption', 'style', 'script'));
	add_theme_support('woocommerce');
});

/*
 * Thiết lập lần đầu (chạy khi kích hoạt theme, hoặc lần đầu vào khu quản trị sau đó):
 * - tạo trang Đặt tiệc, Chính sách dữ liệu nếu chưa có;
 * - đổi trang Giỏ hàng/Thanh toán từ khối (Blocks) sang shortcode để dùng template của theme;
 * - bật thanh toán khi nhận hàng (COD) và cho phép khách mua không cần tài khoản.
 */
function dd_run_setup() {
	$pages = array(
		'dat-tiec'           => 'Đặt tiệc',
		'chinh-sach-du-lieu' => 'Chính sách dữ liệu',
	);
	foreach ($pages as $slug => $title) {
		if (!get_page_by_path($slug)) {
			wp_insert_post(array('post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title));
		}
	}

	if (function_exists('wc_get_page_id')) {
		$shortcodes = array('cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]');
		foreach ($shortcodes as $page_key => $shortcode) {
			$page_id = (int) wc_get_page_id($page_key);
			if ($page_id > 0 && get_post($page_id) && false === strpos(get_post_field('post_content', $page_id), $shortcode)) {
				wp_update_post(array('ID' => $page_id, 'post_content' => '<!-- wp:shortcode -->' . $shortcode . '<!-- /wp:shortcode -->'));
			}
		}

		$cod = get_option('woocommerce_cod_settings', array());
		if (!is_array($cod)) {
			$cod = array();
		}
		if (empty($cod['enabled']) || 'yes' !== $cod['enabled']) {
			$cod['enabled'] = 'yes';
			if (empty($cod['title']) || 'Cash on delivery' === $cod['title']) {
				$cod['title'] = 'Thanh toán khi nhận hàng (COD)';
			}
			update_option('woocommerce_cod_settings', $cod);
		}
		update_option('woocommerce_enable_guest_checkout', 'yes');
		update_option('dd_setup_done', DD_VERSION);
	}
}
add_action('after_switch_theme', 'dd_run_setup');
add_action('admin_init', function () {
	if (function_exists('wc_get_page_id') && get_option('dd_setup_done') !== DD_VERSION) {
		dd_run_setup();
	}
});

/* ---------- CSS / JS ---------- */
add_action('wp_enqueue_scripts', function () {
	// Tailwind (play CDN) giữ đúng như bản thiết kế; cấu hình màu/chữ nằm trong tailwind-config.js.
	wp_enqueue_script('dd-tailwind', 'https://cdn.tailwindcss.com?plugins=forms,container-queries', array(), null, false);
	wp_enqueue_script('dd-tailwind-config', dd_asset('js/tailwind-config.js'), array('dd-tailwind'), DD_VERSION, false);
	wp_enqueue_style('dd-fonts', 'https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@500;600;700&family=Red+Hat+Mono:wght@500&display=swap', array(), null);
	wp_enqueue_style('dd-icons', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block', array(), null);
	wp_enqueue_style('dd-main', dd_asset('css/main.css'), array(), DD_VERSION);
	wp_enqueue_script('dd-main', dd_asset('js/main.js'), array('jquery'), DD_VERSION, true);
});

/* ---------- Hàm dùng chung ---------- */
function dd_asset($path) {
	return get_theme_file_uri('assets/' . ltrim($path, '/'));
}

function dd_page_url($slug) {
	$page = get_page_by_path($slug);
	return $page ? get_permalink($page) : home_url('/' . $slug . '/');
}

function dd_url($key) {
	$woo = function_exists('wc_get_page_permalink');
	switch ($key) {
		case 'home':
			return home_url('/');
		case 'shop':
			return $woo ? wc_get_page_permalink('shop') : home_url('/');
		case 'cart':
			return function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/');
		case 'checkout':
			return function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/');
		case 'tiec':
			return dd_page_url('dat-tiec');
		case 'policy':
			return dd_page_url('chinh-sach-du-lieu');
	}
	return home_url('/');
}

function dd_shop_url($cat_slug = '') {
	$url = dd_url('shop');
	return $cat_slug ? add_query_arg('danh-muc', $cat_slug, $url) : $url;
}

/* 6 danh mục của thiết kế (khóa => tên). Tên phải trùng tên danh mục sản phẩm trong WooCommerce. */
function dd_category_defs() {
	return array(
		'pizza'       => 'Pizza',
		'combo'       => 'Combo',
		'mon-phu'     => 'Món phụ',
		'ga'          => 'Gà',
		'do-uong'     => 'Đồ uống',
		'trang-mieng' => 'Tráng miệng',
	);
}

/* Tìm danh mục WooCommerce theo tên (không phụ thuộc slug WordPress đã tự sinh). */
function dd_category_term($key) {
	$defs = dd_category_defs();
	if (!isset($defs[$key]) || !taxonomy_exists('product_cat')) {
		return null;
	}
	$term = get_term_by('name', $defs[$key], 'product_cat');
	if (!$term || is_wp_error($term)) {
		$term = get_term_by('slug', $key, 'product_cat');
	}
	return ($term && !is_wp_error($term)) ? $term : null;
}

/* Slug thật của danh mục (dùng cho liên kết và bộ lọc). */
function dd_cat_slug($key) {
	$term = dd_category_term($key);
	return $term ? $term->slug : $key;
}

/* slug thật => tên hiển thị, theo đúng thứ tự thiết kế. */
function dd_categories() {
	$out = array();
	foreach (dd_category_defs() as $key => $label) {
		$out[dd_cat_slug($key)] = $label;
	}
	return $out;
}

function dd_nav_items() {
	return array(
		array('label' => 'Trang chủ', 'url' => dd_url('home'), 'current' => is_front_page()),
		array('label' => 'Thực đơn', 'url' => dd_url('shop'), 'current' => function_exists('is_shop') && (is_shop() || is_product_taxonomy() || is_product())),
		array('label' => 'Đặt tiệc', 'url' => dd_url('tiec'), 'current' => is_page('dat-tiec')),
		array('label' => 'Giỏ hàng', 'url' => dd_url('cart'), 'current' => function_exists('is_cart') && is_cart()),
	);
}

/* Ảnh sản phẩm: ảnh đại diện thật > ảnh thiết kế theo SKU > ảnh theo danh mục > ảnh giữ chỗ của Woo. */
function dd_product_image($product, $size = 'large') {
	$id  = is_object($product) ? $product->get_id() : (int) $product;
	$url = get_the_post_thumbnail_url($id, $size);
	if ($url) {
		return $url;
	}
	if (!is_object($product) && function_exists('wc_get_product')) {
		$product = wc_get_product($id);
	}
	$sku  = is_object($product) ? $product->get_sku() : '';
	$seed = dd_seed_product_images();
	if ($sku && isset($seed[$sku])) {
		return $seed[$sku];
	}
	$terms = get_the_terms($id, 'product_cat');
	if ($terms && !is_wp_error($terms)) {
		foreach (dd_category_defs() as $key => $label) {
			foreach ($terms as $t) {
				if ($t->name === $label) {
					$cat_img = dd_category_image($key);
					if ($cat_img) {
						return $cat_img;
					}
				}
			}
		}
	}
	return function_exists('wc_placeholder_img_src') ? wc_placeholder_img_src() : '';
}

/* Ảnh danh mục theo khóa thiết kế: ảnh gán cho danh mục trong WooCommerce > ảnh thiết kế. */
function dd_category_image($key) {
	$term = dd_category_term($key);
	if ($term) {
		$thumb_id = (int) get_term_meta($term->term_id, 'thumbnail_id', true);
		if ($thumb_id) {
			$url = wp_get_attachment_image_url($thumb_id, 'medium_large');
			if ($url) {
				return $url;
			}
		}
	}
	$seed = dd_seed_category_images();
	return isset($seed[$key]) ? $seed[$key] : '';
}

function dd_cart_count() {
	return (function_exists('WC') && WC()->cart) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

function dd_cart_link_html() {
	$n = dd_cart_count();
	ob_start();
	?>
	<a id="header-cart-link" href="<?php echo esc_url(dd_url('cart')); ?>" aria-label="<?php echo esc_attr(sprintf('Xem giỏ hàng, %d món', $n)); ?>" class="relative inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded hover:bg-light-primary-container transition-colors duration-state-change">
		<span class="material-symbols-outlined text-[24px]" aria-hidden="true">shopping_cart</span>
		<span id="header-cart-count" class="absolute top-1 right-1 min-w-[20px] h-[20px] px-1 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm flex items-center justify-center tabular-nums"><?php echo (int) $n; ?></span>
	</a>
	<?php
	return ob_get_clean();
}

/* Cập nhật số lượng giỏ hàng trên header khi thêm món bằng AJAX. */
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
	$fragments['a#header-cart-link'] = dd_cart_link_html();
	return $fragments;
});

/* ---------- WooCommerce: giao diện & định dạng ---------- */
add_filter('woocommerce_enqueue_styles', '__return_empty_array'); // dùng CSS của theme
add_filter('loop_shop_per_page', function () { return 100; }, 20); // Thực đơn hiện đủ món, lọc bằng tab
add_filter('woocommerce_coupons_enabled', '__return_false');       // thiết kế không có ô mã giảm giá
add_filter('woocommerce_cart_needs_shipping_address', '__return_false');

// Định dạng tiền: 169.000 ₫
add_filter('woocommerce_currency', function () { return 'VND'; });
add_filter('wc_get_price_decimals', function () { return 0; });
add_filter('wc_get_price_thousand_separator', function () { return '.'; });
add_filter('wc_get_price_decimal_separator', function () { return ','; });
add_filter('woocommerce_price_format', function () { return '%2$s&nbsp;%1$s'; });

// Contact Form 7: không tự bọc <p>/<br> để giữ đúng bố cục form.
add_filter('wpcf7_autop_or_not', '__return_false');

/* ---------- Thanh toán: trường dữ liệu ---------- */
/*
 * Giữ nguyên tên trường chuẩn (billing_first_name, billing_last_name, billing_phone,
 * billing_email, billing_address_1, order_comments). Chỉ ẩn trường không dùng và thêm x_dom_birthday.
 */
add_filter('woocommerce_checkout_fields', function ($fields) {
	$billing = isset($fields['billing']) ? $fields['billing'] : array();
	$keep    = array('billing_email', 'billing_phone', 'billing_last_name', 'billing_first_name', 'billing_address_1');
	$new     = array();
	foreach ($keep as $key) {
		if (isset($billing[$key])) {
			$new[$key]             = $billing[$key];
			$new[$key]['required'] = true;
		}
	}
	$new['x_dom_birthday'] = array(
		'type'     => 'date',
		'label'    => 'Ngày sinh',
		'required' => false,
		'class'    => array('form-row-wide'),
		'priority' => 110,
	);
	$fields['billing']  = $new;
	$fields['shipping'] = array();
	return $fields;
}, 99);

/* SĐT: bỏ khoảng trắng/dấu chấm/gạch và đổi +84/84 ở đầu thành 0 (khóa nhận diện khách P1-S04). */
add_filter('woocommerce_process_checkout_field_billing_phone', function ($value) {
	$v = preg_replace('/[\s.\-()]/', '', (string) $value);
	if (preg_match('/^(?:\+84|84)(\d{9})$/', $v, $m)) {
		$v = '0' . $m[1];
	}
	return $v;
});

add_action('woocommerce_after_checkout_validation', function ($data, $errors) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Woo đã kiểm tra nonce trước hook này.
	if (empty($_POST['consent_data'])) {
		$errors->add('consent_data_required', 'Bạn cần đồng ý xử lý dữ liệu cá nhân để đặt hàng.');
	}
	if (!empty($data['x_dom_birthday'])) {
		$d = DateTime::createFromFormat('Y-m-d', $data['x_dom_birthday']);
		if (!$d || $d->format('Y-m-d') !== $data['x_dom_birthday'] || $d > new DateTime('today')) {
			$errors->add('x_dom_birthday_invalid', 'Ngày sinh không hợp lệ.');
		}
	}
}, 10, 2);

/* Lưu vào đơn hàng (meta hiển thị qua REST API để tích hợp Odoo đọc được). */
add_action('woocommerce_checkout_create_order', function ($order, $data) {
	if (!empty($data['x_dom_birthday'])) {
		$order->update_meta_data('x_dom_birthday', sanitize_text_field($data['x_dom_birthday']));
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$marketing = !empty($_POST['x_dom_consent_marketing']) ? 1 : 0;
	$order->update_meta_data('x_dom_consent_marketing', $marketing);
	if ($marketing) {
		$order->update_meta_data('x_dom_consent_date', current_time('mysql'));
	}
}, 10, 2);

/* Hiển thị trong trang chi tiết đơn ở khu quản trị để kiểm thử. */
add_action('woocommerce_admin_order_data_after_billing_address', function ($order) {
	$birthday = $order->get_meta('x_dom_birthday');
	$consent  = $order->get_meta('x_dom_consent_marketing');
	$date     = $order->get_meta('x_dom_consent_date');
	echo '<p><strong>Ngày sinh:</strong> ' . esc_html($birthday ? $birthday : '—') . '</p>';
	echo '<p><strong>Đồng ý nhận tin khuyến mãi:</strong> ' . ($consent ? 'Có' : 'Không') . ($date ? ' (' . esc_html($date) . ')' : '') . '</p>';
});
