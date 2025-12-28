<?php include 'includes/header.php'; ?>

<div class="hero">
    <div class="container">
        <h1>Discover Your Perfect Look</h1>
        <p>Smart mix & match recommendations for every occasion.</p>
        <div style="margin-top: 30px;">
            <a href="/browse.php" class="btn btn-primary">Browse Outfits</a>
            <a href="/mix-match.php" class="btn btn-outline" style="margin-left: 15px;">Try Mix & Match</a>
        </div>
    </div>
</div>

<div class="container">
    <h2 style="text-align: center; margin-bottom: 30px; color: var(--text-color);">Featured Outfits</h2>
    <div class="outfit-grid">
        <?php
        require_once 'config/database.php';
        try {
            // Fetch 4 random outfits
            $stmt = $conn->query("SELECT * FROM outfits ORDER BY RAND() LIMIT 4");
            $outfits = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($outfits as $outfit):
        ?>
            <div class="outfit-card">
                <a href="outfit.php?id=<?php echo $outfit['id']; ?>" style="text-decoration: none; color: inherit;">
                    <img src="<?php echo htmlspecialchars($outfit['image_url']); ?>" alt="<?php echo htmlspecialchars($outfit['name']); ?>" class="outfit-img">
                    <div class="outfit-info">
                        <div class="outfit-category"><?php echo htmlspecialchars($outfit['category']); ?></div>
                        <h3 class="outfit-title"><?php echo htmlspecialchars($outfit['name']); ?></h3>
                        <p style="color: #888; font-size: 0.9rem;"><?php echo htmlspecialchars($outfit['gender']); ?></p>
                    </div>
                </a>
                <div style="padding: 0 15px 15px 15px;">
                    <form method="POST" action="add_favorite.php">
                        <input type="hidden" name="outfit_id" value="<?php echo $outfit['id']; ?>">
                        <button type="submit" class="btn btn-outline" style="font-size: 0.8rem; padding: 5px 10px; width: 100%;">❤️ Save</button>
                    </form>
                </div>
            </div>
        <?php
            endforeach;
        } catch(PDOException $e) {
            echo "<p>Error loading outfits.</p>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
