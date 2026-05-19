<?php
session_start();
include 'db.php';

// Giriş yapılmadıysa veya POST isteği değilse sayfayı koru
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$artwork_id = (int)$_POST['artwork_id'];

// GÜVENLİK KONTROLÜ: Silinmek istenen artwork gerçekten BU kullanıcıya mı ait?
$query = "SELECT * FROM Artworks WHERE Id = $artwork_id AND UserID = $user_id LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 1) {
    $artwork = mysqli_fetch_assoc($result);
    $image_path = $artwork['ImagePath'];

    // 1. Veritabanından kaydı sil (Foreign key yüzünden ilgili yorumlar ve beğeniler de otomatik silinir)
    $delete_query = "DELETE FROM Artworks WHERE Id = $artwork_id";
    
    if (mysqli_query($conn, $delete_query)) {
        // 2. Klasördeki resim dosyasını fiziksel olarak sil (Sunucuda yer kaplamasın)
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        header("Location: profile.php?tab=my-gallery&success=deleted");
    } else {
        header("Location: profile.php?tab=my-gallery&error=dbfailed");
    }
} else {
    // Kullanıcı kendi eseri olmayan bir şeyi silmeye çalışırsa (Hackerlık denemesi)
    header("Location: profile.php?tab=my-gallery&error=unauthorized");
}
exit;
?>
