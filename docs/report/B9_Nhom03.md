# Nội dung B9 cho báo cáo (C - Phạm Phương Ái Linh)

Nguồn thiết kế: `docs/A7_B9_AUTOMATION_RULES.md`. Rule do Hà Yến Linh tạo trên database (A7). Cấu hình trong bảng dưới được đối chiếu trực tiếp với database ngày 11/12/2026. Mã pain point P1–P4 lấy từ B1, mục 1.3.

Khi ghép vào docx, đánh lại số bảng và số hình theo thứ tự chung của báo cáo.

## B9. Automation Rules

### 9.1. Năm rule trên Lead/Cơ hội

Cả 5 rule chạy trên model Lead/Cơ hội (`crm.lead`), không dùng Execute Code. Mọi điều kiện đều có thêm "Tên không chứa `2452`", để rule nhóm không chạy vào bản ghi phần cá nhân C1–C8 (tên kết thúc bằng MSSV).

**Bảng [B9-1]. Năm automation rule của nhóm**

| # | Tên rule | Trigger | Điều kiện (domain) | Hành động | Pain point |
|---|---|---|---|---|---|
| R1 | Phân công gọi lead đặt tiệc mới | Khi tạo (On creation) | Loại = Lead; Bộ phận sales = Đơn tiệc B2B; Tên không chứa `2452` | (1) Tạo hoạt động Gọi "Gọi xác nhận yêu cầu đặt tiệc", hạn trong ngày, giao cho Chuyên viên sales<br>(2) Thêm người theo dõi: Hà Yến Linh (trưởng nhóm Đơn tiệc B2B) | P1 |
| R2 | Nhắc theo dõi báo giá đã gửi | Giai đoạn được đặt thành "Đã báo giá" (Stage is set to) | Loại = Cơ hội; Doanh thu dự kiến > 0; Tên không chứa `2452` | Tạo hoạt động Gọi "Gọi hỏi phản hồi báo giá", hạn 2 ngày, giao cho Chuyên viên sales | P2 |
| R3 | Ưu tiên đơn tiệc giá trị lớn | Thẻ được thêm "Đơn lớn" (Tag is added) | Doanh thu dự kiến ≥ 10.000.000; Tên không chứa `2452` | Cập nhật bản ghi: Mức độ ưu tiên = 3 sao (Very High) | P3 |
| R4 | Nhắc chốt cơ hội sắp đến ngày tiệc | Dựa trên trường ngày: Ngày đóng dự kiến, 7 ngày trước | Loại = Cơ hội; Giai đoạn ≠ Thắng; Doanh thu dự kiến > 0; Tên không chứa `2452` | Tạo hoạt động Việc cần làm "Chốt cơ hội trước ngày tiệc", hạn 3 ngày, giao cho Chuyên viên sales | P2 |
| R5 | Cảm ơn và hẹn chăm sóc khách sau khi chốt tiệc | Giai đoạn được đặt thành "Thắng" | Loại = Cơ hội; Có khách hàng; Email khách hàng có giá trị; Tên không chứa `2452` | (1) Gửi email theo mẫu "Email xác nhận đặt tiệc" (tiêu đề "Domino's cảm ơn quý khách đã đặt tiệc") tới khách<br>(2) Tạo hoạt động Gọi "Gọi hỏi thăm sau tiệc", hạn 3 ngày, giao cho Chuyên viên sales | P4 |

Đáp ứng yêu cầu của đề:
- **4 loại trigger:** Khi tạo (R1), Giai đoạn được đặt thành (R2, R5), Thẻ được thêm (R3), Dựa trên trường ngày (R4). R4 là rule theo thời gian, R2 và R5 là rule Stage is set to.
- **4 loại hành động:** Tạo hoạt động, Thêm người theo dõi, Cập nhật bản ghi, Gửi email.
- **Rule nhiều hành động:** R1 và R5, mỗi rule có 2 hành động.
- **Domain:** rule nào cũng có. Tên rule không kết thúc bằng MSSV.

Hai rule tích hợp không thuộc 5 rule này: rule On webhook nhận form WordPress (A8, có Execute Code) và rule gửi webhook sang n8n khi cơ hội Thắng (B5).

