# Kịch bản video B11, đoạn 1: B1 và B2 (Phạm Phương Ái Linh, 24520967)

- Database quay: `https://uit-crm-domino-demo.odoo.com` (bản sao để demo, không ảnh hưởng database chính `uit-crm-dominos`).
- **Thời lượng: tối đa 5 phút.** Cả nhóm cần dưới 14 phút: Ái Linh 5:00, Yến Linh B5–B7 khoảng 4:30, Lan B8 khoảng 2:30, Yến Linh B10 khoảng 2:00.
- Thứ tự ghép: Ái Linh (B1, B2) → Yến Linh (B5, B6, B7) → Lan (B8) → Yến Linh (B10).
- Cả 3 luồng đi từ T01: T01 (ưu đãi trên trang Đặt tiệc) là bước chung, sau đó mỗi luồng có lead riêng ở T02.
- T02 dùng **email alias** `dattiec@uit-crm-domino-demo.odoo.com` của đội Đơn tiệc B2B: khách gửi email là Odoo tự tạo lead (cấu hình ở A3, nêu trong P1). Form WordPress không dùng được vì form đang gửi về database chính.
- Trên database demo, 3 rule webhook (Form WordPress, Won gửi n8n, CSKH ảo) đang lưu trữ. Quay xong báo bật lại.

## Bảng thời gian

| Cảnh | Nội dung | Bắt đầu | Kết thúc | Dài |
|---|---|---|---|---|
| 1 | B1: case, vấn đề, app | 0:00 | 0:45 | 45 giây |
| 2 | Sơ đồ BPMN | 0:45 | 1:05 | 20 giây |
| 3 | T01 ưu đãi + T02 khách gửi 3 email đặt tiệc | 1:05 | 1:35 | 30 giây |
| 4 | Luồng A Phú Gia (T03–T12) | 1:35 | 3:40 | 2 phút 05 |
| 5 | Luồng B Trần Văn Minh (T03, T04) | 3:40 | 4:00 | 20 giây |
| 6 | Luồng C Hải Đăng (T03, T05, T06, T13, T14) | 4:00 | 4:50 | 50 giây |
| 7 | Kết | 4:50 | 5:00 | 10 giây |

## 5 quy tắc giữ đúng giờ

1. **Nói trong lúc bấm**, không dừng tay để nói. Mỗi câu thoại được viết để đọc đúng lúc đang làm bước đó.
2. **Soạn sẵn 3 email nháp và 3 tab** trước khi quay (Phần 0). Trong video chỉ bấm Gửi.
3. **Không đọc hết bảng trong Doc.** Chỉ nói tên 5 vấn đề, người xem tự nhìn số.
4. **Cắt chỗ chờ tải trang khi ghép** (Clipchamp: Tách rồi xóa đoạn chết). Không tua nhanh đoạn có tiếng nói.
5. **Bấm giờ khi tập.** Cuối cảnh 4 mà quá 3:50 thì bỏ câu nói ở T09–T10, chỉ thao tác.

Tốc độ đọc chuẩn khoảng 3 tiếng (âm tiết) mỗi giây. Số trong ngoặc sau lời thoại là số giây đọc ước tính.

---

## Phần 0. Chuẩn bị (không quay, khoảng 10 phút)

1. **T01:** nhờ Yến Linh quay sẵn 10 giây trang `http://localhost:8082/dat-tiec/` có dòng "Ưu đãi tiệc cuối năm: giảm 10% cho đơn từ 30 suất" (chỉ cuộn trang, không gửi form) và gửi file cho bạn. Không kịp thì dùng ảnh `H2-01_T01_uu_dai_trang_dat_tiec.jpg` trên Drive "Hình".
2. Chrome profile **School**, phóng to, zoom 90%. Mở 4 tab:
   1. Doc mục **1.3** (Bảng 3).
   2. Ảnh BPMN `H2_BPMN_Nhom03_QuyTrinh_LeadDenChamSocSauBan.png` trên Drive.
   3. Gmail của bạn với **3 email nháp** (xem bảng dưới).
   4. `https://uit-crm-domino-demo.odoo.com/odoo/crm`.
3. Soạn 3 email nháp, người nhận đều là `dattiec@uit-crm-domino-demo.odoo.com`:

| Luồng | Tiêu đề (thành tên lead) | Nội dung |
|---|---|---|
| A | `Đặt tiệc 40 suất - Công ty CP Xây dựng Phú Gia` | `Công ty cần đặt tiệc cuối năm 40 suất ngày 20/12, nhờ báo giá.` |
| B | `Đặt tiệc 2 suất - Trần Văn Minh` | `Cho mình hỏi giá tiệc 2 suất.` |
| C | `Đặt tiệc 30 suất - Công ty TNHH Thương mại Hải Đăng` | `Công ty cần tiệc họp mặt 30 suất, nhờ gửi báo giá.` |

