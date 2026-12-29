<?php
// Vitrin: herkes görebilir. Marka/model arama ve 3 sıralama seçeneği sunar.
require 'baglanti.php';
$baslik = 'Galerideki arabalar';

$siralaSecenekleri = [
    'yeni'         => ['etiket' => 'En yeni eklenenler',      'sql' => 'eklenme DESC, id DESC'],
    'fiyat_artan'  => ['etiket' => 'Fiyat: Ucuzdan pahalıya', 'sql' => 'fiyat ASC, id DESC'],
    'fiyat_azalan' => ['etiket' => 'Fiyat: Pahalıdan ucuza',  'sql' => 'fiyat DESC, id DESC'],
];

$ara    = trim($_GET['ara'] ?? '');
$sirala = $_GET['sirala'] ?? 'yeni';
if (!isset($siralaSecenekleri[$sirala])) {
    $sirala = 'yeni';
}
$orderBy = $siralaSecenekleri[$sirala]['sql'];

if ($ara !== '') {
    $sorgu = $db->prepare("SELECT * FROM arabalar WHERE marka LIKE ? OR model LIKE ? ORDER BY $orderBy");
    $sorgu->execute(["%$ara%", "%$ara%"]);
} else {
    $sorgu = $db->query("SELECT * FROM arabalar ORDER BY $orderBy");
}
$arabalar = $sorgu->fetchAll();

require 'ust.php';
?>
<form class="row g-2 mb-4" method="get">
  <div class="col-md-6">
    <input class="form-control" name="ara" value="<?= e($ara) ?>" placeholder="Marka veya model ara">
  </div>
  <div class="col-md-4">
    <select class="form-select" name="sirala" aria-label="Sıralama" onchange="this.form.submit()">
      <?php foreach ($siralaSecenekleri as $anahtar => $secenek): ?>
        <option value="<?= e($anahtar) ?>" <?= $sirala === $anahtar ? 'selected' : '' ?>>
          <?= e($secenek['etiket']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2 d-flex gap-2">
    <button class="btn btn-primary flex-grow-1">Ara</button>
    <?php if ($ara !== '' || $sirala !== 'yeni'): ?>
      <a class="btn btn-outline-secondary" href="index.php">Temizle</a>
    <?php endif; ?>
  </div>
</form>

<?php if (!$arabalar): ?>
  <div class="alert alert-info">Aradığınız kritere uygun araba yok.</div>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ($arabalar as $a): ?>
    <div class="col-md-4">
      <div class="card h-100">
        <?php if ($a['resim']): ?>
          <img src="<?= e($a['resim']) ?>" class="card-img-top" alt="<?= e(bas_harf_buyut($a['marka']) . ' ' . $a['model']) ?>">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?= e(bas_harf_buyut($a['marka'])) ?> <?= e($a['model']) ?></h5>
          <p class="card-text text-muted"><?= e($a['yil']) ?> · <?= number_format($a['km'], 0, ',', '.') ?> km · <?= e($a['yakit']) ?></p>
          <p class="fs-5 fw-bold"><?= number_format($a['fiyat'], 0, ',', '.') ?> ₺</p>
          <a href="arac.php?id=<?= (int)$a['id'] ?>" class="btn btn-outline-primary btn-sm">Ayrıntı</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php require 'alt.php'; ?>
