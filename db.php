<?php
$host = "localhost";
$port = 8889;
$user = "root";
$password = "root";
$dbname = "ArtGalleryDB";

$conn = mysqli_connect($host, $user, $password, $dbname, $port);

if (!$conn) {
    die("Veritabanı bağlantısı başarısız: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>