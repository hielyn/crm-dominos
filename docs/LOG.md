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

## Phiên 2 (tiếp) - 07/11/2026: Rà soát bản quy trình đã chỉnh + chuẩn bị triển khai
- Bản mới đã có: QT-04 (B2B), helpdesk_mgmt, nhãn nguồn T4 sửa, mã Activity đồng bộ, bảng ánh xạ A4.x. Đề xuất của nhóm: nhóm = QT-01; cá nhân = QT-02, QT-03, QT-04.
- Cần sửa: (1) mục 5.4 vẫn ghi "chưa có rubric" -> cập nhật theo rubric thật A4.1-A4.11; (2) QT-01 làm quy trình nhóm phải thể hiện cả marketing + bán hàng + chăm sóc (hoặc đổi vai với QT-04); (3) A4.7 mỗi người một API khác nhau (hiện QT-02 và QT-04 cùng gọi XML-RPC tạo bản ghi); (4) xóa ghi chú nội bộ ("người viết", "cần Yến Linh xác nhận", nhãn T4/B1/TK) trước khi nộp; (5) 5 vai trò ở 5.3 (có Thu ngân, không có ADM) khác 5 user đề xuất (CHT, CSKH, MKT, BQL, ADM) -> thống nhất trước Bước 3; (6) Looker Studio: Community không có kết nối Google Sheets sẵn -> dùng CSV/script.
- Chuẩn bị triển khai (thứ tự): P1 cài thêm module/bật tính năng Odoo; P2 mail (Mailpit/SMTP); P3 WordPress+WooCommerce trong Docker + API key; P4 khung module dominos_crm_extension và module báo cáo; P5 dữ liệu mẫu (master + transactional); P6 công cụ (Camunda Modeler, OBS, Looker); P7 Odoo cá nhân cho từng thành viên.
- Trạng thái: chờ bạn báo kết quả P1 và trả lời 2 câu hỏi (QT nhóm; WordPress đã có hay dựng mới).

- [07/11] Đã tạo QUY_TRINH_CHOT.md (bản chốt đề xuất): QT nhóm = QT-04, cá nhân = QT-01 (A), QT-02 (C), QT-03 (B), mỗi người một API khác nhau; user Odoo: TN, CHT, CSKH, MKT, Sales B2B, KT, BQL + admin chính; giữ Looker Studio qua script/CSV -> Sheets. Chờ nhóm xác nhận [?] và số nhóm XX. P1 vẫn đang chờ.

- [07/11] Nhóm quyết định build lại quy trình/hệ thống theo 7 module (Customer 360, Order & POS, RFM, Email marketing, Remarketing, Loyalty, Analytics) + Docker Odoo/OCA helpdesk/Camunda. Đã tạo HE_THONG_VA_QUY_TRINH_V2.md (thay QUY_TRINH_CHOT.md): QT nhóm = QT-T (vòng đời khách hàng); cá nhân mỗi người 1 bắt buộc + 1 tùy chọn (A: P1/P5, B: P3/P4, C: P2/P6). Phát hiện: connector Tehuti dùng JSON-2 của Odoo 19 + Camunda 8.9+, không dùng được với Odoo 17 -> Camunda chia 2 mức (Modeler bắt buộc, engine tùy chọn). Chờ nhóm xác nhận [?].

