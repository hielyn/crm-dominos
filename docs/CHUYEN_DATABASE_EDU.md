# CHUYỂN SANG DATABASE ODOO EDUCATION (24 tháng) - việc của cả nhóm
Soạn 11/12/2026 từ kiểm kê database hiện tại (chỉ đọc qua JSON-2). Hạn nộp vẫn là **13/12**.

> **TẠM DỪNG (11/12):** database mới tạo bằng `?edu` cũng thành trial ngay sau khi cài app, nên không chuyển dữ liệu. Nhóm giữ database cũ, đã đổi tên thành **`https://uit-crm-dominos.odoo.com`**, và đã gửi yêu cầu Odoo khôi phục Education. Checklist dưới đây chỉ dùng nếu Odoo yêu cầu tạo lại. Phần "Phát hiện thêm" vẫn phải sửa trên database hiện tại.

## Vì sao phải chuyển
Database `uit-crm-dominos-pizza.odoo.com` (tạo 09/12) là **bản dùng thử thường**: `database.expiration_reason = trial`, **hết hạn 25/12/2026**. Link `?edu` đã không được áp dụng. Thầy chấm trên database sau hạn nộp và yêu cầu không xóa dữ liệu cho đến khi có điểm, nên phải chuyển sang database Education.

**Phát hiện thêm khi kiểm kê (sửa luôn ở database mới):**
1. **Thầy chưa có tài khoản** trong database hiện tại (chỉ có 3 user của nhóm). Đề trừ 0,5 điểm nếu vi phạm quy định với tài khoản thầy, nên ở database mới phải mời thầy ngay.
2. 20 "công ty" đã import đang có `is_company = False` (là cá nhân), dù file CSV ghi `is_company = 1`. Mục A4a cần ≥ 10 công ty có người liên hệ.
3. User của A tên là "Linh Hà Yến", trong khi file import khớp `user_id` theo tên "Hà Yến Linh".

## Những gì KHÔNG chuyển được
Odoo Online không cho tự tải bản sao lưu lên database online khác. Vì vậy phải dựng lại, và các thứ sau sẽ mất: lịch sử chatter, ngày tạo gốc, email đã gửi, activity đã hoàn thành. **Ảnh minh chứng phải chụp lại trên database mới**, vì database lệch báo cáo thì chấm theo database.

---

## Bước 0 - A: sao lưu database cũ (trước khi đổi tên)
- [ ] odoo.com/my/databases › ⚙ cạnh database › **Download** (file zip có filestore). Lưu vào `legacy/` nhưng **không commit** (file nặng, có dữ liệu).
- [ ] Studio › menu góc phải › **Export**, **không** kèm dữ liệu. File zip này chứa: model "Phản hồi khách hàng" (`x_phan_hoi_khach_hang`) với các field và view, menu; field "Mục tiêu xuất hóa đơn" trên Sales Team; mẫu in **"Phiếu xác nhận đơn tiệc Domino's"** (A6b); chỉnh sửa layout báo cáo.
  - Studio Export **không có**: 7 automation rule, mẫu email "Email xác nhận đặt tiệc", cấu hình CRM, Helpdesk, dữ liệu. Các thứ này làm ở các bước dưới.
  - Nên xóa trước khi Export: field thừa `x_studio_khach_hang` (kiểu Char, tạo nhầm) và `x_studio_many2one_1`. Chỉ xóa nếu không view hay script nào còn dùng; nếu không chắc thì để nguyên.
- [ ] Ghi lại nội dung (tiêu đề, thân) của mẫu email **"Email xác nhận đặt tiệc"**.
- [ ] Mở từng rule trong 7 automation rule, chụp màn hình phần hành động (đã có thiết kế ở `docs/A7_B9_AUTOMATION_RULES.md`).

## Bước 1 - A: tạo database mới
- [ ] odoo.com/my/databases › ⚙ database cũ › **Rename** thành `uit-crm-dominos-pizza-old`. Không xóa database cũ.
- [ ] Mở **https://www.odoo.com/trial?edu** (phải có `?edu`), đăng ký bằng email trường. Tên database: **`uit-crm-dominos-pizza`**, để giữ nguyên URL đã ghi trong báo cáo, file thành viên và WordPress. Nếu tên chưa dùng lại được thì lấy tên khác, nhưng phải bắt đầu bằng `uit-crm-`.
- [ ] Ngay sau khi tạo: tạo API key, chạy lại kiểm tra hạn dùng. Phải thấy `expiration_reason` **khác `trial`** và hạn khoảng 24 tháng. Nếu vẫn là `trial` thì dừng lại, xóa database đó, tạo lại.
- [ ] Settings › About: phiên bản phải trùng database cũ (**saas~20.1**). Nếu khác phiên bản thì Studio không Import được (khi đó làm lại model B7 bằng tay).
- [ ] Cài app (giống database cũ): **CRM, Sales, Invoicing, Contacts, Calendar, Employees, Helpdesk, Inventory, Barcode, Studio, Website, eCommerce**; thêm **Dashboards** nếu chưa có. Ngôn ngữ **Tiếng Việt**.
- [ ] Đổi tên user của mình thành **"Hà Yến Linh"**.

