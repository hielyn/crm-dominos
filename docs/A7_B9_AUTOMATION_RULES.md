# A7 / B9 · Thiết kế 5 automation rule trên Lead/Opportunity
A làm trên database, C dùng bảng này cho B9 (và đưa pain point vào B1). Tên giai đoạn, tag, team theo `docs/CAU_HINH_A1_A2.md`.

## Ràng buộc của đề và cách bảng này đáp ứng
| Yêu cầu | Đáp ứng |
|---|---|
| 5 rule, model Lead/Opportunity (`crm.lead`) | R1-R5 |
| ≥4 loại trigger, ≥1 theo thời gian, ≥1 Stage is set to | On creation (R1), Stage is set to (R2, R5), Tag is added (R3), Based on date field (R4): **4 loại** |
| ≥4 loại hành động | Create Activity, Add Followers, Update Record, Send Email: **4 loại** |
| ≥1 rule nhiều hành động | R1 (2 hành động), R5 (2 hành động) |
| Rule nào cũng có domain | cột "Điều kiện (domain)" |
| Không Execute Code | không rule nào dùng |
| Tên không kết thúc bằng MSSV | tên bên dưới |
| Mỗi rule gắn 1 pain point B1 | cột "Pain point" |

Mọi domain đều có thêm điều kiện **Name not contains `2452`**, để rule nhóm không chạy vào bản ghi phần cá nhân (tên kết thúc ` - 2452xxxx`) và không lẫn với rule C7 của từng người.

## Pain point đề xuất cho B1 (C chỉnh số liệu, ghi rõ giả định)
| Mã | Pain point | KPI (trước → mục tiêu) |
|---|---|---|
| PP1 | Yêu cầu đặt tiệc (web, hotline) để 1-2 ngày mới có người gọi lại, khách đặt chỗ khác | Thời gian liên hệ đầu tiên ~24 giờ → ≤ 4 giờ; tỷ lệ lead được gọi trong ngày ~50% → ≥ 90% |
| PP2 | Gửi báo giá xong không theo dõi, cơ hội trôi qua ngày chốt mà không ai nhắc | Tỷ lệ cơ hội quá Expected Closing chưa chốt ~30% → ≤ 10% |
| PP3 | Đơn tiệc giá trị lớn không được ưu tiên, quản lý không nắm | Tỷ lệ thắng đơn ≥ 10 triệu ~40% → ≥ 60% |
| PP4 | Khách đặt tiệc xong không được cảm ơn, hỏi thăm, ít quay lại | Tỷ lệ khách đặt lại trong 6 tháng ~15% → ≥ 30% |
| PP5 | Phản hồi, khiếu nại xử lý chậm (dùng cho B10, Helpdesk) | xem `docs/LO_TRINH.md` mục 8 |

## Bảng 5 rule
| # | Tên rule | Trigger | Điều kiện (domain) | Hành động | Pain point |
|---|---|---|---|---|---|
| R1 | Phân công gọi lead đặt tiệc mới | **On creation** | Type = Lead; Sales Team = Đơn tiệc B2B; Name not contains `2452` | (1) **Create Activity**: loại Call, tóm tắt "Gọi xác nhận yêu cầu đặt tiệc", hạn 0 ngày (trong ngày), giao cho Salesperson (user field `user_id`)<br>(2) **Add Followers**: Hà Yến Linh (trưởng nhóm Đơn tiệc B2B) | PP1 |
| R2 | Nhắc theo dõi báo giá đã gửi | **Stage is set to** "Đã báo giá" | Type = Opportunity; Expected Revenue > 0; Name not contains `2452` | **Create Activity**: loại Call, "Gọi hỏi phản hồi báo giá", hạn 2 ngày, giao cho Salesperson | PP2 |
| R3 | Ưu tiên đơn tiệc giá trị lớn | **Tag is added** "Đơn lớn" | Expected Revenue ≥ 10.000.000; Name not contains `2452` | **Update Record**: Priority = Very High (3 sao) | PP3 |
| R4 | Nhắc chốt cơ hội sắp đến ngày tiệc | **Based on date field**: Expected Closing, **7 ngày trước** (Delay 7 Days, chọn *before*; bản nào không có ô before/after thì nhập -7) | Type = Opportunity; Stage ≠ Thắng; Expected Revenue > 0; Name not contains `2452` | **Create Activity**: loại To-Do, "Chốt cơ hội trước ngày tiệc", hạn 3 ngày, giao cho Salesperson | PP2 |
| R5 | Cảm ơn và hẹn chăm sóc khách sau khi chốt tiệc | **Stage is set to** "Thắng" | Type = Opportunity; Customer is set; Customer › Email is set; Name not contains `2452` | (1) **Send Email**: mẫu "Domino's cảm ơn quý khách đã đặt tiệc" gửi tới khách<br>(2) **Create Activity**: loại Call, "Gọi hỏi thăm sau tiệc", hạn 3 ngày, giao cho Salesperson | PP4 |

