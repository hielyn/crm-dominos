"""Tự kiểm phần cá nhân C1-C8 (De_Bai_CaNhan.pdf) trên database nhóm. CHỈ ĐỌC, không ghi gì.

Chạy:  python scripts/check_c1_c8.py --mssv 24520954
Cần ODOO_URL, ODOO_API_KEY trong .env (key của bất kỳ thành viên quản trị nào; script tìm user theo login chứa MSSV).
Kết quả là ước tính theo tiêu chí của đề; GV chấm trên giao diện, các mục ghi "LƯU Ý" nên tự mở bản ghi xem lại.
"""
from __future__ import annotations

import argparse
import re
import sys
from datetime import date, datetime, timedelta
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent.parent / "integrations"))
from odoo_json2 import OdooJson2  # noqa: E402

GRADING_DAY = date(2026, 12, 14)  # ngày GV chấm (sau hạn 13/12), dùng cho kiểm tra A9

c: OdooJson2
results: list[tuple[str, bool, float, str]] = []


def sr(model, domain, fields, all_active=False, **kw):
    params = {"domain": domain, "fields": fields, **kw}
    if all_active:
        params["context"] = {"active_test": False}
    return c.call(model, "search_read", **params)


def check(code: str, ok: bool, pts: float, detail: str = ""):
    results.append((code, ok, pts, detail))


def note(text: str):
    results.append(("", None, 0, text))


def dt(s: str | None) -> datetime | None:
    return datetime.strptime(s[:19], "%Y-%m-%d %H:%M:%S") if s else None


def strip_html(s) -> str:
    return re.sub(r"<[^>]+>", " ", s or "").strip()


def m2o_id(v):
    return v[0] if isinstance(v, list) and v else (v or False)


