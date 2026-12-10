<?php
/**
 * Plugin Name: Dominos Odoo Connector
 * Description: Đồ án CRM EC213 Nhóm 03 (A8). Form Đặt tiệc (Contact Form 7) -> rule On webhook của Odoo tạo lead; đơn WooCommerce -> đơn bán Odoo qua JSON-2.
 * Version: 1.0.0
 * Requires PHP: 7.4
 *
 * Cấu hình bằng biến môi trường (docker-compose.yml đọc từ .env, không ghi key vào mã):
 *   DOMINOS_ODOO_URL               https://uit-crm-dominos-pizza.odoo.com
 *   DOMINOS_ODOO_API_KEY           API key của user Odoo dùng cho tích hợp
 *   DOMINOS_ODOO_LEAD_WEBHOOK_URL  URL của rule On webhook (integrations/odoo-rules)
 *   DOMINOS_ODOO_ORDER_TEAM        tên sales team cho đơn web, mặc định "Online (Website/App)"
 */

if (!defined('ABSPATH')) {
	exit;
}

const DD_ODOO_META_ID   = '_dominos_odoo_order_id';
const DD_ODOO_META_NAME = '_dominos_odoo_order_name';

function dd_odoo_env($key, $default = '') {
	$v = getenv($key);
	return ($v === false || $v === '') ? $default : $v;
}

