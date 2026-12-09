/* Domino Demo – JS giao diện. Không thay đổi logic đặt hàng của WooCommerce. */
(function ($) {
	'use strict';

	/* Menu di động */
	var toggle = document.getElementById('mobile-menu-toggle');
	var drawer = document.getElementById('mobile-nav-drawer');
	if (toggle && drawer) {
		toggle.addEventListener('click', function () {
			var isHidden = drawer.classList.contains('hidden');
			drawer.classList.toggle('hidden');
			toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
		});
	}

	/* Thực đơn: lọc theo danh mục (tab) */
	var tablist = document.querySelector('[role="tablist"][data-active]');
	if (tablist) {
		var tabs = tablist.querySelectorAll('.filter-tab');
		var cards = document.querySelectorAll('.product-card');
		var ON = 'bg-light-primary text-light-on-primary';
		var OFF = 'bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant';
		var applyFilter = function (cat) {
			tabs.forEach(function (t) {
				var on = t.getAttribute('data-category') === cat;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				(on ? OFF : ON).split(' ').forEach(function (c) { t.classList.remove(c); });
				(on ? ON : OFF).split(' ').forEach(function (c) { t.classList.add(c); });
			});
			cards.forEach(function (card) {
				var list = (card.getAttribute('data-category') || '').split(' ');
				card.classList.toggle('hidden', !(cat === 'all' || list.indexOf(cat) !== -1));
			});
		};
		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () { applyFilter(tab.getAttribute('data-category')); });
		});
		applyFilter(tablist.getAttribute('data-active') || 'all');
	}

	/* Chi tiết sản phẩm: nút +/− số lượng */
	var qtyInput = document.getElementById('product-qty');
	var minus = document.getElementById('qty-minus');
	var plus = document.getElementById('qty-plus');
	if (qtyInput && minus && plus) {
		minus.addEventListener('click', function () {
			var v = parseInt(qtyInput.value || '1', 10);
			if (v > 1) { qtyInput.value = String(v - 1); }
		});
		plus.addEventListener('click', function () {
			qtyInput.value = String(parseInt(qtyInput.value || '1', 10) + 1);
		});
	}

	/* Giỏ hàng: nút +/− rồi gửi cập nhật cho WooCommerce (cart.js xử lý AJAX) */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest ? e.target.closest('.cart_item .qty-minus, .cart_item .qty-plus') : null;
		if (!btn) { return; }
		var item = btn.closest('.cart_item');
		var input = item.querySelector('input.item-qty');
		if (!input) { return; }
		var q = parseInt(input.value || '1', 10);
		q = btn.classList.contains('qty-plus') ? q + 1 : Math.max(1, q - 1);
		if (String(q) === input.value) { return; }
		input.value = String(q);
		$(input).trigger('change');
		var form = input.form;
		var upd = form ? form.querySelector('[name="update_cart"]') : null;
		if (upd) {
			upd.disabled = false;
			upd.removeAttribute('aria-disabled');
			upd.click();
		}
	});

	/* Thêm vào giỏ bằng AJAX: cập nhật số trên header và hiện thông báo nhỏ */
	var toast = document.getElementById('cart-toast');
	var toastTimer;
	$(document.body).on('added_to_cart', function (e, fragments) {
		if (fragments && fragments['a#header-cart-link']) {
			$('a#header-cart-link').replaceWith(fragments['a#header-cart-link']);
		}
		if (toast) {
			toast.classList.remove('hidden');
			clearTimeout(toastTimer);
			toastTimer = setTimeout(function () { toast.classList.add('hidden'); }, 2500);
		}
	});

	/* Form Đặt tiệc: lấy nguồn/chiến dịch từ đường dẫn (utm_source, utm_campaign) nếu có */
	var params = new URLSearchParams(window.location.search);
	var fillHidden = function (name, value) {
		if (!value) { return; }
		document.querySelectorAll('input[name="' + name + '"]').forEach(function (el) { el.value = value; });
	};
	fillHidden('source_id', params.get('utm_source'));
	fillHidden('campaign_id', params.get('utm_campaign'));
})(jQuery);
