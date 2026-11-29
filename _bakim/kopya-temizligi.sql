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
DELETE f FROM faqs f
JOIN (SELECT question, MIN(id) AS keep_id FROM faqs GROUP BY question) k
  ON k.question = f.question AND f.id <> k.keep_id;

-- 3) Bloglar: aynı adrese (slug) sahip kayıtlardan yalnızca ilki görünür; diğerleri silinir
DELETE b FROM blogs b
JOIN (SELECT slug, MIN(id) AS keep_id FROM blogs GROUP BY slug) k
  ON k.slug = b.slug AND b.id <> k.keep_id;

-- 4) Hasta yorumları (sitede kullanılmıyor): birebir aynı olan kopyalar
DELETE t FROM testimonials t
JOIN (SELECT patient_name, message, MIN(id) AS keep_id FROM testimonials GROUP BY patient_name, message) k
  ON k.patient_name = t.patient_name AND k.message = t.message AND t.id <> k.keep_id;

COMMIT;

-- 5) pages tablosunu temiz olanla değiştir (RENAME tek adımda yapılır)
RENAME TABLE pages TO pages_eski_kopyali, pages_temiz TO pages;
-- Site sorunsuz çalışıyorsa daha sonra: DROP TABLE pages_eski_kopyali;
