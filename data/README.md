# Bộ dữ liệu CRM Domino's Pizza (Odoo 17.0 — Phiên bản v2)

## 1. Cấu trúc thư mục `data/`

### Nhóm 1: Dữ liệu gốc chuẩn hóa (nguồn tham chiếu)
* `customers.csv`: 60 khách hàng cá nhân đã bổ sung đầy đủ hạng thành viên (`hang`: Kim Cương = 8, Vàng = 15, Bạc = 37) và điểm tích lũy (`diem`, quy đổi 1 điểm = 10.000 VNĐ). *Lưu ý: Cột `nhom_mo_phong_de_kiem_tra_RFM` chỉ dùng để đối chiếu kiểm thử, không import lên Odoo.*
* `orders.csv` & `order_lines.csv`: 260 đơn hàng (gồm 248 đơn gốc + 12 đơn kênh sàn `DH0249`–`DH0260`) và chi tiết dòng món ăn tương ứng.
* `abandoned_carts.csv`: Danh sách giỏ hàng bỏ quên, đã chuẩn hóa 4 mã giỏ bỏ vãng lai (`AB001`, `AB002`, `AB003`, `AB006`) với trạng thái `da_quay_lai_mua = Không`.
* `products.csv`, `leads_b2b.csv`, `email_stats.csv`, `tickets.csv`: Danh mục sản phẩm, khách hàng tiềm năng B2B, thống kê email marketing và phiếu hỗ trợ.

### Nhóm 2: Tệp định dạng Import trực tiếp lên Odoo 17.0
1. `0_product_categories.csv`: Nhóm danh mục sản phẩm.
2. `1_products.csv`: Danh mục sản phẩm chuẩn định dạng `product.template`.
3. `2_partners_v2.csv` *(thay thế `2_partners.csv`)*: 62 liên hệ (`res.partner`), gồm 60 khách hàng cá nhân và 2 tài khoản khách vãng lai sàn (`KH061 - Khách Grab`, `KH062 - Khách Shopee`), kèm 4 trường tùy chỉnh (`x_dom_birthday`, `x_dom_tier`, `x_dom_fav_food`, `x_dom_pref_channel`).
4. `3a_sale_orders_TEST5.csv`: 5 đơn hàng mẫu kiểm thử luồng import.
5. `3b_sale_orders_REST.csv`: 243 đơn hàng còn lại của đợt dữ liệu v1.
6. `3c_sale_orders_SAN.csv`: 12 đơn hàng bổ sung kênh sàn (`DH0249`–`DH0260`), nâng tổng số đơn đã xác nhận trên Odoo lên **260 đơn** (tổng doanh thu **106.681.300 VNĐ**).

## 2. Lưu ý khi chạy Cron tính điểm RFM (`dominos_report`)
* Tất cả 260 đơn hàng cần được xác nhận sang trạng thái `Đơn bán hàng` (`sale`) trước khi chạy tác vụ `Dominos: Tính RFM và gán phân khúc khách hàng`.
* Tham số hệ thống `dominos_report.as_of_date`: đặt `2026-11-08` để đối chiếu nhãn phân khúc 5 nhóm của đợt v1, hoặc đặt `2026-12-08` để bao phủ toàn bộ 260 đơn tính đến đợt v2.