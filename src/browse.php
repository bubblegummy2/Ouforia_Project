<?php
require_once 'config/database.php';
include 'includes/header.php';

// Get filter values
$category = $_GET['category'] ?? '';
$gender = $_GET['gender'] ?? '';
$color = $_GET['color'] ?? '';
$style = $_GET['style'] ?? '';

// Build query
$query = "SELECT * FROM outfits WHERE 1=1";
$params = [];

if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}
if ($gender) {
    $query .= " AND gender = ?";
    $params[] = $gender;
}
if ($color) {
    $query .= " AND color = ?";
    $params[] = $color;
}
if ($style) {
    $query .= " AND style = ?";
    $params[] = $style;
}

$stmt = $conn->prepare($query);
$stmt->execute($params);
$outfits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get options for filters
$categories = ['Casual', 'Formal', 'Party', 'Sporty'];
$genders = ['Male', 'Female'];

$colorsStmt = $conn->query("SELECT DISTINCT color FROM outfits ORDER BY color");
$colors = $colorsStmt->fetchAll(PDO::FETCH_COLUMN);

$stylesStmt = $conn->query("SELECT DISTINCT style FROM outfits ORDER BY style");
$styles = $stylesStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="container">
    <h2 style="margin: 30px 0;">Browse Outfits</h2>

    <form class="filters" method="GET" action="browse.php">
        <select name="category" class="filter-select">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat; ?>" <?php echo $category == $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
            <?php endforeach; ?>
        </select>

        <select name="gender" class="filter-select">
            <option value="">All Genders</option>
            <?php foreach ($genders as $gen): ?>
                <option value="<?php echo $gen; ?>" <?php echo $gender == $gen ? 'selected' : ''; ?>><?php echo $gen; ?></option>
            <?php endforeach; ?>
        </select>

        <select name="color" class="filter-select">
            <option value="">All Colors</option>
            <?php foreach ($colors as $col): ?>
                <option value="<?php echo $col; ?>" <?php echo $color == $col ? 'selected' : ''; ?>><?php echo $col; ?></option>
            <?php endforeach; ?>
        </select>

        <select name="style" class="filter-select">
            <option value="">All Styles</option>
            <?php foreach ($styles as $sty): ?>
                <option value="<?php echo $sty; ?>" <?php echo $style == $sty ? 'selected' : ''; ?>><?php echo $sty; ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="browse.php" class="btn btn-outline" style="border: none;">Clear</a>
    </form>

    <div class="outfit-grid">
        <?php if (count($outfits) > 0): ?>
            <?php foreach ($outfits as $outfit): ?>
                <div class="outfit-card">
                    <a href="outfit.php?id=<?php echo $outfit['id']; ?>" style="text-decoration: none; color: inherit;">
                        <img src="<?php echo htmlspecialchars($outfit['image_url']); ?>" alt="<?php echo htmlspecialchars($outfit['name']); ?>" class="outfit-img">
                        <div class="outfit-info">
                            <div class="outfit-category"><?php echo htmlspecialchars($outfit['category']); ?></div>
                            <h3 class="outfit-title"><?php echo htmlspecialchars($outfit['name']); ?></h3>
                            <p style="color: #888; font-size: 0.9rem; margin-bottom: 5px;"><?php echo htmlspecialchars($outfit['gender']); ?> - <?php echo htmlspecialchars($outfit['color']); ?></p>
                            <p style="font-size: 0.9rem;"><?php echo htmlspecialchars($outfit['description']); ?></p>
                        </div>
                    </a>
                    <div style="padding: 0 15px 15px 15px;">
                        <form method="POST" action="add_favorite.php">
                            <input type="hidden" name="outfit_id" value="<?php echo $outfit['id']; ?>">
                            <button type="submit" class="btn btn-outline" style="font-size: 0.8rem; padding: 5px 10px; width: 100%;">❤️ Save to Favorites</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No outfits found matching your criteria.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
