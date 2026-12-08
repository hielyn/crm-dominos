# Nhật ký phiên làm việc - Đồ án CRM Domino's Pizza (EC213)

Hạn nộp: 16/11. Mỗi phiên ghi: mục tiêu, đã làm, kết quả/file, việc kế tiếp. Dán file này vào phiên chat mới (hoặc đính kèm) để tiếp tục mà không cần giải thích lại.

## Trạng thái hiện tại
- Chọn: Odoo 17 Community trên Docker, repo GitHub chung (crm-dominos-starter.zip)
- Đã có: báo cáo tuần trước (giới thiệu DN, yêu cầu FR/NFR, 5 Gaps, user classes, mô hình phân khúc)
- Còn thiếu: triển khai Odoo (ch.4), BPMN + demo (ch.5), CLV/chi phí (ch.6), báo cáo Odoo/Looker (ch.7), phân công, mã nguồn
- Việc kế tiếp: dựng Odoo bằng docker compose, tạo DB, cài CRM/Sales/Inventory/Email Marketing (mục 4.1-4.2)

---

## Phiên 1 - 29/10/2026
- Mục tiêu: lên kế hoạch và dựng khung đồ án
- Đã làm:
  - Rà soát CRM.zip (chỉ có tài liệu, không có mã nguồn)
  - Đọc đồ án mẫu Decharmix (84 trang, 8 phần) và lập bảng so khớp với phần nhóm đã có
  - Chốt đề bài: 1 PDF báo cáo + mã nguồn + demo Odoo
  - Tạo repo mẫu có docker-compose, scripts backup/restore, README quy tắc nhóm
- File tạo ra: CRM_LOG.md, crm-dominos-starter.zip, SESSION_LOG.md
- Ghi chú: link Drive không đọc được nội dung, chỉ thấy tên thư mục
- Kế tiếp: Phiên 2 bắt đầu từ cài đặt Odoo (4.1), sau đó 4.3-4.5

---

## Mẫu cho phiên mới
## Phiên N - dd/mm/2026
- Mục tiêu:
- Đã làm:
- File/kết quả:
- Vấn đề gặp phải:
- Kế tiếp:

- [Phiên 1, bổ sung] Đã chia việc cho 3 thành viên (xem PHAN_CONG.md, đặt vào docs/). A = Hà Yến Linh (Odoo, repo, ghép PDF), B = Trần Hoàng Ngọc Lan (sản phẩm, dữ liệu, CLV), C = Phạm Phương Ái Linh (BPMN, báo cáo, văn bản).

## Phiên 2 - 06/11/2026 (vai trò A: Odoo Developer & System Specialist)
- Mục tiêu: Bước 1 - dựng Odoo bằng Docker (mục 4.1)
- Đã làm: chạy docker compose up -d trên Windows (Docker 29.9.2, Compose v5.6.1); trang http://localhost:8069 hiện ra -> ĐẠT
- File cập nhật: README.md (thêm mục môi trường đã kiểm thử), CRM_LOG.md
- Kế tiếp: Bước 2 - tạo database, tiếng Việt, tắt demo data, cài CRM/Sales/Inventory/Email Marketing
- [Phiên 2, Bước 2 - ĐẠT] Database `dominos`, Odoo 17.0-20260908 Community, Tiếng Việt. Đã cài CRM, Bán hàng, Tồn kho, Email Marketing (+ Xuất hóa đơn, Liên hệ, Lịch, Thảo luận); không lỗi. Cập nhật README, .env.example (DB_NAME=dominos), backup.sh. Kế tiếp: Bước 3 - tạo user và phân quyền theo user classes.

