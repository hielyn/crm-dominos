# Nội dung B1 và B2 cho báo cáo (C - Phạm Phương Ái Linh)

Soạn ngày 10/12/2026 để dán vào `Mau_Bao_Cao_Do_An_CRM.docx`. Bảng và hình giữ đúng số thứ tự của mẫu.

**Nguồn số liệu**
- Khảo sát khách hàng của nhóm: Google Form, file `[CRM] (Responses).xlsx`, **51 phản hồi**. Tài liệu cũ ghi 52, nhưng file thực tế chỉ có 51.
  - 46 người đã từng dùng Domino's trả lời các câu về giao hàng, khiếu nại và tính năng mong muốn.
  - 30 người đã mua trong 12 tháng trả lời các câu về lần mua gần nhất.
- Database `uit-crm-dominos.odoo.com` (trước 11/12 có tên `uit-crm-dominos-pizza.odoo.com`), đọc ngày 10/12/2026.
- Báo cáo BA trước đó của nhóm (`[CRM] TỔNG.docx`): phân tích doanh nghiệp, điểm nghẽn, phỏng vấn giả định.

Số ghi "(giả định)" là ước tính của nhóm, chưa có số liệu nội bộ của Domino's.

Năm pain point P1–P5 trùng mã với PP1–PP5 trong `docs/A7_B9_AUTOMATION_RULES.md`. Rule B9, dashboard B8 và đề xuất B10 đều trích lại mã này.

---

## B1. Mô tả case study

### 1.1. Giới thiệu doanh nghiệp

**Bảng 1. Thông tin doanh nghiệp**

| Nội dung | Mô tả |
|---|---|
| Tên doanh nghiệp | Domino's Pizza Việt Nam. Ngoài thực tế, đơn vị vận hành là Công ty TNHH Dịch vụ Thực phẩm và Giải khát Việt Nam (VFBS), thành viên Tập đoàn Imex Pan Pacific (IPPG), nhận nhượng quyền từ Domino's Pizza Inc. (Mỹ). Trên database, công ty có địa chỉ 123 Nguyễn Văn Linh, Quận 7, TP. HCM, dùng tiền tệ VND. |
| Ngành | Nhà hàng phục vụ nhanh (QSR): pizza giao tận nơi, mua mang về và ăn tại chỗ. |
| Quy mô (nhân sự, doanh thu, số khách hàng) | **Toàn chuỗi:** hơn 50 cửa hàng tại 9 tỉnh, thành phố, phục vụ gần 10 triệu lượt khách mỗi năm (T. A., 2024).<br>**Phạm vi đồ án:** 2 kênh bán là Đơn tiệc B2B và Online (Website/App); 4 bộ phận; 3 thành viên nhóm dùng Odoo; khoảng 100 liên hệ khách hàng; ngày 11/12/2026 có 78 lead và cơ hội đang hoạt động (16 lead, 62 cơ hội), chưa tính 31 bản ghi đã mất hoặc lưu trữ; 35 sản phẩm đang bán.<br>**Mục tiêu doanh thu xuất hóa đơn mỗi tháng (giả định):** 50.000.000 đ cho Đơn tiệc B2B, 30.000.000 đ cho Online. |
| Sản phẩm/dịch vụ chính | Pizza (nhiều cỡ, đế và topping), gà, món phụ, đồ uống, tráng miệng và combo: 6 nhóm sản phẩm trên Odoo. Dịch vụ đặt tiệc số lượng lớn cho công ty, trường học và sinh nhật, kèm báo giá và hóa đơn VAT. |
| Kênh bán hàng | Website/app của hãng, hotline, cửa hàng (POS), app giao đồ ăn (GrabFood, ShopeeFood), email/form đặt tiệc cho khách B2B. Trong khảo sát, ở lần mua gần nhất: 60% đặt qua app giao đồ ăn, 30% mua tại cửa hàng, 10% gọi hotline (n = 30). |

Domino's Pizza vào Việt Nam năm 2010 với cửa hàng đầu tiên tại TP. HCM. Thương hiệu mang theo mô hình pizza giao nhanh 30 phút theo chuẩn quốc tế, và đến nay có hơn 50 cửa hàng. Khách hàng mục tiêu gồm học sinh, sinh viên, nhân viên văn phòng và gia đình trẻ. Trong mẫu khảo sát của nhóm, 56,9% là học sinh, sinh viên và 19,6% là nhân viên văn phòng. Doanh nghiệp vừa bán lẻ từng đơn, vừa nhận đơn tiệc số lượng lớn cho công ty, trường học và các dịp sinh nhật, hội nghị.