## Bước 2 - A: mời người dùng
- [ ] Mời Trần Hoàng Ngọc Lan (`24520944@gm.uit.edu.vn`) và Phạm Phương Ái Linh (`24520967@gm.uit.edu.vn`). Đặt đúng tên **"Trần Hoàng Ngọc Lan"** và **"Phạm Phương Ái Linh"**. Cấp quyền Administration (C làm A1, A2; B import), Sales: All Documents.
- [ ] **Mời thầy Văn Đức Sơn Hà với quyền Administration.** Không xóa, lưu trữ hay hạ quyền thầy.
- [ ] Gửi URL cho thầy, ghi rõ đây là database Education thay cho database cũ. Cập nhật URL trong file thành viên.

## Bước 3 - A: nhập lại Studio
- [ ] Studio › **Import** file zip ở Bước 0.
- [ ] Kiểm tra: menu "Phản hồi khách hàng" có form và list; field Many2one tới Liên hệ ("Khách hàng"); field "Mục tiêu xuất hóa đơn" trên Sales Team; in thử "Phiếu xác nhận đơn tiệc Domino's" từ 1 đơn bán.

## Bước 4 - C (Ái Linh): cấu hình A1, A2 (đúng tên như database cũ)
Xuất bản import được từ database cũ: mở danh sách › chọn hết › Export › tick *I want to update data (import-compatible export)*. Sau đó import vào database mới. Hoặc gõ tay theo danh sách dưới đây.
- [ ] **Công ty:** Domino's Pizza Việt Nam, 123 Nguyễn Văn Linh, Quận 7, TP. Hồ Chí Minh, email `lienhe@dominospizza.example.com`, tiền tệ VND, logo.
- [ ] **CRM Settings:** bật **Leads**. **Sales Settings:** bật **Discounts**.
- [ ] **Sales team:**
  - "Online (Website/App)": trưởng nhóm Ngọc Lan, thành viên Yến Linh và Ái Linh, alias `info`, mục tiêu 30.000.000.
  - "Đơn tiệc B2B": trưởng nhóm Yến Linh, thành viên Ngọc Lan và Ái Linh, alias `dattiec`, mục tiêu 50.000.000.
- [ ] **5 giai đoạn, đúng thứ tự:** Mới › Đã liên hệ › Đã báo giá › Thương lượng › **Thắng** (tick Is Won Stage).
- [ ] **10 tag CRM:** Tiệc công ty, Sinh nhật, Combo lớn, Khách VIP, Đơn gấp, Đơn lớn, Hội nghị, Khách quen, Upsell, Nuôi dưỡng lại.
- [ ] **Lý do thất bại:** Không phản hồi, Hủy sự kiện, Giá cao, Chọn đối thủ, Không đủ năng lực giao đúng giờ, Trùng lịch, Không có nhu cầu.
- [ ] **Nguồn (Source):** Website, Zalo, Giới thiệu, Hotline, Website WordPress, Email.
- [ ] **Phòng ban:** Kinh doanh, Marketing, Chăm sóc khách hàng, Cửa hàng.
- [ ] **Nhân viên:** Hà Yến Linh (Kinh doanh), Trần Hoàng Ngọc Lan (Marketing), Phạm Phương Ái Linh (Chăm sóc khách hàng), Nhân viên Cửa hàng Q7 (Cửa hàng). Gắn user cho 3 người đầu.
- [ ] **Helpdesk:** team **CSKH** (alias `cskh`, bật SLA). Tag: Giao trễ, Sai món, Chất lượng món, Thái độ nhân viên, Góp ý.
  - Database cũ có tag id 1-5 khớp node Code của B10 n8n. Ở database mới, kiểm tra lại id và báo A.
- [ ] Báo A và B khi xong (B chỉ import được sau bước này).

## Bước 5 - B (Ngọc Lan): dữ liệu A4
Làm theo `data/odoo-edu/README.md`:
- [ ] Import 6 file `data/odoo-edu/1_...csv` đến `6_...csv`, đúng thứ tự.
- [ ] **Sau khi import `3_companies.csv`:** mở Contacts, lọc 20 công ty, kiểm tra loại là **Company**. Nếu vẫn là Individual thì chọn cả 20 công ty, sửa hàng loạt sang Company. Lỗi này đang có ở database cũ.
- [ ] Đổi `.env` sang URL và API key mới, rồi chạy `python scripts/a4_finalize.py --dry-run`, sau đó `python scripts/a4_finalize.py`.
- [ ] **Convert tay ≥ 6 lead** (nút Convert to Opportunity), mỗi cơ hội mới có 1 activity.
- [ ] Kiểm tra bằng `python scripts/check_a4_a9.py`.

