# B10 · Nhân viên ảo 1 "CSKH ảo" (Gemini miễn phí)
Khi có ticket mới ở Helpdesk team **CSKH**: Gemini đọc phản hồi của khách, phân loại (skill A), soạn trả lời nháp (skill B), đề xuất bước tiếp (skill C). Kết quả ghi vào Odoo dưới dạng **log note** + Priority + tag; ca nặng báo Telegram. Agent không tự gửi cho khách: nhân viên đọc, sửa rồi tự bấm Send message.

## Chuẩn bị trên Odoo
1. Helpdesk › Configuration › Teams: tạo team **CSKH** (email alias `cskh@...`).
2. Helpdesk › Configuration › Tags: tạo 5 tag **Giao trễ, Sai món, Chất lượng món, Thái độ nhân viên, Góp ý**; ghi lại id từng tag (Developer mode, mở tag, xem `id=` trên URL) để điền vào node Code.
3. Automation rule:
| Mục | Giá trị |
|---|---|
| Name | CSKH ảo: gửi ticket mới sang n8n |
| Model | Helpdesk Ticket |
| Trigger | On create |
| Apply on (domain) | Team = CSKH |
| Action | Send Webhook Notification; URL = Production URL của workflow này; Fields: `name`, `description`, `partner_id`, `team_id` |
Rule này trên Helpdesk, không tính vào 5 rule Lead của A7 và không ảnh hưởng A7. Ticket cá nhân C6 để ở team Customer Care nên không bị agent xử lý.

## Workflow n8n "B10 CSKH ao"
| # | Node | Cấu hình |
|---|---|---|
| 1 | **Webhook** | POST, path `dominos-cskh-ao` |
| 2 | **AI Agent** | Source for Prompt: Define below; Prompt (User Message) bên dưới; System Message: nội dung file [prompt_cskh_ao.md](prompt_cskh_ao.md); bật **Require Specific Output Format** |
| 2a | ↳ Chat Model: **Google Gemini Chat Model** | Credential `Gemini miễn phí`; chọn một model Flash có trong free tier |
| 2b | ↳ Output Parser: **Structured Output Parser** | JSON Example bên dưới |
| 3 | **Code** (Run Once for Each Item) | đoạn JS bên dưới: đổi kết quả thành dữ liệu Odoo |
| 4 | **HTTP Request** | `.../json/2/helpdesk.ticket/write`, body `{{ JSON.stringify($json.write) }}` |
| 5 | **HTTP Request** | `.../json/2/helpdesk.ticket/message_post`, body `{{ JSON.stringify($('Code').item.json.note) }}` |
| 6 | **IF** | `{{ $('Code').item.json.urgent }}` is true |
| 7 | **Telegram** (nhánh true) | Text: `{{ $('Code').item.json.telegram }}` |

Prompt (User Message) của node AI Agent:
```
Ticket: {{ $json.body.name }}
Khách hàng: {{ $json.body.partner_id ? $json.body.partner_id[1] : 'chưa rõ' }}
Nội dung phản hồi: {{ ($json.body.description || '').replace(/<[^>]+>/g, ' ').trim() }}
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
Node Code (sửa `TAG_IDS` theo id thật trên Odoo):
```javascript
const TAG_IDS = { 'Giao trễ': 1, 'Sai món': 2, 'Chất lượng món': 3, 'Thái độ nhân viên': 4, 'Góp ý': 5 };
const PRIORITY = { 'thấp': '0', 'trung bình': '1', 'cao': '2', 'khẩn cấp': '3' };
const ai = $json.output;
const ticket = $('Webhook').item.json.body;
const id = ticket._id;
const tag = TAG_IDS[ai.loai];
const esc = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;');
const html = `<p><b>CSKH ảo đề xuất</b> (Gemini, cần nhân viên duyệt trước khi gửi khách)</p>
<ul><li>Loại: ${esc(ai.loai)} | Mức độ: ${esc(ai.muc_do)} | Cảm xúc: ${esc(ai.cam_xuc)}</li>
<li>Tóm tắt: ${esc(ai.tom_tat)}</li><li>Bước tiếp: ${esc(ai.de_xuat)}</li></ul>
<p><b>Trả lời nháp:</b><br/>${esc(ai.tra_loi_nhap).replace(/\n/g, '<br/>')}</p>`;
return {
  write: { ids: [id], vals: Object.assign({ priority: PRIORITY[ai.muc_do] || '1' }, tag ? { tag_ids: [[4, tag]] } : {}) },
  note: { ids: [id], body: html, message_type: 'comment', subtype_xmlid: 'mail.mt_note' },
  urgent: ['cao', 'khẩn cấp'].includes(ai.muc_do),
  telegram: `[CSKH ảo] Ticket "${ticket.name}" mức ${ai.muc_do}: ${ai.tom_tat}. Đề xuất: ${ai.de_xuat}`,
};
```
Giá trị `priority` của ticket (`0`-`3`) và field `tag_ids`: kiểm tra lại ở `/doc` trước khi chạy (lộ trình mục 9).

## Kiểm tra và minh chứng
Tạo 2 ticket ở team CSKH (dữ liệu hư cấu, gợi ý lấy từ `data/tickets.csv`):
- "Pizza giao trễ 50 phút, bánh nguội - lần thứ 2 trong tháng" → mong đợi: Giao trễ, mức cao, Telegram báo.
- "Nhân viên giao hàng rất lịch sự, góp ý thêm tương ớt" → mong đợi: Góp ý, mức thấp, không báo Telegram.
Chụp: rule, workflow, execution, log note trên ticket, Priority và tag, tin Telegram.
