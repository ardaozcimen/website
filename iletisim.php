<?php 
// SEO verilerini header'dan önce tanımlıyoruz
$seo_title = 'İletişim ve Randevu | Op. Dr. Necati Özçimen – Konya Tüp Bebek';
$seo_desc = "Op. Dr. Necati Özçimen'e randevu: Novafertil Konya Tüp Bebek Merkezi, Yeni Meram Cd. No:75 Meram/Konya. Telefon, WhatsApp, çalışma saatleri ve yol tarifi.";

include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<div class="page-banner">
    <div class="container">
        <h1>İletişim</h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li>İletişim</li>
        </ul>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="contact-page-wrapper">
            
            <!-- Sol Taraf: İnteraktif Google Haritası -->
            <div class="contact-map-box">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3148.066060144596!2d32.4467585759082!3d37.86284971203001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0857f2b1e84b5%3A0xb685386acdb08f04!2zT3AuIERyLiBOZWNhdGkgw5Zaw4fEsE1FTg!5e0!3m2!1str!2str!4v1715421542154!5m2!1str!2str" width="100%" height="100%" style="border:0; min-height: 450px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <!-- Sağ Taraf: İletişim Bilgileri -->
            <div class="contact-info-box">
                <h3>İletişim Bilgilerimiz</h3>
                
                <div class="contact-detail-item">
    <div class="icon">📍</div>
    <div class="text">
        <h4>Klinik Adresi</h4>
        <!-- Doğrudan yol tarifi başlatan Google Maps Linki -->
        <a href="https://www.google.com/maps/dir/?api=1&destination=37.8628455,32.4493335" target="_blank" title="Yol Tarifi Al">
            Novafertil Konya Tüp Bebek Merkezi<br>Ateşbaz-I Veli Mh. Yeni Meram Cd. No:75 Meram/Konya
        </a>
    </div>
</div>

                <div class="contact-detail-item">
                    <div class="icon">📞</div>
                    <div class="text">
                        <h4>Telefon Numarası</h4>
                        <a href="tel:+903323235151">+90 (332) 323 51 51</a>
                    </div>
                </div>

                <div class="contact-detail-item">
                    <div class="icon">✉️</div>
                    <div class="text">
                        <h4>E-Posta Adresi</h4>
                        <a href="mailto:bilgi@novafertil.com">bilgi@novafertil.com</a>
                    </div>
                </div>
                
                <div class="contact-detail-item">
                    <div class="icon">🕒</div>
                    <div class="text">
                        <h4>Çalışma Saatleri</h4>
                        <p>Pazartesi - Cuma: 08.00 - 17.00<br>Cumartesi: 08.00 - 16.00<br>Pazar: Kapalı</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container single-page-content">
        <div class="content-box">
            <h2>Op. Dr. Necati Özçimen'e nasıl randevu alınır?</h2>
            <p>Op. Dr. Necati Özçimen, Konya Meram'da bulunan <strong>Novafertil Konya Tüp Bebek Merkezi</strong>'nde hasta kabul etmektedir. Randevu için <a href="tel:+903323235151">0332 323 51 51</a> numaralı telefonu arayabilir veya sayfanın sağ alt köşesindeki WhatsApp düğmesinden yazabilirsiniz. Çalışma saatleri hafta içi 08.00–17.00, cumartesi 08.00–16.00 arasıdır; pazar günü kapalıdır.</p>

            <h2>İlk muayeneye ne zaman gelinmeli?</h2>
            <p>Tüp bebek veya kısırlık değerlendirmesi için kadının adetinin ilk günü merkezi araması ve adetin 2., 3. ya da 4. günü sabahı muayeneye gelmesi önerilir; bu günlerde hormon testleri ve ultrason değerlendirmesi birlikte yapılabilir. Daha önce yapılmış sperm tahlili, hormon testleri, rahim filmi ve önceki tedavilere ait raporlarınızı yanınızda getirmeniz değerlendirmeyi hızlandırır. Ayrıntılar için <a href="<?= BASE_URL ?>novafertile-gelirken">Novafertil'e Gelirken</a> sayfasına bakabilirsiniz.</p>

            <h2>Kliniğe nasıl ulaşılır?</h2>
            <p>Klinik, Meram ilçesinde Ateşbaz-ı Veli Mahallesi, Yeni Meram Caddesi No:75 adresindedir. Haritadaki <a href="https://www.google.com/maps/dir/?api=1&amp;destination=37.8628455,32.4493335" target="_blank" rel="noopener">yol tarifi</a> bağlantısıyla bulunduğunuz yerden kliniğe navigasyon başlatabilirsiniz. Konya dışından gelecek hastaların, tedavi takvimini planlamak için önceden telefonla bilgi alması önerilir.</p>

            <h2>Hangi konularda başvurabilirsiniz?</h2>
            <ul>
                <li><a href="<?= BASE_URL ?>detay/tup-bebek">Tüp bebek (IVF)</a>, <a href="<?= BASE_URL ?>detay/mikro-enjeksiyon">mikroenjeksiyon (ICSI)</a> ve <a href="<?= BASE_URL ?>detay/asilama">aşılama</a></li>
                <li><a href="<?= BASE_URL ?>kisirlik-tedavisi">Kadın ve erkek kısırlığının değerlendirilmesi</a></li>
                <li><a href="<?= BASE_URL ?>detay/yumurta-dondurma">Yumurta</a>, <a href="<?= BASE_URL ?>detay/sperm-dondurma">sperm</a> ve <a href="<?= BASE_URL ?>detay/embriyo-dondurma">embriyo dondurma</a></li>
                <li>Histeroskopi, gebelik takibi ve riskli gebelikler</li>
            </ul>
            <p>Tedavi maliyeti ve SGK şartları hakkında bilgi için <a href="<?= BASE_URL ?>tup-bebek-fiyatlari">Tüp Bebek Fiyatları ve SGK</a> sayfasını inceleyebilirsiniz.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>