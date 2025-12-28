<?php
require_once 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch favorites
$stmt = $conn->prepare("
    SELECT o.* 
    FROM outfits o 
    JOIN favorites f ON o.id = f.outfit_id 
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$stmt->execute([$user_id]);
$favorites = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2 style="margin: 30px 0;">My Favorites</h2>

    <div class="outfit-grid">
        <?php if (count($favorites) > 0): ?>
            <?php foreach ($favorites as $outfit): ?>
                <div class="outfit-card">
                    <a href="outfit.php?id=<?php echo $outfit['id']; ?>" style="text-decoration: none; color: inherit;">
                        <img src="<?php echo htmlspecialchars($outfit['image_url']); ?>" alt="<?php echo htmlspecialchars($outfit['name']); ?>" class="outfit-img">
                        <div class="outfit-info">
                            <div class="outfit-category"><?php echo htmlspecialchars($outfit['category']); ?></div>
                            <h3 class="outfit-title"><?php echo htmlspecialchars($outfit['name']); ?></h3>
                            <p style="color: #888; font-size: 0.9rem; margin-bottom: 5px;"><?php echo htmlspecialchars($outfit['gender']); ?></p>
                        </div>
                    </a>
                    <div style="padding: 0 15px 15px 15px;">
                        <form method="POST" action="remove_favorite.php">
                            <input type="hidden" name="outfit_id" value="<?php echo $outfit['id']; ?>">
                            <button type="submit" class="btn btn-outline" style="font-size: 0.8rem; padding: 5px 10px; width: 100%;">Remove</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You haven't saved any outfits yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
