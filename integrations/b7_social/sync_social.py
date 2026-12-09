"""B7: đồng bộ tin nhắn mạng xã hội vào model Studio "Tương tác mạng xã hội" qua JSON-2.

Chạy:  python integrations/b7_social/sync_social.py [--file tuong_tac_mau.csv] [--dry-run]
Cấu hình model và tên field: config.json cùng thư mục. Key: ODOO_URL, ODOO_API_KEY trong .env.
"""
from __future__ import annotations

import argparse
import csv
import json
import sys
from datetime import datetime, timedelta
from pathlib import Path

HERE = Path(__file__).resolve().parent
sys.path.insert(0, str(HERE.parent))
from odoo_json2 import OdooJson2  # noqa: E402

# Ý định: từ khóa đơn giản, xét theo thứ tự
INTENTS = [
    ("Khiếu nại", ["trễ", "nguội", "sai món", "thiếu", "hủy", "tệ", "chậm"]),
    ("Đặt hàng", ["đặt", "giao lúc", "order"]),
    ("Hỏi giá", ["giá", "báo giá", "bao nhiêu", "khuyến mãi"]),
    ("Khen", ["ngon", "đẹp", "thích", "tuyệt"]),
]
LEAD_INTENTS = {"Đặt hàng", "Hỏi giá"}


def classify(text: str) -> str:
    low = text.lower()
    for intent, words in INTENTS:
        if any(w in low for w in words):
            return intent
    return "Khác"


def to_utc(local: str) -> str:
    """Giờ Việt Nam (UTC+7) -> chuỗi UTC Odoo cần."""
    return (datetime.strptime(local, "%Y-%m-%d %H:%M:%S") - timedelta(hours=7)).strftime("%Y-%m-%d %H:%M:%S")


def main() -> None:
    sys.stdout.reconfigure(encoding="utf-8")
    ap = argparse.ArgumentParser()
    ap.add_argument("--file", default=str(HERE / "tuong_tac_mau.csv"))
    ap.add_argument("--dry-run", action="store_true")
    args = ap.parse_args()

    cfg = json.loads((HERE / "config.json").read_text(encoding="utf-8"))
    F = cfg["fields"]
    model = cfg["model"]
    rows = list(csv.DictReader(open(args.file, encoding="utf-8-sig")))
    odoo = OdooJson2()

    seen = {r[F["ma_tin"]] for r in odoo.search_read(model, [[F["ma_tin"], "in", [x["ma_tin"] for x in rows]]],
                                                     [F["ma_tin"]])}
    team_id = odoo.id_by_name("crm.team", cfg["lead_team"])
    tag_id = odoo.id_by_name("crm.tag", cfg["lead_tag"])
    stats = {"bo_qua": 0, "tuong_tac": 0, "lead": 0, "khach_moi": 0}

    for r in rows:
        if r["ma_tin"] in seen:
            stats["bo_qua"] += 1
            continue
        intent = classify(r["noi_dung"])

        # 1. Khách hàng: khớp email, rồi SĐT; chưa có thì tạo
        partner = odoo.search_read("res.partner", [["email", "=ilike", r["email"]]], ["name"], limit=1) or \
            odoo.search_read("res.partner", [["phone", "=", r["sdt"]]], ["name"], limit=1)
        if partner:
            partner_id = partner[0]["id"]
        elif args.dry_run:
            partner_id = 0
        else:
            partner_id = odoo.create("res.partner", [{"name": r["ho_ten"], "email": r["email"], "phone": r["sdt"]}])[0]
            stats["khach_moi"] += 1

        # 2. Lead: chỉ khi hỏi giá / đặt hàng và khách chưa có lead hoặc cơ hội đang mở
        lead_id = False
        if intent in LEAD_INTENTS:
            open_lead = odoo.search_read("crm.lead", [["partner_id", "=", partner_id], ["won_status", "=", "pending"]],
                                         ["id"], limit=1) if partner_id else []
            if open_lead:
                lead_id = open_lead[0]["id"]
            elif not args.dry_run:
                source_id = odoo.id_by_name("utm.source", r["kenh"]) or odoo.create("utm.source", [{"name": r["kenh"]}])[0]
                vals = {"name": f"{intent} qua {r['kenh']} - {r['ho_ten']}", "type": "lead",
                        "partner_id": partner_id, "contact_name": r["ho_ten"], "email_from": r["email"],
                        "phone": r["sdt"], "source_id": source_id, "description": r["noi_dung"]}
                if team_id:
                    vals["team_id"] = team_id
                if tag_id:
                    vals["tag_ids"] = [[4, tag_id]]
                lead_id = odoo.create("crm.lead", [vals])[0]
                stats["lead"] += 1

        # 3. Bản ghi tương tác trong model Studio
        print(f"{r['ma_tin']:8} {r['kenh']:9} {intent:9} {r['ho_ten']}" + (f" -> lead {lead_id}" if lead_id else ""))
        if not args.dry_run:
            odoo.create(model, [{
                F["name"]: f"{r['kenh']} {r['ma_tin']} - {r['ho_ten']}",
                F["ma_tin"]: r["ma_tin"],
                F["kenh"]: r["kenh"],
                F["noi_dung"]: r["noi_dung"],
                F["thoi_gian"]: to_utc(r["thoi_gian"]),
                F["y_dinh"]: intent,
                F["khach_hang"]: partner_id,
                F["co_hoi"]: lead_id,
            }])
        stats["tuong_tac"] += 1

    label = "Sẽ tạo" if args.dry_run else "Đã tạo"
    print(f"{label}: {stats['tuong_tac']} tương tác, {stats['lead']} lead, {stats['khach_moi']} khách mới; "
          f"bỏ qua {stats['bo_qua']} tin đã có.")


if __name__ == "__main__":
    main()
