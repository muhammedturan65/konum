<?php
// ----- VERİTABANI BAĞLANTI BİLGİLERİNİZİ GİRİN -----
$sunucu = "sql204.infinityfree.com";
$kullanici_adi = "if0_39706147"; // Kendi kullanıcı adınız
$sifre = "XXrDDNgtRd8kmYw";           // Kendi şifreniz
$veritabani_adi = "if0_39706147_konumlar"; // Kendi veritabanı adınız
// ----------------------------------------------------

// Bağlantıyı oluştur ve karakter setini ayarla
$conn = new mysqli($sunucu, $kullanici_adi, $sifre, $veritabani_adi);
$conn->set_charset("utf8mb4");

// Bağlantıyı kontrol et
if ($conn->connect_error) {
  // Hata varsa işlemi durdur ve JSON formatında hata mesajı döndür
  header('Content-Type: application/json');
  http_response_code(500); // Sunucu hatası kodu
  echo json_encode(['hata' => 'Veritabanı bağlantısı başarısız: ' . $conn->connect_error]);
  exit();
}

$sql = "SELECT id, konumAdi, adres, bolge, etiketler, ziyaret_edildi FROM subeler ORDER BY bolge, konumAdi";
$result = $conn->query($sql);

$konumlar = array();

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    // Veritabanından gelen 0 veya 1 değerini true/false'a çeviriyoruz
    $row['ziyaret_edildi'] = (bool)$row['ziyaret_edildi']; 
    $konumlar[] = $row;
  }
}

// Sonucu JSON olarak tarayıcıya gönder
header('Content-Type: application/json');
echo json_encode($konumlar);

$conn->close();
?>