# FGO サポートツール（API）

スマホゲーム「Fate/Grand Order」の素材集めとガチャを助ける Web アプリの **バックエンド API** です。
Laravel で REST API を作り、React の画面から使えるようにしました。

- 画面（フロントエンド）のリポジトリ：https://github.com/anayamayuto/fgo-frontend

![周回効率ランキング](https://raw.githubusercontent.com/anayamayuto/fgo-frontend/main/docs/ranking.png)

## できること

| 機能 | 内容 |
|---|---|
| 周回効率ランキング | 素材を選ぶと、その素材を **1個集めるのに必要な AP（スタミナ）が少ない順** にクエストを並べます |
| ガチャシミュレーター | 10連ガチャを引けます。**330連ごとにピックアップが確定する天井** つきです |
| CSV 取り込み | クエスト・素材・ドロップ率の CSV を、コマンド1つで DB に取り込めます |

## 使用技術

- PHP 8 / Laravel 13
- Docker（Laravel Sail）
- PHPUnit（単体テスト・機能テスト）
- GitHub Actions（CI）
- フロントエンド：React 19 / Vite（[fgo-frontend](https://github.com/anayamayuto/fgo-frontend)）

## 工夫したこと

### 1. 計算ロジックを Service クラスに分け、テストしやすくした
効率の計算やガチャの抽選は、コントローラから切り離して `app/Services` にまとめました。
ガチャの抽選は乱数を **引数で受け取る** 形にしているので、テストで決まった値を渡して結果を確かめられます。

```php
// 0.008 未満ならピックアップ、330連目なら乱数に関係なく確定、などを
// 決まった値でテストできる
$service->pullResult(0.0079);          // => 'pickup'
$service->drawWithCeiling(0.99, 330);  // => 'pickup'（天井）
```

### 2. データが増えても扱いやすいテーブル設計
以前のチーム開発で、時間が足りずデータを JSON ファイルで持たせてしまった反省から、
クエスト・素材・ドロップ率を別々のテーブルに分け、外部キーでつなぎました。

```
quests (クエスト名, AP)
   └─< quest_drops (quest_id, item_id, ドロップ率) >─┐
items (素材名) ──────────────────────────────────────┘
```

1つのクエストで複数の素材が落ち、1つの素材も複数のクエストで落ちる「多対多」の関係を、
中間テーブル `quest_drops` で表しています。

### 3. 自動テストと CI
- 単体テスト・機能テストを合わせて 22 件作成しました（Laravel の初期サンプルを除く）
- GitHub Actions で、`main` にプッシュするたびにテストが自動で動きます

### 4. その他
- 「一番効率の良いクエスト」の結果はキャッシュして、毎回 DB を見に行かないようにしています
- 大量回数のガチャシミュレーションを裏で処理するための Job（`GachaSimulationJob`）を用意しています（API からの呼び出しは今後追加予定）

## API 一覧

| メソッド | パス | 内容 |
|---|---|---|
| GET | `/api/materials` | 素材の一覧 |
| GET | `/api/materials/{item}/quests` | その素材の周回効率ランキング（AP が少ない順） |
| GET | `/api/quests/best` | 登録されているクエストの中で一番効率の良いもの |
| POST | `/api/gacha/draw` | 10連ガチャ（`pulled` に今までの回数を渡すと天井を計算） |

レスポンスの例（`GET /api/materials/1/quests`）：

```json
{
  "ranking": [
    { "name": "オルレアン・ティーニュの村", "ap_per_drop": 13.33 },
    { "name": "冬木・現界の森", "ap_per_drop": 16.67 }
  ]
}
```

## 動かし方

Docker が必要です。

```bash
git clone https://github.com/anayamayuto/fgo-calc-api.git
cd fgo-calc-api
cp .env.example .env
composer install
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed   # サンプルデータも入ります
```

CSV からデータを取り込む場合：

```bash
./vendor/bin/sail artisan import:quest-drops data/sample_drops.csv
```

## テスト

```bash
./vendor/bin/sail artisan test
```

## 今後やりたいこと

- ガチャシミュレーション（Job）を API から呼べるようにする
- クラウドにデプロイして、誰でも使えるようにする
- ドロップ率のデータを増やす

※ ドロップ率などのデータはサンプルです。
