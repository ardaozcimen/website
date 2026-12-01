<?php
require_once 'db.php';
require_once 'includes/seo.php';

$seo_title = 'Konya Tüp Bebek Fiyatları ve SGK Desteği | Dr. Necati Özçimen';
$seo_desc = "Konya'da tüp bebek maliyetini neler belirler? SGK tüp bebek şartları, katılım payı, deneme hakkı ve ücreti etkileyen işlemler hakkında bilgilendirme.";
$canonical_path = 'tup-bebek-fiyatlari';

$sss = [
    ["Konya'da tüp bebek fiyatı ne kadar?", "Tüp bebek ücreti her çift için farklıdır. İlaç dozu ve süresi, mikroenjeksiyon, embriyo dondurma, genetik inceleme veya testisten sperm elde edilmesi gibi ek işlemler toplam tutarı değiştirir. Bu nedenle kesin bilgi, muayene ve tetkiklerden sonra size özel tedavi planı çıkarıldığında verilir."],
    ["SGK tüp bebek tedavisini karşılıyor mu?", "Evet, şartları sağlayan çiftlerde karşılar. Kadının 23 yaşından büyük ve 40 yaşından küçük olması, eşlerden birinin en az 5 yıldır genel sağlık sigortalısı olup 900 gün prim ödemiş olması, mevcut evlilikte çocuk olmaması ve sağlık kurulu raporu alınması başlıca şartlardır. SGK en fazla üç denemeyi katılım payı alarak karşılar."],
    ["SGK tüp bebek katılım payı ne kadar?", "Katılım payı ilk deneme için yüzde 30, ikinci ve üçüncü denemeler için yüzde 25 olarak uygulanmaktadır. Tutar, SGK'nın belirlediği paket fiyat üzerinden hesaplanır."],
    ["Devlet hastanesinde tüp bebek ücretli mi?", "Konya Şehir Hastanesi gibi kamu hastanelerinin tüp bebek merkezlerinde SGK şartlarını sağlayan çiftlerin tedavisi kurum tarafından katılım payıyla karşılanır; şartları sağlamayan çiftler için ücretli tedavi seçeneği bulunabilir. Güncel uygulama için ilgili hastaneye danışmanız gerekir."],
    ["Tüp bebek yüzde yüz tutar mı?", "Hayır. Hiçbir tüp bebek tedavisi gebeliği garanti etmez. Gebelik şansı en çok kadının yaşına, yumurta ve embriyo kalitesine ve rahmin durumuna bağlıdır; sizin için gerçekçi beklenti muayene sonrasında konuşulur."],
    ["Embriyo transfer edilemezse deneme hakkı yanar mı?", "Tedaviye başlandığı hâlde embriyonun kalitesiz olması nedeniyle transfer yapılamazsa, bu durum SGK tarafından deneme sayısına dahil edilmemektedir."],
];

