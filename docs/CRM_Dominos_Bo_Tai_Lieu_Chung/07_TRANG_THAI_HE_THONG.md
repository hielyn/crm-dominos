# 07 - Trạng thái hệ thống thật (A cập nhật; đây là nguồn đúng nhất về kỹ thuật)
Cập nhật lần cuối: 29/11/2026. Odoo + PostgreSQL chạy ổn (đã đồng bộ mật khẩu Postgres). Mailpit Up (healthy, cổng 8025). WordPress Up tại http://localhost:8081, mới tới trang chọn ngôn ngữ cài đặt, CHƯA cài WordPress/WooCommerce. Mục ghi `[A cập nhật]` = A chưa công bố; AI không được tự điền.

## Phiên bản
| Thành phần | Giá trị |
|---|---|
| Odoo | 17.0 Community (image `odoo:17.0`, bản đang chạy 17.0-20260908) |
| CSDL | PostgreSQL 15 |
| Database Odoo của A | `dominos` |
| Ngôn ngữ | Tiếng Anh (en_US) và Tiếng Việt (vi_VN) đều đã bật (đạt yêu cầu rubric) |
| Demo data | Tắt |
| Môi trường của A | Windows, Docker 29.9.2, Docker Compose v5.6.1 |

## Dịch vụ Docker (repo `docker-compose.yml`)
| Dịch vụ | Địa chỉ | Ghi chú |
|---|---|---|
| odoo | http://localhost:8069 | addons: `addons/` và `addons/oca-helpdesk` |
| db | (nội bộ) | PostgreSQL |
| mailpit | http://localhost:8025 | SMTP trong mạng Docker: `mailpit:1025` |
| wordpress | http://localhost:8081 (mặc định; đổi bằng `WP_PORT` trong `.env`) | cài plugin WooCommerce. Máy của A: cổng 8080 đã bị ứng dụng khác chiếm |
| wp-db | (nội bộ) | MariaDB 11 |
WordPress gọi Odoo tại `http://odoo:8069/jsonrpc` (JSON-RPC, dùng API key của Odoo).

## Module Odoo
- **Đã cài (A xác nhận):** CRM, Bán hàng (Sales), Xuất hóa đơn (Invoicing), Tồn kho (Inventory), Email Marketing, Thảo luận, Liên hệ, Lịch, OCA `helpdesk_mgmt`.
- **Đang cài / chưa xác nhận:** Automation Rules (`base_automation`), Point of Sale, Discount & Loyalty, bật Leads trong CRM, Mẫu báo giá. `[A cập nhật]`
- **Máy chủ thư đi:** đã cấu hình Mailpit (SMTP `mailpit`, cổng 1025, không mã hóa); kiểm tra kết nối thành công, thư thử đã xuất hiện trong Mailpit (09/11).
- **Sẽ viết:** `dominos_crm_extension` (A), `dominos_report` (B).

## Cấu hình nền đã xong (A4.2.1, 09/11)
- Tiền tệ công ty: VND | Múi giờ tài khoản admin: Asia/Ho_Chi_Minh | Avatar admin: đã đổi | Email admin: là email sinh viên của A.
- Còn lại của A4.2.1: Sales team, pipeline, lead, lý do thất bại, layout báo giá/hóa đơn, user và phân quyền `[A cập nhật]`.

