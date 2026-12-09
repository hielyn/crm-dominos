# Cài môi trường Claude Code giống nhau cho cả nhóm

Tài liệu này giúp mỗi thành viên cài cùng bộ plugin, skill và MCP mà nhóm đang dùng với Claude Code trên Windows. Phần lớn cấu hình đã nằm sẵn trong repo; mỗi máy chỉ cần cài vài công cụ nền và tự nhập API key của mình.

## 1. Repo đã mang sẵn những gì

| Thành phần | File trong repo | Cách hoạt động |
|---|---|---|
| 9 plugin (superpowers, caveman, claude-mem, sales, customer-support, marketing, operations, data, engineering) | `.claude/settings.json` | Khi mở repo lần đầu và chọn tin cậy thư mục, Claude Code hỏi cài các marketplace và plugin này. Chọn đồng ý. |
| 8 skill Odoo | `.claude/skills/` | Tự nạp khi mở repo, không cần cài: `odoo-sales-crm-expert`, `odoo-purchase-workflow`, `odoo-inventory-optimizer`, `odoo-accounting-setup`, `odoo-edi-connector`, `odoo-rpc-api`, `odoo-docker-deployment`, `odoo-backup-strategy`. |
| 2 server MCP Odoo | `.mcp.json` | `odoo-online` (Odoo Online của nhóm) và `odoo-dominos` (Odoo Community 17 chạy Docker trên máy). Key lấy từ biến môi trường, không lưu trong repo. |

Nguồn của plugin:

| Marketplace | Repo GitHub | Plugin |
|---|---|---|
| `superpowers-marketplace` | `obra/superpowers-marketplace` | `superpowers`: quy trình brainstorm, lập kế hoạch, TDD, debug |
| `caveman` | `JuliusBrussee/caveman` | `caveman`: trả lời ngắn gọn, tiết kiệm token |
| `knowledge-work-plugins` | `anthropics/knowledge-work-plugins` | `sales`, `customer-support`, `marketing`, `operations`, `data`, `engineering` |
| `thedotmack` | `thedotmack/claude-mem` | `claude-mem`: bộ nhớ giữa các phiên làm việc |

## 2. Cần có trước

- Windows 10/11, app Claude (desktop) đã đăng nhập.
- Git, Node.js LTS (cho `npx`), Python 3 hoặc `winget`.
- Docker Desktop nếu muốn chạy Odoo local (xem `README.md`, phần "Chạy lần đầu").

## 3. Cài đặt

1. Clone repo:
   ```powershell
   git clone https://github.com/hielyn/crm-dominos.git
   ```
2. Chạy script cài từ thư mục gốc repo. Máy mặc định chặn chạy script, nên dùng `-ExecutionPolicy Bypass` cho riêng lệnh này:
   ```powershell
   powershell -ExecutionPolicy Bypass -File scripts\setup-claude.ps1
   ```
   Script làm lần lượt:
   - Cài `uv` / `uvx` (để chạy MCP `odoo-dominos`).
   - Cài `cua-driver` (MCP điều khiển ứng dụng Windows). Trình cài của Cua tạo một tác vụ tự chạy khi đăng nhập với quyền cao nhất, nên sẽ hiện hộp thoại UAC, và tự nối vào Claude Code. Không muốn thì thêm `-SkipCua`. Gỡ tự chạy: `& "$env:LOCALAPPDATA\Programs\Cua\cua-driver\bin\cua-driver.exe" autostart disable`.
   - Cài Bun và chạy `npx claude-mem install` (runtime của plugin claude-mem). Bỏ qua bằng `-SkipClaudeMem`.
   - Hỏi API key Odoo Online (nhập ẩn) và lưu vào biến `ODOO_ONLINE_API_KEY` cấp user. Bỏ qua bằng `-SkipOdooKey`.
3. Khởi động lại app Claude, mở thư mục repo, chọn tin cậy thư mục. Đồng ý cài các plugin và duyệt các server MCP khi được hỏi.

## 4. API key và biến môi trường

Mỗi người dùng key của tài khoản mình. KHÔNG commit key, KHÔNG dán key vào chat hay tài liệu.

**Odoo Online (`odoo-online`)**
- Lấy key: https://uit-crm-dominos-pizza.odoo.com > avatar > Tùy chọn của tôi > Bảo mật > Create API Key. Key chỉ hiện một lần.
- Biến: `ODOO_ONLINE_API_KEY` (bắt buộc), `ODOO_ONLINE_URL` (tùy chọn, mặc định URL trên).
- Server có cả tool ghi (`ai_tool_create_records`, `ai_tool_update_records`), thao tác thẳng trên dữ liệu thật của nhóm.
- Bản Online là Odoo Enterprise (saas 20.1), khác nền tảng đã chốt (Community 17.0 + OCA `helpdesk_mgmt`). Chỉ dùng để tham khảo, thử nghiệm.

**Odoo local (`odoo-dominos`)**
- Biến: `ODOO_DOMINOS_USER` (email đăng nhập), `ODOO_DOMINOS_API_KEY` (key tạo trên Odoo local); tùy chọn `ODOO_DOMINOS_URL` (mặc định `http://localhost:8069`), `ODOO_DOMINOS_DB` (mặc định `dominos`), `ODOO_DOMINOS_YOLO` (`read` hoặc `true`).
- Odoo phải đang chạy (`docker compose up -d`).

Lệnh nhập một key bất kỳ (thay `TEN_BIEN`). Dán key vào dấu nhắc, không dán vào trong lệnh:
```powershell
$s = Read-Host 'API key' -AsSecureString; [Environment]::SetEnvironmentVariable('TEN_BIEN', [Runtime.InteropServices.Marshal]::PtrToStringBSTR([Runtime.InteropServices.Marshal]::SecureStringToBSTR($s)), 'User')
```

## 5. Kiểm tra

- Trong Claude, gõ `/mcp`: `odoo-online` phải ở trạng thái connected; `odoo-dominos` connected khi Odoo local đang chạy và đã có key.
- Gõ `/plugin`: thấy 9 plugin ở trên đã bật.
- Hỏi thử: "Dùng odoo-online, đếm số khách hàng (res.partner)".

## 6. Lỗi hay gặp

| Triệu chứng | Cách xử lý |
|---|---|
| `running scripts is disabled on this system` | Chạy script bằng `powershell -ExecutionPolicy Bypass -File ...` như bước 3. |
| `odoo-online` báo 401 / Invalid apikey | Key sai hoặc đã bị xoá trong Odoo. Tạo key mới và nhập lại. |
| `odoo-dominos` báo `Connection closed` | Odoo local chưa chạy, hoặc thiếu `ODOO_DOMINOS_USER` / `ODOO_DOMINOS_API_KEY`. |
| Không thấy MCP / plugin sau khi đặt biến | Biến môi trường chỉ có hiệu lực sau khi khởi động lại app Claude. |
| `npx claude-mem install` báo thiếu Bun | `winget install Oven-sh.Bun`, mở terminal mới rồi chạy lại. |
| Các connector như HubSpot, Slack, Gmail báo "Needs authentication" | Bình thường: các plugin kèm sẵn connector chưa đăng nhập. Skill vẫn chạy với file tải lên hoặc dữ liệu Odoo. |
