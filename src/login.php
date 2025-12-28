<?php
require_once 'config/database.php';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: /profile.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<div class="auth-container">
    <h2 style="text-align: center; margin-bottom: 20px;">Login</h2>

    <?php if ($error): ?>
        <div style="background: #fee; color: red; padding: 10px; border-radius: var(--radius); margin-bottom: 15px;"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
    </form>

    <div style="text-align: center; margin: 20px 0;">OR</div>

    <a href="google_login.php" class="btn google-btn" style="display: block; text-align: center; text-decoration: none;">
        Login with Google
    </a>

    <p style="text-align: center; margin-top: 15px;">Don't have an account? <a href="register.php">Register</a></p>
</div>

<?php include 'includes/footer.php'; ?>
