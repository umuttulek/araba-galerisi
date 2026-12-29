<?php
// Yeni yönetici hesabı açma
require 'baglanti.php';
require 'kayit_dogrula.php';
$baslik = 'Kayıt ol';
$hatalar = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kadi   = trim($_POST['kadi'] ?? '');
    $eposta = trim($_POST['eposta'] ?? '');
    $sifre  = $_POST['sifre'] ?? '';

    $hatalar = kayit_hatalari($kadi, $eposta, $sifre);

    if (count($hatalar) === 0) {
        $var = $db->prepare('SELECT id FROM kullanicilar WHERE kadi = ?');
        $var->execute([$kadi]);
        if ($var->fetch()) {
            $hatalar[] = 'Bu kullanıcı adı alınmış.';
        } else {
            $ekle = $db->prepare('INSERT INTO kullanicilar (kadi, eposta, sifre) VALUES (?, ?, ?)');
            $ekle->execute([$kadi, $eposta, password_hash($sifre, PASSWORD_DEFAULT)]);
            header('Location: giris.php?yeni=1');
            exit;
        }
    }
}
require 'ust.php';
?>
<h1>Kayıt ol</h1>
<?php foreach ($hatalar as $hata): ?><div class="alert alert-danger py-1"><?= e($hata) ?></div><?php endforeach; ?>
<form method="post" class="col-md-5">
  <input class="form-control mb-2" name="kadi" placeholder="Kullanıcı adı (en az 3 karakter, boşluksuz)" value="<?= e($_POST['kadi'] ?? '') ?>">
  <input class="form-control mb-2" name="eposta" type="email" placeholder="E-posta" value="<?= e($_POST['eposta'] ?? '') ?>">
  <input class="form-control mb-2" name="sifre" type="password" placeholder="Şifre (en az 6 karakter)">
  <button class="btn btn-primary">Kayıt ol</button>
</form>
<?php require 'alt.php'; ?>
