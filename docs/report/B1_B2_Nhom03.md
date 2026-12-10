# Nội dung B1 và B2 cho báo cáo (C - Phạm Phương Ái Linh)

Soạn ngày 10/12/2026 để dán vào `Mau_Bao_Cao_Do_An_CRM.docx`. Bảng và hình giữ đúng số thứ tự của mẫu.

**Nguồn số liệu**
- Khảo sát khách hàng của nhóm: Google Form, file `[CRM] (Responses).xlsx`, **51 phản hồi**. Tài liệu cũ ghi 52, nhưng file thực tế chỉ có 51.
  - 46 người đã từng dùng Domino's trả lời các câu về giao hàng, khiếu nại và tính năng mong muốn.
  - 30 người đã mua trong 12 tháng trả lời các câu về lần mua gần nhất.
- Database `uit-crm-dominos-pizza.odoo.com`, đọc ngày 10/12/2026.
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
| Quy mô (nhân sự, doanh thu, số khách hàng) | **Toàn chuỗi:** hơn 50 cửa hàng tại 9 tỉnh, thành phố, phục vụ gần 10 triệu lượt khách mỗi năm (T. A., 2024).<br>**Phạm vi đồ án:** 2 kênh bán là Đơn tiệc B2B và Online (Website/App); 4 bộ phận; 3 thành viên nhóm dùng Odoo; khoảng 100 liên hệ khách hàng; [CẬP NHẬT khi dữ liệu xong: ngày 10/12 có 66 lead và cơ hội, 51 đang mở]; 35 sản phẩm đang bán.<br>**Mục tiêu doanh thu xuất hóa đơn mỗi tháng (giả định):** 50.000.000 đ cho Đơn tiệc B2B, 30.000.000 đ cho Online. |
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
| P4 | Rule R5 gửi email cảm ơn và hẹn gọi hỏi thăm (B9), task T12, T15 (B2), lịch sử phản hồi theo khách (B7) |
| P5 | Task T13 tạo ticket khiếu nại (B2), AI agent trên Helpdesk (B10) |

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
| Website, eCommerce | Kênh Online: form liên hệ, đặt hàng trực tuyến. | P1 |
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
- **"Chờ khách phản hồi"** (gateway dựa trên sự kiện): khách trả lời báo giá, hoặc quá 3 ngày chưa trả lời thì gọi nhắc rồi chờ tiếp.
- **"Khách đồng ý báo giá?"**: Đồng ý thì xác nhận đơn và giao; Từ chối thì ghi lý do và nuôi dưỡng lại sau 30 ngày.
- **"Khách hài lòng?"**: Có thì kết thúc; Không thì tạo ticket khiếu nại trên Helpdesk (xử lý tiếp ở B10).

### 2.2. Sơ đồ BPMN

- File: `docs/bpmn/Nhom03_QuyTrinh_LeadDenChamSocSauBan.bpmn`, vẽ bằng Camunda Modeler.
- Ảnh: `docs/bpmn/Nhom03_QuyTrinh_LeadDenChamSocSauBan.png`.
- Pool Khách hàng và pool Domino's Pizza Việt Nam. Pool Domino's có 4 lane: Marketing, Kinh doanh, Cửa hàng, Chăm sóc khách hàng.
- 15 task (T01–T15), 11 message flow.

**Hình 2.** Sơ đồ quy trình Đơn tiệc B2B từ lead đến chăm sóc sau bán

### 2.3. Mô tả các task

**Bảng 5. Mô tả các task trong quy trình**

