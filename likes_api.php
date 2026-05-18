<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['artwork_id'])) {
    $artwork_id = (int)$_POST['artwork_id'];

    // Kullanıcı bu resmi daha önce beğenmiş mi?
    $check_query = "SELECT * FROM Likes WHERE ArtworkId = $artwork_id AND UserID = $user_id LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Zaten beğenmiş, o zaman beğeniyi geri çek (Unlike)
        $delete_query = "DELETE FROM Likes WHERE ArtworkId = $artwork_id AND UserID = $user_id";
        mysqli_query($conn, $delete_query);
        $status = 'unliked';
    } else {
        // Beğenmemiş, yeni beğeni ekle (Like)
        $insert_query = "INSERT INTO Likes (ArtworkId, UserID) VALUES ($artwork_id, $user_id)";
        mysqli_query($conn, $insert_query);
        $status = 'liked';
    }

    // Güncel toplam beğeni sayısını alıp geri dönelim
    $count_query = "SELECT COUNT(*) as total FROM Likes WHERE ArtworkId = $artwork_id";
    $count_result = mysqli_query($conn, $count_query);
    $count_data = mysqli_fetch_assoc($count_result);

    echo json_encode(['status' => $status, 'likes_count' => $count_data['total']]);
    exit;
}
?>