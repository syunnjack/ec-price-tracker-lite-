"""EC価格トラッカー Lite のエントリポイント。

使い方:
    python main.py                      GUIを起動
    python main.py --cli                CLIで実行（targets.csv を使用）
    python main.py --cli -t list.csv    監視対象CSVを指定
    python main.py --report-only        取得せずに履歴からレポートのみ生成
"""

from __future__ import annotations

import argparse
import sys
from collections.abc import Callable
from pathlib import Path

from tracker import fetcher, report, store
from tracker.models import load_targets

ProgressCallback = Callable[[int, int, str], None]


def run(
    csv_path: str,
    on_progress: ProgressCallback | None = None,
    db_path: str = "prices.db",
    wait: float = 2.0,
) -> Path:
    """取得 → 保存 → レポート生成をまとめて実行し、生成したファイルパスを返す。"""
    targets = load_targets(csv_path)
    records = fetcher.fetch_all(targets, wait=wait, on_progress=on_progress)
    conn = store.connect(db_path)
    try:
        store.save(conn, records)
        return report.build_report(conn)
    finally:
        conn.close()


def _print_progress(done: int, total: int, label: str) -> None:
    print(f"[{done}/{total}] {label}", flush=True)


def _summarize(csv_path: str, db_path: str, wait: float) -> int:
    targets = load_targets(csv_path)
    records = fetcher.fetch_all(targets, wait=wait, on_progress=_print_progress)
    conn = store.connect(db_path)
    try:
        store.save(conn, records)
        out = report.build_report(conn)
    finally:
        conn.close()

    failed = [r for r in records if r.price is None]
    print(f"\n取得成功: {len(records) - len(failed)}件 / 取得失敗: {len(failed)}件")
    for r in failed:
        print(f"  - {r.name}: {r.error}")
    print(f"レポート: {out}")
    return 0


def main(argv: list[str] | None = None) -> int:
    parser = argparse.ArgumentParser(description="EC価格を取得してExcelレポートを作成します")
    parser.add_argument("--cli", action="store_true", help="GUIを使わずコンソールで実行する")
    parser.add_argument("-t", "--targets", default="targets.csv", help="監視対象CSVのパス")
    parser.add_argument("-d", "--db", default="prices.db", help="履歴データベースのパス")
    parser.add_argument("-w", "--wait", type=float, default=2.0, help="取得間隔の秒数")
    parser.add_argument("--report-only", action="store_true", help="取得せずに履歴からレポートのみ生成する")
    args = parser.parse_args(argv)

    if args.report_only:
        conn = store.connect(args.db)
        try:
            print(f"レポート: {report.build_report(conn)}")
        finally:
            conn.close()
        return 0

    if args.cli:
        return _summarize(args.targets, args.db, args.wait)

    from tracker import gui

    gui.launch(lambda path, progress: run(path, progress, args.db, args.wait), args.targets)
    return 0


if __name__ == "__main__":
    sys.exit(main())
