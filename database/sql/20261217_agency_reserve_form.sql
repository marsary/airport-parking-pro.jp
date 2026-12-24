-- =====================================================================
-- 代理店用予約フォーム・代理店シーズン料金 のテーブル変更
-- 対象：本番（MySQL 5.7）／テスト・開発（MariaDB 10.5）／ローカル（MySQL 8.0）
--
-- 2026/12/24 版（テスト・本番用）：12/22・12/23 に追加した列もすべて含めています
--   ・ない列・ないテーブルだけを追加します（すでにあるものはそのまま）。何回流しても大丈夫です
--   ・MySQL Workbench・mysql コマンドでそのまま実行できます（DELIMITER を使っています）
--   ・テスト・本番では 20261222_agency_mileage_roman.sql は流さなくてよい
-- ※ php artisan migrate は使わないでください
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

-- 1. agencies：代理店用予約フォームの設定
CALL tmp_add_column_if_missing('agencies', 'reserve_form_flg',       "TINYINT(1) NOT NULL DEFAULT 0 COMMENT '代理店用予約フォーム 0：使用しない、1：使用する' AFTER `campaign_image`");
CALL tmp_add_column_if_missing('agencies', 'premier_flg',            "TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'プレミア扱い 0：成田、1：プレミア（予約フォームの表示とSOCの事業所IDだけ切り替える）' AFTER `reserve_form_flg`");
CALL tmp_add_column_if_missing('agencies', 'reception_name',         "VARCHAR(100) NULL COMMENT '予約フォームのヘッダーに出す受付店舗名（空なら成田店／プレミア）' AFTER `premier_flg`");
CALL tmp_add_column_if_missing('agencies', 'mileage_flg',            "TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'マイレージ入力 0：表示しない、1：表示する' AFTER `reception_name`");
CALL tmp_add_column_if_missing('agencies', 'mileage_name',           "VARCHAR(100) NULL COMMENT 'マイレージ入力欄の項目名' AFTER `mileage_flg`");
CALL tmp_add_column_if_missing('agencies', 'mileage_memo_prefix',    "VARCHAR(20) NULL COMMENT '予約メモに書き込むときの接頭辞（例：JMB）' AFTER `mileage_name`");
CALL tmp_add_column_if_missing('agencies', 'mileage_maxlen',         "SMALLINT UNSIGNED NULL COMMENT 'マイレージ番号の最大桁数' AFTER `mileage_memo_prefix`");
CALL tmp_add_column_if_missing('agencies', 'mileage_roman_flg',      "TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'マイレージ入力でローマ字表記のお名前も入力させる 0：しない、1：する' AFTER `mileage_maxlen`");
CALL tmp_add_column_if_missing('agencies', 'mileage_note',           "VARCHAR(255) NULL COMMENT 'マイレージ入力欄の注意書き' AFTER `mileage_roman_flg`");
CALL tmp_add_column_if_missing('agencies', 'mileage_digits',         "VARCHAR(20) NULL COMMENT 'マイレージ番号の桁数（半角数字のみ。カンマ区切りで複数可 例：7,9）' AFTER `mileage_note`");
CALL tmp_add_column_if_missing('agencies', 'soc_ag_id1',             "INT NULL COMMENT 'SOC用代理店ID（メイン）' AFTER `mileage_digits`");
CALL tmp_add_column_if_missing('agencies', 'soc_ag_id2',             "INT NULL COMMENT 'SOC用代理店ID（枝番）' AFTER `soc_ag_id1`");
CALL tmp_add_column_if_missing('agencies', 'price_tax_included_flg', "TINYINT(1) NOT NULL DEFAULT 0 COMMENT '代理店料金の入力 0：税抜（消費税10%切り捨て）、1：税込（税抜は切り捨て、消費税＝税込−税抜）' AFTER `restriction_apply_flag`");

-- 2. deals：ローマ字表記のお名前・マイレージ番号
CALL tmp_add_column_if_missing('deals', 'en_name',                   "VARCHAR(255) NULL COMMENT 'ローマ字表記のお名前' AFTER `kana`");
CALL tmp_add_column_if_missing('deals', 'mileage_no',                "VARCHAR(50) NULL COMMENT 'マイレージ番号（代理店用予約フォーム）' AFTER `en_name`");

DROP PROCEDURE IF EXISTS `tmp_add_column_if_missing`;

-- 3. 代理店シーズン料金（全代理店共通）
CREATE TABLE IF NOT EXISTS `agency_season_price_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `office_id` BIGINT UNSIGNED NOT NULL,
  `target_date` DATE NOT NULL,
  `season_price` INT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  `deleted_at` TIMESTAMP NULL,
  `is_active` TINYINT(1) AS (case when `deleted_at` is null then 1 else null end) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agency_season_prices_office_date_active_unique` (`office_id`, `target_date`, `is_active`),
  CONSTRAINT `agency_season_price_settings_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 確認用
-- SHOW COLUMNS FROM `agencies`;
-- SHOW COLUMNS FROM `deals` LIKE '%name%';
-- SHOW TABLES LIKE 'agency_season_price_settings';
