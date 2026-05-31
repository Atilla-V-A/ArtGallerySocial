<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['artwork_id']) && isset($_POST['comment_text']) && !isset($_POST['action'])) {
    $artwork_id = (int)$_POST['artwork_id'];
    $comment_text = mysqli_real_escape_string($conn, trim($_POST['comment_text']));

    if (!empty($comment_text)) {
        $query = "INSERT INTO Comments (ArtworkID, UserID, CommentText) VALUES ($artwork_id, $user_id, '$comment_text')";
        if (mysqli_query($conn, $query)) {
            $comment_id = mysqli_insert_id($conn);
            echo json_encode([
                'status' => 'success', 
                'comment_id' => $comment_id,
                'user_id' => $user_id,
                'username' => $_SESSION['username'], 
                'text' => htmlspecialchars($comment_text)
            ]);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }
    exit;
}

// 3. EYLEM: YORUM SİL (DELETE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $comment_id = (int)$_POST['comment_id'];

    // Güvenlik: Yorum gerçekten bu kullanıcıya mı ait?
    $check = mysqli_query($conn, "SELECT * FROM Comments WHERE Id = $comment_id AND UserID = $user_id LIMIT 1");
    if (mysqli_num_rows($check) === 1) {
        $delete = mysqli_query($conn, "DELETE FROM Comments WHERE Id = $comment_id");
        if ($delete) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized.']);
    }
    exit;
}

// 4. EYLEM: YORUM DÜZENLE (EDIT)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $comment_id = (int)$_POST['comment_id'];
    $new_text = mysqli_real_escape_string($conn, trim($_POST['comment_text']));

    if (empty($new_text)) {
        echo json_encode(['status' => 'error', 'message' => 'Comment cannot be empty!']);
        exit;
    }

    // Güvenlik: Yorum gerçekten bu kullanıcıya mı ait?
    $check = mysqli_query($conn, "SELECT * FROM Comments WHERE Id = $comment_id AND UserID = $user_id LIMIT 1");
    if (mysqli_num_rows($check) === 1) {
        $update = mysqli_query($conn, "UPDATE Comments SET CommentText = '$new_text' WHERE Id = $comment_id");
        if ($update) {
            echo json_encode(['status' => 'success', 'text' => htmlspecialchars($new_text)]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized.']);
    }
    exit;
}
?>  