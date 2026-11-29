<?php
// Gelen isteklerin JSON olduğunu belirtiyoruz
header('Content-Type: application/json');

// Güvenlik: Sadece bu anahtarı bilen (Make.com) istek yapabilir
// Anahtar config.php içinde ADMIN_API_KEY olarak durur (GitHub'a gönderilmez)
if (file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
}
$api_key = defined('ADMIN_API_KEY') ? ADMIN_API_KEY : '';

// Gelen header'ları kontrol et
$auth_header = '';
if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $auth_header = $_SERVER['HTTP_AUTHORIZATION'];
} elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $auth_header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
} elseif (function_exists('apache_request_headers')) {
    $headers = apache_request_headers();
    $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : '';
}

if ($api_key === '' || !hash_equals($api_key, (string) $auth_header)) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Yetkisiz erisim. API Anahtari hatali."]);
    exit;
}

// Veritabanı bağlantısı
require_once '../db.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents('php://input'), true);

// 1. BLOG EKLEME (POST İsteği)
if ($method === 'POST') {
    if(isset($data['title']) && isset($data['content'])) {
        $title = $data['title'];
        $content = $data['content'];
        $seo_title = isset($data['seo_title']) ? $data['seo_title'] : '';
        $seo_desc = isset($data['seo_description']) ? $data['seo_description'] : '';
        $image_url = isset($data['image_url']) ? $data['image_url'] : ''; // Otomasyondan resim linki gelirse

        $stmt = $db->prepare("INSERT INTO blogs (title, content, seo_title, seo_description, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $content, $seo_title, $seo_desc, $image_url]);

        echo json_encode(["status" => "success", "message" => "Blog eklendi.", "id" => $db->lastInsertId()]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Baslik ve icerik zorunludur."]);
    }
} 
// 2. BLOG SİLME (DELETE İsteği)
elseif ($method === 'DELETE') {
    if(isset($data['id'])) {
        $stmt = $db->prepare("DELETE FROM blogs WHERE id = ?");
        $stmt->execute([$data['id']]);
        echo json_encode(["status" => "success", "message" => "Blog silindi."]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Silinecek ID belirtilmedi."]);
    }
}
?>