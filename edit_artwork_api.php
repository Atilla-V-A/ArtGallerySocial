<?php
session_start();
include 'db.php';

// Güvenlik: Giriş yapılmadıysa veya POST isteği değilse erişimi engelle
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$artwork_id = (int)$_POST['artwork_id'];
$new_title = mysqli_real_escape_string($conn, trim($_POST['title']));
$new_description = mysqli_real_escape_string($conn, trim($_POST['description']));

if (empty($new_title)) {
    echo json_encode(['status' => 'error', 'message' => 'Title cannot be empty!']);
    exit;
}

// GÜVENLİK KONTROLÜ: Düzenlenmek istenen artwork gerçekten BU kullanıcıya mı ait?
$check_query = "SELECT * FROM Artworks WHERE Id = $artwork_id AND UserID = $user_id LIMIT 1";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) === 1) {
    // Veritabanını güncelle
    $update_query = "UPDATE Artworks SET Title = '$new_title', Description = '$new_description' WHERE Id = $artwork_id";
    
    if (mysqli_query($conn, $update_query)) {
        echo json_encode([
            'status' => 'success', 
            'title' => htmlspecialchars($new_title), 
            'description' => htmlspecialchars($new_description)
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'You are not authorized to edit this artwork.']);
}
exit;
?>