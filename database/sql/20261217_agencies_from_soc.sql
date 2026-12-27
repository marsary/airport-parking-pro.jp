-- =====================================================================
-- 代理店マスタの入れ替え（SOCの代理店マスタから作成。IDは通番）
-- 作成元：代理店マスタ.csv（SOC agency_tbl）／代理店金額マスタ.csv／public.agency_office_tbl.csv
--
-- 前提：database/sql/20261217_agency_reserve_form.sql（agencies・deals への列追加）を実行済みであること
--
-- 2026/12/24 版（テスト・本番用）：開発環境で流した差分（ロゴ・マイレージ・JMB・ID 11 の名前・税込フラグ）をすべて取り込み済み
--   テスト・本番では 20261222_agency_logos.sql／20261222_agency_mileage_roman.sql は流さなくてよい
--
-- 2026/12/24 午後 変更：JMBお得意様番号・ローマ字の入力欄は ID 8（JALマイレージ）だけに表示
--   ID 14（日本航空株式会社）はマイレージ入力なし
--   ID 9（WELBOX）は WELBOX会員番号の入力欄を非表示（mileage_flg = 0。設定は残してあるので、表示するときは 1 にするだけ）
--   ID 24（HIS）は満車設定を適用しない（restriction_apply_flag = 0）。ほかの代理店は適用
--
-- 2026/12/27 変更（クライアントの指摘）
--   ID 8（JALマイレージ）のロゴを非表示（logo_image = NULL）
--   ID 22・23 の名前を空に（ヘッダーには名前を出さない）
--   ID 24 の名前を「HIS！旅トク空港クーポン」に変更
--   ID 7 の名前を「レクサスカード会員様専用予約ページ」に変更（「さま」→「様」）
--   ID 25（HIS地球旅市場）・ID 26（HIS法人）を追加。どちらもプレミア扱い・満車設定を適用しない・料金表 35-300
--   ID 16（エポスカード）の料金表を 38-200 → 35-200 に変更（元請けの指摘。料金は 20261217_agency_prices_from_soc.sql）
--
-- 内容
--   ・ID 1 は一般の予約（/form・/reserves）が使う代理店のため、削除せず「サンパーキング公式HP（WEB割）」に更新
--     （SOC用代理店ID 6033／500。SOC連携でこれまで固定で送っていた値と同じ）
--   ・ID 1 以外の代理店（今はテスト用データのみ）と、その代理店料金（agency_prices）を削除
--     ※ ID 1 の代理店料金は残す（一般・会員の予約の延長料金や、管理画面での料金の再計算に使うため）
--     ※ 予約データ（deals）が ID 1 以外の代理店を参照していた場合、その予約の代理店は空（NULL）になります
--   ・SOCの代理店 25件を ID 2〜26 で登録（ID 2〜24 はSOCの代理店IDの昇順、ID 25・26 は 2026/12/27 追加）
--   ・代理店コード（予約フォームURLの corp=）は、SOCのログイン名（agency_name）
--   ・満車適用フラグは全件「適用（1）」。満車の制約を外す代理店は、代理店マスタで「適用なし」に変更
-- =====================================================================

START TRANSACTION;

-- 1. 代理店料金（ID 1 以外。テスト用データ）を削除
DELETE FROM `agency_prices` WHERE `agency_id` <> 1;

-- 2. ID 1 以外の代理店を削除
DELETE FROM `agencies` WHERE `id` <> 1;

-- 3. ID 1：一般の予約用（予約フォームは使わない）
UPDATE `agencies` SET
  `office_id` = 1, `name` = 'サンパーキング公式HP（WEB割）', `code` = NULL, `zip` = NULL, `address1` = NULL, `address2` = NULL, `tel` = NULL,
  `keyword` = 'SOC代理店ID:6033-500', `branch` = NULL, `title_set` = NULL, `logo_image` = NULL, `campaign_image` = NULL, `margin_rate` = 0,
  `reserve_form_flg` = 0, `premier_flg` = 0, `reception_name` = NULL, `mileage_flg` = 0, `mileage_name` = NULL, `mileage_memo_prefix` = NULL, `mileage_maxlen` = NULL,
  `mileage_roman_flg` = 0, `mileage_note` = NULL, `mileage_digits` = NULL, `price_tax_included_flg` = 1,
  `soc_ag_id1` = 6033, `soc_ag_id2` = 500, `restriction_apply_flag` = 1, `deleted_at` = NULL, `updated_at` = NOW()
WHERE `id` = 1;

-- 4. SOCの代理店（ID 2〜26）
INSERT INTO `agencies`
  (`id`, `office_id`, `name`, `code`, `keyword`, `title_set`, `logo_image`, `margin_rate`, `memo`,
   `restriction_apply_flag`, `monthly_fixed_cost_flag`, `incentive_flag`,
   `reserve_form_flg`, `premier_flg`, `mileage_flg`, `mileage_name`, `mileage_memo_prefix`, `mileage_maxlen`, `soc_ag_id1`, `soc_ag_id2`,
   `mileage_roman_flg`, `mileage_note`, `mileage_digits`, `price_tax_included_flg`,
   `created_at`, `updated_at`)
