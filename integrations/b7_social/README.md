> **Không dùng nữa:** B7 đã chuyển sang model "Phản hồi khách hàng", xem `integrations/b7_phan_hoi/`.

# B7 · Lịch sử tương tác mạng xã hội (A6a + B7)

**Bài toán (B7a):** khách Domino's nhắn tin, bình luận qua Facebook, Zalo, Instagram. Odoo chuẩn không lưu các tương tác này theo khách hàng, nên nhân viên không biết khách đã hỏi gì, và tin hỏi giá hay đặt hàng bị bỏ sót, không thành lead.
**Giải pháp:** model Studio "Tương tác mạng xã hội" lưu từng tin; script `sync_social.py` gọi JSON-2 để đọc file tin nhắn xuất từ các kênh, gắn đúng khách (khớp email hoặc SĐT, chưa có thì tạo), phân loại ý định, và tự tạo lead khi khách hỏi giá hoặc muốn đặt hàng.

## 1. Tạo model bằng Studio (A6a)
Studio › New Model (hoặc New App) tên **Tương tác mạng xã hội**, bật form và list view, thêm field:
| Nhãn | Loại | Tên kỹ thuật dự kiến |
|---|---|---|
| Tên (có sẵn) | Char | `x_name` |
| Mã tin | Char | `x_studio_ma_tin` |
| Kênh | Char | `x_studio_kenh` |
| Nội dung | Text | `x_studio_noi_dung` |
| Thời gian | Datetime | `x_studio_thoi_gian` |
| Ý định | Char | `x_studio_y_dinh` |
| Khách hàng | Many2one › Contact (`res.partner`) | `x_studio_khach_hang` |
| Cơ hội | Many2one › Lead/Opportunity (`crm.lead`) | `x_studio_co_hoi` |
Đủ yêu cầu A6a: 7 field tự tạo (≥ 5), có Many2one tới Liên hệ và Lead, có form và list.

Studio có thể đặt tên kỹ thuật khác (đặc biệt với nhãn có dấu). Bật Developer mode, xem tên thật ở Settings › Technical › Models, rồi sửa `config.json` cho khớp.

## 2. Chạy script (B7b)
```powershell
python integrations/b7_social/sync_social.py --dry-run
python integrations/b7_social/sync_social.py
```
- Đọc `tuong_tac_mau.csv` (tin mẫu, email `*.example.com`; có thể thay bằng file khác qua `--file`).
- **Trigger:** người phụ trách chạy script sau khi xuất tin nhắn từ các kênh (có thể đặt lịch chạy mỗi giờ bằng Task Scheduler).
- **Điều kiện:** bỏ qua tin đã có (trùng Mã tin); tạo lead chỉ khi ý định là "Hỏi giá" hoặc "Đặt hàng" và khách chưa có lead/cơ hội nào đang mở.
- **Hành động:** tạo hoặc tìm `res.partner`; tạo `crm.lead` (Source = tên kênh, team trong `config.json`); tạo bản ghi tương tác gắn khách và lead.
- Chạy lại nhiều lần không tạo trùng.

## 3. Minh chứng (B7c)
Chụp: model trong Studio (field), file CSV, kết quả chạy script, list view có bản ghi, một khách có tương tác và lead tạo tự động. Ghi tên model, tên script, tên bản ghi trong báo cáo; mã nguồn đưa vào phụ lục (không có API key trong mã).
