<?php 
require_once 'db.php';
require_once 'includes/seo.php';

// Tarayıcıdan gelen slug veya id'yi yakala (Örn: /blog/slug-adi veya blog-detay.php?id=4)
$blog_slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$blog_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Birleştirilen (tekrar eden) yazılar kalıcı olarak ana yazıya / ilgili sayfaya yönlenir
$birlesik = seo_blog_birlesik();
if ($blog_slug !== '' && isset($birlesik[$blog_slug]) && php_sapi_name() !== 'cli') {
    $hedef = $birlesik[$blog_slug];
    $hedef = ($hedef[0] === '/') ? ltrim($hedef, '/') : 'blog/' . $hedef;
    header('Location: ' . BASE_URL . $hedef, true, 301);
    exit;
}

if (!empty($blog_slug)) {
    $stmt = $db->prepare("SELECT * FROM blogs WHERE slug = ? ORDER BY id ASC LIMIT 1");
    $stmt->execute([$blog_slug]);
} else {
    $stmt = $db->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$blog_id]);
}
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    include '404.php';
    exit;
}

// Eski adresler (blog-detay.php?slug=..., ?id=...) kalıcı olarak /blog/slug adresine gider
$blog_slug = $blog['slug'];
seo_redirect_to('blog/' . $blog_slug);
$canonical_path = 'blog/' . $blog_slug;

// 🚀 Header.php dahil edilmeden önce SEO verileri
$seo_title = !empty($blog['seo_title']) ? $blog['seo_title'] : $blog['title'] . ' | Op. Dr. Necati Özçimen';
if (mb_strlen($seo_title, 'UTF-8') > 60) {
    $first = trim(explode('|', $seo_title)[0]);
    $seo_title = (mb_strlen($first . ' | Dr. Necati Özçimen', 'UTF-8') <= 60) ? $first . ' | Dr. Necati Özçimen' : $first;
}
$seo_desc = !empty($blog['seo_description']) ? $blog['seo_description'] : seo_trim($blog['content'], 155);
$og_type = 'article';
$blog_img_url = !empty($blog['image_url']) ? seo_url($blog['image_url']) : seo_url('uploads/dr_necati_ozcimen_tup_bebek.webp');
$og_image = $blog_img_url;

// Yazının konusuna göre ilgili tedavi/neden sayfaları (iç linkleme)
$related_map = [
    'tup-bebek' => ['tüp bebek', 'ivf'],
    'embriyo-dondurma' => ['embriyo dondurma', 'vitrifikasyon', 'dondurulmuş embriyo', 'donmuş embriyo', 'freeze-all'],
    'rahim-dinlendirme' => ['rahim dinlendirme', 'uterus dinlendirme', 'freeze-all'],
    'genetik-tup-bebek' => ['genetik', 'pgt', 'ngs', 'mozaik'],
    'mikro-enjeksiyon' => ['mikroenjeksiyon', 'icsi'],
    'asilama' => ['aşılama', 'iui', 'inseminasyon'],
    'amh' => ['amh', 'yumurta rezerv'],
    'pcos' => ['polikistik', 'pcos', 'pkos'],
    'endometriozis' => ['endometriozis', 'çikolata kisti'],
    'azospermi' => ['azospermi', 'tese'],
    'sperm-dusuklugu' => ['sperm'],
    'yumurta-dondurma' => ['yumurta dondurma'],
    'aciklanamayan-kisirlik' => ['açıklanamayan'],
    'erken-menopoz' => ['menopoz'],
    'tubal-faktor' => ['tüp tıkanıklığı', 'hsg', 'tubal'],
];
$related_names = [
    'tup-bebek' => 'Tüp Bebek Tedavisi', 'embriyo-dondurma' => 'Embriyo Dondurma', 'rahim-dinlendirme' => 'Rahim Dinlendirme',
    'genetik-tup-bebek' => 'Genetik Tüp Bebek (PGT)', 'mikro-enjeksiyon' => 'Mikroenjeksiyon (ICSI)', 'asilama' => 'Aşılama (IUI)',
    'amh' => 'Yumurta Rezervi Düşüklüğü (AMH)', 'pcos' => 'Polikistik Over (PCOS)', 'endometriozis' => 'Endometriozis',
    'azospermi' => 'Azospermi', 'sperm-dusuklugu' => 'Sperm Sayısı Düşüklüğü', 'yumurta-dondurma' => 'Yumurta Dondurma',
    'aciklanamayan-kisirlik' => 'Açıklanamayan Kısırlık', 'erken-menopoz' => 'Erken Menopoz', 'tubal-faktor' => 'Tubal Faktör',
];
$haystack = mb_strtolower($blog['title'] . ' ' . strip_tags($blog['content']), 'UTF-8');
$related = [];
foreach ($related_map as $rslug => $words) {
    foreach ($words as $w) {
        if (mb_strpos($haystack, $w, 0, 'UTF-8') !== false) { $related[$rslug] = $related_names[$rslug]; break; }
    }
}
if (count($related) > 1) { unset($related['tup-bebek']); }
$related = array_slice($related, 0, 3, true);
$related['tup-bebek'] = $related_names['tup-bebek'];

