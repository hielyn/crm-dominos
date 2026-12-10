# Rule Odoo "On webhook": nhận form Đặt tiệc (Contact Form 7) từ WordPress và tạo lead.
# Dán phần code bên dưới vào hành động Execute Code của rule (xem README.md cùng thư mục).
#
# Biến có sẵn khi Odoo chạy: env, record (Sales Team do Target Record trả về), payload (JSON WordPress gửi),
# UserError, log. Không được import (Odoo chạy code trong safe_eval).
#
# payload do plugin wordpress/dominos-odoo-connector gửi:
# {"contact_name", "company_name", "phone", "email", "event_date" (YYYY-MM-DD), "event_time",
#  "guest_count", "event_location", "expected_budget", "notes", "source", "campaign", "submission_id"}

email = (payload.get("email") or "").strip().lower()
contact = (payload.get("contact_name") or "").strip()
if not email or not contact:
    raise UserError("Thiếu tên hoặc email người liên hệ")
phone = (payload.get("phone") or "").strip()
company = (payload.get("company_name") or "").strip()
Partner = env["res.partner"]

# 1. Khách hàng: khớp email (không phân biệt hoa thường), chưa có thì tạo -> không tạo 2 liên hệ trùng email (A8c)
partner = Partner.search([("email", "=ilike", email)], limit=1)
if not partner:
    vals = {"name": contact, "email": email, "phone": phone}
    if company:
        # Odoo 20 không còn ô "Là công ty" (is_company luôn False): công ty = liên hệ cấp cao nhất cùng tên
        company_partner = Partner.search([("name", "=ilike", company), ("parent_id", "=", False)], limit=1)
        if not company_partner:
            company_partner = Partner.create({"name": company})
        vals["parent_id"] = company_partner.id
    partner = Partner.create(vals)

# 2. Nguồn luôn là "Website WordPress" (A8a)
Source = env["utm.source"]
source = Source.search([("name", "=", "Website WordPress")], limit=1) or Source.create({"name": "Website WordPress"})

# 3. Không tạo lead trùng khi WordPress gửi lại cùng một lần submit
ref = "WP-%s" % (payload.get("submission_id") or "")
if payload.get("submission_id") and env["crm.lead"].search_count([("referred", "=", ref)]):
    log("Bỏ qua submit đã nhận: %s" % ref)
else:
    guests = str(payload.get("guest_count") or "").strip()
    budget = "".join(ch for ch in str(payload.get("expected_budget") or "") if ch.isdigit())
    lines = [
        "Ngày giờ tổ chức: %s %s" % (payload.get("event_date") or "", payload.get("event_time") or ""),
        "Số suất: %s" % guests,
        "Địa điểm: %s" % (payload.get("event_location") or ""),
        "Ngân sách dự kiến: %s" % (payload.get("expected_budget") or "chưa nêu"),
        "Ghi chú: %s" % (payload.get("notes") or ""),
        "Chiến dịch: %s" % (payload.get("campaign") or ""),
    ]
    vals = {
        "name": "Đặt tiệc %s suất - %s" % (guests or "?", company or contact),
        "type": "lead",
        "partner_id": partner.id,
        "contact_name": contact,
        "partner_name": company,
        "email_from": email,
        "phone": phone,
        "team_id": record.id,
        # Webhook chạy dưới Public user: giao lead cho trưởng nhóm (không có thì thành viên đầu tiên)
        "user_id": (record.user_id or record.member_ids[:1]).id,
        "source_id": source.id,
        "referred": ref if payload.get("submission_id") else False,
        "description": "<br/>".join(lines),
    }
    if budget:
        vals["expected_revenue"] = int(budget)
    if payload.get("event_date"):
        vals["date_deadline"] = payload.get("event_date")
    lead = env["crm.lead"].create(vals)
    log("Tạo lead %s từ form WordPress" % lead.id)
