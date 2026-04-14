<?php
session_start();
include "database/db.php";

header('Content-Type: application/json');

function sendJson($status, $message, $extra = [])
{
    echo json_encode(array_merge([
        'status' => $status,
        'message' => $message
    ], $extra));
    exit();
}

if (!isset($_SESSION['user'])) {
    sendJson('error', 'Please login first.');
}

$user_id = (int)($_SESSION['user']['id'] ?? 0);

$item_id     = (int)($_POST['item_id'] ?? 0);
$name        = trim($_POST['name'] ?? '');
$student_id  = trim($_POST['student_id'] ?? '');
$email       = trim($_POST['email'] ?? '');
$phone       = trim($_POST['phone'] ?? '');
$proof       = trim($_POST['proof'] ?? '');

if ($user_id <= 0) {
    sendJson('error', 'Invalid user session.');
}

if ($item_id <= 0) {
    sendJson('error', 'Invalid item.');
}

if ($name === '' || $student_id === '' || $email === '' || $proof === '') {
    sendJson('error', 'Please fill all required fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJson('error', 'Please enter a valid email address.');
}

$itemCheck = mysqli_prepare($conn, "SELECT id, name, status, type FROM items1 WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($itemCheck, "i", $item_id);
mysqli_stmt_execute($itemCheck);
$itemResult = mysqli_stmt_get_result($itemCheck);
$item = mysqli_fetch_assoc($itemResult);

if (!$item) {
    sendJson('error', 'Item not found.');
}

if (strtolower($item['status']) === 'claimed') {
    sendJson('error', 'This item is already claimed.');
}

$dupCheck = mysqli_prepare($conn, "
    SELECT id, status 
    FROM claims1 
    WHERE item_id = ? AND user_id = ? AND status IN ('pending','approved')
    LIMIT 1
");
mysqli_stmt_bind_param($dupCheck, "ii", $item_id, $user_id);
mysqli_stmt_execute($dupCheck);
$dupResult = mysqli_stmt_get_result($dupCheck);

if (mysqli_fetch_assoc($dupResult)) {
    sendJson('error', 'You already sent a claim request for this item.');
}

$proof_photo = '';
$uploadDir = __DIR__ . "/uploads/claim-proofs/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (isset($_FILES['proof_photo']) && $_FILES['proof_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['proof_photo']['error'] !== UPLOAD_ERR_OK) {
        sendJson('error', 'Photo upload failed. Please try again.');
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $fileName = $_FILES['proof_photo']['name'];
    $tmpName = $_FILES['proof_photo']['tmp_name'];
    $fileSize = $_FILES['proof_photo']['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowedExt, true)) {
        sendJson('error', 'Only JPG, JPEG, PNG, and WEBP images are allowed.');
    }

    if ($fileSize > 5 * 1024 * 1024) {
        sendJson('error', 'Photo size must be less than 5MB.');
    }

    $newFileName = "proof_" . $user_id . "_" . $item_id . "_" . time() . "." . $fileExt;
    $targetPath = $uploadDir . $newFileName;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        sendJson('error', 'Failed to save uploaded photo.');
    }

    $proof_photo = "uploads/claim-proofs/" . $newFileName;
}

mysqli_begin_transaction($conn);

try {
    $columnsToCheck = [
        "claim_name" => "ALTER TABLE claims1 ADD COLUMN claim_name VARCHAR(150) NULL AFTER user_id",
        "student_id" => "ALTER TABLE claims1 ADD COLUMN student_id VARCHAR(100) NULL AFTER claim_name",
        "email" => "ALTER TABLE claims1 ADD COLUMN email VARCHAR(150) NULL AFTER student_id",
        "phone" => "ALTER TABLE claims1 ADD COLUMN phone VARCHAR(30) NULL AFTER email",
        "proof_text" => "ALTER TABLE claims1 ADD COLUMN proof_text TEXT NULL AFTER phone",
        "proof_photo" => "ALTER TABLE claims1 ADD COLUMN proof_photo VARCHAR(255) NULL AFTER proof_text",
        "admin_remark" => "ALTER TABLE claims1 ADD COLUMN admin_remark TEXT NULL AFTER proof_photo",
        "approved_at" => "ALTER TABLE claims1 ADD COLUMN approved_at DATETIME NULL AFTER admin_remark",
        "rejected_at" => "ALTER TABLE claims1 ADD COLUMN rejected_at DATETIME NULL AFTER approved_at",
        "claim_date" => "ALTER TABLE claims1 ADD COLUMN claim_date DATETIME NULL AFTER status"
    ];

    foreach ($columnsToCheck as $column => $query) {
        $checkColumn = mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE '$column'");
        if ($checkColumn && mysqli_num_rows($checkColumn) == 0) {
            mysqli_query($conn, $query);
        }
    }

    $stmt = mysqli_prepare($conn, "
        INSERT INTO claims1 
        (item_id, user_id, claim_name, student_id, email, phone, proof_text, proof_photo, status, claim_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
    ");
    mysqli_stmt_bind_param(
        $stmt,
        "iissssss",
        $item_id,
        $user_id,
        $name,
        $student_id,
        $email,
        $phone,
        $proof,
        $proof_photo
    );
    mysqli_stmt_execute($stmt);

    $pendingStatus = 'pending';
    $updateItem = mysqli_prepare($conn, "UPDATE items1 SET status = ? WHERE id = ? AND status != 'claimed'");
    mysqli_stmt_bind_param($updateItem, "si", $pendingStatus, $item_id);
    mysqli_stmt_execute($updateItem);

    $notificationTable = mysqli_query($conn, "SHOW TABLES LIKE 'notifications1'");
    if ($notificationTable && mysqli_num_rows($notificationTable) > 0) {
        $msg = "New claim request received for item: " . $item['name'];
        $forAdmin = mysqli_prepare($conn, "
            INSERT INTO notifications1 (user_id, title, message, type, created_at)
            VALUES (NULL, 'New Claim Request', ?, 'admin_claim', NOW())
        ");
        if ($forAdmin) {
            mysqli_stmt_bind_param($forAdmin, "s", $msg);
            mysqli_stmt_execute($forAdmin);
        }
    }

    mysqli_commit($conn);

    sendJson('success', 'Claim request submitted successfully. Waiting for admin approval.');
} catch (Exception $e) {
    mysqli_rollback($conn);
    sendJson('error', 'Failed to submit claim request.');
}
?>