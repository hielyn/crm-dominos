"""Sinh file import A4 cho database Odoo Education từ dữ liệu gốc trong data/.

Chạy:  python scripts/make_edu_dataset.py
Kết quả: data/odoo-edu/*.csv (UTF-8) và data/odoo-edu/a4_plan.csv (kế hoạch cho scripts/a4_finalize.py).

Đáp ứng đề phần nhóm:
- A4a: >=30 liên hệ, >=10 công ty có người liên hệ, email dạng *.example.com
- A4b: 32 sản phẩm, 6 nhóm, có giá bán và Internal Reference (SP001...)
- A4c: 54 lead/cơ hội, 2 sales team, Expected Closing trải 09/2026 - 02/2027
- A4d: 17 báo giá tạo từ cơ hội (a4_finalize xác nhận 12 đơn)
- A4e, A9d: 12 cơ hội Won (mỗi cơ hội 1 đơn xác nhận), 7 cơ hội Lost có lý do
- A9c: cơ hội còn mở có Expected Revenue > 0, Expected Closing từ 15/12/2026, Salesperson, sales team
Tên team, giai đoạn, tag, nguồn, lý do thất bại phải trùng docs/CAU_HINH_A1_A2.md.
Phần cá nhân C1-C8 KHÔNG dùng file này (phải tạo tay).
"""
from __future__ import annotations

import csv
import math
import random
import sys
import unicodedata
from datetime import date, timedelta
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "data"
OUT = ROOT / "data" / "odoo-edu"

# --- Tên cấu hình (khớp docs/CAU_HINH_A1_A2.md) ---
TEAM_B2B = "Đơn tiệc B2B"
TEAM_ONLINE = "Online (Website/App)"
USERS = ["Hà Yến Linh", "Trần Hoàng Ngọc Lan", "Phạm Phương Ái Linh"]
STAGE_OPEN = ["Mới", "Đã liên hệ", "Đã báo giá", "Thương lượng"]
SOURCE_MAP = {"Form WordPress": "Website WordPress", "Hotline": "Hotline", "Giới thiệu": "Giới thiệu"}
TAG_BY_NEED = {
    "Team building": "Tiệc công ty",
    "Tiệc công ty": "Tiệc công ty",
    "Họp mặt cuối năm": "Tiệc công ty",
    "Sinh nhật": "Sinh nhật",
    "Hội nghị": "Hội nghị",
}
LOST_REASONS = ["Giá cao", "Trùng lịch", "Chọn đối thủ", "Không giao kịp giờ", "Không phản hồi", "Hủy sự kiện"]
PRODUCT_CATEGORIES = ["Pizza", "Món phụ", "Gà", "Đồ uống", "Tráng miệng", "Combo"]

rng = random.Random(20261209)


def slug(text: str) -> str:
    text = text.replace("Đ", "D").replace("đ", "d")
    text = unicodedata.normalize("NFKD", text).encode("ascii", "ignore").decode()
    return "".join(ch for ch in text.lower() if ch.isalnum())


def person_email(full_name: str, domain: str) -> str:
    parts = slug_words(full_name)
    return f"{parts[-1]}.{''.join(p[0] for p in parts[:-1])}@{domain}"


def slug_words(text: str) -> list[str]:
    return [slug(w) for w in text.split() if slug(w)]


def company_domain(company: str) -> str:
    drop = {"cong", "ty", "tnhh", "cp", "co", "phan", "chi", "nhanh", "trung", "tam", "truong", "thpt"}
    words = [w for w in slug_words(company) if w not in drop]
    return f"{''.join(words)[:20]}.example.com"


def read_csv(name: str) -> list[dict]:
    with open(SRC / name, encoding="utf-8-sig", newline="") as f:
        return list(csv.DictReader(f))


def write_csv(name: str, header: list[str], rows: list[list]) -> None:
    OUT.mkdir(parents=True, exist_ok=True)
    with open(OUT / name, "w", encoding="utf-8", newline="") as f:
        w = csv.writer(f)
        w.writerow(header)
        w.writerows(rows)
    print(f"  {name}: {len(rows)} dòng")


def d(y: int, m: int, day: int) -> str:
    return date(y, m, day).isoformat()


