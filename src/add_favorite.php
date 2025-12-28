<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $outfit_id = $_POST['outfit_id'] ?? 0;

    if ($outfit_id) {
        // Check if already exists
        $stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND outfit_id = ?");
        $stmt->execute([$user_id, $outfit_id]);
        if (!$stmt->fetch()) {
            $stmt = $conn->prepare("INSERT INTO favorites (user_id, outfit_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $outfit_id]);
        }
    }
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
