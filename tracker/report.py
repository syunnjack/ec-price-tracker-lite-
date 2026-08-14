"""Excelレポートの生成。「そのまま会議に出せる」状態にすることが目的。"""

from __future__ import annotations

import sqlite3
import unicodedata
from datetime import datetime
from pathlib import Path

import pandas as pd
from openpyxl.chart import LineChart, Reference
from openpyxl.styles import Alignment, Font, PatternFill

HEADER_FILL = PatternFill("solid", fgColor="1F4E78")
HEADER_FONT = Font(color="FFFFFF", bold=True)
DOWN_FILL = PatternFill("solid", fgColor="FFF2CC")
NUMBER_FORMAT = "#,##0"
PERCENT_FORMAT = "0.0"


def default_output_path(directory: str | Path = ".") -> Path:
    stamp = datetime.now().strftime("%Y%m%d_%H%M%S")
    return Path(directory) / f"price_report_{stamp}.xlsx"


def _summary(pivot: pd.DataFrame) -> pd.DataFrame:
    latest = pivot.iloc[-1]
    prev = pivot.iloc[-2] if len(pivot) > 1 else latest
    diff = latest - prev
    rate = (diff / prev * 100).where(prev.notna() & (prev != 0))
    return pd.DataFrame(
        {
            "最新価格": latest,
            "前回価格": prev,
            "差額": diff,
            "変動率(%)": rate.round(1),
            "期間最安値": pivot.min(),
            "期間最高値": pivot.max(),
        }
    )


def _display_width(value: object) -> int:
    """全角文字を2文字ぶんとして数えた表示幅。"""
    if value is None:
        return 0
    return sum(2 if unicodedata.east_asian_width(ch) in "WFA" else 1 for ch in str(value))


def _style_header(sheet) -> None:
    for cell in sheet[1]:
        cell.font = HEADER_FONT
        cell.fill = HEADER_FILL
        cell.alignment = Alignment(horizontal="center")
    sheet.freeze_panes = "B2"
    for column in sheet.columns:
        width = max(_display_width(c.value) for c in column)
        sheet.column_dimensions[column[0].column_letter].width = min(max(width + 4, 12), 46)


def build_report(conn: sqlite3.Connection, out_path: str | Path | None = None) -> Path:
    """履歴DBからサマリー・推移・生データの3シート構成のExcelを生成する。"""
    raw = pd.read_sql_query("SELECT name, url, price, error, checked FROM prices ORDER BY checked, name", conn)
    if raw.empty:
        raise ValueError("履歴データがありません。先に価格を取得してください")

    pivot = raw.pivot_table(index="checked", columns="name", values="price")
    pivot.index.name = "日付"
    pivot.columns.name = None
    summary = _summary(pivot)
    summary.index.name = "商品名"
    out_path = Path(out_path) if out_path is not None else default_output_path()

    with pd.ExcelWriter(out_path, engine="openpyxl") as writer:
        summary.to_excel(writer, sheet_name="サマリー")
        pivot.to_excel(writer, sheet_name="価格推移")
        raw.rename(
            columns={
                "name": "商品名",
                "url": "URL",
                "price": "価格",
                "error": "エラー",
                "checked": "取得日",
            }
        ).to_excel(writer, sheet_name="生データ", index=False)

        sheet = writer.sheets["サマリー"]
        _style_header(sheet)
        for row in sheet.iter_rows(min_row=2):
            for cell in row[1:4] + row[5:]:
                cell.number_format = NUMBER_FORMAT
            row[4].number_format = PERCENT_FORMAT
            if isinstance(row[3].value, (int, float)) and row[3].value < 0:
                for cell in row:
                    cell.fill = DOWN_FILL

        trend = writer.sheets["価格推移"]
        _style_header(trend)
        for row in trend.iter_rows(min_row=2):
            for cell in row[1:]:
                cell.number_format = NUMBER_FORMAT
        chart = LineChart()
        chart.title = "価格推移"
        chart.y_axis.title = "価格"
        chart.x_axis.title = "日付"
        chart.height, chart.width = 10, 22
        chart.add_data(
            Reference(trend, min_col=2, min_row=1, max_col=pivot.shape[1] + 1, max_row=len(pivot) + 1),
            titles_from_data=True,
        )
        chart.set_categories(Reference(trend, min_col=1, min_row=2, max_row=len(pivot) + 1))
        trend.add_chart(chart, f"A{len(pivot) + 4}")

        _style_header(writer.sheets["生データ"])

    return out_path
