"""B7: nhập phản hồi khách hàng vào model Studio "Phản hồi khách hàng" qua JSON-2.

Chạy:
  python integrations/b7_phan_hoi/sync_phan_hoi.py --show-fields   # xem model và field tìm được (chỉ đọc)
  python integrations/b7_phan_hoi/sync_phan_hoi.py --dry-run       # chạy thử, không ghi gì
  python integrations/b7_phan_hoi/sync_phan_hoi.py                 # ghi thật
Tùy chọn: --file <csv khác>, --model <tên kỹ thuật model nếu tự dò sai>.
Key: ODOO_URL, ODOO_API_KEY trong .env ở gốc repo (không commit .env).

Trigger:   nhân viên CSKH chạy script sau khi xuất phản hồi từ các kênh (form khảo sát, fanpage,
           hotline) ra CSV; có thể đặt lịch chạy mỗi giờ bằng Task Scheduler.
Điều kiện: bỏ qua phản hồi đã có (trùng mã phản hồi); chỉ gắn Cơ hội khi khách đang có cơ hội mở;
           chỉ ghi log note cảnh báo khi Loại = Khiếu nại và Mức hài lòng <= 2.
Hành động: tìm khách theo email rồi SĐT, chưa có thì tạo res.partner; tạo bản ghi Phản hồi khách hàng
           (Trạng thái = Mới, để n8n/AI xử lý tiếp); ghi log note vào chatter của phản hồi khiếu nại nặng.

Script tự dò tên kỹ thuật của field theo nhãn (Label) đặt trong Studio, nên không cần sửa mã
khi Studio đặt tên field khác.
"""
from __future__ import annotations

import argparse
import csv
import sys
from pathlib import Path

HERE = Path(__file__).resolve().parent
sys.path.insert(0, str(HERE.parent))
from odoo_json2 import OdooJson2  # noqa: E402

MODEL_LABEL = "Phản hồi khách hàng"
# khóa nội bộ -> nhãn field trong Studio
LABELS = {
    "khach_hang": "Khách hàng",
    "co_hoi": "Cơ hội",
    "ngay": "Ngày phản hồi",
    "loai": "Loại phản hồi",
    "muc": "Mức hài lòng",
    "noi_dung": "Nội dung",
    "trang_thai": "Trạng thái",
}
RELATIONS = {"khach_hang": "res.partner", "co_hoi": "crm.lead"}
STATUS_NEW = "Mới"
COMPLAINT = "Khiếu nại"
ALERT_MAX_SCORE = 2


def norm(s: str) -> str:
    return " ".join((s or "").split()).casefold()


def find_model(odoo: OdooJson2, override: str | None) -> str:
    if override:
        return override
    rows = odoo.search_read("ir.model", [["name", "ilike", MODEL_LABEL], ["model", "=like", "x_%"]],
                            ["model", "name"])
    if len(rows) != 1:
        found = ", ".join(f"{r['model']} ({r['name']})" for r in rows) or "không có"
        raise SystemExit(f'Không xác định được model "{MODEL_LABEL}" (tìm thấy: {found}). Dùng --model <tên kỹ thuật>.')
    return rows[0]["model"]