- [07/11] Nhóm XÁC NHẬN: QT nhóm = QT-T (thêm nhánh bỏ giỏ hàng), phân công A: P1/P5, B: P3/P4, C: P2/P6; Camunda cả mức 1 (bắt buộc) và mức 2 (sau 13/11); giữ remarketing bỏ giỏ hàng bằng plugin WooCommerce. Cập nhật HE_THONG_VA_QUY_TRINH_V2.md. Còn mở: số nhóm XX; kết quả P1 (Automation Rules, Discount & Loyalty, Mẫu báo giá, Leads, Point of Sale).
- [07/11] Bỏ connector Tehuti. Chốt phía website: WordPress làm nền + plugin WooCommerce (bán hàng, đơn, bỏ giỏ) + Contact Form 7/WPForms (lead form), theo rubric A4.8. P1 vẫn chờ kết quả.
- [07/11] Nhóm CHỐT website: 1 site WordPress + WooCommerce (10-15 sản phẩm), Contact Form 7/WPForms cho form đơn tiệc, 1 plugin giỏ bị bỏ, cùng mạng Docker với Odoo. Đã cập nhật docker-compose.yml (thêm mailpit, wp-db, wordpress), .env.example (WP_DB_PASSWORD, WP_DB_ROOT_PASSWORD), README (dịch vụ, cổng, cấu hình mail). Kế tiếp: chạy docker compose up -d, kiểm tra 3 cổng, cấu hình máy chủ thư đi trong Odoo (P2), P1 vẫn chờ.
- [07/11] So sánh vai trò với guideline gốc (CRM TỔNG 4): tạo PHAN_CONG_V2.md. Thay đổi chính: mỗi người tự cài Odoo + video + API; BA vẽ QT-T + QT-P2/P6, thêm A4.1/4.10/4.11 + danh sách thành viên; Data làm dataset dùng chung sớm (trước 9/11), module dominos_report, QT-P3/P4, Looker đổi sang cập nhật theo lịch (Apps Script không gọi được Odoo localhost), ABC cần kiểm tra trên Community. Cần thống nhất 5 điểm (code loyalty, ghép PDF, hạn dataset, ABC, mức tham gia).
- [07/11] Tạo GUIDELINE_V2.md: guideline chi tiết mới cho A (10 việc), B (9 việc), C (10 việc), bảng bàn giao, ánh xạ rubric, thứ tự ưu tiên khi thiếu thời gian. Mốc: 9/11 dataset + quy tắc loyalty + backup DB; 10/11 BPMN nháp + thử Looker; 12/11 chạy quy trình; 14/11 video/API/báo cáo; 15/11 ghép PDF + zip; 16/11 nộp. Mục [?]: số nhóm XX, quy tắc loyalty, ABC trên Odoo hay Sheets.

## 08/11/2026 - Dời hạn nộp
- Hạn nộp đồ án đổi từ 16/11 sang **23/11**. Cập nhật GUIDELINE_V2.md, HE_THONG_VA_QUY_TRINH_V2.md, PHAN_CONG_V2.md. Mốc mới: 11/11 bàn giao (dataset, quy tắc loyalty, backup, mẫu BPMN); 13/11 BPMN nháp + thử Looker; 17/11 chạy quy trình xong; 20/11 chốt tính năng; 21-22/11 ghép PDF + đóng gói + đệm; 23/11 nộp. Camunda mức 2 bắt đầu sau 17/11.

- [08/11] Tạo bộ tài liệu chung CRM_Dominos_Bo_Tai_Lieu_Chung.zip cho B và C (và AI của họ): 00 quy tắc AI + thứ tự đọc + thứ bậc nguồn; 01 bối cảnh, ĐÃ CHỐT, CHƯA CHỐT, đã/chưa kiểm chứng; 02 rubric và quy cách nộp; 03 quy trình + vai trò; 04 guideline V2; 05 hệ thống + quy trình V2; 06 quy ước + mẫu; 07 trạng thái hệ thống (A cập nhật); 08 prompt khởi động; nguon/ 5 tài liệu gốc. Việc của A: điền các mục [A cập nhật] trong file 07 và chốt tên trường trước khi giao.

