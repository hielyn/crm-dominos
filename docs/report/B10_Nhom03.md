# Nội dung B10 cho báo cáo (C - Phạm Phương Ái Linh)

Nguồn thiết kế: `docs/LO_TRINH.md` mục 8, `integrations/n8n/B10_cskh_ao.md`, `integrations/n8n/B10_giam_sat.md`, `integrations/n8n/prompt_cskh_ao.md`. Workflow n8n do Hà Yến Linh dựng. Số liệu ticket đối chiếu trực tiếp với database `uit-crm-dominos.odoo.com` ngày 11/12/2026. Mã pain point lấy từ B1, mục 1.3.

## B10. Đề xuất khác biệt, có giá trị cho khách hàng

### 10.1. Đề xuất

**Tên đề xuất:** hai nhân viên ảo (AI agent) cho bộ phận Chăm sóc khách hàng: "CSKH ảo" và "Giám sát chất lượng".

**Pain point giải quyết:** P5 ở B1. Phản hồi và khiếu nại (giao trễ, sai món, pizza nguội, thái độ nhân viên) được xử lý chậm và không đồng đều. Khảo sát cho thấy 80,4% khách (37/46) bắt đầu không hài lòng khi đơn trễ từ 30 phút trở xuống, và 19,6% muốn được xin lỗi, liên hệ ngay. Hiện tại thời gian phản hồi đầu tiên khoảng 24 giờ, chỉ khoảng 50% ticket được giải quyết trong 24 giờ (giả định ở Bảng 3).

**Vì sao khác các phần đã làm:**
- B7 (model "Phản hồi khách hàng" làm bằng Studio) chỉ lưu lại phản hồi; nhân viên vẫn phải tự đọc, tự phân loại, tự viết câu trả lời.
- B9 (5 automation rule) chạy theo điều kiện cố định trên trường có cấu trúc (giai đoạn, doanh thu, thẻ). Rule không đọc được nội dung khách viết tự do, nên không biết khiếu nại nào gay gắt, thuộc loại gì.
- B8 (dashboard) cho thấy số liệu nhưng không tự nhắc ai.
- B10 đọc hiểu nội dung tự do của khách, soạn sẵn câu trả lời theo chính sách đền bù, và chủ động nhắc khi ticket bị bỏ quên. Đây là phần việc trước đây chỉ nhân viên làm được.

**Nhân viên ảo 1 "CSKH ảo"** (chạy ngay khi có ticket mới ở team Chăm sóc khách hàng):
- Skill A, phân loại: loại phản hồi (Giao trễ, Sai món, Chất lượng món, Thái độ nhân viên, Góp ý), mức độ (thấp, trung bình, cao, khẩn cấp), cảm xúc, tóm tắt một câu.
- Skill B, soạn trả lời nháp: 3–5 câu, xin lỗi đúng vấn đề, nêu cách khắc phục theo chính sách đền bù của cửa hàng, không hứa ngoài chính sách, không bịa mã đơn.
- Skill C, đề xuất bước tiếp cho nhân viên: gọi lại trong bao lâu, tặng voucher bao nhiêu, có cần báo quản lý ca.
- Kết quả ghi vào Odoo: đặt Mức độ ưu tiên, gắn thẻ loại phản hồi, ghi log note "CSKH ảo đề xuất". Ca mức cao trở lên báo nhóm Telegram.
- Agent **không tự gửi cho khách**. Nhân viên đọc bản nháp, sửa nếu cần rồi tự bấm Gửi tin.

**Nhân viên ảo 2 "Giám sát chất lượng"** (chạy 8:00 mỗi ngày):
- Tìm việc bị bỏ quên: ticket đang mở quá 4 giờ chưa có tin gửi khách (X1); ticket ưu tiên cao chưa giao người (X2); khách phản ánh từ 2 lần trong 30 ngày (X3).
- Tính 4 chỉ số: thời gian phản hồi đầu tiên trung bình (Y1), tỷ lệ ticket đóng trong 24 giờ (Y2), tỷ lệ ticket mức cao (Y3), số ticket đang trễ (Y4).
- Gửi tin tổng hợp kèm 2–3 câu nhận xét do AI viết lên nhóm Telegram; tạo hoạt động "Giám sát: phản hồi khách ngay" cho người phụ trách từng ticket trễ.

