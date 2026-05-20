<?php
// Oturum veya çerez işlemlerinde tarayıcıya header gitmeden önce boşluk kalmamalı
ob_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Localhost uyumluluğu için domain parametresini false yapıp, secure ve httponly ayarlarını esnetiyoruz
    $cookie_name = "cookie_approved";
    $cookie_value = "1";
    $expire = time() + (86400 * 30); // 30 Gün
    $path = "/";
    
    // Kurşun geçirmez çerez tanımı
    setcookie($cookie_name, $cookie_value, $expire, $path, "", false, false);
    
    header("Content-Type: text/plain");
    echo "success";
    exit;
}
?>