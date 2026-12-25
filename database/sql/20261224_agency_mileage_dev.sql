-- =====================================================================
-- ★ 開発環境用の差分（2026/12/24）
--   テスト・本番では流さないでください（20261217_agencies_from_soc.sql に取り込み済み）
--
-- マイレージ入力欄の表示先を変更
--   ・JMBお得意様番号・ローマ字表記のお名前の入力欄は ID 8（JALマイレージ、corp=jmb）だけに表示
--   ・ID 14（日本航空株式会社、corp=jal12）はマイレージ入力なし
--   ・ID 9（WELBOX、corp=ewel）は WELBOX会員番号の入力欄を非表示（クライアント確認まで。設定は残す）
-- 何回流しても同じ結果になります
-- =====================================================================

START TRANSACTION;

UPDATE `agencies`
   SET `mileage_flg` = 1,
       `mileage_name` = 'JMBお得意様番号（7桁または9桁の半角数字）',
       `mileage_memo_prefix` = 'JMB',
       `mileage_maxlen` = 9,
       `mileage_digits` = '7,9',
       `mileage_roman_flg` = 1,
       `mileage_note` = 'オンライン予約ボーナスマイルをご希望の場合は、JMBお得意様番号とローマ字表記のお名前を必ずご入力ください。',
       `updated_at` = NOW()
 WHERE `id` = 8;

UPDATE `agencies`
   SET `mileage_flg` = 0, `mileage_name` = NULL, `mileage_memo_prefix` = NULL, `mileage_maxlen` = NULL,
       `mileage_digits` = NULL, `mileage_roman_flg` = 0, `mileage_note` = NULL, `updated_at` = NOW()
 WHERE `id` = 14;

UPDATE `agencies` SET `mileage_flg` = 0, `updated_at` = NOW() WHERE `id` = 9;

COMMIT;

-- 確認用
-- SELECT id, name, code, mileage_flg, mileage_name, mileage_memo_prefix, mileage_digits, mileage_roman_flg FROM agencies WHERE mileage_flg = 1 OR id IN (8, 9, 14);
