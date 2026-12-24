-- ★ 開発環境用の差分です。テスト・本番では流さないでください（2026/12/24 版の 20261217_*.sql に取り込み済み）
-- =====================================================================
-- 代理店用予約フォーム：マイレージ入力にローマ字表記のお名前などを追加（2026/12/22）
-- 対象：本番（MySQL 5.7）／テスト・開発（MariaDB 10.5）／ローカル（MySQL 8.0）
--
-- ・足りない列だけを追加します（すでにある列はそのまま）。何回流しても大丈夫です。
-- ・12/17 の 20261217_agency_reserve_form.sql の agencies の列（mileage_maxlen など）が
--   まだない環境でも、ここでまとめて追加します。
-- ・MySQL Workbench・mysql コマンドでそのまま実行できます（DELIMITER を使っています）。
-- =====================================================================

DROP PROCEDURE IF EXISTS `tmp_add_column_if_missing`;

DELIMITER $$
CREATE PROCEDURE `tmp_add_column_if_missing`(IN p_table VARCHAR(64), IN p_column VARCHAR(64), IN p_definition TEXT)
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_table AND COLUMN_NAME = p_column
  ) THEN
    SET @tmp_sql = CONCAT('ALTER TABLE `', p_table, '` ADD COLUMN `', p_column, '` ', p_definition);
    PREPARE tmp_stmt FROM @tmp_sql;
    EXECUTE tmp_stmt;
    DEALLOCATE PREPARE tmp_stmt;
  END IF;
END$$
DELIMITER ;

-- 1. agencies：代理店用予約フォームの設定（12/17 分。ない列だけ追加）
CALL tmp_add_column_if_missing('agencies', 'reserve_form_flg',    "TINYINT(1) NOT NULL DEFAULT 0 COMMENT '代理店用予約フォーム 0：使用しない、1：使用する' AFTER `campaign_image`");
CALL tmp_add_column_if_missing('agencies', 'premier_flg',         "TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'プレミア扱い 0：成田、1：プレミア（予約フォームの表示とSOCの事業所IDだけ切り替える）' AFTER `reserve_form_flg`");
CALL tmp_add_column_if_missing('agencies', 'reception_name',      "VARCHAR(100) NULL COMMENT '予約フォームのヘッダーに出す受付店舗名（空なら成田店／プレミア）' AFTER `premier_flg`");
CALL tmp_add_column_if_missing('agencies', 'mileage_flg',         "TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'マイレージ入力 0：表示しない、1：表示する' AFTER `reception_name`");
CALL tmp_add_column_if_missing('agencies', 'mileage_name',        "VARCHAR(100) NULL COMMENT 'マイレージ入力欄の項目名' AFTER `mileage_flg`");
CALL tmp_add_column_if_missing('agencies', 'mileage_memo_prefix', "VARCHAR(20) NULL COMMENT '予約メモに書き込むときの接頭辞（例：JAL）' AFTER `mileage_name`");
CALL tmp_add_column_if_missing('agencies', 'mileage_maxlen',      "SMALLINT UNSIGNED NULL COMMENT 'マイレージ番号の最大桁数' AFTER `mileage_memo_prefix`");

-- 2. agencies：今回追加（ローマ字表記のお名前・注意書き・桁数）
CALL tmp_add_column_if_missing('agencies', 'mileage_roman_flg',   "TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'マイレージ入力でローマ字表記のお名前も入力させる 0：しない、1：する' AFTER `mileage_maxlen`");
CALL tmp_add_column_if_missing('agencies', 'mileage_note',        "VARCHAR(255) NULL COMMENT 'マイレージ入力欄の注意書き' AFTER `mileage_roman_flg`");
CALL tmp_add_column_if_missing('agencies', 'mileage_digits',      "VARCHAR(20) NULL COMMENT 'マイレージ番号の桁数（半角数字のみ。カンマ区切りで複数可 例：7,9）' AFTER `mileage_note`");

-- 3. agencies：SOC用代理店ID（12/17 分。ない列だけ追加）
CALL tmp_add_column_if_missing('agencies', 'soc_ag_id1',          "INT NULL COMMENT 'SOC用代理店ID（メイン）' AFTER `mileage_digits`");
CALL tmp_add_column_if_missing('agencies', 'soc_ag_id2',          "INT NULL COMMENT 'SOC用代理店ID（枝番）' AFTER `soc_ag_id1`");

-- 4. deals：ローマ字表記のお名前・マイレージ番号
CALL tmp_add_column_if_missing('deals', 'en_name',                "VARCHAR(255) NULL COMMENT 'ローマ字表記のお名前' AFTER `kana`");
CALL tmp_add_column_if_missing('deals', 'mileage_no',             "VARCHAR(50) NULL COMMENT 'マイレージ番号（代理店用予約フォーム）' AFTER `en_name`");

DROP PROCEDURE IF EXISTS `tmp_add_column_if_missing`;

-- 5. 日本航空株式会社（jal12）の設定
--    （代理店マスタをまだ SOC から入れ替えていない環境では 0 件更新になります。
--      20261217_agencies_from_soc.sql を流したあとに、この UPDATE だけもう一度流してください）
UPDATE `agencies`
   SET `mileage_flg` = 1,
       `mileage_name` = 'JMBお得意様番号（7桁または9桁の半角数字）',
       `mileage_memo_prefix` = 'JMB',
       `mileage_digits` = '7,9',
       `mileage_maxlen` = 9,
       `mileage_roman_flg` = 1,
       `mileage_note` = 'オンライン予約ボーナスマイルをご希望の場合は、JMBお得意様番号とローマ字表記のお名前を必ずご入力ください。'
 WHERE `code` = 'jal12';

-- 6. 確認用（列が揃っているか）
-- SHOW COLUMNS FROM `agencies`;
-- SHOW COLUMNS FROM `deals` LIKE '%name%';
