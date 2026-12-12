# Kịch bản video B11, đoạn 1: B1 và B2 (Phạm Phương Ái Linh, 24520967)

- Database quay: `https://uit-crm-domino-demo.odoo.com` (bản sao để demo, bản ghi tạo ra không ảnh hưởng database chính `uit-crm-dominos`).
- Thời lượng mục tiêu: khoảng 6 phút (B1 1 phút, BPMN 30 giây, luồng A 3 phút, luồng B và C 1 phút 30). Tổng cả nhóm dưới 14 phút.
- Thứ tự ghép video: Ái Linh (B1, B2) → Yến Linh (B5, B6, B7) → Lan (B8) → Yến Linh (B10).
- Trên database demo, 3 rule webhook (Form WordPress, Won gửi n8n, CSKH ảo) đang lưu trữ để không gọi sang n8n. Quay xong báo bật lại.

Ký hiệu: **[Màn hình]** là việc cần bấm, **[Nói]** là lời đọc. Tên nút có thể lệch chút theo bản dịch Odoo; nút Won trên Odoo tiếng Việt hiện là **Đạt**.

---

## Phần 0. Chuẩn bị trước khi bấm quay (không quay)

1. Mở Chrome profile **School**, phóng to cửa sổ, zoom trang 90% (`Ctrl` + `-`).
2. Mở 3 tab theo thứ tự:
   1. Google Doc báo cáo, cuộn tới mục **1.3. Vấn đề và mục tiêu** (Bảng 3).
   2. Ảnh `H2_BPMN_Nhom03_QuyTrinh_LeadDenChamSocSauBan.png` trong thư mục Drive "Hình".
   3. `https://uit-crm-domino-demo.odoo.com/odoo/crm` (đã đăng nhập).
3. Khách dùng khi demo (email `example.com`, mail gửi đi không tới người thật):
   - Luồng A: **Công ty CP Xây dựng Phú Gia** (có sẵn).
   - Luồng B: khách mới **Trần Văn Minh**, email `minh.demo@24520967.example.com`.
   - Luồng C: **Công ty TNHH Thương mại Hải Đăng** (có sẵn).
   - Không chọn liên hệ có email thật: Hà Yến Linh, Trần Hoàng Ngọc Lan, Phạm Phương Ái Linh, "Khách thử A3 - 24520967", "Yến Linh test".
4. Tập chạy hết kịch bản 1 lần không quay (trên database demo không cần dọn).
5. Bật Không làm phiền của Windows, tắt Zalo, đeo tai nghe có mic.
6. Bấm `Win` + `Shift` + `R` (Snipping Tool), kéo chọn vùng cửa sổ Chrome, bật biểu tượng micro, bấm **Start**. Đếm thầm 2 giây rồi mới nói.

---

## Cảnh 1. B1, mô tả case study (khoảng 1 phút, tab Doc)

**[Màn hình]** Tab Doc, đang ở mục 1.1 hoặc 1.3.

**[Nói]** "Em chào thầy. Em là Phạm Phương Ái Linh, MSSV 24520967, nhóm 03. Em trình bày phần B1 và B2.

Nhóm chọn Domino's Pizza Việt Nam với hai kênh cần quản lý quan hệ khách hàng chặt nhất. Kênh Đơn tiệc B2B có giá trị đơn lớn, phải liên hệ, báo giá và chốt nhanh. Kênh Online có nhiều khách, cần chăm sóc để khách quay lại. Theo khảo sát 51 khách, hơn một nửa đơn gần nhất đi qua app giao đồ ăn, nên Domino's không giữ được thông tin khách."

**[Màn hình]** Cuộn tới Bảng 3.

**[Nói]** "Nhóm xác định 5 vấn đề, mỗi vấn đề có KPI đo được.
P1: yêu cầu đặt tiệc phải chờ khoảng 24 giờ mới có người gọi lại; mục tiêu gọi trong 4 giờ.
P2: gửi báo giá xong không ai theo dõi, khoảng 30% cơ hội quá ngày chốt; mục tiêu dưới 10%.
P3: đơn tiệc lớn không được ưu tiên.
P4: khách đặt xong không được chăm sóc nên ít quay lại.
P5: khiếu nại xử lý chậm; mục tiêu phản hồi trong 1 giờ."

**[Màn hình]** Cuộn tới Bảng 4.

**[Nói]** "Hệ thống dùng Odoo 20 Education với CRM, Bán hàng, Hóa đơn, Tồn kho, Helpdesk, Studio và Dashboards, kết nối thêm trang WordPress để nhận yêu cầu đặt tiệc."

---

## Cảnh 2. Sơ đồ BPMN (khoảng 30 giây, tab ảnh BPMN)

**[Màn hình]** Tab ảnh BPMN, rê chuột lần lượt qua các lane và gateway khi nói.

