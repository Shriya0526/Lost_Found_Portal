<?php
$pageTitle = "Manage Items";
include "partials/header.php";

$search   = trim($_GET['search'] ?? '');
$status   = trim($_GET['status'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM items1 WHERE 1";
$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (name LIKE ? OR description LIKE ? OR location LIKE ?)";
    $searchLike = "%{$search}%";
    $params[] = $searchLike;
    $params[] = $searchLike;
    $params[] = $searchLike;
    $types .= "sss";
}

if ($status !== '') {
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
$total_items = mysqli_num_rows($items);
?>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .page-header h1 {
        font-size: 34px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
    }

    .page-header p {
        color: rgba(255, 255, 255, .72);
        margin: 0;
    }

    .muted {
        padding: 12px 16px;
        border-radius: 14px;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
        color: #fff;
        font-weight: 700;
    }

    .filter-bar {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .input,
    .select {
        height: 48px;
        border: none;
        outline: none;
        border-radius: 14px;
        padding: 0 16px;
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .08);
        color: #fff;
        font-size: 15px;
    }

    .input {
        min-width: 280px;
        flex: 1;
    }

    .input::placeholder {
        color: rgba(255, 255, 255, .55);
    }

    .select option {
        color: #000;
    }

    .filter-btn {
        height: 48px;
        padding: 0 18px;
        border: none;
        border-radius: 14px;
        color: #fff;
        font-weight: 700;
        cursor: pointer;
        background: linear-gradient(135deg, #38bdf8, #7c3aed);
        box-shadow: 0 12px 24px rgba(124, 58, 237, .22);
    }

    .table-panel {
        background: rgba(255, 255, 255, .04);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 24px;
        overflow: hidden;
        backdrop-filter: blur(12px);
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        min-width: 1180px;
        border-collapse: collapse;
    }

    thead th {
        text-align: left;
        padding: 18px 20px;
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        white-space: nowrap;
    }

    tbody td {
        padding: 20px;
        vertical-align: middle;
        border-bottom: 1px solid rgba(255, 255, 255, .06);
        color: #f8fafc;
    }

    tbody tr:hover {
        background: rgba(255, 255, 255, .03);
    }

    .item-flex {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 340px;
    }

    .thumb {
        width: 72px;
        height: 72px;
        border-radius: 18px;
        object-fit: cover;
        display: block;
        flex-shrink: 0;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
    }

    .title {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 6px;
    }

    .subtext {
        font-size: 14px;
        line-height: 1.5;
        color: rgba(255, 255, 255, .68);
        max-width: 420px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .badge.open {
        background: rgba(59, 130, 246, .18);
        color: #93c5fd;
    }

    .badge.claimed {
        background: rgba(34, 197, 94, .18);
        color: #86efac;
    }

    .badge.pending {
        background: rgba(245, 158, 11, .18);
        color: #fcd34d;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .actions a {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border-radius: 12px;
        color: #fff;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .08);
        transition: .25s ease;
    }

    .actions a:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, rgba(56, 189, 248, .18), rgba(139, 92, 246, .18));
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: rgba(255, 255, 255, .70);
    }
</style>

<div class="page-header">
    <div>
        <h1>Manage Items</h1>
        <p>View and manage all reported lost & found items</p>
    </div>
    <div class="muted">Total Items: <?php echo $total_items; ?></div>
</div>

<form method="GET" class="filter-bar">
    <input
        type="text"
        name="search"
        class="input"
        placeholder="Search items..."
        value="<?php echo htmlspecialchars($search); ?>">

    <select name="status" class="select">
        <option value="">All Status</option>
        <option value="open" <?php echo ($status === 'open') ? 'selected' : ''; ?>>Open</option>
        <option value="claimed" <?php echo ($status === 'claimed') ? 'selected' : ''; ?>>Claimed</option>
        <option value="pending" <?php echo ($status === 'pending') ? 'selected' : ''; ?>>Pending</option>
    </select>

    <select name="category" class="select">
        <option value="">All Categories</option>
        <option value="Books" <?php echo ($category === 'Books') ? 'selected' : ''; ?>>Books</option>
        <option value="Electronics" <?php echo ($category === 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
        <option value="ID Card" <?php echo ($category === 'ID Card') ? 'selected' : ''; ?>>ID Card</option>
        <option value="Accessories" <?php echo ($category === 'Accessories') ? 'selected' : ''; ?>>Accessories</option>
    </select>

    <button type="submit" class="filter-btn">Filter</button>
</form>

<div class="table-panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ITEM DETAILS</th>
                    <th>CATEGORY</th>
                    <th>LOCATION</th>
                    <th>DATE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_items > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($items)) { ?>
                        <?php
                        $rawImage = $row['image'] ?? '';
                        $cleanImage = basename(trim($rawImage));

                        $imgPath = '../assets/no-image.png';

                        if (!empty($cleanImage)) {
                            $browserPath = '../uploads/items/' . $cleanImage;
                            $serverPath = __DIR__ . '/../uploads/items/' . $cleanImage;

                            if (file_exists($serverPath)) {
                                $imgPath = $browserPath;
                            }
                        }

                        $statusClass = strtolower(trim($row['status'] ?? 'open'));
                        ?>
                        <tr>
                            <td>
                                <div class="item-flex">
                                    <img
                                        src="<?php echo htmlspecialchars($imgPath); ?>"
                                        alt="Item Image"
                                        class="thumb"
                                        onerror="this.onerror=null;this.src='../assets/no-image.png';">

                                    <div>
                                        <div class="title"><?php echo htmlspecialchars($row['name'] ?? 'No title'); ?></div>
                                        <div class="subtext"><?php echo htmlspecialchars($row['description'] ?? 'No description'); ?></div>
                                    </div>
                                </div>
                            </td>

                            <td><?php echo htmlspecialchars($row['category'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['location'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at'] ?? '-'); ?></td>

                            <td>
                                <span class="badge <?php echo htmlspecialchars($statusClass); ?>">
                                    <?php echo htmlspecialchars($row['status'] ?? 'open'); ?>
                                </span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="view-item.php?id=<?php echo (int)$row['id']; ?>" title="View">👁</a>
                                    <a href="edit-item.php?id=<?php echo (int)$row['id']; ?>" title="Edit">✏️</a>
                                    <a href="delete-item.php?id=<?php echo (int)$row['id']; ?>" title="Delete" onclick="return confirm('Are you sure you want to delete this item?')">🗑️</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">No items found.</div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "partials/footer.php"; ?>