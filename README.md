# 🚗 Araba Galerisi

PHP (PDO), MySQL ve Bootstrap 5 kullanılarak geliştirilmiş basit bir araba galerisi vitrin ve yönetim paneli uygulamasıdır.

## Özellikler

- **Vitrin, Arama & Sıralama:** Ziyaretçiler galerideki tüm araçları listeleyebilir, marka veya modele göre arama yapabilir (`str_contains` + `mb_strtolower`, örn. `?ara=eg`) ve 3 bağlantıyla (`?sirala=fiyat`, `?sirala=yil`, `?sirala=marka` — `usort`) sıralayabilir (`index.php`).
- **Araç Detay Sayfası:** Seçilen aracın yıl, kilometre, yakıt türü, fiyat, fotoğraf ve açıklama bilgilerini görüntüler (`arac.php`).
- **Üyelik Sistemi:** Yönetici hesabı oluşturma (`kayit.php`), oturum açma (`giris.php`) ve çıkış yapma (`cikis.php`).
- **Yönetim Paneli (CRUD):** Giriş yapmış kullanıcılar yeni araç ekleyebilir, mevcut araçları düzenleyebilir ve silebilir (`yonetim.php`, `arac_ekle.php`, `arac_duzenle.php`, `arac_sil.php`).
- **Merkezi Form Doğrulama ve Şifre Gücü Ölçer:**
  - Kayıt formu alanları `kayit_dogrula.php` içindeki fonksiyonlarla temizlenir ve denetlenir (`kullanici_adi_temizle()`, `eposta_temizle()`, `sifre_puani()`, `eposta_maskele()`, `kayit_hatalari()`); tüm hatalar kullanıcıya tek seferde gösterilir.
  - `sifre_puani($s)` fonksiyonu 5 ölçüt için birer puan verir (uzunluk ≥ 8, büyük harf, küçük harf, rakam, özel karakter) ve formun altında **Zayıf (0–2) / Orta (3–4) / Güçlü (5)** göstergesi canlı ve sunucu taraflı olarak güncellenir.
  - Başarılı kayıt sonrası kullanıcı maskeli e-posta adresiyle (`ay*********@ornek.com`) karşılanır.
  - Araç formu alanları `arac_dogrula.php` içindeki `arac_al_ve_dogrula()` fonksiyonuyla temizlenir ve doğrulanır.

## Kullanılan Teknolojiler

- **PHP 8+** (`str_contains`, PDO)
- **MySQL / MariaDB** (`utf8mb4_turkish_ci`)
- **Bootstrap 5.3** (CDN)
- **XAMPP** (yerel geliştirme ortamı)

## Kurulum (XAMPP)

1. **Projeyi indirin** ve XAMPP'ın `htdocs` klasörüne yerleştirin:
   ```bash
   git clone https://github.com/umuttulek/araba-galerisi.git C:\xampp\htdocs\araba-galerisi
   ```
2. **XAMPP Control Panel** üzerinden **Apache** ve **MySQL** servislerini başlatın.
3. **Veritabanını oluşturun:**
   - Tarayıcıda `http://localhost/phpmyadmin` adresini açın.
   - **SQL** sekmesine `veritabani.sql` dosyasının içeriğini yapıştırıp çalıştırın.
   - Bu işlem `galeri_db` veritabanını, `kullanicilar` ve `arabalar` tablolarını ve 9 örnek aracı oluşturur.
4. **Veritabanı ayarlarını kontrol edin:**
   - Varsayılan bağlantı `baglanti.php` içinde `localhost`, kullanıcı `root`, şifre boş (`''`) olarak tanımlıdır. Farklı bir ortamda bu değerleri güncelleyin.
5. **Uygulamayı açın:**
   - Tarayıcıdan `http://localhost/araba-galerisi/` adresine gidin.
   - Sağ üstten **Kayıt ol** bağlantısıyla yeni bir hesap açıp giriş yaparak **Yönetim** panelini kullanabilirsiniz.

## Dosya Yapısı

