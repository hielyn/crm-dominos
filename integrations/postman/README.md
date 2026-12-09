# B5 · Gọi JSON-2 bằng Postman
1. Postman › Import 2 file trong thư mục này.
2. Environments › **CRM Dominos - Odoo Education** › dán API key vào biến `api_key` (cột Current value; loại **secret** đã đặt sẵn). Không lưu key vào collection hay vào file trong repo.
3. Chọn environment đó, chạy lần lượt request 1 → 7. Request 2 tự lưu id lead vào biến `lead_id` để request 3, 4 dùng.

| Request | Đề B5 bước 3 | Kết quả mong đợi |
|---|---|---|
| 1 | `crm.lead` search_read cơ hội Won, chỉ 4 field | danh sách cơ hội Won (khớp CRM › Pipeline, lọc Won) |
| 2 | `crm.lead` create "Lead tạo từ Postman" | mảng id, ví dụ `[123]` |
| 3 | `crm.lead` write Expected Revenue | `true` |
| 4 | read lại để đối chiếu | `expected_revenue` = 15000000 |
| 5 | lỗi: sai tên field | lỗi báo field `doanh_thu` không tồn tại trên `crm.lead` |
| 6 | lỗi: thiếu API key | HTTP 401, chưa xác thực |
| 7 | lỗi: sai tên method | HTTP 404, method không tồn tại |
Mã lỗi và câu thông báo thật cần chụp từ chính database rồi giải thích trong báo cáo (B5c).

**Ảnh cho báo cáo:** mỗi request chụp URL, body, kết quả. Trước khi chụp hoặc quay video: ẩn tab Environment, không mở biến `api_key`. Nếu lỡ lộ key: thu hồi ngay ở Preferences › Account Security.

**Phần mô tả B5a, B5b cần viết:** bật Developer mode; Settings › Technical › Models/Fields; trang `/doc` của database; tài liệu External API chính thức của Odoo; API key tạo ở Preferences › Account Security, có thời hạn, mang quyền của user tạo ra nó; endpoint `POST /json/2/<model>/<method>`; header `Authorization: bearer <API key>`.