### 10.2. Hiện thực trên Odoo

**Kiến trúc:** Odoo Helpdesk › automation rule (Khi tạo, hành động Send Webhook Notification) › n8n › mô hình AI Groq › ghi ngược vào Odoo bằng API JSON-2 › Telegram.

**Bảng [B10-1]. Thành phần của hai nhân viên ảo**

| Thành phần | Cấu hình |
|---|---|
| Helpdesk team | "Chăm sóc khách hàng" (Customer Care, id 1). Ticket cá nhân C6 nằm ở team CSKH (id 2) nên agent không xử lý. |
| Thẻ loại phản hồi | Giao trễ, Sai món, Chất lượng món, Thái độ nhân viên, Góp ý |
| Automation rule | "CSKH ảo: gửi ticket mới sang n8n": model Helpdesk Ticket, trigger Khi tạo, domain Helpdesk Team = Chăm sóc khách hàng, hành động Send Webhook Notification. Rule này không thuộc 5 rule Lead ở B9. |
| Workflow 1 "B10 CSKH ao" (n8n) | Webhook › đọc lại ticket (`helpdesk.ticket/read`) › AI Agent (Groq, `llama-3.3-70b-versatile`, temperature 0.3, trả JSON cố định) › Code › `helpdesk.ticket/write` (priority, tag) › `helpdesk.ticket/message_post` (log note) › IF mức cao › Telegram |
| Workflow 2 "B10 Giam sat" (n8n) | Schedule 8:00 › `helpdesk.ticket/search_read` › `mail.message/search_read` (tin đã gửi khách) › Code tính X1–X3, Y1–Y4 › AI viết nhận xét › Telegram › `activity_schedule` nhắc từng ticket trễ |
| Mô hình AI | Groq API bản miễn phí. Gemini bị loại vì key tạo bằng email trường báo lỗi 403 "free tier is not available". |
| Bảo mật | Groq API key, Odoo API key, bot token Telegram để trong Credentials của n8n, không nằm trong file workflow. Ảnh minh chứng che URL webhook, chat ID và key. Chỉ gửi dữ liệu khách hư cấu cho AI. |

**Chạy thử trên database** (ngày 11/12/2026, giờ Việt Nam):

**Bảng [B10-2]. Kết quả chạy thử nhân viên ảo 1**

| Ticket | Nội dung khách viết | Kết quả agent ghi vào Odoo |
|---|---|---|
| #5 "Pizza giao trễ 50 phút, bánh nguội" (khách Bùi Khánh Dung), tạo 15:50 | "Đây là lần thứ 2 trong tháng tôi nhận pizza trễ gần 1 tiếng, bánh nguội ngắt. Rất thất vọng." | Loại Giao trễ, mức cao, cảm xúc tiêu cực; Mức độ ưu tiên High; thẻ Giao trễ; log note có trả lời nháp xin lỗi, đề xuất voucher 50.000đ sau khi xác nhận mã đơn và báo quản lý ca; mức cao nên đi nhánh báo Telegram (chụp tin Telegram để xác nhận) |
| #6 "Góp ý về tương ớt" (khách Công ty CP Bất động sản Sông Hồng), tạo 16:15 | "Nhân viên giao hàng rất lịch sự và đúng giờ. Mong cửa hàng gửi thêm tương ớt cho đơn lớn." | Loại Góp ý, mức thấp, cảm xúc trung tính; Mức độ ưu tiên giữ Low; thẻ Góp ý; log note có trả lời nháp cảm ơn; không báo Telegram. Log note ghi lúc 16:15:46, 7 giây sau khi tạo ticket |

Ghi chú: log note của ticket #5 còn ghi nguồn "Gemini" do chạy lúc workflow đang chuyển sang Groq. Khi chụp minh chứng nên tạo thêm một ticket khiếu nại mới để log note ghi "AI Groq" thống nhất.

![Hình 10.1](../screenshots/B10_Nhom03/H10-01_rule_CSKH_ao_gui_n8n.jpg)
**Hình 10.1.** Rule "CSKH ảo: gửi ticket mới sang n8n" trên Odoo (tác vụ webhook thu gọn, không hiện URL)

