<?php
require_once 'db.php';
require_once 'includes/seo.php';

$seo_title = 'Konya Kısırlık (İnfertilite) Tedavisi | Op. Dr. Necati Özçimen';
$seo_desc = "Konya'da kısırlık tedavisi: ne zaman doktora gidilmeli, kadın ve erkekte hangi tetkikler yapılır, kısırlık nedenleri ve aşılamadan tüp bebeğe tedavi seçenekleri.";
$canonical_path = 'kisirlik-tedavisi';

$sss = [
    ["Kısırlık için ne zaman doktora gitmeliyim?", "35 yaşından küçük kadınlarda bir yıl, 35 yaş ve üzerindeki kadınlarda altı ay düzenli ve korunmasız ilişkiye rağmen gebelik olmuyorsa değerlendirme önerilir. Adetleri çok düzensiz olan, daha önce tüp veya yumurtalık ameliyatı geçiren ya da eşinde bilinen bir sperm sorunu olan çiftlerin beklemeden başvurması uygundur."],
    ["Kısırlık tedavisine eşler birlikte mi başvurmalı?", "Evet. Kısırlık nedenlerinin önemli bir kısmı erkek kaynaklıdır ya da her iki eşle ilgilidir. Bu nedenle değerlendirme kadının muayenesi ve tetkikleriyle birlikte eşin sperm tahlilini de kapsar."],
    ["Kısırlık tedavisi her zaman tüp bebek midir?", "Hayır. Nedene göre yumurtlatma tedavisi, aşılama, cerrahi tedaviler (ör. septum veya varikosel) ya da tüp bebek uygulanabilir. Tedavi basamakları kadının yaşı ve tetkik sonuçlarına göre belirlenir."],
    ["İlk muayenede hangi tetkikler yapılır?", "Kadında adetin 2.–3. gününde hormon testleri (FSH, LH, östradiol, AMH, TSH, prolaktin) ve ultrasonla yumurtalık değerlendirmesi, gerekirse rahim filmi (HSG); erkekte sperm tahlili yapılır. Sonuçlara göre ek testler istenebilir."],
];

$page_schema = [
    [
        '@type' => 'MedicalWebPage',
        '@id' => seo_url($canonical_path) . '#sayfa',
        'url' => seo_url($canonical_path),
        'name' => 'Konya Kısırlık (İnfertilite) Tedavisi',
        'description' => $seo_desc,
        'inLanguage' => 'tr-TR',
        'about' => ['@type' => 'MedicalCondition', 'name' => 'İnfertilite (kısırlık)'],
        'author' => ['@id' => SITE_URL . '/#doktor'],
        'publisher' => ['@id' => SITE_URL . '/#klinik'],
        'isPartOf' => ['@id' => SITE_URL . '/#website'],
        'dateModified' => date('c', filemtime(__FILE__)),
    ],
    seo_breadcrumb([['Anasayfa', ''], ['Kısırlık Tedavisi', $canonical_path]]),
    [
        '@type' => 'FAQPage',
        '@id' => seo_url($canonical_path) . '#sss',
        'mainEntity' => array_map(function ($qa) {
            return ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]];
        }, $sss),
    ],
];

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Konya Kısırlık (İnfertilite) Tedavisi</h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li>Kısırlık Tedavisi</li>
        </ul>
    </div>
</div>

