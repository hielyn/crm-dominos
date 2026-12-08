# 07 - Trạng thái hệ thống thật (A cập nhật; đây là nguồn đúng nhất về kỹ thuật)
Cập nhật lần cuối: 29/11/2026. Odoo + PostgreSQL chạy ổn (đã đồng bộ mật khẩu Postgres). Mailpit Up (healthy, cổng 8025). WordPress Up tại http://localhost:8081, mới tới trang chọn ngôn ngữ cài đặt, CHƯA cài WordPress/WooCommerce. Mục ghi `[A cập nhật]` = A chưa công bố; AI không được tự điền.

## Truy cập chung qua Tailscale (quyết định 29/11)
- Máy chủ: máy của A (Docker). Gói Tailscale Personal; B và C được mời bằng Gmail/GitHub cá nhân.
- Địa chỉ Tailscale của máy A: **100.95.96.10** (chỉ truy cập được khi đã vào mạng Tailscale của nhóm; không đăng công khai). Odoo `http://100.95.96.10:8069`, Mailpit `http://100.95.96.10:8025`, WordPress `http://100.95.96.10:8081`.
- B và C vào bằng Gmail cá nhân. Trạng thái: A đã có IP Tailscale; B, C chưa xác nhận truy cập được. WordPress CHƯA cài (cài lần đầu qua `http://100.95.96.10:8081`, không qua localhost).
- `web.base.url` và `web.base.url.freeze`: `[A cập nhật]`.
- Tài khoản của B và C trên hệ thống chung: A quyết định cấp **quyền quản trị** (mỗi người một tài khoản riêng, đề xuất `lan`, `ailinh`); chưa tạo.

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
- **Cập nhật 02/12 (A báo):** Point of Sale đã có sẵn; Nhân viên đã cài (có 2 hồ sơ nhân viên: A và 1 admin); Mẫu báo giá đã bật; Khuyến mãi/khách hàng thân thiết (Loyalty) đã bật và lưu (cần xác nhận module Loyalty đã thật sự cài và tạo được chương trình); Automation: hệ thống đang có `test_base_automation` (module kiểm thử của Odoo, nên gỡ) kéo theo `base_automation`. Theo ảnh Apps: có thêm Nhà hàng (`pos_restaurant`), Ngày nghỉ, Email Marketing, SMS Marketing, Helpdesk Management (`helpdesk_mgmt`) ở trạng thái đã cài (suy từ nút bấm trong ảnh, A xác nhận).
- Ứng dụng chỉ có bản Enterprise hiện nút "Nâng cấp" (Kế toán, Studio, Tự động hóa marketing, Ký tên, Hỗ trợ, VoIP...): không dùng được trên Community.
- **Máy chủ thư đi:** đã cấu hình Mailpit (SMTP `mailpit`, cổng 1025, không mã hóa); kiểm tra kết nối thành công, thư thử đã xuất hiện trong Mailpit (09/11).
- **Sẽ viết:** `dominos_crm_extension` (A), `dominos_report` (B).

## Quyết định Loyalty của A (06/12) - nhóm duyệt các mục [?]
- **Điểm và hạng:** điểm của module Loyalty = điểm đổi quà; hạng tính riêng theo số đơn trong 12 tháng bằng cron, lưu `x_dom_tier` (không lưu hai loại điểm). A đã chốt.
- **Hạn dùng điểm:** A chọn làm bằng code ngoài (module `dominos_crm_extension`): điểm của một khách **hết hạn khi không có hoạt động sau N tháng** (cron định kỳ, N là tham số hệ thống, mặc định 12 tháng theo Papa Rewards trong tài liệu của C). Không làm hạn theo từng điểm (FIFO). Khả thi và các trường của `loyalty.card`: chưa kiểm chứng trên Odoo của nhóm; nếu không làm được thì ghi là giới hạn nền tảng. Voucher quà và voucher sinh nhật hạn 30 ngày.
- **Voucher sinh nhật:** cron ngày đầu mỗi tháng, đọc tháng sinh (`x_dom_birthday`), mỗi khách một voucher 80.000 VND mỗi năm. Lan cập nhật ngày sinh trong dataset.
- **Chờ nhóm duyệt:** tỷ lệ điểm (đề xuất 1 điểm = 10.000 VND; quà 50 / 100 / 150 điểm), ngưỡng hạng cho dataset demo (đề xuất Kim Cương từ 9 đơn, Vàng từ 5 đơn trong 137 ngày), hệ số điểm theo hạng (tùy chọn).

## Cập nhật 02/12 (A báo + ảnh)
- `test_base_automation` đã gỡ, `base_automation` còn (xác nhận bởi A).
- **Loyalty có trong Odoo Community 17.0 của nhóm:** danh sách module có `loyalty`, `sale_loyalty`, `sale_loyalty_delivery`, `pos_loyalty`, `pos_sale_loyalty`, `pos_restaurant_loyalty`, `website_sale_loyalty` (thấy trong Apps). Trạng thái đã cài của từng module và việc tạo được chương trình: chờ A xác nhận.
- **Hồ sơ nhân viên (8 người, thấy trong ảnh):** 6 user vai trò gắn phòng ban: Kế toán (KT), Cửa hàng trưởng (CHT), Marketing (MKT), Chăm sóc khách hàng (CSKH), Sales B2B, Thu ngân (TN); cộng 2 tài khoản quản trị: Hà Yến Linh (A) và Ngọc Lan (B). Phòng ban đang có: Ban quản lý (2), Chăm sóc khách hàng (1), Cửa hàng (2), Kinh doanh B2B (1), Kế toán (1), Marketing (1). Quy ước email vai trò: `<tên>.<mã vai trò>@dominos...` (phần đuôi bị cắt trong ảnh).
- **Chưa thấy:** user BQL riêng và hồ sơ nhân viên của Ái Linh (C); A cần xác nhận (B và C đều đã đăng nhập hệ thống chung thành công).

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
