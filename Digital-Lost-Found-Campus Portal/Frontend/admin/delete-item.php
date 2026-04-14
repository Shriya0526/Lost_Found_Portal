<?php
session_start();
include "database/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: manage-items.php?error=invalid_id");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT id, image, type FROM items1 WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    header("Location: manage-items.php?error=item_not_found");
    exit();
}

mysqli_begin_transaction($conn);

try {
    $deleteClaims = mysqli_prepare($conn, "DELETE FROM claims1 WHERE item_id = ?");
    mysqli_stmt_bind_param($deleteClaims, "i", $id);
    mysqli_stmt_execute($deleteClaims);

    $deleteItem = mysqli_prepare($conn, "DELETE FROM items1 WHERE id = ?");
    mysqli_stmt_bind_param($deleteItem, "i", $id);
    mysqli_stmt_execute($deleteItem);

    $imageName = trim($item['image'] ?? '');
    if (!empty($imageName)) {
        $imagePath = __DIR__ . '/../uploads/' . basename($imageName);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    mysqli_commit($conn);

    $redirectPage = "manage-items.php?success=deleted";
    if (($item['type'] ?? '') === 'found') {
        $redirectPage = "found-items.php?success=deleted";
    } elseif (($item['type'] ?? '') === 'lost') {
        $redirectPage = "lost-items.php?success=deleted";
    }

    header("Location: " . $redirectPage);
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    header("Location: manage-items.php?error=delete_failed");
    exit();
}
?>