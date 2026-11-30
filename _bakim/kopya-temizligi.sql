-- =====================================================================
-- Kopya kayıt temizliği (konyatupbebek.com, 29.11.2026)
-- Çalıştırmadan önce mutlaka Plesk > Veritabanları > "Dökümü dışarı aktar"
-- ile yedek alın. phpMyAdmin > konyatup > SQL sekmesinde çalıştırılır.
--
-- Sitede GÖRÜNEN içerik değişmez: her adres için şu an gösterilen kayıt
-- (en küçük id / ilk eklenen) korunur, yalnızca görünmeyen kopyalar silinir.
-- =====================================================================

START TRANSACTION;

-- 1) Tedavi sayfaları: 22 sayfanın her biri 2 kez kayıtlı (pages tablosunda id yok)
CREATE TABLE pages_temiz LIKE pages;
INSERT INTO pages_temiz SELECT DISTINCT slug, title, content FROM pages;
-- genetik-tup-bebek için iki farklı sürüm var; sitede görünen "NGS/Genetik Tüp Bebek" kalır
DELETE FROM pages_temiz WHERE slug = 'genetik-tup-bebek' AND title <> 'NGS/Genetik Tüp Bebek';

-- 2) Sık sorulan sorular: aynı soru birden fazla kez kayıtlıysa ilki kalır
--    (MD5 ile gruplanır: uzun metinlerde max_sort_length / sort buffer sorunlarını önler)
DELETE f FROM faqs f
JOIN (SELECT MD5(question) h, MIN(id) AS keep_id FROM faqs GROUP BY MD5(question)) k
  ON k.h = MD5(f.question) AND f.id <> k.keep_id;

-- 3) Bloglar: aynı adrese (slug) sahip kayıtlardan yalnızca ilki görünür; diğerleri silinir
DELETE b FROM blogs b
JOIN (SELECT slug, MIN(id) AS keep_id FROM blogs GROUP BY slug) k
  ON k.slug = b.slug AND b.id <> k.keep_id;

-- 4) Hasta yorumları (sitede kullanılmıyor): birebir aynı olan kopyalar
DELETE t FROM testimonials t
JOIN (SELECT MD5(CONCAT(patient_name,'|',message)) h, MIN(id) AS keep_id FROM testimonials GROUP BY MD5(CONCAT(patient_name,'|',message))) k
  ON k.h = MD5(CONCAT(t.patient_name,'|',t.message)) AND t.id <> k.keep_id;

COMMIT;

-- 5) pages tablosunu temiz olanla değiştir (RENAME tek adımda yapılır)
RENAME TABLE pages TO pages_eski_kopyali, pages_temiz TO pages;
-- Site sorunsuz çalışıyorsa daha sonra: DROP TABLE pages_eski_kopyali;

-- CANLIDA ÇALIŞTIRILDI: 30.11.2026 09:35 (öncesinde yedek: konyatup_2026-11-30_09-33-29.sql.zip, Plesk ana dizin)
-- Sonuç: pages 44->22, faqs 178->144, blogs 177->143, testimonials 24->12. Eski tablo pages_eski_kopyali olarak duruyor.