function dd_odoo_log($message) {
	if (function_exists('wc_get_logger')) {
		wc_get_logger()->info($message, array('source' => 'dominos-odoo'));
	} else {
		error_log('[dominos-odoo] ' . $message); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
}

/**
 * Gọi JSON-2: POST {url}/json/2/{model}/{method}. Trả về dữ liệu đã decode hoặc WP_Error.
 */
function dd_odoo_call($model, $method, array $params) {
	$url = rtrim(dd_odoo_env('DOMINOS_ODOO_URL'), '/');
	$key = dd_odoo_env('DOMINOS_ODOO_API_KEY');
	if (!$url || !$key) {
		return new WP_Error('dd_odoo_config', 'Chưa cấu hình DOMINOS_ODOO_URL hoặc DOMINOS_ODOO_API_KEY');
	}
	$resp = wp_remote_post("$url/json/2/$model/$method", array(
		'timeout' => 20,
		'headers' => array(
			'Authorization' => 'bearer ' . $key,
			'Content-Type'  => 'application/json; charset=utf-8',
		),
		'body'    => wp_json_encode((object) $params),
	));
	if (is_wp_error($resp)) {
		return $resp;
	}
	$code = wp_remote_retrieve_response_code($resp);
	$data = json_decode(wp_remote_retrieve_body($resp), true);
	if ($code >= 400) {
		$msg = is_array($data) && isset($data['message']) ? $data['message'] : wp_remote_retrieve_body($resp);
		return new WP_Error('dd_odoo_http', "Odoo $model/$method lỗi HTTP $code: $msg");
	}
	return $data;
}

/* =========================================================
 * 1. Form Đặt tiệc (CF7) -> rule On webhook trên Odoo
 * ======================================================= */
// Nhận cả 2 bộ tên trường: bản trong cf7/dat-tiec-form.txt (party_email...) và form "Form đặt tiệc"
// đang dùng trên site (email, contact-name...). Trường đầu tiên có giá trị được dùng.
const DD_CF7_FIELDS = array(
	'contact_name'    => array('contact_name', 'contact-name'),
	'company_name'    => array('company_name', 'company'),
	'phone'           => array('party_phone', 'phone'),
	'email'           => array('party_email', 'email'),
	'event_date'      => array('event_date', 'event-date'),
	'event_time'      => array('event_time', 'event-time'),
	'guest_count'     => array('guest_count', 'guests'),
	'event_location'  => array('event_location', 'venue'),
	'expected_budget' => array('expected_budget', 'budget'),
	'notes'           => array('party_notes', 'note'),
	'source'          => array('source_id'),
	'campaign'        => array('campaign_id'),
);

function dd_odoo_send_party_form($contact_form) {
	$webhook = dd_odoo_env('DOMINOS_ODOO_LEAD_WEBHOOK_URL');
	if (!$webhook || !class_exists('WPCF7_Submission')) {
		return;
	}
	$submission = WPCF7_Submission::get_instance();
	if (!$submission) {
		return;
	}
	$d   = $submission->get_posted_data();
	$get = function ($key) use ($d) {
		foreach (DD_CF7_FIELDS[$key] as $name) {
			if (isset($d[$name]) && $d[$name] !== '' && $d[$name] !== array()) {
				$v = $d[$name];
				return is_array($v) ? implode(', ', $v) : sanitize_textarea_field((string) $v);
			}
		}
		return '';
	};
	$email = sanitize_email($get('email'));
	if (!$email || $get('contact_name') === '') {
		return; // không phải form Đặt tiệc
	}
	$payload = array();
	foreach (array_keys(DD_CF7_FIELDS) as $key) {
		$payload[$key] = $get($key);
	}
	$payload['email']         = $email;
	$payload['source']        = $payload['source'] ? $payload['source'] : 'Website WordPress';
	$payload['submission_id'] = $contact_form->id() . '-' . $submission->get_meta('timestamp') . '-' . substr(md5($email), 0, 6);
	$resp = wp_remote_post($webhook, array(
		'timeout' => 15,
		'headers' => array('Content-Type' => 'application/json; charset=utf-8'),
		'body'    => wp_json_encode($payload),
	));
	if (is_wp_error($resp) || wp_remote_retrieve_response_code($resp) >= 400) {
		$err = is_wp_error($resp) ? $resp->get_error_message() : wp_remote_retrieve_body($resp);
		dd_odoo_log('Gửi form Đặt tiệc sang Odoo lỗi: ' . $err);
	} else {
		dd_odoo_log('Đã gửi form Đặt tiệc sang Odoo: ' . $payload['email']);
	}
}
// Gửi sang Odoo cả khi CF7 không gửi được thư thông báo (SMTP lỗi), để không mất lead.
add_action('wpcf7_mail_sent', 'dd_odoo_send_party_form');
add_action('wpcf7_mail_failed', 'dd_odoo_send_party_form');

/* =========================================================
 * 2. Đơn WooCommerce -> đơn bán Odoo (JSON-2)
 * ======================================================= */
function dd_odoo_find_or_create_partner(WC_Order $order) {
	$email = strtolower(trim($order->get_billing_email()));
	$found = dd_odoo_call('res.partner', 'search_read', array(
		'domain' => array(array('email', '=ilike', $email)),
		'fields' => array('id'),
		'limit'  => 1,
	));
	if (is_wp_error($found)) {
		return $found;
	}
	if (!empty($found)) {
		return (int) $found[0]['id'];
	}
	$name    = trim($order->get_billing_last_name() . ' ' . $order->get_billing_first_name());
	$created = dd_odoo_call('res.partner', 'create', array('vals_list' => array(array(
		'name'   => $name ? $name : $email,
		'email'  => $email,
		'phone'  => $order->get_billing_phone(),
		'street' => $order->get_billing_address_1(),
	))));
	return is_wp_error($created) ? $created : (int) $created[0];
}

function dd_odoo_id_by_name($model, $name) {
	$rows = dd_odoo_call($model, 'search_read', array(
		'domain' => array(array('name', '=', $name)),
		'fields' => array('id'),
		'limit'  => 1,
	));
	return (!is_wp_error($rows) && !empty($rows)) ? (int) $rows[0]['id'] : 0;
}

/**
 * Đẩy 1 đơn Woo sang Odoo. Chạy lại an toàn: đơn đã có (theo Customer Reference WC-<số đơn>) thì không tạo nữa.
 */
function dd_odoo_sync_order($order_id) {
	$order = wc_get_order($order_id);
	if (!$order || $order->get_meta(DD_ODOO_META_ID)) {
		return;
	}
	$ref = 'WC-' . $order->get_order_number();

	$existing = dd_odoo_call('sale.order', 'search_read', array(
		'domain' => array(array('client_order_ref', '=', $ref)),
		'fields' => array('id', 'name'),
		'limit'  => 1,
	));
	if (is_wp_error($existing)) {
		$order->add_order_note('Odoo: ' . $existing->get_error_message());
		return;
	}
	if (!empty($existing)) {
		$order->update_meta_data(DD_ODOO_META_ID, $existing[0]['id']);
		$order->update_meta_data(DD_ODOO_META_NAME, $existing[0]['name']);
		$order->save();
		return;
	}

	// Sản phẩm: SKU Woo = Internal Reference (default_code) trên Odoo
	$lines   = array();
	$missing = array();
	foreach ($order->get_items() as $item) {
		$product = $item->get_product();
		$sku     = $product ? $product->get_sku() : '';
		$qty     = max(1, (int) $item->get_quantity());
		$found   = $sku ? dd_odoo_call('product.product', 'search_read', array(
			'domain' => array(array('default_code', '=', $sku)),
			'fields' => array('id'),
			'limit'  => 1,
		)) : array();
		if (is_wp_error($found) || empty($found)) {
			$missing[] = $item->get_name() . ($sku ? " ($sku)" : ' (chưa có SKU)');
			continue;
		}
		$lines[] = array(0, 0, array(
			'product_id'      => (int) $found[0]['id'],
			'product_uom_qty' => $qty,
			'price_unit'      => round((float) $item->get_total() / $qty),
		));
	}
	if ($missing) {
		$order->add_order_note('Odoo: không tìm thấy sản phẩm theo SKU: ' . implode(', ', $missing) . '. Chưa tạo đơn bán.');
		return;
	}

	$partner_id = dd_odoo_find_or_create_partner($order);
	if (is_wp_error($partner_id)) {
		$order->add_order_note('Odoo: ' . $partner_id->get_error_message());
		return;
	}
	$vals    = array(
		'partner_id'       => $partner_id,
		'client_order_ref' => $ref,
		'order_line'       => $lines,
		'note'             => $order->get_customer_note(),
	);
	$team_id = dd_odoo_id_by_name('crm.team', dd_odoo_env('DOMINOS_ODOO_ORDER_TEAM', 'Online (Website/App)'));
	if ($team_id) {
		$vals['team_id'] = $team_id;
	}
	$source_id = dd_odoo_id_by_name('utm.source', 'Website WordPress');
	if ($source_id) {
		$vals['source_id'] = $source_id;
	}
	$created = dd_odoo_call('sale.order', 'create', array('vals_list' => array($vals)));
	if (is_wp_error($created)) {
		$order->add_order_note('Odoo: ' . $created->get_error_message());
		return;
	}
	$so_id = (int) $created[0];
	dd_odoo_call('sale.order', 'action_confirm', array('ids' => array($so_id)));
	$so = dd_odoo_call('sale.order', 'read', array('ids' => array($so_id), 'fields' => array('name', 'state')));
	$so_name = (!is_wp_error($so) && !empty($so)) ? $so[0]['name'] : "#$so_id";

	$order->update_meta_data(DD_ODOO_META_ID, $so_id);
	$order->update_meta_data(DD_ODOO_META_NAME, $so_name);
	$order->save();
	$order->add_order_note("Odoo: đã tạo đơn bán $so_name ($ref).");
	dd_odoo_log("Đơn $ref -> $so_name");
}

// Đơn COD chuyển sang "Đang xử lý" ngay sau khi đặt; đơn đã thanh toán sang "Hoàn thành".
add_action('woocommerce_order_status_processing', 'dd_odoo_sync_order');
add_action('woocommerce_order_status_completed', 'dd_odoo_sync_order');

// Nút trong trang quản trị đơn: Order actions › "Gửi lại sang Odoo"
add_filter('woocommerce_order_actions', function ($actions) {
	$actions['dd_odoo_resync'] = 'Gửi lại sang Odoo';
	return $actions;
});
add_action('woocommerce_order_action_dd_odoo_resync', function ($order) {
	$order->delete_meta_data(DD_ODOO_META_ID);
	$order->save();
	dd_odoo_sync_order($order->get_id());
});

add_action('woocommerce_admin_order_data_after_billing_address', function ($order) {
	$name = $order->get_meta(DD_ODOO_META_NAME);
	echo '<p><strong>Đơn bán Odoo:</strong> ' . esc_html($name ? $name : 'chưa tạo') . '</p>';
}, 20);
