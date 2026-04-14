<?php
$pageTitle = "Claimed Items";
include __DIR__ . "/partials/header.php";
include __DIR__ . "/../database/db.php";

$search = trim($_GET['search'] ?? '');

$hasClaimName = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'claim_name'")) > 0;
$hasEmail = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'email'")) > 0;
$hasPhone = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'phone'")) > 0;
$hasCreatedAt = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM claims1 LIKE 'created_at'")) > 0;

$selectClaimName = $hasClaimName ? "c.claim_name" : "'Unknown Owner'";
$selectEmail = $hasEmail ? "c.email" : "NULL";
$selectPhone = $hasPhone ? "c.phone" : "NULL";
$selectClaimDate = $hasCreatedAt ? "c.created_at" : "NULL";

$sql = "SELECT 
            i.id,
            i.name,
            i.category,
            i.image,
            i.status,
            {$selectClaimDate} AS claim_date,
            {$selectClaimName} AS claim_name,
            {$selectEmail} AS claimant_email,
            {$selectPhone} AS claimant_phone
        FROM items1 i
        LEFT JOIN claims1 c ON c.item_id = i.id AND c.status = 'approved'
        WHERE i.status = 'claimed'";

$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (i.name LIKE ? OR i.category LIKE ?)";
    $searchLike = "%" . $search . "%";
    $params[] = $searchLike;
    $params[] = $searchLike;
    $types .= "ss";
}

$sql .= " ORDER BY i.id DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);

$countSql = "SELECT COUNT(*) AS total FROM items1 WHERE status = 'claimed'";
$countRes = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countRes);
$total_items = $countRow['total'] ?? 0;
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
        grid-template-columns: 1fr 150px;
        gap: 14px;
        margin-bottom: 22px;
        animation: fadeUp .7s ease;
    }

    .input,
    .filter-btn {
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

    .input::placeholder {
        color: rgba(255, 255, 255, .5);
    }

    .input:focus {
        border-color: rgba(56, 189, 248, .45);
        box-shadow: 0 0 0 4px rgba(56, 189, 248, .10);
        transform: translateY(-1px);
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
        min-width: 1100px;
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
        border: 1px solid transparent;
        background: rgba(34, 197, 94, .14);
        color: #86efac;
        border-color: rgba(34, 197, 94, .22);
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .icon-btn {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, .08);
        background: rgba(255, 255, 255, .05);
        transition: .28s ease;
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, .14);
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

    @media (max-width: 900px) {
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
        <h2>Claimed Items</h2>
        <p>Track items already collected by owners</p>
    </div>
    <div class="page-count">Total Claimed Items: <?php echo (int)$total_items; ?></div>
</div>

<form method="GET" class="toolbar">
    <input type="text" name="search" class="input" placeholder="Search claimed items..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="filter-btn">Search</button>
</form>

<div class="table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ITEM</th>
                    <th>OWNER</th>
                    <th>CLAIMED DATE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items && mysqli_num_rows($items) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($items)) { ?>
                        <?php
                        $rawImage = $row['image'] ?? '';
                        $cleanImage = basename(trim($rawImage));
                        $imgPath = '../assets/no-image.png';

                        if (!empty($cleanImage)) {
                            $serverPath = __DIR__ . '/../uploads/items/' . $cleanImage;
                            if (file_exists($serverPath)) {
                                $imgPath = '../uploads/items/' . rawurlencode($cleanImage);
                            }
                        }
                        ?>
                        <tr>
                            <td>
                                <div class="thumb-row">
                                    <img src="<?php echo htmlspecialchars($imgPath); ?>" class="thumb" alt="Item Image" onerror="this.onerror=null;this.src='../assets/no-image.png';">
                                    <div>
                                        <div class="item-title"><?php echo htmlspecialchars($row['name'] ?? 'No title'); ?></div>
                                        <div class="sub"><?php echo htmlspecialchars($row['category'] ?? '-'); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:800;color:#fff;">
                                    <?php echo htmlspecialchars($row['claim_name'] ?? 'Unknown Owner'); ?>
                                </div>
                                <div class="sub"><?php echo htmlspecialchars($row['claimant_email'] ?? '-'); ?></div>
                                <div class="sub"><?php echo htmlspecialchars($row['claimant_phone'] ?? '-'); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($row['claim_date'] ?? '-'); ?></td>
                            <td><span class="badge">Claimed</span></td>
                            <td>
                                <div class="actions">
                                    <a href="view-item.php?id=<?php echo (int)$row['id']; ?>" class="icon-btn" title="View">👁</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">No claimed items found.</div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>