4. **Gửi thử 1 email trước** để biết lead hiện trong bao lâu (Odoo nhận mail thường mất vài giây đến 1 phút). Thử xong không cần xóa lead thử.
5. Email gửi đi là email thật của bạn, sẽ hiện trong lead và trong video. Khi ghép, làm mờ địa chỉ này (Clipchamp: Hiệu ứng › Làm mờ, đặt lên vùng email), hoặc gửi từ một Gmail phụ không cần che.
6. Không chọn liên hệ có email thật làm khách ở các bước sau: Hà Yến Linh, Trần Hoàng Ngọc Lan, Phạm Phương Ái Linh, "Khách thử A3 - 24520967", "Yến Linh test". Luồng A, C sẽ liên kết sang Phú Gia và Hải Đăng (email `example.com`), luồng B không cần khách.
7. Tập hết 1 lần có bấm giờ (database demo, không cần dọn).
8. Bật Không làm phiền, tắt Zalo, đeo tai nghe có mic.
9. `Win` + `Shift` + `R`, chọn vùng Chrome, bật micro, **Start**, đếm thầm 2 giây rồi nói.

---

## Cảnh 1. B1 (0:00–0:45, tab Doc)

**[Màn hình]** Doc mục 1.3.

**[Nói]** "Em là Phạm Phương Ái Linh, MSSV 24520967, trình bày B1 và B2. Nhóm chọn Domino's Pizza với hai kênh: đơn tiệc B2B giá trị lớn và kênh Online nhiều khách. Khảo sát 51 khách cho thấy hơn nửa số đơn đi qua app giao đồ ăn, nên Domino's không giữ được dữ liệu khách." (18 giây)

**[Màn hình]** Cuộn tới Bảng 3.

**[Nói]** "Nhóm xác định 5 vấn đề, mỗi vấn đề có KPI: gọi lại khách đặt tiệc chậm, báo giá không ai theo dõi, đơn lớn không được ưu tiên, khách không được chăm sóc sau bán, và khiếu nại xử lý chậm." (15 giây)

**[Màn hình]** Cuộn tới Bảng 4.

**[Nói]** "Giải pháp dùng Odoo 20 với CRM, Bán hàng, Hóa đơn, Tồn kho, Helpdesk và Studio." (7 giây)

---

## Cảnh 2. BPMN (0:45–1:05, tab ảnh)

**[Màn hình]** Rê chuột qua 4 lane, rồi 3 gateway.

**[Nói]** "Quy trình B2 là đơn tiệc B2B từ lead đến chăm sóc sau bán: 4 lane, 14 task và 3 gateway: khách có nhu cầu không, có đồng ý báo giá không, có hài lòng không. Em chạy 3 luồng phủ đủ các nhánh." (17 giây)

---

## Cảnh 3. T01 và T02 (1:05–1:35)

**[Màn hình]** Clip 10 giây trang Đặt tiệc của Yến Linh (hoặc ảnh H2-01), ghép vào khi dựng.

**[Nói]** "T01: marketing đăng ưu đãi giảm 10% cho tiệc từ 30 suất trên trang Đặt tiệc." (6 giây)

**[Màn hình]** Tab Gmail › mở lần lượt 3 nháp › **Gửi** từng email. Chuyển tab Odoo › menu **Lead** › bấm tải lại tới khi thấy 3 lead mới. Mở lead Phú Gia, chỉ chatter.

**[Nói]** "T02: ba khách gửi email yêu cầu đặt tiệc vào địa chỉ dattiec của đội Đơn tiệc. Odoo tự tạo ba lead, và rule R1 giao ngay việc gọi khách trong ngày." (11 giây)

Nếu lead chưa hiện kịp: vẫn để máy quay, chờ rồi cắt đoạn chờ khi ghép.

---

## Cảnh 4. Luồng A: Phú Gia (1:35–3:40, tab Odoo)

