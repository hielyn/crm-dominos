# Bảng quy tắc Loyalty (QT-P2): bản v4, đã điền số liệu khảo sát của nhóm (n = 50)
Người soạn: C (Phạm Phương Ái Linh) | Hạn giao A, B: 11/11/2026 | Trạng thái: chưa chốt, chờ nhóm duyệt (file 01: bảng quy tắc loyalty do nhóm quyết)

Quy ước nhãn:
- **[TÀI LIỆU]** lấy từ bộ tài liệu nhóm hoặc tài liệu Domino's; có trích dẫn.
- **[THAM CHIẾU]** lấy từ nguồn ngoài (APA 7); danh mục cuối file.
- **[FORM]** giá trị lấy từ khảo sát của nhóm (Nhóm XX, 2026; n = 50, trong đó 45 người trả lời phần E), ghi rõ câu hỏi và phân bố. Cách chọn giá trị: trung vị; nếu trung vị trùng mốc thì chọn mốc có nhiều người chọn nhất.
- **[CẦN XÁC NHẬN]** cần A hoặc nhóm trả lời.
Các tham số trước đây không có nguồn và không có câu hỏi khảo sát tương ứng **đã bị bỏ** (mục 8).

## 1. Quy tắc nền
| # | Quy tắc | Nguồn |
|---|---|---|
| 1 | Điểm chỉ cộng khi đơn hoàn tất và đã thanh toán; đơn trả sau chỉ cộng khi đã thanh toán | [TÀI LIỆU] `nguon/02` QT-02 bước 7 |
| 2 | Đơn hủy hoặc chưa thanh toán: không cộng điểm, hoàn lại voucher đã dùng | [TÀI LIỆU] `nguon/02` QT-02 |
| 3 | Ba hạng Bạc, Vàng, Kim Cương; kiểm tra nâng hạng sau khi cộng điểm | [TÀI LIỆU] file 05 mục 1; `nguon/02` QT-02 bước 7. [THAM CHIẾU] cấu trúc ba hạng Green, Gold, Reserve (Starbucks Corporation, 2026) |
| 4 | Voucher có mã duy nhất, dùng một lần, kiểm tra còn hạn và chưa dùng | [TÀI LIỆU] `nguon/02` QT-02 bước 5. Hệ thống POS của Domino's Việt Nam có hình thức thanh toán bằng Gift voucher (Domino's Pizza Vietnam Training Team, 2017, tr. 34) |
| 5 | Khách từ chối nhận tin vẫn được tích điểm; voucher vẫn nằm trong ví, không gửi email quảng cáo | [TÀI LIỆU] `nguon/02` QT-02, Ngoại lệ |
| 6 | Đơn Grab/Shopee chưa đăng ký thành viên: chưa cộng điểm | [TÀI LIỆU] `nguon/02` QT-02 bước 9 |
| 7 | Điểm tích lũy là một cơ chế chương trình giữ chân khách | [THAM CHIẾU] Prior et al. (2024, tr. 26-27) |
| 8 | Hiệu quả loyalty khác nhau giữa các phân khúc khách | [THAM CHIẾU] Dorotic et al. (2012) |

## 2. Tích điểm
| Hạng mục | Quy tắc | Nguồn / trạng thái |
|---|---|---|
| Cơ chế | Điểm theo đơn, theo số tiền chi, hoặc theo sản phẩm | [THAM CHIẾU] Odoo S.A. (n.d.) |
| Tỷ lệ cơ bản | 1 điểm trên mỗi 1 USD chi tiêu (Papa Rewards, Starbucks); Hut Rewards 2 điểm/USD; Domino's Mỹ 10 điểm mỗi đơn từ 5 USD | [THAM CHIẾU] Kerr (2019); Starbucks Corporation (2026); Restaurant Dive (2023). Quy đổi sang VND cần tỷ giá có trích nguồn: [CẦN XÁC NHẬN] |
| Giá trị tính điểm | Không gồm phí giao và thuế | [THAM CHIẾU] Papa Rewards loại trừ thuế, phí giao và phí khác; Hut Rewards loại thuế và tiền tip nhưng tính phí giao (Kerr, 2019). Nhóm chọn theo Papa Rewards |
| Hệ số theo hạng | Bạc x1,0 \| Vàng x1,2 \| Kim Cương x1,7 | [THAM CHIẾU] Starbucks: Green 1,0, Gold 1,2, Reserve 1,7 Stars/USD (Starbucks Corporation, 2026) |

