<?php
include 'includes/header.php';
require_once 'config/database.php';

$message = '';

// Handle Image Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['outfit_image']) && isset($_POST['outfit_id'])) {
    $outfit_id = $_POST['outfit_id'];
    $file = $_FILES['outfit_image'];
    
    // Validate file
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    if (in_array($file['type'], $allowed_types)) {
        $upload_dir = __DIR__ . '/assets/img/';
        
        // Create directory if not exists
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Generate filename: outfit_ID.extension
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'outfit_' . $outfit_id . '.' . $extension;
        $target_file = $upload_dir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            // Update Database
            $image_url = '/assets/img/' . $filename;
            try {
                $stmt = $conn->prepare("UPDATE outfits SET image_url = ? WHERE id = ?");
                $stmt->execute([$image_url, $outfit_id]);
                $message = '<div class="alert success">Image updated successfully for Outfit #' . $outfit_id . '!</div>';
            } catch(PDOException $e) {
                $message = '<div class="alert error">Database error: ' . $e->getMessage() . '</div>';
            }
        } else {
            $message = '<div class="alert error">Failed to upload file. Check permissions.</div>';
        }
    } else {
        $message = '<div class="alert error">Invalid file type. Only JPG, PNG, WEBP allowed.</div>';
    }
}

// Fetch Outfits
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$sql = "SELECT * FROM outfits";
if ($category_filter) {
    $sql .= " WHERE category = " . $conn->quote($category_filter);
}
$sql .= " ORDER BY id ASC";
$stmt = $conn->query($sql);
$outfits = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container">
    <h1 style="margin: 30px 0;">Outfit Image Manager</h1>
    
    <?php echo $message; ?>
    
    <div style="margin-bottom: 20px;">
        <strong>Filter by Category:</strong>
        <a href="admin_photos.php" class="btn btn-outline" style="padding: 5px 10px; margin-left: 10px;">All</a>
        <a href="admin_photos.php?category=Casual" class="btn btn-outline" style="padding: 5px 10px;">Casual</a>
        <a href="admin_photos.php?category=Formal" class="btn btn-outline" style="padding: 5px 10px;">Formal</a>
        <a href="admin_photos.php?category=Party" class="btn btn-outline" style="padding: 5px 10px;">Party</a>
        <a href="admin_photos.php?category=Sporty" class="btn btn-outline" style="padding: 5px 10px;">Sporty</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <thead>
            <tr style="background: var(--primary-color); color: white; text-align: left;">
                <th style="padding: 15px;">ID</th>
                <th style="padding: 15px;">Image</th>
                <th style="padding: 15px;">Name</th>
                <th style="padding: 15px;">Category/Gender</th>
                <th style="padding: 15px;">Upload New Photo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($outfits as $outfit): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">#<?php echo $outfit['id']; ?></td>
                <td style="padding: 15px;">
                    <img src="<?php echo htmlspecialchars($outfit['image_url']); ?>" alt="Current" style="width: 60px; height: 80px; object-fit: cover; border-radius: 5px;">
                </td>
                <td style="padding: 15px;">
                    <strong><?php echo htmlspecialchars($outfit['name']); ?></strong>
                </td>
                <td style="padding: 15px;">
                    <?php echo htmlspecialchars($outfit['category']); ?> - <?php echo htmlspecialchars($outfit['gender']); ?>
                </td>
                <td style="padding: 15px;">
                    <form method="POST" enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: center;">
                        <input type="hidden" name="outfit_id" value="<?php echo $outfit['id']; ?>">
                        <input type="file" name="outfit_image" accept="image/*" required style="font-size: 0.9rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.9rem;">Upload</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
    .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    .alert.success { background: #d4edda; color: #155724; }
    .alert.error { background: #f8d7da; color: #721c24; }
</style>

<?php include 'includes/footer.php'; ?>
