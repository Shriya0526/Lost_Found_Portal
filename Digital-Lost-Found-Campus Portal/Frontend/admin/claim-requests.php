<?php
$pageTitle = "Claim Requests";
include __DIR__ . "/partials/header.php";
include __DIR__ . "/../database/db.php";

function addNotificationIfExists($conn, $userId, $title, $message, $type = 'claim_update')
{
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'notifications1'");
    if ($check && mysqli_num_rows($check) > 0) {
        $hasCreatedAt = mysqli_query($conn, "SHOW COLUMNS FROM notifications1 LIKE 'created_at'");
        if ($hasCreatedAt && mysqli_num_rows($hasCreatedAt) > 0) {
            $sql = "INSERT INTO notifications1 (user_id, title, message, type, created_at) VALUES (?, ?, ?, ?, NOW())";
        } else {
            $sql = "INSERT INTO notifications1 (user_id, title, message, type) VALUES (?, ?, ?, ?)";
        }

        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isss", $userId, $title, $message, $type);
            mysqli_stmt_execute($stmt);
        }
    }
}

$hasReviewedAt = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'reviewed_at'")) > 0;
$hasApprovedAt = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'approved_at'")) > 0;
$hasRejectedAt = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'rejected_at'")) > 0;
$hasAdminRemark = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'admin_remark'")) > 0;
$hasCreatedAt = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'created_at'")) > 0;
$hasClaimName = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'claim_name'")) > 0;
$hasStudentId = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'student_id'")) > 0;
$hasEmail = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'email'")) > 0;
$hasPhone = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'phone'")) > 0;
$hasProofText = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'proof_text'")) > 0;
$hasProofPhoto = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'proof_photo'")) > 0;

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['claim_id'])) {
    $action = trim($_POST['action']);
    $claimId = (int)$_POST['claim_id'];
    $remark = trim($_POST['admin_remark'] ?? '');

    if ($claimId > 0 && in_array($action, ['approve', 'reject'], true)) {
        mysqli_begin_transaction($conn);

        try {
            $claimSql = "SELECT c.id, c.item_id, c.user_id, c.status, i.name AS item_name
                         FROM claims1 c
                         INNER JOIN items1 i ON c.item_id = i.id
                         WHERE c.id = ?
                         LIMIT 1";
            $claimStmt = mysqli_prepare($conn, $claimSql);
            mysqli_stmt_bind_param($claimStmt, "i", $claimId);
            mysqli_stmt_execute($claimStmt);
            $claimRes = mysqli_stmt_get_result($claimStmt);
            $claim = mysqli_fetch_assoc($claimRes);

            if (!$claim) {
                throw new Exception("Claim request not found.");
            }

            if (($claim['status'] ?? '') !== 'pending') {
                throw new Exception("This claim request is already processed.");
            }

            $itemId = (int)$claim['item_id'];
            $userId = (int)$claim['user_id'];
            $itemName = $claim['item_name'];

            if ($action === 'approve') {
                $fields = ["status = 'approved'"];
                $types = "";
                $params = [];

                if ($hasAdminRemark) {
                    $fields[] = "admin_remark = ?";
                    $types .= "s";
                    $params[] = $remark;
                }
                if ($hasReviewedAt) $fields[] = "reviewed_at = NOW()";
                if ($hasApprovedAt) $fields[] = "approved_at = NOW()";

                $sql = "UPDATE claims1 SET " . implode(", ", $fields) . " WHERE id = ?";
                $types .= "i";
                $params[] = $claimId;

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, $types, ...$params);
                mysqli_stmt_execute($stmt);

                if ($hasAdminRemark || $hasReviewedAt || $hasRejectedAt) {
                    $fields = ["status = 'rejected'"];
                    $types = "ii";
                    $params = [$itemId, $claimId];

                    if ($hasAdminRemark) {
                        $fields[] = "admin_remark = 'Another claim for this item was approved.'";
                    }
                    if ($hasReviewedAt) $fields[] = "reviewed_at = NOW()";
                    if ($hasRejectedAt) $fields[] = "rejected_at = NOW()";

                    $sql = "UPDATE claims1 SET " . implode(", ", $fields) . " WHERE item_id = ? AND id != ? AND status = 'pending'";
                    $stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($stmt, $types, ...$params);
                    mysqli_stmt_execute($stmt);
                } else {
                    $sql = "UPDATE claims1 SET status = 'rejected' WHERE item_id = ? AND id != ? AND status = 'pending'";
                    $stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($stmt, "ii", $itemId, $claimId);
                    mysqli_stmt_execute($stmt);
                }

                $itemSql = "UPDATE items1 SET status = 'claimed' WHERE id = ?";
                $itemStmt = mysqli_prepare($conn, $itemSql);
                mysqli_stmt_bind_param($itemStmt, "i", $itemId);
                mysqli_stmt_execute($itemStmt);

                addNotificationIfExists($conn, $userId, "Claim Approved", "Your claim for '{$itemName}' has been approved.", "claim_approved");

                $message = "Claim approved successfully.";
                $messageType = "success";
            }

            if ($action === 'reject') {
                $fields = ["status = 'rejected'"];
                $types = "";
                $params = [];

                if ($hasAdminRemark) {
                    $fields[] = "admin_remark = ?";
                    $types .= "s";
                    $params[] = $remark;
                }
                if ($hasReviewedAt) $fields[] = "reviewed_at = NOW()";
                if ($hasRejectedAt) $fields[] = "rejected_at = NOW()";

                $sql = "UPDATE claims1 SET " . implode(", ", $fields) . " WHERE id = ?";
                $types .= "i";
                $params[] = $claimId;

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, $types, ...$params);
                mysqli_stmt_execute($stmt);

                $pendingCheckSql = "SELECT id FROM claims1 WHERE item_id = ? AND status IN ('pending','approved') LIMIT 1";
                $pendingCheckStmt = mysqli_prepare($conn, $pendingCheckSql);
                mysqli_stmt_bind_param($pendingCheckStmt, "i", $itemId);
                mysqli_stmt_execute($pendingCheckStmt);
                $pendingRes = mysqli_stmt_get_result($pendingCheckStmt);

                if (mysqli_num_rows($pendingRes) === 0) {
                    $itemSql = "UPDATE items1 SET status = 'available' WHERE id = ?";
                    $itemStmt = mysqli_prepare($conn, $itemSql);
                    mysqli_stmt_bind_param($itemStmt, "i", $itemId);
                    mysqli_stmt_execute($itemStmt);
                }

                addNotificationIfExists($conn, $userId, "Claim Rejected", "Your claim for '{$itemName}' has been rejected.", "claim_rejected");

                $message = "Claim rejected successfully.";
                $messageType = "error";
            }

            mysqli_commit($conn);
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $message = $e->getMessage();
            $messageType = "error";
        }
    }
}

