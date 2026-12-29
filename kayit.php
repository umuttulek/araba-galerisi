<?php
// Yeni yönetici hesabı açma
require 'baglanti.php';
require 'kayit_dogrula.php';
$baslik = 'Kayıt ol';
$hatalar = [];
$bilgiNotu = '';
$hosgeldin = null;

$kadi = '';
$eposta = '';
$sifrePuan = null;
$sifreEtiket = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kadiHam = trim($_POST['kadi'] ?? '');
    $kadi    = kullanici_adi_temizle($kadiHam);
    $eposta  = eposta_temizle($_POST['eposta'] ?? '');
    $sifre   = $_POST['sifre'] ?? '';

    if ($kadiHam !== '' && $kadiHam !== $kadi) {
        $bilgiNotu = "Kullanıcı adı temizlendi: \"$kadiHam\" → \"$kadi\"";
    }

    if ($sifre !== '') {
        $sifrePuan = sifre_puani($sifre);
        $sifreEtiket = sifre_gucu_etiketi($sifrePuan);
    }

    $hatalar = kayit_hatalari($kadi, $eposta, $sifre);

    if (kullanici_adi_gecerli_mi($kadi) && kullanici_adi_alinmis_mi($db, $kadi)) {
        $hatalar[] = 'Bu kullanıcı adı alınmış.';
    }

    if (count($hatalar) === 0) {
        try {
            $ekle = $db->prepare('INSERT INTO kullanicilar (kadi, eposta, sifre) VALUES (?, ?, ?)');
            $ekle->execute([$kadi, $eposta, password_hash($sifre, PASSWORD_DEFAULT)]);
            $hosgeldin = [
                'kadi' => $kadi,
                'maskeli_eposta' => eposta_maskele($eposta),
            ];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $hatalar[] = 'Bu kullanıcı adı alınmış.';
            } else {
                throw $e;
            }
        }
    }
}

$rozetSinifi = 'bg-secondary';
$barGenislik = 0;
if ($sifrePuan !== null) {
    $barGenislik = $sifrePuan * 20;
    if ($sifreEtiket === 'Zayıf') {
        $rozetSinifi = 'bg-danger';
    } elseif ($sifreEtiket === 'Orta') {
        $rozetSinifi = 'bg-warning text-dark';
    } else {
        $rozetSinifi = 'bg-success';
    }
}

require 'ust.php';
?>
<h1>Kayıt ol</h1>

<?php if ($hosgeldin): ?>
  <div class="alert alert-success">
    <h5 class="alert-heading mb-1">Hoş geldiniz, <?= e($hosgeldin['kadi']) ?>!</h5>
    <p class="mb-2">
      Kaydınız başarıyla tamamlandı. Hesabınız <strong><?= e($hosgeldin['maskeli_eposta']) ?></strong> adresiyle oluşturuldu.
    </p>
    <a class="btn btn-sm btn-success" href="giris.php">Giriş yap</a>
  </div>
<?php endif; ?>

<?php if ($bilgiNotu): ?>
  <div class="alert alert-info py-2"><?= e($bilgiNotu) ?></div>
<?php endif; ?>

<?php foreach ($hatalar as $hata): ?>
  <div class="alert alert-danger py-2 mb-2"><?= e($hata) ?></div>
<?php endforeach; ?>

<div class="col-md-6 px-0">
  <form method="post" novalidate>
    <div class="mb-2">
      <label class="form-label mb-1" for="kadi">Kullanıcı adı</label>
      <input id="kadi" class="form-control" name="kadi" placeholder="Örn: ayse_34 (otomatik temizlenir)" value="<?= e($kadi) ?>">
    </div>
    <div class="mb-2">
      <label class="form-label mb-1" for="eposta">E-posta</label>
      <input id="eposta" class="form-control" name="eposta" type="email" placeholder="ornek@alanadi.com" value="<?= e($eposta) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label mb-1" for="sifre">Şifre</label>
      <input id="sifre" class="form-control" name="sifre" type="password" placeholder="En az 8 karakter, büyük/küçük harf, rakam ve özel karakter">
    </div>
    <button class="btn btn-primary">Kayıt ol</button>
  </form>

  <div class="card mt-3" id="sifre-gucu-kutusu">
    <div class="card-body py-2">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <span class="small fw-semibold">Şifre gücü:</span>
        <span id="sifre-gucu-etiket" class="badge <?= $rozetSinifi ?>">
          <?= $sifrePuan !== null ? e("$sifreEtiket ($sifrePuan/5)") : 'Girilmedi (0/5)' ?>
        </span>
      </div>
      <div class="progress" style="height: 8px;">
        <div id="sifre-gucu-bar" class="progress-bar <?= str_replace(' text-dark', '', $rozetSinifi) ?>" style="width: <?= $barGenislik ?>%"></div>
      </div>
      <div class="form-text mt-1">
        Ölçütler (her biri 1 puan): uzunluk ≥ 8, büyük harf, küçük harf, rakam, özel karakter.
        (0–2: Zayıf · 3–4: Orta · 5: Güçlü)
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var sifreAlani = document.getElementById('sifre');
  var etiketEl = document.getElementById('sifre-gucu-etiket');
  var barEl = document.getElementById('sifre-gucu-bar');

  function sifrePuani(s) {
    var puan = 0;
    if (s.length >= 8) puan++;
    if (/[A-ZÇĞİÖŞÜ]/.test(s)) puan++;
    if (/[a-zçğıöşü]/.test(s)) puan++;
    if (/[0-9]/.test(s)) puan++;
    if (/[^a-zA-Z0-9çğıöşüÇĞİÖŞÜ\s]/.test(s)) puan++;
    return puan;
  }

  sifreAlani.addEventListener('input', function () {
    var s = sifreAlani.value;
    if (s === '') {
      etiketEl.textContent = 'Girilmedi (0/5)';
      etiketEl.className = 'badge bg-secondary';
      barEl.style.width = '0%';
      barEl.className = 'progress-bar bg-secondary';
      return;
    }
    var puan = sifrePuani(s);
    var etiket = puan <= 2 ? 'Zayıf' : (puan <= 4 ? 'Orta' : 'Güçlü');
    var renk = puan <= 2 ? 'bg-danger' : (puan <= 4 ? 'bg-warning' : 'bg-success');

    etiketEl.textContent = etiket + ' (' + puan + '/5)';
    etiketEl.className = 'badge ' + renk + (renk === 'bg-warning' ? ' text-dark' : '');
    barEl.style.width = (puan * 20) + '%';
    barEl.className = 'progress-bar ' + renk;
  });
})();
</script>
<?php require 'alt.php'; ?>
