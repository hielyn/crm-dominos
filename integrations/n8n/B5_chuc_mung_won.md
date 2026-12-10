# B5 bước 4 · Cơ hội Won → Telegram → log note (A7e, A7f)

Workflow dựng sẵn: [B5_chuc_mung_won.workflow.json](B5_chuc_mung_won.workflow.json) (không chứa key, token, chat ID). Kiểm tra trên database ngày 11/12: giai đoạn Won là **Thắng** (id 4, `is_won`), chưa có rule webhook nào.

## Vì sao có node "Doc co hoi"
Odoo gửi webhook bằng `record.read(fields, load=None)` (mã `ir_actions.py`, hàm `_run_action_webhook`), nên Many2one chỉ là **số id**, không kèm tên. Payload thật có dạng:
```
{"_action": "...(#id)", "_id": 725, "_model": "crm.lead", "create_uid": 2, "expected_revenue": 15000000.0, "name": "Tiệc tất niên ...", "partner_id": 531}
```
Vì vậy workflow gọi JSON-2 `crm.lead/read` theo `_id` để lấy tên khách và tên người tạo (`[531, "Công ty ..., Trần Thu Linh"]`). Điểm này nên giải thích trong báo cáo.

## 1. Telegram
1. @BotFather › `/newbot` › lấy bot token (chỉ dán vào credential n8n, không ghi ra file).
2. Tạo nhóm Telegram, thêm bot vào nhóm, gửi `/start` trong nhóm (bot mặc định chỉ thấy lệnh, không thấy tin thường).
3. Mở `https://api.telegram.org/bot<token>/getUpdates` trên máy mình, tìm `"chat":{"id":-...}` của nhóm (số âm). Không chụp màn hình trang này. Nếu kết quả rỗng: gửi lại `/start@ten_bot` rồi tải lại trang.

## 2. n8n Cloud
1. **Credentials › Add credential**:
   - `Odoo JSON-2`: loại **Header Auth**, Name `Authorization`, Value `bearer <API key>`. Nên tạo một API key riêng tên `n8n B5` (avatar › My Preferences › Account Security › New API Key, thời hạn 1 tháng) để thu hồi riêng khi cần.
   - `Telegram Dominos`: loại **Telegram API**, Access Token = bot token.
2. **Workflows › Create › ⋯ › Import from File** › chọn `B5_chuc_mung_won.workflow.json`.
3. Mở node **Doc co hoi** và **Ghi log note Odoo**: Credential for Header Auth › `Odoo JSON-2`.
4. Mở node **Telegram**: Credential › `Telegram Dominos`; Chat ID: thay `DAN_CHAT_ID_NHOM_VAO_DAY` bằng chat ID nhóm.
5. Save › bật **Active** (góc trên phải). Mở node **Webhook** › tab **Production URL** › copy.

| # | Node | Việc |
|---|---|---|
| 1 | Webhook | POST `/dominos-won`, nhận payload của Odoo |
| 2 | Doc co hoi | JSON-2 `crm.lead/read` lấy `name`, `partner_id`, `expected_revenue`, `create_uid` có tên |
| 3 | Telegram | Gửi: *Chúc mừng {người tạo} đã chốt thành công cơ hội {tên}, khách hàng {khách}, doanh thu {số} VND!* (đã tắt dòng quảng cáo n8n) |
| 4 | Ghi log note Odoo | JSON-2 `crm.lead/message_post`, log note **"Đã gửi chúc mừng Telegram: " + nội dung tin** |

## 3. Rule trên Odoo (A7e)
CRM › Configuration › Automation Rules (bật Developer mode) › New:
| Mục | Giá trị |
|---|---|
| Name | Won: gửi chúc mừng qua n8n |
| Model | Lead/Opportunity |
| Trigger | Stage is set to › `Thắng` |
| Apply on (domain) | Type = Opportunity |
| Action | Add an action › **Send Webhook Notification**; URL = Production URL ở trên; Fields: `Opportunity` (name), `Contact` (partner_id), `Expected Revenue`, `Created by` (create_uid) |

Không dùng Test URL: Test URL chỉ nhận 1 lần khi bấm "Listen for test event".

## 4. Kiểm tra (A7f, B5d)
**Kết quả 11/12: ĐẠT.** Cơ hội 672 "Team building 67 suất - Ngân hàng Chi nhánh Bến Thành" (đơn S00021 đã xác nhận) bấm Won → tin Telegram trong nhóm, execution thành công, log note (Notes) "Đã gửi chúc mừng Telegram: Chúc mừng Trần Hoàng Ngọc Lan đã chốt thành công cơ hội ..., doanh thu 8.877.000 VND!". Rule id 7 "Won: gửi chúc mừng qua n8n".

Chọn một cơ hội **chưa Won, có khách hàng** (nên có báo giá đã xác nhận, xem lưu ý R5 trong `docs/A7_B9_AUTOMATION_RULES.md`) › bấm **Won**. Trong vài giây:
- nhóm Telegram nhận tin chúc mừng;
- chatter cơ hội có log note bắt đầu **"Đã gửi chúc mừng Telegram"**;
- n8n › Executions có 1 lần chạy xanh.

Rule R5 "Cảm ơn và hẹn chăm sóc khách" cũng chạy khi sang Thắng; hai rule độc lập, không ảnh hưởng nhau.

**Chụp:** cấu hình rule, workflow 4 node, 1 execution thành công (mở node Webhook để thấy payload chỉ có id), tin Telegram, log note. Che Production URL, chat ID, bot token, API key. Trong video: bấm Won rồi cho thấy tin nhắn và log note.

**Sau khi chạy ổn:** n8n › ⋯ › Download, mở file kiểm tra không có chat ID rồi mới ghi đè vào repo.

## Sự cố thường gặp
| Hiện tượng | Nguyên nhân, cách xử lý |
|---|---|
| Không có execution nào | Workflow chưa Published/Active, hoặc rule đang dùng Test URL; điều kiện rule chọn nhầm Type = **Lead** (phải là Opportunity/Cơ hội: lỗi đã gặp ngày 11/12); cơ hội đã ở Thắng từ trước (kéo sang Thắng lần nữa mới chạy) |
| Không thấy nút Won | Đang ở trang đơn hàng sau khi Confirm báo giá: bấm tên cơ hội trên breadcrumb để quay lại |
| Doc co hoi lỗi 401 | Value credential thiếu chữ `bearer ` hoặc key đã hết hạn |
| Telegram lỗi `chat not found` | Sai chat ID hoặc bot chưa được thêm vào nhóm |
| Tin Telegram có `undefined` | Dùng biểu thức đọc thẳng từ Webhook (`create_uid[1]`); phải đọc từ node Doc co hoi |
