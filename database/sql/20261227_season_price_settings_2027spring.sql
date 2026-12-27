-- =====================================================================
-- 一般のシーズン料金（season_price_settings）の追加（2026/12/27 クライアントの要望）
--   開発・テスト・本番 共通。何回流しても同じ結果になります（同じ日付があれば金額を上書き）
--
--   ・2027/3/19（金）・3/20（土）入庫分      … 1,100円（税込）
--   ・2027/4/27（火）〜 5/3（月）入庫分      … 1,650円（税込）
--
--   season_price は税抜で持つ（消費税＝10%切り捨て）
--     1,000円 → 税込 1,100円 ／ 1,500円 → 税込 1,650円
--   SOCへは、1,000円は商品 470（繁忙期）、1,500円は商品 496（繁忙期1,650円）で送られます
--
--   ※ 管理画面の「シーズン料金設定」から登録しても同じです
-- =====================================================================

START TRANSACTION;

INSERT INTO `season_price_settings` (`office_id`, `target_date`, `season_price`, `created_at`, `updated_at`)
VALUES
  (1, '2027-03-19', 1000, NOW(), NOW()),
  (1, '2027-03-20', 1000, NOW(), NOW()),
  (1, '2027-04-27', 1500, NOW(), NOW()),
  (1, '2027-04-28', 1500, NOW(), NOW()),
  (1, '2027-04-29', 1500, NOW(), NOW()),
  (1, '2027-04-30', 1500, NOW(), NOW()),
  (1, '2027-05-01', 1500, NOW(), NOW()),
  (1, '2027-05-02', 1500, NOW(), NOW()),
  (1, '2027-05-03', 1500, NOW(), NOW())
ON DUPLICATE KEY UPDATE `season_price` = VALUES(`season_price`), `updated_at` = NOW();

COMMIT;

-- 確認用
-- SELECT target_date, season_price, FLOOR(season_price * 1.1) AS 税込 FROM season_price_settings
--  WHERE office_id = 1 AND deleted_at IS NULL AND target_date BETWEEN '2027-03-01' AND '2027-05-31' ORDER BY target_date;