## 3. Hạng thành viên
| Hạng mục | Quy tắc | Nguồn / trạng thái |
|---|---|---|
| Cơ sở xếp hạng | Điểm tích lũy **kiếm được** trong 12 tháng; hạng xét lại theo cửa sổ 12 tháng (có thể hạ hạng khi không đủ điểm) | [THAM CHIẾU] Starbucks Corporation (2026) |
| Ngưỡng hạng Kim Cương | **20 đơn trong 12 tháng** (trung vị = mốc nhiều người chọn nhất: 20 lần 20/45 = 44%; 10 lần 8; 15 lần 12; 30 lần 5). Quy ra chi tiêu để B đối chiếu dataset: 20 đơn x khoảng 400.000 VND (điểm giữa khoảng 300.000-500.000đ, là khoảng chứa trung vị của giá trị đơn, n = 30) = khoảng 8.000.000 VND/12 tháng [ĐỀ XUẤT, ước tính]. Quy ra điểm theo tỷ lệ ở mục 2 | [FORM] Phần E câu 1 |
| Ngưỡng hạng Vàng | Tham chiếu tỷ lệ Starbucks: ngưỡng Gold 500 Stars bằng 1/5 ngưỡng Reserve 2.500 Stars. Ngưỡng Vàng = ngưỡng Kim Cương chia 5 = **4 đơn trong 12 tháng** (khoảng 1.600.000 VND chi tiêu) | [THAM CHIẾU] Starbucks Corporation (2026); giá trị suy ra từ [FORM] câu 1. Form không hỏi riêng ngưỡng Vàng; B đối chiếu với dataset |
| Số khách ở hạng cao | Hạng cao nên có ít khách. Kiểm tra bằng form (giả định tần suất giữ nguyên cả năm): người đặt từ 7 lần trở lên trong 3 tháng (khoảng 28 đơn/năm trở lên) chiếm 2/45 = 4%; người đặt 4-6 lần trong 3 tháng (16-24 đơn/năm) chiếm 6/45 = 13%. Vậy Kim Cương chiếm khoảng 4% đến 18% người dùng, là tỷ lệ nhỏ. B đối chiếu dataset v1 | [THAM CHIẾU] Drèze & Nunes (2009); [FORM] câu tần suất 3 tháng |
| Quyền lợi theo hạng | Hệ số điểm (mục 2); quà sinh nhật (mục 5) | [THAM CHIẾU] Starbucks Corporation (2026) |
| Điểm xếp hạng khác điểm đổi quà | Hạng tính theo điểm kiếm được; cách lưu hai loại điểm: [CẦN XÁC NHẬN] A | [THAM CHIẾU] Starbucks xét hạng theo Stars earned (Starbucks Corporation, 2026) |

## 4. Đổi quà và hạn dùng
| Bậc quà | Điểm cần | Nguồn / trạng thái |
|---|---|---|
| Đồ uống hoặc món phụ | 1/3 điểm của bậc pizza (chi tiêu quy đổi 500.000 VND) | [THAM CHIẾU] tỷ lệ 20 : 40 : 60 điểm của Domino's Mỹ (Restaurant Dive, 2023) |
| Món ăn kèm (cánh gà, bánh mì) | 2/3 điểm của bậc pizza (chi tiêu quy đổi 1.000.000 VND) | [THAM CHIẾU] như trên |
| Pizza cỡ vừa | **Chi tiêu quy đổi 1.500.000 VND** (trung vị = mốc nhiều người chọn nhất: 1.500.000 VND 18/45 = 40%; 1.000.000 VND 13; 2.000.000 VND 8; 500.000 VND 6). Quy ra điểm theo tỷ lệ ở mục 2 | [FORM] Phần E câu 2 |
Đơn vị điểm: chi tiêu quy đổi ở trên là giá trị cuối cùng từ form; đổi sang điểm khi nhóm chọn tỷ lệ điểm/VND (cần tỷ giá USD/VND có nguồn nếu dùng tỷ lệ 1 điểm/USD): [CẦN XÁC NHẬN].

Kiểm tra tỷ lệ hoàn: tỷ lệ hoàn = giá trị quà / chi tiêu cần để đổi; so với Papa Rewards khoảng 13% (75 USD chi tiêu đổi 10 USD) và Hut Rewards khoảng 14% (150 điểm tương đương 75 USD đổi một pizza vừa) (Kerr, 2019). Với chi tiêu 1.500.000 VND, tỷ lệ 13-14% tương ứng pizza trị giá khoảng 195.000-210.000 VND. Giá pizza cỡ vừa của Domino's Việt Nam: CHỜ DỮ LIỆU NHÓM (lấy từ menu); nếu giá thực tế thấp hơn nhiều so với 195.000 VND thì tỷ lệ hoàn thấp hơn chuẩn Mỹ, ghi lý do trong báo cáo (người khảo sát chọn mốc chi tiêu cao).
| Hạng mục | Quy tắc | Nguồn / trạng thái |
|---|---|---|
| Kiểu thưởng | Free Product, Discount | [THAM CHIẾU] Odoo S.A. (n.d.) |
| Hạn dùng điểm | Điểm hết hạn sau 12 tháng không có hoạt động (Papa Rewards); Hut Rewards 6 tháng | [THAM CHIẾU] Kerr (2019); Odoo 17.0 chỉ có hạn của chương trình, không có hạn từng điểm (Odoo S.A., n.d.): [CẦN XÁC NHẬN] A |
| Hạn dùng voucher đổi quà | **30 ngày** kể từ ngày phát (trung vị = mốc nhiều người chọn nhất: 30 ngày 21/45 = 47%; 7 ngày 10; 14 ngày 9; 60 ngày trở lên 5; người cần tối đa 30 ngày chiếm 40/45 = 89%) | [FORM] Phần E câu 5. Tham chiếu: Papa Dough hết hạn sau 6 tháng (Kerr, 2019), dài hơn lựa chọn của khảo sát |

