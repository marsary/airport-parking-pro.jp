-- ★ 開発環境用の差分です。テスト・本番では流さないでください（2026/12/24 版の 20261217_*.sql に取り込み済み）
-- 代理店ロゴの差し替え（2026/12/21 デザイナー支給分）
-- 画像は public/uploads/agencies/{id}/ に配置済み。ロゴがない代理店（7 レクサス、16 エポス）は NULL にして代理店名を文字で表示する
-- ※レクサスの lexs.gif は 2×2 ピクセルの空画像のため使わない
UPDATE agencies SET logo_image = 'agencies/2/HANKYU2.gif' WHERE id = 2;
UPDATE agencies SET logo_image = 'agencies/3/JAFlogo.png' WHERE id = 3;
UPDATE agencies SET logo_image = 'agencies/4/JALPAKB.jpg' WHERE id = 4;
UPDATE agencies SET logo_image = 'agencies/5/saison.png' WHERE id = 5;
UPDATE agencies SET logo_image = 'agencies/6/eatori.png' WHERE id = 6;
UPDATE agencies SET logo_image = 'agencies/8/jmb.jpg' WHERE id = 8;
UPDATE agencies SET logo_image = 'agencies/9/ewel.png' WHERE id = 9;
UPDATE agencies SET logo_image = 'agencies/10/resol.png' WHERE id = 10;
UPDATE agencies SET logo_image = 'agencies/11/jal.png' WHERE id = 11;
UPDATE agencies SET logo_image = 'agencies/12/station_logo.gif' WHERE id = 12;
UPDATE agencies SET logo_image = 'agencies/13/amex.png' WHERE id = 13;
UPDATE agencies SET logo_image = 'agencies/14/jal.png' WHERE id = 14;
UPDATE agencies SET logo_image = 'agencies/15/station_logo.gif' WHERE id = 15;
UPDATE agencies SET logo_image = 'agencies/17/Peach_irregular_logo.png' WHERE id = 17;
UPDATE agencies SET logo_image = 'agencies/18/zipair.jpg' WHERE id = 18;
UPDATE agencies SET logo_image = 'agencies/19/springjapan.png' WHERE id = 19;
UPDATE agencies SET logo_image = 'agencies/20/clubt2022.jpg' WHERE id = 20;
UPDATE agencies SET logo_image = 'agencies/21/jtb-med2024.jpg' WHERE id = 21;
UPDATE agencies SET logo_image = 'agencies/22/sun_office.png' WHERE id = 22;
UPDATE agencies SET logo_image = 'agencies/23/sun_office.png' WHERE id = 23;
UPDATE agencies SET logo_image = 'agencies/24/his-naritapoint2026.png' WHERE id = 24;
UPDATE agencies SET logo_image = NULL WHERE id IN (7, 16);
