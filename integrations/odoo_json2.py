"""Client JSON-2 tối giản cho Odoo 19+/20 (chỉ dùng thư viện chuẩn của Python).

API: POST {ODOO_URL}/json/2/<model>/<method>, header "Authorization: bearer <API key>",
body là JSON chứa tham số đặt tên của method (ví dụ {"domain": [...], "fields": [...]}).
Với method trên bản ghi (write, action_confirm, message_post...) truyền "ids": [...].

Cấu hình qua biến môi trường hoặc file .env ở gốc repo (KHÔNG commit .env):
  ODOO_URL      ví dụ https://uit-crm-dominos-pizza.odoo.com
  ODOO_API_KEY  tạo ở avatar > My Preferences > Account Security > New API Key
  ODOO_DB       (tùy chọn) chỉ cần khi máy chủ có nhiều database
"""
from __future__ import annotations

import json
import os
import urllib.error
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent


class OdooError(RuntimeError):
    def __init__(self, status: int, payload):
        self.status = status
        self.payload = payload
        msg = payload.get("message") if isinstance(payload, dict) else str(payload)
        super().__init__(f"Odoo trả lỗi HTTP {status}: {msg}")


def load_env(path: Path = ROOT / ".env") -> None:
    """Đọc .env đơn giản (KEY=VALUE), không ghi đè biến đã có."""
    if not path.exists():
        return
    for line in path.read_text(encoding="utf-8").splitlines():
        line = line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        os.environ.setdefault(key.strip(), value.strip().strip('"').strip("'"))


class OdooJson2:
    def __init__(self, url: str | None = None, api_key: str | None = None, database: str | None = None,
                 timeout: int = 60):
        load_env()
        self.url = (url or os.environ.get("ODOO_URL", "")).rstrip("/")
        self.api_key = api_key or os.environ.get("ODOO_API_KEY", "")
        self.database = database or os.environ.get("ODOO_DB") or None
        self.timeout = timeout
        if not self.url or not self.api_key:
            raise SystemExit("Thiếu ODOO_URL hoặc ODOO_API_KEY (đặt trong biến môi trường hoặc .env).")

    def call(self, model: str, method: str, **params):
        headers = {
            "Authorization": f"bearer {self.api_key}",
            "Content-Type": "application/json; charset=utf-8",
            "User-Agent": "crm-dominos-script/1.0",
        }
        if self.database:
            headers["X-Odoo-Database"] = self.database
        req = urllib.request.Request(
            f"{self.url}/json/2/{model}/{method}",
            data=json.dumps(params).encode("utf-8"),
            headers=headers,
            method="POST",
        )
        try:
            with urllib.request.urlopen(req, timeout=self.timeout) as resp:
                body = resp.read().decode("utf-8")
                return json.loads(body) if body else None
        except urllib.error.HTTPError as e:
            raw = e.read().decode("utf-8", "replace")
            try:
                payload = json.loads(raw)
            except ValueError:
                payload = raw
            raise OdooError(e.code, payload) from None

    # Tiện ích hay dùng
    def search_read(self, model: str, domain: list, fields: list[str], limit: int | None = None,
                    order: str | None = None) -> list[dict]:
        params: dict = {"domain": domain, "fields": fields}
        if limit:
            params["limit"] = limit
        if order:
            params["order"] = order
        return self.call(model, "search_read", **params)

    def create(self, model: str, vals_list: list[dict]) -> list[int]:
        return self.call(model, "create", vals_list=vals_list)

    def write(self, model: str, ids: list[int], vals: dict) -> bool:
        return self.call(model, "write", ids=ids, vals=vals)

    def id_by_name(self, model: str, name: str) -> int | None:
        rows = self.search_read(model, [["name", "=", name]], ["id"], limit=1)
        return rows[0]["id"] if rows else None

    def ids_by_xmlid(self, xmlids: list[str], module: str = "__import__") -> dict[str, int]:
        """Tra id bản ghi theo External ID đã dùng khi import (module mặc định __import__)."""
        rows = self.search_read("ir.model.data", [["module", "=", module], ["name", "in", xmlids]],
                                ["name", "res_id"])
        return {r["name"]: r["res_id"] for r in rows}
