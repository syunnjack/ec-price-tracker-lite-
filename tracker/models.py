"""共通のデータ構造。"""

from __future__ import annotations

import csv
from dataclasses import dataclass
from pathlib import Path


@dataclass
class Target:
    """監視対象の1件。"""

    name: str
    url: str
    selector: str


@dataclass
class PriceRecord:
    """1回の取得結果。取得できなかった場合も error 付きで記録する。"""

    name: str
    url: str
    price: int | None
    error: str | None = None


def load_targets(path: str | Path) -> list[Target]:
    """監視対象CSV（name,url,selector）を読み込む。"""
    targets: list[Target] = []
    with open(path, encoding="utf-8-sig", newline="") as f:
        reader = csv.DictReader(f)
        required = {"name", "url", "selector"}
        if reader.fieldnames is None or not required.issubset(reader.fieldnames):
            raise ValueError("CSVのヘッダは name,url,selector である必要があります")
        for row in reader:
            name = (row["name"] or "").strip()
            url = (row["url"] or "").strip()
            if not name or not url:
                continue
            targets.append(Target(name, url, (row["selector"] or "").strip()))
    if not targets:
        raise ValueError("監視対象が1件も読み込めませんでした")
    return targets
