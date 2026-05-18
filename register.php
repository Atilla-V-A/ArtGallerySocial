<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'db.php';

$message = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($email) && !empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $check_query = "SELECT * FROM Users WHERE Username='$username' OR Email='$email' LIMIT 1";
        $result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($result) > 0) {
            $message = "Bu kullanıcı adı veya e-posta zaten kullanımda!";
            $messageClass = "alert-danger";
        } else {
            $insert_query = "INSERT INTO Users (Username, Email, PasswordHash) VALUES ('$username', '$email', '$hashed_password')";
            if (mysqli_query($conn, $insert_query)) {
                $message = "Kayıt başarılı! Giriş yapabilirsiniz. 🚀";
                $messageClass = "alert-success";
            } else {
                $message = "Kayıt sırasında bir hata oluştu: " . mysqli_error($conn);
                $messageClass = "alert-danger";
            }
        }
    } else {
        $message = "Lütfen tüm alanları doldurun!";
        $messageClass = "alert-warning";
    }
}

include 'includes/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm mt-4 border-0">
            <div class="card-header bg-dark text-white py-3 text-center">
                <h4 class="mb-0 fw-bold">Create Account</h4>
            </div>
            <div class="card-body bg-white p-4">
                <?php if (!empty($message)): ?>
                    <div class="alert <?= $messageClass; ?>"><?= $message; ?></div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2 shadow-sm">Register</button>
                </form>
                <p class="mt-4 text-center text-muted small">Already have an account? <a href="login.php" class="text-dark fw-bold text-decoration-none">Login Here</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>