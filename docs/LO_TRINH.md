# LỘ TRÌNH ODOO EDUCATION (cloud 20.0+e) - từng thành viên - hạn nộp 13/12/2026
Chốt 09/12: dùng Odoo Education, cả nhóm chung một database, mỗi người một user (email trường). Căn cứ: 2 file đề của thầy (phần nhóm, phần cá nhân). Việc còn chờ xác nhận ở mục 9.

**Nhóm 03** · Database: `https://uit-crm-dominos-pizza.odoo.com` (đã tạo bằng `?edu`)
| MSSV | Họ tên | Vai trò |
|---|---|---|
| 24520944 | Trần Hoàng Ngọc Lan | B - dữ liệu và phân tích |
| 24520954 | Hà Yến Linh | A - hệ thống và tích hợp |
| 24520967 | Phạm Phương Ái Linh | C - cấu hình, báo cáo, file nộp |

**Tài liệu, mã trong repo dùng cho từng mục**
| Mục | Đường dẫn |
|---|---|
| A1, A2 (tên team, giai đoạn, tag, nguồn, lý do thất bại) | `docs/CAU_HINH_A1_A2.md` |
| A4, A9 | `data/odoo-edu/README.md`, `scripts/make_edu_dataset.py`, `scripts/a4_finalize.py`, `scripts/check_a4_a9.py` |
| A6a, B7 | `integrations/b7_phan_hoi/` (model Phản hồi khách hàng); `integrations/b7_social/` là bản cũ, không dùng |
| A7 (rule On webhook), A8, B6 | `integrations/odoo-rules/`, `wordpress/dominos-odoo-connector/` |
| B5 | `integrations/postman/`, `integrations/n8n/B5_chuc_mung_won.md` |
| B10 | `integrations/n8n/B10_cskh_ao.md`, `integrations/n8n/B10_giam_sat.md`, `integrations/n8n/prompt_cskh_ao.md` |

## 1. Quy tắc bắt buộc của thầy (tóm tắt)
**Database:** tạo tại `https://www.odoo.com/trial?edu` (phải giữ `?edu`, không thì thành bản dùng thử thường, hết hạn sớm); tên bắt đầu `uit-crm-`; người tạo đăng ký bằng email trường, mời hai người còn lại bằng đúng email trường; **mời thầy** quyền **Administration**, không xóa, lưu trữ hay hạ quyền thầy (vi phạm trừ 0,5 điểm nhóm); không xóa dữ liệu chấm cho đến khi có điểm.
**Chấm:** phần A và phần cá nhân chấm thẳng trên database ngay sau hạn nộp; bản ghi tạo hoặc sửa sau hạn không tính. Mỗi mục đạt (đủ điểm) hoặc 0 điểm; mục có số lượng phải đủ số lượng. Báo cáo và database lệch nhau thì chấm theo database. Điểm SV = 70% × điểm nhóm × hệ số tham gia + 30% × điểm cá nhân.
**API:** chỉ dùng JSON-2 (`POST https://<db>.odoo.com/json/2/<model>/<method>`, header `Authorization: bearer <API key>`); XML-RPC/JSON-RPC là API cũ, không dùng. Odoo Online không cài được module Python: tùy biến bằng Studio, Automation Rules, Dashboards, script ngoài gọi JSON-2.
**Dữ liệu và minh chứng:** email khách `*.example.com` (phần cá nhân `@<MSSV>.example.com`); không dùng email thật cho khách hư cấu; ảnh phần B phải thấy URL database và tên user; che API key, bot token, chat ID, URL webhook trong mọi ảnh, video, báo cáo.
**Nộp:** `Nhom03_DoAnCRM.zip` gồm `Nhom03_Report.docx`, `Nhom03_Report.pdf` (xuất từ chính file docx, mẫu `Mau_Bao_Cao_Do_An_CRM.docx` trên LMS), `Nhom03_QuyTrinh_<Ten>.bpmn`, `Nhom03_ThanhVien.xlsx` (mẫu trên LMS). Tên file không dấu, không khoảng trắng, chỉ dùng `.zip`. Báo cáo: trang bìa (môn, GV Văn Đức Sơn Hà, số nhóm, MSSV + họ tên, URL database, link video), mục lục tự động, đủ heading B1-B10 (phần không làm ghi "Không thực hiện"), phụ lục mã nguồn B7; xóa hết dòng hướng dẫn màu xám của mẫu, cập nhật lại mục lục trước khi xuất PDF.

