<?php
// Vitrin: herkes görebilir. str_contains + mb_strtolower ile arama ve usort ile sıralama yapar.
require 'baglanti.php';
$baslik = 'Galerideki arabalar';

$ara    = trim($_GET['ara'] ?? '');
$sirala = $_GET['sirala'] ?? '';
$izinliSiralamalar = ['fiyat', 'yil', 'marka'];
if (!in_array($sirala, $izinliSiralamalar, true)) {
    $sirala = '';
}

$arabalar = $db->query('SELECT * FROM arabalar ORDER BY eklenme DESC, id DESC')->fetchAll();

// ?ara=eg gelince yalnız marka ya da modelinde "eg" geçen arabaları filtrele
if ($ara !== '') {
    $aranan = mb_strtolower($ara, 'UTF-8');
    $arabalar = array_values(array_filter($arabalar, function ($a) use ($aranan) {
        $marka = mb_strtolower((string)$a['marka'], 'UTF-8');
        $model = mb_strtolower((string)$a['model'], 'UTF-8');
        return str_contains($marka, $aranan) || str_contains($model, $aranan);
    }));
}

// Sıralama bağlantıları: ?sirala=fiyat, ?sirala=yil, ?sirala=marka → usort ile
if ($sirala === 'fiyat') {
    usort($arabalar, fn($x, $y) => (float)$x['fiyat'] <=> (float)$y['fiyat']);
} elseif ($sirala === 'yil') {
    usort($arabalar, fn($x, $y) => (int)$y['yil'] <=> (int)$x['yil']);
} elseif ($sirala === 'marka') {
    usort($arabalar, fn($x, $y) => strcmp(
        mb_strtolower(bas_harf_buyut($x['marka']), 'UTF-8'),
        mb_strtolower(bas_harf_buyut($y['marka']), 'UTF-8')
    ));
}

function sirala_link($secim, $ara) {
    $param = [];
    if ($ara !== '') {
        $param['ara'] = $ara;
    }
    $param['sirala'] = $secim;
    return 'index.php?' . http_build_query($param);
}

require 'ust.php';
?>
<form class="d-flex gap-2 mb-3" method="get">
  <input class="form-control" name="ara" value="<?= e($ara) ?>" placeholder="Marka veya model ara (örn: eg)">
  <?php if ($sirala !== ''): ?>
    <input type="hidden" name="sirala" value="<?= e($sirala) ?>">
  <?php endif; ?>
  <button class="btn btn-primary">Ara</button>
  <?php if ($ara !== '' || $sirala !== ''): ?>
    <a class="btn btn-outline-secondary" href="index.php">Temizle</a>
  <?php endif; ?>
</form>

<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
  <span class="text-muted small">Sırala:</span>
  <a class="btn btn-sm <?= $sirala === 'fiyat' ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= e(sirala_link('fiyat', $ara)) ?>">Fiyata göre</a>
  <a class="btn btn-sm <?= $sirala === 'yil' ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= e(sirala_link('yil', $ara)) ?>">Yıla göre</a>
  <a class="btn btn-sm <?= $sirala === 'marka' ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= e(sirala_link('marka', $ara)) ?>">Markaya göre</a>
</div>

<?php if (!$arabalar): ?>
  <div class="alert alert-info">Aradığınız araba yok</div>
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
