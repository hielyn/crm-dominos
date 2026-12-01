# Bộ Dữ Liệu Dự Án CRM Domino's Pizza (Odoo Community 17.0)

Tài liệu mô tả cấu trúc, nguồn gốc, thứ tự import và quy tắc ánh xạ dữ liệu trong thư mục `data/` phục vụ hệ thống CRM Domino's Pizza (mốc thời gian dữ liệu: **03/05/2026 – 08/11/2026**).

---

## 1. Phân loại bộ tệp trong `data/`

Thư mục `data/` gồm **12 tệp CSV** chia thành 2 nhóm rõ ràng:

### 1.1. Bộ tệp chuẩn hóa để import trực tiếp vào Odoo (5 tệp: `0_` đến `3b_`)
Đây là bộ tệp đã được chuyển đổi định dạng cột (`id`, `partner_id/id`, `categ_id/id`, `order_line/...`) và đánh số thứ tự để nạp trực tiếp vào Odoo mà không gây lỗi khóa ngoại:

| Thứ tự | Tên tệp | Số dòng dữ liệu | Đối tượng Odoo | Danh sách cột | Ghi chú |
| :---: | :--- | :---: | :--- | :--- | :--- |
| **1** | `0_product_categories.csv` | 6 | `product.category` | `id`, `name` | 6 nhóm sản phẩm (`dom_cat_01` – `dom_cat_06`). |
| **2** | `1_products.csv` | 32 | `product.template` | `id`, `name`, `detailed_type`, `list_price`, `standard_price`, `default_code`, `categ_id/id` | Chuẩn hóa từ `products.csv` (`dom_sp001` – `dom_sp032`). |
| **3** | `2_partners.csv` | 60 | `res.partner` | `id`, `name`, `ref`, `phone`, `email`, `street`, `street2`, `city`, `country_id`, `customer_rank` | Chuẩn hóa từ `customers.csv` (`dom_kh001` – `dom_kh060`). |
| **4** | `3a_sale_orders_TEST5.csv` | 9 dòng (5 đơn) | `sale.order` + `sale.order.line` | `id`, `name`, `partner_id/id`, `date_order`, `state`, `order_line/product_id`, `order_line/name`, `order_line/product_uom_qty`, `order_line/price_unit` | 5 đơn hàng đầu tiên (`DH0001` – `DH0005`) dùng để kiểm thử luồng import trước. |
| **5** | `3b_sale_orders_REST.csv` | 597 dòng (243 đơn) | `sale.order` + `sale.order.line` | `id`, `name`, `partner_id/id`, `date_order`, `state`, `order_line/product_id`, `order_line/name`, `order_line/product_uom_qty`, `order_line/price_unit` | 243 đơn hàng còn lại (`DH0006` – `DH0248`), import sau khi `3a` thành công. |

> **Lưu ý thứ tự import bắt buộc:** Phải nạp theo đúng thứ tự `0_product_categories.csv` → `1_products.csv` → `2_partners.csv` → `3a_sale_orders_TEST5.csv` → `3b_sale_orders_REST.csv`.

---

### 1.2. Bộ tệp nguồn gốc & dữ liệu nghiệp vụ bổ sung (7 tệp)
Đây là các tệp dữ liệu thô ban đầu dùng để đối chiếu, phân tích KPI/BI hoặc nạp thông qua script/quy trình riêng (không import đè lên bộ `0_`–`3b_`):

| Tên tệp | Số dòng dữ liệu | Danh sách cột | Vai trò & Mục đích sử dụng |
| :--- | :---: | :--- | :--- |
| `customers.csv` | 60 | `ma_kh`, `ho_ten`, `sdt`, `email`, `ngay_sinh`, `dia_chi`, `so_thich_mon`, `kenh_chinh`, `ngay_dang_ky`, `persona`, `hang`, `diem`, `nhom_mo_phong_de_kiem_tra_RFM` | Dữ liệu gốc 60 khách hàng (tương đương `2_partners.csv` kèm các thuộc tính mở rộng `x_dom_*` và cột kiểm thử RFM). |
| `products.csv` | 32 | `ma_sp`, `ten_sp`, `nhom`, `gia_ban`, `chi_phi_nguyen_lieu` | Danh mục sản phẩm gốc (tương đương `1_products.csv`). |
| `orders.csv` | 248 | `ma_don`, `ma_kh`, `ngay_dat`, `kenh`, `cua_hang`, `tong_tien`, `edt_phut`, `adt_phut`, `giao_tre` | Bảng tổng hợp 248 đơn hàng gốc kèm thông số vận hành giao hàng (`edt_phut`, `adt_phut`, `giao_tre`). |
| `order_lines.csv` | 606 | `ma_don`, `ma_sp`, `ten_sp`, `so_luong`, `don_gia`, `thanh_tien` | Chi tiết 606 dòng sản phẩm của 248 đơn hàng (khi gộp với `orders.csv` tách thành `3a` (9 dòng) + `3b` (597 dòng)). |
| `leads_b2b.csv` | 16 | `ma_lead`, `cong_ty`, `nguoi_lien_he`, `email`, `sdt`, `nhu_cau`, `so_nguoi`, `gia_tri_du_kien`, `nguon`, `ngay_tao`, `ket_qua`, `ly_do_that_bai` | 16 cơ hội bán hàng doanh nghiệp B2B (tiệc công ty, team building, họp mặt, sinh nhật) nạp vào Odoo CRM (`crm.lead`). |
| `abandoned_carts.csv` | 12 | `ma_gio`, `ma_kh`, `email`, `ngay`, `so_mon`, `gia_tri_gio`, `da_gui_email_nhac`, `da_quay_lai_mua` | 12 phiên giỏ hàng bị bỏ quên trên website phục vụ kịch bản tự động nhắc giỏ bỏ. |
| `tickets.csv` | 18 | `ma_ticket`, `ma_kh`, `ma_don`, `loai`, `ngay_tao`, `gio_xu_ly`, `csat` | 18 phiếu khiếu nại/hỗ trợ sau bán hàng kèm thời gian xử lý và điểm hài lòng CSAT. |
| `email_stats.csv` | 8 | `ma_chien_dich`, `ten`, `loai`, `ngay_gui`, `so_gui`, `so_mo`, `so_click`, `so_dat_don` | Số liệu thống kê 8 chiến dịch Email Marketing từ tháng 06/2026 đến tháng 11/2026. |