## 2. Tái sử dụng và bỏ
- **Dùng lại:** 32 sản phẩm của Lan (SKU SP001-SP032 = Internal Reference, 6 nhóm); một phần danh sách khách (đổi email sang `*.example.com`); theme WordPress `domino-demo` + WooCommerce + Contact Form 7 trên máy A (WordPress gọi ra ngoài tới Odoo cloud); ý tưởng B2B đơn tiệc cho B2; tài liệu BA/khảo sát của Ái Linh cho B1.
- **Lưu ý theme:** `domino-demo` hiện **chưa có đoạn nào gọi Odoo** (chỉ thêm meta đơn hàng cho REST API của Woo). Phần nối Odoo ở A8 phải làm mới, gọi JSON-2 hoặc rule On webhook.
- **Bỏ (không còn điểm hoặc không chạy trên cloud):** Odoo 17 Docker, module `dominos_*`, loyalty/RFM/cron viết bằng Python, OCA helpdesk, Tailscale, BPMN P1-P5, video và API doc cá nhân, Looker; MCP `odoo-dominos` trong repo (gọi XML-RPC vào Odoo local). Dùng Helpdesk có sẵn của Odoo cloud.

## 3. Lịch chung
| Ngày | Mốc |
|---|---|
| 09/12 tối | A tạo database, cài app, mời mọi người và thầy; C làm A1, A2 (mở khóa phần cá nhân); Lan chuẩn bị dữ liệu |
| 10/12 | A1, A2 xong; import dữ liệu A4; Studio, script B7 bắt đầu |
| 11/12 | A6, A7, A8, B5 (Postman, n8n, Telegram); A5 Favorite; mọi người bắt đầu C1-C8 |
| 12/12 | C1-C8 xong; AI agent B10; A9 dọn pipeline; viết báo cáo; quay video B11 |
| 13/12 | Kiểm tra lại, ghép PDF, nộp (nên nộp sớm trong ngày) |

## 4. A - Hà Yến Linh, 24520954 (hệ thống và tích hợp)
| Ngày | Việc | Mục đề |
|---|---|---|
| 09/12 | Database `uit-crm-dominos-pizza` đã tạo bằng `?edu`. Còn lại: cài app tối thiểu: CRM, Sales, Invoicing, Contacts, Calendar, Employees, Helpdesk, Studio, Dashboards; cài Tiếng Việt; mời Lan, Ái Linh và thầy (thầy: Administration); cấp quyền Administration cho Ái Linh (làm A1, A2) và Lan (import); ghi URL vào file thành viên, gửi thầy ngay | mục 1-2 đề |
| 10/12 | **ĐÃ LÀM model** "Phản hồi khách hàng" (`integrations/b7_phan_hoi/`). Studio: model mới cho B7: ≥5 field tự tạo, ≥1 Many2one đến Liên hệ hoặc Lead, có form và list. **B7:** viết ≥1 script ngoài gọi JSON-2 ghi dữ liệu vào model đó (hoặc 1 rule Execute Code); mô tả trigger, điều kiện, hành động; mã nguồn vào phụ lục | A6a, B7 |
| 11/12 | Studio › Reports: mẫu in PDF **mới** (không sửa mẫu có sẵn) có logo, bảng dữ liệu, dòng tổng, in thử | A6b, B8a |
| 11/12 | **5 automation rule** trên Lead/Opportunity, mỗi rule gắn 1 pain point B1: ≥4 loại trigger (≥1 theo thời gian, ≥1 Stage is set to), ≥4 loại hành động, ≥1 rule nhiều hành động, rule nào cũng có domain, không Execute Code, tên không kết thúc bằng MSSV. Làm rule theo thời gian **sớm nhất** vì có thể trễ vài giờ mới chạy (C cần chụp cho B9). Thêm rule **On webhook** (form WordPress) và rule **Send Webhook Notification** khi sang Won (gửi `name`, `partner_id`, `expected_revenue`, `create_uid` sang n8n) | A7, B9 |
| 11/12 | **A8:** form CF7 gửi vào Odoo tạo lead (Source = "Website WordPress", tên, email, điện thoại, mô tả, sales team); đơn WooCommerce tạo đơn bán (Customer Reference `WC-<số đơn>`, khách khớp email, chưa có thì tạo, sản phẩm khớp SKU, đặt thử 1 đơn ≥2 sản phẩm); không tạo 2 liên hệ trùng email. Lập bảng map trường cho B6 | A8, B6 |
| 11/12 | **B5:** mô tả cách tìm model/field (Developer mode, Technical › Models/Fields, `/doc`, External API) và xác thực JSON-2 (API key, thời hạn, quyền, endpoint, header); Postman: key để trong Environment loại secret, header `bearer {{api_key}}`; `crm.lead` search_read (Won, chỉ `name`, `partner_id`, `expected_revenue`, `user_id`), create "Lead tạo từ Postman", write Expected Revenue, cố ý gây ≥1 lỗi và giải thích. n8n (nên dùng n8n Cloud bản thử để Odoo gọi được): Webhook → Telegram → HTTP Request `message_post` log note bắt đầu "Đã gửi chúc mừng Telegram"; bot token, API key để trong Credentials; workflow Active, dùng Production URL | A7e, A7f, B5, B6 |
| 11-12/12 | C1-C8 của mình (tự tay) | phần cá nhân |
| 12/12 | Dựng 2 nhân viên ảo của B10 (mục 8) | B10 |
| 12/12 | A9 cùng cả nhóm; kiểm tra Favorite, dashboard | A9 |
| 13/12 | Kiểm tra cuối, nộp | |

