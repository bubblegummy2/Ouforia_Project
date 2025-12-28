<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ouforia - Smart Outfit Matching</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="/" class="logo">Ouforia</a>
                <ul class="nav-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="/browse.php">Browse</a></li>
                    <li><a href="/mix-match.php">Mix & Match</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="/profile.php">Profile</a></li>
                        <li><a href="/favorites.php">Favorites</a></li>
                        <li><a href="/logout.php" class="btn btn-outline">Logout</a></li>
                    <?php else: ?>
                        <li><a href="/login.php" class="btn btn-primary">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
