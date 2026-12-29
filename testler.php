<?php
// Projedeki her fonksiyon için en az iki doğrulama testi çalıştırır.
require 'baglanti.php';
require 'kayit_dogrula.php';
require 'arac_dogrula.php';

$baslik = 'Fonksiyon Testleri';
$sonuclar = [];

function test_ekle(array &$sonuclar, $fonksiyon, $aciklama, $kosul) {
    $sonuclar[] = [
        'fonksiyon' => $fonksiyon,
        'aciklama'  => $aciklama,
        'gecti'     => (bool)$kosul,
    ];
}

// 1. e()
test_ekle($sonuclar, 'e()', 'HTML etiketlerini güvenli kaçış yapar', e('<script>alert(1)</script>') === '&lt;script&gt;alert(1)&lt;/script&gt;');
test_ekle($sonuclar, 'e()', 'Çift ve tek tırnakları dönüştürür', e('"Renault" \'Clio\'') === '&quot;Renault&quot; &#039;Clio&#039;');

// 2. bas_harf_buyut()
test_ekle($sonuclar, 'bas_harf_buyut()', '"renault" markasını "Renault" yapar', bas_harf_buyut('renault') === 'Renault');
test_ekle($sonuclar, 'bas_harf_buyut()', 'Çok kelimeli ve Türkçe baş harfleri büyütür ("istanbul" → "İstanbul")', bas_harf_buyut('  istanbul   alfa  ') === 'İstanbul Alfa');

// 3. bos_mu()
test_ekle($sonuclar, 'bos_mu()', 'Yalnız boşluk içeren metni boş sayar', bos_mu('   ') === true);
test_ekle($sonuclar, 'bos_mu()', 'Dolu metin için false döndürür', bos_mu('ayse34') === false);

// 4. kullanici_adi_temizle()
test_ekle($sonuclar, 'kullanici_adi_temizle()', '" Ayse34 " ve "AYSE34" aynı değere ("ayse34") temizlenir', kullanici_adi_temizle(' Ayse34 ') === 'ayse34' && kullanici_adi_temizle('AYSE34') === 'ayse34');
test_ekle($sonuclar, 'kullanici_adi_temizle()', 'Türkçe harf, boşluk ve özel simgeleri temizler ("  Ayşe_34! " → "ayse_34")', kullanici_adi_temizle('  Ayşe_34! ') === 'ayse_34');

// 5. kullanici_adi_gecerli_mi()
test_ekle($sonuclar, 'kullanici_adi_gecerli_mi()', 'Geçerli kullanıcı adını ("ayse_34") kabul eder', kullanici_adi_gecerli_mi('ayse_34') === true);
test_ekle($sonuclar, 'kullanici_adi_gecerli_mi()', 'Kısa ("ab") veya boşluklu ("ay se") kullanıcı adını reddeder', kullanici_adi_gecerli_mi('ab') === false && kullanici_adi_gecerli_mi('ay se') === false);

// 6. eposta_temizle()
test_ekle($sonuclar, 'eposta_temizle()', 'Boşlukları siler ve küçük harfe çevirir', eposta_temizle('  AYSE@Ornek.COM  ') === 'ayse@ornek.com');
test_ekle($sonuclar, 'eposta_temizle()', 'Zaten temiz e-postayı korur', eposta_temizle('ali@test.com') === 'ali@test.com');

// 7. eposta_gecerli_mi()
test_ekle($sonuclar, 'eposta_gecerli_mi()', 'Geçerli e-postayı kabul eder', eposta_gecerli_mi('ayse@ornek.com') === true);
test_ekle($sonuclar, 'eposta_gecerli_mi()', '"ayse@" ve "ayse@hatali" adreslerini reddeder', eposta_gecerli_mi('ayse@') === false && eposta_gecerli_mi('ayse@hatali') === false);

// 8. sifre_puani()
test_ekle($sonuclar, 'sifre_puani()', 'Zayıf şifre ("12345") için 1 puan döndürür', sifre_puani('12345') === 1);
test_ekle($sonuclar, 'sifre_puani()', 'Orta şifre ("araba123") için 3 puan döndürür', sifre_puani('araba123') === 3);
test_ekle($sonuclar, 'sifre_puani()', 'Güçlü şifre ("Araba2026!") için 5 puan döndürür', sifre_puani('Araba2026!') === 5);

// 9. sifre_gucu_etiketi()
test_ekle($sonuclar, 'sifre_gucu_etiketi()', '0–2 puan için "Zayıf", 3–4 puan için "Orta" döndürür', sifre_gucu_etiketi(2) === 'Zayıf' && sifre_gucu_etiketi(3) === 'Orta');
test_ekle($sonuclar, 'sifre_gucu_etiketi()', '5 puan için "Güçlü" döndürür', sifre_gucu_etiketi(5) === 'Güçlü');

