# Domino Demo – hướng dẫn cài đặt (đồ án CRM)

Theme độc lập (không cần theme cha). Cần plugin **WooCommerce** và **Contact Form 7**.
Sản phẩm dùng dữ liệu của dự án: 32 sản phẩm SP001–SP032 (`data/products.csv`) đã nhập vào WooCommerce; theme **không** có file nhập sản phẩm riêng.

## 1. Đưa theme vào WordPress (Docker của dự án)
`docker-compose.yml` đã có dòng gắn thư mục `./domino-demo` vào `wp-content/themes/domino-demo` của container `wordpress`.
1. Chép thư mục `domino-demo` này vào gốc dự án (ghi đè thư mục `domino-demo` rỗng hiện có).
2. `docker compose up -d wordpress` (tạo lại container để nhận dòng gắn thư mục).
3. wp-admin → **Giao diện** → kích hoạt **Domino Demo**.

(Cách khác: nén thư mục thành .zip → Giao diện → Cài đặt giao diện → Tải lên.)

## 2. Khi kích hoạt, theme tự làm
- Tạo trang **Đặt tiệc** (`dat-tiec`) và **Chính sách dữ liệu** (`chinh-sach-du-lieu`) nếu chưa có.
- Đổi nội dung trang **Giỏ hàng** và **Thanh toán** sang shortcode `[woocommerce_cart]`, `[woocommerce_checkout]` (bản khối/Blocks của Woo không dùng được template của theme).
- Bật **Thanh toán khi nhận hàng (COD)** và cho phép khách mua không cần tài khoản.
- Ép định dạng tiền `169.000 ₫`.

## 3. Việc còn lại làm tay
1. **Cài Contact Form 7**, tạo form theo `cf7/dat-tiec-form.txt`, dán shortcode vào nội dung trang **Đặt tiệc**.
2. WooCommerce → Cài đặt → Nâng cao: kiểm tra trang Cửa hàng (nên đổi tên "Thực đơn"), Giỏ hàng, Thanh toán đã gán đúng.
3. Danh mục sản phẩm phải tên đúng: **Pizza, Combo, Món phụ, Gà, Đồ uống, Tráng miệng** (theme tìm theo tên, không phụ thuộc slug).
4. Ảnh: sản phẩm chưa có ảnh sẽ dùng ảnh mẫu theo danh mục (5 món có ảnh thiết kế riêng: SP002, SP003, SP016, SP019, SP031). Tải ảnh thật làm ảnh đại diện để thay.

## 4. Dữ liệu đơn hàng cho tích hợp Odoo
- Mỗi đơn có thêm meta: `x_dom_birthday`, `x_dom_consent_marketing` (1/0), `x_dom_consent_date` (xem ở trang chi tiết đơn trong wp-admin; có trong REST API của Woo).
- SĐT được chuẩn hóa về dạng `0xxxxxxxxx` ngay khi đặt hàng (bỏ khoảng trắng, đổi +84/84 thành 0).
- Form đặt tiệc: trường ẩn `source_id` mặc định "Form WordPress" (trùng cột `nguon` của `leads_b2b.csv`), `campaign_id` để trống; ghi đè nếu URL có `?utm_source=...&utm_campaign=...`.
- `x_dom_consent_marketing` là tên đề xuất, nhóm chưa chốt; khi chốt tên khác chỉ cần đổi trong `functions.php`.

## 5. Kiểm tra sau khi cài
1. Đặt thử một đơn đủ SĐT, email, tick đồng ý → mở đơn trong wp-admin, xem SKU, SĐT, meta.
2. Gửi thử form Đặt tiệc.
3. Giỏ bỏ: thêm món, nhập email, rời trang.

## Lưu ý
- Tailwind chạy qua CDN (như bản thiết kế): máy xem website cần Internet.
- Cấu trúc: `header.php`/`footer.php` dùng chung; `front-page.php` (Trang chủ); `woocommerce/` chứa Thực đơn, Chi tiết, Giỏ hàng, Thanh toán, Cảm ơn.
