<?php
// ----- VERİTABANI BAĞLANTI BİLGİLERİNİZİ GİRİN -----
$sunucu = "sql204.infinityfree.com";
$kullanici_adi = "if0_39706147"; // Kendi kullanıcı adınız
$sifre = "XXrDDNgtRd8kmYw";           // Kendi şifreniz
$veritabani_adi = "if0_39706147_konumlar"; // Kendi veritabanı adınız
// ----------------------------------------------------

// Bağlantıyı oluştur
$conn = new mysqli($sunucu, $kullanici_adi, $sifre, $veritabani_adi);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
  header('Content-Type: application/json');
  http_response_code(500);
  echo json_encode(['success' => false, 'hata' => 'Veritabanı bağlantı hatası']);
  exit();
}

// JavaScript'ten gönderilen JSON verisini al ve PHP dizisine çevir
$data = json_decode(file_get_contents('php://input'), true);

$subeId = $data['id'] ?? 0;
$yeniDurum = $data['durum'] ?? false;

// Gelen verinin geçerli olup olmadığını kontrol et
if ($subeId > 0) {
    // SQL Injection saldırılarını önlemek için Prepared Statements kullanıyoruz (ÇOK ÖNEMLİ!)
    $stmt = $conn->prepare("UPDATE subeler SET ziyaret_edildi = ? WHERE id = ?");
    
    // Değişkenleri sorguya bağla. 'ii' -> integer, integer
    $stmt->bind_param("ii", $yeniDurum, $subeId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'hata' => 'Sorgu çalıştırılamadı.']);
    }
    $stmt->close();
} else {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'hata' => 'Geçersiz şube ID.']);
}

$conn->close();
?>