# Dữ liệu import A4 (Odoo Education)
Sinh bằng `python scripts/make_edu_dataset.py` từ dữ liệu gốc trong `data/`. Sửa dữ liệu thì sửa script rồi sinh lại, không sửa tay file CSV.
**Chỉ dùng cho phần nhóm.** Phần cá nhân C1-C8 phải tạo tay trên giao diện.

## Trước khi import (C làm A2 xong)
Phải có sẵn, đúng tên như [docs/CAU_HINH_A1_A2.md](../../docs/CAU_HINH_A1_A2.md): 2 sales team, 5 giai đoạn, tag, nguồn (Source), lý do thất bại; 3 user có tên đúng `Hà Yến Linh`, `Trần Hoàng Ngọc Lan`, `Phạm Phương Ái Linh` (cột `user_id` khớp theo tên); CRM đã bật Leads, Sales đã bật Discounts. Người import (Lan) có quyền Sales All Documents.

## Thứ tự import (mỗi file: menu danh sách › biểu tượng bánh răng › Import records)
| Bước | File | Màn hình | Ghi chú |
|---|---|---|---|
| 1 | `1_product_categories.csv` | Inventory/Sales › Configuration › Product Categories | 6 nhóm |
| 2 | `2_products.csv` | Sales › Products | 32 sản phẩm, Internal Reference SP001-SP032 (WooCommerce dùng làm SKU) |
| 3 | `3_companies.csv` | Contacts | 20 công ty |
| 4 | `4_contacts.csv` | Contacts | 20 người liên hệ của công ty + 60 khách lẻ |
| 5 | `5_leads.csv` | CRM › Leads (danh sách) | 42 cơ hội + 12 lead; 2 team; ngày chốt 09/2026 - 02/2027 |
| 6 | `6_quotations.csv` | Sales › Quotations | 17 báo giá gắn cơ hội (`opportunity_id`) |
Cột `id` là External ID: import lại không tạo bản ghi trùng. Nếu Odoo báo không khớp tên (team, giai đoạn, tag, user), sửa cấu hình trên Odoo cho đúng tên rồi import lại.

## Sau khi import
1. Đặt `ODOO_URL`, `ODOO_API_KEY` (key của người chạy) trong `.env`, rồi:
   ```powershell
   python scripts/a4_finalize.py --dry-run
   python scripts/a4_finalize.py
   ```
   Script xác nhận 12 báo giá và đánh dấu Won 12 cơ hội tương ứng, đánh dấu Lost 7 cơ hội có lý do, lên lịch activity Call cho cơ hội mở chưa có activity.
2. **Convert tay ≥ 6 lead** (CRM › Leads, mở lead › Convert to Opportunity). Sau khi convert, lên lịch 1 activity cho cơ hội mới.
3. Kiểm tra: `python scripts/check_a4_a9.py` (chỉ đọc). Chạy lại tối 12/12.

## Đáp ứng đề
| Mục | Số lượng sau khi làm đủ 3 bước | Yêu cầu |
|---|---|---|
| A4a | 100 liên hệ `*.example.com`, 20 công ty có người liên hệ | ≥ 30, ≥ 10 |
| A4b | 32 sản phẩm, 6 nhóm, có giá và Internal Reference | ≥ 15, ≥ 3 nhóm |
| A4c | 54 lead/cơ hội, 2 team, Expected Closing 6 tháng, ≥ 6 lead convert | ≥ 50, ≥ 2, ≥ 3 tháng, ≥ 5 |
| A4d | 17 báo giá, 12 xác nhận | ≥ 15, ≥ 8 |
| A4e | 12 Won, 7 Lost có lý do | ≥ 10, ≥ 5 |
| A9c | cơ hội mở có doanh thu > 0, ngày chốt từ 15/12/2026, Salesperson, team | mọi cơ hội mở |
| A9d | mỗi Won có 1 đơn xác nhận tạo từ chính cơ hội đó | mọi Won |
