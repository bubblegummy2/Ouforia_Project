<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: /login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$outfit_id = $_POST['outfit_id'] ?? 0;

if ($outfit_id) {
    $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND outfit_id = ?");
    $stmt->execute([$user_id, $outfit_id]);
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
