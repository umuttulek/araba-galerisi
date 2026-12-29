<?php
// Kayıt formundan gelen bilgileri temizleyen, denetleyen ve şifre gücünü ölçen fonksiyonlar.

function bos_mu($metin) {
    return trim((string)$metin) === '';
}

// Kullanıcı adını temizler: Türkçe harfleri ASCII karşılığına çevirir, küçültür, geçersiz karakter ve boşlukları siler.
function kullanici_adi_temizle($kadi) {
    $donusum = [
        'Ç' => 'c', 'ç' => 'c',
        'Ğ' => 'g', 'ğ' => 'g',
        'İ' => 'i', 'I' => 'i', 'ı' => 'i',
        'Ö' => 'o', 'ö' => 'o',
        'Ş' => 's', 'ş' => 's',
        'Ü' => 'u', 'ü' => 'u',
    ];
    $temiz = strtr(trim((string)$kadi), $donusum);
    $temiz = strtolower($temiz);
    return preg_replace('/[^a-z0-9_.-]/', '', $temiz);
}

function kullanici_adi_gecerli_mi($kadi) {
    return strlen($kadi) >= 3 && strlen($kadi) <= 50 && !str_contains($kadi, ' ') && preg_match('/^[a-z0-9_.-]+$/', $kadi) === 1;
}

function eposta_temizle($eposta) {
    return mb_strtolower(trim((string)$eposta), 'UTF-8');
}

function eposta_gecerli_mi($eposta) {
    return filter_var($eposta, FILTER_VALIDATE_EMAIL) !== false;
}

// Şifre gücü ölçer: uzunluk >= 8, büyük harf, küçük harf, rakam ve özel karakter için birer puan (0-5).
function sifre_puani($s) {
    $s = (string)$s;
    $puan = 0;

    if (mb_strlen($s, 'UTF-8') >= 8) {
        $puan++;
    }
    if (preg_match('/[A-ZÇĞİÖŞÜ]/u', $s)) {
        $puan++;
    }
    if (preg_match('/[a-zçğıöşü]/u', $s)) {
        $puan++;
    }
    if (preg_match('/[0-9]/', $s)) {
        $puan++;
    }
    if (preg_match('/[^a-zA-Z0-9çğıöşüÇĞİÖŞÜ\s]/u', $s)) {
        $puan++;
    }

    return $puan;
}

function sifre_gucu_etiketi($puan) {
    if ($puan <= 2) {
        return 'Zayıf';
    }
    if ($puan <= 4) {
        return 'Orta';
    }
    return 'Güçlü';
}

function sifre_gecerli_mi($sifre) {
    return sifre_puani($sifre) === 5;
}

// E-postayı maskeler: ayse.yilmaz@ornek.com -> ay*********@ornek.com
function eposta_maskele($eposta) {
    $parcalar = explode('@', (string)$eposta, 2);
    if (count($parcalar) !== 2) {
        return '***';
    }
    [$ad, $alan] = $parcalar;
    $uzunluk = mb_strlen($ad, 'UTF-8');

    if ($uzunluk <= 1) {
        $maskeliAd = '*';
    } elseif ($uzunluk === 2) {
        $maskeliAd = mb_substr($ad, 0, 1, 'UTF-8') . '*';
    } else {
        $maskeliAd = mb_substr($ad, 0, 2, 'UTF-8') . str_repeat('*', $uzunluk - 2);
    }

    return $maskeliAd . '@' . $alan;
}

// Tüm kayıt bilgilerini denetler ve hata listesini dizi olarak döndürür. Boş dizi = hata yok.
function kayit_hatalari($kadi, $eposta, $sifre) {
    $hatalar = [];

    if (bos_mu($kadi)) {
        $hatalar[] = 'Kullanıcı adı boş bırakılamaz.';
    } elseif (!kullanici_adi_gecerli_mi($kadi)) {
        $hatalar[] = 'Kullanıcı adı temizlendikten sonra en az 3 karakter olmalı ve yalnızca harf, rakam, _, ., - içermeli.';
    }

    if (bos_mu($eposta)) {
        $hatalar[] = 'E-posta boş bırakılamaz.';
    } elseif (!eposta_gecerli_mi($eposta)) {
        $hatalar[] = 'Geçerli bir e-posta adresi yazın.';
    }

    if (bos_mu($sifre)) {
        $hatalar[] = 'Şifre boş bırakılamaz.';
    } elseif (!sifre_gecerli_mi($sifre)) {
        $puan = sifre_puani($sifre);
        $etiket = sifre_gucu_etiketi($puan);
        $hatalar[] = "Şifre yeterince güçlü değil ($etiket - $puan/5). En az 8 karakter, büyük harf, küçük harf, rakam ve özel karakter içermeli.";
    }

    return $hatalar;
}

// Veritabanında verilen kullanıcı adını arar; bulursa satırı, bulamazsa false döndürür.
function uye_bul(PDO $db, $kadi) {
    $kadiTemiz = kullanici_adi_temizle($kadi);
    if ($kadiTemiz === '') {
        return false;
    }
    $sorgu = $db->prepare('SELECT * FROM kullanicilar WHERE kadi = ? LIMIT 1');
    $sorgu->execute([$kadiTemiz]);
    return $sorgu->fetch();
}

// Temizlenmiş kullanıcı adının veritabanında daha önce alınıp alınmadığını denetler.
function kullanici_adi_alinmis_mi(PDO $db, $kadi) {
    return uye_bul($db, $kadi) !== false;
}
