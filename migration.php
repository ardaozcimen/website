<?php
// Otomatik SQLite -> MySQL Veri Taşıma Scripti

header('Content-Type: text/html; charset=utf-8');
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>Konya Tüp Bebek Veri Taşıma (Migration) Sistemi</h2>";

// 1. MySQL Bağlantısını Yükle
if (!file_exists('db.php')) {
    die("<p style='color:red;'>Hata: db.php dosyası bulunamadı. Lütfen önce db.php dosyasını yükleyin.</p>");
}
require_once 'db.php'; // $db değişkenini sağlar (MySQL bağlantısı)

$sqlitePath = 'db/konyatupbebek.db';

// 2. Eğer SQLite dosyası yoksa, konyatupbebek.zip dosyasından çıkarmayı dene
if (!file_exists($sqlitePath)) {
    echo "<p>SQLite veritabanı bulunamadı, konyatupbebek.zip arşivinden çıkarılması deneniyor...</p>";
    
    $zipPath = 'konyatupbebek.zip';
    if (!file_exists($zipPath)) {
        // Alternatif olarak Archive.zip'i de deneyelim
        $zipPath = 'Archive.zip';
    }

    if (file_exists($zipPath)) {
        $zip = new ZipArchive;
        if ($zip->open($zipPath) === TRUE) {
            // db klasörünü oluştur
            if (!file_exists('db')) {
                mkdir('db', 0777, true);
            }
            
            // Sadece db/konyatupbebek.db dosyasını çıkar
            $extracted = false;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $filename = $zip->getNameIndex($i);
                if (strpos($filename, 'konyatupbebek.db') !== false) {
                    copy("zip://".$zipPath."#".$filename, $sqlitePath);
                    $extracted = true;
                    echo "<p style='color:green;'>Başarılı: Eski veritabanı dosyası ($filename) arşivden çıkarıldı.</p>";
                    break;
                }
            }
            $zip->close();
            
            if (!$extracted) {
                echo "<p style='color:red;'>Hata: Arşiv dosyasında konyatupbebek.db bulunamadı.</p>";
                echo "<h3>Arşiv İçeriğindeki Dosyaların Listesi ($zipPath):</h3><ul>";
                for ($j = 0; $j < $zip->numFiles; $j++) {
                    echo "<li>" . htmlspecialchars($zip->getNameIndex($j)) . "</li>";
                }
                echo "</ul>";
                die();
            }
        } else {
            die("<p style='color:red;'>Hata: Arşiv dosyası ($zipPath) açılamadı.</p>");
        }
    } else {
        die("<p style='color:red;'>Hata: Sunucuda konyatupbebek.db veya konyatupbebek.zip dosyası bulunamadı. Lütfen eski konyatupbebek.db dosyasını db/ klasörüne yükleyin.</p>");
    }
}

// 3. SQLite Bağlantısını Kur
try {
    $sqliteDb = new PDO('sqlite:' . $sqlitePath);
    $sqliteDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green;'>SQLite veritabanına bağlanıldı. Veri aktarımı başlıyor...</p>";
} catch (PDOException $e) {
    die("<p style='color:red;'>SQLite Bağlantı Hatası: " . $e->getMessage() . "</p>");
}

// 4. Verileri Taşıma Fonksiyonu
function migrateTable($sqliteDb, $mysqlDb, $tableName, $insertQuery, $fields) {
    try {
        // TRUNCATE kaldırıldı! Artık mevcut veriler silinmeyecek (Make.com'un ekledikleri korunacak)
        // Sadece SQLite'tan verileri çekip üzerine ekleyeceğiz (Append)
        
        $stmtSelect = $sqliteDb->query("SELECT * FROM `$tableName`");
        $rows = $stmtSelect->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($rows) > 0) {
            $stmtInsert = $mysqlDb->prepare($insertQuery);
            foreach ($rows as $row) {
                $params = [];
                foreach ($fields as $field) {
                    $params[] = isset($row[$field]) ? $row[$field] : null;
                }
                // Hata almamak için sessizce eklemeyi dene (aynı veriler varsa atla)
                try {
                    $stmtInsert->execute($params);
                } catch (PDOException $e) {
                    // Unique kısıtlaması (örn: aynı slug) varsa atla
                    continue;
                }
            }
            echo "<p style='color:green;'>✓ <b>$tableName</b> tablosu aktarıldı (Eski veriler eklendi).</p>";
        } else {
            echo "<p style='color:orange;'>! <b>$tableName</b> tablosunda aktarılacak kayıt bulunamadı.</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color:red;'>Hata ($tableName): " . $e->getMessage() . "</p>";
    }
}

// 5. Her Tabloyu Sırayla Aktar
// BLOGLAR
migrateTable(
    $sqliteDb, $db, 'blogs',
    "INSERT IGNORE INTO blogs (title, content, seo_title, seo_description, image_url, created_at, slug) VALUES (?, ?, ?, ?, ?, ?, ?)",
    ['title', 'content', 'seo_title', 'seo_description', 'image_url', 'created_at', 'slug']
);

// HASTA YORUMLARI
migrateTable(
    $sqliteDb, $db, 'testimonials',
    "INSERT IGNORE INTO testimonials (patient_name, message, image_url, created_at) VALUES (?, ?, ?, ?)",
    ['patient_name', 'message', 'image_url', 'created_at']
);

// SIKÇA SORULAN SORULAR
migrateTable(
    $sqliteDb, $db, 'faqs',
    "INSERT IGNORE INTO faqs (question, answer) VALUES (?, ?)",
    ['question', 'answer']
);

// İSTATİSTİKLER
migrateTable(
    $sqliteDb, $db, 'statistics',
    "INSERT IGNORE INTO statistics (title, count_value) VALUES (?, ?)",
    ['title', 'count_value']
);

// SAYFALAR (Eski özel düzenlemeleriniz varsa)
migrateTable(
    $sqliteDb, $db, 'pages',
    "INSERT IGNORE INTO pages (slug, title, content) VALUES (?, ?, ?)",
    ['slug', 'title', 'content']
);

echo "<h3 style='color:green;'>Aktarım Tamamlandı!</h3>";
echo "<p>Lütfen ana sayfanızı yenileyin. Verilerinizi başarıyla MySQL veritabanına taşıdık.</p>";
echo "<p style='color:gray; font-size:12px;'>Güvenliğiniz için işlem bittikten sonra bu migration.php dosyasını FTP/Plesk üzerinden siliniz.</p>";
