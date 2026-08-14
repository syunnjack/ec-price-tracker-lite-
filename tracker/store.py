"""履歴の保存。同日に何度実行しても行が増えないようにしている。"""

from __future__ import annotations

import sqlite3
from datetime import date
from pathlib import Path

from .models import PriceRecord

SCHEMA = """
CREATE TABLE IF NOT EXISTS prices (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    name    TEXT NOT NULL,
    url     TEXT NOT NULL,
    price   INTEGER,
    error   TEXT,
    checked TEXT NOT NULL,
    UNIQUE (url, checked)
);
"""


def connect(path: str | Path = "prices.db") -> sqlite3.Connection:
    conn = sqlite3.connect(str(path))
    conn.row_factory = sqlite3.Row
    conn.execute(SCHEMA)
    return conn


def save(conn: sqlite3.Connection, records: list[PriceRecord], checked: str | None = None) -> None:
    checked = checked or date.today().isoformat()
    with conn:
        conn.executemany(
            "INSERT OR REPLACE INTO prices (name, url, price, error, checked)"
            " VALUES (?, ?, ?, ?, ?)",
            [(r.name, r.url, r.price, r.error, checked) for r in records],
        )
