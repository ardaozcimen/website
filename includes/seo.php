<?php
/**
 * Ortak SEO / GEO yardımcıları
 * - Tek bir alan adı (www) üzerinden canonical adresler
 * - Klinik + doktor + web sitesi için tek bir schema.org grafiği
 * - Sayfalara özel şema düğümleri ($page_schema) ve breadcrumb
 *
 * Not: Buradaki bilgiler hakkimizda.php ve iletisim sayfasındaki
 * gerçek bilgilerle aynı tutulmalıdır (adres, telefon, özgeçmiş).
 */

if (!defined('SITE_URL')) {
    define('SITE_URL', 'https://konyatupbebek.com');
}

/** Site içi göreli bir yolu tam (canonical) adrese çevirir. */
function seo_url($path = '')
{
    return SITE_URL . '/' . ltrim($path, '/');
}

/** Metni kelime sınırında keser (meta description için). */
function seo_trim($text, $max = 155)
{
    $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)));
    if (mb_strlen($text, 'UTF-8') <= $max) {
        return $text;
    }
    $cut = mb_substr($text, 0, $max - 1, 'UTF-8');
    $space = mb_strrpos($cut, ' ', 0, 'UTF-8');
    if ($space !== false && $space > $max * 0.6) {
        $cut = mb_substr($cut, 0, $space, 'UTF-8');
    }
    return rtrim($cut, " ,.;:-–") . '…';
}

/**
 * İstek, sayfanın canonical yolundan farklı bir adresle geldiyse
 * (ör. detay.php?sayfa=amh, /detay?sayfa=amh, blog-detay.php?id=4)
 * kalıcı (301) olarak canonical yola yönlendirir.
 */
function seo_redirect_to($canonical_path)
{
    if (php_sapi_name() === 'cli' || headers_sent()) {
        return;
    }
    $request_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $target = BASE_URL . ltrim($canonical_path, '/');
    if (rawurldecode($request_path) !== $target) {
        header('Location: ' . $target, true, 301);
        exit;
    }
}

/** Klinik, doktor ve web sitesi düğümleri (her sayfada aynı). */
function seo_site_graph()
{
    $doctor_id = SITE_URL . '/#doktor';
    $clinic_id = SITE_URL . '/#klinik';
    $site_id   = SITE_URL . '/#website';

    $same_as = [
        'https://www.facebook.com/OpDrNecatiOzcimen/',
        'https://www.instagram.com/necatiozcimendr/',
        'https://www.youtube.com/@op.dr.necatiozcimen8399',
    ];
    // Doktorun diğer sitelerdeki profilleri (varlık eşleştirmesi / GEO)
    $doctor_same_as = array_merge($same_as, [
        'https://www.doktortakvimi.com/profil/necati-ozcimen',
        'https://www.doktorsitesi.com/op-dr-necati-ozcimen/kadin-hastaliklari-ve-dogum/konya',
        'https://novafertil.com/op-dr-necati-ozcimen/',
        'https://www.google.com/maps?cid=13151980318173990660',
    ]);

    return [
        [
            '@type' => 'MedicalClinic',
            '@id' => $clinic_id,
            'name' => 'Konya Novafertil Tüp Bebek Merkezi',
            'alternateName' => ['Op. Dr. Necati Özçimen Tüp Bebek', 'Novafertil Konya'],
            'url' => seo_url(),
            'logo' => seo_url('uploads/dr_necati_ozcimen_tup_bebek.webp'),
            'image' => seo_url('uploads/necati_ozcimen_header_photo_tup_bebek_konya2.webp'),
            'telephone' => '+90-332-323-51-51',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Ateşbaz-ı Veli Mah. Yeni Meram Cad. No:75',
                'addressLocality' => 'Meram',
                'addressRegion' => 'Konya',
                'addressCountry' => 'TR',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 37.8628455,
                'longitude' => 32.4493335,
            ],
            'hasMap' => 'https://www.google.com/maps?cid=13151980318173990660', // index.php'deki Google Maps linkindeki kimlikten
            // Saatler Novafertil Konya'nın Google İşletme Profili ile aynı tutulur
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '08:00',
                    'closes' => '17:00',
                ],
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Saturday'],
                    'opens' => '08:00',
                    'closes' => '16:00',
                ],
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Konya'],
                ['@type' => 'AdministrativeArea', 'name' => 'İç Anadolu Bölgesi'],
            ],
            'medicalSpecialty' => ['Gynecologic', 'Obstetric'],
            'availableService' => seo_services(),
            'employee' => ['@id' => $doctor_id],
            'sameAs' => $same_as,
        ],
        [
            '@type' => 'Person',
            '@id' => $doctor_id,
            'name' => 'Necati Özçimen',
            'honorificPrefix' => 'Op. Dr.',
            'jobTitle' => 'Kadın Hastalıkları ve Doğum Uzmanı, Tüp Bebek (IVF) Hekimi',
            'url' => seo_url('hakkimizda'),
            'image' => seo_url('uploads/dr_necati_ozcimen_tup_bebek.webp'),
            'worksFor' => ['@id' => $clinic_id],
            'alumniOf' => [
                ['@type' => 'CollegeOrUniversity', 'name' => 'İstanbul Üniversitesi Çapa Tıp Fakültesi'],
                ['@type' => 'Hospital', 'name' => 'Ankara Dr. Zekai Tahir Burak Kadın Sağlığı Eğitim ve Araştırma Hastanesi'],
            ],
            'knowsAbout' => [
                'Tüp bebek (IVF)', 'Mikroenjeksiyon (ICSI)', 'Aşılama (IUI)', 'Embriyo dondurma',
                'Genetik tanılı tüp bebek (PGT)', 'İnfertilite', 'Histeroskopi', 'Riskli gebelik takibi',
                'Kısırlık tedavisi', 'Yumurta dondurma', 'Endometriozis', 'Polikistik over sendromu',
            ],
            'hasCredential' => [
                ['@type' => 'EducationalOccupationalCredential', 'credentialCategory' => 'Tıp Doktoru', 'recognizedBy' => ['@type' => 'CollegeOrUniversity', 'name' => 'İstanbul Üniversitesi Çapa Tıp Fakültesi']],
                ['@type' => 'EducationalOccupationalCredential', 'credentialCategory' => 'Kadın Hastalıkları ve Doğum Uzmanlığı', 'recognizedBy' => ['@type' => 'Hospital', 'name' => 'Ankara Dr. Zekai Tahir Burak Kadın Sağlığı Eğitim ve Araştırma Hastanesi']],
            ],
            'workLocation' => ['@id' => $clinic_id],
            'sameAs' => $doctor_same_as,
        ],
        [
            '@type' => 'WebSite',
            '@id' => $site_id,
            'url' => seo_url(),
            'name' => 'Op. Dr. Necati Özçimen – Konya Tüp Bebek',
            'inLanguage' => 'tr-TR',
            'publisher' => ['@id' => $clinic_id],
            'about' => ['@id' => $doctor_id],
        ],
    ];
}