| Mã | Tên task | Người thực hiện (lane) | Đầu vào | Đầu ra | App/màn hình Odoo |
|---|---|---|---|---|---|
| T01 | Đăng ưu đãi đặt tiệc | Marketing | Chiến dịch tiệc cuối năm được duyệt | Trang ưu đãi đặt tiệc có form liên hệ gửi về `dattiec@` | Website › trang ưu đãi (hoặc form WordPress ở A8) |
| T02 | Tiếp nhận lead | Marketing (hệ thống tự động) | Email hoặc form đặt tiệc của khách gửi tới `dattiec@` | Lead mới thuộc team Đơn tiệc B2B, giai đoạn Mới; rule R1 tạo hoạt động Gọi điện | CRM › Lead (lead tạo từ email alias) |
| T03 | Liên hệ khách | Kinh doanh | Lead mới | Hoạt động Gọi điện đã hoàn thành, kết quả ghi bằng Log note; xác định khách có nhu cầu thật hay không | CRM › Lead › Hoạt động (Gọi điện), Log note |
| T04 | Đánh dấu lead thất bại | Kinh doanh | Lead không có nhu cầu thật (nhánh Không) | Lead Mất, lý do "Không có nhu cầu" | CRM › Lead › Mất |
| T05 | Chuyển lead thành cơ hội | Kinh doanh | Lead có nhu cầu thật (nhánh Có) | Cơ hội gắn với khách hàng, giai đoạn Đã liên hệ | CRM › Lead › Chuyển thành cơ hội |
| T06 | Lập và gửi báo giá | Kinh doanh | Cơ hội đã liên hệ | Báo giá gửi khách qua email; cơ hội sang giai đoạn Đã báo giá | CRM › Cơ hội › Báo giá mới › Gửi qua email |
| T07 | Gọi nhắc báo giá | Kinh doanh | Quá 3 ngày khách chưa trả lời báo giá | Hoạt động Gọi điện (rule R2 tạo) đã hoàn thành; quay lại chờ khách phản hồi | CRM › Cơ hội › Hoạt động (Gọi điện) › Đánh dấu xong |
| T08 | Xác nhận đơn bán | Kinh doanh | Khách đồng ý báo giá (nhánh Đồng ý) | Đơn bán đã xác nhận; cơ hội được bấm Đánh dấu thắng (giai đoạn Thắng) | Bán hàng › Báo giá › Xác nhận; CRM › Cơ hội › Đánh dấu thắng |
| T09 | Chuẩn bị đơn | Cửa hàng | Đơn bán đã xác nhận | Phiếu giao hàng sẵn sàng (đã kiểm tra hàng) | Tồn kho › Phiếu giao hàng › Kiểm tra hàng sẵn có |
| T10 | Giao đơn | Cửa hàng | Phiếu giao hàng sẵn sàng | Phiếu giao hàng đã xác nhận (Hoàn tất) | Tồn kho › Phiếu giao hàng › Xác nhận |
| T11 | Xuất hóa đơn | Kinh doanh | Đơn đã giao | Hóa đơn đã vào sổ (Posted), gửi khách, đã ghi nhận thanh toán | Bán hàng › Đơn bán › Tạo hóa đơn › Xác nhận › Gửi › Ghi nhận thanh toán |
| T12 | Gửi khảo sát hài lòng | Chăm sóc khách hàng | Hóa đơn đã thanh toán | Tin nhắn khảo sát gửi khách trong chatter của đơn bán | Bán hàng › Đơn bán › Gửi tin |
| T13 | Tạo ticket khiếu nại | Chăm sóc khách hàng | Khách trả lời khảo sát không hài lòng (nhánh Không) | Ticket khiếu nại mới trong team Chăm sóc khách hàng | Helpdesk › Ticket mới |
| T14 | Ghi lý do thất bại | Kinh doanh | Khách từ chối báo giá (nhánh Từ chối) | Cơ hội Mất, có lý do (ví dụ Giá cao) và Closing Note | CRM › Cơ hội › Mất |
| T15 | Gửi ưu đãi nuôi dưỡng | Marketing | Hết thời hạn chờ 30 ngày (timer P30D) | Cơ hội được khôi phục, gắn thẻ "Nuôi dưỡng lại", email ưu đãi đã gửi | CRM › Cơ hội đã mất › Khôi phục, Thẻ, Gửi tin |