## Phiên 2 (tiếp) - 06/11/2026: Rà soát bộ quy trình theo bộ tiêu chí chấm
- Tạm dừng Bước 3 (user/phân quyền, chờ xác nhận 5 user). Đọc Phan_5_Quy_trinh_CRM_Dominos.docx (9 as-is, QT-01/02/03) và tiêu chí A4.1-A4.12.
- Phát hiện chính: (1) Helpdesk là Enterprise, Community không có -> dùng CRM pipeline hoặc module tự viết; (2) thiếu quy trình lead->cơ hội->báo giá->đơn->hóa đơn + lý do thất bại; (3) cần 1 quy trình nhóm + mỗi người >=1 quy trình khác; (4) mới có Mermaid, chưa có .bpmn Camunda, chưa có phần "thực hiện quy trình" trên Odoo; (5) chưa thấy A4.7 API/webhook, A4.8 WP+Woo, A4.9 hai module, A4.5, A4.10, A4.11.
- Đề xuất: thêm QT-04 (nhóm, Lead-to-Loyalty, đa phòng ban); QT-01/02/03 làm quy trình cá nhân (mỗi người 1).
- Chờ nhóm thống nhất: số nhóm XX; chốt 6 điểm mâu thuẫn ở mục 5.4; nhãn nguồn T4 (EC213.Q11 Nhóm 2 hay R12 Nhóm 3); phân công QT cá nhân; cách xử lý Helpdesk/Zalo/Looker trên Community.
- Kế tiếp: sau khi nhóm chốt, quay lại Bước 3 và soạn QT-04.
- [Phiên 2, Bước 3b - ĐẠT] Chốt nền tảng: Odoo Community 17.0 + OCA helpdesk_mgmt (đã cài thành công, addons/oca-helpdesk). Cập nhật README, config/odoo.conf (addons_path). Việc kế: sửa mục 5.3 tài liệu quy trình (bỏ Helpdesk Enterprise), quay lại Bước 3 (user/phân quyền, chờ xác nhận 5 user + quy ước email).

### Phiên làm việc ngày 08/12/2026 — Hoàn thiện Dataset v2 & Kiểm chứng RFM trên Odoo (Trần Hoàng Ngọc Lan)
* **Nhánh Git:** `lan/dataset-sauloyalty`
* **Cập nhật dữ liệu (`data/`):**
  * Bổ sung 12 đơn hàng kênh sàn (`DH0249`–`DH0260` qua `3c_sale_orders_SAN.csv`), gồm 4 đơn khách vãng lai sàn gắn với 2 tài khoản chung `KH061` (Khách Grab) và `KH062` (Khách Shopee).
  * Tính hạng thành viên và điểm tích lũy (1 điểm = 10.000 VNĐ) cho 60 khách hàng cá nhân (`Kim Cương`: 8, `Vàng`: 15, `Bạc`: 37), xuất tệp `2_partners_v2.csv`.
  * Chuẩn hóa trạng thái 4 giỏ hàng bỏ quên vãng lai (`AB001`, `AB002`, `AB003`, `AB006`) với `da_quay_lai_mua = Không`.
  * Cập nhật tài liệu mô tả bộ dữ liệu tại `data/README.md`.
* **Kiểm chứng trên Odoo 17.0 (`100.95.96.10:8069`):**
  * Tạo 4 trường tùy chỉnh (`x_dom_birthday`, `x_dom_tier`, `x_dom_fav_food`, `x_dom_pref_channel`) trên `res.partner` và import thành công 62 liên hệ.
  * Import và xác nhận toàn bộ **260 đơn bán hàng** (tổng doanh thu **106.681.300 VNĐ**).
  * Chạy tác vụ `Dominos: Tính RFM và gán phân khúc khách hàng` (`_cron_compute_rfm`) và xác nhận dữ liệu hiển thị chính xác trên **Báo cáo RFM**.

  ## Phiên làm việc ngày 08/12/2026 — Kiểm thử ca biên RFM & Sửa lỗi đồng hạng điểm (Nhánh `lan/fix-rfm`)

- **Người thực hiện:** Trần Hoàng Ngọc Lan (Vai trò B — Data & Analytics Specialist)
- **Nhánh làm việc:** `lan/fix-rfm` (tách từ `main`, không push trực tiếp lên `main`)
- **Tham số mốc đối chiếu:** `dominos_report.as_of_date = 2026-12-08`

### 1. Chuẩn hóa tài liệu module `dominos_report`
- Đổi tên tệp hướng dẫn từ `addons/dominos_report/rfm-README.md` sang `addons/dominos_report/README.md` và đối chiếu khớp cấu trúc 8 tệp thực tế của module.
- **Commit:** `9c1dfbd` (`docs(dominos_report): rename rfm-README.md to README.md and verify directory tree`).

### 2. Kiểm thử thực tế và ca biên trên Odoo (`100.95.96.10:8069`)
- Tạo 4 khách hàng kiểm thử ca biên và cập nhật `date_order` (trạng thái `sale`) lùi tương ứng 29, 30, 60, 61 ngày so với mốc `2026-12-08`:
  - `Test Biên 29 ngày` (`2026-11-09 10:00:00`) $\rightarrow$ Phân khúc **Mới** (`new`).
  - `Test Biên 30 ngày` (`2026-11-08 10:00:00`) $\rightarrow$ Phân khúc **At-risk (30-60 ngày)** (`at_risk`).
  - `Test Biên 60 ngày` (`2026-10-09 10:00:00`) $\rightarrow$ Phân khúc **At-risk (30-60 ngày)** (`at_risk`).
  - `Test Biên 61 ngày` (`2026-10-08 10:00:00`) $\rightarrow$ Phân khúc **Không mua lại** (`lost`).
