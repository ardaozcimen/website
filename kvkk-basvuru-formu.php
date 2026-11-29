<?php 
$seo_title = 'KVKK Başvuru Formu | Konya Novafertil';
$seo_desc = "Kişisel verilerinizle ilgili haklarınızı kullanmak için Konya Novafertil Tüp Bebek Merkezi KVKK başvuru formu.";
include 'includes/header.php'; 
include 'includes/sidebar.php'; 

// ======================================================
// Google reCAPTCHA v3 Anahtarları
// Site Key: Forma gömülecek açık anahtar
// Secret Key: Sunucu tarafında doğrulama için gizli anahtar
// ======================================================
$recaptcha_site_key = '6LdHimktAAAAAI3KzS8xmPl74a8uc8v5cV4jhuea';
// Gizli anahtar config.php içinde RECAPTCHA_SECRET_KEY olarak durur (GitHub'a gönderilmez)
if (!defined('RECAPTCHA_SECRET_KEY') && file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}
$recaptcha_secret_key = defined('RECAPTCHA_SECRET_KEY') ? RECAPTCHA_SECRET_KEY : '';

// ======================================================
// T.C. Kimlik Numarası Doğrulama Fonksiyonu (PHP)
// Standart 11 haneli TC Kimlik algoritması:
// - 11 haneden oluşmalıdır
// - İlk hane 0 olamaz
// - 10. hane: ((d1+d3+d5+d7+d9)*7 - (d2+d4+d6+d8)) mod 10
// - 11. hane: (d1+d2+d3+...+d10) mod 10
// ======================================================
function tcKimlikDogrula($tc) {
    // Sadece rakamlardan oluşmalı ve tam 11 hane olmalı
    if (!preg_match('/^[1-9][0-9]{10}$/', $tc)) {
        return false;
    }

    $digits = array_map('intval', str_split($tc));

    // 10. hane kontrolü
    $oddSum  = $digits[0] + $digits[2] + $digits[4] + $digits[6] + $digits[8]; // Tek sıradakiler (1,3,5,7,9)
    $evenSum = $digits[1] + $digits[3] + $digits[5] + $digits[7];              // Çift sıradakiler (2,4,6,8)
    $check10 = ($oddSum * 7 - $evenSum) % 10;
    if ($check10 < 0) $check10 += 10; // Negatif mod düzeltmesi
    if ($check10 !== $digits[9]) {
        return false;
    }

    // 11. hane kontrolü
    $sumFirst10 = 0;
    for ($i = 0; $i < 10; $i++) {
        $sumFirst10 += $digits[$i];
    }
    if (($sumFirst10 % 10) !== $digits[10]) {
        return false;
    }

    return true;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad = htmlspecialchars(trim($_POST['ad_soyad'] ?? ''));
    $tc_kimlik = htmlspecialchars(trim($_POST['tc_kimlik'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $telefon = htmlspecialchars(trim($_POST['telefon'] ?? ''));
    $talep = htmlspecialchars(trim($_POST['talep'] ?? ''));
    $recaptcha_token = $_POST['g-recaptcha-response'] ?? '';

    // --- 1) Google reCAPTCHA v3 Doğrulaması ---
    $recaptcha_ok = false;
    if (!empty($recaptcha_token)) {
        $verify_url = 'https://www.google.com/recaptcha/api/siteverify';
        $verify_data = [
            'secret'   => $recaptcha_secret_key,
            'response' => $recaptcha_token,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];

        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($verify_data)
            ]
        ];
        $context = stream_context_create($options);
        $verify_response = file_get_contents($verify_url, false, $context);
        $response_data = json_decode($verify_response, true);

        // success: true ve skor 0.5 üzerinde olmalı (action da kontrol edilebilir)
        if ($response_data && $response_data['success'] && ($response_data['score'] ?? 0) >= 0.5) {
            $recaptcha_ok = true;
        }
    }

    if (!$recaptcha_ok) {
        $error = 'Bot doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyiniz.';
    } elseif (!$ad_soyad || !$tc_kimlik || !$email || !$talep) {
        $error = 'Lütfen tüm zorunlu alanları doldurun.';
    } elseif (!tcKimlikDogrula($tc_kimlik)) {
        $error = 'Geçersiz T.C. Kimlik Numarası. Lütfen 11 haneli geçerli bir T.C. Kimlik Numarası giriniz.';
    } else {
        // Tüm doğrulamalar başarılı, e-posta gönder
        require_once 'includes/PHPMailer/Exception.php';
        require_once 'includes/PHPMailer/PHPMailer.php';
        require_once 'includes/PHPMailer/SMTP.php';

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom(SMTP_USER, 'Konya Tüp Bebek Web Sitesi');
            $mail->addAddress('nozcimendr@yahoo.com');
            $mail->addAddress('ardaozcimen@yahoo.com');
            $mail->addAddress('bilgi@novafertil.com');

            $mail->isHTML(true);
            $mail->Subject = 'Yeni KVKK Başvuru Formu Mesajı';
            
            $mail->Body = "
                <div style='font-family: Arial, sans-serif; color: #333;'>
                    <h3>Yeni KVKK Başvuru Formu Mesajı</h3>
                    <p><strong>Adınız ve Soyadınız:</strong> {$ad_soyad}</p>
                    <p><strong>T.C. Kimlik Numaranız:</strong> {$tc_kimlik}</p>
                    <p><strong>E-Posta Adresiniz:</strong> {$email}</p>
                    <p><strong>Telefon Numaranız:</strong> {$telefon}</p>
                    <p><strong>Talep ve Açıklamalarınız:</strong><br>" . nl2br($talep) . "</p>
                </div>
            ";

            $mail->send();
            $message = 'Başvurunuz başarıyla gönderildi. En kısa sürede değerlendirilip geri dönüş yapılacaktır.';
        } catch (Exception $e) {
            $error = 'Mesaj gönderilirken bir hata oluştu. Lütfen daha sonra tekrar deneyiniz.';
        }
    }
}
?>

