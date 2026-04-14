<?php
include "database/db.php";

header('Content-Type: application/json');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Item ID is required"
    ]);
    exit();
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM items1 WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode([
        "success" => true,
        "id" => $row['id'],
        "name" => $row['name'] ?? '',
        "description" => $row['description'] ?? '',
        "location" => $row['location'] ?? '',
        "category" => $row['category'] ?? '',
        "type" => $row['type'] ?? '',
        "status" => $row['status'] ?? 'available',
        "image" => $row['image'] ?? '',
        "date_found" => !empty($row['date_found']) ? date("d/m/Y", strtotime($row['date_found'])) : '',
        "reporter_contact" => $row['reporter_contact'] ?? ''
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Item not found"
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>