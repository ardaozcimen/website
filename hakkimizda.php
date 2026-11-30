<?php 
// 🚀 SEO Optimizasyonu: Arama motorları için özel başlık ve açıklama
$seo_title = 'Op. Dr. Necati Özçimen Kimdir? Özgeçmiş | Konya Tüp Bebek';
$seo_desc = 'Konya tüp bebek uzmanı Op. Dr. Necati Özçimen\'in eğitim hayatı, klinik tecrübesi ve Novafertil Tüp Bebek Merkezi\'nin kişiye özel infertilite tedavileri hakkında bilgiler.';

$page_schema = [[
    '@type' => 'ProfilePage',
    '@id' => 'https://www.konyatupbebek.com/hakkimizda#sayfa',
    'url' => 'https://www.konyatupbebek.com/hakkimizda',
    'name' => 'Op. Dr. Necati Özçimen Özgeçmişi',
    'inLanguage' => 'tr-TR',
    'mainEntity' => ['@id' => 'https://www.konyatupbebek.com/#doktor'],
    'isPartOf' => ['@id' => 'https://www.konyatupbebek.com/#website'],
]];
include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<!-- Sayfa Üst Afişi -->
<div class="page-banner">
    <div class="container">
        <h1>Op. Dr. Necati Özçimen Hakkında</h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li>Hakkımızda</li>
        </ul>
    </div>
</div>

<!-- 1. BÖLÜM: Op. Dr. Necati Özçimen Özgeçmiş (Solda Resim, Sağda Yazı) -->
<section class="section-padding bg-white">
    <div class="container">
        <!-- align-items: flex-start; ile resmi ve yazıyı en üstten birbirine hizalıyoruz -->
        <div class="contact-page-wrapper" style="align-items: flex-start;">
            
            <!-- Doktor Görseli -->
            <div class="contact-map-box" style="box-shadow: none; text-align: center;">
                <img src="uploads/konya-tup-bebek-merkezi-necati-ozcimenkonya-kadin-dogum-uzmani-kliniktup-bebek-tedavisi-ultrason-konyaPHOTO-2026-07-10-22-19-25.webp" alt="Op. Dr. Necati Özçimen - Konya Tüp Bebek Uzmanı" style="max-width: 100%; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            </div>

            <!-- SEO Odaklı Özgeçmiş Metni -->
            <!-- padding: 0 20px; ve justify-content: flex-start; ile başlığı sıfıra sıfır yukarı dayıyoruz -->
            <div class="contact-info-box" style="box-shadow: none; background: transparent; padding: 0 20px; justify-content: flex-start;">
                <h2 style="color: var(--primary-color); font-size: 32px; margin-top: 0; margin-bottom: 20px;">Op. Dr. Necati Özçimen Kimdir?</h2>
                
                <p style="color: #333; font-size: 18px; line-height: 1.8; margin-bottom: 18px;">
                    <strong>Op. Dr. Necati Özçimen</strong>, 1996 senesinde Türkiye'nin köklü tıp kurumlarından <em>İstanbul Üniversitesi Çapa Tıp Fakültesi</em>’nden başarıyla mezun olmuş ve tıbbi kariyerine güçlü bir temel atmıştır. Kadın hastalıkları ve doğum alanındaki kapsamlı uzmanlık eğitimini ise 2001 yılında <em>Ankara Zekai Tahir Burak Kadın Sağlığı Eğitim ve Araştırma Hastanesi</em>’nde tamamlayarak <strong>Kadın Hastalıkları ve Doğum Uzmanı</strong> unvanını almıştır. Bugün Konya'da kadın sağlığı ve infertilite (kısırlık) denildiğinde akla ilk gelen referans hekimlerden biri olan Özçimen, evli ve bir çocuk babasıdır.
                </p>

                <p style="color: #333; font-size: 18px; line-height: 1.8; margin-bottom: 18px;">
                    Zengin klinik tecrübesine 2001-2003 yılları arasında <em>Kahramanmaraş Afşin Devlet Hastanesi</em>’nde başlayan Op. Dr. Necati Özçimen; 2003 ile 2012 yılları arasında <em>Konya Dr. Faruk Sükan Doğum ve Çocuk Hastanesi</em> ve <em>Elit Kadın Sağlığı Merkezi</em>’nde binlerce başarılı operasyon ile gebelik takibine imza atarak bölgede sarsılmaz bir güven inşa etmiştir. Hastalarına her zaman en güncel ve başarılı tedavi yöntemlerini sunmayı ilke edinen uzmanımız, 2012 yılında Londra’da bulunan prestijli <strong>King’s College Hospital NHS Foundation Trust Kliniği'nde</strong> görev alarak mesleki vizyonunu küresel standartlara taşımıştır. Bu uluslararası tecrübenin ardından 2012-2013 yıllarında <em>Ankara Dr. Zekai Tahir Burak Kadın Sağlığı Eğitim ve Araştırma Hastanesi Tüp Bebek Ünitesi'nde</em> üst düzey kısırlık tedavileri üzerine çalışmıştır. Çeyrek asra yaklaşan bu derin tıbbi birikimiyle Op. Dr. Necati Özçimen; Konya'da tüp bebek yaptırmak isteyen çiftlerin bebek hayallerine kavuşurken en çok güvendiği ve tercih ettiği başarılı doktorların başında gelmektedir.
                </p>

                <!-- Uzmanlıklar Kutucuğu -->
                <div style="background: var(--light-bg); padding: 25px; border-left: 5px solid var(--accent-color); border-radius: 8px; margin-top: 30px;">
                    <h3 style="color: var(--primary-color); font-size: 20px; margin-bottom: 15px; margin-top: 0;">Tıbbi İlgi Alanları ve Uzmanlıklar</h3>
                    <ul style="list-style-type: none; padding: 0; color: #222; font-size: 17px; font-weight: 600; line-height: 1.8; margin-bottom: 0;">
                        <li>✔️ Tüp Bebek (IVF) ve İnfertilite Tedavileri</li>
                        <li>✔️ Jinekolojik Endoskopik Cerrahi (Histeroskopi)</li>
                        <li>✔️ Riskli Gebelikler ve Gebe Takibi</li>
                        <li>✔️ Sağlıklı ve Güvenli Sezaryen Operasyonları</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. BÖLÜM: Merkezimiz Hakkında (Zikzak Tasarım - Sağda Resim, Solda Yazı) -->