## 5. B - Trần Hoàng Ngọc Lan, 24520944 (dữ liệu và phân tích)
| Ngày | Việc | Mục đề |
|---|---|---|
| 09/12 | Chuẩn bị file import: ≥30 liên hệ, trong đó ≥10 công ty có người liên hệ (email `*.example.com`); 32 sản phẩm (SKU, nhóm, giá); ≥50 lead/cơ hội chia ≥2 sales team, có tag, nguồn, Expected Revenue > 0, Salesperson. **Expected Closing:** trải ≥3 tháng, nhưng mọi cơ hội còn mở phải từ **14/12/2026** trở đi (A9c chấm sau hạn nộp), ví dụ Won/Lost để 10-11/2026, cơ hội mở để 12/2026-02/2027 | A4 |
| 10/12 | Import; **chuyển ≥5 lead thành cơ hội bằng nút Convert** (không import thẳng thành cơ hội); ≥15 báo giá **tạo từ cơ hội**; xác nhận bằng nút Confirm **≥10** đơn, vì A9d đòi mỗi cơ hội Won có ≥1 đơn xác nhận tạo từ chính cơ hội đó (10 Won → ≥10 đơn, vượt mức ≥8 của A4d); ≥10 Won; ≥5 Lost có lý do; mỗi cơ hội mở có 1 activity kế tiếp còn hạn | A4, A9 |
| 11/12 | **A5:** ≥6 Favorite **Shared** (3 trên CRM › Reporting, 3 trên Sales); có nhóm theo sales team, theo tháng, theo nhân viên bán hàng, ≥1 cái nhóm 2 chiều. **B3:** export đơn bán, CLV ≥10 khách (công thức, ý nghĩa tham số), phân nhóm, ≥2 hành động. **B4:** mỗi Favorite: lý do chọn biểu đồ, 2-3 câu nhận định, 1 hành động | A5, B3, B4 |
| 11-12/12 | C1-C8 của Lan (tự tay) | phần cá nhân |
| 12/12 | **B8:** dashboard mới trong app Dashboards: ≥4 KPI lấy dữ liệu Odoo, bộ lọc thời gian và sales team, công thức từng KPI gắn mục tiêu B1, hướng dẫn sử dụng 1 trang; ảnh bản in thử mẫu in của A. Lấy số liệu KPI trước/sau cho B10 từ báo cáo Helpdesk | A6c, B8, B10 |

