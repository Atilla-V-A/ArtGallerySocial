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
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $query = "SELECT * FROM Users WHERE Username='$username' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $user['PasswordHash'])) {
                $_SESSION['user_id'] = $user['Id'];
                $_SESSION['username'] = $user['Username'];
                
                header("Location: index.php");
                exit;
            } else {
                $message = "Hatalı şifre girdiniz!";
                $messageClass = "alert-danger";
            }
        } else {
            $message = "Kullanıcı bulunamadı!";
            $messageClass = "alert-danger";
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
                <h4 class="mb-0 fw-bold">Login</h4>
            </div>
            <div class="card-body bg-white p-4">
                <?php if (!empty($message)): ?>
                    <div class="alert <?= $messageClass; ?>"><?= $message; ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2 shadow-sm">Sign In</button>
                </form>
                <p class="mt-4 text-center text-muted small">Don't have an account? <a href="register.php" class="text-dark fw-bold text-decoration-none">Register Here</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>