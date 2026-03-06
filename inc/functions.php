<?php
// Sabit mail adresi
define('ADMIN_MAIL', 'km.tftk@gmail.com');

// Mail Gönderme Fonksiyonu
function mailGonder($baslik, $mesaj) {
    $to = ADMIN_MAIL;
    $subject = "KMT Panel Bildirim: " . $baslik;
    $headers = "From: no-reply@kmtdijital.com\r\n"; // Burayı kendi domainin yapmalısın
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    // PHP mail fonksiyonu (Hosting'de çalışır, localde ayar gerekir)
    mail($to, $subject, $mesaj, $headers);
}

// Güvenlik için input temizleme
function temizle($veri) {
    return htmlspecialchars(strip_tags($veri));
}
?>