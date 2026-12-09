# B5 bước 4 · Cơ hội Won → Telegram → log note (A7e, A7f)

## Telegram
1. @BotFather › `/newbot` › lấy bot token (lưu vào credential, không ghi ra file).
2. Tạo nhóm Telegram, thêm bot vào nhóm, gửi 1 tin bất kỳ trong nhóm.
3. Lấy chat ID của nhóm: thêm node Telegram Trigger tạm thời, hoặc mở `https://api.telegram.org/bot<token>/getUpdates` trên máy mình (số âm, dạng `-100...`). Không chụp màn hình trang này.

## Workflow n8n "B5 Chuc mung Won" (3 node)
| # | Node | Cấu hình |
|---|---|---|
| 1 | **Webhook** | HTTP Method `POST`, Path `dominos-won`, Respond `Immediately` |
| 2 | **Telegram** › Send Message | Credential `Telegram Dominos`; Chat ID: chat ID của nhóm; Text: biểu thức bên dưới |
| 3 | **HTTP Request** | URL `.../json/2/crm.lead/message_post`, credential `Odoo JSON-2`, body bên dưới |

Text của node Telegram:
```
Chúc mừng {{ $json.body.create_uid[1] }} đã chốt thành công cơ hội {{ $json.body.name }}, khách hàng {{ $json.body.partner_id[1] }}, doanh thu {{ Number($json.body.expected_revenue).toLocaleString('vi-VN') }} VND!
```
Body JSON của node HTTP Request (chế độ Expression):
```
{{ JSON.stringify({
  ids: [ $('Webhook').item.json.body._id ],
  body: 'Đã gửi chúc mừng Telegram: ' + $('Telegram').item.json.result.text,
  message_type: 'comment',
  subtype_xmlid: 'mail.mt_note'
}) }}
```
Odoo gửi Many2one dạng `[id, "Tên"]` nên dùng `[1]` để lấy tên. Lần chạy đầu, mở Executions xem dữ liệu thật; nếu khác (ví dụ `partner_id` là `false` khi cơ hội chưa có khách) thì sửa biểu thức.

## Rule trên Odoo (A7e)
Settings › Technical › Automation Rules (hoặc CRM › Configuration › Automation Rules) › New:
| Mục | Giá trị |
|---|---|
| Name | Won: gửi chúc mừng qua n8n |
| Model | Lead/Opportunity |
| Trigger | Stage is set to › `Thắng` |
| Apply on (domain) | Type = Opportunity |
| Action | **Send Webhook Notification**; URL = Production URL của node Webhook; Fields: `name`, `partner_id`, `expected_revenue`, `create_uid` |

## Kiểm tra (A7f, B5d)
Đánh dấu Won một cơ hội có khách hàng → nhóm Telegram nhận tin → cơ hội có log note bắt đầu bằng **"Đã gửi chúc mừng Telegram"**. Chụp: cấu hình rule, workflow, 1 execution thành công, tin Telegram, log note. Trong video: bấm Won rồi cho thấy tin nhắn và log note.
