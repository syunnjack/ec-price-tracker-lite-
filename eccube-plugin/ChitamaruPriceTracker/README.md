# EC価格トラッカー Lite for EC-CUBE (ChitamaruPriceTracker)

競合サイトの商品ページから販売価格を収集し, 履歴を蓄積してCSVレポートを出力するEC-CUBE 4.x用プラグインです。
毎日手作業でブラウザを開いてExcelに転記していた価格チェックを, 管理画面のボタン1つ(またはcron)に置き換えます。

## 動作環境

- EC-CUBE 4.2 / 4.3 系（Symfony 6.4 / PHP 8.1以上）
- 追加のPHP拡張・外部ライブラリは不要（EC-CUBE同梱の Guzzle / DomCrawler / CssSelector のみ使用）

## 機能

- 収集対象の登録（対象名・商品ページURL・価格要素のCSSセレクタ・メモ・表示順・有効/無効）
- 管理画面からの一括収集（「今すぐ収集」ボタン）
- cron向けコンソールコマンド `bin/console eccube:chitamaru-price-tracker:collect`
- 価格履歴の一覧・対象/期間での絞り込み
- CSV出力（BOM付きUTF-8なのでExcelでそのまま開けます）
  - 生データCSV: 収集日時・対象名・URL・価格・ステータス・取得テキスト・備考
  - 価格推移CSV: 収集日 × 対象名 のマトリクス
- 対象サイトへの負荷を抑えるリクエスト間隔・タイムアウト・User-Agentの設定
- 1件が失敗しても他の対象の収集は継続（失敗内容は履歴にエラーとして記録）
- 同一対象・同一日の重複収集をスキップ（`--force` で再取得）

## 管理画面

インストール・有効化後, 管理画面のサイドメニューに「価格トラッカー」が追加されます。

| メニュー | URL | 内容 |
| --- | --- | --- |
| 収集対象 | `/admin/chitamaru_price_tracker/target` | 対象の一覧・登録・編集・削除, 収集実行 |
| 価格履歴 | `/admin/chitamaru_price_tracker/log` | 履歴の検索とCSV出力 |
| 設定 | `/admin/chitamaru_price_tracker/config` | リクエスト間隔・タイムアウト・User-Agent |

## インストール

オーナーズストアからインストールする場合は, 管理画面の「オーナーズストア > プラグイン」からインストール後に有効化してください。

手動で導入する場合:

```bash
# app/Plugin/ChitamaruPriceTracker に配置してから
bin/console eccube:plugin:install --code ChitamaruPriceTracker
bin/console eccube:plugin:enable --code ChitamaruPriceTracker
```

配布用パッケージの作成:

```bash
cd app/Plugin/ChitamaruPriceTracker
COPYFILE_DISABLE=1 tar --exclude ".git" --exclude ".DS_Store" -cvzf ../ChitamaruPriceTracker.tar.gz *
```

## 日次実行（cron例）

```cron
0 7 * * * cd /path/to/eccube && bin/console eccube:chitamaru-price-tracker:collect >> var/log/price_tracker.log 2>&1
```

## CSSセレクタの調べ方

1. 対象の商品ページをブラウザで開く
2. 価格の部分を右クリック →「検証」
3. 該当要素を右クリック →「Copy > Copy selector」
4. 得られた値を「CSSセレクタ」欄に貼り付け（例: `.price`, `#sale-price span`）

## 制限事項・ご利用にあたっての注意

- **収集対象サイトの利用規約および `robots.txt` を必ず確認し, 許可された範囲でご利用ください。**
- すべてのサイトからの取得を保証するものではありません。JavaScriptで価格を描画するサイト, ログインが必要なサイト, アクセス制限（CAPTCHA等）のあるサイトからは取得できません。
- 対象サイトのHTMLが変更された場合, CSSセレクタの再設定が必要です。
- 収集頻度は1日1回程度を推奨します。短時間に繰り返す設定は対象サイトへの負荷となります。
- 収集したデータの再配布は行わないでください。
- レポート出力形式はCSV（Excelで開ける形式）です。`.xlsx` 形式での直接出力は行いません。

## テスト

```bash
bin/phpunit app/Plugin/ChitamaruPriceTracker/Tests
```

## ライセンス

MIT License
