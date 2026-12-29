<?php
// Veritabanı bağlantısı. Her sayfanın en başında: require 'baglanti.php';
session_start();

$host = 'localhost';
$vt   = 'galeri_db';
$kul  = 'root';   // XAMPP'ın varsayılan kullanıcısı
$sif  = '';       // XAMPP'ta varsayılan şifre boş. Gerçek sunucuda şifreyi ASLA paylaşmayın.

try {
    $db = new PDO("mysql:host=$host;dbname=$vt;charset=utf8mb4", $kul, $sif, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Veritabanına bağlanılamadı. XAMPP\'ta MySQL açık mı?');
}

// Kısa yardımcı: ekrana güvenli yazmak için
function e($metin) {
    return htmlspecialchars((string)$metin, ENT_QUOTES, 'UTF-8');
}

// Her kelimenin ilk harfini büyütür (Türkçe i/İ ve ı/I uyumlu). Örn: "renault" -> "Renault"
function bas_harf_buyut($metin) {
    $metin = preg_replace('/\s+/', ' ', trim((string)$metin));
    if ($metin === '') {
        return '';
    }
    $kelimeler = explode(' ', $metin);
    $sonuc = [];
    foreach ($kelimeler as $kelime) {
        $kucuk = mb_strtolower(str_replace(['I', 'İ'], ['ı', 'i'], $kelime), 'UTF-8');
        $ilk = mb_substr($kucuk, 0, 1, 'UTF-8');
        $kalan = mb_substr($kucuk, 1, null, 'UTF-8');
        $ilkBuyuk = ($ilk === 'i') ? 'İ' : (($ilk === 'ı') ? 'I' : mb_strtoupper($ilk, 'UTF-8'));
        $sonuc[] = $ilkBuyuk . $kalan;
    }
    return implode(' ', $sonuc);
}