---

## 2. Quy tắc làm sạch, kiểm thử và ánh xạ dữ liệu

### 2.1. Quy tắc cột kiểm thử RFM (`customers.csv`)
* Cột `nhom_mo_phong_de_kiem_tra_RFM` trong `customers.csv` là **nhãn đáp án chuẩn (ground truth)** dùng để đối chiếu độ chính xác khi chạy Scheduled Action (cron job) phân khúc RFM của module `dominos_report` (kỳ vọng khớp **60/60** khách hàng tại mốc `dominos_report.as_of_date = 2026-11-08`).
* **Tuyệt đối không import** cột này vào trường dữ liệu thật trên Odoo và không đưa vào báo cáo kinh doanh như dữ liệu phát sinh tự nhiên.
* Cột `hang` và `diem` trong `customers.csv` hiện để trống toàn bộ 60 dòng; chỉ cập nhật khi chốt bảng quy tắc quy đổi điểm loyalty và trường mở rộng `x_dom_*`.

### 2.2. Làm rõ 4 mã giỏ bỏ không có `ma_kh` (`abandoned_carts.csv`)
Trong 12 bản ghi của `abandoned_carts.csv`, có **4 mã giỏ bỏ để trống cột `ma_kh`**:
* `AB001` (`khach_vang_lai3@example.com`, ngày `2026-09-11`, giá trị `986,000đ`)
* `AB002` (`khach_vang_lai4@example.com`, ngày `2026-09-20`, giá trị `169,000đ`)
* `AB003` (`khach_vang_lai1@example.com`, ngày `2026-09-27`, giá trị `332,000đ`)
* `AB006` (`khach_vang_lai2@example.com`, ngày `2026-10-10`, giá trị `129,000đ`)

**Kết luận xác minh:** Đây là các phiên đặt hàng của **khách vãng lai (Guest Checkout)** chưa tạo tài khoản thành viên trong `customers.csv` (`KH001` – `KH060`), **không phải lỗi thiếu khóa ngoại**. Khi xử lý trên Odoo/tự động hóa email nhắc giỏ bỏ, định danh trực tiếp qua địa chỉ `email` của phiên giỏ hàng.

### 2.3. Quy tắc ánh xạ trạng thái Lead B2B (`leads_b2b.csv`) vào 5 giai đoạn Odoo CRM
16 bản ghi trong `leads_b2b.csv` được ánh xạ vào 5 giai đoạn chuẩn của pipeline B2B trên Odoo (`Mới`, `Đã liên hệ`, `Đã báo giá`, `Thương lượng`, `Thắng`) và trạng thái **Thua (Lost)** như sau:

| Giá trị `ket_qua` trong CSV | Số lượng | Mã Lead | Trạng thái / Giai đoạn ánh xạ trên Odoo CRM |
| :--- | :---: | :--- | :--- |
| `Thắng` | 7 | `LD001`, `LD002`, `LD006`, `LD007`, `LD013`, `LD014`, `LD015` | Giai đoạn **Thắng** (`Won`, xác suất 100%). |
| `Thua` | 5 | `LD004`, `LD005`, `LD008`, `LD011`, `LD016` | Đánh dấu **Thua (`active = False` / Lost)** kèm `lost_reason` tương ứng: `Hủy sự kiện` (3 lead: `LD004`, `LD005`, `LD016`), `Chọn đối thủ` (1 lead: `LD008`), `Giá cao` (1 lead: `LD011`). |
| `Đang xử lý` | 4 | `LD003`, `LD009`, `LD010`, `LD012` | Phân bổ vào các giai đoạn mở đang theo dõi trước chốt (**Mới**, **Đã liên hệ**, **Đã báo giá**, **Thương lượng**) tùy theo tiến độ tư vấn thực tế của từng cơ hội. |