Đồ án triển khai Odoo CRM (Odoo Education 20.0) cho hai kênh bán cần quản lý quan hệ khách hàng chặt nhất. Kênh **Đơn tiệc B2B** có giá trị đơn lớn, phải liên hệ, báo giá và chốt nhanh. Kênh **Online** có số lượng khách lớn, cần chăm sóc để khách quay lại. Khó khăn hiện tại là dữ liệu khách nằm rải rác ở nhiều kênh. Hơn một nửa số đơn gần nhất trong khảo sát đi qua app giao đồ ăn, nên Domino's không giữ được thông tin khách. Yêu cầu đặt tiệc và phản hồi của khách cũng chưa có nơi theo dõi chung.

### 1.2. Sơ đồ tổ chức

Hình 1 (`docs/report/Nhom03_SoDoToChuc.png`) gồm công ty Domino's Pizza Việt Nam và 4 bộ phận trực thuộc. Mỗi bộ phận ghi người phụ trách, khớp với phòng ban trong app Employees và user trên database.

**Hình 1.** Sơ đồ tổ chức của doanh nghiệp

**Bảng 2. Vai trò các bộ phận**

| Bộ phận | Vai trò trong CRM | Phòng ban trên Odoo | User Odoo phụ trách |
|---|---|---|---|
| Kinh doanh | Liên hệ lead đặt tiệc, chuyển lead thành cơ hội, gửi và nhắc báo giá, xác nhận đơn bán, xuất hóa đơn, ghi lý do khi mất cơ hội. Trưởng nhóm sales team Đơn tiệc B2B. | Kinh doanh | Hà Yến Linh (Administrator) |
| Marketing | Đăng ưu đãi đặt tiệc, tiếp nhận lead từ email alias và form website, nuôi dưỡng lại cơ hội thất bại bằng ưu đãi, quản lý chương trình khách hàng thân thiết. Trưởng nhóm sales team Online (Website/App). | Marketing | Trần Hoàng Ngọc Lan (Bán hàng: Người dùng: Tất cả tài liệu) |
| Chăm sóc khách hàng | Gửi khảo sát hài lòng sau bán, nhận kết quả khảo sát, tạo và xử lý ticket khiếu nại trên Helpdesk. | Chăm sóc khách hàng | Phạm Phương Ái Linh (Bán hàng: Người dùng: Chỉ tài liệu của chính mình) |
| Cửa hàng | Chuẩn bị đơn tiệc và giao cho khách, xác nhận phiếu xuất kho. | Cửa hàng | Nhân viên Cửa hàng Q7. Đây là hồ sơ nhân viên, không có user riêng; phiếu kho do user bộ phận Kinh doanh thao tác thay. |

### 1.3. Vấn đề và mục tiêu

**Bảng 3. Vấn đề và KPI mục tiêu**

| STT | Vấn đề (pain point) | KPI | Hiện tại | Mục tiêu |
|---|---|---|---|---|
| P1 | Yêu cầu đặt tiệc gửi qua email, form web hoặc hotline phải chờ 1–2 ngày mới có người gọi lại, khách chuyển sang đặt nơi khác. | Thời gian từ lúc lead được tạo đến cuộc gọi đầu tiên; tỷ lệ lead được gọi trong ngày | ~24 giờ; ~50% (giả định) | ≤ 4 giờ; ≥ 90% |
| P2 | Gửi báo giá xong không ai theo dõi, cơ hội trôi qua ngày chốt dự kiến mà không được nhắc. | Tỷ lệ cơ hội đã quá ngày chốt dự kiến (Expected Closing) mà chưa chốt | ~30% (giả định) | ≤ 10% |
| P3 | Đơn tiệc giá trị lớn không được ưu tiên, quản lý không nắm được. | Tỷ lệ thắng cơ hội có doanh thu dự kiến ≥ 10.000.000 đ | ~40% (giả định) | ≥ 60% |
| P4 | Khách đặt xong không được cảm ơn, hỏi thăm hay nhận ưu đãi, nên ít quay lại. | Tỷ lệ khách đặt lại trong 6 tháng | ~15% (giả định) | ≥ 30% |
| P5 | Phản hồi, khiếu nại (giao trễ, sai món, pizza nguội, thái độ nhân viên) xử lý chậm và không đồng đều. | Thời gian phản hồi đầu tiên; tỷ lệ ticket giải quyết trong 24 giờ | ~24 giờ; ~50% (giả định) | ≤ 1 giờ; ≥ 85% |

