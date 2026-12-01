<?php 
require_once 'db.php';
require_once 'includes/seo.php';

// Tarayıcıdan gelen 'sayfa' parametresini yakala (Örn: amh)
$get_slug = isset($_GET['sayfa']) ? $_GET['sayfa'] : '';

// Veritabanından bu slug'a ait veriyi çek
$stmt = $db->prepare("SELECT * FROM pages WHERE slug = ?");
$stmt->execute([$get_slug]);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if ($page) {
    // Eski adresler (detay.php?sayfa=..., /detay?sayfa=...) kalıcı olarak /detay/slug adresine gider
    $get_slug = $page['slug'];
    seo_redirect_to('detay/' . $get_slug);
    $canonical_path = 'detay/' . $get_slug;

    // Arama sonuçlarında kesilmeyen (≤60 karakter), "Konya" içeren başlıklar
    $seo_short_titles = [
        'tup-bebek' => 'Konya Tüp Bebek Tedavisi (IVF)',
        'asilama' => 'Konya Aşılama (IUI) Tedavisi',
        'embriyo-dondurma' => 'Embriyo Dondurma – Konya',
        'genetik-tup-bebek' => 'Genetik Tüp Bebek (PGT) – Konya',
        'mikro-enjeksiyon' => 'Mikroenjeksiyon (ICSI) – Konya',
        'rahim-dinlendirme' => 'Rahim Dinlendirme – Konya',
        'sperm-dondurma' => 'Sperm Dondurma – Konya',
        'yumurta-dondurma' => 'Yumurta Dondurma – Konya',
        'amh' => 'Düşük AMH ve Tüp Bebek – Konya',
        'vajinismus' => 'Vajinismus Tedavisi – Konya',
        'erken-menopoz' => 'Erken Menopoz ve Gebelik – Konya',
        'endometriozis' => 'Endometriozis ve Kısırlık – Konya',
        'aciklanamayan-kisirlik' => 'Açıklanamayan Kısırlık – Konya',
        'pcos' => 'Polikistik Over (PCOS) – Konya',
        'septum' => 'Rahim Septumu ve Gebelik – Konya',
        'cift-rahim' => 'Çift Rahim ve Gebelik – Konya',
        'tubal-faktor' => 'Tubal Faktör Kısırlık – Konya',
        'hormonal-bozukluklar' => 'Erkekte Hormonal Kısırlık – Konya',
        'azospermi' => 'Azospermi ve Mikro TESE – Konya',
        'klinefelter' => 'Klinefelter Sendromu – Konya',
        'sperm-dusuklugu' => 'Sperm Sayısı Düşüklüğü – Konya',
        'varikosel' => 'Varikosel Tedavisi – Konya',
    ];
    $seo_title = (isset($seo_short_titles[$get_slug]) ? $seo_short_titles[$get_slug] : $page['title'] . ' – Konya') . ' | Op. Dr. Necati Özçimen';
    $seo_desc = seo_trim($page['content'], 155);
    
    // SEO Optimizasyonu İçin Sayfaya Özel Görsel Eşleştirme
    $seo_alts = [
        'amh' => 'Yumurta Rezerv Düşüklüğü (AMH) Testi ve Tedavisi Konya',
        'vajinismus' => 'Konya Vajinismus Tedavisi ve Psikolojik Destek',
        'erken-menopoz' => 'Erken Menopoz Teşhisi ve Gebelik Tedavisi',
        'endometriozis' => 'Endometriozis Çikolata Kisti Tedavisi Konya',
        'aciklanamayan-kisirlik' => 'Açıklanamayan Kısırlık (İnfertilite) ve Tüp Bebek',
        'pcos' => 'Polikistik Over Sendromu (PCOS) Belirtileri ve Tedavisi',
        'septum' => 'Rahim İçi Perde (Septum) Ameliyatı ve Gebelik',
        'cift-rahim' => 'Çift Rahim Anomalisi ve Doğurganlık',
        'tubal-faktor' => 'Tüplerin Tıkalı Olması (Tubal Faktör) Tüp Bebek',
        'hormonal-bozukluklar' => 'Erkeklerde Hormonal Bozukluklar ve Kısırlık Tedavisi',
        'azospermi' => 'Azospermi Tedavisi, Mikro TESE ve Sperm Bulma',
        'klinefelter' => 'Klinefelter Sendromu ve Tüp Bebek ile Gebelik',
        'sperm-dusuklugu' => 'Sperm Sayısı Düşüklüğü (Oligospermi) Tedavisi',
        'varikosel' => 'Varikosel Ameliyatı ve Erkek Kısırlığı',
        'asilama' => 'Aşılama (İnseminasyon) Tedavisi Süreci Konya',
        'embriyo-dondurma' => 'Embriyo Dondurma ve Saklama İşlemi',
        'genetik-tup-bebek' => 'NGS Kapsamlı Kromozom Taraması ve Genetik Tüp Bebek',
        'mikro-enjeksiyon' => 'Mikro Enjeksiyon (ICSI) Yöntemi ile Tüp Bebek',
        'rahim-dinlendirme' => 'Rahim Dinlendirme Yöntemi ile Başarılı Gebelik',
        'sperm-dondurma' => 'Sperm Dondurma İşlemi ve Saklama Koşulları',
        'tup-bebek' => 'Konya Tüp Bebek Tedavisi Süreçleri - Op. Dr. Necati Özçimen',
        'yumurta-dondurma' => 'Yumurta Dondurma (Oosit Kriyoprezervasyonu) İşlemi'
    ];
    
    $local_img_path = 'uploads/tedaviler/' . $get_slug . '.webp';
    if (file_exists($local_img_path)) {
        $current_img = BASE_URL . $local_img_path;
    } else {
        $current_img = 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=800'; // Fallback
    }
    
    $current_alt = isset($seo_alts[$get_slug]) ? $seo_alts[$get_slug] : htmlspecialchars($page['title']) . ' - Konya Tüp Bebek';
    if (file_exists($local_img_path)) {
        $og_image = seo_url($local_img_path);
    }

    // Ek bilgilendirici içerik (Kısaca, bölümler, SSS) - includes/tedavi-ek.php
    $tedavi_ek_tum = include __DIR__ . '/includes/tedavi-ek.php';
    $ek = isset($tedavi_ek_tum[$get_slug]) ? $tedavi_ek_tum[$get_slug] : null;
    if ($ek && !empty($ek['kisaca'])) {
        $seo_desc = seo_trim($ek['kisaca'], 155);
    }

    // Sayfaya özel şema: MedicalWebPage + breadcrumb (klinik/doktor düğümleri header.php'de)
    $treatment_slugs = ['tup-bebek', 'asilama', 'embriyo-dondurma', 'genetik-tup-bebek', 'mikro-enjeksiyon', 'rahim-dinlendirme', 'sperm-dondurma', 'yumurta-dondurma'];
    $is_treatment = in_array($get_slug, $treatment_slugs, true);
    $page_schema = [
        [
            '@type' => 'MedicalWebPage',
            '@id' => seo_url($canonical_path) . '#sayfa',
            'url' => seo_url($canonical_path),
            'name' => $page['title'],
            'description' => $seo_desc,
            'inLanguage' => 'tr-TR',
            'image' => isset($og_image) ? $og_image : seo_url('uploads/dr_necati_ozcimen_tup_bebek.webp'),
            'about' => ['@type' => $is_treatment ? 'MedicalProcedure' : 'MedicalCondition', 'name' => $page['title']],
            'author' => ['@id' => SITE_URL . '/#doktor'],
            'publisher' => ['@id' => SITE_URL . '/#klinik'],
            'isPartOf' => ['@id' => SITE_URL . '/#website'],
        ],
        seo_breadcrumb([
            ['Anasayfa', ''],
            [$page['title'], $canonical_path],
        ]),
    ];
    $page_schema[0]['dateModified'] = date('c', filemtime(__DIR__ . '/includes/tedavi-ek.php'));
    if ($ek && !empty($ek['sss'])) {
        $faq_nodes = [];
        foreach ($ek['sss'] as $qa) {
            $faq_nodes[] = [
                '@type' => 'Question',
                'name' => $qa[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
            ];
        }
        $page_schema[] = [
            '@type' => 'FAQPage',
            '@id' => seo_url($canonical_path) . '#sss',
            'mainEntity' => $faq_nodes,
        ];
    }
}

// Veritabanında böyle bir sayfa yoksa gerçek 404 döndür (başlık basılmadan önce; aksi halde "soft 404" olur)
if (!$page) {
    include '404.php';
    exit;
}

include 'includes/header.php'; 
include 'includes/sidebar.php'; 

{
    // Sayfa bulunduysa içeriği ekrana bas
?>

<div class="page-banner">
    <div class="container">
        <h1><?php echo htmlspecialchars($page['title']); ?></h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li><?php echo htmlspecialchars($page['title']); ?></li>
        </ul>
    </div>
</div>

<section class="section-padding bg-white">
    <div class="container single-page-content">
        <div class="content-box">
            <h2><?php echo htmlspecialchars($page['title']); ?> </h2>
            <?php if (!empty($ek['kisaca'])): ?>
            <div class="kisaca-kutu" style="background:#f3f8fb;border-left:4px solid #1a6fa3;padding:16px 20px;border-radius:8px;margin:0 0 20px;">
                <p style="margin:0;"><strong>Kısaca:</strong> <?= htmlspecialchars($ek['kisaca']) ?></p>
            </div>
            <?php endif; ?>
            <img src="<?php echo $current_img; ?>" fetchpriority="high" alt="<?php echo $current_alt; ?>" title="<?php echo $current_alt; ?>" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <p class="lead-text"><?php echo nl2br(htmlspecialchars($page['content'])); ?></p>

            <?php if ($ek): ?>
            <div class="tedavi-ek">
                <?php foreach ($ek['bolumler'] as $b): ?>
                <h2><?= htmlspecialchars($b[0]) ?></h2>
                <?= $b[1] ?>
                <?php endforeach; ?>

                <?php if (!empty($ek['sss'])): ?>
                <h2>Sık Sorulan Sorular</h2>
                <?php foreach ($ek['sss'] as $qa): ?>
                <h3><?= htmlspecialchars($qa[0]) ?></h3>
                <p><?= htmlspecialchars($qa[1]) ?></p>
                <?php endforeach; ?>
                <?php endif; ?>

                <?php
                $ilgili_adlar = [];
                foreach ($db->query("SELECT slug, MIN(title) AS title FROM pages GROUP BY slug") as $r) {
                    $ilgili_adlar[$r['slug']] = $r['title'];
                }
                if (!empty($ek['ilgili'])): ?>
                <h2>İlgili Sayfalar</h2>
                <ul class="ilgili-sayfalar">
                    <?php foreach ($ek['ilgili'] as $s): if (!isset($ilgili_adlar[$s])) continue; ?>
                    <li><a href="<?= BASE_URL ?>detay/<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($ilgili_adlar[$s]) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= BASE_URL ?>tup-bebek-fiyatlari">Konya Tüp Bebek Fiyatları ve SGK Desteği</a></li>
                    <li><a href="<?= BASE_URL ?>kisirlik-tedavisi">Konya Kısırlık (İnfertilite) Tedavisi</a></li>
                </ul>
                <?php endif; ?>

                <p style="font-size:14px;color:#666;margin-top:20px;"><em>Bu sayfa genel bilgilendirme amaçlıdır; tanı ve tedavi için hekiminize başvurun. Son güncelleme: <?= date('d.m.Y', filemtime(__DIR__ . '/includes/tedavi-ek.php')) ?></em></p>
            </div>
            <?php endif; ?>
            
            
            <div class="appointment-callout">
                <h3>Detaylı Bilgi ve Randevu</h3>
                <p>Op. Dr. Necati Özçimen ile iletişime geçmek ve tedavi süreçleri hakkında randevu almak için hemen formumuzu doldurabilirsiniz.</p>
                <a href="tel:+903323235151" onclick="if(!/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)){ window.open('https://api.whatsapp.com/send?phone=905063701222', '_blank'); return false; }" class="btn-primary">İletişime Geçin</a>
            </div>
        </div>
    </div>
</section>

<?php 
}
include 'includes/footer.php'; 
?>