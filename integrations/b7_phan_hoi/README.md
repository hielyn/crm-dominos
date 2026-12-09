# B7 · Phản hồi khách hàng (A6a + B7)

**Bài toán (B7a):** phản hồi của khách Domino's (khen, góp ý, khiếu nại) đến từ nhiều kênh: form khảo sát, fanpage, hotline. Odoo chuẩn không có chỗ lưu phản hồi theo từng khách, nên nhân viên không thấy lịch sử phản hồi, và khiếu nại nặng không được ưu tiên gọi lại.
**Giải pháp:** model Studio **Phản hồi khách hàng** lưu từng phản hồi, gắn với khách và cơ hội. Script `sync_phan_hoi.py` gọi JSON-2 để nhập file phản hồi xuất từ các kênh, gắn đúng khách (khớp email hoặc SĐT, chưa có thì tạo), gắn cơ hội đang mở và ghi log note cảnh báo cho khiếu nại nặng. Phản hồi cần xử lý gấp thì nhân viên tạo ticket Helpdesk; AI agent ở B10 làm trên Helpdesk, không làm trên model này.

## 1. Model Studio (A6a) - đã làm
CRM › Phản hồi khách hàng: form (Trạng thái dạng statusbar, có chatter), list, menu dưới CRM.
| Nhãn | Loại | Ghi chú |
|---|---|---|
| Khách hàng | Many2one › Liên hệ | bắt buộc |
| Cơ hội | Many2one › Lead/Opportunity | |
| Ngày phản hồi | Date | |
| Loại phản hồi | Selection | Khen / Góp ý / Khiếu nại |
| Mức hài lòng | Selection | 1 đến 5 |
| Nội dung | Text | |
| Cảm xúc (AI) | Selection | **ẩn khỏi form và list**, không dùng (B10 làm trên Helpdesk) |
| Tóm tắt (AI) | Text | ẩn, không dùng |
| Gợi ý phản hồi (AI) | Text | ẩn, không dùng |
| Trạng thái | Selection | Mới / AI đã xử lý / Đã duyệt |
7 field tự tạo đang dùng (≥ 5), có Many2one tới Liên hệ và tới Lead/Opportunity, có form và list.
Trên database: model `x_phan_hoi_khach_hang`, "Ngày phản hồi" là Datetime (script tự đặt 09:00 giờ Việt Nam).

**Sửa field Khách hàng nếu nó là Char** (lần chạy đầu ngày 09/12 bị như vậy, ô Khách hàng chứa số id). Studio không đổi loại field được, nên thay bằng field mới:
1. Mở một bản ghi Phản hồi khách hàng › bật Studio › bấm field **Khách hàng** trên form: đổi Label thành `Khách hàng (cũ)`, bỏ tick Required, rồi bấm **Remove from view**. Sang view List, bỏ cột này.
2. Kéo field **Many2one** từ New Fields vào form, chọn model **Contact**; Label `Khách hàng`, tick Required. Thêm cột Khách hàng vào view List.
3. Chạy `--show-fields`: dòng Khách hàng phải là `many2one -> res.partner`.
4. Chạy script (không cần `--dry-run`): các phản hồi đã có nhưng chưa gắn khách được **bổ sung khách**, không tạo bản ghi trùng.
Field cũ để ẩn cũng được; muốn xóa: Developer mode › Settings › Technical › Fields, tìm `x_studio_khach_hang`, Delete.

## 2. Script JSON-2 (B7b)
Cần `ODOO_URL` và `ODOO_API_KEY` trong `.env` ở gốc repo (API key: avatar › My Preferences › Account Security › New API Key; không commit, không dán vào chat).
```powershell
python integrations/b7_phan_hoi/sync_phan_hoi.py --show-fields
python integrations/b7_phan_hoi/sync_phan_hoi.py --dry-run
python integrations/b7_phan_hoi/sync_phan_hoi.py
```
- `--show-fields` chỉ đọc: in tên kỹ thuật của model và từng field, các giá trị lựa chọn. Script tự dò field theo **nhãn** ở bảng trên, nên nhãn trong Studio phải đúng chữ (không phân biệt hoa thường). Sai nhãn thì script báo field nào thiếu và liệt kê các field đang có.
- Đọc `phan_hoi_mau.csv` (8 phản hồi, email `*.example.com`; có thể thay bằng file khác qua `--file`). Cột `loai`, `muc_hai_long` ghi đúng nhãn lựa chọn trong Studio.

**Trigger:** nhân viên CSKH chạy script sau khi xuất phản hồi từ các kênh ra CSV (có thể đặt lịch chạy mỗi giờ bằng Task Scheduler).
**Điều kiện:**
- Bỏ qua phản hồi đã có (trùng mã phản hồi, lưu ở field tên bản ghi `x_name`); chạy lại nhiều lần không tạo trùng. Phản hồi đã có mà chưa gắn khách thì chỉ bổ sung khách.
- Dừng ngay, không ghi gì, nếu Khách hàng hoặc Cơ hội không phải Many2one đúng model.
- Chỉ gắn Cơ hội khi khách đang có cơ hội mở (chưa Won, chưa Lost).
- Chỉ ghi log note cảnh báo khi Loại = Khiếu nại **và** Mức hài lòng ≤ 2.

**Hành động:**
1. Tìm `res.partner` theo email, rồi theo SĐT; chưa có thì tạo.
2. Tạo bản ghi Phản hồi khách hàng (Trạng thái = Mới) gắn khách, cơ hội.
3. Khiếu nại nặng: `message_post` log note "Khiếu nại nặng (mức hài lòng X/5): cần gọi lại khách trong 1 giờ." vào chatter của phản hồi.

Kết quả mong đợi với file mẫu: 8 phản hồi, 2 khách mới (Lê Thu Hà, Ngô Thanh Tâm), 3 cảnh báo (PH-1001, PH-1004, PH-1008). PH-1005 là khiếu nại nhưng mức 3 nên không cảnh báo: dùng làm ví dụ "không thỏa điều kiện".

## 3. Minh chứng (B7c)
Chụp (thấy URL database và tên user, che API key):
1. Studio: danh sách field của model, form, list.
2. File CSV và kết quả `--dry-run`, rồi kết quả chạy thật.
3. List Phản hồi khách hàng có 8 bản ghi.
4. PH-1001: chatter có log note cảnh báo, field Cơ hội đã gắn (nếu khách có cơ hội mở).
5. PH-1005: không có log note (không thỏa điều kiện).
6. Chạy lại lần 2: "bỏ qua 8 phản hồi đã có".

Trong báo cáo ghi tên model (lấy từ `--show-fields`), tên script, tên bản ghi; mã nguồn `sync_phan_hoi.py` và `../odoo_json2.py` vào phụ lục (không có API key trong mã).