## 5. Voucher sinh nhật
| Hạng mục | Quy tắc | Nguồn / trạng thái |
|---|---|---|
| Kích hoạt | Tự động theo sự kiện sinh nhật: cron hằng ngày đọc trường ngày sinh (file 07: `x_dom_birthday`, chờ A xác nhận), gửi email kèm ưu đãi cá nhân hóa | [THAM CHIẾU] sinh nhật là sự kiện kích hoạt marketing tự động (Prior et al., 2024, tr. 178); Tesco gửi email sinh nhật kèm ưu đãi cá nhân hóa (Prior et al., 2024, tr. 145) |
| Hình thức thưởng | Một món miễn phí hoặc voucher | [THAM CHIẾU] Starbucks: một đồ uống hoặc món ăn miễn phí ngày sinh nhật (Starbucks Corporation, 2026) |
| Giá trị voucher | **80.000 VND** (trung vị; 100.000 VND trở lên 20/45 = 44%; 80.000 VND 8; 50.000 VND 14; 30.000 VND 3; phân bố cộng dồn đến 80.000 VND là 25/45 = 56%). Mốc 100.000 VND trở lên là lựa chọn nhiều nhất nhưng không đạt quá nửa | [FORM] Phần E câu 3. Một mức chung, không phân theo hạng (đã bỏ mức theo hạng vì không có nguồn) |
| Thời điểm phát | **Đầu tháng sinh nhật** (25/45 = 56%; trước 7 ngày 11; trước 3 ngày 7; đúng ngày sinh 2). Hệ quả: cron chạy ngày đầu mỗi tháng, đọc tháng sinh (không cần đúng ngày), thay cho cron hằng ngày ở dòng Kích hoạt [CẦN XÁC NHẬN] A | [FORM] Phần E câu 4 |
| Hạn dùng | **30 ngày** (cùng câu hỏi với voucher đổi quà; số liệu như trên) | [FORM] Phần E câu 5. Tham chiếu: Starbucks 7 ngày (Gold) và 30 ngày (Reserve) (Starbucks Corporation, 2026) |
| Số lần | 1 voucher mỗi khách mỗi năm | Hệ quả của sự kiện sinh nhật hằng năm; mã duy nhất theo quy tắc nền 4 |

## 6. Việc cần A xác nhận
1. Discount & Loyalty có trên Community 17.0 không: tài liệu Odoo 17.0 không nêu phiên bản (Odoo S.A., n.d.); sách Cybrosys mô tả trong bản Community nhưng không nói giới hạn (Cybrosys Technologies, n.d.). Tự kiểm tra: Settings > Pricing > bật "Discounts, Loyalty & Gift Card".
2. Hạng thành viên tính bằng `dominos_crm_extension` hay tính năng có sẵn (Odoo 17.0 không nêu khái niệm hạng; Odoo S.A., n.d.).
3. Cách lưu điểm xếp hạng và điểm khả dụng; hạn dùng của điểm; mã kỹ thuật của hạng (file 07: `[A cập nhật]`).

## 7b. Số liệu khảo sát dùng cho các quyết định trên (n = 50)
- Người trả lời: 28/50 (56%) thuộc nhóm 16-24 tuổi, mẫu lệch về học sinh, sinh viên; 5 người bỏ trống toàn bộ phần sau nên phần E có 45 câu trả lời hợp lệ. Nêu hạn chế này trong báo cáo.
- Mức mong muốn tính năng (thang 1-5, n = 45): tích điểm và đổi quà 4,22; voucher sinh nhật 4,02; đặt số lượng lớn 3,96; hạng thành viên 3,93; ưu đãi riêng khi lâu chưa đặt 3,91; một tài khoản mọi kênh 3,80; đặt lại 1 chạm 3,67; nhắc khi bỏ quên giỏ 3,49 (thấp nhất).
- Nhắc quay lại sau bao lâu không đặt (cho QT-T): 1 tháng 20/45 (44%), 2 tháng 10, trên 3 tháng 5, 2 tuần 2, không muốn bị nhắc 8 (18%). Khoảng 30-60 ngày của QT-T phù hợp; 18% không muốn bị nhắc là căn cứ cho cờ đồng ý nhận tin. Tỷ lệ trung vị nằm ở ranh giới 1 tháng và 2 tháng (cộng dồn 49% đến hết 1 tháng).
- Nhánh giỏ hàng bỏ quên có điểm thấp nhất (3,49): giữ ở mức nhánh phụ của QT-T.