<section class="section-padding bg-light">
    <div class="container">
        <!-- flex-direction: row-reverse ve align-items: flex-start -->
        <div class="contact-page-wrapper" style="align-items: flex-start; flex-direction: row-reverse;">
            
            <!-- Merkez Görseli -->
            <div class="contact-map-box" style="box-shadow: none; text-align: center;">
                <img src="uploads/uzman_doktor.webp" alt="Novafertil Konya Tüp Bebek Merkezi" style="max-width: 100%; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            </div>

            <!-- SEO Odaklı Merkez Metni -->
            <div class="contact-info-box" style="box-shadow: none; background: transparent; padding: 0 20px; justify-content: flex-start;">
                <h2 style="color: var(--primary-color); font-size: 32px; margin-top: 0; margin-bottom: 20px;">Novafertil Konya Tüp Bebek Merkezi</h2>
                
                <p style="color: #333; font-size: 18px; line-height: 1.8; margin-bottom: 18px;">
                    <strong>Konya Novafertil Tüp Bebek Merkezi</strong> olarak temel felsefemiz; standart ve ezbere dayalı prosedürler yerine, her ailenin genetik ve biyolojik yapısına uygun <strong>"kişiye özel infertilite (kısırlık) tedavileri"</strong> planlamaktır. Kısırlık şikayetiyle merkezimize başvuran çiftlerimizde sürecin ilk ve en önemli adımı, başarısızlığa yol açan temel tıbbi nedeni şeffaf ve bilimsel bir yaklaşımla tespit etmektir.
                </p>

                <p style="color: #333; font-size: 18px; line-height: 1.8; margin-bottom: 18px;">
                    Amacımız sadece tüp bebek (IVF) prosedürünü uygulamak değil; detaylı kan testleri, ileri düzey ultrasonografi ve sperm analizleri ile yumurtalık kapasitelerini belirleyerek sorunun kaynağını çözmektir. Gereksiz zaman ve maddi kayıpların önüne geçerek, nedene yönelik modern tedavi şemaları oluşturuyoruz. Modern tıbbın sunduğu en güncel laboratuvar teknolojilerini, yılların getirdiği klinik tecrübe ve sevgi dolu şefkatli bir yaklaşımla harmanlayarak, merkezimizden <strong>gebe olarak ve mutlulukla ayrılmanızı</strong> sağlamak en büyük gayemizdir.
                </p>
                
                <!-- Neden Novafertil Kutucuğu (Beyaz Zemin Üzerine Vurgu) -->
                <div style="background: #ffffff; padding: 25px; border-left: 5px solid var(--accent-color); border-radius: 8px; margin-top: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.06);">
                    <h3 style="color: var(--primary-color); font-size: 20px; margin-bottom: 15px; margin-top: 0;">Neden Novafertil Tüp Bebek Merkezi?</h3>
                    <ul style="list-style-type: none; padding: 0; color: #222; font-size: 17px; font-weight: 600; line-height: 1.8; margin-bottom: 0;">
                        <li>✔️ Modern ve Kanıta Dayalı Tedavi Yöntemleri</li>
                        <li>✔️ Kişiye Özel Tedavi (Bireyselleştirilmiş IVF) Protokolleri</li>
                        <li>✔️ Üst Düzey Donanımlı İleri Teknoloji Laboratuvar Altyapısı</li>
                        <li>✔️ Psikolojik Desteği Önemseyen Şefkatli Süreç Yönetimi</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Geniş Çağrı Alanı -->
        <div class="appointment-callout" style="margin-top: 60px; text-align: center; padding: 40px; border-radius: 12px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 15px; font-size: 26px;">Ailemize Katılın, Hayalinizi Hissedin</h3>
            <p style="font-size: 18px; color: #555; max-width: 800px; margin: 0 auto 25px auto; line-height: 1.6;">Tüp bebek tedavisinde deneyimli kadromuzla tanışmak, süreç hakkında detaylı ön bilgi almak için bizimle iletişime geçmekten çekinmeyin.</p>
            <a href="<?= BASE_URL ?>iletisim" class="btn-primary" style="font-size: 16px; padding: 15px 35px;">Hemen İletişime Geçin</a>
        </div>
    </div>
</section>

        

<?php include 'includes/footer.php'; ?>