<!-- Sayfa Üst Afişi -->
<div class="page-banner">
    <div class="container">
        <h1>KVKK Başvuru Formu</h1>
        <ul class="breadcrumb">
            <li><a href="<?= BASE_URL ?>">Anasayfa</a></li>
            <li>/</li>
            <li>KVKK Başvuru Formu</li>
        </ul>
    </div>
</div>

<section class="section-padding bg-white">
    <div class="container">
        <div class="contact-info-box" style="box-shadow: none; background: transparent; padding: 0;">

            <p style="color: #333; font-size: 18px; line-height: 1.8; margin-bottom: 18px;">
                6698 Sayılı Kişisel Verilerin Korunması Kanunu kapsamında bilgi talebi veya diğer haklarınızı kullanmak için aşağıdaki formu doldurarak bize iletebilirsiniz.
            </p>
            <div class="contact-form" style="margin-top: 30px;">
                <?php if ($message): ?>
                    <div style="background: rgba(46, 204, 113, 0.1); color: #2ecc71; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: 600;">
                        <?= $message ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div style="background: rgba(231, 76, 60, 0.1); color: #e74c3c; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: 600;">
                        <?= $error ?>
                    </div>
                <?php endif; ?>
                <form id="kvkkForm" action="" method="POST" style="display: flex; flex-direction: column; gap: 15px; max-width: 600px;">
                    <div class="form-group">
                        <label for="ad_soyad" style="font-weight: 600; margin-bottom: 5px; display: block;">Adınız ve Soyadınız *</label>
                        <input type="text" id="ad_soyad" name="ad_soyad" class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                    <div class="form-group">
                        <label for="tc_kimlik" style="font-weight: 600; margin-bottom: 5px; display: block;">T.C. Kimlik Numaranız *</label>
                        <input type="text" id="tc_kimlik" name="tc_kimlik" class="form-control" required 
                               inputmode="numeric" pattern="[0-9]{11}" maxlength="11" 
                               placeholder="Örn: 12345678901"
                               autocomplete="off"
                               style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; letter-spacing: 1px;">
                        <small id="tc_feedback" style="display: none; margin-top: 5px; font-size: 13px;"></small>
                    </div>
                    <div class="form-group">
                        <label for="email" style="font-weight: 600; margin-bottom: 5px; display: block;">E-Posta Adresiniz *</label>
                        <input type="email" id="email" name="email" class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                    <div class="form-group">
                        <label for="telefon" style="font-weight: 600; margin-bottom: 5px; display: block;">Telefon Numaranız</label>
                        <input type="text" id="telefon" name="telefon" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    </div>
                    <div class="form-group">
                        <label for="talep" style="font-weight: 600; margin-bottom: 5px; display: block;">Talep ve Açıklamalarınız *</label>
                        <textarea id="talep" name="talep" class="form-control" rows="5" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;"></textarea>
                    </div>

                    <!-- reCAPTCHA v3 gizli token alanı -->
                    <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response">

                    <button type="submit" id="kvkkSubmitBtn" class="btn-primary" style="padding: 15px 30px; font-size: 16px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">Formu Gönder</button>
                    
                    <p style="font-size: 12px; color: #999; margin-top: 5px;">
                        Bu site Google reCAPTCHA ile korunmaktadır. 
                        <a href="https://policies.google.com/privacy" target="_blank" style="color: #888;">Gizlilik Politikası</a> ve 
                        <a href="https://policies.google.com/terms" target="_blank" style="color: #888;">Kullanım Şartları</a> geçerlidir.
                    </p>
                </form>

                <!-- Google reCAPTCHA v3 Script -->
                <script src="https://www.google.com/recaptcha/api.js?render=<?= htmlspecialchars($recaptcha_site_key) ?>"></script>
                <script>
                // ======================================================
                // T.C. Kimlik Numarası Doğrulama (JavaScript - Client)
                // ======================================================
                function tcKimlikDogrula(tc) {
                    if (!/^[1-9][0-9]{10}$/.test(tc)) return false;

                    var d = tc.split('').map(Number);

                    // 10. hane: ((d1+d3+d5+d7+d9)*7 - (d2+d4+d6+d8)) mod 10
                    var oddSum  = d[0] + d[2] + d[4] + d[6] + d[8];
                    var evenSum = d[1] + d[3] + d[5] + d[7];
                    var check10 = (oddSum * 7 - evenSum) % 10;
                    if (check10 < 0) check10 += 10;
                    if (check10 !== d[9]) return false;

                    // 11. hane: (d1+d2+...+d10) mod 10
                    var sumFirst10 = 0;
                    for (var i = 0; i < 10; i++) sumFirst10 += d[i];
                    if ((sumFirst10 % 10) !== d[10]) return false;

                    return true;
                }

                // ======================================================
                // TC Kimlik Input Kısıtlamaları ve Anlık Doğrulama
                // ======================================================
                (function() {
                    var tcInput = document.getElementById('tc_kimlik');
                    var feedback = document.getElementById('tc_feedback');
                    if (!tcInput) return;

                    // Sadece rakam girişine izin ver (harf ve özel karakter engelle)
                    tcInput.addEventListener('input', function(e) {
                        // Rakam olmayan her şeyi temizle
                        this.value = this.value.replace(/[^0-9]/g, '');
                        
                        // 11 hane sınırı
                        if (this.value.length > 11) {
                            this.value = this.value.slice(0, 11);
                        }

                        // Anlık geri bildirim
                        if (this.value.length === 0) {
                            feedback.style.display = 'none';
                            tcInput.style.borderColor = '#ccc';
                        } else if (this.value.length < 11) {
                            feedback.style.display = 'block';
                            feedback.textContent = (11 - this.value.length) + ' hane daha giriniz.';
                            feedback.style.color = '#888';
                            tcInput.style.borderColor = '#ccc';
                        } else if (this.value.length === 11) {
                            if (tcKimlikDogrula(this.value)) {
                                feedback.style.display = 'block';
                                feedback.textContent = '✓ Geçerli T.C. Kimlik Numarası';
                                feedback.style.color = '#2ecc71';
                                tcInput.style.borderColor = '#2ecc71';
                            } else {
                                feedback.style.display = 'block';
                                feedback.textContent = '✗ Geçersiz T.C. Kimlik Numarası';
                                feedback.style.color = '#e74c3c';
                                tcInput.style.borderColor = '#e74c3c';
                            }
                        }
                    });

                    // Yapıştırma (paste) sırasında da temizle
                    tcInput.addEventListener('paste', function(e) {
                        var self = this;
                        setTimeout(function() {
                            self.value = self.value.replace(/[^0-9]/g, '').slice(0, 11);
                            self.dispatchEvent(new Event('input'));
                        }, 10);
                    });

                    // Belirli tuşları engelle (e, E, +, -, ., virgül vb.)
                    tcInput.addEventListener('keypress', function(e) {
                        if (!/[0-9]/.test(e.key) && e.key !== 'Backspace' && e.key !== 'Delete' && e.key !== 'Tab' && e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') {
                            e.preventDefault();
                        }
                    });
                })();

                // ======================================================
                // Form Gönderimi: reCAPTCHA Token + TC Doğrulama
                // ======================================================
                document.getElementById('kvkkForm').addEventListener('submit', function(e) {
                    e.preventDefault();
                    var form = this;
                    var tcVal = document.getElementById('tc_kimlik').value;

                    // Client-side TC Kimlik doğrulama
                    if (!tcKimlikDogrula(tcVal)) {
                        var feedback = document.getElementById('tc_feedback');
                        feedback.style.display = 'block';
                        feedback.textContent = '✗ Lütfen geçerli bir T.C. Kimlik Numarası giriniz.';
                        feedback.style.color = '#e74c3c';
                        document.getElementById('tc_kimlik').style.borderColor = '#e74c3c';
                        document.getElementById('tc_kimlik').focus();
                        return;
                    }

                    // reCAPTCHA v3 token al ve formu gönder
                    var submitBtn = document.getElementById('kvkkSubmitBtn');
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Gönderiliyor...';

                    grecaptcha.ready(function() {
                        grecaptcha.execute('<?= htmlspecialchars($recaptcha_site_key) ?>', {action: 'kvkk_form'}).then(function(token) {
                            document.getElementById('g-recaptcha-response').value = token;
                            form.submit();
                        }).catch(function() {
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Formu Gönder';
                            alert('Bot doğrulaması yüklenemedi. Lütfen sayfayı yenileyip tekrar deneyin.');
                        });
                    });
                });
                </script>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