**Căn cứ từ khảo sát và phỏng vấn**
- **P1:** 67,4% khách (31/46) đánh giá từ 4/5 trở lên cho nhu cầu "đặt số lượng lớn cho tiệc, lớp, công ty: nhận báo giá nhanh và xuất hóa đơn VAT".
- **P2, P3:** 26,7% đơn gần nhất (8/30) có giá trị trên 500.000 đ và 20% (6/30) phục vụ hơn 4 người. Đơn lớn chiếm tỷ trọng đáng kể nhưng chưa có cơ chế nhắc và ưu tiên. Số "hiện tại" là giả định.
- **P4:**
  - 28,3% người từng dùng Domino's (13/46) không đặt lần nào trong 3 tháng gần đây.
  - 36,7% (11/30) đã đăng ký thành viên nhưng ít dùng.
  - 63,0% (29/46) mong muốn có "ưu đãi riêng khi lâu chưa đặt"; 43,5% (20/46) cho rằng nhắc sau 1 tháng là hợp lý.
- **P5:**
  - 80,4% (37/46) bắt đầu không hài lòng khi đơn trễ từ 30 phút trở xuống.
  - Khi giao trễ hoặc sai món: 39,1% muốn nhận voucher, 19,6% muốn được xin lỗi và liên hệ ngay.
  - Phỏng vấn giả định với quản lý cửa hàng: chỉ riêng việc chuyển khiếu nại từ tổng đài qua nhóm Zalo đến cửa hàng đã mất 15–20 phút mỗi trường hợp.

**Bảng truy vết** (tham khảo, giúp các phần sau trích đúng mã):

| Pain point | Giải quyết ở |
|---|---|
| P1 | Email alias `dattiec@` tự tạo lead (A3), rule R1 tạo activity gọi ngay trong ngày (B9), task T02–T03 (B2) |
| P2 | Rule R2 nhắc gọi sau khi gửi báo giá (task T07, B2), rule R4 nhắc chốt 7 ngày trước ngày tiệc (B9) |
| P3 | Rule R3 nâng Priority cho đơn gắn thẻ Đơn lớn (B9), dashboard B8 |
| P4 | Rule R5 gửi email cảm ơn và hẹn gọi hỏi thăm (B9), task T11, T14 (B2), lịch sử phản hồi theo khách (B7) |
| P5 | Task T12 tạo ticket khiếu nại (B2), AI agent trên Helpdesk (B10) |

### 1.4. Các app Odoo sử dụng

**Bảng 4. Các app Odoo sử dụng**

| App Odoo | Lý do chọn | Giải quyết pain point |
|---|---|---|
| CRM | Quản lý lead và cơ hội theo pipeline 5 giai đoạn, 2 sales team có email alias, lý do mất cơ hội, Automation Rules. | P1, P2, P3 |
| Sales (Bán hàng) | Tạo báo giá từ cơ hội, gửi khách, xác nhận đơn bán; chương trình khách hàng thân thiết và chiết khấu. | P2, P4 |
| Invoicing (Hóa đơn) | Xuất hóa đơn từ đơn bán, ghi nhận thanh toán; đáp ứng nhu cầu hóa đơn VAT của khách đặt tiệc. | P1 |
| Inventory (Tồn kho) | Phiếu xuất kho để cửa hàng chuẩn bị và giao đơn tiệc. | P4 |
| Helpdesk | Ticket phản hồi, khiếu nại có người phụ trách, giai đoạn và hạn xử lý; nền cho AI agent ở B10. | P5 |
| Contacts (Liên hệ) | Hồ sơ khách hàng và công ty tập trung, tránh dữ liệu rải rác giữa các kênh. | P4, P5 |
| WordPress + WooCommerce (ngoài Odoo, nối qua A8) | Kênh Online không dùng app Website/eCommerce của Odoo. Trang WordPress (theme `domino-demo`) có form Contact Form 7 Đặt tiệc, gửi tới rule On webhook để tạo lead nguồn "Website WordPress", team Đơn tiệc B2B. Đơn WooCommerce được plugin `dominos-odoo-connector` gọi JSON-2 tạo đơn bán (Customer Reference `WC-<số đơn>`, khách khớp email, sản phẩm khớp SKU). Bảng map trường ở B6. | P1 |
| Discuss, Calendar | Gửi tin và email trong chatter, lịch gọi và họp với khách. | P1, P2 |
| Studio | Model "Phản hồi khách hàng" (B7), trường bổ sung như Mục tiêu xuất hóa đơn, mẫu in (B8). | P4, P5 |
| Dashboards | Dashboard KPI theo thời gian và sales team (B8). | P1–P5 |
| Employees | Phòng ban và nhân viên, khớp sơ đồ tổ chức. | Hỗ trợ phân quyền |

