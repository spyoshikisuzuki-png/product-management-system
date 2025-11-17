# 商品データ管理システム（PHP）

## 概要
PHP と MySQL を用いて構築した、商品データの管理システムです。
商品登録・一覧表示・検索・編集・削除などの基本的な CRUD 操作を実装しています。

## 機能
- 商品の新規登録（未入力チェック付き）
- 商品一覧表示
- 商品情報の編集 / 更新
- 商品の削除（確認画面あり）
- メーカー・日付による検索機能
- データベース連携（MySQL・PDO）

## 使用技術
- PHP 7.1.33
- MySQL
- HTML / CSS（Bootstrap 5）
- JavaScript（簡易バリデーション）
- jQuery UI（カレンダー表示）

## 開発の工夫点
- シンプルで読みやすいコードを心掛け、処理の流れを追いやすい構成にした
- JavaScript を使って入力チェックを行い、ユーザーが操作しやすい画面になるよう工夫した

## 今後の改善
- MVC構造化（Laravel学習中）
- fetch() / fetchAll() を数字インデックスではなく PDO::FETCH_ASSOC を使用する
- バリデーション用ファイルを作成して入力チェックを行う（サーバー側）
- 検索機能の SQL が複数に分かれているため、SQLをもう少しまとめたい

## データベースについて
本プロジェクトでは、学習で使用した仕様書をもとにデータベース構造を定義しています。
※shohinテーブルのcodeはAUTO_INCREMENTのためINSERT時には指定していません

### bunruiテーブル
```SQL
CREATE TABLE `bunrui` (
  `code` int(3) NOT NULL,
  `name` varchar(24) NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `bunrui` (`code`, `name`) VALUES
(1, '分類１'),
(2, '分類２'),
(3, '分類３'),
(4, '分類４'),
(5, '分類５');
```

### makerテーブル
```SQL
CREATE TABLE `maker` (
  `code` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `maker` (`code`, `name`) VALUES
(1, 'メーカー１'),
(2, 'メーカー２'),
(3, 'メーカー３'),
(4, 'メーカー４'),
(5, 'メーカー５');
```

### shohinテーブル
```SQL
CREATE TABLE `shohin` (
  `code` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `baika` int(11) NOT NULL,
  `shiire` int(11) NOT NULL,
  `maker` int(11) NOT NULL,
  `bunrui` int(3) NOT NULL,
  `ins_date` datetime NOT NULL,
  `upd_date` datetime NOT NULL,
  PRIMARY KEY (`code`),
  FOREIGN KEY (`maker`) REFERENCES `maker` (`code`),
  FOREIGN KEY (`bunrui`) REFERENCES `bunrui` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `shohin` (`name`, `baika`, `shiire`, `maker`, `bunrui`, `ins_date`, `upd_date`) VALUES
('いちじく', 300, 150, 3, 3, '2025-10-03 12:47:35', '0000-00-00 00:00:00'),
('ざくろ', 300, 150, 3, 2, '2025-10-04 12:47:35', '0000-00-00 00:00:00'),
('かき', 1400, 700, 1, 1, '2025-10-05 12:47:35', '0000-00-00 00:00:00'),
('ブルーベリー', 1000, 500, 1, 5, '2025-10-06 12:47:35', '0000-00-00 00:00:00'),
('メロン', 3000, 1500, 2, 4, '2025-10-07 12:47:35', '0000-00-00 00:00:00'),
('もも', 2000, 1000, 3, 3, '2025-10-01 12:47:35', '0000-00-00 00:00:00'),
('レモン', 500, 250, 3, 2, '2025-10-01 12:47:35', '0000-00-00 00:00:00'),
('ゆず', 3000, 150, 4, 1, '2025-10-02 12:47:35', '0000-00-00 00:00:00'),
('さくらんぼ', 10000, 5000, 4, 5, '2025-10-03 12:47:35', '0000-00-00 00:00:00'),
('イチジク', 700, 350, 2, 4, '2025-10-04 12:47:35', '0000-00-00 00:00:00'),
('グレープフルーツ', 500, 200, 2, 3, '2025-10-27 11:06:07', '0000-00-00 00:00:00'),
('りんご', 300, 100, 4, 1, '2025-10-27 11:06:49', '0000-00-00 00:00:00');
```