## 6. C - Phạm Phương Ái Linh, 24520967 (cấu hình, báo cáo, file nộp)
| Ngày | Việc | Mục đề |
|---|---|---|
| 09/12 tối | **A1:** công ty (tên theo case, VND, đường, thành phố, logo); ≥3 phòng ban, mỗi phòng ≥1 nhân viên (tạo nhân viên cho 3 thành viên); quyền Sales: ≥1 user All Documents, ≥1 user Own Documents Only; Document Layout khác mặc định. Nhắc từng người tự làm My Preferences (avatar, Asia/Ho_Chi_Minh, ≥1 người dùng Tiếng Việt) | A1 |
| 09/12 tối | **A2:** ≥2 sales team (trưởng nhóm, ≥2 thành viên, Invoicing Target > 0, email alias), mọi thành viên thuộc ≥1 team; ≥5 giai đoạn, ≥3 giai đoạn tên khác New/Qualified/Proposition/Won; ≥5 tag; ≥4 lý do thất bại mới; **bật Leads (CRM) và Discounts (Sales)** | A2 |
| 10/12 | **A3:** từ hộp thư thật gửi mail vào alias team, kiểm tra lead tự tạo; trên một cơ hội Send message tới email thật của một thành viên (đóng vai khách), Reply từ hộp thư đó, kiểm tra phản hồi vào chatter | A3 |
| 10-12/12 | **B1:** giới thiệu doanh nghiệp (ngành, quy mô, sản phẩm, kênh bán), sơ đồ tổ chức ≥3 bộ phận khớp phòng ban và user trên database, ≥3 pain point có KPI số (1 pain point dành cho phản hồi khách hàng, dùng ở B10), danh sách app và lý do. **B2:** vẽ bằng Camunda Modeler desktop: pool Khách hàng và pool Doanh nghiệp (≥3 lane), marketing → bán hàng → chăm sóc sau bán, start/end, gateway có nhãn nhánh, message flow, task mã T01... dạng động từ + danh từ; xuất PNG từ chính file; bảng mô tả mọi task; chạy trên Odoo, ảnh từng task theo mã, chạy cả 2 nhánh gateway, ghi tên bản ghi. **B9:** bảng 5 rule (tên, trigger, điều kiện, hành động, pain point); mỗi rule 1 lần thỏa và 1 lần không thỏa điều kiện, ghi tên bản ghi. **B10:** viết phần AI agent (mục 8), KPI trước và sau kèm giả định | B1, B2, B9, B10 |
| 11-12/12 | C1-C8 của Ái Linh (tự tay) | phần cá nhân |
| 12-13/12 | **B12 và nộp:** báo cáo theo mẫu, ảnh và bảng có số thứ tự và chú thích; file thành viên (URL, MSSV, họ tên, User Odoo, trách nhiệm, mức tham gia A/B/C/D); zip. **B11:** video ≤15 phút, cả 3 người trình bày, đúng thứ tự B1 → B2 → B5 → B6 → B7 → B8 → B10, tải YouTube Unlisted hoặc Drive "Anyone with the link", thử mở khi không đăng nhập | B11, B12 |

## 7. Phần cá nhân C1-C8 (mỗi người, theo thứ tự, tự tay)
Quy ước: đăng nhập bằng user của chính mình (nhờ làm hộ = 0 điểm, thầy có thể gọi lên thao tác lại); tên mọi bản ghi kết thúc ` - <MSSV>`; email khách `@<MSSV>.example.com`; tạo bằng tay (import không tính); chỉ tính bản ghi Created by là mình; làm trước hạn. Tự kiểm: gõ MSSV vào ô tìm kiếm, lọc Created by là mình.

