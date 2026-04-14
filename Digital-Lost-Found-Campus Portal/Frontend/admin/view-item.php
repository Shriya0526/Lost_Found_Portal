<?php
$pageTitle = "View Item";
include "partials/header.php";
include __DIR__ . "/../database/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid item ID");
}

$id = (int) $_GET['id'];

$sql = "SELECT 
            i.*,
            c.claim_name,
            c.student_id,
            c.email AS claimant_email,
            c.phone AS claimant_phone,
            c.claim_date,
            c.admin_remark,
            c.status AS claim_status
        FROM items1 i
        LEFT JOIN claims1 c 
            ON c.item_id = i.id 
           AND c.status = 'approved'
        WHERE i.id = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$row = mysqli_fetch_assoc($result)) {
    die("Item not found");
}

$rawImage = $row['image'] ?? '';
$cleanImage = basename(trim($rawImage));
$imgPath = '../assets/no-image.png';

if (!empty($cleanImage)) {
    $serverPath = __DIR__ . '/../uploads/items/' . $cleanImage;
    if (file_exists($serverPath)) {
        $imgPath = '../uploads/items/' . rawurlencode($cleanImage);
    }
}

$itemStatus = strtolower(trim($row['status'] ?? 'open'));
$claimStatus = strtolower(trim($row['claim_status'] ?? ''));
$statusClass = in_array($itemStatus, ['open', 'claimed', 'pending', 'available', 'lost', 'found']) ? $itemStatus : 'open';
?>