// Sayfaya özel şema: BlogPosting + breadcrumb (klinik/doktor düğümleri header.php'de)
$published = date('c', strtotime($blog['created_at']));
$page_schema = [
    [
        '@type' => 'BlogPosting',
        '@id' => seo_url($canonical_path) . '#yazi',
        'mainEntityOfPage' => seo_url($canonical_path),
        'headline' => mb_substr($blog['title'], 0, 110, 'UTF-8'),
        'description' => $seo_desc,
        'image' => $blog_img_url,
        'datePublished' => $published,
        'dateModified' => $published,
        'inLanguage' => 'tr-TR',
        'author' => ['@id' => SITE_URL . '/#doktor'],
        'publisher' => ['@id' => SITE_URL . '/#klinik'],
        'isPartOf' => ['@id' => SITE_URL . '/#website'],
    ],
    seo_breadcrumb([
        ['Anasayfa', ''],
        ['Blog', 'blog'],
        [$blog['title'], $canonical_path],
    ]),
];

include 'includes/header.php'; 
include 'includes/sidebar.php'; 

?>

<div class="page-banner blog-banner">
    <div class="container">
        <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li><a href="<?= BASE_URL ?>blog">Blog</a></li>
            <li>/</li>
            <li><?php echo htmlspecialchars($blog['title']); ?></li>
        </ul>
    </div>
</div>

<section class="section-padding bg-white">
    <div class="container single-blog-wrapper">
        <article class="blog-detailed-box">
            
            <?php if(!empty($blog['image_url'])): ?>
            <div class="blog-main-image-area">
                <img src="<?php echo BASE_URL . htmlspecialchars(ltrim($blog['image_url'], '/')); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" fetchpriority="high">
            </div>
            <?php endif; ?>
            
            <div class="blog-detailed-body">
                <div class="blog-meta-info">
                    <?php
                    $date = new DateTime($blog['created_at']);
                    $formatter = new IntlDateFormatter('tr_TR', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
                    $formattedDate = $formatter->format($date);
                    ?>
                    <span class="blog-date">📅 Yayınlanma Tarihi: <?php echo $formattedDate; ?></span>
                </div>
                
                <h2 class="blog-inner-title"><?php echo htmlspecialchars($blog['title']); ?></h2>
                
                <div class="blog-main-text">
                    <?php echo $blog['content']; ?>
                </div>
                
                <?php if (!empty($related)): ?>
                <nav class="blog-related" aria-label="İlgili sayfalar" style="margin-top:40px; padding:20px 24px; background:#f6f9fb; border-radius:12px;">
                    <strong style="display:block; margin-bottom:10px;">İlgili tedavi ve bilgi sayfaları</strong>
                    <ul style="margin:0; padding-left:18px; line-height:1.9;">
                        <?php foreach ($related as $rslug => $rname): ?>
                        <li><a href="<?= BASE_URL ?>detay/<?= $rslug ?>"><?= htmlspecialchars($rname) ?> – Konya</a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <?php endif; ?>

                <aside class="blog-expert-box" style="margin-top:30px; display:flex; gap:18px; align-items:center; padding:20px 24px; border:1px solid #e3eaef; border-radius:12px;">
                    <img src="<?= BASE_URL ?>uploads/dr_necati_ozcimen_tup_bebek.webp" alt="Op. Dr. Necati Özçimen" width="72" height="72" loading="lazy" style="width:72px; height:72px; object-fit:cover; border-radius:50%; flex-shrink:0;">
                    <div>
                        <strong>Op. Dr. Necati Özçimen</strong><br>
                        <span style="color:#5d6d7e; font-size:14px;">Kadın Hastalıkları ve Doğum Uzmanı · Konya Novafertil Tüp Bebek Merkezi</span>
                        <p style="margin:8px 0 0; font-size:14px;">1996'da İstanbul Üniversitesi Çapa Tıp Fakültesi'nden mezun oldu, uzmanlığını 2001'de Ankara Zekai Tahir Burak Kadın Sağlığı Eğitim ve Araştırma Hastanesi'nde tamamladı. <a href="<?= BASE_URL ?>hakkimizda">Özgeçmişin tamamı</a></p>
                        <p style="margin:6px 0 0; font-size:12px; color:#7f8c8d;">Bu yazı genel bilgilendirme amaçlıdır; tanı ve tedavi için hekiminize danışınız.</p>
                    </div>
                </aside>

                <div class="appointment-callout" style="margin-top:50px;">
                    <h3>Op. Dr. Necati Özçimen ile İletişime Geçin</h3>
                    <p>Bu makalede yer alan tıbbi durumlar, belirtiler ve tedavi süreçleri hakkında kişiselleştirilmiş doktor görüşü almak için Konya Novafertil Tüp Bebek Merkezi bünyesinde randevunuzu kolayca planlayabilirsiniz.</p>
                    <a href="<?= BASE_URL ?>#iletisim" class="btn-primary">Hemen Randevu Alın</a>
                </div>
            </div>
            
        </article>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>