---

## B2. Quy trình CRM điển hình

### 2.1. Quy trình được chọn

**Tên quy trình:** Đơn tiệc B2B, từ lead đến chăm sóc sau bán.

**Lý do chọn:**
- Đơn tiệc có giá trị cao.
- Quy trình đi qua đủ ba khâu mà đề yêu cầu:
  - **Marketing:** đăng ưu đãi đặt tiệc, tiếp nhận lead, nuôi dưỡng cơ hội thất bại.
  - **Bán hàng:** liên hệ, báo giá, nhắc báo giá, chốt, giao, xuất hóa đơn.
  - **Chăm sóc sau bán:** khảo sát hài lòng, tạo ticket khiếu nại khi khách không hài lòng.
- Quy trình giải quyết trực tiếp các pain point P1–P5 ở mục 1.3.
- Trong khảo sát, 67,4% khách mong muốn được báo giá nhanh khi đặt số lượng lớn.

Quy trình có 3 gateway rẽ nhánh và 1 gateway chờ sự kiện:
- **"Khách có nhu cầu thật?"**: Có thì chuyển lead thành cơ hội; Không thì đánh dấu lead thất bại.
- **"Chờ khách phản hồi"** (gateway dựa trên sự kiện): khách trả lời báo giá, hoặc quá 2 ngày chưa trả lời (khớp hạn của hoạt động do rule R2 tạo) thì gọi nhắc rồi chờ tiếp.
- **"Khách đồng ý báo giá?"**: Đồng ý thì xác nhận đơn và giao; Từ chối thì ghi lý do và nuôi dưỡng lại sau 30 ngày.
- **"Khách hài lòng?"**: Có thì kết thúc; Không thì tạo ticket khiếu nại trên Helpdesk (xử lý tiếp ở B10).

### 2.2. Sơ đồ BPMN

- File: `docs/bpmn/Nhom03_QuyTrinh_LeadDenChamSocSauBan.bpmn`, vẽ bằng Camunda Modeler.
- Ảnh: `docs/bpmn/Nhom03_QuyTrinh_LeadDenChamSocSauBan.png`.
- Pool Khách hàng và pool Domino's Pizza Việt Nam. Pool Domino's có 4 lane: Marketing, Kinh doanh, Cửa hàng, Chăm sóc khách hàng.
- 14 task (T01–T14), 4 gateway, 11 message flow.

**Hình 2.** Sơ đồ quy trình Đơn tiệc B2B từ lead đến chăm sóc sau bán

### 2.3. Mô tả các task

**Bảng 5. Mô tả các task trong quy trình**

