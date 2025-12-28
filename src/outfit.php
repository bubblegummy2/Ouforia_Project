<?php
require_once 'config/database.php';
include 'includes/header.php';

$id = $_GET['id'] ?? 0;

if (!$id) {
    echo "<div class='container'><p>Outfit not found.</p></div>";
    include 'includes/footer.php';
    exit;
}

// Fetch outfit
$stmt = $conn->prepare("SELECT * FROM outfits WHERE id = ?");
$stmt->execute([$id]);
$outfit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$outfit) {
    echo "<div class='container'><p>Outfit not found.</p></div>";
    include 'includes/footer.php';
    exit;
}

// Fetch reviews
$stmt = $conn->prepare("
    SELECT r.*, u.name as user_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.outfit_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $rating = $_POST['rating'] ?? 5;
    $comment = $_POST['comment'] ?? '';
    
    $stmt = $conn->prepare("INSERT INTO reviews (user_id, outfit_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $id, $rating, $comment]);
    
    // Refresh
    header("Location: outfit.php?id=$id");
    exit;
}
?>

<div class="container" style="margin-top: 30px;">
    <div style="display: flex; flex-wrap: wrap; gap: 40px;">
        <div style="flex: 1; min-width: 300px;">
            <img src="<?php echo htmlspecialchars($outfit['image_url']); ?>" alt="<?php echo htmlspecialchars($outfit['name']); ?>" style="width: 100%; border-radius: var(--radius); box-shadow: var(--shadow);">
        </div>
        
        <div style="flex: 1; min-width: 300px;">
            <div style="background: var(--white); padding: 30px; border-radius: var(--radius); box-shadow: var(--shadow);">
                <span class="outfit-category" style="font-size: 1rem;"><?php echo htmlspecialchars($outfit['category']); ?></span>
                <h1 style="margin: 10px 0;"><?php echo htmlspecialchars($outfit['name']); ?></h1>
                <p style="color: #888; margin-bottom: 20px;"><?php echo htmlspecialchars($outfit['gender']); ?> | <?php echo htmlspecialchars($outfit['color']); ?> | <?php echo htmlspecialchars($outfit['style']); ?></p>
                
                <p style="margin-bottom: 30px; font-size: 1.1rem;"><?php echo htmlspecialchars($outfit['description']); ?></p>
                
                <form method="POST" action="add_favorite.php" style="margin-bottom: 20px;">
                    <input type="hidden" name="outfit_id" value="<?php echo $outfit['id']; ?>">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">❤️ Save to Favorites</button>
                </form>
            </div>

            <div style="margin-top: 30px;">
                <h3>Reviews</h3>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" style="background: #f9f9f9; padding: 20px; border-radius: var(--radius); margin: 20px 0;">
                        <h4>Write a Review</h4>
                        <div class="form-group">
                            <label>Rating</label>
                            <select name="rating" class="form-control">
                                <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                <option value="4">⭐⭐⭐⭐ (4)</option>
                                <option value="3">⭐⭐⭐ (3)</option>
                                <option value="2">⭐⭐ (2)</option>
                                <option value="1">⭐ (1)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Comment</label>
                            <textarea name="comment" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </form>
                <?php else: ?>
                    <p style="margin: 20px 0;"><a href="login.php">Login</a> to leave a review.</p>
                <?php endif; ?>

                <div class="reviews-list">
                    <?php if (count($reviews) > 0): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div style="border-bottom: 1px solid #eee; padding: 15px 0;">
                                <div style="display: flex; justify-content: space-between;">
                                    <strong><?php echo htmlspecialchars($review['user_name']); ?></strong>
                                    <span style="color: gold;"><?php echo str_repeat('⭐', $review['rating']); ?></span>
                                </div>
                                <p style="margin-top: 5px;"><?php echo htmlspecialchars($review['comment']); ?></p>
                                <small style="color: #aaa;"><?php echo $review['created_at']; ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No reviews yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
