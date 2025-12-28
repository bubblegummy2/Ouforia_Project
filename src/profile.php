<?php
require_once 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

try {
    $stmt = $conn->prepare("SELECT id, name, email FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        $error = "User not found.";
    }
} catch (PDOException $e) {
    $error = "Database error.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$name) {
        $error = "Name is required.";
    } else {
        try {
            $conn->beginTransaction();
            $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
            $stmt->execute([$name, $user_id]);
            $_SESSION['user_name'] = $name;

            if ($new_password) {
                if ($new_password !== $confirm_password) {
                    throw new Exception("Passwords do not match.");
                }
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed, $user_id]);
            }

            $conn->commit();
            $success = "Profile updated successfully.";

            $stmt = $conn->prepare("SELECT id, name, email FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $conn->rollBack();
            $error = $e->getMessage();
        } catch (PDOException $e) {
            $conn->rollBack();
            $error = "Database error.";
        }
    }
}
?>

<div class="container" style="max-width: 640px; padding: 20px;">
    <h2 style="text-align: center; margin-bottom: 20px;">Your Profile</h2>

    <?php if ($error): ?>
    <div style="background: #fee; color: red; padding: 10px; border-radius: var(--radius); margin-bottom: 15px;"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div style="background: #eef; color: green; padding: 10px; border-radius: var(--radius); margin-bottom: 15px;"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="/profile.php">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled>
            <small style="color:#888;">Email tidak bisa diubah untuk saat ini.</small>
        </div>

        <div class="form-group">
            <label>New Password (optional)</label>
            <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current password">
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
