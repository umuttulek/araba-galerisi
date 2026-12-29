<?php
// Korumalı araba ekleme sayfası: yalnız giriş yapanlar görebilir.
require 'giris_kontrol.php';
$baslik = 'Araba ekle';
require 'ust.php';
?>
<div class="alert alert-success">
  <h1 class="h4 mb-1">Merhaba, <?= e($_SESSION['kadi']) ?>!</h1>
  <p class="mb-0">Bu sayfa oturumla korunuyor; yalnızca giriş yapan kullanıcılar görebilir.</p>
</div>
<div class="d-flex gap-2">
  <a class="btn btn-primary btn-sm" href="arac_ekle.php">Araba ekleme formuna git</a>
  <a class="btn btn-outline-secondary btn-sm" href="index.php">Vitrine dön</a>
</div>
<?php require 'alt.php'; ?>
