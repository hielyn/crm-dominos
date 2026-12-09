"""Tự kiểm A4, A8c, A9 trên database của nhóm (CHỈ ĐỌC, không ghi gì).

Chạy:  python scripts/check_a4_a9.py
Nên chạy lại tối 12/12 và sáng 13/12, vì thầy chấm A9 theo trạng thái ngay sau hạn nộp.
"""
from __future__ import annotations

import collections
import sys
from datetime import date, timedelta
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT / "integrations"))
from odoo_json2 import OdooJson2  # noqa: E402

DEADLINE = "2026-12-13"
ALL = ["active", "in", [True, False]]


def mark(ok: bool) -> str:
    return "ĐẠT " if ok else "THIẾU"


def main() -> None:
    sys.stdout.reconfigure(encoding="utf-8")
    o = OdooJson2()

    # ---------- A4 ----------
    partners = o.search_read("res.partner", [["email", "=ilike", "%.example.com"]], ["is_company", "parent_id"])
    companies_with_contact = {p["parent_id"][0] for p in partners if p["parent_id"]}
    print(f"[{mark(len(partners) >= 30 and len(companies_with_contact) >= 10)}] A4a  {len(partners)} liên hệ "
          f"*.example.com, {len(companies_with_contact)} công ty có người liên hệ")

    products = o.search_read("product.template", [["default_code", "!=", False], ["list_price", ">", 0]],
                             ["categ_id"])
    cats = {p["categ_id"][0] for p in products if p["categ_id"]}
    print(f"[{mark(len(products) >= 15 and len(cats) >= 3)}] A4b  {len(products)} sản phẩm, {len(cats)} nhóm")

    leads = o.search_read("crm.lead", [ALL], ["type", "team_id", "date_deadline", "won_status", "active",
                                              "lost_reason_id", "expected_revenue", "user_id", "activity_ids",
                                              "name"])
    teams = {l["team_id"][0] for l in leads if l["team_id"]}
    months = sorted({l["date_deadline"][:7] for l in leads if l["date_deadline"]})
    print(f"[{mark(len(leads) >= 50 and len(teams) >= 2 and len(months) >= 3)}] A4c  {len(leads)} lead/cơ hội, "
          f"{len(teams)} team, Expected Closing {months[0] if months else '-'} -> {months[-1] if months else '-'} "
          f"({len(months)} tháng). Số lead đã Convert: kiểm tra tay (>= 5)")

    orders = o.search_read("sale.order", [], ["state", "opportunity_id"])
    confirmed = [s for s in orders if s["state"] == "sale"]
    print(f"[{mark(len(orders) >= 15 and len(confirmed) >= 8)}] A4d  {len(orders)} báo giá, "
          f"{len(confirmed)} đã xác nhận")

    won = [l for l in leads if l["won_status"] == "won"]
    lost = [l for l in leads if l["won_status"] == "lost"]
    lost_ok = [l for l in lost if l["lost_reason_id"]]
    print(f"[{mark(len(won) >= 10 and len(lost_ok) >= 5)}] A4e  {len(won)} Won, {len(lost_ok)} Lost có lý do")

    # ---------- A8c ----------
    emails = collections.Counter(
        (p["email"] or "").strip().lower()
        for p in o.search_read("res.partner", [ALL, ["email", "!=", False]], ["email"]))
    dup = [e for e, n in emails.items() if e and n > 1]
    print(f"[{mark(not dup)}] A8c  liên hệ trùng email: {len(dup)} {dup[:5]}")

    # ---------- A9 ----------
    open_opps = [l for l in leads if l["type"] == "opportunity" and l["active"] and l["won_status"] == "pending"]
    with_act = [l for l in open_opps if l["activity_ids"]]
    ratio = len(with_act) / len(open_opps) if open_opps else 1
    print(f"[{mark(ratio >= 0.8)}] A9a  {len(with_act)}/{len(open_opps)} cơ hội mở có activity ({ratio:.0%})")
    for l in [l for l in open_opps if not l["activity_ids"]][:10]:
        print(f"         thiếu activity: {l['name']}")

    limit = (date.fromisoformat(DEADLINE) - timedelta(days=7)).isoformat()
    open_ids = [l["id"] for l in leads if l["active"] and l["won_status"] == "pending"]
    late = o.search_read("mail.activity", [["res_model", "=", "crm.lead"], ["res_id", "in", open_ids],
                                           ["date_deadline", "<", limit]], ["res_name", "date_deadline"])
    print(f"[{mark(not late)}] A9b  activity quá hạn quá 7 ngày (tính tới {DEADLINE}): {len(late)}")
    for a in late[:10]:
        print(f"         {a['res_name']} (hạn {a['date_deadline']})")

    bad = []
    for l in open_opps:
        why = []
        if not l["expected_revenue"] or l["expected_revenue"] <= 0:
            why.append("Expected Revenue")
        if not l["date_deadline"] or l["date_deadline"] < DEADLINE:
            why.append("Expected Closing")
        if not l["user_id"]:
            why.append("Salesperson")
        if not l["team_id"]:
            why.append("sales team")
        if why:
            bad.append((l["name"], why))
    print(f"[{mark(not bad)}] A9c  cơ hội mở thiếu thông tin: {len(bad)}")
    for name, why in bad[:15]:
        print(f"         {name}: {', '.join(why)}")

    won_with_so = {s["opportunity_id"][0] for s in confirmed if s["opportunity_id"]}
    won_bad = [l["name"] for l in won if l["id"] not in won_with_so]
    lost_bad = [l["name"] for l in lost if not l["lost_reason_id"]]
    print(f"[{mark(not won_bad and not lost_bad)}] A9d  Won thiếu đơn xác nhận: {len(won_bad)}; "
          f"Lost thiếu lý do: {len(lost_bad)}")
    for name in (won_bad + lost_bad)[:10]:
        print(f"         {name}")


if __name__ == "__main__":
    main()