/** Klinikte sunulan tedaviler (tedavi sayfalarına bağlı). */
function seo_services()
{
    $list = [
        'tup-bebek' => 'Tüp Bebek (IVF) Tedavisi',
        'mikro-enjeksiyon' => 'Mikroenjeksiyon (ICSI)',
        'asilama' => 'Aşılama (İnseminasyon, IUI)',
        'embriyo-dondurma' => 'Embriyo Dondurma',
        'genetik-tup-bebek' => 'Genetik Tanılı Tüp Bebek (PGT / NGS)',
        'rahim-dinlendirme' => 'Rahim Dinlendirme (Dondurulmuş Embriyo Transferi)',
        'yumurta-dondurma' => 'Yumurta Dondurma',
        'sperm-dondurma' => 'Sperm Dondurma',
    ];
    $out = [];
    foreach ($list as $slug => $name) {
        $out[] = ['@type' => 'MedicalProcedure', 'name' => $name, 'url' => seo_url('detay/' . $slug)];
    }
    return $out;
}

/** [[ad, yol], ...] listesinden BreadcrumbList düğümü üretir. */
function seo_breadcrumb(array $items)
{
    $list = [];
    foreach ($items as $i => $item) {
        $list[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $item[0],
            'item' => seo_url($item[1]),
        ];
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

/** Şema düğümlerini tek bir JSON-LD bloğu olarak yazar. */
function seo_jsonld(array $nodes)
{
    $json = json_encode(
        ['@context' => 'https://schema.org', '@graph' => array_values($nodes)],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_PRETTY_PRINT
    );
    echo "<script type=\"application/ld+json\">\n" . $json . "\n</script>\n";
}

/**
 * IndexNow: yeni/değişen adresleri Bing ve IndexNow destekleyen arama motorlarına bildirir.
 * (ChatGPT araması ve Copilot Bing dizinini kullanır.) Anahtar gizli değildir;
 * doğrulama için kökteki b4e6a31d82371b38637a83e9907fc098.txt dosyasında herkese açık durur.
 */
if (!defined('INDEXNOW_KEY')) {
    define('INDEXNOW_KEY', 'b4e6a31d82371b38637a83e9907fc098');
}

function seo_indexnow(array $paths)
{
    if (empty($paths) || !function_exists('curl_init')) {
        return false;
    }
    $payload = json_encode([
        'host' => 'konyatupbebek.com',
        'key' => INDEXNOW_KEY,
        'keyLocation' => seo_url(INDEXNOW_KEY . '.txt'),
        'urlList' => array_values(array_map('seo_url', $paths)),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $ch = curl_init('https://api.indexnow.org/indexnow');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json; charset=utf-8'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 5,
    ]);
    curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $code >= 200 && $code < 300;
}

/** Birleştirilmiş (yönlendirilen) blog yazılarının listesi: kaynak slug => hedef */
function seo_blog_birlesik()
{
    static $map = null;
    if ($map === null) {
        $f = __DIR__ . '/blog-birlestirme.php';
        $map = file_exists($f) ? (include $f) : [];
    }
    return $map;
}

/** SQL için "slug NOT IN (...)" koşulu (değerler sabit dosyadan gelir, yine de tırnaklanır) */
function seo_blog_gizli_sql($kolon = 'b.slug')
{
    $map = seo_blog_birlesik();
    if (empty($map)) {
        return '1=1';
    }
    $q = array_map(function ($s) { return "'" . str_replace("'", "''", $s) . "'"; }, array_keys($map));
    return $kolon . ' NOT IN (' . implode(',', $q) . ')';
}

