<?php
/**
 * XML site haritası (/sitemap.xml -> sitemap.php, .htaccess)
 * - Tüm sayfalar canonical (www, uzantısız) adreslerle
 * - Tedavi sayfaları ve bloglar tekrarsız (aynı slug bir kez)
 * - lastmod gerçek tarihlerden: dosyanın değiştirilme tarihi / yazının yayın tarihi
 */
require_once 'db.php';
require_once 'includes/seo.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [];

function sitemap_add(array &$urls, $path, $lastmod = null)
{
    $urls[] = ['loc' => seo_url($path), 'lastmod' => $lastmod];
}

function file_date($file)
{
    return file_exists($file) ? date('Y-m-d', filemtime($file)) : null;
}

// Statik sayfalar (yol => dosya)
$static = [
    '' => 'index.php',
    'hakkimizda' => 'hakkimizda.php',
    'blog' => 'blog.php',
    'tup-bebek-tedavi-asamalari' => 'tup-bebek-tedavi-asamalari.php',
    'laboratuvarlarimiz' => 'laboratuvarlarimiz.php',
    'novafertile-gelirken' => 'novafertile-gelirken.php',
    'sss' => 'sss.php',
    'bebeklerimiz' => 'bebeklerimiz.php',
    'haberler' => 'haberler.php',
    'iletisim' => 'iletisim.php',
    'kisirlik-tedavisi' => 'kisirlik-tedavisi.php',
    'tup-bebek-fiyatlari' => 'tup-bebek-fiyatlari.php',
    'kvkk-ve-gizlilik-politikasi' => 'kvkk-ve-gizlilik-politikasi.php',
    'kisisel-verilerin-islenmesi-aydinlatma-metni' => 'kisisel-verilerin-islenmesi-aydinlatma-metni.php',
    'kvkk-basvuru-formu' => 'kvkk-basvuru-formu.php',
];

// Blog listesinin tarihi = en yeni yazının tarihi
$latest_blog = null;
try {
    $latest_blog = $db->query("SELECT MAX(created_at) FROM blogs")->fetchColumn();
} catch (Exception $e) {
}

foreach ($static as $path => $file) {
    $lastmod = file_date($file);
    if (($path === '' || $path === 'blog') && $latest_blog) {
        $lastmod = max($lastmod, date('Y-m-d', strtotime($latest_blog)));
    }
    sitemap_add($urls, $path, $lastmod);
}

// Tedavi / kısırlık nedeni sayfaları (tekrarsız)
try {
    $detay_date = file_date('detay.php');
    foreach ($db->query("SELECT DISTINCT slug FROM pages ORDER BY slug") as $row) {
        sitemap_add($urls, 'detay/' . $row['slug'], $detay_date);
    }
} catch (Exception $e) {
}

// Blog yazıları (her slug bir kez, yayın tarihiyle)
try {
    $stmt = $db->query("SELECT slug, MIN(created_at) AS created_at FROM blogs WHERE slug IS NOT NULL AND slug <> '' AND " . seo_blog_gizli_sql('slug') . " GROUP BY slug ORDER BY created_at DESC");
    foreach ($stmt as $row) {
        sitemap_add($urls, 'blog/' . $row['slug'], date('Y-m-d', strtotime($row['created_at'])));
    }
} catch (Exception $e) {
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
    if (!empty($u['lastmod'])) {
        echo "    <lastmod>" . $u['lastmod'] . "</lastmod>\n";
    }
    echo "  </url>\n";
}
echo '</urlset>';