Hai rule tích hợp **không thuộc 5 rule này** và không đưa vào bảng B9: rule On webhook nhận form WordPress (`integrations/odoo-rules/README.md`, có Execute Code), rule Send Webhook Notification khi sang Won gửi n8n (`integrations/n8n/B5_chuc_mung_won.md`).

## Cách tạo (Odoo 20, giao diện có thể khác chút)
CRM › Configuration › Automation Rules (hoặc Settings › Technical › Automation Rules, cần Developer mode) › New:
1. Model: **Lead/Opportunity**. Name: đúng tên trong bảng.
2. Trigger: chọn theo bảng. Stage is set to / Tag is added thì chọn thêm giai đoạn hoặc tag ở ô hiện ra.
3. Điều kiện: ô **Apply on** (domain) › Edit Domain › thêm từng điều kiện.
4. Actions To Do › Add an action › chọn loại. Create Activity: chọn Activity Type, Summary, Due Date In, Assigned to "Dynamic User (based on record)" với field Salesperson.
5. R5 cần mẫu email trước: Settings › Technical › Email › Templates › New (Model Lead/Opportunity), Subject "Domino's cảm ơn quý khách đã đặt tiệc", To (Partners) `{{ object.partner_id.id }}`, nội dung ngắn có `{{ object.partner_id.name }}`. Trong action Send Email chọn mẫu này, gửi dạng Email.

## Thứ tự làm và lưu ý
1. **Làm R4 đầu tiên.** Rule theo thời gian chạy bằng cron (có thể trễ vài giờ). Lần chạy đầu tiên quét mọi cơ hội có (Expected Closing − 7 ngày) đã qua: các cơ hội mở chốt ngày 14-16/12 của dữ liệu A4 sẽ được tạo activity ngay ở lần cron đầu, đủ cho B9.
2. **R1 và R5 tạo sau khi Lan import xong và đã đánh Won xong.** Nếu tạo trước, import 54 lead sẽ sinh hàng loạt activity (R1), và 10 cơ hội Won sẽ gửi 10 email (R5). Email khách đều là `*.example.com` nên chỉ bị trả về, nhưng không cần thiết.
3. **A9:** activity do rule tạo cũng tính. Trước hạn nộp, Mark Done hoặc dời hạn các activity sắp quá hạn để không cái nào quá hạn quá 7 ngày.
4. Trong lúc thử có thể bật Log Calls (nếu có), xong thì tắt.

## Kịch bản thử cho B9 (mỗi rule 1 lần thỏa, 1 lần không thỏa)
Tên bản ghi không có MSSV (đây là phần nhóm). Ghi tên bản ghi vào bảng B9, chụp chatter hoặc tab Activities.
| Rule | Thỏa điều kiện → có kết quả | Không thỏa → không có gì |
|---|---|---|
| R1 | Tạo lead "Tiệc tất niên Công ty Minh Phát", team Đơn tiệc B2B → có activity Call, Yến Linh là follower | Tạo lead "Đặt pizza văn phòng Hòa Bình", team Online → không có activity |
| R2 | Kéo cơ hội "Tiệc tất niên Công ty Minh Phát" (Expected Revenue 15.000.000) sang Đã báo giá → activity "Gọi hỏi phản hồi báo giá" | Kéo cơ hội có Expected Revenue = 0 sang Đã báo giá → không có activity |
| R3 | Gắn tag Đơn lớn cho cơ hội 15.000.000 → Priority thành 3 sao | Gắn tag Đơn lớn cho cơ hội 3.000.000 → Priority không đổi |
| R4 | Cơ hội mở có Expected Closing ≤ 7 ngày tới (ví dụ 14/12/2026) → sau lần cron có activity "Chốt cơ hội trước ngày tiệc" | Cơ hội đã ở Thắng, Expected Closing tháng 11 → không có activity; hoặc cơ hội chốt tháng 01/2027 → chưa có |
| R5 | Chuyển cơ hội có khách và email sang Thắng → chatter có email cảm ơn và activity "Gọi hỏi thăm sau tiệc" | Chuyển cơ hội không có Customer sang Thắng → không có email, không có activity |

**Dọn sau khi thử (để không mất điểm A9):**
- A9d đòi mỗi cơ hội Won có ≥1 đơn xác nhận tạo từ chính cơ hội đó. Lần thử R5 "thỏa" nên dùng cơ hội đã có báo giá tạo từ nó và đã Confirm. Lần thử "không thỏa": chụp xong thì kéo cơ hội về Thương lượng, hoặc đánh Lost có lý do.
- Cơ hội thử R2 với Expected Revenue = 0: chụp xong thì sửa Expected Revenue > 0, vì cơ hội mở phải có Expected Revenue > 0.
- Mọi cơ hội thử còn mở cần Salesperson, sales team, Expected Closing từ 14/12/2026 và 1 activity kế tiếp còn hạn.