| Mã | Tên task | Người thực hiện (lane) | Đầu vào | Đầu ra | App/màn hình Odoo |
|---|---|---|---|---|---|
| T01 | Đăng ưu đãi đặt tiệc | Marketing | Chiến dịch tiệc cuối năm được duyệt | Dòng ưu đãi tiệc cuối năm trên trang Đặt tiệc, trang có form Contact Form 7 nối với Odoo | WordPress (theme `domino-demo`) › Trang › Đặt tiệc |
| T02 | Tiếp nhận lead | Marketing (hệ thống tự động) | Form Đặt tiệc khách gửi trên WordPress | Rule On webhook tìm hoặc tạo khách theo email, tạo lead nguồn Website WordPress, team Đơn tiệc B2B, giai đoạn Mới; rule R1 tạo hoạt động Gọi điện | CRM › Lead (lead tạo từ form WordPress, A8) |
| T03 | Liên hệ khách | Kinh doanh | Lead mới | Hoạt động Gọi điện đã hoàn thành, kết quả ghi bằng Log note; xác định khách có nhu cầu thật hay không | CRM › Lead › Hoạt động (Gọi điện), Log note |
| T04 | Đánh dấu lead thất bại | Kinh doanh | Lead không có nhu cầu thật (nhánh Không) | Lead Mất, lý do "Không có nhu cầu" | CRM › Lead › Mất |
| T05 | Chuyển lead thành cơ hội | Kinh doanh | Lead có nhu cầu thật (nhánh Có) | Cơ hội gắn với khách hàng, giai đoạn Đã liên hệ | CRM › Lead › Chuyển thành cơ hội |
| T06 | Lập và gửi báo giá | Kinh doanh | Cơ hội đã liên hệ | Báo giá gửi khách qua email; cơ hội sang giai đoạn Đã báo giá | CRM › Cơ hội › Báo giá mới › Gửi qua email |
| T07 | Gọi nhắc báo giá | Kinh doanh | Quá 2 ngày khách chưa trả lời báo giá | Hoạt động Gọi điện (rule R2 tạo, hạn 2 ngày) đã hoàn thành; quay lại chờ khách phản hồi | CRM › Cơ hội › Hoạt động (Gọi điện) › Đánh dấu xong |
| T08 | Xác nhận đơn bán | Kinh doanh | Khách đồng ý báo giá (nhánh Đồng ý) | Đơn bán đã xác nhận; cơ hội được bấm Đánh dấu thắng (giai đoạn Thắng), rule R5 gửi email cảm ơn | Bán hàng › Báo giá › Xác nhận; CRM › Cơ hội › Đánh dấu thắng |
| T09 | Chuẩn bị và giao đơn | Cửa hàng | Đơn bán đã xác nhận | Phiếu giao hàng đã xác nhận (Hoàn tất) | Tồn kho › Phiếu giao hàng › nhập số lượng giao › Xác nhận |
| T10 | Xuất hóa đơn | Kinh doanh | Đơn đã giao | Hóa đơn đã vào sổ (Posted), gửi khách, đã ghi nhận thanh toán | Bán hàng › Đơn bán › Tạo hóa đơn › Xác nhận › Gửi › Ghi nhận thanh toán |
| T11 | Khảo sát mức hài lòng | Chăm sóc khách hàng | Hóa đơn đã thanh toán | Tin khảo sát đã gửi; câu trả lời của khách ghi trong chatter đơn bán và trong bản ghi Phản hồi khách hàng (loại, mức hài lòng, cơ hội) | Bán hàng › Đơn bán › Gửi tin; CRM › Phản hồi khách hàng |
| T12 | Tạo ticket khiếu nại | Chăm sóc khách hàng | Khách trả lời không hài lòng (nhánh Không) | Ticket khiếu nại mới trong team Helpdesk CSKH | Helpdesk › Ticket mới |
| T13 | Ghi lý do thất bại | Kinh doanh | Khách từ chối báo giá (nhánh Từ chối) | Cơ hội Mất, có lý do (ví dụ Giá cao) và Closing Note; báo giá khách từ chối được hủy | CRM › Cơ hội › Mất; Bán hàng › Báo giá › Hủy |
| T14 | Gửi ưu đãi nuôi dưỡng | Marketing | Hết thời hạn chờ 30 ngày (timer P30D) | Cơ hội được khôi phục, gắn thẻ "Nuôi dưỡng lại", email ưu đãi đã gửi, có hoạt động gọi hỏi phản hồi | CRM › Cơ hội đã mất › Khôi phục, Thẻ, Gửi tin, Hoạt động |