VALUES
  (2, 1, '阪急交通社 旅雑貨', 'hankyu', 'SOC代理店ID:36 1015-200', '阪急交通社 旅雑貨', 'agencies/2/HANKYU2.gif', 10, 'SOCの割引率：30%（シーズン30%）、料金表：30-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 1015, 200, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 36
  (3, 1, 'JAF会員様限定優待料金ページ', 'jaf', 'SOC代理店ID:43 6274-001', 'JAF会員様優待料金ページ', 'agencies/3/JAFlogo.png', 0, 'SOCの入庫可能期間：2022/4/1〜 ／ SOCの割引率：30%（シーズン30%）、料金表：30-300', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 6274, 1, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 43
  (4, 1, 'JALPAK', 'jalpak', 'SOC代理店ID:44 6045-000', 'JALPAK', 'agencies/4/JALPAKB.jpg', 15, 'SOCの割引率：30%（シーズン30%）、料金表：30-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 6045, 0, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 44
  (5, 1, 'セゾンカード ㈱クレディセゾン', 'saison', 'SOC代理店ID:197 7000-001', 'セゾンカード ㈱クレディセゾン', 'agencies/5/saison.png', 0, 'SOCの割引率：30%（シーズン30%）、料金表：35-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 7000, 1, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 197
  (6, 1, 'エアトリ専用  予約ページ', 'airtrip', 'SOC代理店ID:200 6009-000', 'エアトリ', 'agencies/6/eatori.png', 10, 'SOCの割引率：30%（シーズン30%）、料金表：30-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 6009, 0, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 200
  (7, 1, 'レクサスカード会員様専用予約ページ', 'lexs', 'SOC代理店ID:455 6070-000', 'レクサスカード会員様専用予約ページ', NULL, 10, 'SOCの割引率：20%（シーズン20%）、料金表：35-200', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 6070, 0, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 455
  (8, 1, 'JALマイレージ', 'jmb', 'SOC代理店ID:669 1040-005', 'JALマイレージ', NULL, 10, 'SOCの割引率：30%（シーズン30%）、料金表：30-000', 1, 0, 0, 1, 0, 1, 'JMBお得意様番号（7桁または9桁の半角数字）', 'JMB', 9, 1040, 5, 1, 'オンライン予約ボーナスマイルをご希望の場合は、JMBお得意様番号とローマ字表記のお名前を必ずご入力ください。', '7,9', 1, NOW(), NOW()),  -- SOC agency_id 669
  (9, 1, 'WELBOX会員様専用フォーム', 'ewel', 'SOC代理店ID:778 4080-000', 'WELBOX会員様専用フォーム', 'agencies/9/ewel.png', 2, 'SOCの割引率：20%（シーズン20%）、料金表：35-300', 1, 0, 0, 1, 0, 0, 'WELBOX会員番号', 'WELBOX', NULL, 4080, 0, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 778
  (10, 1, 'リソルライフサポート倶楽部', 'resol', 'SOC代理店ID:815 4019-000', 'リソルライフサポート倶楽部', 'agencies/10/resol.png', 0, 'SOCの割引率：38%（シーズン38%）、料金表：35-200', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 4019, 0, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 815
  (11, 1, 'JALエンジョイ グアムキャンペーン35%割引', 'jal-guam-55th_anniversary', 'SOC代理店ID:821 1040-055', 'jal-enjoy_campaign', 'agencies/11/jal.png', 0, 'SOCの割引率：35%（シーズン35%）、料金表：35-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 1040, 55, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 821
  (12, 1, 'ベネフィット・ワン会員様専用ページ', 'benefit', 'SOC代理店ID:849 4030-000', 'ベネフィットワン', 'agencies/12/station_logo.gif', 0, 'SOCの割引率：20%（シーズン20%）、料金表：38-200', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 4030, 0, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 849
  (13, 1, 'AMEX会員様専用予約ページ', 'amexCP', 'SOC代理店ID:871 7626-003', 'AMEX会員様専用予約ページ', 'agencies/13/amex.png', 10, 'SOCの割引率：20%（シーズン20%）、料金表：35-200', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 7626, 3, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 871
  (14, 1, '日本航空株式会社', 'jal12', 'SOC代理店ID:881 1040-003', '日本航空株式会社', 'agencies/14/jal.png', 10, 'SOCのマイレージ注意文：オンライン予約ボーナスマイルご希望の場合は、JMBお得意様番号を必ずご入力ください。 ／ SOCの割引率：30%（シーズン30%）、料金表：30-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 1040, 3, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 881
  (15, 1, 'ベネフィット・ワン会員様専用キャンペーンページ', 'benefit_cp', 'SOC代理店ID:902 4030-001', 'ベネフィット・ワン会員様専用キャンペーンページ', 'agencies/15/station_logo.gif', 0, 'SOCの割引率：20%（シーズン20%）、料金表：38-200', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 4030, 1, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 902
  (16, 1, 'エポスカード会員専用予約ページ', 'eposcard', 'SOC代理店ID:1062 6043-000', 'エポスカード会員専用予約ページ', NULL, 0, 'SOCの割引率：20%（シーズン20%）、料金表：35-200（2026/12/27 元請けの指摘で 38-200 から変更）', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 6043, 0, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1062
  (17, 1, '【Peachご搭乗のお客様限定おトクサイト】', 'peach', 'SOC代理店ID:1066 6056-000', '【Peachご搭乗のお客様限定おトクサイト】', 'agencies/17/Peach_irregular_logo.png', 0, 'SOCの割引率：35%（シーズン35%）、料金表：30-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 6056, 0, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1066
  (18, 1, '【ZIPAIRご搭乗のお客様限定おトクサイト】', 'zipair', 'SOC代理店ID:1067 9005-720', '【ZIPAIRご搭乗のお客様限定おトクサイト】', 'agencies/18/zipair.jpg', 0, 'SOCの割引率：35%（シーズン35%）、料金表：30-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 9005, 720, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1067
  (19, 1, 'スプリング・ジャパンのお客様限定！通常料金から30%OFF！', 'springjapan', 'SOC代理店ID:1073 9005-730', 'SPRING JAPAN', 'agencies/19/springjapan.png', 0, 'SOCの割引率：35%（シーズン35%）、料金表：30-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 9005, 730, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1073
  (20, 1, 'クラブツーリズム旅じょうず', 'club-t2022', 'SOC代理店ID:1074 1000-720', 'クラブツーリズム', 'agencies/20/clubt2022.jpg', 10, 'SOCの割引率：30%（シーズン30%）、料金表：35-200', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 1000, 720, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1074
  (21, 1, 'JTBエスコート商品販売事業部(首都圏)', 'jtb-med2024', 'SOC代理店ID:1075 1045-845', 'JTBエスコート商品販売事業部(首都圏)', 'agencies/21/jtb-med2024.jpg', 0, 'SOCの割引率：35%（シーズン35%）、料金表：35-000', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 1045, 845, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1075
  (22, 1, '', 'sun_lp202507', 'SOC代理店ID:1082 6033-802', 'サンパーキング成田店', 'agencies/22/sun_office.png', 0, 'SOCの割引率：20%（シーズン20%）、料金表：30-300', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 6033, 802, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1082
  (23, 1, '', 'sun_line202507', 'SOC代理店ID:1083 6033-803', 'サンパーキング成田店', 'agencies/23/sun_office.png', 0, 'SOCの割引率：20%（シーズン20%）、料金表：30-300', 1, 0, 0, 1, 0, 0, NULL, NULL, NULL, 6033, 803, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1083
  (24, 1, 'HIS！旅トク空港クーポン', 'his-naritapoint2026', 'SOC代理店ID:1084 1008-663', 'HIS！旅トク空港クーポン', 'agencies/24/his-naritapoint2026.png', 0, 'SOCの割引率：0%（シーズン0%）、料金表：35-300', 0, 0, 0, 1, 1, 0, NULL, NULL, NULL, 1008, 663, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 1084
  (25, 1, 'HIS地球旅市場', 'premier', 'SOC代理店ID:3 1008-013', 'HIS地球旅市場', 'agencies/25/his-naritapoint2026.png', 0, 'SOCの料金表：35-300', 0, 0, 0, 1, 1, 0, NULL, NULL, NULL, 1008, 13, 0, NULL, NULL, 1, NOW(), NOW()),  -- SOC agency_id 3（2026/12/27 追加）
  (26, 1, 'HIS法人', 'his-hojin_sun', 'SOC代理店ID:717 1008-058', 'HIS法人', 'agencies/26/his-naritapoint2026.png', 0, 'SOCの料金表：35-300', 0, 0, 0, 1, 1, 0, NULL, NULL, NULL, 1008, 58, 0, NULL, NULL, 1, NOW(), NOW());  -- SOC agency_id 717（2026/12/27 追加）

-- 5. 次に登録する代理店のIDを 27 から
ALTER TABLE `agencies` AUTO_INCREMENT = 27;

COMMIT;

-- 確認用
-- SELECT id, name, code, logo_image, soc_ag_id1, soc_ag_id2, premier_flg, mileage_flg, mileage_memo_prefix, mileage_roman_flg, price_tax_included_flg, reserve_form_flg FROM agencies ORDER BY id;
