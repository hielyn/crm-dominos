# Rule Odoo nhận form WordPress (A8a, A8c)
Luồng: khách gửi form **Đặt tiệc** (Contact Form 7) → plugin `wordpress/dominos-odoo-connector` POST JSON tới URL webhook của rule → rule tìm hoặc tạo khách theo email, tạo lead nguồn **Website WordPress**, team **Đơn tiệc B2B**.
Rule này dùng Execute Code. Đề chỉ cấm Execute Code ở 5 rule Lead của A7a-d; rule webhook nằm ngoài 5 rule đó, nên không đặt tên nó vào danh sách 5 rule trong báo cáo.

## Tạo rule
Settings › Technical › Automation Rules › New (bật Developer mode):
| Mục | Giá trị |
|---|---|
| Name | Form WordPress: tạo lead đặt tiệc |
| Model | **Sales Team** (`crm.team`) |
| Trigger | **On webhook** › copy URL hiện ra, dán vào `DOMINOS_ODOO_LEAD_WEBHOOK_URL` trong `.env` (không commit, che khi chụp) |
| Target Record | `model.search([("name", "=", payload.get("team") or "Đơn tiệc B2B")], limit=1)` |
| Log Calls | bật khi thử, tắt sau khi chạy ổn |
| Action | **Execute Code**, dán nội dung [wordpress_lead_webhook.py](wordpress_lead_webhook.py) |

Vì sao Model là Sales Team: rule On webhook cần một bản ghi có sẵn để chạy (Target Record). Lấy team làm bản ghi đó thì code dùng luôn `record.id` làm team của lead; lead tạo bằng `env["crm.lead"].create`.

## Cần kiểm tra trên database (lộ trình mục 9)
- Tên biến `payload` trong Execute Code và cách viết Target Record của bản 20.0 (mở rule, xem gợi ý mặc định ở ô Target Record).
- Field `referred` có trên `crm.lead` (dùng để chống tạo lead trùng khi gửi lại). Nếu không có, xóa khối chống trùng.
- Định dạng ngày CF7 gửi (`event_date` dạng `YYYY-MM-DD`).

## Thử nhanh không cần WordPress
```powershell
$body = @{ contact_name = "Khách thử webhook"; email = "thu.webhook@demo.example.com"; phone = "0900000999"; company_name = "Công ty Thử Nghiệm"; event_date = "2026-12-28"; event_time = "18:30"; guest_count = "40"; event_location = "Quận 1"; notes = "Thử từ PowerShell"; submission_id = "test-1" } | ConvertTo-Json
Invoke-RestMethod -Method Post -Uri $env:DOMINOS_ODOO_LEAD_WEBHOOK_URL -ContentType "application/json; charset=utf-8" -Body ([Text.Encoding]::UTF8.GetBytes($body))
```
Gửi lại lần 2 cùng `submission_id`: không có lead mới. Đổi `submission_id`, giữ email: có lead mới nhưng vẫn 1 liên hệ (A8c).

## Bảng map trường cho B6
| Form CF7 | payload | Odoo `crm.lead` |
|---|---|---|
| contact_name | contact_name | contact_name, partner_id (tìm/tạo `res.partner`) |
| company_name | company_name | partner_name, công ty cha của liên hệ |
| party_phone | phone | phone |
| party_email | email | email_from, khóa khớp khách |
| event_date | event_date | date_deadline |
| guest_count, event_time, event_location, party_notes | cùng tên / notes | description |
| expected_budget | expected_budget | expected_revenue (chỉ lấy chữ số) |
| source_id (ẩn) | source | source_id luôn = "Website WordPress" |
| campaign_id (ẩn) | campaign | ghi vào description |
| (mã lần gửi) | submission_id | referred = `WP-<mã>`, chống trùng |
