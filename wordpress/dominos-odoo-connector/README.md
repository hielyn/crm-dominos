# Plugin Dominos Odoo Connector (A8)
`docker compose up -d` gắn sẵn thư mục này vào `wp-content/plugins/`. Vào WP Admin › Plugins › kích hoạt **Dominos Odoo Connector**.

## Cấu hình (.env, không commit)
| Biến | Giá trị |
|---|---|
| `DOMINOS_ODOO_URL` | `https://uit-crm-dominos-pizza.odoo.com` |
| `DOMINOS_ODOO_API_KEY` | API key của user Odoo dùng cho tích hợp (cần quyền Sales, Contacts) |
| `DOMINOS_ODOO_LEAD_WEBHOOK_URL` | URL rule On webhook, xem [integrations/odoo-rules](../../integrations/odoo-rules/README.md) |
| `DOMINOS_ODOO_ORDER_TEAM` | `Online (Website/App)` |
Sửa `.env` xong chạy `docker compose up -d` để container WordPress nhận biến mới.

## A8a · Form Đặt tiệc → lead
Khi CF7 gửi mail thành công, plugin POST dữ liệu form tới rule On webhook. Rule tìm hoặc tạo khách theo email rồi tạo lead (Source = Website WordPress, team Đơn tiệc B2B). Bảng map trường: [integrations/odoo-rules/README.md](../../integrations/odoo-rules/README.md).

## A8b · Đơn WooCommerce → đơn bán
Khi đơn sang **Đang xử lý** (COD) hoặc **Hoàn thành**, plugin gọi JSON-2:
1. Đã có `sale.order` với Customer Reference `WC-<số đơn>` thì dừng (không tạo trùng).
2. Mỗi dòng: SKU của sản phẩm Woo = Internal Reference trên Odoo (`SP001`...). Thiếu SKU nào thì không tạo đơn, ghi chú lỗi vào đơn Woo.
3. Khách: khớp email (`=ilike`), chưa có thì tạo → không trùng liên hệ (A8c).
4. Tạo đơn bán: team `DOMINOS_ODOO_ORDER_TEAM`, Source Website WordPress, giá theo giá thực trả trên Woo, rồi xác nhận đơn.
5. Lưu số đơn Odoo vào đơn Woo (hiện ở trang chi tiết đơn) và thêm ghi chú.
Gửi lại bằng tay: trang đơn Woo › Order actions › **Gửi lại sang Odoo**. Nhật ký: WooCommerce › Status › Logs › nguồn `dominos-odoo`.

| WooCommerce | Odoo `sale.order` |
|---|---|
| số đơn | `client_order_ref` = `WC-<số đơn>` |
| billing_email | tìm/tạo `partner_id` |
| billing_last_name + first_name, phone, address_1 | `res.partner` name, phone, street (khi tạo mới) |
| SKU từng dòng | `order_line.product_id` theo `default_code` |
| số lượng, tổng dòng | `product_uom_qty`, `price_unit` = tổng dòng / số lượng |
| ghi chú đơn | `note` |
| (cấu hình) | `team_id`, `source_id` |

## Kiểm tra (A8)
- Sản phẩm Woo phải có SKU trùng Internal Reference trên Odoo (theme seed sẵn SP001...; kiểm tra lại trong Products).
- Đặt thử 1 đơn **≥ 2 sản phẩm** bằng email đã có trên Odoo và 1 đơn bằng email mới; chụp đơn Woo, ghi chú Odoo trên đơn Woo, đơn bán trên Odoo (Customer Reference), liên hệ không bị trùng.
- Gửi form Đặt tiệc 2 lần cùng email: 2 lead, 1 liên hệ.
