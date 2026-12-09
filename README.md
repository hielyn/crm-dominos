# CRM Domino's Pizza - EC213, Nhóm 03

Đồ án môn CRM (GV Văn Đức Sơn Hà). Từ 09/12/2026 nhóm làm trên **Odoo Education 20.0+e (cloud)** theo đề mới của thầy. Hạn nộp: **13/12/2026**.

| | |
|---|---|
| Database | https://uit-crm-dominos-pizza.odoo.com (tạo bằng `?edu`) |
| Lộ trình, phân công | [docs/LO_TRINH.md](docs/LO_TRINH.md) |
| Đề xuất cấu hình A1, A2 | [docs/CAU_HINH_A1_A2.md](docs/CAU_HINH_A1_A2.md) |
| Nhật ký | [docs/LOG.md](docs/LOG.md) |

| MSSV | Họ tên | Vai trò |
|---|---|---|
| 24520944 | Trần Hoàng Ngọc Lan | B - dữ liệu và phân tích |
| 24520954 | Hà Yến Linh | A - hệ thống và tích hợp |
| 24520967 | Phạm Phương Ái Linh | C - cấu hình, báo cáo, file nộp |

## Cấu trúc
| Thư mục | Nội dung | Mục đề |
|---|---|---|
| `data/` | dữ liệu gốc của case (khách, đơn, sản phẩm, lead B2B, ticket) | |
| `data/odoo-edu/` | file CSV import vào database (sinh bằng `scripts/make_edu_dataset.py`) | A4 |
| `scripts/` | `make_edu_dataset.py` sinh CSV, `a4_finalize.py` hoàn tất A4 qua API, `check_a4_a9.py` tự kiểm (chỉ đọc), `setup-claude.ps1` | A4, A9 |
| `integrations/odoo_json2.py` | client JSON-2 dùng chung cho các script | |
| `integrations/b7_phan_hoi/` | script nhập phản hồi khách hàng vào model Studio "Phản hồi khách hàng" (`b7_social/` là bản cũ, không dùng) | A6a, B7 |
| `integrations/postman/` | collection và environment mẫu cho Postman | B5 |
| `integrations/n8n/` | hướng dẫn workflow chúc mừng Won (B5) và 2 nhân viên ảo AI (B10, Gemini miễn phí) | A7e-f, B5, B10 |
| `integrations/odoo-rules/` | mã Python cho rule On webhook nhận form WordPress | A7e, A8 |
| `wordpress/dominos-odoo-connector/` | plugin WordPress gửi form đặt tiệc và đơn WooCommerce vào Odoo | A8, B6 |
| `domino-demo/` | theme WordPress (thực đơn, giỏ hàng, thanh toán, trang đặt tiệc) | A8 |
| `docs/` | lộ trình, cấu hình, hướng dẫn Claude Code, BPMN, báo cáo, ảnh | B1-B12 |
| `legacy/odoo17/` | **lưu trữ**: Odoo 17 Docker, module `dominos_*`, OCA helpdesk, tài liệu cũ. Không dùng cho bài nộp | |

## Quy tắc quan trọng (tóm tắt, chi tiết ở lộ trình)
- Mỗi người đăng nhập bằng **email trường** của mình. Không dùng chung user, không đổi mật khẩu người khác. Thầy có quyền Administration, không được hạ quyền hay xóa.
- **Phần cá nhân C1-C8 tự tay làm trên giao diện**: không import, không chạy script, không dùng MCP/AI tạo hộ. Tên bản ghi kết thúc ` - <MSSV>`, email khách `@<MSSV>.example.com`.
- API chỉ dùng **JSON-2** (`/json/2/<model>/<method>`, header `Authorization: bearer <key>`). Không dùng XML-RPC/JSON-RPC.
- Không commit API key, bot token, mật khẩu. Key để trong `.env` (đã nằm trong `.gitignore`), Credentials của n8n, Environment loại secret của Postman. Che key, token, chat ID, URL webhook trong mọi ảnh và video.

## Website WordPress (máy A)
1. `copy .env.example .env`, điền mật khẩu WordPress, `DOMINOS_ODOO_API_KEY`, `DOMINOS_ODOO_LEAD_WEBHOOK_URL`.
2. `docker compose up -d` rồi mở http://localhost:8081.
3. Kích hoạt theme **Domino Demo** (`domino-demo/README-CAI-DAT.md`) và plugin **Dominos Odoo Connector** (`wordpress/dominos-odoo-connector/README.md`).

Odoo 17 cũ (nếu còn cần tra cứu): `docker compose -f legacy/odoo17/docker-compose.yml --env-file .env up -d`.

## Script Python
Cần Python 3.10+, không cần cài thư viện ngoài. Đặt `ODOO_URL` và `ODOO_API_KEY` trong biến môi trường (hoặc `.env`) rồi chạy, ví dụ:
```powershell
python scripts/make_edu_dataset.py
python scripts/a4_finalize.py --dry-run
python scripts/check_a4_a9.py
```
Thứ tự import và việc tay còn lại: [data/odoo-edu/README.md](data/odoo-edu/README.md).

## Làm việc nhóm
- Nhánh: `main` ổn định, chỉ merge qua Pull Request; mỗi người một nhánh `ten/chuc-nang`.
- Commit: `[muc] noi dung`, ví dụ `[A8] plugin WordPress gui don Woo`.
- Ảnh minh chứng đặt tên theo mục: `docs/screenshots/B5_postman_search_read.png`.
- Dùng Claude Code: xem [docs/SETUP_CLAUDE.md](docs/SETUP_CLAUDE.md).