def main() -> None:
    sys.stdout.reconfigure(encoding="utf-8")
    products = read_csv("products.csv")
    customers = [c for c in read_csv("customers.csv") if c["ma_kh"] <= "KH060"]
    b2b = read_csv("leads_b2b.csv")
    price = {p["ma_sp"]: int(p["gia_ban"]) for p in products}

    # 1. Nhóm sản phẩm
    cat_id = {name: f"dom_cat_{slug(name)}" for name in PRODUCT_CATEGORIES}
    write_csv("1_product_categories.csv", ["id", "name"], [[cat_id[n], n] for n in PRODUCT_CATEGORIES])

    # 2. Sản phẩm (Odoo 18+: trường type = consu)
    write_csv(
        "2_products.csv",
        ["id", "name", "type", "sale_ok", "list_price", "standard_price", "default_code", "categ_id/id"],
        [[f"dom_{p['ma_sp'].lower()}", p["ten_sp"], "consu", 1, p["gia_ban"], p["chi_phi_nguyen_lieu"],
          p["ma_sp"], cat_id[p["nhom"]]] for p in products],
    )

    # 3. Công ty (16 công ty từ lead B2B + 4 công ty bổ sung cho cơ hội mới)
    extra_companies = [
        ("Công ty CP Truyền thông Đông Á", "Ngô Thanh Hà", "Hội nghị", 120),
        ("Công ty TNHH Kiến trúc Nhà Xinh", "Bùi Minh Khoa", "Tiệc công ty", 35),
        ("Trường Quốc tế Hòa Bình", "Lý Ngọc Diệp", "Sinh nhật", 60),
        ("Công ty CP Bất động sản Sông Hồng", "Đặng Quốc Việt", "Họp mặt cuối năm", 150),
    ]
    companies = []  # (xmlid, name, domain, contact_name, contact_xmlid, phone)
    for i, row in enumerate(b2b, start=1):
        dom = company_domain(row["cong_ty"])
        companies.append((f"dom_cty{i:02d}", row["cong_ty"], dom, row["nguoi_lien_he"], f"dom_lh{i:02d}", row["sdt"]))
    for j, (name, contact, _, _) in enumerate(extra_companies, start=len(b2b) + 1):
        companies.append((f"dom_cty{j:02d}", name, company_domain(name), contact, f"dom_lh{j:02d}", f"08000000{j:02d}"))
    cities = ["TP. Hồ Chí Minh", "TP. Hồ Chí Minh", "TP. Hồ Chí Minh", "Hà Nội", "Đà Nẵng"]
    write_csv(
        "3_companies.csv",
        ["id", "name", "is_company", "email", "phone", "street", "city", "country_id"],
        [[x, n, 1, f"lienhe@{dom}", ph.replace("0800", "0280", 1), f"{rng.randint(10, 300)} Nguyễn Huệ",
          cities[k % len(cities)], "Vietnam"] for k, (x, n, dom, _, _, ph) in enumerate(companies)],
    )

    # 4. Người liên hệ: 1 người/công ty + 60 khách lẻ
    jobs = ["Trưởng phòng Hành chính", "Chuyên viên Nhân sự", "Thư ký Giám đốc", "Trưởng phòng Kinh doanh"]
    contact_rows = []
    for k, (cx, _, dom, cname, lx, ph) in enumerate(companies):
        contact_rows.append([lx, cname, cx, jobs[k % len(jobs)], person_email(cname, dom), ph, "", ""])
    for c in customers:
        addr = c["dia_chi"].split(",")
        contact_rows.append([f"dom_{c['ma_kh'].lower()}", c["ho_ten"], "", "",
                             f"{c['ma_kh'].lower()}@khachle.example.com", c["sdt"], addr[0].strip(), "TP. Hồ Chí Minh"])
    write_csv("4_contacts.csv", ["id", "name", "parent_id/id", "function", "email", "phone", "street", "city"], contact_rows)

    # 5. Lead / cơ hội
    lead_header = ["id", "name", "type", "partner_id/id", "contact_name", "partner_name", "email_from", "phone",
                   "team_id", "user_id", "stage_id", "expected_revenue", "date_deadline", "priority",
                   "tag_ids", "source_id", "description"]
    leads: list[list] = []
    plan: list[list] = []  # id, name, action, lost_reason
    quotes: list[dict] = []  # opportunity xmlid, partner xmlid, team, user, lines

    def add_opp(xid, name, partner_x, contact, company, email, phone, team, user, stage, revenue, deadline,
                priority, tags, source, desc, kind="opportunity"):
        leads.append([xid, name, kind, partner_x, contact, company, email, phone, team, user,
                      stage if kind == "opportunity" else "", revenue, deadline, priority, tags, source, desc])

    # 5a. 16 lead B2B gốc: Thắng -> won, Thua -> lost, Đang xử lý -> mở
    won_dates = iter([d(2026, 9, 5), d(2026, 9, 18), d(2026, 9, 26), d(2026, 10, 3), d(2026, 10, 12),
                      d(2026, 10, 20), d(2026, 10, 28), d(2026, 11, 6), d(2026, 11, 14), d(2026, 11, 21),
                      d(2026, 11, 28), d(2026, 12, 2)])
    lost_dates = iter([d(2026, 9, 10), d(2026, 9, 24), d(2026, 10, 8), d(2026, 10, 22), d(2026, 11, 5),
                       d(2026, 11, 19), d(2026, 12, 1)])
    open_dates = [d(2026, 12, 15) if i == 0 else (date(2026, 12, 15) + timedelta(days=2 * i)).isoformat()
                  for i in range(40)]
    open_iter = iter(open_dates)

    def party_lines(guests: int) -> list[tuple[str, int, float]]:
        combos = max(1, math.ceil(guests / 6))
        return [("SP032", combos, 0.0), ("SP025", max(1, guests // 2), 10.0 if guests >= 80 else 0.0),
                ("SP019", max(1, guests // 10), 0.0)]

    for i, row in enumerate(b2b, start=1):
        cx, cname, dom, contact, lx, ph = companies[i - 1]
        need = row["nhu_cau"]
        guests = int(row["so_nguoi"])
        name = f"{need} {guests} suất - {cname}"
        user = USERS[i % 3]
        tags = ",".join(sorted({TAG_BY_NEED.get(need, "Tiệc công ty")} | ({"Đơn lớn"} if guests >= 100 else set())))
        source = SOURCE_MAP.get(row["nguon"], "Giới thiệu")
        xid = f"dom_{row['ma_lead'].lower()}"
        lines = party_lines(guests)
        revenue = sum(price[sku] * q * (1 - disc / 100) for sku, q, disc in lines)
        if row["ket_qua"] == "Thắng":
            add_opp(xid, name, lx, contact, cname, person_email(contact, dom), ph, TEAM_B2B, user, "Thương lượng",
                    round(revenue), next(won_dates), "2", tags, source, f"Nhu cầu: {need}, {guests} suất.")
            plan.append([xid, name, "won", ""])
            quotes.append({"opp": xid, "partner": cx, "team": TEAM_B2B, "user": user, "lines": lines})
        elif row["ket_qua"] == "Thua":
            add_opp(xid, name, lx, contact, cname, person_email(contact, dom), ph, TEAM_B2B, user, "Đã báo giá",
                    round(revenue), next(lost_dates), "1", tags, source, f"Nhu cầu: {need}, {guests} suất.")
            reason = row["ly_do_that_bai"] if row["ly_do_that_bai"] in LOST_REASONS else "Giá cao"
            plan.append([xid, name, "lost", reason])
        else:
            add_opp(xid, name, lx, contact, cname, person_email(contact, dom), ph, TEAM_B2B, user, "Đã báo giá",
                    round(revenue), next(open_iter), "1", tags, source, f"Nhu cầu: {need}, {guests} suất.")
            plan.append([xid, name, "open", ""])
            quotes.append({"opp": xid, "partner": cx, "team": TEAM_B2B, "user": user, "lines": lines, "draft": True})

    # 5b. 4 cơ hội B2B mới cho 4 công ty bổ sung (mở)
    for j, (cname, contact, need, guests) in enumerate(extra_companies):
        cx, _, dom, _, lx, ph = companies[len(b2b) + j]
        xid = f"dom_ld{len(b2b) + j + 1:03d}"
        lines = party_lines(guests)
        revenue = sum(price[s] * q * (1 - disc / 100) for s, q, disc in lines)
        add_opp(xid, f"{need} {guests} suất - {cname}", lx, contact, cname, person_email(contact, dom), ph,
                TEAM_B2B, USERS[j % 3], STAGE_OPEN[j % 2], round(revenue), next(open_iter), "1",
                TAG_BY_NEED.get(need, "Tiệc công ty"), "Giới thiệu", f"Nhu cầu: {need}, {guests} suất.")
        plan.append([xid, leads[-1][1], "open", ""])

    # 5c. 22 cơ hội Online cho khách lẻ: 5 won, 2 lost, 15 mở
    online_needs = [
        ("Đặt combo văn phòng hằng tuần", "SP032", 2, "Khách quen"),
        ("Tiệc sinh nhật tại nhà", "SP031", 2, "Sinh nhật"),
        ("Đặt pizza cho lớp học", "SP030", 3, "Sinh nhật"),
        ("Combo gia đình cuối tuần", "SP031", 1, "Khách quen"),
        ("Đặt tiệc họp nhóm bạn", "SP030", 2, "Khách quen"),
    ]
    sources_online = ["Facebook", "Zalo", "Website WordPress", "Hotline", "Email"]
    online_customers = customers[:22]
    for k, c in enumerate(online_customers):
        need, sku, qty, tag = online_needs[k % len(online_needs)]
        xid = f"dom_on{k + 1:03d}"
        name = f"{need} - {c['ho_ten']}"
        lines = [(sku, qty, 0.0), ("SP023", qty * 4, 0.0), ("SP015", qty * 2, 5.0 if k % 3 == 0 else 0.0)]
        revenue = round(sum(price[s] * q * (1 - disc / 100) for s, q, disc in lines))
        user = USERS[(k + 1) % 3]
        partner_x = f"dom_{c['ma_kh'].lower()}"
        email = f"{c['ma_kh'].lower()}@khachle.example.com"
        src = sources_online[k % len(sources_online)]
        if k < 5:
            add_opp(xid, name, partner_x, c["ho_ten"], "", email, c["sdt"], TEAM_ONLINE, user, "Thương lượng",
                    revenue, next(won_dates), "1", tag, src, need)
            plan.append([xid, name, "won", ""])
            quotes.append({"opp": xid, "partner": partner_x, "team": TEAM_ONLINE, "user": user, "lines": lines})
        elif k < 7:
            add_opp(xid, name, partner_x, c["ho_ten"], "", email, c["sdt"], TEAM_ONLINE, user, "Đã liên hệ",
                    revenue, next(lost_dates), "0", tag, src, need)
            plan.append([xid, name, "lost", ["Không phản hồi", "Trùng lịch"][k - 5]])
        else:
            stage = STAGE_OPEN[k % 4]
            add_opp(xid, name, partner_x, c["ho_ten"], "", email, c["sdt"], TEAM_ONLINE, user, stage,
                    revenue, next(open_iter), str(k % 3), tag, src, need)
            plan.append([xid, name, "open", ""])
            if stage in ("Đã báo giá", "Thương lượng") and sum(1 for q in quotes if q.get("draft")) < 5:
                quotes.append({"opp": xid, "partner": partner_x, "team": TEAM_ONLINE, "user": user,
                               "lines": lines, "draft": True})

    # 5d. 12 lead (chưa là cơ hội), có sẵn doanh thu dự kiến và ngày chốt để khi Convert vẫn đạt A9c.
    #     Lan Convert tay >= 6 lead (A4c cần >= 5).
    lead_customers = customers[22:34]
    lead_needs = ["Hỏi giá combo văn phòng", "Hỏi đặt tiệc sinh nhật", "Đăng ký nhận ưu đãi",
                  "Hỏi giao pizza số lượng lớn"]
    for k, c in enumerate(lead_customers):
        need = lead_needs[k % len(lead_needs)]
        xid = f"dom_le{k + 1:03d}"
        name = f"{need} - {c['ho_ten']}"
        add_opp(xid, name, "", c["ho_ten"], "", f"{c['ma_kh'].lower()}@khachle.example.com", c["sdt"],
                TEAM_ONLINE if k % 2 else TEAM_B2B, USERS[k % 3], "", 1_000_000 + 250_000 * k,
                next(open_iter), "0", "Khách quen" if k % 2 else "Sinh nhật",
                sources_online[k % len(sources_online)], need, kind="lead")
        plan.append([xid, name, "lead", ""])

    write_csv("5_leads.csv", lead_header, leads)

    # 6. Báo giá tạo từ cơ hội (opportunity_id), sản phẩm khớp Internal Reference
    q_rows = []
    for n, q in enumerate(quotes, start=1):
        for li, (sku, qty, disc) in enumerate(q["lines"]):
            head = [f"dom_bg{n:03d}", f"dom_bg{n:03d}", q["partner"], q["opp"], q["team"], q["user"]] if li == 0 \
                else ["", "", "", "", "", ""]
            q_rows.append(head[:1] + head[2:] + [sku, qty, price[sku], disc])
    write_csv("6_quotations.csv",
              ["id", "partner_id/id", "opportunity_id/id", "team_id", "user_id",
               "order_line/product_id", "order_line/product_uom_qty", "order_line/price_unit",
               "order_line/discount"], q_rows)

    write_csv("a4_plan.csv", ["id", "name", "action", "lost_reason"], plan)

    n_won = sum(1 for p in plan if p[2] == "won")
    n_lost = sum(1 for p in plan if p[2] == "lost")
    print(f"Tổng: {len(contact_rows) + len(companies)} liên hệ ({len(companies)} công ty), {len(products)} sản phẩm, "
          f"{len(leads)} lead/cơ hội, {len(quotes)} báo giá, {n_won} won, {n_lost} lost")


if __name__ == "__main__":
    main()
