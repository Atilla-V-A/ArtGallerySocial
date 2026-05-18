<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// 1. EYLEM: YORUMLARI GETİR
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['artwork_id'])) {
    $artwork_id = (int)$_GET['artwork_id'];
    
    $query = "SELECT Comments.*, Users.Username FROM Comments 
              JOIN Users ON Comments.UserID = Users.Id 
              WHERE Comments.ArtworkID = $artwork_id 
              ORDER BY Comments.CreatedAt ASC";
    $result = mysqli_query($conn, $query);
    
    $comments = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $comments[] = $row;
    }
    echo json_encode($comments);
    exit;
}

// 2. EYLEM: YENİ YORUM EKLE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['artwork_id']) && isset($_POST['comment_text'])) {
    $artwork_id = (int)$_POST['artwork_id'];
    $comment_text = mysqli_real_escape_string($conn, trim($_POST['comment_text']));
    $user_id = $_SESSION['user_id'];

    if (!empty($comment_text)) {
        $query = "INSERT INTO Comments (ArtworkID, UserID, CommentText) VALUES ($artwork_id, $user_id, '$comment_text')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'username' => $_SESSION['username'], 'text' => htmlspecialchars($comment_text)]);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }
    exit;
}
?>