<style>
    .page-header{
        margin-bottom:24px;
    }

    .page-header h1{
        margin:0 0 8px;
        color:#fff;
        font-size:32px;
        font-weight:800;
    }

    .page-header p{
        margin:0;
        color:rgba(255,255,255,.68);
    }

    .view-card{
        display:grid;
        grid-template-columns: 380px 1fr;
        gap:28px;
        background:rgba(255,255,255,.04);
        border:1px solid rgba(255,255,255,.08);
        border-radius:28px;
        padding:28px;
        backdrop-filter:blur(12px);
        box-shadow:0 24px 60px rgba(0,0,0,.18);
    }

    .view-image{
        width:100%;
        height:360px;
        border-radius:24px;
        object-fit:cover;
        background:rgba(255,255,255,.06);
        border:1px solid rgba(255,255,255,.08);
    }

    .view-title{
        font-size:34px;
        font-weight:800;
        color:#fff;
        margin-bottom:10px;
    }

    .view-desc{
        font-size:15px;
        line-height:1.7;
        color:rgba(255,255,255,.74);
        margin-bottom:24px;
    }

    .detail-grid{
        display:grid;
        grid-template-columns:repeat(2, minmax(220px,1fr));
        gap:18px;
    }

    .detail-box{
        padding:18px;
        border-radius:18px;
        background:rgba(255,255,255,.05);
        border:1px solid rgba(255,255,255,.07);
    }

    .detail-label{
        font-size:12px;
        letter-spacing:.6px;
        color:rgba(255,255,255,.55);
        margin-bottom:8px;
        text-transform:uppercase;
        font-weight:700;
    }

    .detail-value{
        color:#fff;
        font-size:16px;
        font-weight:600;
        word-break:break-word;
    }

    .badge{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:8px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:700;
        text-transform:capitalize;
    }

    .badge.open,
    .badge.available,
    .badge.found{
        background:rgba(59,130,246,.18);
        color:#93c5fd;
    }

    .badge.claimed{
        background:rgba(34,197,94,.18);
        color:#86efac;
    }

    .badge.pending,
    .badge.lost{
        background:rgba(245,158,11,.18);
        color:#fcd34d;
    }

    .badge.rejected{
        background:rgba(239,68,68,.18);
        color:#fca5a5;
    }

    .section-title{
        margin:28px 0 14px;
        color:#fff;
        font-size:20px;
        font-weight:800;
    }

    .page-actions{
        margin-top:22px;
        display:flex;
        gap:12px;
        flex-wrap:wrap;
    }

    .action-btn{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        height:48px;
        padding:0 18px;
        border-radius:14px;
        text-decoration:none;
        color:#fff;
        font-weight:700;
        border:1px solid rgba(255,255,255,.08);
        background:rgba(255,255,255,.06);
    }

    .action-btn.primary{
        background:linear-gradient(135deg,#38bdf8,#7c3aed);
        box-shadow:0 12px 24px rgba(124,58,237,.22);
    }

    @media(max-width: 900px){
        .view-card{
            grid-template-columns:1fr;
        }

        .view-image{
            height:280px;
        }

        .detail-grid{
            grid-template-columns:1fr;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>View Item</h1>
        <p>See complete details of the selected item</p>
    </div>
</div>

<div class="view-card">
    <div>
        <img
            src="<?php echo htmlspecialchars($imgPath); ?>"
            alt="Item Image"
            class="view-image"
            onerror="this.onerror=null;this.src='../assets/no-image.png';"
        >
    </div>

    <div>
        <div class="view-title"><?php echo htmlspecialchars($row['name'] ?? 'No title'); ?></div>
        <div class="view-desc"><?php echo htmlspecialchars($row['description'] ?? 'No description available'); ?></div>

        <div class="detail-grid">
            <div class="detail-box">
                <div class="detail-label">Category</div>
                <div class="detail-value"><?php echo htmlspecialchars($row['category'] ?? '-'); ?></div>
            </div>

            <div class="detail-box">
                <div class="detail-label">Location</div>
                <div class="detail-value"><?php echo htmlspecialchars($row['location'] ?? '-'); ?></div>
            </div>

            <div class="detail-box">
                <div class="detail-label">Type</div>
                <div class="detail-value"><?php echo htmlspecialchars($row['type'] ?? '-'); ?></div>
            </div>

            <div class="detail-box">
                <div class="detail-label">Date</div>
                <div class="detail-value"><?php echo htmlspecialchars($row['created_at'] ?? '-'); ?></div>
            </div>

            <div class="detail-box">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span class="badge <?php echo htmlspecialchars($statusClass); ?>">
                        <?php echo htmlspecialchars(ucfirst($row['status'] ?? 'open')); ?>
                    </span>
                </div>
            </div>

            <div class="detail-box">
                <div class="detail-label">Item ID</div>
                <div class="detail-value">#<?php echo (int)$row['id']; ?></div>
            </div>
        </div>

        <?php if ($itemStatus === 'claimed' || $claimStatus === 'approved') { ?>
            <div class="section-title">Claim Owner Details</div>

            <div class="detail-grid">
                <div class="detail-box">
                    <div class="detail-label">Owner Name</div>
                    <div class="detail-value"><?php echo htmlspecialchars($row['claim_name'] ?? 'N/A'); ?></div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">Student ID</div>
                    <div class="detail-value"><?php echo htmlspecialchars($row['student_id'] ?? 'N/A'); ?></div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?php echo htmlspecialchars($row['claimant_email'] ?? 'N/A'); ?></div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value"><?php echo htmlspecialchars($row['claimant_phone'] ?? 'N/A'); ?></div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">Claim Date</div>
                    <div class="detail-value"><?php echo htmlspecialchars($row['claim_date'] ?? 'N/A'); ?></div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">Claim Status</div>
                    <div class="detail-value">
                        <span class="badge <?php echo htmlspecialchars($claimStatus ?: 'pending'); ?>">
                            <?php echo htmlspecialchars(ucfirst($claimStatus ?: 'pending')); ?>
                        </span>
                    </div>
                </div>

                <?php if (!empty($row['admin_remark'])) { ?>
                    <div class="detail-box" style="grid-column:1 / -1;">
                        <div class="detail-label">Admin Remark</div>
                        <div class="detail-value"><?php echo htmlspecialchars($row['admin_remark']); ?></div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>

        <div class="page-actions">
            <a href="edit-item.php?id=<?php echo (int)$row['id']; ?>" class="action-btn primary">Edit Item</a>
            <a href="manage-items.php" class="action-btn">Back to Manage Items</a>
            <a href="claimed-items.php" class="action-btn">Back to Claimed Items</a>
        </div>
    </div>
</div>

<?php include "partials/footer.php"; ?>