**Ghi chú thực hiện trên Odoo:**
- Đánh dấu Mất lưu trữ cơ hội nhưng không xóa hoạt động đang có. Sau T13, hoàn tất hoạt động R2 còn treo (khách đã phản hồi) rồi tạo hoạt động "Nuôi dưỡng lại sau 30 ngày" trên cơ hội đã mất.
- Vì hạn nộp, T14 được chạy mô phỏng trước khi hết 30 ngày.
- Cơ hội khôi phục ở T14 là cơ hội mở, nên phải đủ điều kiện A9: ngày chốt dự kiến từ 14/12/2026, có hoạt động còn hạn, doanh thu dự kiến lớn hơn 0, có nhân viên kinh doanh và sales team.
- Ở T08, xác nhận đơn bán không tự chuyển cơ hội sang Thắng; phải bấm Đánh dấu thắng trên cơ hội.
- Ở T09, sản phẩm SP031, SP016 là loại lưu kho nhưng tồn bằng 0 (pizza làm theo đơn), nên nhập số lượng giao rồi Xác nhận. Người làm cần quyền Tồn kho: Người dùng.
- Ở T06, mỗi dòng báo giá phải chọn sản phẩm trong danh sách gợi ý; nếu chỉ gõ tên, dòng không gắn sản phẩm và đơn giá bằng 0.

### 2.4. Thực hiện quy trình trên Odoo

Chạy 3 luồng để phủ mọi nhánh của các gateway. Mỗi task chụp ít nhất 1 ảnh, chú thích bắt đầu bằng mã task. Ảnh phải thấy URL database và tên user.

| Luồng | Lead | Đường đi |
|---|---|---|
| A | Đặt tiệc 60 suất - Công ty CP Xây dựng Phú Gia | T01 → T02 → T03 → Có → T05 → T06 → (quá 2 ngày) T07 → khách phản hồi → Đồng ý → T08 → T09 → T10 → T11 → Không hài lòng → T12 |
| B | Đặt tiệc 2 suất - Trần Văn Minh | T02 → T03 → Không → T04 (lý do "Không có nhu cầu") |
| C | Đặt tiệc 30 suất - Công ty TNHH Thương mại Hải Đăng | T02 → T03 → Có → T05 → T06 → khách phản hồi → Từ chối → T13 → (chờ 30 ngày) → T14 |