def load_fields(odoo: OdooJson2, model: str) -> tuple[dict, dict, str]:
    """Trả về (khóa -> field), (khóa -> {nhãn chuẩn hóa: giá trị selection}), field tên bản ghi."""
    rows = odoo.search_read("ir.model.fields", [["model", "=", model]],
                            ["id", "name", "field_description", "ttype", "relation"])
    by_label: dict[str, list] = {}
    for r in rows:
        by_label.setdefault(norm(r["field_description"]), []).append(r)
    fields, missing = {}, []
    for key, label in LABELS.items():
        cands = by_label.get(norm(label), [])
        need = RELATIONS.get(key)
        if need:  # nhiều field trùng nhãn: ưu tiên field Many2one đúng model
            cands = sorted(cands, key=lambda r: not (r["ttype"] == "many2one" and r["relation"] == need))
        if cands:
            fields[key] = cands[0]
        else:
            missing.append(label)
    if missing:
        custom = sorted(f'{r["field_description"]} ({r["name"]}, {r["ttype"]})' for r in rows
                        if r["name"].startswith("x_"))
        raise SystemExit("Không tìm thấy field có nhãn: " + ", ".join(missing)
                         + "\nCác field tự tạo trên model:\n  " + "\n  ".join(custom))

    selections = {}
    sel_ids = [f["id"] for f in fields.values() if f["ttype"] == "selection"]
    if sel_ids:
        opts = odoo.search_read("ir.model.fields.selection", [["field_id", "in", sel_ids]],
                                ["field_id", "value", "name"])
        for key, f in fields.items():
            if f["ttype"] == "selection":
                selections[key] = {norm(o["name"]): o["value"] for o in opts if o["field_id"][0] == f["id"]}
                selections[key].update({norm(o["value"]): o["value"] for o in opts if o["field_id"][0] == f["id"]})

    names = {r["name"] for r in rows}
    name_field = "x_name" if "x_name" in names else None
    return fields, selections, name_field


def type_errors(fields: dict) -> list[str]:
    errs = []
    for key, need in RELATIONS.items():
        f = fields[key]
        if not (f["ttype"] == "many2one" and f["relation"] == need):
            errs.append(f'Field "{LABELS[key]}" ({f["name"]}) đang là loại {f["ttype"]}, cần Many2one tới {need}.')
    return errs


def find_partner(odoo: OdooJson2, r: dict, dry_run: bool, stats: dict) -> int:
    """Khớp email, rồi SĐT; chưa có thì tạo. Chạy thử trả về 0 cho khách mới."""
    partner = odoo.search_read("res.partner", [["email", "=ilike", r["email"]]], ["name"], limit=1) or \
        odoo.search_read("res.partner", [["phone", "=", r["sdt"]]], ["name"], limit=1)
    if partner:
        return partner[0]["id"]
    stats["khach_moi"] += 1
    if dry_run:
        return 0
    return odoo.create("res.partner", [{"name": r["ho_ten"], "email": r["email"], "phone": r["sdt"]}])[0]


def find_open_opportunity(odoo: OdooJson2, partner_id: int) -> dict | None:
    """Cơ hội mở mới nhất của khách (chưa Won; Lost bị lưu trữ nên không ra)."""
    if not partner_id:
        return None
    opp = odoo.search_read("crm.lead", [["partner_id", "=", partner_id], ["type", "=", "opportunity"],
                                        ["probability", "<", 100]], ["name"], limit=1, order="create_date desc")
    return opp[0] if opp else None


def pick(selections: dict, key: str, label: str) -> str:
    value = selections.get(key, {}).get(norm(label))
    if value is None:
        raise SystemExit(f'Giá trị "{label}" không có trong lựa chọn của field "{LABELS[key]}". '
                         f"Lựa chọn hiện có: {sorted(set(selections.get(key, {}).values()))}")
    return value


