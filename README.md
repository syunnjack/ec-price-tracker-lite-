# ec-price-tracker-lite

EC サイトの商品価格を定期的に取得し、履歴を蓄積して **グラフ付き Excel レポート**を自動生成する Python ツールの簡易版です。

毎朝の「価格チェック → Excel へ転記」という手作業（1 日 30 分）を、ボタン 1 回・1 分に置き換えることを目的にしています。

## 特徴

- **取得 → 保存 → 集計 → 出力** の 4 層に分離。壊れるのは取得層だけなので改修が局所的
- **1 件の失敗で全体が止まらない**。失敗も記録としてレポートに残る
- **同日に何度実行してもデータが重複しない**（`(url, checked)` で一意・上書き更新）
- **GUI 付き**（tkinter）。進捗バーと処理中の商品名を表示
- **Excel は 3 シート構成**（サマリー / 価格推移 / 生データ）。書式・色付け・折れ線グラフまで設定済み

## 動作環境

- Python 3.10 以降
- Windows / macOS / Linux（GUI は tkinter が有効な環境）

## セットアップ

```bash
git clone https://github.com/syunnjack/ec-price-tracker-lite-.git
cd ec-price-tracker-lite
pip install -r requirements.txt
```

## 使い方

### GUI で実行

```bash
python main.py
```

監視対象 CSV を選び、「価格を取得してレポート作成」を押すと、同じフォルダに `price_report_YYYYMMDD_HHMMSS.xlsx` が生成されます。

### CLI で実行

```bash
python main.py --cli                    # targets.csv を使用
python main.py --cli -t mylist.csv      # 監視対象CSVを指定
python main.py --cli -w 3               # 取得間隔を3秒にする
python main.py --report-only            # 取得せず履歴からレポートのみ生成
```

### 監視対象 CSV の書き方

```csv
name,url,selector
商品A,https://example.com/items/1,.price-value
商品B,https://example.com/items/2,#price
```

| 列 | 内容 |
| --- | --- |
| `name` | レポートに表示される名前 |
| `url` | 商品ページの URL |
| `selector` | 価格が書かれている要素の CSS セレクタ |

セレクタを設定ファイル（CSV）側に出しているため、サイト構造が変わっても Python の修正は不要です。

## 出力される Excel

| シート | 内容 |
| --- | --- |
| サマリー | 最新価格 / 前回価格 / 差額 / 変動率 / 期間最安値・最高値（値下がり行は自動で色付け） |
| 価格推移 | 日付 × 商品のマトリクス + 折れ線グラフ |
| 生データ | 取得ログ（失敗記録込み）。数字の根拠確認用 |

## 構成

```
ec-price-tracker-lite/
├── main.py              # エントリポイント（GUI / CLI）
├── tracker/
│   ├── models.py        # データ構造・CSV読み込み
│   ├── fetcher.py       # HTTP取得とパース
│   ├── store.py         # SQLiteへの履歴保存
│   ├── report.py        # Excelレポート生成
│   └── gui.py           # tkinter GUI
├── targets.csv          # 監視対象サンプル
└── requirements.txt
```

## exe として配布する場合

```bash
pip install pyinstaller
pyinstaller --noconsole --onefile --name ec-price-tracker main.py
```

## 利用上の注意

- スクレイピングを行う際は、**対象サイトの利用規約と robots.txt を必ず確認してください**。規約で自動取得が禁止されているサイトには使用しないでください。
- 公式 API が提供されているサイトでは、API の利用を優先してください（速く、壊れにくく、規約上も安全です）。
- 取得間隔はデフォルトで 2 秒です。短縮する場合も相手のサーバへの負荷に配慮してください。取得頻度は 1 日 1 回程度を推奨します。
- 取得したデータの再配布は行わないでください。

## 完成版・関連リンク

このリポジトリは記事用の簡易版です。README・サンプル CSV・Excel レポート見本をまとめた配布パッケージ（ソース同梱）と、業務に合わせたカスタマイズ開発を提供しています。

- **配布パッケージ（BOOTH）**: https://wangan-base.booth.pm/items/8714957
  ソース一式（GUI / CLI）、記入例入りサンプル CSV、Excel レポート出力見本、導入手順つき README
- **配布パッケージ（BASE）**: https://chitamaru.base.shop/items/154324126
- **配布パッケージ（STORES）**: https://chitamarubase.stores.jp/items/6a7fafe5f6398e1635fa8988
- **配布パッケージ（itch.io / 海外向け）**: https://chitamaru.itch.io/ec-price-tracker-lite
- **配布パッケージ（Gumroad / 海外向け）**: https://syunnjackson.gumroad.com/l/ec-price-tracker-lite
- **実装解説記事（Zenn）**: https://zenn.dev/chitamaru/articles/57c466365f7c2e
- **業務導入の手順（note）**: https://note.com/chitamaru/n/n645cbb9768f1
  題材選び・設計・「使われるExcel」の作り方・非エンジニアへの渡し方（一部有料）
- **業務導入の手順（Brain）**: https://brain-market.com/u/chitamaru/a/byMzMxYjMgoTZsNWa0JXY
  題材選びから横展開のチェックリストまで（一部有料）
- **カスタマイズ開発（ココナラ）**: https://coconala.com/services/2561235
  監視対象・出力項目の変更、API 連携、定時実行、GUI 付きツールの新規開発などをお見積りのうえ対応します

## ライセンス

MIT License