<section class="section-padding bg-white">
    <div class="container single-page-content">
        <div class="content-box">
            <div class="kisaca-kutu" style="background:#f3f8fb;border-left:4px solid #1a6fa3;padding:16px 20px;border-radius:8px;margin:0 0 20px;">
                <p style="margin:0;"><strong>Kısaca:</strong> Kısırlık (infertilite), düzenli ve korunmasız ilişkiye rağmen bir yıl içinde (kadın 35 yaş ve üzerindeyse altı ayda) gebelik elde edilememesidir. Konya'da Op. Dr. Necati Özçimen, Novafertil Tüp Bebek Merkezi'nde kadın ve erkeği birlikte değerlendirerek nedene yönelik bir tedavi planı oluşturur; bu plan yumurtlatma tedavisinden aşılama ve tüp bebeğe kadar uzanabilir.</p>
            </div>

            <h2>Kısırlık değerlendirmesi nasıl yapılır?</h2>
            <p>Değerlendirme, çiftin öyküsünün dinlenmesiyle başlar: evlilik ve deneme süresi, adet düzeni, geçirilmiş ameliyatlar ve enfeksiyonlar, önceki gebelikler ve tedaviler, kullanılan ilaçlar ve yaşam alışkanlıkları sorgulanır. Ardından kadında jinekolojik muayene ve ultrason, hormon testleri ve gerektiğinde tüplerin açıklığını gösteren rahim filmi; erkekte ise sperm tahlili yapılır. Bu temel tetkikler, kısırlığın kadın, erkek veya her iki eşle ilgili olup olmadığını büyük ölçüde ortaya koyar.</p>

            <h2>Kadına bağlı kısırlık nedenleri</h2>
            <ul>
                <li><a href="<?= BASE_URL ?>detay/pcos">Polikistik over sendromu (PCOS)</a> ve diğer yumurtlama bozuklukları</li>
                <li><a href="<?= BASE_URL ?>detay/amh">Yumurta rezervinde azalma (düşük AMH)</a></li>
                <li><a href="<?= BASE_URL ?>detay/erken-menopoz">Erken menopoz (prematür over yetmezliği)</a></li>
                <li><a href="<?= BASE_URL ?>detay/tubal-faktor">Tüplerin tıkalı veya hasarlı olması (tubal faktör)</a></li>
                <li><a href="<?= BASE_URL ?>detay/endometriozis">Endometriozis ve çikolata kisti</a></li>
                <li>Rahim yapısıyla ilgili sorunlar: <a href="<?= BASE_URL ?>detay/septum">rahim septumu</a>, <a href="<?= BASE_URL ?>detay/cift-rahim">çift rahim</a>, polip ve myomlar</li>
                <li><a href="<?= BASE_URL ?>detay/vajinismus">Vajinismus</a></li>
            </ul>

            <h2>Erkeğe bağlı kısırlık nedenleri</h2>
            <ul>
                <li><a href="<?= BASE_URL ?>detay/sperm-dusuklugu">Sperm sayısı, hareketi veya şeklinde bozukluk</a></li>
                <li><a href="<?= BASE_URL ?>detay/azospermi">Azospermi (menide hiç sperm olmaması)</a></li>
                <li><a href="<?= BASE_URL ?>detay/varikosel">Varikosel</a></li>
                <li><a href="<?= BASE_URL ?>detay/hormonal-bozukluklar">Hormonal bozukluklar</a></li>
                <li><a href="<?= BASE_URL ?>detay/klinefelter">Klinefelter sendromu</a> ve diğer genetik nedenler</li>
            </ul>
            <p>Tüm tetkikler normal olduğu hâlde gebelik olmuyorsa <a href="<?= BASE_URL ?>detay/aciklanamayan-kisirlik">açıklanamayan kısırlık</a> tanısı konur.</p>

            <h2>Kısırlık tedavisi seçenekleri</h2>
            <ul>
                <li><strong>Yumurtlatma tedavisi:</strong> Yumurtlama sorunu olan kadınlarda hap veya iğneyle, ultrason takipli tedavi.</li>
                <li><strong><a href="<?= BASE_URL ?>detay/asilama">Aşılama (IUI)</a>:</strong> Hazırlanan spermin yumurtlama döneminde rahim içine verilmesi.</li>
                <li><strong><a href="<?= BASE_URL ?>detay/tup-bebek">Tüp bebek (IVF)</a> ve <a href="<?= BASE_URL ?>detay/mikro-enjeksiyon">mikroenjeksiyon (ICSI)</a>:</strong> Yumurtaların laboratuvarda döllenip embriyonun rahme transfer edilmesi.</li>
                <li><strong>Cerrahi tedaviler:</strong> Histeroskopi ile septum ve polip tedavisi, laparoskopi, varikosel ameliyatı, TESE / mikro-TESE.</li>
                <li><strong>Doğurganlığın korunması:</strong> <a href="<?= BASE_URL ?>detay/yumurta-dondurma">Yumurta</a>, <a href="<?= BASE_URL ?>detay/sperm-dondurma">sperm</a> ve <a href="<?= BASE_URL ?>detay/embriyo-dondurma">embriyo dondurma</a>.</li>
            </ul>
            <p>Hangi yöntemin uygun olduğu kadının yaşına, yumurta rezervine, tüplerin durumuna ve sperm değerlerine göre belirlenir. Genç ve tetkikleri büyük ölçüde normal olan çiftlerde daha basit yöntemlerle başlanabilirken, kadının yaşı ileriyse veya ciddi bir neden saptanmışsa zaman kaybetmeden tüp bebeğe geçilmesi önerilir.</p>

            <h2>Konya'da kısırlık tedavisine başlarken</h2>
            <p>İlk muayeneye daha önce yapılmış tüm tahlil, rapor ve ameliyat notlarını getirmeniz değerlendirmeyi hızlandırır. Kadının adetinin 2.–3. günü muayeneye gelmesi hormon ve ultrason değerlendirmesi için avantajlıdır. Ayrıntılı bilgi için <a href="<?= BASE_URL ?>novafertile-gelirken">ilk muayeneye gelirken</a> sayfasına, maliyet ve SGK şartları için <a href="<?= BASE_URL ?>tup-bebek-fiyatlari">tüp bebek fiyatları ve SGK</a> sayfasına bakabilirsiniz.</p>

            <h2>Sık Sorulan Sorular</h2>
            <?php foreach ($sss as $qa): ?>
            <h3><?= htmlspecialchars($qa[0]) ?></h3>
            <p><?= htmlspecialchars($qa[1]) ?></p>
            <?php endforeach; ?>

            <p style="font-size:14px;color:#666;margin-top:20px;"><em>Bu sayfa genel bilgilendirme amaçlıdır; tanı ve tedavi için hekiminize başvurun. Son güncelleme: <?= date('d.m.Y', filemtime(__FILE__)) ?></em></p>

            <div class="appointment-callout">
                <h3>Değerlendirme İçin Randevu</h3>
                <p>Kısırlık değerlendirmesi ve tedavi planı için Op. Dr. Necati Özçimen ile randevu oluşturabilirsiniz.</p>
                <a href="tel:+903323235151" class="btn-primary">0332 323 51 51</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
