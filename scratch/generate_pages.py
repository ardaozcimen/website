import os

base_path = "/Applications/XAMPP/xamppfiles/htdocs/konyatupbebek"
scratch_path = os.path.join(base_path, "scratch")

template_start = """<?php 
$seo_title = '{escaped_title} | Konya Novafertil Tüp Bebek Merkezi';
$seo_desc = '{escaped_title} hakkında detaylı bilgi.';
include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<!-- Sayfa Üst Afişi -->
<div class="page-banner">
    <div class="container">
        <h1>{title}</h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li>{title}</li>
        </ul>
    </div>
</div>

<section class="section-padding bg-white">
    <div class="container">
        <div class="contact-info-box" style="box-shadow: none; background: transparent; padding: 0;">
"""

template_end = """
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
"""

files = [
    ("laboratuvarlarimiz.php", "laboratuvarimiz.txt", "Laboratuvarlarımız"),
    ("novafertile-gelirken.php", "novafertile-gelirken.txt", "Novafertil'e Gelirken"),
    ("kvkk-ve-gizlilik-politikasi.php", "kisisel-verilerin-korunmasi-ve-gizlilik-politikasi.txt", "KVKK ve Gizlilik Politikası"),
    ("kisisel-verilerin-islenmesi-aydinlatma-metni.php", "kisisel-verilerin-islenmesi-aydinlatma-metni.txt", "Kişisel Verilerin İşlenmesi Aydınlatma Metni"),
]

headers = [
    "Ne zaman Gelmelisiniz?",
    "Neler Getirmeniz Gerekiyor?",
    "Tedavi Süreniz Ne Olacak?",
    "Androloji Laboratuvarımız",
    "Kryo Laboratuvarımız",
    "Tüp Bebek Laboratuvarımız",
    "GENEL AÇIKLAMALAR",
    "1. Kişisel Verilerin Elde Edilmesi, İşlenmesi ve İşleme Amaçları",
    "2. Kişisel Verilerin Aktarılması",
    "3. Kişisel Veri Elde Etmenin Yöntemi ve Hukuki Sebebi",
    "4. Kişisel Verilerin Korunmasına Yönelik Haklarınız",
    "5. Veri Güvenliği",
    "6. Şikayet ve İletişim"
]

for php_file, txt_file, default_title in files:
    try:
        with open(os.path.join(scratch_path, txt_file), 'r', encoding='utf-8') as f:
            lines = f.readlines()
            
        content = ""
        for line in lines:
            line = line.strip()
            if not line: continue
            if line in ['Paylaş', 'Twitter', 'Facebook', 'Yanıtla', 'Bir yanıt yazın', 'Yanıtı iptal et', 'E-posta adresiniz yayınlanmayacak.', 'Gerekli alanlar', '*', 'ile işaretlenmişlerdir', 'Beni yeni yazılarda e-posta ile bilgilendir.', 'Δ', '3 Yorumlar', '2 Yorumlar']:
                break
                
            if line in headers:
                content += f"            <h3 style=\"color: var(--primary-color); margin-top: 30px; margin-bottom: 15px;\">{line}</h3>\n"
            else:
                content += f"            <p style=\"color: #333; font-size: 18px; line-height: 1.8; margin-bottom: 18px;\">{line}</p>\n"
                
        escaped_title = default_title.replace("'", "\\'")
        full_content = template_start.format(title=default_title, escaped_title=escaped_title) + content + template_end
        
        with open(os.path.join(base_path, php_file), 'w', encoding='utf-8') as out_f:
            out_f.write(full_content)
        print(f"Generated {php_file}")
    except Exception as e:
        print(f"Failed to generate {php_file}: {e}")

