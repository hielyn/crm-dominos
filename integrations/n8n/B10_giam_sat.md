# B10 · Nhân viên ảo 2 "Giám sát chất lượng" (bản nhẹ)
Chạy 8:00 mỗi ngày. Đọc ticket team **Chăm sóc khách hàng** (Customer Care, id 1), tìm việc bị bỏ quên, tính 4 chỉ số, gửi tổng hợp lên Telegram và nhắc người phụ trách. Mô hình AI (Groq) chỉ dùng để viết 2-3 câu nhận xét; thiếu thời gian thì bỏ node đó, workflow vẫn chạy.


File import: [B10_giam_sat.workflow.json](B10_giam_sat.workflow.json) (9 node, không chứa key). Sau khi import: gán credential `Odoo JSON-2` cho 3 node HTTP Request, `Telegram Dominos` và chat ID cho node Telegram, `Groq` cho node `Groq Chat Model`; bấm **Publish** sau khi Save.
## Kiểm tra (việc X) và chỉ số (Y)
| Loại | Nội dung |
|---|---|
| X1 | Ticket đang mở quá 4 giờ chưa có Send message nào gửi khách |
| X2 | Ticket ưu tiên cao (Priority ≥ 2) chưa giao người |
| X3 | Khách có ≥ 2 ticket trong 30 ngày |
| Y1 | Thời gian phản hồi đầu tiên trung bình (giờ) |
| Y2 | Tỷ lệ ticket đóng trong 24 giờ |
| Y3 | Tỷ lệ ticket mức cao trở lên |
| Y4 | Số ticket đang trễ (X1) |

## Workflow n8n "B10 Giam sat"
| # | Node | Cấu hình |
|---|---|---|
| 1 | **Schedule Trigger** | mỗi ngày 8:00 (múi giờ workflow: Asia/Ho_Chi_Minh). Khi demo bấm Execute workflow |
| 2 | **HTTP Request** "Lấy ticket" | `.../json/2/helpdesk.ticket/search_read`, body: `{"domain": [["team_id", "=", 1]], "fields": ["name", "create_date", "close_date", "user_id", "priority", "partner_id"], "limit": 500}` |
| 3 | **HTTP Request** "Lấy tin gửi khách" | Settings › **Execute Once** và **Always Output Data** (chưa có tin nào thì workflow vẫn chạy tiếp); `.../json/2/mail.message/search_read`, body (Expression) bên dưới |
| 4 | **Code** "Tính chỉ số" (Run Once for All Items) | JS bên dưới |
| 5 | **Basic LLM Chain** `Nhan xet (AI)` + Groq Chat Model (tùy chọn) | Prompt: `Viết 2-3 câu nhận xét ngắn bằng tiếng Việt cho trưởng nhóm CSKH từ số liệu sau, nêu 1 việc cần làm ngay: {{ $json.summary }}` |
| 6 | **Telegram** | Text: `{{ $('Tính chỉ số').item.json.summary }}` + xuống dòng + `{{ $json.text }}` (bỏ phần sau nếu không dùng node 5) |
| 7 | **Split Out** field `late` → **HTTP Request** | nhắc từng ticket trễ: `.../json/2/helpdesk.ticket/activity_schedule`, body `{{ JSON.stringify({ ids: [$json.id], act_type_xmlid: 'mail.mail_activity_data_todo', summary: 'Giám sát: phản hồi khách ngay', user_id: $json.user_id || undefined }) }}` |

Body node 3:
```
{{ JSON.stringify({
  domain: [["model", "=", "helpdesk.ticket"], ["message_type", "=", "comment"],
           ["subtype_id.internal", "=", false], ["res_id", "in", $('Lấy ticket').all().map(i => i.json.id)]],
  fields: ["res_id", "date"]
}) }}
```
Node 4:
```javascript
const H = 3600 * 1000;
const t = (s) => new Date(String(s).replace(' ', 'T') + 'Z').getTime(); // Odoo trả giờ UTC
const now = Date.now();
const tickets = $('Lấy ticket').all().map(i => i.json);
const firstReply = {};
for (const m of $('Lấy tin gửi khách').all().map(i => i.json)) {
  if (!m.res_id) continue; // Always Output Data trả 1 item rỗng khi chưa có tin nào
  const d = t(m.date);
  if (!firstReply[m.res_id] || d < firstReply[m.res_id]) firstReply[m.res_id] = d;
}
const open = tickets.filter(x => !x.close_date);
const late = open.filter(x => !firstReply[x.id] && now - t(x.create_date) > 4 * H);
const unassignedHigh = open.filter(x => Number(x.priority) >= 2 && !x.user_id);
const byPartner = {};
for (const x of tickets) if (x.partner_id && now - t(x.create_date) < 30 * 24 * H) {
  byPartner[x.partner_id[1]] = (byPartner[x.partner_id[1]] || 0) + 1;
}
const repeat = Object.entries(byPartner).filter(([, n]) => n >= 2).map(([name]) => name);
const replied = tickets.filter(x => firstReply[x.id]);
const avgFirst = replied.length ? replied.reduce((s, x) => s + (firstReply[x.id] - t(x.create_date)), 0) / replied.length / H : 0;
const closed24 = tickets.filter(x => x.close_date && t(x.close_date) - t(x.create_date) <= 24 * H).length;
const highShare = tickets.length ? tickets.filter(x => Number(x.priority) >= 2).length / tickets.length : 0;
const pct = (v) => (v * 100).toFixed(0) + '%';
const summary = [
  `[Giám sát CSKH] ${new Date().toLocaleDateString('vi-VN')}: ${tickets.length} ticket, ${open.length} đang mở`,
  `Phản hồi đầu tiên TB: ${avgFirst.toFixed(1)} giờ | Đóng trong 24h: ${pct(tickets.length ? closed24 / tickets.length : 0)} | Mức cao: ${pct(highShare)}`,
  `Trễ >4h chưa trả lời: ${late.length}${late.length ? ' (' + late.map(x => x.name).join('; ') + ')' : ''}`,
  `Ưu tiên cao chưa giao người: ${unassignedHigh.length}`,
  `Khách phản ánh ≥2 lần/30 ngày: ${repeat.length ? repeat.join(', ') : 'không có'}`,
].join('\n');
return [{ json: { summary, late: late.map(x => ({ id: x.id, user_id: x.user_id ? x.user_id[0] : null })) } }];
```
Đã kiểm tra trên database 11/12: ticket Solved có `close_date`; lọc `message_type = comment` + `subtype_id.internal = false` lấy đúng tin "Send message" gửi khách, bỏ qua log note.

## Minh chứng
Để 1 ticket thử quá 4 giờ không trả lời (hoặc tạm đổi 4 giờ thành 1 phút khi demo, nhớ đổi lại), chạy workflow, chụp tin Telegram và activity nhắc việc trên ticket.