$page_schema = [
    [
        '@type' => 'MedicalWebPage',
        '@id' => seo_url($canonical_path) . '#sayfa',
        'url' => seo_url($canonical_path),
        'name' => 'Konya Tüp Bebek Fiyatları ve SGK Desteği',
        'description' => $seo_desc,
        'inLanguage' => 'tr-TR',
        'about' => ['@type' => 'MedicalProcedure', 'name' => 'Tüp bebek (IVF)'],
        'author' => ['@id' => SITE_URL . '/#doktor'],
        'publisher' => ['@id' => SITE_URL . '/#klinik'],
        'isPartOf' => ['@id' => SITE_URL . '/#website'],
        'dateModified' => date('c', filemtime(__FILE__)),
    ],
    seo_breadcrumb([['Anasayfa', ''], ['Tüp Bebek Fiyatları ve SGK', $canonical_path]]),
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
        <h1>Konya Tüp Bebek Fiyatları ve SGK Desteği</h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li>Tüp Bebek Fiyatları ve SGK</li>
        </ul>
    </div>
</div>

<section class="section-padding bg-white">
    <div class="container single-page-content">
        <div class="content-box">
            <div class="kisaca-kutu" style="background:#f3f8fb;border-left:4px solid #1a6fa3;padding:16px 20px;border-radius:8px;margin:0 0 20px;">
                <p style="margin:0;"><strong>Kısaca:</strong> Konya'da tüp bebek maliyeti; uygulanacak yönteme, kullanılan ilaçların dozuna ve süresine, mikroenjeksiyon, embriyo dondurma veya genetik inceleme gibi ek işlemlere göre çiftten çifte değişir. Şartları sağlayan çiftlerde SGK, en fazla üç denemeyi katılım payı alarak karşılar. Size özel bilgi, muayene ve tetkiklerden sonra Op. Dr. Necati Özçimen tarafından verilir.</p>
            </div>

            <h2>Tüp bebek ücreti neden herkes için aynı değildir?</h2>
            <p>Tüp bebek tek bir işlem değil, birbirini izleyen aşamalardan oluşan bir tedavidir. Her çiftin yaşı, yumurta rezervi, sperm değerleri ve önceki tedavi öyküsü farklı olduğu için tedavi planı da kişiye özel hazırlanır. Bu nedenle internette tek bir rakam olarak verilen fiyatlar çoğu zaman yanıltıcıdır; asıl belirleyici olan, size hangi aşamaların ve ek işlemlerin gerekeceğidir.</p>

            <h2>Tüp bebek maliyetini etkileyen başlıca kalemler</h2>
            <ul>
                <li><strong>İlk muayene ve tetkikler:</strong> Hormon testleri, ultrason, sperm tahlili, gerekirse rahim filmi (HSG) ve genetik testler.</li>
                <li><strong>Yumurtalıkları uyarıcı ilaçlar:</strong> Maliyetin önemli bir bölümünü oluşturur; doz ve süre, yaşa ve yumurtalık yanıtına göre değişir.</li>
                <li><strong>Yumurta toplama ve laboratuvar işlemleri:</strong> Anestezi, embriyoloji laboratuvarı ve embriyo kültürü.</li>
                <li><strong>Döllenme yöntemi:</strong> Klasik tüp bebek veya <a href="<?= BASE_URL ?>detay/mikro-enjeksiyon">mikroenjeksiyon (ICSI)</a>.</li>
                <li><strong>Embriyo dondurma ve saklama:</strong> Artan kaliteli embriyoların <a href="<?= BASE_URL ?>detay/embriyo-dondurma">dondurulması</a> ve yıllık saklama.</li>
                <li><strong>Genetik inceleme:</strong> Gerekli görülen çiftlerde <a href="<?= BASE_URL ?>detay/genetik-tup-bebek">PGT</a>.</li>
                <li><strong>Erkek kaynaklı ek işlemler:</strong> Azospermi durumunda <a href="<?= BASE_URL ?>detay/azospermi">TESE veya mikro-TESE</a>.</li>
                <li><strong>Dondurulmuş embriyo transferi:</strong> <a href="<?= BASE_URL ?>detay/rahim-dinlendirme">Rahim dinlendirme</a> yapılan hastalarda ayrı bir transfer döngüsü.</li>
            </ul>

            <h2>SGK tüp bebek şartları nelerdir?</h2>
            <p>5510 sayılı Kanun ve Sağlık Uygulama Tebliği (SUT) kapsamında, aşağıdaki şartların birlikte sağlanması hâlinde tüp bebek tedavisi giderleri SGK tarafından karşılanır:</p>
            <ul>
                <li>Evli olunması ve mevcut evlilikte çocuk sahibi olunmaması</li>
                <li>Kadının 23 yaşından büyük, 40 yaşından küçük olması (yaş, embriyo transferinin yapıldığı tarihe göre değerlendirilir)</li>
                <li>Eşlerden birinin en az 5 yıldır genel sağlık sigortalısı olması ve toplam 900 gün prim ödemiş olması</li>
                <li>Son üç yıl içinde diğer tedavi yöntemlerinden sonuç alınamadığının ya da yalnızca tüp bebek ile gebelik elde edilebileceğinin sağlık kurulu raporuyla belgelenmesi</li>
                <li>Tedavinin SGK ile sözleşmeli bir merkezde yapılması</li>
            </ul>
            <p>SGK en fazla üç denemeyi karşılar ve her denemede katılım payı alınır: ilk denemede yüzde 30, ikinci ve üçüncü denemelerde yüzde 25. Embriyonun kalitesiz olması nedeniyle transfer yapılamayan denemeler deneme sayısına dahil edilmez. Mevzuatta değişiklik yapılabildiği için güncel şartları tedavi öncesinde hem SGK'dan hem de tedavi göreceğiniz merkezden teyit etmeniz önerilir.</p>

            <h2>SGK şartlarını sağlamıyorsam ne yapabilirim?</h2>
            <p>Yaş, prim günü veya mevcut evlilikte çocuk bulunması gibi nedenlerle SGK şartlarını sağlamayan çiftler tüp bebek tedavisini ücretli olarak yaptırabilir. Bazı özel sağlık sigortaları da tedavi masraflarının bir bölümünü karşılayabilmektedir; poliçenizin kapsamını sigorta şirketinizden öğrenmeniz gerekir.</p>

            <h2>Maliyeti azaltmak için nelere dikkat edilmeli?</h2>
            <ul>
                <li>Gecikmeden değerlendirme yaptırmak: yaş ilerledikçe gerekli ilaç dozu ve deneme sayısı artabilir.</li>
                <li>Önceki tetkik ve raporları ilk muayeneye getirmek: gereksiz test tekrarını önler.</li>
                <li>Sigarayı bırakmak ve ideal kiloya yaklaşmak: tedaviye yanıtı olumlu etkileyebilir.</li>
                <li>Kaliteli embriyoları dondurmak: sonraki denemede yeniden yumurta toplama gerekmeyebilir.</li>
            </ul>

            <h2>Sık Sorulan Sorular</h2>
            <?php foreach ($sss as $qa): ?>
            <h3><?= htmlspecialchars($qa[0]) ?></h3>
            <p><?= htmlspecialchars($qa[1]) ?></p>
            <?php endforeach; ?>

            <h2>İlgili Sayfalar</h2>
            <ul>
                <li><a href="<?= BASE_URL ?>detay/tup-bebek">Konya Tüp Bebek Tedavisi</a></li>
                <li><a href="<?= BASE_URL ?>tup-bebek-tedavi-asamalari">Tüp Bebek Tedavi Aşamaları</a></li>
                <li><a href="<?= BASE_URL ?>detay/asilama">Aşılama (IUI) Tedavisi</a></li>
                <li><a href="<?= BASE_URL ?>kisirlik-tedavisi">Konya Kısırlık (İnfertilite) Tedavisi</a></li>
                <li><a href="<?= BASE_URL ?>novafertile-gelirken">İlk Muayeneye Gelirken</a></li>
            </ul>

            <p style="font-size:14px;color:#666;margin-top:20px;"><em>Bu sayfa genel bilgilendirme amaçlıdır; ücret listesi değildir. SGK şartları mevzuata göre değişebilir. Son güncelleme: <?= date('d.m.Y', filemtime(__FILE__)) ?></em></p>

            <div class="appointment-callout">
                <h3>Size Özel Tedavi Planı İçin Randevu</h3>
                <p>Tedavi planınızı ve size özel bilgiyi almak için Op. Dr. Necati Özçimen ile randevu oluşturabilirsiniz.</p>
                <a href="tel:+903323235151" class="btn-primary">0332 323 51 51</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