- Tạo thêm 1 đơn ở trạng thái **Báo giá (`draft`)** cho `Test Biên 29 ngày`: xác nhận tác vụ `_cron_compute_rfm` loại trừ đúng đơn nháp (`x_dom_rfm_order_count = 1`).
- Ghi nhận hiện tượng trước khi sửa code: các khách hàng có cùng giá trị gốc (ví dụ cùng `1` đơn hàng) bị chấm lệch điểm ngũ phân vị do chia nhóm trực tiếp theo chỉ số mảng `idx` sau khi sắp xếp.

### 3. Sửa lỗi xử lý đồng hạng điểm R/F/M bằng `bisect_left`
- Cập nhật hàm `_cron_compute_rfm` trong `addons/dominos_report/models/res_partner.py`: sử dụng `bisect.bisect_left` trên danh sách giá trị đã sắp xếp (`r_values`, `f_values`, `m_values`) để các khách hàng có cùng chỉ số gốc R, F, hoặc M nhận chung một mức điểm (1–5).
- Kiểm tra cú pháp bằng `python -m py_compile addons/dominos_report/models/res_partner.py` (không phát sinh lỗi).
- **Commit:** `fa7c239` (`fix(dominos_report): handle tied R/F/M scores consistently using bisect_left`).
### Phiên làm việc ngày 08/12/2026 — Chuẩn hóa Đội ngũ kinh doanh (5 đội) & Đồng bộ RFM tại mốc 2026-11-19 (Trần Hoàng Ngọc Lan)
#### 1. Bổ sung Đội ngũ kinh doanh `Đơn sàn` và gán `team_id` cho 260 đơn hàng
- Tạo mới đội ngũ kinh doanh **`Đơn sàn`** trên Odoo (nâng tổng số đội bán hàng của dự án lên 5 đội: `Online (Website/App)`, `Hotline`, `Cửa hàng (POS)`, `Đơn tiệc B2B`, `Đơn sàn`).
- Chạy script Python bổ sung cột `team_id` vào 3 tệp dữ liệu đơn hàng (`data/3a_sale_orders_TEST5.csv`, `data/3b_sale_orders_REST.csv`, `data/3c_sale_orders_SAN.csv`) ánh xạ từ 6 kênh bán hàng gốc (`App`/`Website` $\rightarrow$ `Online (Website/App)`, `Hotline` $\rightarrow$ `Hotline`, `POS` $\rightarrow$ `Cửa hàng (POS)`, `Grab`/`Shopee` $\rightarrow$ `Đơn sàn`).
- Import cập nhật trường `team_id` lên toàn bộ 260 đơn bán hàng trên Odoo qua ID bên ngoài (`dom_dh0001`–`dom_dh0260`) mà không làm nhân đôi dòng sản phẩm.

#### 2. Đồng bộ mốc tham chiếu `2026-11-19` và kiểm chứng RFM cho 60 khách hàng
- Tính lại cột nhãn kiểm thử `nhom_mo_phong_de_kiem_tra_RFM` trong tệp `data/customers.csv` tại mốc đối chiếu `2026-11-19`.
- Cập nhật tham số hệ thống `dominos_report.as_of_date = 2026-11-19` trên Odoo và nâng cấp module `dominos_report`.
- Phát hiện và xử lý lỗi ngày đặt hàng (`date_order`) của các đơn hàng trên Odoo bị ghi đè thành ngày hiện tại (`08/12/2026`) khi xác nhận đơn: tiến hành import khôi phục đúng `date_order` lịch sử cho toàn bộ 260 đơn hàng.
- Chạy lại tác vụ lên lịch `Dominos: Tính RFM và gán phân khúc khách hàng` (`model._cron_compute_rfm()`) và xác nhận 60/60 khách hàng cá nhân hiển thị đúng chỉ số Recency/Frequency/Monetary và phân khúc RFM tại mốc `2026-11-19` (ví dụ `KH001` Đỗ Quốc Phúc chuyển từ `Thường xuyên` về đúng `Không mua lại`).