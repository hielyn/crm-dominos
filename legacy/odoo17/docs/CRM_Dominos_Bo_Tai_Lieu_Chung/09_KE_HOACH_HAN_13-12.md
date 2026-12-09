# Kế hoạch đến hạn nộp 13/12/2026 (cập nhật 03/12)
Thay thế mọi lịch cũ (16/11, 23/11, 7/12) trong GUIDELINE_V2, HE_THONG_VA_QUY_TRINH_V2, KE_HOACH_A, GIAO_VIEC_B_C. Còn 10 ngày (3/12 đến 13/12, 13/12 là Chủ nhật). Mục `[?]` nhóm chốt.

## Mốc chung
| Ngày | Mốc |
|---|---|
| 3-4/12 | A xong backup v2 và gửi B, C; C chốt bảng loyalty có số, thông tin pháp nhân giả định, số nhóm XX; B và C restore, đổi tài khoản chính |
| 5-7/12 | Làm phần lõi: A (WordPress/Woo + tích hợp, module), B (RFM, import, QT-P3), C (BPMN QT-T, QT-P2) |
| 8-9/12 | Chạy quy trình trên Odoo riêng + ảnh chụp "thực hiện" |
| 10/12 | **Chốt tính năng** (không thêm tính năng mới sau mốc này) |
| 10-11/12 | Video cá nhân (A4.4), API doc (A4.7), báo cáo A4.5, A4.6 |
| 11/12 (tối) | Mọi người nộp đủ file cho C |
| 12/12 | C ghép PDF; A đóng gói zip, push repo, thử clone sạch; rà soát chéo; đệm sự cố |
| **13/12** | **Nộp (nên nộp sớm trong ngày)** |

## A (Yến Linh)
| Ngày | Việc |
|---|---|
| 3/12 | Xác nhận Loyalty đã cài và tạo thử chương trình; bổ sung user BQL và hồ sơ nhân viên của Ái Linh nếu thiếu; **backup v2** (kiểm thử restore) và gửi B, C |
| 4/12 | Cài WordPress qua `http://100.95.96.10:8081` (không qua localhost), cài WooCommerce, 10-15 sản phẩm Domino's, Contact Form 7 cho form đơn tiệc |
| 5-6/12 | Tạo API key trong Odoo, gọi thử một lệnh đọc; tích hợp JSON-RPC: form thành `crm.lead`, đơn Woo thành `sale.order`; plugin giỏ bỏ (nếu kịp) |
| 6-8/12 | Module `dominos_crm_extension` (trường `x_dom_*` còn lại, ADT/EDT, SLA ticket, WOW voucher, hạng và voucher sinh nhật theo bảng loyalty của C); layout báo giá/hóa đơn + thông tin công ty (cần pháp nhân giả định của C) |
| 8-9/12 | QT-P1: BPMN, mô tả, thực hiện có ảnh, API doc (`sale.order`) |
| 10-11/12 | Video cá nhân; "Tìm hiểu API - Nhóm XX" (A4.7); Camunda mức 2 nếu còn thời gian |
| 12/12 | Zip module (A4.9.1), push repo (docker-compose, README, file 07), thử clone sạch |

## B (Lan)
| Ngày | Việc |
|---|---|
| 3-4/12 | Sửa dataset (README, hạng, giỏ bỏ AB001-003 và AB006, ánh xạ `ket_qua` lead); restore backup, đổi tài khoản chính, đặt `web.base.url` về localhost |
| 5-6/12 | Cài `dominos_report`, đặt `as_of_date = 2026-11-08`, chạy cron, kiểm tra khớp 60/60; import dataset (3a rồi 3b), báo A lỗi nếu có |
| 6-9/12 | QT-P3: BPMN (mẫu của C), mô tả, thực hiện có ảnh, API doc (`search_read`/`read_group`) |
| 7-10/12 | CLV + ABC (A4.5, trên Sheets); báo cáo A4.6 (CRM, Sales; nhóm theo đội ngũ kinh doanh, tháng); thử script Looker, không chạy được thì CSV |
| 10-11/12 | Video cá nhân; Phần 6, 7, A4.5, A4.6 gửi C |

## C (Ái Linh)
| Ngày | Việc |
|---|---|
| **trước 4/12** | **Chốt bảng loyalty có số** (9 tham số), thông tin pháp nhân giả định (tên, địa chỉ, mã số thuế giả định, ghi rõ giả định), số nhóm XX; gửi A |
| 3-4/12 | Đổi tên file BPMN mẫu (bỏ dấu cách thừa); restore backup, đổi tài khoản chính |
| 4-8/12 | BPMN QT-T (2 tác nhân) và QT-P2: `.bpmn`, `.png`, mô tả chi tiết, bảng Activity; review BPMN của A, B trước 8/12 |
| 6-9/12 | Cấu hình Loyalty theo bảng, chạy QT-P2 có ảnh, API doc (`loyalty.card`), video |
| 9-11/12 | A4.1, A4.10, A4.11, danh sách thành viên (trách nhiệm + mức tham gia), cập nhật mục 5.4 theo rubric, dọn ghi chú nội bộ, kiểm chứng trích dẫn |
| 12/12 | Ghép PDF, thư mục `Cá nhân`, `Nhóm XX - Đồ án CRM.zip` |

## Phụ thuộc chéo
| Từ | Cho | Gì | Hạn |
|---|---|---|---|
| A | B, C | Backup v2 | 3-4/12 |
| C | A | Bảng loyalty có số; pháp nhân giả định | 4/12 |
| C | A, B | Mẫu BPMN + quy ước | 4/12 |
| A | B | Chốt `x_dom_*` còn lại | 5/12 |
| B | C | Phần 6, 7, A4.5, A4.6 | 11/12 |
| Cả nhóm | C | Ảnh, docx, video, API doc | 11/12 tối |
| A | cả nhóm | Zip module, push repo, thử clone sạch | 12/12 |

## Cắt khi thiếu thời gian (từ dưới lên)
1. Camunda mức 2, 2. QT-P5 và QT-P4, QT-P6 (tùy chọn), 3. plugin giỏ bỏ và nhánh bỏ giỏ hàng, 4. Looker ở mức tối thiểu (hoặc CSV).
Không cắt: cấu hình A4.2, dữ liệu demo, 3 quy trình cá nhân bắt buộc (P1, P2, P3) + QT-T đủ 5 thứ, video, 2 module A4.9, A4.5, A4.6, A4.7, A4.8 ở mức lead form + nhận đơn Woo.
