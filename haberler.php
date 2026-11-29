<?php 
$seo_title = 'Haberler | Op. Dr. Necati Özçimen - Konya Tüp Bebek Merkezi';
$seo_desc = 'Op. Dr. Necati Özçimen hakkında basında çıkan haberler, tüp bebek tedavisi maliyetleri ve güncel gelişmeler.';

include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<div class="page-banner">
    <div class="container">
        <h1>Haberler</h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li>Haberler</li>
        </ul>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        
        <div class="blog-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
            <?php
            $default_image = 'uploads/konya-tup-bebek-merkezi-necati-ozcimenkonya-kadin-dogum-uzmani-kliniktup-bebek-tedavisi-ultrason-konyaPHOTO-2026-07-10-22-19-25.webp';

            function getNewsDateFromUrl($url, $default_date) {
                $cache_file = __DIR__ . '/cache/news_dates.json';
                $cache = [];
                if (file_exists($cache_file)) {
                    $cache = json_decode(file_get_contents($cache_file), true) ?: [];
                }
                
                // Use cache if it's less than 7 days old
                if (isset($cache[$url]) && (time() - $cache[$url]['timestamp']) < 604800) {
                    return $cache[$url]['date'];
                }
                
                // Fetch from URL
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64)");
                $html = curl_exec($ch);
                curl_close($ch);
                
                $date = $default_date;
                
                if ($html) {
                    if (preg_match('/<meta property="article:published_time" content="([^"]+)"/i', $html, $matches) || 
                        preg_match('/<meta name="datePublished" content="([^"]+)"/i', $html, $matches) ||
                        preg_match('/<time[^>]*datetime="([^"]+)"/i', $html, $matches)) {
                        
                        $timestamp = strtotime($matches[1]);
                        if ($timestamp) {
                            $months = [
                                'January' => 'Ocak', 'February' => 'Şubat', 'March' => 'Mart', 'April' => 'Nisan',
                                'May' => 'Mayıs', 'June' => 'Haziran', 'July' => 'Temmuz', 'August' => 'Ağustos',
                                'September' => 'Eylül', 'October' => 'Ekim', 'November' => 'Kasım', 'December' => 'Aralık'
                            ];
                            $english_date = date('d F Y', $timestamp);
                            $date = str_replace(array_keys($months), array_values($months), $english_date);
                        }
                    } elseif (preg_match('/<span class="date[^"]*">([^<]+)<\/span>/i', $html, $matches)) {
                        $date = trim(strip_tags($matches[1]));
                    }
                }
                
                // Save to cache
                if (!is_dir(__DIR__ . '/cache')) {
                    mkdir(__DIR__ . '/cache', 0777, true);
                }
                
                $cache[$url] = [
                    'date' => $date,
                    'timestamp' => time()
                ];
                file_put_contents($cache_file, json_encode($cache, JSON_PRETTY_PRINT));
                
                return $date;
            }

            $news = [
                [
                    'title' => 'Tüp bebekte yeni dönem! Genetik ayıklama kimlere uygulanıyor?',
                    'desc' => 'Tüp bebek tedavisinde embriyonun yalnızca dış görünüşünün değil, genetik yapısının da sağlıklı olması büyük önem taşıyor. Op. Dr. Necati Özçimen, genetik ayıklamalı tüp bebek olarak bilinen PGT yönteminin özellikle kalıtsal hastalık riski taşıyan, ileri anne yaşı bulunan ve tekrarlayan başarısızlık ya da düşük yaşayan çiftler açısından önemine dikkat çekti.',
                    'image' => 'https://i.konyaninsesi.com.tr/c/60/1280x720/s/dosya/haber/tup-bebekte-yeni-donem-genetik_1784642353_13Syn0.jpeg',
                    'link' => 'https://www.konyaninsesi.com.tr/tup-bebekte-yeni-donem-genetik-ayiklama-kimlere-uygulaniyor/187276/',
                    'date' => '21 Temmuz 2026'
                ],
                [
                    'title' => 'Op. Dr. Necati Özçimen tüp bebek tedavisindeki süreci anlattı',
                    'desc' => 'Tüp bebek tedavisi kaç gün sürüyor, ağrılı mı, süreç nasıl ilerliyor? Op. Dr. Necati Özçimen, tüp bebek tedavisine başlamayı düşünen çiftlerin en çok merak ettiği soruları yanıtlayarak, tedavi sürecinin aşamalarını anlattı.',
                    'image' => 'https://d.merhabahaber.com/news/1304843.jpg',
                    'link' => 'https://www.merhabahaber.com/op-dr-necati-ozcimen-tup-bebek-tedavisindeki-sureci-anlatti-1950215h.htm',
                    'date' => '23 Kasım 2024'
                ],
                [
                    'title' => 'Tüp bebekte tedavi maliyetleri azalıyor',
                    'desc' => 'Tüp bebek sahibi olmak isteyenlere yönelik uygulanan tedavinin süresi azaldıkça, tedavi maliyetlerini azaltıyor. Avrupa\'ya göre tedavi masrafları çok daha uygun hale geldi.',
                    'image' => 'https://cdn.risalehaber.com/news/173531.jpg',
                    'link' => 'https://www.risalehaber.com/tup-bebekte-tedavi-maliyetleri-azaliyor-244115h.htm',
                    'date' => '21 Ağustos 2015'
                ],
                [
                    'title' => 'Tüp bebekte tedavi maliyetleri azalıyor - Milliyet',
                    'desc' => 'Medicana Konya Hastanesi Kadın Hastalıkları ve Doğum Uzmanı Operatör Doktor Necati Özçimen, tüp bebek tedavisinin yıllardır çocuk sahibi olmak isteyen çiftlerin başvurdukları ve sonuçlarıyla da sevindiren bir tedavi şekli olduğunu söyledi.',
                    'image' => 'https://image.milimaj.com/i/milliyet/75/0x0/5d9944d345d2a0b7784f8f5a.jpg',
                    'link' => 'https://www.milliyet.com.tr/yerel-haberler/konya/tup-bebekte-tedavi-maliyetleri-azaliyor-10935695',
                    'date' => '21 Ağustos 2015'
                ],
                [
                    'title' => '25 yıl sonra \'Umut\'larını kucakladılar',
                    'desc' => 'Süleyman ve Emine Koçak çifti evliliklerinin 25. yılında çocuk sahibi oldu.',
                    'image' => 'https://d.pusulahaber.com.tr/news/78347.jpg',
                    'link' => 'https://www.pusulahaber.com.tr/25-yil-sonra-umutlarini-kucakladilar-122347h.htm',
                    'date' => '10 Aralık 2014'
                ],
                [
                    'title' => 'Altın Yumurta ile 8 yıl sonra çocuk sahibi oldular',
                    'desc' => 'Konya’da çocuk sahibi olamayan ve yıllardır tedavi gören Tayfun ve Rahime Açıl çifti, 8 yıl sonra oluşturulan Altın yumurta ile çocuk sahibi olmanın mutluluğunu yaşıyor.',
                    'image' => 'https://image.milimaj.com/i/milliyet/75/0x0/5d95ddb945d2a0b778309422.jpg',
                    'link' => 'https://www.milliyet.com.tr/yerel-haberler/konya/altin-yumurta-ile-8-yil-sonra-cocuk-sahibi-oldular-10346746',
                    'date' => '21 Ağustos 2014'
                ],
                [
                    'title' => 'Tüp Bebekler Aynı Gün Doğdu',
                    'desc' => 'Konya\'da yıllardır çocuk sahibi olamayan 3 kadın, aynı hastanede tüp bebek yöntemiyle hamile kaldıktan sonra aynı gün doğum yaparak bebek sahibi oldu.',
                    'image' => 'https://foto.sondakika.com/haber/2014/01/22/tup-bebekler-ayni-gun-dogdu-5573633_amp.jpg',
                    'link' => 'https://www.haberler.com/tup-bebekler-ayni-gun-dogdu-5573633-haberi/',
                    'date' => '22 Ocak 2014'
                ],
                [
                    'title' => '12 kez düşükten sonra bebek sevinci',
                    'desc' => 'Konya\'da, 18 yaşında bir erkek çocuğu olduktan sonra 12 kez düşük yapan 39 yaşındaki Ayşe Duran, 13\'üncü gebeliğinde sezaryenle bir kız çocuğu dünyaya getirdi.',
                    'image' => 'https://image.hurimg.com/i/hurriyet/90/0x0/55ea6e3bf018fbb8f87f6f0d.jpg',
                    'link' => 'https://www.hurriyet.com.tr/gundem/12-kez-dusukten-sonra-bebek-sevinci-5824576',
                    'date' => '23 Ocak 2007'
                ]
            ];

            foreach ($news as $item) {
                $img_src = !empty($item['image']) ? $item['image'] : $default_image;
                
                // Fetch date dynamically
                $display_date = getNewsDateFromUrl($item['link'], $item['date']);
                
                echo "<div class='blog-card-new' style='width: 100%; margin: 0; display: flex; flex-direction: column; justify-content: space-between; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05);'>";
                echo "<div>";
                echo "<div class='blog-card-img-box' style='height: 200px; overflow: hidden;'><img src='".$img_src."' alt='".htmlspecialchars($item['title'])."' style='width: 100%; height: 100%; object-fit: cover;'></div>";
                
                echo "<div class='blog-card-body' style='padding: 20px;'>";
                echo "<span style='font-size:12px; color:#7f8c8d; display:block; margin-bottom:5px;'>📅 " . htmlspecialchars($display_date) . "</span>";
                echo "<h3 style='font-size: 18px; margin-bottom: 10px; color: var(--primary-color);'>" . htmlspecialchars($item['title']) . "</h3>";
                echo "<p style='font-size: 14px; color: #555; line-height: 1.6;'>" . htmlspecialchars($item['desc']) . "</p>";
                echo "</div>";
                echo "</div>"; // end top part

                echo "<div class='blog-card-footer' style='padding: 20px; padding-top: 0;'>";
                echo "<a href='".$item['link']."' class='btn-readmore' target='_blank' style='display: inline-block; padding: 10px 15px; background: var(--primary-color); color: #fff; border-radius: 5px; text-decoration: none; font-size: 14px; font-weight: 500;'>Haberin Tamamını Oku →</a>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