## Danh mục tài liệu tham khảo (APA 7)
Cybrosys Technologies. (n.d.). *Discounts, loyalty & gift card*. In *Odoo 17 Community book*. https://www.cybrosys.com/odoo/odoo-books/v17-ce/sales/discounts-loyalty-gift-card/

Domino's Pizza Vietnam Training Team. (2017). *Tài liệu MIT I: Domino's Pizza Vietnam* (Ver. 1.3) [Tài liệu đào tạo nội bộ].

Dorotic, M., Bijmolt, T. H. A., & Verhoef, P. C. (2012). Loyalty programmes: Current knowledge and research directions. *International Journal of Management Reviews, 14*(3), 217-237. https://doi.org/10.1111/j.1468-2370.2011.00314.x

Drèze, X., & Nunes, J. C. (2009). Feeling superior: The impact of loyalty program structure on consumers' perceptions of status. *Journal of Consumer Research, 35*(6), 890-905. https://doi.org/10.1086/593946

Kerr, R. (2019, August 9). Which pizza loyalty program reigns supreme? *The Points Guy*. https://thepointsguy.com/guide/pizza-loyalty-programs

Odoo S.A. (n.d.). *Discount and loyalty programs*. Odoo 17.0 documentation. https://www.odoo.com/documentation/17.0/applications/sales/sales/products_prices/loyalty_discount.html

Prior, D. D., Buttle, F., & Maklan, S. (2024). *Customer relationship management: Concepts, applications and technologies* (5th ed.). Routledge.

Restaurant Dive. (2023, September 12). *Domino's adds rewards categories, makes points earning faster*. https://www.restaurantdive.com/news/dominos-adds-rewards-categories-makes-points-earning-faster/693375/

Nhóm XX. (2026). *Khảo sát nhu cầu chương trình CRM của Domino's Pizza* [Dữ liệu khảo sát chưa công bố, n = 50]. Google Forms.

Starbucks Corporation. (2026, January 29). *Starbucks unveils reimagined loyalty program to deliver more meaningful value, personalization and engagement for members* [Press release]. https://investor.starbucks.com/news/financial-releases/news-details/2026/Starbucks-Unveils-Reimagined-Loyalty-Program-to-Deliver-More-Meaningful-Value-Personalization-and-Engagement-for-Members/default.aspx

## Lưu ý kiểm tra trước khi nộp
- Số trang giáo trình Prior et al. (2024) lấy từ bản văn bản đính kèm; đối chiếu bản in hoặc ebook.
- Tài liệu MIT I ghi "Ver 1.3, 10/2017, Soạn bởi Training Team" và có dòng "tài liệu bảo mật của Phòng Đào tạo Domino's Pizza, cấm chia sẻ". Nhóm cân nhắc khi trích dẫn trong báo cáo nộp.
- Bài Kerr (2019) cập nhật lần cuối 2022; chỉ dùng làm tham chiếu cấu trúc.
- Số liệu Starbucks, Papa Rewards, Hut Rewards là chương trình của Mỹ.

## Nhật ký đề xuất (dán vào `docs/SESSION_LOG.md`)
```
- [10/11] [C] Việc: rà lại bảng loyalty, mọi tham số có nguồn hoặc chuyển thành "CHỜ SỐ LIỆU TỪ FORM"; bỏ các số không có nguồn | Kết quả: đạt | Vướng mắc: chờ kết quả khảo sát để chốt ngưỡng hạng, bậc quà, voucher sinh nhật; cần nguồn tỷ giá USD/VND | Kế tiếp: thu form, điền số, họp chốt; gửi A, B
```
- [07/12] [C] Việc: điền số liệu form (n = 50) vào bảng loyalty v4: Kim Cương 20 đơn/12 tháng, Vàng 4 đơn, pizza 1.500.000 VND, voucher sinh nhật 80.000 VND phát đầu tháng sinh nhật, hạn 30 ngày | Kết quả: đã điền | Vướng mắc: cần giá pizza từ menu, tỷ giá hoặc tỷ lệ điểm/VND, A xác nhận cron hằng tháng | Kế tiếp: báo nhóm duyệt, B đối chiếu ngưỡng hạng
