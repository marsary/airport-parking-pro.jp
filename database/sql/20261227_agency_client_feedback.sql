-- =====================================================================
-- ★ 開発環境・テスト環境用の差分（2026/12/27 クライアントの指摘）
--   前提：2026/12/24 版の 20261217_agencies_from_soc.sql・20261217_agency_prices_from_soc.sql を流した環境
--         （開発環境は 20261224_agency_mileage_dev.sql まで流した環境）
--   本番では流さないでください。本番は 20261217_agencies_from_soc.sql → 20261217_agency_prices_from_soc.sql に取り込み済みです。
--   ※ 本番でこのファイルを続けて流しても同じ結果になります（害はありません）
--
-- 内容
--   ・ID 8（JALマイレージ）のロゴを非表示
--   ・ID 16（エポスカード）の料金表を 38-200 → 35-200 に変更（元請けの指摘）
--     ※ ID 11（JALエンジョイ）は 35-000 のまま（午前に一度 35-200 にした版を流した環境も、これで 35-000 に戻ります）
--   ・ID 22・23 の名前を空に（予約フォームのヘッダーに名前を出さない）
--   ・ID 24 の名前を「HIS！旅トク空港クーポン」に変更
--   ・ID 7 の名前を「レクサスカード会員様専用予約ページ」に変更（「さま」→「様」）
--   ・ID 25（HIS地球旅市場／corp=premier）・ID 26（HIS法人／corp=his-hojin_sun）を追加
--     どちらもプレミア扱い・満車設定を適用しない・料金表 35-300（税込）
--
-- 何回流しても同じ結果になります
-- =====================================================================

START TRANSACTION;

-- 1. 既存の代理店の変更
UPDATE `agencies` SET `logo_image` = NULL, `updated_at` = NOW() WHERE `id` = 8;

UPDATE `agencies` SET
  `memo` = 'SOCの割引率：35%（シーズン35%）、料金表：35-000', `updated_at` = NOW()
WHERE `id` = 11;

UPDATE `agencies` SET
  `memo` = 'SOCの割引率：20%（シーズン20%）、料金表：35-200（2026/12/27 元請けの指摘で 38-200 から変更）', `updated_at` = NOW()
WHERE `id` = 16;

UPDATE `agencies` SET `name` = '', `updated_at` = NOW() WHERE `id` IN (22, 23);

UPDATE `agencies` SET `name` = 'レクサスカード会員様専用予約ページ', `title_set` = 'レクサスカード会員様専用予約ページ', `updated_at` = NOW() WHERE `id` = 7;

UPDATE `agencies` SET `name` = 'HIS！旅トク空港クーポン', `title_set` = 'HIS！旅トク空港クーポン', `updated_at` = NOW() WHERE `id` = 24;

-- 2. ID 25・26 を追加（すでにあれば上書き）
INSERT INTO `agencies`
  (`id`, `office_id`, `name`, `code`, `keyword`, `title_set`, `logo_image`, `margin_rate`, `memo`,
   `restriction_apply_flag`, `monthly_fixed_cost_flag`, `incentive_flag`,
   `reserve_form_flg`, `premier_flg`, `mileage_flg`, `mileage_name`, `mileage_memo_prefix`, `mileage_maxlen`, `soc_ag_id1`, `soc_ag_id2`,
   `mileage_roman_flg`, `mileage_note`, `mileage_digits`, `price_tax_included_flg`,
   `created_at`, `updated_at`)
VALUES
  (25, 1, 'HIS地球旅市場', 'premier', 'SOC代理店ID:3 1008-013', 'HIS地球旅市場', 'agencies/25/his-naritapoint2026.png', 0, 'SOCの料金表：35-300', 0, 0, 0, 1, 1, 0, NULL, NULL, NULL, 1008, 13, 0, NULL, NULL, 1, NOW(), NOW()),
  (26, 1, 'HIS法人', 'his-hojin_sun', 'SOC代理店ID:717 1008-058', 'HIS法人', 'agencies/26/his-naritapoint2026.png', 0, 'SOCの料金表：35-300', 0, 0, 0, 1, 1, 0, NULL, NULL, NULL, 1008, 58, 0, NULL, NULL, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE
  `office_id` = VALUES(`office_id`), `name` = VALUES(`name`), `code` = VALUES(`code`), `keyword` = VALUES(`keyword`),
  `title_set` = VALUES(`title_set`), `logo_image` = VALUES(`logo_image`), `margin_rate` = VALUES(`margin_rate`), `memo` = VALUES(`memo`),
  `restriction_apply_flag` = VALUES(`restriction_apply_flag`), `reserve_form_flg` = VALUES(`reserve_form_flg`), `premier_flg` = VALUES(`premier_flg`),
  `mileage_flg` = VALUES(`mileage_flg`), `soc_ag_id1` = VALUES(`soc_ag_id1`), `soc_ag_id2` = VALUES(`soc_ag_id2`),
  `price_tax_included_flg` = VALUES(`price_tax_included_flg`), `deleted_at` = NULL, `updated_at` = NOW();

ALTER TABLE `agencies` AUTO_INCREMENT = 27;

-- 3. 代理店料金（税込）：ID 11 は 35-000、ID 16 は 35-200、ID 25・26 は 35-300 で入れ直し
DELETE FROM `agency_prices` WHERE `agency_id` IN (11, 16, 25, 26);

INSERT INTO `agency_prices`
  (`office_id`, `agency_id`, `start_date`, `end_date`, `base_price`,
   `d1`, `d2`, `d3`, `d4`, `d5`, `d6`, `d7`, `d8`, `d9`, `d10`, `d11`, `d12`, `d13`, `d14`, `d15`,
   `price_per_day`, `memo`, `created_at`, `updated_at`)
VALUES
  (1, 11, '2025-01-01', '9999-12-31', 0, 1430, 1430, 1430, 710, 720, 710, 720, 710, 720, 710, 710, 710, 710, 710, 710, 710, 'SOC料金表 35-000（税込）', NOW(), NOW()),  -- jal-guam-55th_anniversary
  (1, 16, '2025-01-01', '9999-12-31', 0, 1430, 1430, 1430, 710, 720, 710, 720, 710, 720, 220, 220, 220, 220, 220, 220, 220, 'SOC料金表 35-200（税込）', NOW(), NOW()),  -- eposcard
  (1, 25, '2025-01-01', '9999-12-31', 0, 1430, 1430, 1430, 710, 720, 710, 720, 710, 720, 330, 330, 330, 330, 330, 330, 330, 'SOC料金表 35-300（税込）', NOW(), NOW()),  -- premier（HIS地球旅市場）
  (1, 26, '2025-01-01', '9999-12-31', 0, 1430, 1430, 1430, 710, 720, 710, 720, 710, 720, 330, 330, 330, 330, 330, 330, 330, 'SOC料金表 35-300（税込）', NOW(), NOW());  -- his-hojin_sun（HIS法人）

COMMIT;

-- 確認用
-- SELECT a.id, a.name, a.code, a.logo_image, a.premier_flg, a.restriction_apply_flag, p.memo, p.d10, p.price_per_day
--   FROM agencies a LEFT JOIN agency_prices p ON p.agency_id = a.id AND p.deleted_at IS NULL WHERE a.id IN (7, 8, 11, 16, 22, 23, 24, 25, 26) ORDER BY a.id;
