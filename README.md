# Item Set Selections

English | [日本語](#日本語)

Item Set Selections is an Omeka S site module that displays filtered Item Sets as visual cards. Editors can configure a site block with Omeka S's standard Item Sets query UI, set a display limit, randomize the block display, and link to a site page that lists all matching Item Sets.

The module is intended for public collection navigation, such as title-based groups, publication groups, thematic selections, or any other Item Set grouping that can be expressed with Item Set metadata.

## Features

- Configurable **Item Set Selections** site block.
- Item Set filtering with Omeka S's standard query UI, including property value conditions such as exact match and contains.
- Optional minimum item count, useful for hiding small or empty Item Sets.
- Randomized block display before applying the display limit.
- Reload button that refreshes only the block's card grid.
- "More" link to a module site page using the same Item Set query.
- Card display with Item Set title, item count, and a thumbnail derived from the first item in the Item Set.

## Requirements

- Omeka S 4.x.
- PHP extensions required by Omeka S.
- Read access to Omeka S core tables for resources, values, Item Set membership, and thumbnails.

## Installation

1. Copy to `modules/ItemSetSelections`.
2. In the Omeka S admin, open **Modules**.
3. Install **Item Set Selections**.
4. Add the **Item Set Selections** block to a site page.

## Configuration

This module has no global configuration.

Each site block can be configured with:

- **Heading**: optional heading displayed above the block.
- **Item set query**: Omeka S Item Sets query used to select Item Sets.
- **Limit**: maximum number of cards shown in the block. Use `0` for no display limit.
- **Minimum item count**: minimum number of items required for an Item Set to appear.
- **Randomize block display**: shuffle matching Item Sets before applying the limit.
- **Reload label**: label for the reload button.
- **Browse link text**: label for the "more" link. Leave empty to hide the link.

## Usage

1. Add an **Item Set Selections** block to a site page.
2. Open **Item set query** and set Item Set search conditions.
3. Set **Minimum item count** to `2` if the block should only show Item Sets with at least two items.
4. Keep **Randomize block display** enabled when the block should show a changing subset.
5. Save the page and view it on the public site.

The reload button re-runs the same query and updates only the card grid. The "more" link opens a module page under the current site and lists matching Item Sets with the same query and minimum item count.

## Query Notes

The block form uses Omeka S's standard query UI, but the public display resolves the Item Set query with module SQL so that minimum item counts and randomization are applied to the full matching set. The module currently supports these property query types for public display:

- `is exactly`
- `is not exactly`
- `contains`
- `does not contain`
- `starts with`
- `does not start with`
- `ends with`
- `does not end with`
- `has any value`
- `has no values`

Unsupported query fields are ignored by the public card query.

## Data

This module does not create database tables. It reads Omeka S core data from resources, values, Item Set membership, and item thumbnails.

Uninstalling the module removes the block and module routes from Omeka S but does not delete Item Sets, items, media, metadata, or site pages.

## Migration From Curated Text Links

If you used older fixed-purpose Item Set blocks from Curated Text Links, recreate those page blocks with the generic **Item Set Selections** block and an equivalent Item Set query.

## Copyright

Copyright (c) 2026 Asaka Hinata.

## License

This module is released under the GPL-3.0-or-later license.

---

## 日本語

[English](#item-set-selections) | 日本語

Item Set Selections は、条件に一致するアイテムセットをカード形式で表示する Omeka S のサイト用モジュールです。編集者は Omeka S 標準のアイテムセット検索 UI を使ってサイトブロックを設定し、表示件数、ランダム表示、同じ条件で一覧表示する「もっと見る」リンクを指定できます。

タイトル別、掲載物別、テーマ別など、アイテムセットのメタデータで表現できる任意のグループを公開サイト上のナビゲーションとして表示する用途を想定しています。

## 機能

- 設定可能な **Item Set Selections** サイトブロック。
- Omeka S 標準の検索 UI によるアイテムセットの絞り込み。プロパティ値の「一致」「含む」などに対応。
- 小さいアイテムセットや空のアイテムセットを除外するための最小アイテム数指定。
- 表示件数を適用する前のランダム抽出。
- ブロック内のカードグリッドだけを更新するリロードボタン。
- 同じアイテムセット検索条件で一覧表示する「もっと見る」リンク。
- アイテムセットタイトル、アイテム数、アイテムセット内の最初のアイテムから取得したサムネイルを使ったカード表示。

## 要件

- Omeka S 4.x。
- Omeka S が必要とする PHP 拡張。
- リソース、値、アイテムセット所属、サムネイルに関する Omeka S コアテーブルの読み取り権限。

## インストール

1. `modules/ItemSetSelections` にコピーします。
2. Omeka S 管理画面で **Modules** を開きます。
3. **Item Set Selections** をインストールします。
4. サイトページへ **Item Set Selections** ブロックを追加します。

## 設定

このモジュールにはグローバル設定はありません。

各サイトブロックでは次の項目を設定できます。

- **Heading**: ブロック上部に表示する任意の見出し。
- **Item set query**: 表示対象のアイテムセットを選ぶ Omeka S アイテムセット検索条件。
- **Limit**: ブロックに表示するカード数の上限。`0` の場合は表示件数に上限を設けません。
- **Minimum item count**: 表示対象に含めるアイテムセットの最小アイテム数。
- **Randomize block display**: 条件に一致したアイテムセットをシャッフルしてから表示件数を適用します。
- **Reload label**: リロードボタンのラベル。
- **Browse link text**: 「もっと見る」リンクのラベル。空にするとリンクを非表示にします。

## 使い方

1. サイトページに **Item Set Selections** ブロックを追加します。
2. **Item set query** を開き、アイテムセット検索条件を設定します。
3. 2件以上のアイテムを持つアイテムセットだけを表示する場合は、**Minimum item count** に `2` を指定します。
4. 表示するアイテムセットを毎回変えたい場合は、**Randomize block display** を有効にします。
5. ページを保存し、公開サイトで確認します。

リロードボタンは同じ条件で再検索し、カードグリッドだけを更新します。「もっと見る」リンクは現在のサイト内のモジュールページを開き、同じ検索条件と最小アイテム数で一致するアイテムセットを一覧表示します。

## クエリに関する注意

ブロックフォームには Omeka S 標準の検索 UI を使っていますが、公開表示では最小アイテム数とランダム表示を一致した全候補へ適用するため、モジュール側の SQL でアイテムセット条件を解決します。公開カード表示で対応しているプロパティ検索種別は次のとおりです。

- `is exactly`
- `is not exactly`
- `contains`
- `does not contain`
- `starts with`
- `does not start with`
- `ends with`
- `does not end with`
- `has any value`
- `has no values`

未対応の検索項目は公開カード用クエリでは無視されます。

## データ

このモジュールはデータベーステーブルを作成しません。Omeka S コアのリソース、値、アイテムセット所属、アイテムサムネイルを読み取ります。

モジュールをアンインストールしても、アイテムセット、アイテム、メディア、メタデータ、サイトページは削除されません。

## Curated Text Links からの移行

Curated Text Links の旧固定用途アイテムセットブロックを使っていた場合は、汎用の **Item Set Selections** ブロックを追加し、同等のアイテムセット検索条件を設定してください。

## Copyright

Copyright (c) 2026 浅香ひなた (Asaka Hinata).

## ライセンス

このモジュールは GPL-3.0-or-later ライセンスで公開します。
