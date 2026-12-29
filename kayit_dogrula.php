<?php
// Kayıt formundan gelen bilgileri denetleyen yardımcı fonksiyonlar.

function bos_mu($metin) {
    return trim((string)$metin) === '';
}

function kullanici_adi_gecerli_mi($kadi) {
    return strlen($kadi) >= 3 && !str_contains($kadi, ' ');
}

function eposta_gecerli_mi($eposta) {
    return filter_var($eposta, FILTER_VALIDATE_EMAIL) !== false;
}

function sifre_gecerli_mi($sifre) {
    return strlen($sifre) >= 6;
}

// Tüm kayıt bilgilerini denetler ve hata listesini dizi olarak döndürür. Boş dizi = hata yok.
function kayit_hatalari($kadi, $eposta, $sifre) {
    $hatalar = [];

    if (bos_mu($kadi)) {
        $hatalar[] = 'Kullanıcı adı boş bırakılamaz.';
    } elseif (!kullanici_adi_gecerli_mi($kadi)) {
        $hatalar[] = 'Kullanıcı adı en az 3 karakter olmalı ve boşluk içermemeli.';
    }

    if (bos_mu($eposta)) {
        $hatalar[] = 'E-posta boş bırakılamaz.';
    } elseif (!eposta_gecerli_mi($eposta)) {
        $hatalar[] = 'Geçerli bir e-posta yazın.';
    }

    if (bos_mu($sifre)) {
        $hatalar[] = 'Şifre boş bırakılamaz.';
    } elseif (!sifre_gecerli_mi($sifre)) {
        $hatalar[] = 'Şifre en az 6 karakter olmalı.';
    }

    return $hatalar;
}
