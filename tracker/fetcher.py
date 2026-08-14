"""価格の取得。1件の失敗で全体を止めないことを最優先にしている。"""

from __future__ import annotations

import re
import time
from collections.abc import Callable, Iterable

import requests
from bs4 import BeautifulSoup

from .models import PriceRecord, Target

HEADERS = {"User-Agent": "ec-price-tracker-lite/1.0 (+https://github.com/YOUR_ACCOUNT/ec-price-tracker-lite)"}

ProgressCallback = Callable[[int, int, str], None]


def parse_price(text: str) -> int | None:
    """テキストから数字だけを抜き出して整数にする。"""
    digits = re.sub(r"[^\d]", "", text)
    return int(digits) if digits else None


def fetch_price(target: Target, timeout: int = 15) -> PriceRecord:
    try:
        res = requests.get(target.url, headers=HEADERS, timeout=timeout)
        res.raise_for_status()
        soup = BeautifulSoup(res.text, "html.parser")
        node = soup.select_one(target.selector) if target.selector else None
        if node is None:
            return PriceRecord(target.name, target.url, None, "セレクタに一致する要素なし")
        price = parse_price(node.get_text())
        if price is None:
            return PriceRecord(target.name, target.url, None, "価格を数値として解釈できず")
        return PriceRecord(target.name, target.url, price)
    except requests.RequestException as e:
        return PriceRecord(target.name, target.url, None, f"取得失敗: {e}")


def fetch_all(
    targets: Iterable[Target],
    wait: float = 2.0,
    on_progress: ProgressCallback | None = None,
) -> list[PriceRecord]:
    """対象を順番に取得する。相手サーバへの負荷を避けるため毎回待機する。"""
    items = list(targets)
    records: list[PriceRecord] = []
    for i, target in enumerate(items, start=1):
        if on_progress is not None:
            on_progress(i - 1, len(items), target.name)
        records.append(fetch_price(target))
        if i < len(items):
            time.sleep(wait)
    if on_progress is not None:
        on_progress(len(items), len(items), "完了")
    return records
