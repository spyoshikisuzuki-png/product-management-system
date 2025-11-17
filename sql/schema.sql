-- データベース名: dbkadai3　（ここは任意で変えてください）


-- bunruiテーブル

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


-- makerテーブル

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


-- shohinテーブル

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