<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "database/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$claim_id = (int)($_POST['claim_id'] ?? 0);
$action = $_POST['action'] ?? '';
$admin_remark = trim($_POST['admin_remark'] ?? '');

if ($claim_id <= 0 || !in_array($action, ['approved', 'rejected'])) {
    header("Location: claim-requests.php");
    exit();
}

$getClaim = mysqli_prepare($conn, "SELECT * FROM claims1 WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($getClaim, "i", $claim_id);
mysqli_stmt_execute($getClaim);
$claimResult = mysqli_stmt_get_result($getClaim);
$claim = mysqli_fetch_assoc($claimResult);

if (!$claim || $claim['status'] !== 'pending') {
    header("Location: claim-requests.php");
    exit();
}

if ($action === 'rejected' && $admin_remark === '') {
    header("Location: claim-requests.php?error=reason_required");
    exit();
}

mysqli_begin_transaction($conn);

try {
    $updateClaim = mysqli_prepare($conn, "
        UPDATE claims1
        SET status = ?, admin_remark = ?, reviewed_at = NOW()
        WHERE id = ?
    ");
    mysqli_stmt_bind_param($updateClaim, "ssi", $action, $admin_remark, $claim_id);
    mysqli_stmt_execute($updateClaim);

    if ($action === 'approved') {
        $itemStatus = 'claimed';
        $updateItem = mysqli_prepare($conn, "UPDATE items1 SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($updateItem, "si", $itemStatus, $claim['item_id']);
        mysqli_stmt_execute($updateItem);

        $rejectText = 'Another claim for this item was approved.';
        $rejectOthers = mysqli_prepare($conn, "
            UPDATE claims1
            SET status = 'rejected', admin_remark = ?, reviewed_at = NOW()
            WHERE item_id = ? AND id != ? AND status = 'pending'
        ");
        mysqli_stmt_bind_param($rejectOthers, "sii", $rejectText, $claim['item_id'], $claim_id);
        mysqli_stmt_execute($rejectOthers);

        $notifTitle = "Claim Approved";
        $notifText = "Your claim request for item #{$claim['item_id']} has been approved by admin.";
        $notifStatus = "unread";
    } else {
        $checkPending = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM claims1 WHERE item_id = ? AND status = 'pending'");
        mysqli_stmt_bind_param($checkPending, "i", $claim['item_id']);
        mysqli_stmt_execute($checkPending);
        $pendingResult = mysqli_stmt_get_result($checkPending);
        $pendingData = mysqli_fetch_assoc($pendingResult);

        if ((int)$pendingData['total'] === 0) {
            $availableStatus = 'available';
            $updateItem = mysqli_prepare($conn, "UPDATE items1 SET status = ? WHERE id = ? AND status != 'claimed'");
            mysqli_stmt_bind_param($updateItem, "si", $availableStatus, $claim['item_id']);
            mysqli_stmt_execute($updateItem);
        }

        $notifTitle = "Claim Rejected";
        $notifText = "Your claim request for item #{$claim['item_id']} has been rejected by admin. Reason: " . $admin_remark;
        $notifStatus = "unread";
    }

    $insertNotif = mysqli_prepare($conn, "
        INSERT INTO notifications1 (user_id, text, status, created_at)
        VALUES (?, ?, ?, NOW())
    ");
    mysqli_stmt_bind_param($insertNotif, "iss", $claim['user_id'], $notifText, $notifStatus);
    mysqli_stmt_execute($insertNotif);

    mysqli_commit($conn);
    header("Location: claim-requests.php?success=1");
    exit();
} catch (Exception $e) {
    mysqli_rollback($conn);
    header("Location: claim-requests.php?error=failed");
    exit();
}
?>