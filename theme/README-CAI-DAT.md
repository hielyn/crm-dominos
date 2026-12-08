# Domino Demo – hướng dẫn cài đặt

Theme độc lập (không cần theme cha). Cần plugin **WooCommerce** và **Contact Form 7**.

## 1. Cài theme
1. Nén thư mục `domino-demo` thành `.zip` (hoặc dùng file zip có sẵn) → **Giao diện → Cài đặt giao diện → Tải lên** → Kích hoạt.
2. Khi kích hoạt, theme tự tạo 2 trang: `dat-tiec` (Đặt tiệc) và `chinh-sach-du-lieu` (Chính sách dữ liệu).

## 2. Cấu hình WooCommerce
- **Trang Giỏ hàng và Thanh toán phải dùng shortcode (cổ điển), không dùng khối Block.** Sửa trang Giỏ hàng: nội dung chỉ gồm `[woocommerce_cart]`; trang Thanh toán: `[woocommerce_checkout]`.
- **WooCommerce → Cài đặt → Nâng cao**: gán đúng trang Cửa hàng (đổi tên thành "Thực đơn"), Giỏ hàng, Thanh toán.
- **Cài đặt → Thanh toán**: bật *Thanh toán khi nhận hàng (COD)*, tắt các cổng khác.
- **Cài đặt → Chung**: bật cho phép khách mua không cần tài khoản (guest checkout) ở mục Tài khoản và quyền riêng tư; quốc gia cửa hàng chọn Việt Nam.
- **Sản phẩm → Nhập**: chọn `data/san-pham-import.csv` (7 sản phẩm mẫu, đủ SKU SP001–SP007 và 6 danh mục). Slug danh mục phải là: `pizza`, `combo`, `mon-phu`, `ga`, `do-uong`, `trang-mieng` (kiểm tra ở Sản phẩm → Danh mục, sửa slug nếu khác).
- Tiền tệ, dấu phân cách và vị trí ký hiệu ₫ đã được theme ép đúng định dạng `169.000 ₫`.

## 3. Form Đặt tiệc
Làm theo `cf7/dat-tiec-form.txt`, rồi dán shortcode Contact Form 7 vào nội dung trang **Đặt tiệc**.

## 4. Ảnh
Ảnh mẫu lấy từ bản thiết kế (liên kết ngoài, có thể hết hạn). Hãy tải ảnh thật làm **ảnh đại diện** cho từng sản phẩm và ảnh danh mục; theme ưu tiên ảnh thật.

## 5. Dữ liệu đơn hàng dành cho tích hợp Odoo
Mỗi đơn lưu thêm meta: `x_dom_birthday`, `x_dom_consent_marketing` (1/0), `x_dom_consent_date`. Xem ở trang chi tiết đơn (khu quản trị).

## 6. Kiểm tra sau khi cài
1. Đặt thử một đơn đủ SĐT, email, tick đồng ý.
2. Gửi thử form Đặt tiệc.
3. Giỏ bỏ: thêm món, nhập email, rời trang.

## Lưu ý
- Tailwind chạy qua CDN (như bản thiết kế): cần Internet khi xem website. Phù hợp demo, không dùng cho sản phẩm thật.
- Cấu trúc: `header.php`, `footer.php` dùng chung; `front-page.php` (Trang chủ); `woocommerce/` chứa Thực đơn, Chi tiết, Giỏ hàng, Thanh toán, Cảm ơn.