def main():
    global c
    ap = argparse.ArgumentParser()
    ap.add_argument("--mssv", required=True)
    args = ap.parse_args()
    mssv = args.mssv.strip()
    suffix, dom = f" - {mssv}", f"@{mssv}.example.com"
    ends = lambda s: (s or "").strip().endswith(suffix)  # noqa: E731
    mail_ok = lambda e: (e or "").strip().lower().endswith(dom)  # noqa: E731
    c = OdooJson2()

    users = sr("res.users", [["login", "ilike", mssv]], ["name", "login", "tz", "signature", "partner_id"])
    if len(users) != 1:
        sys.exit(f"Không tìm được đúng 1 user có login chứa {mssv} (tìm thấy {len(users)}).")
    u = users[0]
    uid, upid = u["id"], m2o_id(u["partner_id"])
    print(f"User: {u['name']} (id {uid})\n")

    xml = c.ids_by_xmlid(["mt_note", "mt_comment", "mail_activity_data_call"], module="mail")
    st = {(s["res_model"], s["name"]): s["id"] for s in sr("mail.message.subtype", [["res_model", "in", ["crm.lead", "helpdesk.ticket", "sale.order"]]], ["name", "res_model"])}
    ST_STAGE, ST_WON, ST_LOST, ST_RESTORE = (st.get(("crm.lead", n)) for n in ("Stage Changed", "Opportunity Won", "Opportunity Lost", "Opportunity Restored"))
    ST_SO_SENT, ST_HD_STAGE = st.get(("sale.order", "Quotation sent")), st.get(("helpdesk.ticket", "Stage Changed"))
    CALL = xml.get("mail_activity_data_call")

    def msgs(model, rid, **flt):
        d = [["model", "=", model], ["res_id", "=", rid]]
        for k, v in flt.items():
            d.append([k, "in" if isinstance(v, list) else "=", v])
        return sr("mail.message", d, ["subtype_id", "message_type", "author_id", "date", "body", "mail_activity_type_id"])

    def commercial(pids):
        pids = [p for p in pids if p]
        return {p["id"]: m2o_id(p["commercial_partner_id"]) for p in sr("res.partner", [["id", "in", pids]], ["commercial_partner_id"], all_active=True)} if pids else {}

    # ---------------- C1 ----------------
    has_avatar = c.call("res.users", "search_count", domain=[["id", "=", uid], ["image_1920", "!=", False]]) > 0
    sig = strip_html(u["signature"])
    tz_ok = u["tz"] == "Asia/Ho_Chi_Minh"
    check("C1a", has_avatar and bool(sig) and tz_ok, 0.15,
          f"avatar={'có' if has_avatar else 'KHÔNG'}, tz={u['tz']}{'' if tz_ok else ' (đổi sang Asia/Ho_Chi_Minh)'}, chữ ký='{sig[:40]}'")
    if sig.lower() in ("administrator", "") or u["name"].split()[0].lower() not in sig.lower():
        note("C1a: Email Signature nên có họ tên của bạn (đề bước 1).")

    comps = sr("res.partner", [["is_company", "=", True], ["name", "ilike", mssv], ["create_uid", "=", uid]],
               ["name", "email", "phone", "user_id"], all_active=True)
    good_comps = [p for p in comps if ends(p["name"]) and mail_ok(p["email"]) and p["phone"]]
    check("C1b", len(good_comps) >= 3, 0.35, f"{len(good_comps)}/3 công ty đúng tên, email, điện thoại (tìm thấy {len(comps)} công ty chứa MSSV)")
    comp_ids = [p["id"] for p in good_comps]
    kids = sr("res.partner", [["parent_id", "in", comp_ids], ["is_company", "=", False]],
              ["name", "email", "phone", "function", "parent_id"], all_active=True) if comp_ids else []
    per = {cid: 0 for cid in comp_ids}
    for k in kids:
        if ends(k["name"]) and mail_ok(k["email"]) and k["phone"] and k["function"]:
            per[m2o_id(k["parent_id"])] += 1
    check("C1c", len(good_comps) >= 3 and all(n >= 2 for n in per.values()), 0.35,
          ", ".join(f"{p['name']}: {per[p['id']]} người" for p in good_comps) or "chưa có công ty")
    check("C1d", len(good_comps) >= 3 and all(m2o_id(p["user_id"]) == uid for p in good_comps), 0.15,
          ", ".join(f"{p['name']}: {p['user_id'][1] if p['user_id'] else 'trống'}" for p in good_comps))

    # ---------------- C2 ----------------
    LF = ["name", "type", "email_from", "phone", "source_id", "tag_ids", "partner_id", "date_conversion", "active",
          "won_status", "lost_reason_id", "user_id", "team_id", "expected_revenue", "date_deadline", "priority",
          "stage_id", "create_date", "create_uid", "order_ids"]
    mine = sr("crm.lead", [["name", "ilike", mssv]], LF, all_active=True)
    by_me = [l for l in mine if m2o_id(l["create_uid"]) == uid]

    def born_lead(l):
        if l["type"] == "lead":
            return True
        conv, cre = dt(l["date_conversion"]), dt(l["create_date"])
        return bool(conv and cre and conv - cre > timedelta(seconds=10))

    lead_born = [l for l in by_me if ends(l["name"]) and born_lead(l) and not l["name"].lower().startswith("kiểm tra rule")]
    good_a = [l for l in lead_born if mail_ok(l["email_from"]) and l["phone"] and l["source_id"] and l["tag_ids"]]
    check("C2a", len(good_a) >= 6, 0.50, f"{len(good_a)}/6 lead đủ email, phone, Source, tag (tạo ở dạng lead: {len(lead_born)})")

    email_leads = []
    for l in mine:
        if ends(l["name"]) and msgs("crm.lead", l["id"], message_type="email"):
            email_leads.append(l)
    ok_b = [l for l in email_leads if m2o_id(l["user_id"]) == uid]
    check("C2b", bool(ok_b), 0.35, f"lead từ email: {[l['name'] for l in email_leads] or 'chưa có'}"
          + ("" if ok_b or not email_leads else " (chưa đặt Salesperson là bạn)"))

    ids_a = [l["id"] for l in good_a]
    acts = sr("mail.activity", [["res_model", "=", "crm.lead"], ["res_id", "in", ids_a], ["activity_type_id", "=", CALL], ["create_uid", "=", uid]],
              ["res_id", "active", "summary"], all_active=True) if ids_a else []
    check("C2c", len(acts) >= 6, 0.15, f"{len(acts)}/6 activity Call do bạn tạo trên các lead C2a (kể cả đã Done)")

    opps_a = [l for l in good_a if l["type"] == "opportunity" and l["partner_id"]]
    comm = commercial([m2o_id(l["partner_id"]) for l in opps_a])
    linked = [l for l in opps_a if comm.get(m2o_id(l["partner_id"])) in comp_ids]
    check("C2d", len(opps_a) >= 4 and bool(linked), 0.35, f"{len(opps_a)}/4 đã thành cơ hội có khách; gắn công ty C1: {len(linked)}")
    lost_leads = [l for l in good_a if l["type"] == "lead" and (l["won_status"] == "lost" or not l["active"]) and l["lost_reason_id"]]
    check("C2e", len(lost_leads) >= 2, 0.35, f"{len(lost_leads)}/2 lead bị Lost khi còn là lead, có lý do")

    # ---------------- C3 ----------------
    def by_user(ms, subtype=None, mtype=None):
        return [m for m in ms if m2o_id(m["author_id"]) == upid and (subtype is None or m2o_id(m["subtype_id"]) == subtype)
                and (mtype is None or m["message_type"] in mtype)]

    def so_info(opp):
        sos = sr("sale.order", [["opportunity_id", "=", opp["id"]]], ["name", "state", "invoice_ids", "partner_id", "date_order", "create_date"])
        out = []
        for so in sos:
            lines = sr("sale.order.line", [["order_id", "=", so["id"]], ["display_type", "=", False]], ["product_id", "discount"])
            sm = msgs("sale.order", so["id"])
            sent = bool(by_user(sm, mtype=["comment", "email", "email_outgoing"])) or any(m2o_id(m["subtype_id"]) == ST_SO_SENT for m in sm)
            inv = sr("account.move", [["id", "in", so["invoice_ids"]], ["move_type", "=", "out_invoice"]], ["state", "payment_state"]) if so["invoice_ids"] else []
            out.append({**so, "lines": lines, "sent": sent, "inv": inv,
                        "products": {m2o_id(x["product_id"]) for x in lines}})
        return out

    won = [l for l in opps_a if l["won_status"] == "won"]
    c3 = []
    for o in won:
        ms = msgs("crm.lead", o["id"])
        sos = so_info(o)
        ev = sr("calendar.event", [["opportunity_id", "=", o["id"]]], ["partner_ids"])
        cust_comm = comm.get(m2o_id(o["partner_id"]))
        att = commercial([p for e in ev for p in e["partner_ids"] if p != upid])
        done = sr("mail.activity", [["res_model", "=", "crm.lead"], ["res_id", "=", o["id"]], ["active", "=", False], ["feedback", "!=", False]], ["feedback"], all_active=True)
        good_so = [s for s in sos if len(s["lines"]) >= 2 and any(x["discount"] > 0 for x in s["lines"]) and s["sent"]]
        c3.append({
            "o": o, "sos": good_so,
            "a": o["expected_revenue"] > 0 and bool(o["date_deadline"]) and o["priority"] not in ("0", False) and m2o_id(o["user_id"]) == uid and bool(o["team_id"]),
            "b": len(by_user(ms, ST_STAGE)) >= 3,
            "c": any(v == cust_comm for v in att.values()),
            "d": bool(by_user(ms, xml.get("mt_note"), ["comment"])) and bool(by_user(ms, xml.get("mt_comment"), ["comment", "email_outgoing"])) and bool(done),
            "e": bool(good_so),
            "f": any(s["state"] == "sale" and any(i["state"] == "posted" for i in s["inv"]) for s in good_so),
            "g": any(i["state"] == "posted" and i["payment_state"] in ("paid", "in_payment") for s in good_so for i in s["inv"]),
            "h": bool(by_user(ms, ST_WON)),
            "stage_n": len(by_user(ms, ST_STAGE)),
        })
    pts = {"a": .30, "b": .35, "c": .15, "d": .35, "e": .35, "f": .35, "g": .30, "h": .35}
    for k, p in pts.items():
        okn = [x for x in c3 if x[k]]
        extra = f" (số lần đổi giai đoạn: {[x['stage_n'] for x in c3]})" if k == "b" else ""
        check(f"C3{k}", len(okn) >= 2, p, f"{len(okn)}/2 cơ hội Won đạt; cơ hội Won từ lead C2: {[x['o']['name'] for x in c3] or 'chưa có'}{extra}")
    c3_good = [x for x in c3 if x["e"]]
    c3_cust = {}  # commercial partner -> (earliest order date, products)
    for x in c3_good:
        for s in x["sos"]:
            cp = commercial([m2o_id(s["partner_id"])]).get(m2o_id(s["partner_id"]))
            d0, prods = c3_cust.get(cp, (None, set()))
            sd = dt(s["date_order"])
            c3_cust[cp] = (min(filter(None, [d0, sd])) if (d0 or sd) else None, prods | s["products"])

    # ---------------- C4 ----------------
    c4 = []
    for o in opps_a:
        if o in won:
            continue
        ms = msgs("crm.lead", o["id"])
        lost_m, rest_m = by_user(ms, ST_LOST), by_user(ms, ST_RESTORE)
        if not lost_m:
            continue
        sos = so_info(o)
        rdate = max((dt(m["date"]) for m in rest_m), default=None)
        acts4 = sr("mail.activity", [["res_model", "=", "crm.lead"], ["res_id", "=", o["id"]]], ["summary", "date_deadline"], all_active=True)
        want = f"liên hệ lại - {mssv}"
        act_ok = rdate and any((a["summary"] or "").strip().lower() == want and a["date_deadline"]
                               and date.fromisoformat(a["date_deadline"]) >= (rdate + timedelta(days=30)).date() for a in acts4)
        reason = any(re.search(r"lý do|lost reason", strip_html(m["body"]), re.I) for m in lost_m)
        c4.append({"o": o, "a": any(s["sent"] for s in sos), "reason": reason, "b": bool(rest_m) and o["active"] and o["won_status"] != "lost", "c": bool(act_ok)})
    best = max(c4, key=lambda x: (x["a"], x["b"], x["c"]), default=None)
    check("C4a", bool(best and best["a"]), 0.35, f"cơ hội: {best['o']['name'] if best else 'chưa có cơ hội bị Lost do bạn đánh dấu'}"
          + ("" if not best or best["a"] else " (chưa thấy báo giá đã gửi)"))
    if best and not best["reason"]:
        note("C4a: không đọc được lý do thất bại trong tin Lost ở chatter; mở cơ hội kiểm tra đã chọn Lost Reason.")
    check("C4b", bool(best and best["b"]), 0.35, "đã Restore và đang mở" if best and best["b"] else "chưa Restore")
    check("C4c", bool(best and best["c"]), 0.30, f"activity 'Liên hệ lại - {mssv}' hạn ≥ ngày khôi phục + 30 ngày")

    # ---------------- C5 ----------------
    upsell_tag = sr("crm.tag", [["name", "=ilike", "upsell"]], ["id"])
    tag_id = upsell_tag[0]["id"] if upsell_tag else -1
    ups = [l for l in by_me if ends(l["name"]) and tag_id in l["tag_ids"] and l["type"] == "opportunity"]
    c5 = []
    for o in ups:
        cp = commercial([m2o_id(o["partner_id"])]).get(m2o_id(o["partner_id"]))
        d0, prods = c3_cust.get(cp, (None, set()))
        sos = so_info(o)
        c5.append({"o": o,
                   "a": cp in c3_cust and (d0 is None or dt(o["create_date"]) > d0),
                   "b": any(s["state"] == "sale" and (s["products"] - prods) for s in sos) and cp in c3_cust,
                   "c": o["won_status"] == "won" and bool(by_user(msgs("crm.lead", o["id"]), ST_WON))})
    b5 = max(c5, key=lambda x: (x["a"], x["b"], x["c"]), default=None)
    check("C5a", bool(b5 and b5["a"]), 0.30, f"cơ hội Upsell: {b5['o']['name'] if b5 else 'chưa có'}")
    check("C5b", bool(b5 and b5["b"]), 0.40, "báo giá đã Confirm có sản phẩm mới so với đơn C3")
    check("C5c", bool(b5 and b5["c"]), 0.30, "đã Won do bạn đánh dấu")

    # ---------------- C6 ----------------
    tks = sr("helpdesk.ticket", [["name", "ilike", mssv], ["create_uid", "=", uid]], ["name", "partner_id", "user_id", "stage_id"], all_active=True)
    stages = {s["id"]: s for s in sr("helpdesk.stage", [], ["name", "fold"])}
    c6 = []
    for t in tks:
        cp = commercial([m2o_id(t["partner_id"])]).get(m2o_id(t["partner_id"]))
        ms = msgs("helpdesk.ticket", t["id"])
        stg = stages.get(m2o_id(t["stage_id"]), {})
        c6.append({"t": t,
                   "a": ends(t["name"]) and cp in c3_cust and m2o_id(t["user_id"]) == uid,
                   "b": bool(by_user(ms, xml.get("mt_comment"), ["comment", "email_outgoing"])),
                   "c": stg.get("name", "").lower() in ("solved", "đã giải quyết") and bool(by_user(ms, ST_HD_STAGE))})
    b6 = max(c6, key=lambda x: (x["a"], x["b"], x["c"]), default=None)
    check("C6a", bool(b6 and b6["a"]), 0.35, f"ticket: {b6['t']['name'] if b6 else 'chưa có'}"
          + (f", giai đoạn {b6['t']['stage_id'][1]}" if b6 else ""))
    check("C6b", bool(b6 and b6["b"]), 0.15, "Send message của bạn trên ticket")
    check("C6c", bool(b6 and b6["c"]), 0.50, "ở Solved, do bạn chuyển")

    # ---------------- C7 ----------------
    rules = sr("base.automation", [["name", "ilike", mssv], ["create_uid", "=", uid]],
               ["name", "model_name", "active", "filter_domain", "action_server_ids", "create_date", "trigger"], all_active=True)
    r_ok = []
    for r in rules:
        acts_r = sr("ir.actions.server", [["id", "in", r["action_server_ids"]]], ["state"]) if r["action_server_ids"] else []
        if (ends(r["name"]) and r["model_name"] == "crm.lead" and r["active"] and mssv in (r["filter_domain"] or "")
                and acts_r and all(a["state"] != "code" for a in acts_r)):
            r_ok.append(r)
    check("C7a", bool(r_ok), 0.35, f"rule: {[r['name'] for r in rules] or 'chưa có'}"
          + ("" if r_ok or not rules else " (kiểm tra: model, đang bật, domain chứa MSSV, không Execute Code)"))
    c7b = False
    if r_ok:
        t0 = min(dt(r["create_date"]) for r in r_ok)
        newer = [l for l in mine if dt(l["create_date"]) > t0]
        if newer:
            a7 = sr("mail.activity", [["res_model", "=", "crm.lead"], ["res_id", "in", [l["id"] for l in newer]], ["summary", "ilike", mssv]], ["res_id"], all_active=True)
            c7b = bool(a7)
    check("C7b", c7b, 0.65, "lead tạo sau rule có activity Summary chứa MSSV")

    # ---------------- C8 ----------------
    favs = sr("ir.filters", [["name", "ilike", mssv]], ["name", "model_id", "domain", "context", "user_ids"], all_active=True)
    private = [f for f in favs if ends(f["name"]) and f["user_ids"] == [uid]]
    fa = [f for f in private if f["model_id"] == "crm.lead" and "user_id" in (f["domain"] or "") and "stage_id" in (f["context"] or "")]
    fb = [f for f in private if f["model_id"] == "sale.report" and "user_id" in (f["domain"] or "") and "partner_id" in (f["context"] or "")]
    check("C8a", bool(fa), 0.40, f"Favorite riêng của bạn: {[(f['name'], f['model_id']) for f in favs] or 'chưa có'}")
    check("C8b", bool(fb), 0.40, "Favorite riêng trên sale.report, lọc Salesperson, nhóm theo Customer")

    # ---------------- A9 (pipeline sạch) ----------------
    open_mine = [l for l in mine if l["active"] and l["won_status"] != "won" and l["won_status"] != "lost"]
    for l in open_mine:
        acts_o = sr("mail.activity", [["res_model", "=", "crm.lead"], ["res_id", "=", l["id"]]], ["date_deadline", "summary"])
        probs = []
        if not acts_o:
            probs.append("không có activity kế tiếp")
        late = [a for a in acts_o if date.fromisoformat(a["date_deadline"]) < GRADING_DAY - timedelta(days=7)]
        if late:
            probs.append(f"{len(late)} activity quá hạn > 7 ngày")
        if l["type"] == "opportunity":
            if not l["expected_revenue"]:
                probs.append("Expected Revenue = 0")
            if not l["date_deadline"] or date.fromisoformat(l["date_deadline"]) < GRADING_DAY:
                probs.append(f"Expected Closing {l['date_deadline'] or 'trống'} (cần ≥ {GRADING_DAY:%d/%m/%Y})")
            if not l["user_id"] or not l["team_id"]:
                probs.append("thiếu Salesperson hoặc Sales Team")
        if probs:
            note(f"A9: {l['name']}: " + "; ".join(probs))

    # ---------------- In kết quả ----------------
    total = got = 0.0
    for code, ok, p, detail in results:
        if ok is None:
            print(f"  [LƯU Ý] {detail}")
            continue
        total += p
        got += p if ok else 0
        print(f"{'[ĐẠT] ' if ok else '[CHƯA]'} {code} ({p:.2f}): {detail}")
    print(f"\nƯớc tính: {got:.2f}/{total:.2f} điểm (thang đề 10; chưa tính phần GV kiểm tra bằng mắt).")


if __name__ == "__main__":
    if hasattr(sys.stdout, "reconfigure"):
        sys.stdout.reconfigure(encoding="utf-8")
    main()
