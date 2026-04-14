<?php
$pageTitle = "Found Items";
include __DIR__ . '/partials/header.php';

$query = "SELECT * FROM items1 WHERE type='found' ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching found items: " . mysqli_error($conn));
}

$total_found = mysqli_num_rows($result);
?>

<style>
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .page-header h2 {
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .page-header p {
        color: rgba(255, 255, 255, .70);
    }

    .page-badge {
        padding: 12px 18px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.10);
        color: #fff;
        font-weight: 700;
    }

    .table-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 24px;
        overflow: hidden;
        backdrop-filter: blur(16px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, .18);
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1100px;
    }

    thead th {
        text-align: left;
        padding: 18px 20px;
        font-size: 13px;
        letter-spacing: .5px;
        color: rgba(255, 255, 255, .65);
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        background: rgba(255, 255, 255, .03);
    }

    tbody td {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, .06);
        vertical-align: middle;
        color: #fff;
    }

    tbody tr:hover {
        background: rgba(255, 255, 255, .03);
    }

    .item-box {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 260px;
    }

    .item-box img {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        object-fit: cover;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
        flex-shrink: 0;
    }

    .item-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .item-desc {
        font-size: 13px;
        color: rgba(255, 255, 255, .64);
        max-width: 280px;
        line-height: 1.5;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-pending {
        background: rgba(245, 158, 11, .18);
        color: #fcd34d;
    }

    .status-approved {
        background: rgba(34, 197, 94, .18);
        color: #86efac;
    }

    .status-claimed {
        background: rgba(59, 130, 246, .18);
        color: #93c5fd;
    }

    .type-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        background: rgba(34, 197, 94, .18);
        color: #86efac;
        text-transform: capitalize;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .actions a {
        text-decoration: none;
        color: #fff;
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .08);
        transition: .3s ease;
    }

    .actions a:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, rgba(56, 189, 248, .18), rgba(139, 92, 246, .18));
    }

    .empty-state {
        padding: 50px 24px;
        text-align: center;
        color: rgba(255, 255, 255, .72);
    }

    .empty-state h3 {
        font-size: 24px;
        margin-bottom: 8px;
        color: #fff;
    }
</style>

<div class="page-header">
    <div>
        <h2>Found Items</h2>
        <p>Manage all found items submitted in the campus lost & found portal.</p>
    </div>
    <div class="page-badge">Total Found Items: <?php echo $total_found; ?></div>
</div>

<div class="table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ITEM DETAILS</th>
                    <th>TYPE</th>
                    <th>CATEGORY</th>
                    <th>LOCATION</th>
                    <th>DATE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_found > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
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

                        $status = strtolower(trim($row['status'] ?? 'pending'));
                        $statusClass = 'status-pending';

                        if ($status === 'approved') {
                            $statusClass = 'status-approved';
                        } elseif ($status === 'claimed') {
                            $statusClass = 'status-claimed';
                        }
                        ?>
                        <tr>
                            <td>
                                <div class="item-box">
                                    <img
                                        src="<?php echo htmlspecialchars($imgPath); ?>"
                                        alt="Item Image"
                                        onerror="this.onerror=null;this.src='../assets/no-image.png';">

                                    <div>
                                        <div class="item-title"><?php echo htmlspecialchars($row['name'] ?? 'No title'); ?></div>
                                        <div class="item-desc"><?php echo htmlspecialchars($row['description'] ?? 'No description'); ?></div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="type-badge">
                                    <?php echo htmlspecialchars($row['type'] ?? '-'); ?>
                                </span>
                            </td>

                            <td><?php echo htmlspecialchars($row['category'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['location'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at'] ?? 'N/A'); ?></td>

                            <td>
                                <span class="status-badge <?php echo htmlspecialchars($statusClass); ?>">
                                    <?php echo htmlspecialchars($row['status'] ?? 'pending'); ?>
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
                        <td colspan="7">
                            <div class="empty-state">
                                <h3>No found items yet</h3>
                                <p>There are currently no records with type = found in your database.</p>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>