| Mốc | Màn hình (vừa bấm vừa nói) | Nói |
|---|---|---|
| 1:35 | **T03.** Lead Phú Gia › hoạt động Gọi › **Hoàn tất**, ghi `Khách cần 40 suất ngày 20/12`. **T05.** **Chuyển thành cơ hội** › chọn **Liên kết tới khách hàng hiện có**, gõ chọn **Công ty CP Xây dựng Phú Gia** › **Tạo cơ hội**. | "Luồng A: gọi xác nhận khách Phú Gia có nhu cầu thật, chuyển lead thành cơ hội gắn với khách có sẵn." (8 giây) |
| 1:55 | **T06.** **Báo giá mới** › thêm `SP002`, số lượng `40` › **Gửi** › kiểm tra người nhận là email `example.com` của Phú Gia › **Gửi**. Breadcrumb về cơ hội › bấm **Đã báo giá**. Chỉ chatter. | "Lập báo giá 40 suất và gửi email cho khách. Khi sang Đã báo giá, rule R2 tự đặt lịch gọi nhắc sau 2 ngày." (9 giây) |
| 2:20 | **T07.** Hoạt động gọi nhắc › **Hoàn tất**, ghi `Khách đồng ý`. | "Quá 2 ngày chưa trả lời thì gọi nhắc, khách đồng ý." (4 giây) |
| 2:30 | **T08.** Nút **Báo giá** › **Xác nhận**. Breadcrumb về cơ hội › **Đạt**. Chỉ chatter. | "Xác nhận đơn bán và đánh dấu thắng. Rule R5 tự gửi email cảm ơn và hẹn gọi hỏi thăm." (7 giây) |
| 2:50 | **T09.** Mở đơn bán › **Giao hàng** › **Xác nhận**. **T10.** Về đơn bán › **Tạo hóa đơn** › **Tạo hóa đơn** › **Xác nhận** › **Thanh toán** › **Tạo thanh toán**. | "Cửa hàng giao hàng, sau đó xuất hóa đơn và ghi nhận thanh toán." (5 giây) |
| 3:15 | **T11.** Về đơn bán › **Gửi tin** `Anh/chị chấm tiệc từ 1 đến 5 giúp Domino's nhé.` › Gửi. CRM › **Phản hồi khách hàng** › **Mới**: Phú Gia, loại Khiếu nại, mức **2** › Lưu. | "Gửi khảo sát hài lòng, khách chấm 2 điểm." (3 giây) |
| 3:30 | **T12.** **Hỗ trợ** › **Phiếu hỗ trợ** › **Mới**: `Khiếu nại tiệc 40 suất - Phú Gia`, bộ phận **CSKH** (không chọn "Chăm sóc khách hàng"), khách Phú Gia › Lưu. | "Khách không hài lòng nên tạo phiếu khiếu nại trên Helpdesk." (4 giây) |

---

## Cảnh 5. Luồng B: Trần Văn Minh (3:40–4:00)

**[Màn hình]** **Lead** › mở `Đặt tiệc 2 suất - Trần Văn Minh` › hoạt động Gọi › **Hoàn tất**, ghi `Chỉ hỏi giá` › nút **Mất** › lý do **Không có nhu cầu** › xác nhận.

**[Nói]** "Luồng B: gọi thì khách Trần Văn Minh chỉ hỏi giá, không có nhu cầu thật, nên lead được đánh dấu mất với lý do Không có nhu cầu." (8 giây)

---

## Cảnh 6. Luồng C: Hải Đăng (4:00–4:50)

**[Màn hình]** **Lead** › mở `Đặt tiệc 30 suất - Công ty TNHH Thương mại Hải Đăng` › hoạt động Gọi › **Hoàn tất** › **Chuyển thành cơ hội** (liên kết khách **Hải Đăng** có sẵn) › **Báo giá mới** › `SP001`, số lượng `30` › **Gửi** › **Gửi**.

**[Nói]** "Luồng C: khách Hải Đăng có nhu cầu, chuyển thành cơ hội và gửi báo giá 30 suất." (6 giây)

**[Màn hình]** Breadcrumb về cơ hội › **Mất** › lý do **Giá cao**, ghi chú `Khách chọn nơi rẻ hơn` › xác nhận › nút **Báo giá** › **Hủy**.

**[Nói]** "Khách từ chối vì giá cao, cơ hội ghi lý do mất và báo giá bị hủy." (5 giây)

**[Màn hình]** Pipeline › bộ lọc **Đã mất** › mở Hải Đăng › **Khôi phục** › thẻ **Nuôi dưỡng lại** › Lưu › **Gửi tin** `Domino's tặng anh/chị ưu đãi giảm 10% cho tiệc từ 30 suất.` › Gửi.

**[Nói]** "Sau 30 ngày, marketing khôi phục cơ hội, gắn thẻ Nuôi dưỡng lại và gửi ưu đãi cho khách." (6 giây)

---

## Cảnh 7. Kết (4:50–5:00)

**[Màn hình]** Về pipeline CRM.

**[Nói]** "Ba luồng đã đi đủ các nhánh của quy trình trên Odoo. Mời bạn Yến Linh trình bày phần B5." (5 giây)

Bấm **Stop**.

---

## Sau khi quay

1. Xem lại: tổng dưới 5:00; email thật của bạn đã làm mờ; không lộ API key, URL webhook.
2. Clipchamp: chèn clip T01 vào đầu cảnh 3, cắt chỗ chờ tải trang và chờ email, xuất 1080p.
3. Nói vấp một cảnh thì quay lại riêng cảnh đó rồi ghép.
4. Đổi tên file `Doan1_B1_B2_AiLinh.mp4`, gửi người ghép.
5. Báo để bật lại 3 rule webhook trên database demo.
