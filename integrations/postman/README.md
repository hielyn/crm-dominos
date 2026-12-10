# B5 · Gọi JSON-2 bằng Postman
1. Postman › mở thư mục gốc repo làm workspace (native Git). Postman tự nhận collection `CRM Dominos - B5 JSON-2/` (mỗi request một file `.request.yaml`) và environment `CRM Dominos - Odoo Education.environment.yaml` nhờ `.postman/resources.yaml`. Không cần Import.
2. Mở environment (bấm file trong cây thư mục hoặc biểu tượng cạnh ô chọn environment) › dán API key vào giá trị `api_key` (loại **secret**). Postman giữ giá trị này trên máy, file `.yaml` vẫn để `value: ''`: kiểm tra lại trước khi commit. Không sửa key trực tiếp trong file `.yaml`.
3. Chọn environment đó, chạy lần lượt request 1 → 7. Request 2 tự lưu id lead vào biến `lead_id` để request 3, 4 dùng.

| Request | Đề B5 bước 3 | Kết quả mong đợi |
|---|---|---|
| 1 | `crm.lead` search_read cơ hội Won, chỉ 4 field | danh sách cơ hội Won (khớp CRM › Pipeline, lọc Won) |
| 2 | `crm.lead` create "Lead tạo từ Postman" | mảng id, ví dụ `[123]` |
| 3 | `crm.lead` write Expected Revenue | `true` |
| 4 | read lại để đối chiếu | `expected_revenue` = 15000000 |
| 5 | lỗi: sai tên field | HTTP 500, `builtins.ValueError`: "Invalid field crm.lead.doanh_thu in condition ('doanh_thu', '>', 0)" |
| 6 | lỗi: thiếu API key | HTTP 401, `werkzeug.exceptions.Unauthorized`: "User not authenticated, use an API Key with a Bearer Authorization header." |
| 7 | lỗi: sai tên method | HTTP 404, `werkzeug.exceptions.NotFound`: "The method 'crm.lead.search_reed' does not exist" |
Đã chạy thử request 1, 5, 6, 7 trên database ngày 11/12 (server `saas~20.1`): kết quả đúng như bảng. Ngày 11/12 A chạy đủ 7 request trên Postman: đạt; lead "Lead tạo từ Postman" id 752, Expected Revenue 15.000.000. Lead 752 không có activity: rule R4 "Phân công gọi lead đặt tiệc mới" không áp dụng cho lead này (ngoài domain của R4).

Giải thích lỗi cho báo cáo (B5c): lỗi 5 do domain dùng field không có trong model (tra tên đúng ở Technical › Fields, ví dụ `expected_revenue`), Odoo trả 500 vì đây là lỗi kiểm tra domain trong ORM chứ không phải lỗi xác thực; lỗi 6 do không gửi header `Authorization: bearer <API key>` nên Odoo không biết user nào gọi; lỗi 7 do JSON-2 chỉ cho gọi method public có thật của model, sai tên thì trả 404. Trường `debug` trong lỗi chứa traceback máy chủ: không cần đưa vào báo cáo.

**Ảnh cho báo cáo:** mỗi request chụp URL, body, kết quả. Trước khi chụp hoặc quay video: ẩn tab Environment, không mở biến `api_key`. Nếu lỡ lộ key: thu hồi ngay ở Preferences › Account Security.

**Phần mô tả B5a, B5b cần viết:** bật Developer mode; Settings › Technical › Models/Fields; trang `/doc` của database; tài liệu External API chính thức của Odoo; API key tạo ở Preferences › Account Security, có thời hạn, mang quyền của user tạo ra nó; endpoint `POST /json/2/<model>/<method>`; header `Authorization: bearer <API key>`.