C1 hồ sơ: avatar, múi giờ, Email Signature có họ tên; 3 công ty (email, điện thoại, thành phố), mỗi công ty 2 người liên hệ (email, điện thoại, chức vụ); Salesperson của 3 công ty là mình. C2 6 lead (Contact Name, email, phone, Source, ≥1 tag, Salesperson là mình); 1 lead từ email thật gửi vào alias team mình (tiêu đề ` - MSSV`, đặt Salesperson là mình); 6 activity Call; chuyển 4 lead thành cơ hội (≥1 Link to an existing customer là công ty ở C1, còn lại Create a new customer); 2 lead Lost có lý do. C3 hai cơ hội: Expected Revenue, Expected Closing, Priority ≥1 sao; kéo qua ≥3 giai đoạn; Meeting có người liên hệ của khách trong Attendees; Log note, Send message; Done activity có Feedback; báo giá ≥2 dòng, ≥1 dòng có Discount, Send; Confirm; hóa đơn Posted; Register Payment; Won. C4 cơ hội thứ 3: báo giá gửi, Lost có lý do và Closing Note, Restore, activity "Liên hệ lại - MSSV" hạn ≥30 ngày sau ngày khôi phục. C5 cơ hội "Bán thêm ... - MSSV" cho khách ở C3, tag Upsell, báo giá có sản phẩm khách chưa mua, Confirm, Won. C6 ticket Helpdesk cho khách ở C3 (Assigned to mình, Send message, chuyển Solved). C7 rule On create trên Lead/Opportunity (tên ` - MSSV`, domain Name contains MSSV, Create Activity loại Call "Gọi lead mới - MSSV" hạn 1 ngày giao cho mình, không Execute Code), rồi tạo 1 lead thử. C8 hai Favorite riêng (không Shared): "Pipeline của tôi - MSSV" (My Pipeline, nhóm theo Stage), "Doanh số theo khách hàng - MSSV" (Sales › Reporting dạng Pivot, lọc Salesperson là mình, nhóm dòng theo Customer).

**Trước hạn (A9):** cơ hội thứ 4 ở C2 còn mở phải có activity kế tiếp, Expected Revenue > 0, Expected Closing từ 14/12/2026, Salesperson và sales team; không để activity nào quá hạn quá 7 ngày (Mark Done hoặc dời hạn).

## 8. B10 - AI agent cho chức năng phản hồi khách hàng
Thầy khuyến khích làm AI agent (dùng Claude, ChatGPT...), ví dụ một nhân viên ảo chuyên vài skill, một nhân viên ảo chuyên kiểm tra việc và chỉ số. Nhóm dùng ý này cho B10, làm trên Helpdesk, chạy bằng Gemini bản miễn phí.

**Pain point (C đưa vào B1):** phản hồi và khiếu nại của khách (giao trễ, sai món, pizza nguội, thái độ nhân viên) xử lý chậm và không đồng đều. KPI đề xuất (số "trước" là ước tính, ghi rõ giả định): thời gian phản hồi đầu tiên từ ~24 giờ xuống ≤1 giờ; tỷ lệ ticket giải quyết trong 24 giờ từ ~50% lên ≥85%; số ticket quá hạn chưa ai nhắc từ ~10/tuần về 0.
**Chốt 09/12: B10 làm trên Helpdesk**, không làm trên model B7 (tách khỏi B7, có sẵn số liệu KPI của Helpdesk, dùng lại hướng dẫn n8n đã viết).
**Vì sao khác B7, B8, B9:** B7 là lịch sử phản hồi theo từng khách (model Studio "Phản hồi khách hàng" + script nhập file), B8 là mẫu in và dashboard, B9 là rule trên Lead. B10 làm trên Helpdesk ticket và dùng mô hình ngôn ngữ để đọc nội dung phản hồi.

**Nhân viên ảo 1 - "CSKH ảo"** (chạy mỗi khi có ticket mới)
- Skill A, phân loại: loại vấn đề (giao trễ, sai món, chất lượng, thái độ, góp ý), mức độ, cảm xúc của khách.
- Skill B, soạn trả lời: viết nháp tin nhắn tiếng Việt theo chính sách đền bù của case (ví dụ xin lỗi, tặng voucher).
- Skill C, đề xuất bước tiếp: gọi lại, tặng voucher, chuyển quản lý ca.
- Kết quả ghi vào Odoo: đặt Priority và tag của ticket, ghi **log note** "CSKH ảo đề xuất: ...". Agent không tự gửi cho khách: nhân viên đọc, sửa rồi tự bấm Send message.

**Nhân viên ảo 2 - "Giám sát chất lượng"** (chạy 8:00 mỗi ngày)
- Kiểm tra việc: ticket mở quá 4 giờ chưa có Send message; ticket ưu tiên cao chưa giao người; ticket Solved mà chưa có tin nhắn nào gửi khách; khách có ≥2 ticket trong 30 ngày.
- Chỉ số: thời gian phản hồi đầu tiên trung bình, tỷ lệ giải quyết trong 24 giờ, tỷ lệ ticket tiêu cực, số ticket quá hạn.
- Kết quả: tin tổng hợp gửi nhóm Telegram; tạo activity nhắc người phụ trách từng ticket vi phạm.

