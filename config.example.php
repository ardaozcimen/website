<?php
/**
 * ÖRNEK AYAR DOSYASI
 *
 * Bu dosyayı "config.php" adıyla kopyalayın ve gerçek değerleri yazın.
 * config.php, .gitignore içinde olduğu için GitHub'a GÖNDERİLMEZ;
 * sadece sunucuda (db.php ile aynı klasörde) ve yerel yedekte durur.
 *
 * Şifreleri ve anahtarları ASLA bu örnek dosyaya ya da başka bir koda yazmayın.
 */

// Canlı MySQL veritabanı
define('DB_HOST', 'localhost');
define('DB_NAME', 'veritabani_adi');
define('DB_USER', 'veritabani_kullanicisi');
define('DB_PASS', 'BURAYA_VERITABANI_SIFRESI');

// İletişim formu ve şifre sıfırlama e-postaları (Gmail uygulama şifresi)
define('SMTP_USER', 'ornek@gmail.com');
define('SMTP_PASS', 'BURAYA_GMAIL_UYGULAMA_SIFRESI');

// Make.com otomasyonunun blog eklerken kullandığı anahtar (api/webhook.php)
define('WEBHOOK_API_KEY', 'BURAYA_UZUN_RASTGELE_BIR_ANAHTAR');

// admin/api.php için anahtar
define('ADMIN_API_KEY', 'BURAYA_BASKA_UZUN_RASTGELE_BIR_ANAHTAR');

// KVKK başvuru formundaki Google reCAPTCHA v3 gizli anahtarı (kvkk-basvuru-formu.php)
define('RECAPTCHA_SECRET_KEY', 'BURAYA_RECAPTCHA_GIZLI_ANAHTARI');
