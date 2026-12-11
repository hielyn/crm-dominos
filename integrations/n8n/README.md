# n8n: B5 (chúc mừng Won) và B10 (2 nhân viên ảo AI)
Dùng **n8n Cloud bản dùng thử** (miễn phí 14 ngày, có URL công khai để Odoo cloud gọi được). n8n tự cài trên máy thì cần URL công khai, phức tạp hơn, không khuyến nghị.

## Credentials (tạo 1 lần, không ghi key vào node)
| Tên credential | Loại trong n8n | Giá trị |
|---|---|---|
| Odoo JSON-2 | **Header Auth** | Name `Authorization`, Value `bearer <API key Odoo>` |
| Telegram Dominos | **Telegram API** | bot token lấy từ @BotFather |
| Groq | **Groq API** | API key lấy ở console.groq.com › API Keys (miễn phí, không cần thẻ; đăng nhập bằng Gmail cá nhân) |
API key Odoo: tạo ở avatar › My Preferences › Account Security. Key có quyền của user tạo ra nó, nên log note ghi tên người đó.

## Các workflow
| File hướng dẫn | Workflow | Mục đề |
|---|---|---|
| [B5_chuc_mung_won.md](B5_chuc_mung_won.md), file import [B5_chuc_mung_won.workflow.json](B5_chuc_mung_won.workflow.json) | Odoo Won → đọc tên qua JSON-2 → Telegram → log note | A7e, A7f, B5 bước 4 |
| [B10_cskh_ao.md](B10_cskh_ao.md), file import [B10_cskh_ao.workflow.json](B10_cskh_ao.workflow.json) | Ticket mới → AI (Groq) phân loại, soạn trả lời → Odoo + Telegram | B10 |
| [B10_giam_sat.md](B10_giam_sat.md), file import [B10_giam_sat.workflow.json](B10_giam_sat.workflow.json) | 8:00 hằng ngày: kiểm tra ticket trễ, tính chỉ số → Telegram | B10 |

## Quy tắc chung
- Mọi lời gọi Odoo: node **HTTP Request**, Method `POST`, URL `https://uit-crm-dominos.odoo.com/json/2/<model>/<method>`, Authentication › Generic › Header Auth › `Odoo JSON-2`, Body Content Type `JSON`, Specify Body `Using JSON`.
- Bật workflow (Active) và dùng **Production URL** của node Webhook trong rule Odoo.
- Sau khi chạy ổn: menu ⋯ › Download, lưu file `.json` vào thư mục này để nộp kèm. File tải về không chứa key (key nằm trong Credentials), nhưng vẫn mở ra kiểm tra trước khi commit.
- Che URL webhook, bot token, chat ID, API key trong mọi ảnh và video.
