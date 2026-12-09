# Đề xuất cấu hình A1, A2 (C làm trên database, A duyệt)
Database: `https://uit-crm-dominos-pizza.odoo.com`. Dữ liệu import trong `data/odoo-edu/` dùng **đúng các tên bên dưới**; đổi tên nào thì sửa luôn trong `scripts/make_edu_dataset.py` rồi sinh lại file.

## A1 · Công ty và người dùng
| Mục | Giá trị đề xuất |
|---|---|
| Tên công ty | Domino's Pizza Việt Nam (case giả định) |
| Tiền tệ | VND |
| Địa chỉ | 123 Nguyễn Văn Linh, Quận 7, TP. Hồ Chí Minh (giả định) |
| Logo | logo trong `domino-demo/assets/images/` hoặc ảnh tự vẽ, ghi rõ dùng cho mục đích học tập |
| Document Layout | mẫu khác mặc định (ví dụ Bold hoặc Striped), màu chính đỏ `#E31837`, màu phụ xanh `#006491` |

| Phòng ban | Nhân viên (gắn user) |
|---|---|
| Kinh doanh | Hà Yến Linh |
| Marketing | Trần Hoàng Ngọc Lan |
| Chăm sóc khách hàng | Phạm Phương Ái Linh |

| User | Quyền Sales cuối cùng | Ghi chú |
|---|---|---|
| Hà Yến Linh | Administrator | người tạo database |
| Trần Hoàng Ngọc Lan | User: All Documents (trưởng nhóm) | cần All Documents để import lead của cả nhóm |
| Phạm Phương Ái Linh | User: Own Documents Only (nhân viên) | Cấu hình CRM (team, giai đoạn) cần quyền Sales Administrator: để Administrator khi làm A2, **hạ về Own Documents Only sau khi xong cấu hình**, trước 12/12 |
Mỗi người tự vào My Preferences: avatar, Timezone `Asia/Ho_Chi_Minh`, Email Signature; ít nhất 1 người chọn Tiếng Việt.

## A2 · Sales team và pipeline
| Sales team | Trưởng nhóm | Thành viên | Invoicing Target / tháng | Email alias |
|---|---|---|---|---|
| Đơn tiệc B2B | Hà Yến Linh | Ngọc Lan, Ái Linh | 50.000.000 | `dattiec@<alias domain>` |
| Online (Website/App) | Trần Hoàng Ngọc Lan | Yến Linh, Ái Linh | 30.000.000 | `online@<alias domain>` |
Alias domain xem ở Settings › General Settings › Alias Domain.

| Thứ tự | Giai đoạn | Ghi chú |
|---|---|---|
| 1 | Mới | |
| 2 | Đã liên hệ | tên mới |
| 3 | Đã báo giá | tên mới |
| 4 | Thương lượng | tên mới |
| 5 | Thắng | đánh dấu Is Won Stage |

- **Tag (≥5):** Tiệc công ty, Sinh nhật, Hội nghị, Khách quen, Đơn lớn, Upsell (C5 phần cá nhân cần tag Upsell).
- **Nguồn (Source):** Website WordPress (A8 so khớp đúng tên này), Facebook, Hotline, Giới thiệu, Email, Zalo.
- **Lý do thất bại (≥4 mới):** Giá cao, Trùng lịch, Chọn đối thủ, Không giao kịp giờ, Không phản hồi, Hủy sự kiện.
- **Settings:** CRM › Leads bật; Sales › Discounts bật.

## Helpdesk (dùng cho C6 và B10)
| Team | Dùng cho |
|---|---|
| Customer Care (team có sẵn) | ticket cá nhân C6 của từng người |
| CSKH | ticket phản hồi khách hàng chạy qua AI agent B10; đặt email alias `cskh@<alias domain>` |