// 10. sifre_gecerli_mi()
test_ekle($sonuclar, 'sifre_gecerli_mi()', 'Tüm ölçütleri karşılayan şifreyi ("Araba2026!") kabul eder', sifre_gecerli_mi('Araba2026!') === true);
test_ekle($sonuclar, 'sifre_gecerli_mi()', 'Harfsiz ("12345678!") veya rakamsız ("SadeceHarf!") şifreyi reddeder', sifre_gecerli_mi('12345678!') === false && sifre_gecerli_mi('SadeceHarf!') === false);

// 11. eposta_maskele()
test_ekle($sonuclar, 'eposta_maskele()', '"ayse.yilmaz@ornek.com" → "ay*********@ornek.com"', eposta_maskele('ayse.yilmaz@ornek.com') === 'ay*********@ornek.com');
test_ekle($sonuclar, 'eposta_maskele()', 'Kısa yerel adı ("ab@x.com" → "a*@x.com") doğru maskeler', eposta_maskele('ab@x.com') === 'a*@x.com');

// 12. kayit_hatalari()
test_ekle($sonuclar, 'kayit_hatalari()', 'Uygun kayıtta boş dizi döndürür', kayit_hatalari('ayse_34', 'ayse@ornek.com', 'Araba2026!') === []);
test_ekle($sonuclar, 'kayit_hatalari()', 'Üç hatalı alanda 3 hatayı tek dizide döndürür', count(kayit_hatalari('a', 'ayse@', '123')) === 3);

// 13. uye_bul()
$bulunanUye = uye_bul($db, '  Ayşe_34! ');
test_ekle($sonuclar, 'uye_bul()', 'Kayıtlı üyeyi ("  Ayşe_34! ") temizleyip bulur', is_array($bulunanUye) && $bulunanUye['kadi'] === 'ayse_34');
test_ekle($sonuclar, 'uye_bul()', 'Kayıtlı olmayan üye için false döndürür', uye_bul($db, 'olmayan_uye_9999') === false);

// 14. kullanici_adi_alinmis_mi()
test_ekle($sonuclar, 'kullanici_adi_alinmis_mi()', 'Kayıtlı kullanıcı adı ("AYSE_34") için true döndürür', kullanici_adi_alinmis_mi($db, 'AYSE_34') === true);
test_ekle($sonuclar, 'kullanici_adi_alinmis_mi()', 'Alınmamış kullanıcı adı için false döndürür', kullanici_adi_alinmis_mi($db, 'bos_kullanici_9999') === false);

// 15. arac_al_ve_dogrula()
$h1 = [];
$arac1 = arac_al_ve_dogrula([
    'marka' => 'renault', 'model' => 'Clio', 'yil' => 2020, 'km' => 45000,
    'yakit' => 'Benzin', 'fiyat' => 850000, 'resim' => '', 'aciklama' => 'Temiz',
], $h1);
test_ekle($sonuclar, 'arac_al_ve_dogrula()', 'Geçerli aracı hatasız alır ve markayı "Renault" yapar', $h1 === [] && $arac1['marka'] === 'Renault');

$h2 = [];
arac_al_ve_dogrula([
    'marka' => '', 'model' => '', 'yil' => 1900, 'km' => -10,
    'yakit' => 'Bilinmiyor', 'fiyat' => 0, 'resim' => 'ftp://yanlis', 'aciklama' => '',
], $h2);
test_ekle($sonuclar, 'arac_al_ve_dogrula()', 'Geçersiz araç alanlarında tüm hataları toplar', count($h2) === 6);

$toplam = count($sonuclar);
$gecen  = count(array_filter($sonuclar, fn($s) => $s['gecti']));
$hepsiGecti = ($toplam === $gecen);

require 'ust.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Fonksiyon Testleri</h1>
  <span class="badge fs-6 <?= $hepsiGecti ? 'bg-success' : 'bg-danger' ?>">
    <?= $hepsiGecti ? '✓' : '✗' ?> <?= $gecen ?> / <?= $toplam ?> geçti
  </span>
</div>

<div class="alert <?= $hepsiGecti ? 'alert-success' : 'alert-danger' ?> py-2">
  <?= $hepsiGecti
      ? "✓ Tüm fonksiyon testleri başarıyla geçti ($gecen/$toplam)."
      : "✗ Bazı testler başarısız oldu ($gecen/$toplam)." ?>
</div>

<table class="table table-sm table-striped table-bordered bg-white align-middle">
  <thead class="table-dark">
    <tr>
      <th style="width: 48px;">#</th>
      <th>Fonksiyon</th>
      <th>Test</th>
      <th class="text-center" style="width: 90px;">Sonuç</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($sonuclar as $i => $s): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><code><?= e($s['fonksiyon']) ?></code></td>
        <td><?= e($s['aciklama']) ?></td>
        <td class="text-center">
          <?php if ($s['gecti']): ?>
            <span class="badge bg-success">✓</span>
          <?php else: ?>
            <span class="badge bg-danger">✗</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require 'alt.php'; ?>