$search = trim($_GET['search'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$selectClaimName = $hasClaimName ? "c.claim_name" : "u.name";
$selectStudentId = $hasStudentId ? "c.student_id" : "NULL";
$selectEmail = $hasEmail ? "c.email" : "u.email";
$selectPhone = $hasPhone ? "c.phone" : "NULL";
$selectProofText = $hasProofText ? "c.proof_text" : "NULL";
$selectProofPhoto = $hasProofPhoto ? "c.proof_photo" : "NULL";
$selectAdminRemark = $hasAdminRemark ? "c.admin_remark" : "NULL";
$selectClaimDate = $hasCreatedAt ? "c.created_at" : "NULL";

$sql = "SELECT
            c.id AS claim_id,
            c.item_id,
            c.user_id,
            c.status AS claim_status,
            {$selectClaimDate} AS claim_date,
            {$selectAdminRemark} AS admin_remark,
            {$selectProofText} AS proof_text,
            {$selectProofPhoto} AS proof_photo,
            {$selectStudentId} AS student_id,
            {$selectEmail} AS email,
            {$selectPhone} AS phone,
            {$selectClaimName} AS claim_name,
            i.id AS item_db_id,
            i.name AS item_name,
            i.category,
            i.image,
            i.status AS item_status,
            u.name AS claimant_user_name,
            u.email AS claimant_user_email
        FROM claims1 c
        INNER JOIN items1 i ON c.item_id = i.id
        INNER JOIN users u ON c.user_id = u.id
        WHERE 1=1";

$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (
                i.name LIKE ? OR
                u.name LIKE ? OR
                u.email LIKE ? OR
                CAST(c.id AS CHAR) LIKE ?
            )";
    $searchLike = "%" . $search . "%";
    $params[] = $searchLike;
    $params[] = $searchLike;
    $params[] = $searchLike;
    $params[] = $searchLike;
    $types .= "ssss";
}

if ($statusFilter !== '' && in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
    $sql .= " AND c.status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$sql .= " ORDER BY c.id DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$claims = mysqli_stmt_get_result($stmt);

$countSql = "SELECT COUNT(*) AS total FROM claims1";
$countRes = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countRes);
$total_claims = $countRow['total'] ?? 0;
?>

<style>
    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 24px;
        flex-wrap: wrap;
        animation: fadeUp .55s ease;
    }

    .page-head h2 {
        margin: 0 0 8px;
        font-size: 34px;
        line-height: 1.1;
        color: #fff;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .page-head p {
        margin: 0;
        color: rgba(255, 255, 255, .68);
        font-size: 15px;
    }

    .page-count {
        padding: 12px 16px;
        border-radius: 16px;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
        color: #fff;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        backdrop-filter: blur(12px);
    }

    .toolbar {
        display: grid;
        grid-template-columns: 1.2fr 220px 150px;
        gap: 14px;
        margin-bottom: 22px;
        animation: fadeUp .7s ease;
    }

    .input,
    .select,
    .filter-btn,
    .remark-input {
        height: 50px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, .08);
        outline: none;
        background: rgba(255, 255, 255, .06);
        color: #fff;
        padding: 0 16px;
        font-size: 14px;
        transition: .28s ease;
        backdrop-filter: blur(10px);
    }

    .remark-input {
        height: 42px;
        width: 180px;
    }

    .input::placeholder,
    .remark-input::placeholder {
        color: rgba(255, 255, 255, .5);
    }

    .select option {
        color: #000;
    }

    .filter-btn {
        cursor: pointer;
        font-weight: 700;
        background: linear-gradient(135deg, #38bdf8, #7c3aed);
        border: none;
        box-shadow: 0 14px 24px rgba(124, 58, 237, .25);
    }

    .table-card {
        background: rgba(255, 255, 255, .04);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .22);
        backdrop-filter: blur(14px);
        animation: fadeUp .9s ease;
    }

    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1400px;
    }

    thead th {
        text-align: left;
        padding: 20px 22px;
        color: #fff;
        font-size: 13px;
        letter-spacing: .08em;
        font-weight: 800;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        background: rgba(255, 255, 255, .03);
        white-space: nowrap;
    }

    tbody td {
        padding: 18px 22px;
        vertical-align: middle;
        color: #f3f4f6;
        border-bottom: 1px solid rgba(255, 255, 255, .06);
    }

    tbody tr:hover {
        background: rgba(255, 255, 255, .035);
    }

    .thumb-row {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 240px;
    }

    .thumb {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        object-fit: cover;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
        box-shadow: 0 10px 20px rgba(0, 0, 0, .18);
        flex-shrink: 0;
    }

    .item-title {
        font-weight: 800;
        color: #fff;
        font-size: 16px;
        line-height: 1.35;
        margin-bottom: 4px;
    }

    .sub {
        color: rgba(255, 255, 255, .62);
        font-size: 13px;
        line-height: 1.45;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 92px;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        text-transform: capitalize;
        letter-spacing: .02em;
        border: 1px solid transparent;
    }

    .badge.pending {
        background: rgba(245, 158, 11, .14);
        color: #fcd34d;
        border-color: rgba(245, 158, 11, .22);
    }

    .badge.approved {
        background: rgba(34, 197, 94, .14);
        color: #86efac;
        border-color: rgba(34, 197, 94, .22);
    }

    .badge.rejected {
        background: rgba(239, 68, 68, .14);
        color: #fca5a5;
        border-color: rgba(239, 68, 68, .22);
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .act-btn {
        border: none;
        color: #fff;
        padding: 10px 14px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 700;
    }

    .approve {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .reject {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .proof-link {
        color: #93c5fd;
        text-decoration: none;
    }

    .proof-link:hover {
        text-decoration: underline;
    }

    .alert {
        margin-bottom: 16px;
        padding: 14px 16px;
        border-radius: 14px;
        font-weight: 600;
    }

    .alert.success {
        background: rgba(34, 197, 94, .14);
        color: #86efac;
        border: 1px solid rgba(34, 197, 94, .22);
    }

    .alert.error {
        background: rgba(239, 68, 68, .14);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, .22);
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: rgba(255, 255, 255, .65);
        font-weight: 600;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width:900px) {
        .page-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .toolbar {
            grid-template-columns: 1fr;
        }

        .page-head h2 {
            font-size: 28px;
        }
    }
</style>

<div class="page-head">
    <div>
        <h2>Claim Requests</h2>
        <p>Review and process item claim requests</p>
    </div>
    <div class="page-count">Total Claims: <?php echo (int)$total_claims; ?></div>
</div>

<?php if ($message !== '') { ?>
    <div class="alert <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php } ?>

<form method="GET" class="toolbar">
    <input type="text" name="search" class="input" placeholder="Search claims..." value="<?php echo htmlspecialchars($search); ?>">
    <select name="status" class="select">
        <option value="">All Status</option>
        <option value="pending" <?php echo ($statusFilter === 'pending') ? 'selected' : ''; ?>>Pending</option>
        <option value="approved" <?php echo ($statusFilter === 'approved') ? 'selected' : ''; ?>>Approved</option>
        <option value="rejected" <?php echo ($statusFilter === 'rejected') ? 'selected' : ''; ?>>Rejected</option>
    </select>
    <button type="submit" class="filter-btn">Apply Filter</button>
</form>

<div class="table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ITEM</th>
                    <th>CLAIMANT</th>
                    <th>CONTACT</th>
                    <th>PROOF</th>
                    <th>CLAIM DATE</th>
                    <th>STATUS</th>
                    <th>ADMIN ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($claims && mysqli_num_rows($claims) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($claims)) { ?>
                        <?php
                        $rawImage = $row['image'] ?? '';
                        $imgPath = '../assets/no-image.png';
                        if (!empty($rawImage)) {
                            $cleanImage = basename(trim($rawImage));
                            $serverPath = __DIR__ . '/../uploads/items/' . $cleanImage;
                            if (file_exists($serverPath)) {
                                $imgPath = '../uploads/items/' . rawurlencode($cleanImage);
                            }
                        }

                        $proofPhoto = trim($row['proof_photo'] ?? '');
                        $statusClass = strtolower(trim($row['claim_status'] ?? 'pending'));
                        if (!in_array($statusClass, ['pending', 'approved', 'rejected'], true)) {
                            $statusClass = 'pending';
                        }
                        ?>
                        <tr>
                            <td>
                                <div class="thumb-row">
                                    <img src="<?php echo htmlspecialchars($imgPath); ?>" class="thumb" alt="Item Image" onerror="this.onerror=null;this.src='../assets/no-image.png';">
                                    <div>
                                        <div class="item-title"><?php echo htmlspecialchars($row['item_name'] ?? 'No item'); ?></div>
                                        <div class="sub">Item ID: <?php echo (int)($row['item_id'] ?? 0); ?></div>
                                        <div class="sub"><?php echo htmlspecialchars($row['category'] ?? ''); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['claim_name'] ?: $row['claimant_user_name'] ?: 'Unknown User'); ?></strong>
                                <div class="sub">Claim ID: <?php echo (int)($row['claim_id'] ?? 0); ?></div>
                                <div class="sub">Student ID: <?php echo htmlspecialchars($row['student_id'] ?? 'N/A'); ?></div>
                            </td>
                            <td>
                                <div><?php echo htmlspecialchars($row['email'] ?: $row['claimant_user_email'] ?: '-'); ?></div>
                                <div class="sub"><?php echo htmlspecialchars($row['phone'] ?? 'No phone'); ?></div>
                            </td>
                            <td>
                                <div class="sub" style="margin-bottom:6px;">
                                    <?php echo nl2br(htmlspecialchars($row['proof_text'] ?? 'No proof text')); ?>
                                </div>
                                <?php if ($proofPhoto !== '') { ?>
                                    <a class="proof-link" href="../<?php echo htmlspecialchars($proofPhoto); ?>" target="_blank">View Proof Photo</a>
                                <?php } else { ?>
                                    <span class="sub">No photo</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php echo !empty($row['claim_date']) ? date('d/m/Y h:i A', strtotime($row['claim_date'])) : '-'; ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $statusClass; ?>">
                                    <?php echo htmlspecialchars(ucfirst($row['claim_status'] ?? 'pending')); ?>
                                </span>
                                <?php if (!empty($row['admin_remark'])) { ?>
                                    <div class="sub" style="margin-top:8px;">Remark: <?php echo htmlspecialchars($row['admin_remark']); ?></div>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($statusClass === 'pending') { ?>
                                    <div class="actions">
                                        <form method="POST" style="display:flex; gap:8px; flex-wrap:wrap;">
                                            <input type="hidden" name="claim_id" value="<?php echo (int)$row['claim_id']; ?>">
                                            <input type="text" name="admin_remark" class="remark-input" placeholder="Remark (optional)">
                                            <button type="submit" name="action" value="approve" class="act-btn approve" onclick="return confirm('Approve this claim?')">Approve</button>
                                            <button type="submit" name="action" value="reject" class="act-btn reject" onclick="return confirm('Reject this claim?')">Reject</button>
                                        </form>
                                    </div>
                                <?php } else { ?>
                                    <span class="sub">Already processed</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">No claim requests found.</div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>