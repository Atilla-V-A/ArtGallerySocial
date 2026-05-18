<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';
include 'includes/header.php';

$message = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $user_id = $_SESSION['user_id']; 

    $target_dir = "assets/uploads/";
    $file_name = time() . "_" . basename($_FILES["image"]["name"]); 
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $allowed_types = array("jpg", "jpeg", "png", "gif");

    if (in_array($imageFileType, $allowed_types)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            
            $query = "INSERT INTO Artworks (Title, ImagePath, Description, UserID) VALUES ('$title', '$target_file', '$description', '$user_id')";
            
            if (mysqli_query($conn, $query)) {
                $message = "Eseriniz başarıyla paylaşıldı ve Keşfet'e eklendi! 🎨";
                $messageClass = "alert-success";
            } else {
                $message = "Veritabanı kaydı sırasında bir hata oluştu: " . mysqli_error($conn);
                $messageClass = "alert-danger";
            }
        } else {
            $message = "Resim yüklenirken bir hata oluştu (Klasör izinlerini kontrol edin).";
            $messageClass = "alert-danger";
        }
    } else {
        $message = "Sadece JPG, JPEG, PNG ve GIF formatlarında resim yükleyebilirsiniz.";
        $messageClass = "alert-warning";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm mt-4 border-0">
            <div class="card-header bg-dark text-white py-3">
                <h4 class="mb-0 fw-bold">Share New Artwork</h4>
            </div>
            <div class="card-body bg-white p-4">
                <?php if (!empty($message)): ?>
                    <div class="alert <?= $messageClass; ?>"><?= $message; ?></div>
                <?php endif; ?>

                <form action="upload.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Artwork Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Description / Story</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Choose Image File</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2 shadow-sm mt-2">Publish to Gallery 🚀</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>