## Người dùng, phòng ban và phân quyền (A báo đã cài theo bảng này, 29/11; chưa gửi ảnh kiểm thử)
| User | Phòng ban | Đội ngũ kinh doanh | Quyền ứng dụng chính (Odoo 17.0) | Ghi chú |
|---|---|---|---|---|
| TN (Thu ngân) | Cửa hàng | Cửa hàng (POS) | Bán hàng: Người dùng, chỉ tài liệu của mình; Point of Sale: Người dùng | Đã bỏ quyền dư (Tồn kho, Kế toán, Nhân viên: Quản trị viên, Ngày nghỉ: Quản trị viên, Email Marketing, Helpdesk) |
| CHT | Cửa hàng | Cửa hàng (POS) | CRM và Bán hàng: tất cả tài liệu; Tồn kho: Người dùng; Helpdesk (OCA): Người dùng | Có thể bật Tạo Liên hệ và Hiển thị menu lead |
| CSKH | Chăm sóc khách hàng | Hotline | CRM: tất cả tài liệu; Helpdesk (OCA): Người dùng | Có thể bật Tạo Liên hệ và Hiển thị menu lead |
| MKT | Marketing | Online (Website/App) | CRM: chỉ tài liệu của mình; Email Marketing: Quản trị viên | Có thể bật Hiển thị menu lead |
| Sales B2B | Kinh doanh B2B | Đơn tiệc B2B | CRM và Bán hàng: chỉ tài liệu của mình | Có thể bật Tạo Liên hệ và Hiển thị menu lead |
| KT | Kế toán | (trống) | Kế toán/Hóa đơn: mức lập hóa đơn hoặc kế toán | Có thể bật Tạo Liên hệ và Đa tiền tệ |
| BQL | Ban quản lý | (trống) | CRM và Bán hàng: tất cả tài liệu (xem báo cáo) | Odoo Community không có quyền chỉ-đọc thuần, nên BQL có quyền sửa: ghi rõ trong báo cáo |
| Admin | IT | (trống) | Quản trị toàn bộ | Tài khoản của A |
Quy ước email đăng nhập của 7 user: `[A cập nhật]`. Các mục "Có thể bật" là tùy chọn; chưa xác nhận đã bật hay chưa.

## Sales team, pipeline, lý do mất (A báo hoàn thành Bước 6 ngày 29/11; tên theo hướng dẫn đã chốt)
- **Đội ngũ kinh doanh (4):** `Online (Website/App)`, `Hotline`, `Cửa hàng (POS)`, `Đơn tiệc B2B`.
- **Giai đoạn (5):** `Mới`, `Đã liên hệ`, `Đã báo giá`, `Thương lượng`, `Thắng` (giai đoạn thắng).
- **Lý do mất (6):** `Giá cao`, `Trùng lịch`, `Chọn đối thủ`, `Không đủ năng lực giao đúng giờ`, `Không phản hồi`, `Hủy sự kiện`.
- Giao diện tiếng Việt: Sales Team = Đội ngũ kinh doanh; Pipeline = Quy trình; Lost Reasons = Lý do mất. Chế độ nhà phát triển phải bật mới thấy mục Giai đoạn.
- Layout báo giá/hóa đơn: `[A cập nhật]`

## Trường tùy chỉnh (ĐỀ XUẤT, chờ A xác nhận trước khi B và C dùng)
| Đối tượng | Tên kỹ thuật đề xuất | Ý nghĩa |
|---|---|---|
| Khách (res.partner) | `x_dom_fav_food`, `x_dom_birthday`, `x_dom_pref_channel`, `x_dom_tier` | sở thích món, ngày sinh, kênh đặt ưu tiên, hạng thành viên |
| Khách | `x_dom_rfm_r`, `x_dom_rfm_f`, `x_dom_rfm_m`, `x_dom_rfm_segment` | điểm R/F/M và nhãn phân khúc |
| Đơn bán (sale.order) | `x_dom_channel`, `x_dom_edt`, `x_dom_adt`, `x_dom_is_late` | kênh, thời gian giao dự kiến/thực tế, cờ trễ |
| Ticket | `x_dom_sla_deadline` | hạn xử lý SLA |
Giá trị `x_dom_rfm_segment` (nhãn theo tài liệu nguồn): mới, thường xuyên, VIP, at-risk (30-60 ngày không mua), không mua lại. Mã giá trị kỹ thuật `[A cập nhật]`.
Điểm loyalty lưu ở module Discount & Loyalty (nếu có trên Community 17.0, chưa kiểm chứng), không tạo trường điểm riêng khi A chưa quyết.
