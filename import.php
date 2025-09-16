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
    die("Bağlantı hatası: " . $conn->connect_error);
}

// JSON dosyasını oku
$json_data = file_get_contents("konumlar_ilceler.json");
if ($json_data === false) {
    die("JSON dosyası okunamadı veya bulunamadı!");
}

// JSON verisini PHP dizisine çevir
$konumlar = json_decode($json_data, true);
if ($konumlar === null) {
    die("JSON formatı hatalı!");
}

// SQL Injection'a karşı %100 güvende olmak için Prepared Statement hazırla
$stmt = $conn->prepare("INSERT INTO subeler (id, konumAdi, adres, ilce) VALUES (?, ?, ?, ?)");

$basarili_sayisi = 0;
$hata_sayisi = 0;

// Her bir konum için döngü başlat
foreach ($konumlar as $konum) {
    // Değişkenleri sorguya bağla
    $stmt->bind_param("isss", $konum['id'], $konum['konumAdi'], $konum['adres'], $konum['ilce']);
    
    // Sorguyu çalıştır
    if ($stmt->execute()) {
        $basarili_sayisi++;
    } else {
        $hata_sayisi++;
        echo "Hata: " . $konum['konumAdi'] . " eklenemedi! - " . $stmt->error . "<br>";
    }
}

echo "<h2>İçe Aktarma Tamamlandı!</h2>";
echo "Başarıyla eklenen konum sayısı: " . $basarili_sayisi . "<br>";
echo "Hata alınan konum sayısı: " . $hata_sayisi . "<br>";

$stmt->close();
$conn->close();
?>