**Ghi chú thực hiện trên Odoo:**
- Đánh dấu Mất sẽ lưu trữ cơ hội và xóa các hoạt động đang có. Vì vậy hoạt động hẹn 30 ngày được tạo **sau** khi đánh Mất ở T14.
- Vì hạn nộp, T15 được chạy mô phỏng trước khi hết 30 ngày.
- Cơ hội khôi phục ở T15 là cơ hội mở, nên phải đủ điều kiện A9: ngày chốt dự kiến từ 14/12/2026, có hoạt động còn hạn, doanh thu dự kiến lớn hơn 0, có nhân viên kinh doanh và sales team.
- Ở T08, xác nhận đơn bán không tự chuyển cơ hội sang Thắng; phải bấm Đánh dấu thắng trên cơ hội.

### 2.4. Thực hiện quy trình trên Odoo

Chạy 3 luồng để phủ mọi nhánh của các gateway. Mỗi task chụp ít nhất 1 ảnh, chú thích bắt đầu bằng mã task. Ảnh phải thấy URL database và tên user.

| Luồng | Lead | Đường đi |
|---|---|---|
| A | Tiệc tất niên 60 suất - B2 | T01 → T02 → T03 → Có → T05 → T06 → (quá 3 ngày) T07 → khách phản hồi → Đồng ý → T08 → T09 → T10 → T11 → T12 → Không hài lòng → T13 |
| B | Hỏi thử giá pizza - B2 | T02 → T03 → Không → T04 (lý do "Không có nhu cầu") |
| C | Tiệc sinh nhật 30 suất - B2 | T02 → T03 → Có → T05 → T06 → khách phản hồi → Từ chối → T14 → (chờ 30 ngày) → T15 |

Nhánh Có của gateway "Khách hài lòng?": lấy một đơn bán đã giao và đã có hóa đơn khác trong dataset, gửi tin khảo sát (T12) và ghi nhận khách trả lời hài lòng; không tạo ticket.

Ở bước T05, chọn **Liên kết với khách hàng có sẵn** và dùng một công ty trong dataset (email `*.example.com`), để khách của quy trình đúng quy ước email của đề.

[Chèn ảnh theo thứ tự: Hình 3. T01 Đăng ưu đãi đặt tiệc ... Hình 17. T15 Gửi ưu đãi nuôi dưỡng.]

### 2.5. Bản ghi đã dùng

**Bảng 6. Bản ghi dùng để chạy quy trình** (điền tên thật sau khi chạy)

| Loại bản ghi | Tên bản ghi trên Odoo | Task/nhánh liên quan |
|---|---|---|
| Trang ưu đãi | [tên trang website] | T01 |
| Khách hàng | [công ty dataset dùng ở luồng A và C] | T05 |
| Lead (nhánh Không) | Hỏi thử giá pizza - B2 | T02, T03, T04, nhánh Không |
| Cơ hội (nhánh chốt được) | Tiệc tất niên 60 suất - B2 | T02–T08, nhánh Có và Đồng ý |
| Cơ hội (nhánh thất bại) | Tiệc sinh nhật 30 suất - B2 | T02–T06, T14, T15, nhánh Từ chối |
| Báo giá/đơn bán | [S000xx của luồng A] | T06–T12 |
| Phiếu giao hàng | [WH/OUT/xxxxx] | T09, T10 |
| Hóa đơn | [INV/2026/xxxxx] | T11 |
| Ticket khiếu nại | [tên ticket] | T13, nhánh Không hài lòng |
| Đơn bán nhánh hài lòng | [S000xx đơn khác] | T12, nhánh Có hài lòng |

---

## Tài liệu tham khảo cho B1
- Doanh Nhân. (2014, August 26). Domino's và mục tiêu số 1 [Phỏng vấn ông Steven F. Pizziol]. Brands Vietnam. https://www.brandsvietnam.com/5016-Domino-s-va-muc-tieu-so-1
- Statista. (2019). Topic: Domino's pizza. https://www.statista.com/topics/1688/dominos-pizza/
- T. A. (2024, ngày 14 tháng 4). Cửa hàng Domino's Pizza đầu tiên khai trương tại Khánh Hòa. HTV. https://htv.vn/doanhnhansaigon/cua-hang-domino-s-pizza-dau-tien-khai-truong-tai-khanh-hoa-310498.html
- Nhóm 03. (2026). Khảo sát khách hàng Domino's Pizza [Dữ liệu Google Form, 51 phản hồi].
