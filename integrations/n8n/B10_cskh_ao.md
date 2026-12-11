# B10 · Nhân viên ảo 1 "CSKH ảo" (Groq miễn phí)
Khi có ticket mới ở Helpdesk team **Chăm sóc khách hàng** (Customer Care): mô hình AI (Groq, `llama-3.3-70b-versatile`) đọc phản hồi của khách, phân loại (skill A), soạn trả lời nháp (skill B), đề xuất bước tiếp (skill C). Kết quả ghi vào Odoo dưới dạng **log note** + Priority + tag; ca nặng báo Telegram. Agent không tự gửi cho khách: nhân viên đọc, sửa rồi tự bấm Send message.

File import: [B10_cskh_ao.workflow.json](B10_cskh_ao.workflow.json) (10 node, không chứa key; system prompt lấy từ [prompt_cskh_ao.md](prompt_cskh_ao.md)).

## Đã có trên database (kiểm tra 11/12)
- Team **Chăm sóc khách hàng** (tên gốc Customer Care) id 1, alias `customer-care@uit-crm-dominos.odoo.com`: dùng cho B10 (đổi 11/12).
- Team **CSKH** id 2: dành cho ticket cá nhân C6 của cả nhóm, agent không xử lý.
- 5 tag: Giao trễ = 1, Sai món = 2, Chất lượng món = 3, Thái độ nhân viên = 4, Góp ý = 5 (đã điền sẵn vào node Code).
- `priority` nhận `0` Low, `1` Medium, `2` High, `3` Urgent; `tag_ids` many2many; `description` là HTML.
- Automation rule có hành động **Send Webhook Notification**.

## Bước 1 · Import workflow vào n8n
1. n8n › Create workflow › menu ⋯ › **Import from File** › chọn `B10_cskh_ao.workflow.json`.
2. Gán credential (giống B5): 3 node HTTP Request (`Doc ticket`, `Dat priority va tag`, `Ghi log note`) chọn **Odoo JSON-2**; node `Telegram` chọn **Telegram Dominos** và thay `DAN_CHAT_ID_NHOM_VAO_DAY` bằng chat ID nhóm của B5; node `Groq Chat Model` tạo credential **Groq** (API key lấy ở console.groq.com › API Keys, đăng nhập bằng Gmail cá nhân).
3. Mở node `Groq Chat Model`, kiểm tra model `llama-3.3-70b-versatile` (không có thì chọn `openai/gpt-oss-120b`), temperature 0.3.
   Vì sao không dùng Gemini (11/12): key tạo bằng email trường bị 403 "The Gemini API free tier is not available for this project"; Groq miễn phí, không cần thẻ.
4. Save, bấm **Publish** (bản n8n mới: thay đổi chỉ chạy thật sau khi Publish), mở node Webhook và copy **Production URL**.

## Bước 2 · Automation rule trên Odoo
| Mục | Giá trị |
|---|---|
| Name | CSKH ảo: gửi ticket mới sang n8n |
| Model | Helpdesk Ticket |
| Trigger | On create |
| Apply on (domain) | Helpdesk Team = Chăm sóc khách hàng (Customer Care) |
| Action | Send Webhook Notification; URL = Production URL ở bước 1; Fields: `name`, `team_id` |
Webhook Odoo gửi Many2one dạng id (bài học B5), nên workflow tự đọc lại ticket bằng node `Doc ticket` (`helpdesk.ticket/read`); rule chỉ cần gửi `_id` (luôn có) và vài field để dễ xem trong execution.
Rule này trên Helpdesk, không tính vào 5 rule Lead của A7. Ticket cá nhân C6 và ticket B2 có sẵn (id 1) nằm ở team CSKH nên không bị agent xử lý.

## Workflow n8n "B10 CSKH ao" (để đối chiếu khi import lỗi)
| # | Node | Cấu hình |
|---|---|---|
| 1 | **Webhook** | POST, path `dominos-cskh-ao` |
| 2 | **HTTP Request** `Doc ticket` | `.../json/2/helpdesk.ticket/read`, body `{{ JSON.stringify({ ids: [ $json.body._id ], fields: ['name', 'description', 'partner_id'] }) }}` |
| 3 | **AI Agent** `CSKH ao (AI Agent)` | Source for Prompt: Define below; Prompt bên dưới; System Message: nội dung [prompt_cskh_ao.md](prompt_cskh_ao.md); bật **Require Specific Output Format** |
| 3a | ↳ Chat Model: **Groq Chat Model** | credential `Groq`, model `llama-3.3-70b-versatile`, temperature 0.3 |
| 3b | ↳ Output Parser: **Structured Output Parser** | JSON Example bên dưới |
| 4 | **Code** (Run Once for Each Item) | JS bên dưới |
| 5 | **HTTP Request** `Dat priority va tag` | `.../json/2/helpdesk.ticket/write`, body `{{ JSON.stringify($('Code').item.json.write) }}` |
| 6 | **HTTP Request** `Ghi log note` | `.../json/2/helpdesk.ticket/message_post`, body `{{ JSON.stringify($('Code').item.json.note) }}` |
| 7 | **IF** `Muc do cao?` | `{{ $('Code').item.json.urgent }}` is true |
| 8 | **Telegram** (nhánh true) | Text: `{{ $('Code').item.json.telegram }}` |

Prompt (User Message) của node AI Agent:
```
Ticket: {{ $json.name }}
Khách hàng: {{ $json.partner_id ? $json.partner_id[1] : 'chưa rõ' }}
Nội dung phản hồi: {{ ($json.description || '').replace(/<[^>]+>/g, ' ').trim() }}
```
JSON Example cho Structured Output Parser:
```json
{
  "loai": "Giao trễ",
  "muc_do": "cao",
  "cam_xuc": "tiêu cực",
  "tom_tat": "Khách nhận pizza trễ 50 phút, bánh nguội",
  "tra_loi_nhap": "Dạ Domino's thành thật xin lỗi anh/chị ...",
  "de_xuat": "Gọi lại trong 1 giờ, tặng voucher 50.000đ cho đơn sau"
}
```
Node Code: xem trong file import. Điểm chính: `TAG_IDS` theo id ở trên; log note gửi kèm `body_is_html: true`, thiếu cờ này Odoo hiện nguyên thẻ `<p>` trong chatter.

## Kiểm tra và minh chứng
Tạo 2 ticket ở team **Chăm sóc khách hàng** (dữ liệu hư cấu, gợi ý lấy từ `data/tickets.csv`), điền Customer và Description:
- "Pizza giao trễ 50 phút, bánh nguội - lần thứ 2 trong tháng" → mong đợi: Giao trễ, mức cao, Telegram báo.
- "Nhân viên giao hàng rất lịch sự, góp ý thêm tương ớt" → mong đợi: Góp ý, mức thấp, không báo Telegram.
Chụp: rule, workflow, execution, log note trên ticket, Priority và tag, tin Telegram. Che URL webhook, chat ID, key.
Chạy ổn rồi: n8n ⋯ › Download, ghi đè file `B10_cskh_ao.workflow.json` này (mở ra kiểm tra không có key trước khi commit).