**[Nói]** "B2 là quy trình Đơn tiệc B2B, từ lead đến chăm sóc sau bán. Sơ đồ có 4 lane: Marketing, Kinh doanh, Cửa hàng và Chăm sóc khách hàng, gồm 14 task.
Có 3 gateway rẽ nhánh: khách có nhu cầu thật không, khách đồng ý báo giá không, khách có hài lòng không. Thêm một gateway chờ: quá 2 ngày khách chưa trả lời báo giá thì gọi nhắc.
Em sẽ chạy trực tiếp trên Odoo 3 luồng để đi qua đủ các nhánh."

---

## Cảnh 3. Luồng A: Phú Gia, khách đồng ý và không hài lòng (khoảng 3 phút, tab Odoo)

### T02. Tiếp nhận lead

**[Màn hình]**
1. Menu **Lead** (thanh trên cùng của CRM) › **Mới**.
2. Điền:
   - Tên: `Đặt tiệc 40 suất - Công ty CP Xây dựng Phú Gia`
   - Công ty/Khách hàng: chọn **Công ty CP Xây dựng Phú Gia** (email tự điền)
   - Nhóm bán hàng: **Đơn tiệc B2B**
3. Bấm biểu tượng **Lưu** (đám mây).
4. Chỉ chuột vào chatter bên phải: có hoạt động **Gọi** vừa được tạo.

**[Nói]** "Thực tế lead tự vào Odoo khi khách gửi form Đặt tiệc trên WordPress. Ở đây em tạo tay để demo. Ngay khi lead được tạo, quy tắc tự động R1 giao hoạt động gọi điện cho nhân viên kinh doanh trong ngày, giải quyết P1."

### T03. Liên hệ khách

**[Màn hình]** Ở hoạt động Gọi trong chatter › **Hoàn tất** (hoặc **Đánh dấu hoàn tất**) › ô ghi chú gõ `Khách cần 40 suất tiệc cuối năm ngày 20/12` › **Hoàn tất**.

**[Nói]** "Nhân viên gọi xác nhận, khách có nhu cầu thật, đi nhánh Có."

### T05. Chuyển thành cơ hội

**[Màn hình]** Nút **Chuyển thành cơ hội** › chọn **Liên kết tới khách hàng hiện có** (Phú Gia) › **Tạo cơ hội**.

**[Nói]** "Lead được chuyển thành cơ hội, gắn với khách hàng có sẵn nên không bị trùng liên hệ."

### T06. Lập và gửi báo giá

**[Màn hình]**
1. Nút **Báo giá mới**.
2. **Thêm sản phẩm**: `SP002 Pizza Pepperoni`, số lượng `40`.
3. Bấm **Gửi** (Gửi qua email) › kiểm tra người nhận là email `@xaydungphugia.example.com` › **Gửi**.
4. Bấm breadcrumb quay lại cơ hội, bấm giai đoạn **Đã báo giá** trên thanh giai đoạn.
5. Chỉ chatter: có hoạt động gọi nhắc hạn 2 ngày.

**[Nói]** "Nhân viên lập báo giá 40 suất và gửi email cho khách. Khi cơ hội sang Đã báo giá, quy tắc R2 tự tạo hoạt động gọi nhắc sau 2 ngày, giải quyết P2."

### T07. Gọi nhắc báo giá

**[Màn hình]** Hoạt động gọi nhắc › **Hoàn tất** › ghi `Khách đồng ý báo giá` › **Hoàn tất**.

**[Nói]** "Quá 2 ngày khách chưa trả lời thì nhân viên gọi nhắc. Khách đồng ý, đi nhánh Đồng ý."

### T08. Xác nhận đơn và đánh dấu thắng

**[Màn hình]**
1. Nút thông minh **Báo giá** › mở báo giá › **Xác nhận**.
2. Breadcrumb về cơ hội › nút **Đạt**.
3. Chỉ chatter: có email cảm ơn và hoạt động **Gọi hỏi thăm sau tiệc**.

**[Nói]** "Báo giá được xác nhận thành đơn bán. Khi cơ hội thắng, quy tắc R5 tự gửi email cảm ơn và hẹn ngày gọi hỏi thăm, giải quyết P4."

### T09. Chuẩn bị và giao đơn

**[Màn hình]** Mở đơn bán › nút thông minh **Giao hàng** › **Xác nhận** (nếu hỏi số lượng thì chọn áp dụng toàn bộ).

**[Nói]** "Cửa hàng chuẩn bị và xác nhận phiếu giao hàng."

### T10. Xuất hóa đơn

**[Màn hình]** Quay lại đơn bán › **Tạo hóa đơn** › **Tạo hóa đơn** (hóa đơn thông thường) › **Xác nhận** › **Thanh toán** › **Tạo thanh toán**.

**[Nói]** "Kinh doanh xuất hóa đơn và ghi nhận khách đã thanh toán."

### T11. Khảo sát mức hài lòng