**Cách dựng miễn phí, gọn nhất (A làm; dùng lại n8n Cloud bản thử và Telegram của B5; không cần Execute Code, không tốn tiền):**
- **Mô hình AI: Gemini API bản miễn phí (free tier)**, lấy key tại `aistudio.google.com` › Get API key, không cần thẻ. Gói Gemini của trường là ứng dụng chat, không có API; key phải lấy ở AI Studio. Thử đăng nhập AI Studio bằng email trường; nếu trường chặn thì dùng Gmail cá nhân (chỉ để lấy key, không phải user Odoo nên không phạm quy định). Free tier có giới hạn số lượt mỗi phút và mỗi ngày, dư cho demo; Google có thể dùng dữ liệu free tier để cải tiến sản phẩm, nên chỉ gửi dữ liệu khách hư cấu.
- **n8n:** node AI Agent + node **Google Gemini Chat Model** (credential Google Gemini/PaLM API, dán key vào Credentials). Chọn một model Flash có trong danh sách free tier.

1. Helpdesk: tạo team "CSKH" có email alias. Automation rule trên Helpdesk Ticket, trigger On create, domain Team = CSKH, hành động Send Webhook Notification (gửi `id`, `name`, `description`, `partner_id`). Ticket cá nhân C6 để ở team khác cho khỏi lẫn.
2. **Workflow 1 (CSKH ảo, bắt buộc):** Webhook → AI Agent (Gemini) với system prompt mô tả 3 skill, trả về JSON {loai, muc_do, cam_xuc, tra_loi_nhap, de_xuat} → HTTP Request JSON-2 `helpdesk.ticket/write` (priority, tag) → HTTP Request `helpdesk.ticket/message_post` (log note) → Telegram nếu mức độ cao.
3. **Workflow 2 (Giám sát, bản nhẹ):** Schedule Trigger 8:00 → HTTP Request `helpdesk.ticket/search_read` → node Code đếm ticket trễ và tính 4 chỉ số → Gemini viết 2-3 câu nhận xét → Telegram. Thiếu thời gian thì bỏ bước Gemini, chỉ gửi số liệu; tạo activity nhắc việc là phần cộng thêm.
4. Trước khi làm, kiểm tra các mục ở mục 9, phần "Khi làm B10".

**Minh chứng:** tạo 2 ticket thử (1 khiếu nại gay gắt, 1 góp ý nhẹ), chụp log note, tag, Priority và tin Telegram; chụp 1 lần chạy workflow 2. Demo trong video ở phần B10.
**Bảo mật:** Gemini API key, Odoo API key, bot token để trong Credentials của n8n; che trong ảnh, video, báo cáo.
**Phân công:** A dựng 2 workflow (12/12); C viết B10, KPI trước và sau, trình bày B10 trong video; Lan lấy số liệu Helpdesk cho KPI.

## 9. Cần xác nhận
**Ngay bây giờ**
- Email thầy; email trường của Ái Linh.
- Mẫu `Mau_Bao_Cao_Do_An_CRM.docx` và `Nhom03_ThanhVien.xlsx` tải từ LMS.

**Khi làm B10 (12/12)**
- Đăng nhập AI Studio bằng email trường có được không; không được thì dùng Gmail cá nhân để lấy Gemini API key.
- Mở `https://uit-crm-dominos-pizza.odoo.com/doc` (bật Developer mode), đối chiếu tên field và method của `helpdesk.ticket`: `priority` (giá trị cho phép), `tag_ids`, `team_id`, `user_id`, `stage_id`, `partner_id`, `description`; kiểm tra `message_post` và `activity_schedule` gọi được qua JSON-2.
- Automation rule trên Helpdesk Ticket có hành động Send Webhook Notification không.
- Database có app AI của Odoo không (Apps, tìm "AI"). Nếu có và miễn phí thì có thể làm agent ngay trong Odoo; không thì giữ cách n8n + Gemini.
