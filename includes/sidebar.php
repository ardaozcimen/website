<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<nav class="sidebar-menu" id="sidebarMenu">
    <div class="sidebar-header">
        <h3>MENÜ</h3>
        <button class="close-btn" onclick="toggleSidebar()" aria-label="Menüyü kapat">&times;</button>
    </div>
    <ul class="menu-list">
        <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
        <li class="menu-title">Hakkımızda</li>
        <li><a href="<?= BASE_URL ?>hakkimizda">Doktor Özgeçmişi</a></li>
        <li><a href="<?= BASE_URL ?>blog">Blog Yazıları</a></li>
        <li><a href="<?= BASE_URL ?>haberler">Haberler</a></li>
        
        <li class="menu-title">Kısırlık Nedenleri</li>
        <li class="sub-menu-title">Kadına Bağlı Kısırlık Nedenleri</li>
        <li><a href="<?= BASE_URL ?>detay/amh">Yumurta Rezerv Düşüklüğü (Amh)</a></li>
        <li><a href="<?= BASE_URL ?>detay/vajinismus">Vajinismus</a></li>
        <li><a href="<?= BASE_URL ?>detay/erken-menopoz">Erken Menopoz</a></li>
        <li><a href="<?= BASE_URL ?>detay/endometriozis">Endometriozis</a></li>
        <li><a href="<?= BASE_URL ?>detay/aciklanamayan-kisirlik">Açıklanamayan Kısırlık</a></li>
        <li><a href="<?= BASE_URL ?>detay/pcos">Polikistik Over PCOS Nedir?</a></li>
        <li><a href="<?= BASE_URL ?>detay/septum">Septum</a></li>
        <li><a href="<?= BASE_URL ?>detay/cift-rahim">Çift Rahim</a></li>
        <li><a href="<?= BASE_URL ?>detay/tubal-faktor">Tubal Faktör</a></li>
        
        <li class="sub-menu-title">Erkeğe Bağlı Kısırlık Nedenleri</li>
        <li><a href="<?= BASE_URL ?>detay/hormonal-bozukluklar">Hormonal Bozukluklar</a></li>
        <li><a href="<?= BASE_URL ?>detay/azospermi">Azospermi</a></li>
        <li><a href="<?= BASE_URL ?>detay/klinefelter">Klinefelter Sendromu</a></li>
        <li><a href="<?= BASE_URL ?>detay/sperm-dusuklugu">Sperm Sayısı Düşüklüğü</a></li>
        <li><a href="<?= BASE_URL ?>detay/varikosel">Varikosel</a></li>
        
        <li class="menu-title">Tedaviler</li>
        <li><a href="<?= BASE_URL ?>detay/asilama">Aşılama (İnseminasyon)</a></li>
        <li><a href="<?= BASE_URL ?>detay/embriyo-dondurma">Embriyo Dondurma</a></li>
        <li><a href="<?= BASE_URL ?>detay/genetik-tup-bebek">NGS/Genetik Tüp Bebek</a></li>
        <li><a href="<?= BASE_URL ?>detay/mikro-enjeksiyon">Mikro Enjeksiyon (ICSI)</a></li>
        <li><a href="<?= BASE_URL ?>detay/rahim-dinlendirme">Rahim Dinlendirme</a></li>
        <li><a href="<?= BASE_URL ?>detay/sperm-dondurma">Sperm Dondurma</a></li>
        <li><a href="<?= BASE_URL ?>detay/tup-bebek">Tüp Bebek Tedavisi</a></li>
        <li><a href="<?= BASE_URL ?>detay/yumurta-dondurma">Yumurta Dondurma</a></li>
        
        <li class="menu-title">Tüp Bebek Merkezi</li>
        <li><a href="<?= BASE_URL ?>detay/tup-bebek">Tüp Bebek Süreci</a></li>
        <li><a href="<?= BASE_URL ?>kisirlik-tedavisi">Kısırlık Tedavisi</a></li>
        <li><a href="<?= BASE_URL ?>tup-bebek-fiyatlari">Tüp Bebek Fiyatları ve SGK</a></li>
        <li><a href="<?= BASE_URL ?>bebeklerimiz">Bebeklerimiz</a></li>
        <li><a href="<?= BASE_URL ?>tup-bebek-tedavi-asamalari" onclick="toggleSidebar()">Tüp Bebek Tedavi Aşamaları</a></li>
        
        <li class="menu-title">Diğer</li>
        <li><a href="<?= BASE_URL ?>#istatistikler" onclick="toggleSidebar()">İstatistikler</a></li>
        <li><a href="<?= BASE_URL ?>sss" onclick="toggleSidebar()">Sıkça Sorulan Sorular</a></li>
        <li><a href="<?= BASE_URL ?>#galeri" onclick="toggleSidebar()">Galeri</a></li>
        <li><a href="<?= BASE_URL ?>iletisim">İletişim</a></li>
    </ul>
</nav>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebarMenu');
    const overlay = document.getElementById('sidebarOverlay');
    const burger = document.getElementById('burgerBtn');
    
    if(sidebar) sidebar.classList.toggle('active');
    if(overlay) overlay.classList.toggle('active');
    if(burger) burger.classList.toggle('open');
}
</script>
<main id="icerik">
