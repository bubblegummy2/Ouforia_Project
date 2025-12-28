<?php
require_once 'config/database.php';
include 'includes/header.php';

$recommendation = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $_POST['category'] ?? '';
    $color = $_POST['color'] ?? '';
    $style = $_POST['style'] ?? '';

    $query = "SELECT * FROM outfits WHERE category = ?";
    $params = [$category];

    if ($color) {
        $query .= " AND color = ?";
        $params[] = $color;
    }
    if ($style) {
        $query .= " AND style = ?";
        $params[] = $style;
    }
    
    $query .= " ORDER BY RAND() LIMIT 1";

    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $recommendation = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$recommendation) {
        // Fallback: relax constraints
        $query = "SELECT * FROM outfits WHERE category = ? ORDER BY RAND() LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->execute([$category]);
        $recommendation = $stmt->fetch(PDO::FETCH_ASSOC);
        $message = "We couldn't find an exact match, but here's something similar!";
    }
}
?>

<div class="container">
    <div style="max-width: 600px; margin: 0 auto; text-align: center;">
        <h2 style="margin: 30px 0;">Smart Outfit Matcher</h2>
        <p style="margin-bottom: 30px;">Tell us what you're looking for, and we'll find the perfect outfit.</p>
        
        <form method="POST" action="mix-match.php" style="background: var(--white); padding: 30px; border-radius: var(--radius); box-shadow: var(--shadow);">
            <div class="form-group" style="text-align: left;">
                <label>Occasion</label>
                <select name="category" class="form-control" required>
                    <option value="Casual">Casual</option>
                    <option value="Formal">Formal</option>
                    <option value="Party">Party</option>
                    <option value="Sporty">Sporty</option>
                </select>
            </div>
            
            <div class="form-group" style="text-align: left;">
                <label>Preferred Color</label>
                <select name="color" class="form-control">
                    <option value="">Any</option>
                    <option value="Black">Black</option>
                    <option value="White">White</option>
                    <option value="Blue">Blue</option>
                    <option value="Pink">Pink</option>
                    <option value="Green">Green</option>
                    <option value="Red">Red</option>
                </select>
            </div>

             <div class="form-group" style="text-align: left;">
                <label>Vibe / Style</label>
                <select name="style" class="form-control">
                    <option value="">Any</option>
                    <option value="Minimalist">Minimalist</option>
                    <option value="Boho">Boho</option>
                    <option value="Classic">Classic</option>
                    <option value="Street">Street</option>
                    <option value="Glam">Glam</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Find My Outfit</button>
        </form>
    </div>

    <?php if (isset($recommendation)): ?>
        <div style="margin-top: 50px; text-align: center;">
            <h3>Your Recommended Look</h3>
            <?php if (isset($message)) echo "<p style='color: #888;'>$message</p>"; ?>
            
            <div class="outfit-card" style="max-width: 350px; margin: 20px auto;">
                <a href="outfit.php?id=<?php echo $recommendation['id']; ?>" style="text-decoration: none; color: inherit;">
                    <img src="<?php echo htmlspecialchars($recommendation['image_url']); ?>" alt="<?php echo htmlspecialchars($recommendation['name']); ?>" class="outfit-img">
                    <div class="outfit-info">
                        <div class="outfit-category"><?php echo htmlspecialchars($recommendation['category']); ?></div>
                        <h3 class="outfit-title"><?php echo htmlspecialchars($recommendation['name']); ?></h3>
                        <p style="color: #888; font-size: 0.9rem; margin-bottom: 5px;"><?php echo htmlspecialchars($recommendation['gender']); ?> - <?php echo htmlspecialchars($recommendation['color']); ?></p>
                        <p><?php echo htmlspecialchars($recommendation['description']); ?></p>
                    </div>
                </a>
                <div style="padding: 0 15px 15px 15px;">
                    <form method="POST" action="add_favorite.php">
                        <input type="hidden" name="outfit_id" value="<?php echo $recommendation['id']; ?>">
                        <button type="submit" class="btn btn-outline" style="font-size: 0.8rem; padding: 5px 10px; width: 100%;">❤️ Save this Look</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