### 9.2. Kiểm thử: mỗi rule 1 lần thỏa và 1 lần không thỏa điều kiện

Thời gian theo giờ Việt Nam, user Phạm Phương Ái Linh (trừ R4, rule theo lịch chạy bằng cron của hệ thống). Hai bản ghi có đuôi `- B9` được tạo riêng để thử các trường hợp không thỏa; chụp xong đã đánh Mất kèm lý do và ghi chú "Bản ghi thử rule B9", để không ảnh hưởng A9.

**Bảng [B9-2]. Kết quả kiểm thử 5 rule**

| Rule | Trường hợp | Bản ghi | Thao tác | Kết quả |
|---|---|---|---|---|
| R1 | Thỏa | Lead "Đặt tiệc 30 suất - Công ty TNHH Thương mại Hải Đăng" | Khách gửi form Đặt tiệc trên WordPress (10/12, 15:53), lead tạo trong team Đơn tiệc B2B | Có hoạt động Gọi "Gọi xác nhận yêu cầu đặt tiệc"; Hà Yến Linh là người theo dõi |
| R1 | Không thỏa (sai sales team) | Lead "Đặt pizza văn phòng - B9" | Tạo lead tay (10/12, 23:49) với Bộ phận sales = Online (Website/App) | Không có hoạt động; người theo dõi chỉ có người tạo |
| R2 | Thỏa | Cơ hội "Đặt tiệc 60 suất - Công ty CP Xây dựng Phú Gia" | Doanh thu dự kiến 7.560.000, chuyển sang Đã báo giá (10/12, 20:45) | Có hoạt động Gọi "Gọi hỏi phản hồi báo giá", hạn 2 ngày (hoàn tất ở T07 của B2) |
| R2 | Không thỏa (doanh thu = 0) | Cơ hội "Tiệc thử rule - B9" | Doanh thu dự kiến 0, chuyển sang Đã báo giá (10/12, 23:54) | Không có hoạt động |
| R3 | Không thỏa (doanh thu < 10 triệu) | Cơ hội "Tiệc thử rule - B9" | Doanh thu dự kiến 3.000.000, thêm thẻ Đơn lớn (10/12, 23:55) | Mức độ ưu tiên giữ 0 sao |
| R3 | Thỏa | Cơ hội "Tiệc thử rule - B9" | Bỏ thẻ, sửa doanh thu thành 15.000.000, thêm lại thẻ Đơn lớn (11/12, 00:00) | Mức độ ưu tiên thành 3 sao |
| R4 | Thỏa | Cơ hội "Họp mặt cuối năm 79 suất - Trường THPT Lê Quý Đôn" | Giai đoạn Đã báo giá, doanh thu 10.374.000, ngày đóng 17/12/2026 | Lần cron 10/12 tạo hoạt động "Chốt cơ hội trước ngày tiệc", hạn 13/12 (cơ hội "Team building 67 suất - Ngân hàng Chi nhánh Bến Thành" cũng được tạo) |
| R4 | Không thỏa (đã Thắng) | Cơ hội "Đặt tiệc họp nhóm bạn - Đặng Khánh Thảo" | Giai đoạn Thắng, doanh thu 886.000, ngày đóng 02/12/2026 (đã qua mốc 7 ngày trước) | Không có hoạt động "Chốt cơ hội trước ngày tiệc" |
| R5 | Thỏa | Cơ hội "Đặt tiệc 60 suất - Công ty CP Xây dựng Phú Gia" | Có khách và email, Đánh dấu thắng (10/12, 20:52) | Chatter có email "Domino's cảm ơn quý khách đã đặt tiệc"; có hoạt động Gọi "Gọi hỏi thăm sau tiệc", hạn 3 ngày |
| R5 | Không thỏa (không có khách) | Cơ hội "Tiệc thử rule - B9" | Không có khách hàng, Đánh dấu thắng (11/12, 00:01) | Không có email, không có hoạt động; sau đó chuyển về Thương lượng và đánh Mất (Hủy sự kiện) |

