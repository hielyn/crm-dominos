# Bảng quy tắc Loyalty (QT-P2): bản v5, theo các quyết định của nhóm ngày 08/12/2026
Người soạn: C (Phạm Phương Ái Linh) | Thay thế v4 | Trạng thái: chờ A và B phản hồi trong ngày 08/12 (file 01: bảng quy tắc loyalty do nhóm quyết)

Quy ước nhãn:
- **[TÀI LIỆU]** lấy từ bộ tài liệu nhóm hoặc tài liệu Domino's; có trích dẫn.
- **[THAM CHIẾU]** nguồn ngoài (APA 7), danh mục cuối file.
- **[FORM]** khảo sát của nhóm (Nhóm XX, 2026; n = 50, phần E n = 45); cách chọn: trung vị, nếu trùng mốc thì chọn mốc nhiều người chọn nhất.
- **[NHÓM CHỐT 08/12]** quyết định trong tin nhắn nhóm ngày 08/12 của Yến Linh (A), kèm ý kiến C.
- **[A BÁO]** số liệu hoặc việc kỹ thuật do A nêu, C chưa tự kiểm.
- **[CẦN XÁC NHẬN]** còn mở.

## 1. Quy tắc nền
| # | Quy tắc | Nguồn |
|---|---|---|
| 1 | Điểm chỉ cộng khi đơn hoàn tất và đã thanh toán; đơn trả sau chỉ cộng khi đã thanh toán | [TÀI LIỆU] `nguon/02` QT-02 bước 7 |
| 2 | Đơn hủy hoặc chưa thanh toán: không cộng điểm, hoàn lại voucher đã dùng | [TÀI LIỆU] `nguon/02` QT-02 |
| 3 | Ba hạng Bạc, Vàng, Kim Cương; kiểm tra nâng hạng bằng cron (mục 3) | [TÀI LIỆU] file 05 mục 1; [THAM CHIẾU] cấu trúc ba hạng Green, Gold, Reserve (Starbucks Corporation, 2026) |
| 4 | Voucher có mã duy nhất, dùng một lần, kiểm tra còn hạn và chưa dùng | [TÀI LIỆU] `nguon/02` QT-02 bước 5; Gift voucher trên POS (Domino's Pizza Vietnam Training Team, 2017, tr. 34) |
| 5 | Khách từ chối nhận tin vẫn được tích điểm; voucher vẫn nằm trong ví, không gửi email quảng cáo | [TÀI LIỆU] `nguon/02` QT-02, Ngoại lệ |
| 6 | Đơn Grab/Shopee chưa đăng ký thành viên: chưa cộng điểm | [TÀI LIỆU] `nguon/02` QT-02 bước 9 |
| 7 | Điểm tích lũy là một cơ chế chương trình giữ chân khách | [THAM CHIẾU] Prior et al. (2024, tr. 26-27) |
| 8 | Hiệu quả loyalty khác nhau giữa các phân khúc khách | [THAM CHIẾU] Dorotic et al. (2012) |

## 2. Tích điểm
| Hạng mục | Quy tắc | Nguồn / trạng thái |
|---|---|---|
| Loại điểm | Điểm của module Loyalty là **điểm đổi quà**. Điểm không dùng để xếp hạng | [NHÓM CHỐT 08/12] (A) |
| Tỷ lệ điểm | **1 điểm = 10.000 VND chi tiêu tính điểm** | [NHÓM CHỐT 08/12] A đề xuất, nhất quán với [FORM] câu 2: chi tiêu 1.500.000 VND để đổi pizza tương ứng 150 điểm. C chốt trong v5 theo việc được giao ngày 08/12 |
| Giá trị tính điểm | Không gồm phí giao và thuế | [THAM CHIẾU] Papa Rewards loại thuế, phí giao và phí khác (Kerr, 2019); [CẦN XÁC NHẬN] A: Odoo có loại được dòng phí giao khỏi tổng tính điểm không |
| Hệ số điểm theo hạng | Bạc x1,0, Vàng x1,2, Kim Cương x1,7, **làm bằng code riêng** (Odoo 17.0 không có sẵn), không để ở dạng tùy chọn | [NHÓM CHỐT 08/12] trong tin nhắn nhóm ngày 08/12 (không để ở dạng tùy chọn). [THAM CHIẾU] Starbucks: Green 1,0, Gold 1,2, Reserve 1,7 Stars/USD (Starbucks Corporation, 2026). A thực hiện, ghi vào mô tả module `dominos_crm_extension` |

Hệ quả của hệ số: để đủ 150 điểm đổi pizza, khách Bạc cần chi 1.500.000 VND, Vàng khoảng 1.250.000 VND, Kim Cương khoảng 882.000 VND (1.500.000 / 1,7), làm tròn theo cách A cài. Đưa vào phần kiểm tra tỷ lệ hoàn ở mục 4.

## 3. Hạng thành viên
| Hạng mục | Quy tắc | Nguồn / trạng thái |
|---|---|---|
| Cơ sở xếp hạng | Theo **số đơn hợp lệ trong 12 tháng gần nhất** (đơn hoàn tất và đã thanh toán), tính bằng cron, lưu vào `x_dom_tier` (tên trường theo file 07, A xác nhận) | [NHÓM CHỐT 08/12] (A). Khác Starbucks (xét theo Stars kiếm được); phù hợp [FORM] câu 1 hỏi theo số lần đặt. Nguon/02 QT-02 bước 7 viết xét nâng hạng ngay khi đơn hoàn tất; v5 thay bước đó bằng cron |
| Ngưỡng chính thức (báo cáo) | Kim Cương **từ 20 đơn/12 tháng**; Vàng **từ 4 đơn/12 tháng** (Kim Cương chia 5) | [FORM] Phần E câu 1 (20 lần: 20/45 = 44%, trung vị); Vàng theo tỷ lệ Starbucks Gold/Reserve = 500/2.500 (Starbucks Corporation, 2026) |
| Ngưỡng cho dataset demo (137 ngày) | Kim Cương **từ 9 đơn**; Vàng **từ 5 đơn** (cho 8 / 15 / 37 khách ở Kim Cương / Vàng / Bạc, tổng 60 khách) | [NHÓM CHỐT 08/12] A đề xuất, C chốt trong v5 theo việc được giao ngày 08/12; số khách do [A BÁO], B đối chiếu khi điền cột `hang` |
| Cảnh báo về ngưỡng demo | Dataset chỉ dài 137 ngày, bằng khoảng 0,375 năm. Quy theo tỷ lệ thì 20 đơn/năm tương ứng khoảng 7,5 đơn và 4 đơn/năm khoảng 1,5 đơn; ngưỡng Vàng demo 5 đơn cao hơn mức tỷ lệ, nhưng dùng được để phân bố hạng không lệch. Ghi trong báo cáo: ngưỡng demo chỉ để trình diễn trên dữ liệu ngắn, ngưỡng chính thức là 20/4 | Suy luận của C từ [NHÓM CHỐT 08/12]; hai ngưỡng tách nhau, không trộn trong báo cáo |
| Kiểm tra ngưỡng chính thức | Với ngưỡng 20/4 trên dataset hiện tại: 0 khách Kim Cương và 57% khách Vàng, vì dataset ngắn nên không so được với khảo sát (4% đến 18% ở Kim Cương theo [FORM]) | [A BÁO]; dataset là dữ liệu mô phỏng |
| Số khách ở hạng cao | Hạng cao nên có ít khách; ngưỡng demo cho Kim Cương 8/60 khách (13%). So với khoảng 4% đến 18% ước tính từ [FORM] chỉ mang tính tham khảo vì khác cơ sở tính (khảo sát hỏi tần suất 3 tháng, dataset là 137 ngày) | [THAM CHIẾU] Drèze & Nunes (2009); [FORM] tần suất 3 tháng |
| Quyền lợi theo hạng | Hệ số điểm (mục 2). Voucher sinh nhật là một mức chung, không phân theo hạng (mức theo hạng đã bỏ từ v3 vì không có nguồn) | [THAM CHIẾU] Starbucks Corporation (2026); [NHÓM CHỐT 08/12] |

## 4. Đổi quà và hạn dùng
| Bậc quà | Điểm cần | Chi tiêu tương đương (hạng Bạc) | Nguồn / trạng thái |
|---|---|---|---|
| Đồ uống hoặc món phụ | **50 điểm** | 500.000 VND | [NHÓM CHỐT 08/12]; tỷ lệ 1/3 so với bậc pizza theo Domino's Mỹ 20 : 40 : 60 (Restaurant Dive, 2023); [FORM] câu 2 có mốc 500.000 VND |
| Món ăn kèm (cánh gà, bánh mì) | **100 điểm** | 1.000.000 VND | như trên, 2/3 bậc pizza; [FORM] mốc 1.000.000 VND |
| Pizza cỡ vừa | **150 điểm** | 1.500.000 VND | [FORM] câu 2 (trung vị, 18/45 = 40%) |

Kiểm tra tỷ lệ hoàn: tỷ lệ hoàn = giá trị quà / chi tiêu cần để đổi; so với Papa Rewards khoảng 13% (75 USD chi tiêu đổi 10 USD) và Hut Rewards khoảng 14% (150 điểm tương đương 75 USD đổi một pizza vừa) (Kerr, 2019). Với chi tiêu 1.500.000 VND, tỷ lệ 13-14% tương ứng pizza trị giá khoảng 195.000 đến 210.000 VND. Giá pizza cỡ vừa thật: CHỜ DỮ LIỆU NHÓM (lấy từ menu); nếu giá thấp hơn nhiều thì tỷ lệ hoàn thấp hơn chuẩn Mỹ, ghi lý do trong báo cáo. Với hệ số 1,7 ở hạng Kim Cương, tỷ lệ hoàn cao hơn khoảng 1,7 lần mức của hạng Bạc.

| Hạng mục | Quy tắc | Nguồn / trạng thái |
|---|---|---|
| Kiểu thưởng | Free Product, Discount | [THAM CHIẾU] Odoo S.A. (n.d.) |
| Hạn dùng điểm | Điểm hết hạn khi khách **không có hoạt động** sau **N tháng**, **N mặc định 12**, làm bằng code, **không** làm hạn theo từng điểm (Odoo 17.0 chỉ có hạn của chương trình) | [NHÓM CHỐT 08/12] (A). [THAM CHIẾU] Papa Rewards: điểm hết hạn sau 12 tháng không hoạt động; Hut Rewards 6 tháng (Kerr, 2019); Odoo S.A. (n.d.) |
| Hạn dùng voucher đổi quà | **30 ngày** kể từ ngày phát | [FORM] câu 5 (30 ngày: 21/45 = 47%; người cần tối đa 30 ngày 40/45 = 89%); [NHÓM CHỐT 08/12] |

## 5. Voucher sinh nhật
| Hạng mục | Quy tắc | Nguồn / trạng thái |
|---|---|---|
| Kích hoạt | Cron chạy **đầu mỗi tháng**, đọc tháng sinh (trường ngày sinh `x_dom_birthday`), gửi email kèm voucher | [FORM] câu 4 (đầu tháng sinh nhật 25/45 = 56%); [NHÓM CHỐT 08/12]. [THAM CHIẾU] sinh nhật là sự kiện kích hoạt marketing tự động (Prior et al., 2024, tr. 178); Tesco (Prior et al., 2024, tr. 145) |
| Giá trị voucher | **80.000 VND**, một mức chung, không phân theo hạng | [FORM] câu 3 (trung vị); [NHÓM CHỐT 08/12] |
| Hạn dùng | **30 ngày** | [FORM] câu 5; [NHÓM CHỐT 08/12]. Tham chiếu: Starbucks 7 ngày (Gold) và 30 ngày (Reserve) (Starbucks Corporation, 2026) |
| Số lần | **1 voucher mỗi khách mỗi năm** | [NHÓM CHỐT 08/12]; mã duy nhất theo quy tắc nền 4 |

## 6. Việc còn mở
1. A: Discount & Loyalty chạy được trên Community 17.0 như đã cấu hình (A đang làm; ghi kết quả vào file 07). Loại dòng phí giao khỏi tổng tính điểm. Cách làm điểm hết hạn bằng code và hệ số hạng bằng code.
2. B: cập nhật ngày sinh 60 khách; điền cột `hang` theo ngưỡng demo (9 và 5 đơn); thêm đơn kênh Grab/Shopee; xác nhận các giỏ bỏ AB001, AB002, AB003, AB006 (theo tin nhắn của A).
3. C: giá pizza cỡ vừa từ menu để tính tỷ lệ hoàn; thông tin pháp nhân giả định cho layout hóa đơn và số nhóm XX gửi A.
4. Cả nhóm: bài báo cáo ghi rõ ngưỡng chính thức (20 và 4 đơn) và ngưỡng demo (9 và 5 đơn) là hai bộ khác nhau.

## 7. Thay đổi so với v4
- Đổi cơ sở xếp hạng từ "điểm kiếm được trong 12 tháng" sang "số đơn hợp lệ trong 12 tháng" (cron, `x_dom_tier`).
- Gỡ dòng "Điểm xếp hạng khác điểm đổi quà" (không còn hai loại điểm).
- Gỡ dòng tỷ lệ cơ bản theo USD (Papa, Hut, Domino's Mỹ) khỏi quy tắc; thay bằng 1 điểm = 10.000 VND. Ba tỷ lệ này chỉ còn dùng để so sánh tỷ lệ hoàn.
- Đổi cron voucher sinh nhật từ hằng ngày sang đầu mỗi tháng.
- Đổi bậc quà từ tỷ lệ "1/3, 2/3 điểm bậc pizza" sang 50 / 100 / 150 điểm.
- Hạn dùng điểm: từ [CẦN XÁC NHẬN] sang chốt (N = 12 tháng, bằng code).
- Hệ số điểm theo hạng: từ tham chiếu sang chốt, làm bằng code riêng.
- Thêm ngưỡng demo 137 ngày và cảnh báo tách hai bộ ngưỡng.
- Nguon/02 QT-02 bước 7 (xét nâng hạng khi hoàn tất đơn) được thay bằng cron xếp hạng.

## Danh mục tài liệu tham khảo (APA 7)
Cybrosys Technologies. (n.d.). *Discounts, loyalty & gift card*. In *Odoo 17 Community book*. https://www.cybrosys.com/odoo/odoo-books/v17-ce/sales/discounts-loyalty-gift-card/

Domino's Pizza Vietnam Training Team. (2017). *Tài liệu MIT I: Domino's Pizza Vietnam* (Ver. 1.3) [Tài liệu đào tạo nội bộ].

Dorotic, M., Bijmolt, T. H. A., & Verhoef, P. C. (2012). Loyalty programmes: Current knowledge and research directions. *International Journal of Management Reviews, 14*(3), 217-237. https://doi.org/10.1111/j.1468-2370.2011.00314.x

Drèze, X., & Nunes, J. C. (2009). Feeling superior: The impact of loyalty program structure on consumers' perceptions of status. *Journal of Consumer Research, 35*(6), 890-905. https://doi.org/10.1086/593946

Kerr, R. (2019, August 9). Which pizza loyalty program reigns supreme? *The Points Guy*. https://thepointsguy.com/guide/pizza-loyalty-programs

Nhóm XX. (2026). *Khảo sát nhu cầu chương trình CRM của Domino's Pizza* [Dữ liệu khảo sát chưa công bố, n = 50]. Google Forms.

Odoo S.A. (n.d.). *Discount and loyalty programs*. Odoo 17.0 documentation. https://www.odoo.com/documentation/17.0/applications/sales/sales/products_prices/loyalty_discount.html

Prior, D. D., Buttle, F., & Maklan, S. (2024). *Customer relationship management: Concepts, applications and technologies* (5th ed.). Routledge.

Restaurant Dive. (2023, September 12). *Domino's adds rewards categories, makes points earning faster*. https://www.restaurantdive.com/news/dominos-adds-rewards-categories-makes-points-earning-faster/693375/

Starbucks Corporation. (2026, January 29). *Starbucks unveils reimagined loyalty program to deliver more meaningful value, personalization and engagement for members* [Press release]. https://investor.starbucks.com/news/financial-releases/news-details/2026/Starbucks-Unveils-Reimagined-Loyalty-Program-to-Deliver-More-Meaningful-Value-Personalization-and-Engagement-for-Members/default.aspx


## Nhật ký đề xuất (dán vào `docs/SESSION_LOG.md`)
- [08/12] [C] Việc: phát hành bảng loyalty v5 theo quyết định của Yến Linh (1 điểm = 10.000 VND; đổi 50/100/150 điểm; hạng theo số đơn 12 tháng, chính thức 20/4, demo 9/5; điểm hết hạn sau 12 tháng không hoạt động bằng code; hệ số 1,0/1,2/1,7 bằng code riêng) | Kết quả: v5 xong | Vướng mắc: cần giá pizza từ menu để tính tỷ lệ hoàn; pháp nhân giả định và số nhóm XX chưa gửi A | Kế tiếp: chờ A và B phản hồi, rồi đổi trạng thái thành "đã chốt"