**[Màn hình]**
1. Quay lại đơn bán › trong chatter bấm **Gửi tin** › gõ `Anh/chị đánh giá tiệc từ 1 đến 5 giúp Domino's nhé.` › **Gửi**.
2. Menu CRM › **Phản hồi khách hàng** › **Mới**: chọn khách Phú Gia, loại **Khiếu nại**, mức hài lòng **2**, nội dung `Pizza giao trễ, nguội` › Lưu.

**[Nói]** "Sau khi thanh toán, chăm sóc khách hàng gửi khảo sát. Khách trả lời mức 2, không hài lòng, nên đi nhánh Không."

### T12. Tạo ticket khiếu nại

**[Màn hình]** App **Hỗ trợ** › **Phiếu hỗ trợ** › **Mới**:
- Tiêu đề: `Khiếu nại tiệc 40 suất - Phú Gia`
- Bộ phận hỗ trợ: **CSKH** (không chọn "Chăm sóc khách hàng")
- Khách hàng: Phú Gia › Lưu.

**[Nói]** "Khách không hài lòng nên tạo ticket khiếu nại trên Helpdesk để xử lý, giải quyết P5. Ở phần B10, ticket kiểu này sẽ được nhân viên ảo phân loại và soạn trả lời nháp."

---

## Cảnh 4. Luồng B: Trần Văn Minh, không có nhu cầu (khoảng 30 giây)

**[Màn hình]**
1. **Lead** › **Mới**: tên `Đặt tiệc 2 suất - Trần Văn Minh`, liên hệ gõ `Trần Văn Minh` › **Tạo**, email `minh.demo@24520967.example.com`, nhóm **Đơn tiệc B2B** › Lưu.
2. Hoạt động Gọi › **Hoàn tất** › ghi `Khách chỉ hỏi giá, không đặt tiệc`.
3. Nút **Mất** › Lý do **Không có nhu cầu** › xác nhận.

**[Nói]** "Luồng thứ hai: nhân viên gọi thì khách chỉ hỏi giá, không có nhu cầu thật, nên lead được đánh dấu mất với lý do Không có nhu cầu."

---

## Cảnh 5. Luồng C: Hải Đăng, từ chối báo giá rồi nuôi dưỡng lại (khoảng 1 phút)

**[Màn hình]**
1. **Lead** › **Mới**: tên `Đặt tiệc 30 suất - Công ty TNHH Thương mại Hải Đăng`, khách **Công ty TNHH Thương mại Hải Đăng**, nhóm **Đơn tiệc B2B** › Lưu.
2. **Chuyển thành cơ hội** › liên kết khách có sẵn › **Tạo cơ hội**.
3. **Báo giá mới** › thêm `SP001`, số lượng `30` › Lưu.

**[Nói]** "Luồng thứ ba: khách Hải Đăng nhận báo giá nhưng từ chối vì giá cao."

**[Màn hình]**
4. Breadcrumb về cơ hội › **Mất** › lý do **Giá cao**, ghi chú đóng `Khách chọn nơi rẻ hơn` › xác nhận.
5. Nút thông minh **Báo giá** › mở báo giá › **Hủy**.

**[Nói]** "Cơ hội được ghi lý do Giá cao, báo giá bị hủy. Theo sơ đồ, sau 30 ngày marketing nuôi dưỡng lại khách này. Em mô phỏng bước đó."

**[Màn hình]**
6. Menu **Bán hàng** › **Quy trình** (pipeline) › bộ lọc **Đã mất** › mở cơ hội Hải Đăng › **Khôi phục**.
7. Ô **Thẻ** thêm **Nuôi dưỡng lại** › Lưu.
8. Chatter › **Gửi tin** › gõ `Domino's gửi anh/chị ưu đãi giảm 10% cho tiệc từ 30 suất trong tháng này.` › **Gửi**.

**[Nói]** "Cơ hội được khôi phục, gắn thẻ Nuôi dưỡng lại và gửi ưu đãi cho khách."

---

## Cảnh 6. Kết đoạn (10 giây)

**[Màn hình]** Quay về pipeline CRM, thấy 3 bản ghi vừa tạo.

**[Nói]** "Như vậy quy trình Đơn tiệc B2B đã chạy qua đủ các nhánh của sơ đồ BPMN trên Odoo. Tiếp theo, bạn Yến Linh trình bày phần B5 đến B7."

Bấm **Stop** trên Snipping Tool.

---

## Sau khi quay

1. Xem lại cả video: không thấy email thật, API key, URL webhook.
2. File nằm ở `Videos\Screen Recordings`; đổi tên thành `Doan1_B1_B2_AiLinh.mp4`, gửi người ghép.
3. Nói sai một cảnh thì quay lại riêng cảnh đó (bắt đầu từ chỗ đổi tab) rồi ghép; không cần quay lại cả đoạn.
4. Báo để bật lại 3 rule webhook trên database demo.