Ba lead được tạo bằng cách gửi form Đặt tiệc trên WordPress (http://localhost:8082/dat-tiec/). Tên lead do rule On webhook đặt theo mẫu "Đặt tiệc <số suất> suất - <công ty hoặc người liên hệ>". Luồng A và C dùng email của công ty có sẵn trong dataset (`lienhe@...example.com`), nên rule gắn lead vào khách cũ, không tạo liên hệ trùng. Luồng B dùng một khách mới `minh.tran@hoigia.example.com`.

Nhánh Có của gateway "Khách hài lòng?": dùng đơn S00028 của dataset (đơn của Ái Linh), gửi tin khảo sát (T11), ghi nhận khách trả lời 5/5 và tạo bản ghi Phản hồi khách hàng loại Khen; không tạo ticket. Đơn này không chạy T09, T10 để giữ nguyên dữ liệu A4.

Luồng A: T03 có một hoạt động Gọi lúc 16:04 ghi nhầm nội dung của lead khác; chatter có ghi chú đính chính và hoạt động Gọi ghi đúng ngay sau đó. Báo giá S00039 được gửi lại sau khi sửa dòng thiếu sản phẩm (chatter có ghi chú).

Ảnh lưu trong `docs/screenshots/B2_Nhom03/` (bản JPG, đã đặt tên theo mã task) và trên thư mục Drive "Hình" của nhóm. Số hình đánh theo chương (Hình 2.x) để không trùng số với các phần của thành viên khác; khi ghép báo cáo có thể đánh lại liên tục. URL trong ảnh là tên miền cũ `uit-crm-dominos-pizza.odoo.com` vì ảnh chụp ngày 10/12, trước khi đổi tên miền (cùng một database).

![Hình 2.1](../screenshots/B2_Nhom03/H2-01_T01_uu_dai_trang_dat_tiec.jpg)
**Hình 2.1.** T01 Đăng ưu đãi đặt tiệc: dòng "Ưu đãi tiệc cuối năm: giảm 10% cho đơn từ 30 suất" trên trang Đặt tiệc WordPress

![Hình 2.2](../screenshots/B2_Nhom03/H2-02_T02_lead_tu_form_WordPress.jpg)
**Hình 2.2.** T02 Tiếp nhận yêu cầu đặt tiệc: 3 lead tạo từ form WordPress, nguồn Website WordPress, team Đơn tiệc B2B

![Hình 2.3](../screenshots/B2_Nhom03/H2-03_T03_goi_xac_nhan_Phu_Gia.jpg)
**Hình 2.3.** T03 Liên hệ khách (luồng A): hoạt động Gọi xác nhận yêu cầu đặt tiệc của Phú Gia, kèm ghi chú đính chính

![Hình 2.4](../screenshots/B2_Nhom03/H2-04_T03_goi_xac_nhan_Tran_Van_Minh.jpg)
**Hình 2.4.** T03 Liên hệ khách (luồng B): đã gọi, khách chỉ hỏi giá, không có nhu cầu đặt tiệc

![Hình 2.5](../screenshots/B2_Nhom03/H2-05_T04_danh_mat_Tran_Van_Minh.jpg)
**Hình 2.5.** T04 Đánh dấu lead mất (nhánh Không): lý do Không có nhu cầu

![Hình 2.6](../screenshots/B2_Nhom03/H2-06_T05_chuyen_co_hoi_Phu_Gia.jpg)
**Hình 2.6.** T05 Chuyển lead thành cơ hội: Phú Gia, liên kết khách hàng có sẵn

![Hình 2.7](../screenshots/B2_Nhom03/H2-07_T06_bao_gia_S00039.jpg)
**Hình 2.7.** T06 Gửi báo giá: báo giá S00039, tổng 8.316.000 ₫

![Hình 2.8](../screenshots/B2_Nhom03/H2-08_T06_da_bao_gia_R2_tao_hoat_dong.jpg)
**Hình 2.8.** T06 Cơ hội chuyển sang Đã báo giá, rule R2 tạo hoạt động Gọi hỏi phản hồi báo giá

![Hình 2.9](../screenshots/B2_Nhom03/H2-09_T07_goi_nhac_bao_gia.jpg)
**Hình 2.9.** T07 Gọi nhắc báo giá: hoạt động R2 hoàn tất, khách đồng ý báo giá, cơ hội sang Thương lượng

![Hình 2.10](../screenshots/B2_Nhom03/H2-10_T08_xac_nhan_don_S00039.jpg)
**Hình 2.10.** T08 Xác nhận đơn bán: S00039 thành Đơn bán hàng

![Hình 2.11](../screenshots/B2_Nhom03/H2-11_T08_co_hoi_thang_R5.jpg)
**Hình 2.11.** T08 Cơ hội Thắng: rule R5 gửi email cảm ơn và tạo hoạt động Gọi hỏi thăm sau tiệc

![Hình 2.12](../screenshots/B2_Nhom03/H2-12_T09_giao_hang_WH_OUT_00016.jpg)
**Hình 2.12.** T09 Giao hàng: phiếu WH/OUT/00016 Hoàn tất, 15/15

![Hình 2.13](../screenshots/B2_Nhom03/H2-13_T10_hoa_don_INV_2026_00001.jpg)
**Hình 2.13.** T10 Xuất hóa đơn và thu tiền: INV/2026/00001 Đã thanh toán (đã che email chân trang PDF)

![Hình 2.14](../screenshots/B2_Nhom03/H2-14_T11_khao_sat_S00039.jpg)
**Hình 2.14.** T11 Khảo sát mức hài lòng: tin khảo sát gửi khách, khách trả lời 2/5

![Hình 2.15](../screenshots/B2_Nhom03/H2-15_T11_phan_hoi_khong_hai_long.jpg)
**Hình 2.15.** T11 Bản ghi Phản hồi khách hàng: Khiếu nại, mức 2, gắn cơ hội Phú Gia (nhánh Không hài lòng)

![Hình 2.16](../screenshots/B2_Nhom03/H2-16_T12_ticket_khieu_nai_00001.jpg)
**Hình 2.16.** T12 Tạo ticket khiếu nại: #00001, team CSKH, thẻ Chất lượng món

![Hình 2.17](../screenshots/B2_Nhom03/H2-17_nhanh_Co_hai_long_S00028.jpg)
**Hình 2.17.** T11 nhánh Có hài lòng: đơn S00028, khách trả lời 5/5

![Hình 2.18](../screenshots/B2_Nhom03/H2-18_nhanh_Co_hai_long_phan_hoi_Khen.jpg)
**Hình 2.18.** T11 nhánh Có hài lòng: bản ghi Phản hồi khách hàng loại Khen, mức 5

![Hình 2.19](../screenshots/B2_Nhom03/H2-19_C_T03_T05_T06_Hai_Dang.jpg)
**Hình 2.19.** Luồng C, T03, T05, T06: Hải Đăng đã gọi, chuyển cơ hội, Đã báo giá, R2 tạo hoạt động

![Hình 2.20](../screenshots/B2_Nhom03/H2-20_C_T06_bao_gia_S00040.jpg)
**Hình 2.20.** Luồng C, T06 Gửi báo giá: S00040, tổng 4.039.200 ₫

![Hình 2.21](../screenshots/B2_Nhom03/H2-21_C_T13_danh_mat_Hai_Dang.jpg)
**Hình 2.21.** T13 Đánh dấu cơ hội mất (nhánh Từ chối): lý do Giá cao, ghi chú đóng

![Hình 2.22](../screenshots/B2_Nhom03/H2-22_C_T14_uu_dai_nuoi_duong_lai.jpg)
**Hình 2.22.** T14 Gửi ưu đãi nuôi dưỡng: khôi phục cơ hội, thẻ Nuôi dưỡng lại, email ưu đãi 15%, hoạt động Gọi hỏi phản hồi ưu đãi

### 2.5. Bản ghi đã dùng

**Bảng 6. Bản ghi dùng để chạy quy trình** (chạy ngày 10/12/2026, user Phạm Phương Ái Linh)

| Loại bản ghi | Tên bản ghi trên Odoo | Task/nhánh liên quan |
|---|---|---|
| Trang ưu đãi | Trang Đặt tiệc trên WordPress (`/dat-tiec/`), dòng "Ưu đãi tiệc cuối năm: giảm 10% cho đơn từ 30 suất" | T01 |
| Rule nhận form | Form WordPress: tạo lead đặt tiệc (On webhook, A8) | T02 |
| Khách hàng luồng A | Công ty CP Xây dựng Phú Gia (`lienhe@xaydungphugia.example.com`) | T05–T12 |
| Khách hàng luồng C | Công ty TNHH Thương mại Hải Đăng (`lienhe@thuongmaihaidang.example.com`) | T05, T06, T13, T14 |
| Lead (nhánh Không) | Đặt tiệc 2 suất - Trần Văn Minh | T02, T03, T04, nhánh Không |
| Cơ hội (nhánh chốt được) | Đặt tiệc 60 suất - Công ty CP Xây dựng Phú Gia | T02–T08, nhánh Có và Đồng ý |
| Cơ hội (nhánh thất bại) | Đặt tiệc 30 suất - Công ty TNHH Thương mại Hải Đăng | T02–T06, T13, T14, nhánh Từ chối |
| Báo giá/đơn bán luồng A | S00039 (8.316.000 ₫) | T06–T11 |
| Báo giá luồng C | S00040 (4.039.200 ₫, đã hủy sau khi khách từ chối) | T06, T13 |
| Phiếu giao hàng | WH/OUT/00016 | T09 |
| Hóa đơn | INV/2026/00001 (đã thanh toán) | T10 |
| Phản hồi khách hàng (không hài lòng) | Khiếu nại tiệc tất niên 60 suất - B2 (mức 2) | T11, nhánh Không hài lòng |
| Ticket khiếu nại | Khiếu nại tiệc tất niên 60 suất - B2 (#00001), team CSKH | T12 |
| Đơn bán nhánh hài lòng | S00028 (Công ty TNHH Du lịch Biển Xanh) | T11, nhánh Có hài lòng |
| Phản hồi khách hàng (hài lòng) | Khen tiệc họp mặt cuối năm 46 suất - B2 (mức 5) | T11, nhánh Có hài lòng |

---

## Tài liệu tham khảo cho B1
- Doanh Nhân. (2014, August 26). Domino's và mục tiêu số 1 [Phỏng vấn ông Steven F. Pizziol]. Brands Vietnam. https://www.brandsvietnam.com/5016-Domino-s-va-muc-tieu-so-1
- Statista. (2019). Topic: Domino's pizza. https://www.statista.com/topics/1688/dominos-pizza/
- T. A. (2024, ngày 14 tháng 4). Cửa hàng Domino's Pizza đầu tiên khai trương tại Khánh Hòa. HTV. https://htv.vn/doanhnhansaigon/cua-hang-domino-s-pizza-dau-tien-khai-truong-tai-khanh-hoa-310498.html
- Nhóm 03. (2026). Khảo sát khách hàng Domino's Pizza [Dữ liệu Google Form, 51 phản hồi].
