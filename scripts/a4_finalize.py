"""Hoàn tất A4 sau khi import data/odoo-edu (phần nhóm, được phép làm qua API).

Theo data/odoo-edu/a4_plan.csv:
  won  -> xác nhận (action_confirm) báo giá tạo từ cơ hội, rồi đánh dấu Won (action_set_won)
  lost -> đánh dấu Lost với lý do thất bại (action_set_lost)
  open -> nếu cơ hội chưa có activity: lên lịch activity Call còn hạn (A9a)
Lead (action=lead) để Lan Convert tay >= 6 lead trên giao diện (A4c).

KHÔNG dùng cho phần cá nhân C1-C8.

Chạy:  python scripts/a4_finalize.py --dry-run   (xem trước, không ghi)
       python scripts/a4_finalize.py
"""
from __future__ import annotations

import argparse
import csv
import sys
from datetime import date, timedelta
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT / "integrations"))
from odoo_json2 import OdooJson2, OdooError  # noqa: E402

PLAN = ROOT / "data" / "odoo-edu" / "a4_plan.csv"


def main() -> None:
    sys.stdout.reconfigure(encoding="utf-8")
    ap = argparse.ArgumentParser()
    ap.add_argument("--dry-run", action="store_true", help="chỉ in việc sẽ làm")
    args = ap.parse_args()

    plan = list(csv.DictReader(open(PLAN, encoding="utf-8")))
    odoo = OdooJson2()
    ids = odoo.ids_by_xmlid([p["id"] for p in plan])
    missing = [p["id"] for p in plan if p["id"] not in ids]
    if missing:
        print(f"Chưa thấy {len(missing)} bản ghi đã import (ví dụ {missing[:3]}). Import 5_leads.csv trước.")

    reasons = {r["name"]: r["id"] for r in odoo.search_read("crm.lost.reason", [], ["name"])}
    today = date.today()
    done = {"won": 0, "lost": 0, "activity": 0}

    for p in plan:
        lead_id = ids.get(p["id"])
        if not lead_id:
            continue
        lead = odoo.search_read("crm.lead", [["id", "=", lead_id], ["active", "in", [True, False]]],
                                ["name", "active", "won_status", "user_id", "activity_ids", "type"], limit=1)
        if not lead:
            continue
        lead = lead[0]
        try:
            if p["action"] == "won" and lead["won_status"] != "won":
                orders = odoo.search_read("sale.order", [["opportunity_id", "=", lead_id]], ["name", "state"])
                drafts = [o["id"] for o in orders if o["state"] in ("draft", "sent")]
                print(f"WON  {p['name']}: xác nhận {len(drafts)} báo giá")
                if not args.dry_run:
                    if drafts:
                        odoo.call("sale.order", "action_confirm", ids=drafts)
                    odoo.call("crm.lead", "action_set_won", ids=[lead_id])
                done["won"] += 1
            elif p["action"] == "lost" and lead["active"]:
                reason_id = reasons.get(p["lost_reason"])
                if not reason_id:
                    print(f"  Thiếu lý do thất bại '{p['lost_reason']}' trong CRM > Configuration > Lost Reasons")
                    continue
                print(f"LOST {p['name']}: {p['lost_reason']}")
                if not args.dry_run:
                    odoo.call("crm.lead", "action_set_lost", ids=[lead_id], lost_reason_id=reason_id)
                done["lost"] += 1
            elif p["action"] == "open" and lead["active"] and not lead["activity_ids"]:
                deadline = (today + timedelta(days=2 + done["activity"] % 5)).isoformat()
                print(f"CALL {p['name']}: hạn {deadline}")
                if not args.dry_run:
                    params = {"ids": [lead_id], "act_type_xmlid": "mail.mail_activity_data_call",
                              "date_deadline": deadline, "summary": "Gọi xác nhận nhu cầu"}
                    if lead["user_id"]:
                        params["user_id"] = lead["user_id"][0]
                    odoo.call("crm.lead", "activity_schedule", **params)
                done["activity"] += 1
        except OdooError as e:
            print(f"  LỖI với {p['name']}: {e}")

    mode = "Sẽ làm" if args.dry_run else "Đã làm"
    print(f"{mode}: {done['won']} won, {done['lost']} lost, {done['activity']} activity mới.")
    print("Việc tay còn lại: Convert >= 6 lead (type Lead) thành cơ hội, rồi chạy scripts/check_a4_a9.py.")


if __name__ == "__main__":
    main()