def main() -> None:
    sys.stdout.reconfigure(encoding="utf-8")
    ap = argparse.ArgumentParser()
    ap.add_argument("--file", default=str(HERE / "phan_hoi_mau.csv"))
    ap.add_argument("--model")
    ap.add_argument("--dry-run", action="store_true")
    ap.add_argument("--show-fields", action="store_true")
    args = ap.parse_args()

    odoo = OdooJson2()
    model = find_model(odoo, args.model)
    fields, selections, name_field = load_fields(odoo, model)
    F = {k: f["name"] for k, f in fields.items()}

    if args.show_fields:
        print(f"Model: {model}  (field tên bản ghi: {name_field or 'không có x_name'})")
        for key, f in fields.items():
            extra = f" -> {f['relation']}" if f["relation"] else ""
            print(f"  {LABELS[key]:15} {f['name']:35} {f['ttype']}{extra}")
            if key in selections:
                print(f"  {'':15} lựa chọn: {sorted(set(selections[key].values()))}")
        for e in type_errors(fields):
            print("LỖI: " + e)
        return

    errs = type_errors(fields)
    if errs:
        raise SystemExit("\n".join(errs) + "\nSửa trong Studio theo integrations/b7_phan_hoi/README.md mục 1 rồi chạy lại.")

    rows = list(csv.DictReader(open(args.file, encoding="utf-8-sig")))
    existing = {}
    if name_field:
        existing = {e[name_field]: e for e in odoo.search_read(
            model, [[name_field, "in", [x["ma_phan_hoi"] for x in rows]]],
            [name_field, F["khach_hang"], F["co_hoi"]])}
    stats = {"phan_hoi": 0, "bo_qua": 0, "bo_sung": 0, "khach_moi": 0, "gan_co_hoi": 0, "canh_bao": 0}

    for r in rows:
        code = r["ma_phan_hoi"].strip()
        old = existing.get(code)
        if old and old[F["khach_hang"]]:
            stats["bo_qua"] += 1
            print(f"{code:8} bỏ qua (đã có)")
            continue

        # 1. Khách hàng, 2. cơ hội mở (chỉ gắn khi khách đang có cơ hội chưa Won, chưa Lost)
        partner_id = find_partner(odoo, r, args.dry_run, stats)
        opp = find_open_opportunity(odoo, partner_id)
        if opp:
            stats["gan_co_hoi"] += 1

        if old:  # bản ghi đã có nhưng chưa gắn khách: chỉ bổ sung khách (và cơ hội nếu trống)
            vals = {F["khach_hang"]: partner_id}
            if not old[F["co_hoi"]]:
                vals[F["co_hoi"]] = opp["id"] if opp else False
            print(f"{code:8} bổ sung khách: {r['ho_ten']}" + (f"  -> cơ hội: {opp['name']}" if opp else ""))
            if not args.dry_run:
                odoo.write(model, [old["id"]], vals)
            stats["bo_sung"] += 1
            continue

        loai = pick(selections, "loai", r["loai"])
        muc = pick(selections, "muc", r["muc_hai_long"])
        # Ngày phản hồi có thể là Date hoặc Datetime; Datetime lưu UTC: 09:00 giờ Việt Nam = 02:00 UTC
        ngay = r["ngay"] + " 02:00:00" if fields["ngay"]["ttype"] == "datetime" else r["ngay"]
        vals = {
            F["khach_hang"]: partner_id,
            F["co_hoi"]: opp["id"] if opp else False,
            F["ngay"]: ngay,
            F["loai"]: loai,
            F["muc"]: muc,
            F["noi_dung"]: r["noi_dung"],
            F["trang_thai"]: pick(selections, "trang_thai", STATUS_NEW),
        }
        if name_field:
            vals[name_field] = code

        alert = norm(r["loai"]) == norm(COMPLAINT) and int(r["muc_hai_long"]) <= ALERT_MAX_SCORE
        print(f"{code:8} {r['loai']:9} {r['muc_hai_long']}/5  {r['ho_ten']}"
              + (f"  -> cơ hội: {opp['name']}" if opp else "") + ("  [cảnh báo]" if alert else ""))
        if not args.dry_run:
            rec_id = odoo.create(model, [vals])[0]
            if alert:
                odoo.call(model, "message_post", ids=[rec_id],
                          body=f"Khiếu nại nặng (mức hài lòng {r['muc_hai_long']}/5): cần gọi lại khách trong 1 giờ.",
                          message_type="comment", subtype_xmlid="mail.mt_note")
        stats["canh_bao"] += alert
        stats["phan_hoi"] += 1

    label = "Sẽ tạo" if args.dry_run else "Đã tạo"
    print(f"{label}: {stats['phan_hoi']} phản hồi ({stats['khach_moi']} khách mới, {stats['gan_co_hoi']} gắn cơ hội, "
          f"{stats['canh_bao']} cảnh báo); bổ sung khách cho {stats['bo_sung']} phản hồi cũ; "
          f"bỏ qua {stats['bo_qua']} phản hồi đã có.")


if __name__ == "__main__":
    main()
