<?php
session_start();
include "database/db.php";
require_once __DIR__ . "/match_helper.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $color_hint = trim($_POST['color_hint'] ?? '');
    $brand_hint = trim($_POST['brand_hint'] ?? '');

    $imageName = null;
    $imageHash = null;

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allowed)) {
            $imageName = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['image']['name']);
            $targetPath = "uploads/items/" . $imageName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imageHash = averageHash($targetPath);
            }
        }
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO items1 (name, description, category, location, type, image, image_hash, color_hint, brand_hint, status, date_found) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'available', NOW())");
    mysqli_stmt_bind_param($stmt, "sssssssss", $name, $description, $category, $location, $type, $imageName, $imageHash, $color_hint, $brand_hint);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ai-matching.php?item_id=" . mysqli_insert_id($conn));
        exit();
    } else {
        echo "Failed to upload item.";
    }
}
?>