Ghi chú:
- R4 cũng không chạy trên cơ hội "Đặt tiệc 30 suất - Công ty TNHH Thương mại Hải Đăng" vì ngày đóng là 15/01/2027, chưa tới mốc 7 ngày trước. Rule sẽ tạo hoạt động ở lần cron từ ngày 08/01/2027.
- R3 chỉ chạy lúc thẻ được thêm. Sửa doanh thu khi thẻ đã có sẵn không làm rule chạy lại, nên ở lần thử thỏa phải bỏ thẻ rồi thêm lại.
- R5 gửi email tới địa chỉ `*.example.com` của dataset, nên thư không tới hộp thư thật; minh chứng là bản ghi email trong chatter.

Ảnh lưu trong `docs/screenshots/B9_Nhom03/` và trên thư mục Drive "Hình" của nhóm. Hình 9.4 dùng lại ảnh của T06 (B2) vì cùng một lần chạy rule R2.

![Hình 9.1](../screenshots/B9_Nhom03/H9-01_R1_thoa_hoat_dong_goi_Hai_Dang.jpg)
**Hình 9.1.** R1 thỏa: lead Hải Đăng tạo từ form có hoạt động Gọi "Gọi xác nhận yêu cầu đặt tiệc"

![Hình 9.2](../screenshots/B9_Nhom03/H9-02_R1_thoa_nguoi_theo_doi_Hai_Dang.jpg)
**Hình 9.2.** R1 thỏa: Hà Yến Linh trong danh sách người theo dõi của lead Hải Đăng

![Hình 9.3](../screenshots/B9_Nhom03/H9-03_R1_khong_thoa_Dat_pizza_van_phong_B9.jpg)
**Hình 9.3.** R1 không thỏa: lead "Đặt pizza văn phòng - B9" thuộc team Online, không có hoạt động, 1 người theo dõi

![Hình 9.4](../screenshots/B9_Nhom03/H9-04_R2_thoa_Phu_Gia.jpg)
**Hình 9.4.** R2 thỏa: cơ hội Phú Gia (doanh thu 7.560.000) sang Đã báo giá, có hoạt động "Gọi hỏi phản hồi báo giá"

![Hình 9.5](../screenshots/B9_Nhom03/H9-05_R2_khong_thoa_Tiec_thu_rule_B9.jpg)
**Hình 9.5.** R2 không thỏa: "Tiệc thử rule - B9" doanh thu 0 sang Đã báo giá, không có hoạt động

![Hình 9.6](../screenshots/B9_Nhom03/H9-06_R3_khong_thoa_doanh_thu_3tr.jpg)
**Hình 9.6.** R3 không thỏa: doanh thu 3.000.000, thêm thẻ Đơn lớn, mức ưu tiên giữ 0 sao

![Hình 9.7](../screenshots/B9_Nhom03/H9-07_R3_thoa_doanh_thu_15tr.jpg)
**Hình 9.7.** R3 thỏa: doanh thu 15.000.000, thêm lại thẻ Đơn lớn, mức ưu tiên 3 sao

![Hình 9.8](../screenshots/B9_Nhom03/H9-08_R4_thoa_Le_Quy_Don.jpg)
**Hình 9.8.** R4 thỏa: cơ hội Lê Quý Đôn (ngày đóng 17/12) có hoạt động "Chốt cơ hội trước ngày tiệc"

[CHƯA CÓ ẢNH: Ái Linh tự chụp cơ hội Đặng Khánh Thảo (thấy URL và tên user), lưu tên `H9-09_R4_khong_thoa_Dang_Khanh_Thao.jpg`]
**Hình 9.9.** R4 không thỏa: cơ hội "Đặt tiệc họp nhóm bạn - Đặng Khánh Thảo" đã Thắng, không có hoạt động "Chốt cơ hội trước ngày tiệc"

![Hình 9.10](../screenshots/B9_Nhom03/H9-10_R5_thoa_Phu_Gia.jpg)
**Hình 9.10.** R5 thỏa: cơ hội Phú Gia Thắng, chatter có email cảm ơn và hoạt động "Gọi hỏi thăm sau tiệc"

![Hình 9.11](../screenshots/B9_Nhom03/H9-11_R5_khong_thoa_Tiec_thu_rule_B9.jpg)
**Hình 9.11.** R5 không thỏa: "Tiệc thử rule - B9" không có khách, Thắng nhưng không có email, không có hoạt động