[CHƯA CÓ ẢNH: Yến Linh chụp workflow 1 trên n8n và một lần chạy thành công, lưu tên `H10-02_n8n_workflow_1.jpg`]
**Hình 10.2.** Workflow 1 "CSKH ảo" trên n8n và một lần chạy thành công

![Hình 10.3](../screenshots/B10_Nhom03/H10-04_phieu_00005_giao_tre_log_note.jpg)
**Hình 10.3.** Phiếu #00005: mức ưu tiên cao, thẻ Giao trễ, log note "CSKH ảo đề xuất" lúc 16:08 (tiêu đề log note ghi Gemini, khác với Groq ở phiếu #00006)

![Hình 10.4](../screenshots/B10_Nhom03/H10-05_phieu_00006_gop_y_log_note.jpg)
**Hình 10.4.** Phiếu #00006: thẻ Góp ý, log note "CSKH ảo đề xuất"

[CHƯA CÓ ẢNH: Yến Linh chụp tin Telegram báo phiếu mức cao (che chat ID), lưu tên `H10-06_telegram_canh_bao.jpg`]
**Hình 10.5.** Tin Telegram báo phiếu mức cao (đã che chat ID)

[CHƯA CÓ ẢNH: Yến Linh chụp workflow 2 và tin tổng hợp Giám sát trên Telegram, lưu tên `H10-07_n8n_workflow_2_giam_sat.jpg`]
**Hình 10.6.** Workflow 2 "Giám sát" và tin tổng hợp trên Telegram

### 10.3. Giá trị mang lại

**Bảng 18. KPI trước và sau đề xuất**

| KPI | Trước | Sau | Giả định |
|---|---|---|---|
| Thời gian phản hồi đầu tiên cho khách (P5) | ~24 giờ | ≤ 1 giờ | "Trước" là giả định ở Bảng 3 (B1). Bản nháp sẵn trong vài giây sau khi ticket được tạo (đo thử: ticket #6 có log note sau 7 giây); nhân viên chỉ cần duyệt và gửi trong giờ làm việc; ticket quá 4 giờ chưa trả lời bị Giám sát nhắc mỗi sáng. |
| Tỷ lệ ticket giải quyết trong 24 giờ (P5) | ~50% | ≥ 85% | "Trước" là giả định ở Bảng 3 (B1). Agent đã đề xuất mức đền bù theo chính sách nên nhân viên không phải chờ hỏi quản lý; ca mức cao báo Telegram để quản lý ca xử lý ngay. |
| Số ticket quá hạn không ai nhắc mỗi tuần | ~10 | 0 | "Trước" ước tính từ phỏng vấn giả định với quản lý cửa hàng (khiếu nại chuyển qua nhóm Zalo dễ trôi tin). Workflow 2 chạy mỗi ngày, ticket trễ nào cũng được tạo hoạt động nhắc cho người phụ trách. |
| Tỷ lệ ticket được phân loại và gắn thẻ | thấp (nhân viên tự gắn khi nhớ) | 100% ticket ở team Chăm sóc khách hàng | Mọi ticket mới của team đều đi qua agent. Ở team CSKH (không có agent), 2/4 ticket chưa gắn thẻ nào tại ngày 11/12/2026. |

Số "Sau" là mục tiêu của đề xuất, chưa phải số đo sau vận hành. Hai ticket thử ở Bảng [B10-2] mới chứng minh luồng chạy đúng; khi có đủ ticket thật, nhóm đo lại bằng báo cáo Helpdesk (Lan phụ trách) và chỉ số Y1, Y2 do Giám sát gửi mỗi ngày.

Giá trị cho khách hàng: khách khiếu nại được trả lời trong giờ thay vì hôm sau, nhận lời xin lỗi đúng vấn đề và mức đền bù nhất quán giữa các nhân viên. Giá trị cho doanh nghiệp: khiếu nại nặng (giao trễ lần 2, an toàn thực phẩm, dọa đăng mạng xã hội) được báo quản lý ngay; không ticket nào bị bỏ quên; nhân viên mới cũng trả lời đúng chính sách nhờ bản nháp.

**Giới hạn:**
- Groq bản miễn phí giới hạn số lượt gọi mỗi ngày, đủ cho demo; triển khai thật cần gói trả phí hoặc mô hình chạy nội bộ.
- AI có thể phân loại sai; vì vậy agent chỉ đề xuất, nhân viên duyệt trước khi gửi khách.