- [09/11] [A] Gặp lỗi Postgres `password authentication failed for user "odoo"` (mật khẩu trong .env lệch với mật khẩu đã lưu trong volume). Sửa bằng ALTER USER ... PASSWORD + restart odoo (không xóa volume) -> Odoo chạy ổn. Mailpit (8025) và WordPress (8080) chưa chạy vì chưa dùng docker-compose.yml mới. Kế tiếp: thay compose, thêm WP_DB_PASSWORD/WP_DB_ROOT_PASSWORD vào .env, docker compose up -d. README thêm mục Xử lý sự cố; file 07 cập nhật trạng thái.
- [09/11] [A] mailpit, wp-db chạy; cổng 8080 trên máy A đang bị ứng dụng khác chiếm (trang "shopdongho is coming soon") nên WordPress không dùng được 8080. Đổi cổng WordPress sang 8081 (biến WP_PORT trong .env, mặc định 8081) trong docker-compose.yml, .env.example, README, file 07. Kế tiếp: docker compose up -d, kiểm tra http://localhost:8081.
- [09/11] [A] BƯỚC 4a ĐẠT: 5 dịch vụ chạy (db, odoo, mailpit healthy, wp-db, wordpress); WordPress hiện trang cài đặt tại http://localhost:8081 (chưa cài). Kế tiếp: Bước 4b - cấu hình máy chủ thư đi Odoo (mailpit:1025), gửi thử mail, kiểm tra ngôn ngữ Tiếng Anh.
- [09/11] [A] BƯỚC 4b ĐẠT: máy chủ thư đi Mailpit (mailpit:1025, bảo mật None) kết nối thành công, thư thử hiện trong Mailpit; ngôn ngữ en_US và vi_VN đều đang bật. Kế tiếp: Bước 5 - cấu hình nền A4.2.1: tiền tệ VND, múi giờ, avatar admin, kiểm tra email admin.
- [09/11] [A] BƯỚC 5 ĐẠT: tiền tệ công ty = VND, múi giờ admin = Asia/Ho_Chi_Minh, đã đổi avatar admin, email admin là email sinh viên. Kế tiếp: Bước 6 - bật Leads, tạo Sales team, pipeline stage, lý do thất bại (chờ A chốt tên).
- [23/11] [A] QUYẾT ĐỊNH: không dùng Odoo Education theo gợi ý của thầy; giữ Odoo Community 17.0 (Docker). Chia sẻ nhóm qua Tailscale: chưa xác nhận đã làm. Bước 6 (Leads, Sales team, pipeline, lý do thất bại) vẫn chưa làm. LƯU Ý NGÀY: ngày hệ thống hôm nay là 23/11, trùng hạn nộp ghi trong guideline; cần xác nhận hạn nộp hiện tại và tiến độ của B, C, rồi chuyển sang kế hoạch rút gọn.
- [23/11] [A] Kiểm tra repo crm-dominos-main.zip (phần của Lan và Ái Linh): xem KIEM_TRA_LAN_AILINH.md. Tóm tắt: dataset toàn vẹn nhưng README mẫu, hạng trống, lý do thất bại 'Hủy sự kiện' chưa có trong Odoo, ngày tính RFM cần đặt as_of_date=2026-11-08; module dominos_report hợp lệ (chưa chạy thật); tài liệu Ái Linh chất lượng nhưng loyalty còn 9 tham số chờ số liệu; chưa có BPMN quy trình thật. Repo còn thiếu bản mới nhất của A (compose, README, file 07).
- [29/11] [A] Hạn nộp đổi thành 7/12/2026. Ngày hệ thống: 29/11. Tạo KE_HOACH_A_29-11_den_7-12.md: Đợt 1 nền Odoo (29-30/11), backup cho B và C (1/12), Đợt 2 code + website (1-3/12), Đợt 3 QT-P1 + video + API (4-5/12), đóng gói (6/12), nộp 7/12. Bắt đầu: Bước 6.
- [29/11] [A] BƯỚC 6 HOÀN THÀNH (A báo): 4 đội ngũ kinh doanh, 5 giai đoạn, 6 lý do mất (gồm `Hủy sự kiện`). Lưu ý giao diện: phải bật chế độ nhà phát triển (?debug=1) mới thấy mục Giai đoạn. Cập nhật file 07 (công bố tên cho B và C). Kế tiếp: Bước 7 - phòng ban (app Nhân viên), 7 user, phân quyền, gán vào đội ngũ kinh doanh.
- [29/11] [A] Tạo GIAO_VIEC_B_C_29-11.md: hướng dẫn backup/restore (Database Manager, zip kèm filestore, mật khẩu tạm, đổi email admin sau restore) + việc tiếp theo của B và C đến 7/12. Mốc: C chốt số loyalty + pháp nhân giả định trước 1/12; A gửi backup v1 trước 1/12; B sửa dataset, QT-P3, CLV/ABC, A4.6; C QT-T, QT-P2, A4.1/4.10/4.11, ghép PDF 6/12.
- [29/11] [A] BƯỚC 7 (A báo đã cài xong theo bảng phân quyền cuối cùng): 7 user + admin, 6 phòng ban, quyền theo bảng đã ghi vào file 07. Chưa nhận: ảnh danh sách user, kết quả kiểm thử đăng nhập ẩn danh, quy ước email. Quyết định: gộp việc cài module P1 (Automation Rules, Point of Sale, Discount & Loyalty, Mẫu báo giá) TRƯỚC khi backup để bản backup gửi B và C đã có đủ module và user. Kế tiếp: Bước 8a - kiểm tra/cài module P1, rồi backup.
- [29/11] [A] Quyết định chia sẻ hệ thống chung qua Tailscale (A là máy chủ; B, C truy cập). Cập nhật README (mục Chia sẻ qua Tailscale), file 07 (mục Truy cập chung, IP [A cập nhật]), GIAO_VIEC_B_C. Chưa làm: cài Tailscale, mời B và C, đặt web.base.url, cài WordPress qua địa chỉ Tailscale. Bước 8a và backup vẫn dang dở. Ghi chú: hệ thống chung không thay Odoo riêng của mỗi người.
- [01/12] [A] IP Tailscale của máy A: 100.95.96.10 (ghi trong file 07). B và C vào bằng Gmail cá nhân; A quyết định cấp quyền quản trị cho B và C (mỗi người một tài khoản riêng). Chưa xác nhận B, C mở được 8069. Việc kế tiếp: đặt web.base.url (+freeze), tạo 2 tài khoản quản trị, gửi lời mời qua Mailpit; rồi Bước 8a (module P1) và backup (hạn gửi 1/12 đã tới).
- [02/12] [A] BƯỚC T2 xong (web.base.url, 2 tài khoản quản trị cho B và C). BƯỚC 8a (báo): POS có sẵn; Nhân viên cài (chỉ 2 hồ sơ nhân viên: A và 1 admin, 7 user vai trò CHƯA có hồ sơ nhân viên/phòng ban gắn user); Mẫu báo giá và Khuyến mãi/Loyalty đã bật; Automation: thấy test_base_automation (module kiểm thử, cần gỡ). Việc còn: gỡ test_base_automation, xác nhận Loyalty thật sự cài, tạo hồ sơ nhân viên + phòng ban cho 7 user, xác nhận B và C đã đặt mật khẩu, rồi backup v2 (hạn gửi 1/12 đã trễ 1 ngày).
- [02/12] [A] Báo: đã gỡ test_base_automation (còn base_automation); chụp màn hình module loyalty (thấy 7 module loyalty trong Community 17.0: loyalty, sale_loyalty, sale_loyalty_delivery, pos_loyalty, pos_sale_loyalty, pos_restaurant_loyalty, website_sale_loyalty); đã cài 7 user, hồ sơ nhân viên 8 người (6 vai trò + Yến Linh + Ngọc Lan); B và C đăng nhập hệ thống chung thành công. Còn thiếu: user BQL, hồ sơ Ái Linh, xác nhận Loyalty đã cài + tạo được chương trình. Cập nhật quy trình backup/restore trong GIAO_VIEC_B_C (không cần mật khẩu tạm; sau restore đặt lại web.base.url=localhost và đổi tài khoản chính).
- [03/12] Hạn nộp đổi thành 13/12/2026. Tạo KE_HOACH_3-12_den_13-12.md (lịch cho A, B, C; chốt tính năng 10/12; nộp đủ file cho C tối 11/12; ghép PDF + zip 12/12; nộp 13/12). Các file lịch cũ (GUIDELINE_V2, HE_THONG_VA_QUY_TRINH_V2, KE_HOACH_A, GIAO_VIEC_B_C, PHAN_CONG_V2) đã gắn biểu ngữ "lịch lỗi thời". Cập nhật hạn trong bộ tài liệu chung (file 00, 01, 08, thêm 09).
- [06/12] [A] Báo: đã xong gỡ test_base_automation, Loyalty cài (chưa tạo thử chương trình vì chờ quy tắc của Ái Linh), có BQL và hồ sơ Ái Linh, backup v2 xong. Việc A nhận: vẽ P1 (bắt buộc) và P5 (tùy chọn). Đã tạo thư mục P1: BPMN nháp (12 bước, 3 Start Event, EX1, Call Activity sang P2), PNG, mô tả chi tiết (bản nháp), script sinh sơ đồ. Kiểm tra tự động: không chồng/cắt; chưa mở bằng Camunda Modeler. Phát hiện: dataset chưa có kênh sàn; trường đồng ý nhận tin chưa có trong file 07. P5 chưa vẽ. Lịch trễ khoảng 2 ngày so với kế hoạch (WordPress dự kiến 4/12).
- [06/12] [A] Đánh giá bảng loyalty QT-P2 v4 (Ái Linh): xem DANH_GIA_LOYALTY_V4.md. Kết luận: gần ổn, cần chốt 3 điểm (tỷ lệ điểm đề xuất 1 điểm = 10.000 VND; ngưỡng demo cho dataset 137 ngày: Kim Cương từ 9 đơn, Vàng từ 5 đơn; hệ số theo hạng để tùy chọn). Phát hiện: ngưỡng 12 tháng cho 0 khách Kim Cương và 57% Vàng trên dataset; số liệu Starbucks đã kiểm chứng; số liệu Domino's Mỹ, Papa/Hut chưa kiểm chứng. Chờ nhóm duyệt rồi A cấu hình Loyalty.
- [06/12] [A] CHỐT Loyalty: (1) điểm Loyalty = điểm đổi quà, hạng theo số đơn 12 tháng bằng cron `x_dom_tier`; (2) hạn dùng điểm: làm bằng code ngoài nếu khả thi, kiểu "hết hạn khi không hoạt động N tháng" (tham số, mặc định 12), không làm FIFO; chưa kiểm chứng trường loyalty.card; fallback ghi là giới hạn nền tảng; (3) voucher sinh nhật cron đầu tháng, Lan cập nhật ngày sinh. Chờ nhóm duyệt: tỷ lệ điểm, ngưỡng demo, hệ số theo hạng. Cập nhật file 07.
- [06/12] [A] BPMN P1 mở được bằng Camunda Modeler (A báo) -> file .bpmn hợp lệ. Chưa xác nhận: MSSV 24520954 trong tên file, ranh giới P1/P2, gộp lane TN và CSKH, tên trường đồng ý nhận tin. Bắt đầu WordPress (bước W1: cài qua http://100.95.96.10:8081).
- [06/12] [A] BƯỚC W1 ĐẠT: WordPress cài qua http://100.95.96.10:8081, đăng nhập wp-admin được, URL WordPress và URL trang đúng. Kế tiếp W2: cài WooCommerce, đặt tiền tệ VND, nhập 15 sản phẩm từ woo_products_import.csv (SKU = mã dataset SP001...).
- [06/12] [A] BƯỚC W2 (một phần): WooCommerce đã cài, tiền tệ VND, 33 sản phẩm nhập từ file nhóm (A báo); Lan hoặc Ái Linh mở được site qua Tailscale. Lỗi: trang cửa hàng không có nút thêm vào giỏ và trang thanh toán. A muốn tùy chỉnh giao diện -> tạo WEB_UI_YEU_CAU.md (trang, nút, trường bắt buộc, ánh xạ sang Odoo). Cần kiểm tra: chế độ Live, trang Giỏ hàng/Thanh toán tồn tại, theme đang dùng, SKU và trùng sản phẩm.
- [06/12] [A] Đính chính: 32 sản phẩm đúng (không trùng); nút giỏ hàng và thanh toán có sẵn (A nhầm). W2 ĐẠT. Kiểm tra dataset cập nhật của Lan -> KIEM_TRA_DATASET_LAN_V2.md: ngày sinh, hạng, điểm, đơn sàn đạt; cần chọn ngày RFM thống nhất (đề xuất 2026-11-19) và sinh lại nhãn kiểm thử; thiếu team_id trong file import đơn; cần quyết định đội cho kênh sàn. Bắt đầu W3: Contact Form 7 + form đặt tiệc.
- [06/12] [A] Nhận README dataset v2 của Lan; đánh giá trong KIEM_TRA_DATASET_LAN_V2.md (mục bổ sung): doanh thu README = 96.983.000 x 1,1 (gồm VAT 10%); đề xuất as_of_date 2026-12-08 không hợp (hầu hết khách thành at-risk/lost), dùng 2026-11-19; 4 trường x_dom_birthday/tier/fav_food/pref_channel chưa có trong Odoo -> A tạo trước khi import. Cần A chốt danh sách trường để viết khung module dominos_crm_extension. W3 chờ kết quả.
- [09/12] [A] CHUYỂN SANG ODOO EDUCATION theo đề mới (database `uit-crm-dominos-pizza.odoo.com`, Nhóm 03, hạn 13/12). Nhánh `yenlinh/odoo-edu`: chuyển Odoo 17 Docker, module `dominos_*`, OCA helpdesk, tài liệu cũ vào `legacy/odoo17/`; docker-compose gốc chỉ còn WordPress; MCP chỉ còn `odoo-online`. Thêm: lộ trình mới `docs/LO_TRINH.md`, đề xuất tên cấu hình `docs/CAU_HINH_A1_A2.md`, dữ liệu import A4 `data/odoo-edu/` (100 liên hệ, 32 sản phẩm, 54 lead/cơ hội, 17 báo giá), script JSON-2 (`a4_finalize.py`, `check_a4_a9.py`, B7), Postman B5, hướng dẫn n8n B5 + B10 (2 nhân viên ảo dùng Gemini miễn phí), rule On webhook + plugin WordPress cho A8. Chưa chạy thử trên database: chờ A1, A2 xong và API key. Việc cần xác nhận: lộ trình mục 9.
- [09/12] [A] B7 làm trên model Studio "Phản hồi khách hàng" (`x_phan_hoi_khach_hang`) thay cho "Tương tác mạng xã hội"; script mới `integrations/b7_phan_hoi/sync_phan_hoi.py` đã chạy: 8 phản hồi, 2 khách mới, 3 cảnh báo. Lỗi: field Khách hàng tạo nhầm loại Char, cần thay bằng Many2one › Contact rồi chạy lại để bổ sung khách. Soạn `docs/A7_B9_AUTOMATION_RULES.md` (5 rule). **Chốt B10 làm trên Helpdesk** (không dùng field AI của model B7, ẩn 3 field đó). Kế tiếp: sửa field Khách hàng, rule R4, mẫu in A6b.
