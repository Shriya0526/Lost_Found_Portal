<?php
$pageTitle = "Lost Items Reported";
include "partials/header.php";

$search = trim($_GET['search'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$sql = "SELECT * FROM items1 WHERE type = 'lost'";
$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ? OR location LIKE ?)";
    $searchLike = "%" . $search . "%";
    $params[] = $searchLike;
    $params[] = $searchLike;
    $params[] = $searchLike;
    $params[] = $searchLike;
    $types .= "ssss";
}

if ($statusFilter !== '' && in_array($statusFilter, ['open', 'pending', 'claimed'])) {
    $sql .= " AND status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);

$countSql = "SELECT COUNT(*) AS total FROM items1 WHERE type = 'lost'";
$countRes = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countRes);
$total_items = $countRow['total'] ?? 0;
?>

<style>
/* ================= HEADER ================= */
.page-head {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.page-head h2 {
    color: #fff;
    font-size: 32px;
    font-weight: 800;
}

.page-count {
    padding: 10px 16px;
    border-radius: 14px;
    background: rgba(255,255,255,0.06);
    color: white;
}

/* ================= TABLE ================= */
.table-card {
    background: rgba(255,255,255,0.05);
    border-radius: 24px;
    overflow: hidden;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead th {
    padding: 16px;
    color: #fff;
    text-align: left;
}

tbody td {
    padding: 16px;
    color: #eee;
    border-top: 1px solid rgba(255,255,255,0.08);
}

/* ================= IMAGE ================= */
.item-flex {
    display: flex;
    gap: 12px;
    align-items: center;
}

.thumb {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    object-fit: cover;
}

/* ================= STATUS ================= */
.status-pill {
    padding: 8px 18px;
    border-radius: 999px;
    font-weight: 700;
}

.status-pill.open {
    background: rgba(245,158,11,0.2);
    color: #fbbf24;
}

.status-pill.pending {
    background: rgba(59,130,246,0.2);
    color: #60a5fa;
}

.status-pill.claimed {
    background: rgba(34,197,94,0.2);
    color: #4ade80;
}

/* ================= ACTIONS ================= */
.actions {
    display: flex;
    gap: 10px;
}

.icon-box {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.05);
    text-decoration: none;
    font-size: 18px;
    color: white;
    transition: 0.3s;
}

.icon-box:hover {
    transform: translateY(-3px);
}

.icon-box.view:hover {
    background: rgba(147,51,234,0.25);
}

.icon-box.edit:hover {
    background: rgba(249,115,22,0.25);
}

.icon-box.delete:hover {
    background: rgba(239,68,68,0.25);
}

/* ================= EMPTY ================= */
.empty-state {
    text-align: center;
    padding: 30px;
    color: #aaa;
}
</style>

<div class="page-head">
    <div>
        <h2>Lost Items Reported</h2>
        <p style="color:#aaa;">Manage lost items</p>
    </div>
    <div class="page-count">Total: <?php echo $total_items; ?></div>
</div>

<div class="table-card">
<table>
<thead>
<tr>
    <th>ITEM</th>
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
$image = $row['image'] ?? '';
$imgPath = !empty($image) ? "../uploads/items/".$image : "../assets/no-image.png";
$status = strtolower($row['status'] ?? 'open');
?>

<tr>

<td>
    <div class="item-flex">
        <img src="<?php echo $imgPath; ?>" class="thumb">
        <div>
            <div><b><?php echo htmlspecialchars($row['name']); ?></b></div>
            <small><?php echo htmlspecialchars($row['description']); ?></small>
        </div>
    </div>
</td>

<td><?php echo htmlspecialchars($row['category']); ?></td>
<td><?php echo htmlspecialchars($row['location']); ?></td>
<td><?php echo htmlspecialchars($row['created_at']); ?></td>

<td>
    <span class="status-pill <?php echo $status; ?>">
        <?php echo ucfirst($status); ?>
    </span>
</td>

<td>
    <div class="actions">
        <a href="view-item.php?id=<?php echo $row['id']; ?>" class="icon-box view">👁</a>
        <a href="edit-item.php?id=<?php echo $row['id']; ?>" class="icon-box edit">✏️</a>
        <a href="delete-item.php?id=<?php echo $row['id']; ?>" class="icon-box delete"
           onclick="return confirm('Delete item?')">🗑</a>
    </div>
</td>

</tr>

<?php } ?>
<?php } else { ?>
<tr>
<td colspan="6">
    <div class="empty-state">No items found</div>
</td>
</tr>
<?php } ?>
</tbody>

</table>
</div>

<?php include "partials/footer.php"; ?>