## Bước 6 - A: rule, mẫu email, tích hợp (sau Bước 4; rule theo thời gian làm **sớm nhất**)
- [ ] Tạo lại mẫu email **"Email xác nhận đặt tiệc"** (model Lead), dùng nội dung đã ghi ở Bước 0.
- [ ] Tạo lại **5 rule A7** theo `docs/A7_B9_AUTOMATION_RULES.md`. **Chọn lại giai đoạn, tag, team theo tên**, vì id ở database mới khác id cũ (rule cũ đang dùng stage 3 và 4, tag 17, team 5). Rule nào cũng có điều kiện *Name not contains `2452`*.
  - Nhắc chốt cơ hội sắp đến ngày tiệc (theo ngày Expected Closing)
  - Nhắc theo dõi báo giá đã gửi
  - Ưu tiên đơn tiệc giá trị lớn
  - Phân công gọi lead đặt tiệc mới
  - Cảm ơn và hẹn chăm sóc khách sau khi chốt tiệc
- [ ] Tạo lại 2 rule tích hợp:
  - "Form WordPress: tạo lead đặt tiệc" (On webhook, mã trong `integrations/odoo-rules/`). Rule mới có **URL webhook mới**.
  - "Won: gửi chúc mừng qua n8n" (Send Webhook Notification tới URL production của n8n).
- [ ] Tạo API key mới (của A) rồi cập nhật ở mọi nơi:
  - `.env`: `ODOO_URL`, `ODOO_API_KEY`, `DOMINOS_ODOO_URL`, `DOMINOS_ODOO_API_KEY`, `DOMINOS_ODOO_LEAD_WEBHOOK_URL`
  - Environment Postman (loại secret)
  - Credential n8n
  - Cài đặt plugin WordPress
- [ ] n8n:
  - B5: node JSON-2 `crm.lead/read` và `message_post` trỏ sang database mới; id giai đoạn Thắng có thể khác 4.
  - B10: id team CSKH, id 5 tag Helpdesk, URL.
- [ ] Chạy lại `python integrations/b7_phan_hoi/sync_phan_hoi.py` (B7). Database cũ có 10 phản hồi.
- [ ] A8 thử lại: gửi 1 form đặt tiệc và 1 đơn WooCommerce ≥ 2 sản phẩm, kiểm tra lead và đơn bán trên Odoo, không có liên hệ trùng email.
- [ ] B5 chạy lại Postman request 1-7 và chụp lại ảnh (thấy URL database và tên user, che key).
- [ ] Dashboard và Favorite (A5) tạo lại.

## Bước 7 - CẢ 3 NGƯỜI: phần cá nhân C1-C8 (làm lại bằng tay)
Theo quy định: không import, không chạy script, không dùng AI tạo hộ. Mỗi người đăng nhập bằng user của mình. Tên bản ghi kết thúc ` - <MSSV>`, email khách `@<MSSV>.example.com`.
- [ ] Ngọc Lan: database cũ đã có 16 liên hệ và 5 lead mang MSSV → làm lại toàn bộ trên database mới. Nhớ C1 công ty phải là **Company**, người liên hệ thuộc công ty.
- [ ] Ái Linh: database cũ có 1 liên hệ, 1 lead → làm lại.
- [ ] Yến Linh: chưa làm → làm trên database mới (checklist `docs/C1_C8_24520954.md`).
- [ ] Mỗi người tự kiểm tra bằng `python scripts/check_c1_c8.py --mssv <MSSV>` (chỉ đọc).

## Bước 8 - C (Ái Linh): minh chứng và báo cáo
- [ ] B2: chạy lại quy trình trên Odoo, chụp từng task theo mã, chạy cả 2 nhánh gateway. Ticket "Khiếu nại tiệc tất niên 60 suất - B2" phải tạo lại.
- [ ] B9: mỗi rule 1 lần thỏa và 1 lần không thỏa điều kiện, ghi tên bản ghi. Rule theo thời gian có thể chạy trễ vài giờ.
- [ ] Thay mọi ảnh cũ trong báo cáo. Ảnh phải thấy URL database mới và tên user.
- [ ] Trang bìa và file thành viên ghi URL database mới.

## Bước 9 - cả nhóm: kiểm tra cuối (tối 12/12)
- [ ] `check_a4_a9.py` đạt; mỗi người `check_c1_c8.py` đạt.
- [ ] Thầy có tài khoản Administration và đã nhận URL.
- [ ] Database cũ `-old` để nguyên, không xóa.

## Lịch đề xuất
| Thời gian | Ai | Việc |
|---|---|---|
| 11/12 tối | A | Bước 0-3 |
| 11/12 tối | C | Bước 4 (ngay sau khi A mời) |
| 12/12 sáng | B | Bước 5 |
| 12/12 sáng | A | Bước 6, làm rule theo thời gian trước |
| 12/12 | Cả nhóm | Bước 7 (C1-C8) |
| 12/12 chiều, tối | C | Bước 8 |
| 12/12 tối | Cả nhóm | Bước 9 |
| 13/12 | Cả nhóm | Ghép PDF, nộp sớm |