| Dosya | Açıklama |
| --- | --- |
| `baglanti.php` | PDO veritabanı bağlantısı, `session_start()` ve XSS kaçış yardımcısı `e()` |
| `veritabani.sql` | `galeri_db` veritabanı şeması ve örnek araç kayıtları |
| `ust.php` / `alt.php` | Ortak sayfa üst menüsü (Bootstrap 5) ve sayfa sonu |
| `index.php` | Vitrin sayfası ve marka/model arama (`LIKE`) |
| `arac.php` | Tekil araç detay sayfası (`?id=`) |
| `kayit.php` | Yeni yönetici hesabı oluşturma (`password_hash`) |
| `kayit_dogrula.php` | Kullanıcı adı temizleme, e-posta/güçlü şifre denetimi, `sifre_puani($s)`, `eposta_maskele()` ve `kayit_hatalari()` |
| `giris.php` | Kullanıcı girişi (`password_verify`, `$_SESSION`) |
| `giris_kontrol.php` | Oturum kontrolü; giriş yoksa `giris.php` sayfasına yönlendirir |
| `cikis.php` | Oturumu sonlandırır |
| `yonetim.php` | Araç listesi, ekleme, düzenleme ve silme ekranı |
| `arac_form.php` | Araç ekleme ve düzenleme için ortak form |
| `arac_dogrula.php` | Araç form verilerini temizleme ve doğrulama (`arac_al_ve_dogrula()`) |
| `araba_ekle.php` | Oturumla korunan karşılama sayfası (yalnız giriş yapanlara `"Merhaba, <kadi>!"` gösterir) |
| `arac_ekle.php` | Yeni araç kaydı (`INSERT`) |
| `arac_duzenle.php` | Mevcut aracı güncelleme (`SELECT` + `UPDATE`) |
| `arac_sil.php` | Araç silme (`DELETE`, yalnızca `POST` isteği kabul eder) |
| `testler.php` | Projedeki her fonksiyon için en az 2 test çalıştıran doğrulama sayfası (`31 / 31 ✓`) |

## Güvenlik ve Doğrulama Notları

- Tüm SQL sorguları SQL enjeksiyonuna karşı PDO prepared statements (`prepare` / `execute`) ile çalıştırılır.
- Şifreler düz metin olarak saklanmaz; `password_hash()` ile özetlenir ve `password_verify()` ile doğrulanır.
- Giriş sonrası oturum sabitlemeye karşı `session_regenerate_id(true)` çağrılır.
- Ekrana yazdırılan kullanıcı verileri `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`) fonksiyonundan geçirilir.
- Araç silme işlemi yalnızca `POST` isteğiyle gerçekleştirilir.

## Kayıt Formu Denemeleri

`kayit_dogrula.php` içindeki `sifre_puani($s)` fonksiyonu aşağıdaki 5 ölçütün her biri için 1 puan verir:
1. Uzunluk ≥ 8 karakter
2. Büyük harf (`A-Z`, `ÇĞİÖŞÜ`)
3. Küçük harf (`a-z`, `çğıöşü`)
4. Rakam (`0-9`)
5. Özel karakter (`!`, `@`, `#`, `.`, vb.)

Formun altında puana göre **Zayıf (0–2)**, **Orta (3–4)** veya **Güçlü (5)** göstergesi yer alır.

### 1. Deneme — Kısa kullanıcı adı, geçersiz e-posta ve Zayıf şifre (`1/5`)
- **Girdi:** Kullanıcı adı `a!`, e-posta `yanlis-eposta`, şifre `12345`
- **Sonuç:** Kullanıcı adı `"a"` olarak temizlenir; üç alandaki tüm hatalar tek seferde listelenir ve şifre gücü **Zayıf (1/5)** olarak gösterilir.

![Deneme 1 - Zayıf şifre ve çoklu doğrulama hataları](screenshots/deneme-1-zayif.png)

### 2. Deneme — Kullanıcı adı temizleme ve Orta seviye şifre (`3/5`)
- **Girdi:** Kullanıcı adı `  Mehmet 06  `, e-posta `mehmet@ornek.com`, şifre `araba123`
- **Sonuç:** Kullanıcı adı `"mehmet06"` olarak temizlenir; büyük harf ve özel karakter eksik olduğu için şifre gücü **Orta (3/5)** görünür ve güçlü şifre uyarısı verilir.

![Deneme 2 - Kullanıcı adı temizleme ve Orta şifre](screenshots/deneme-2-orta.png)

### 3. Deneme — Geçersiz e-posta ve Güçlü şifre (`5/5`)
- **Girdi:** Kullanıcı adı `ayse_34`, e-posta `ayse@hatali`, şifre `Araba2026!`
- **Sonuç:** Şifre gücü **Güçlü (5/5)** olarak doğrulanır, yalnızca e-posta biçim hatası raporlanır.

![Deneme 3 - Geçersiz e-posta ve Güçlü şifre](screenshots/deneme-3-gecersiz-eposta.png)

### 4. Deneme — Başarılı kayıt ve maskeli e-postayla karşılama (`5/5`)
- **Girdi:** Kullanıcı adı `  Ayşe_34!  `, e-posta `ayse.yilmaz@ornek.com`, şifre `Araba2026!`
- **Sonuç:** Kullanıcı adı `"ayse_34"` olarak temizlenir, şifre **Güçlü (5/5)** olarak onaylanır, kullanıcı veritabanına kaydedilir ve maskeli e-posta (`ay*********@ornek.com`) ile karşılanır.

![Deneme 4 - Başarılı kayıt ve maskeli e-postayla karşılama](screenshots/deneme-4-basarili.png)

## Fonksiyon Testleri (`testler.php`)

Projedeki 15 fonksiyonun her biri için en az iki test içeren `testler.php` sayfasında tüm `31 / 31` test başarıyla (`✓`) geçmektedir:

![Fonksiyon Testleri - 31/31 Geçti](screenshots/testler.png)
