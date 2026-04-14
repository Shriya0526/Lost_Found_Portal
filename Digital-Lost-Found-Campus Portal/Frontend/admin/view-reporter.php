<?php
$pageTitle = "View Reporter";
include "partials/header.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: reporters.php");
    exit();
}

$reporter_id = (int)$_GET['id'];

// Fetch reporter details
$reporterSql = "SELECT id, name, email, created_at FROM users WHERE id = ?";
$reporterStmt = mysqli_prepare($conn, $reporterSql);
mysqli_stmt_bind_param($reporterStmt, "i", $reporter_id);
mysqli_stmt_execute($reporterStmt);
$reporterResult = mysqli_stmt_get_result($reporterStmt);
$reporter = mysqli_fetch_assoc($reporterResult);

if (!$reporter) {
    header("Location reporters.php");
    exit();
}

// Fetch reporter's items
$itemsSql = "SELECT 
                i.id, i.name, i.description, i.image, i.location, i.type, 
                i.status, i.category, i.created_at, i.reporter_contact
             FROM items1 i 
             WHERE i.user_id = ?
             ORDER BY i.created_at DESC 
             LIMIT 20";
$itemsStmt = mysqli_prepare($conn, $itemsSql);
mysqli_stmt_bind_param($itemsStmt, "i", $reporter_id);
mysqli_stmt_execute($itemsStmt);
$itemsResult = mysqli_stmt_get_result($itemsStmt);

// Get items count for stats
$countSql = "SELECT COUNT(*) as count FROM items1 WHERE user_id = ?";
$countStmt = mysqli_prepare($conn, $countSql);
mysqli_stmt_bind_param($countStmt, "i", $reporter_id);
mysqli_stmt_execute($countStmt);
$countResult = mysqli_stmt_get_result($countStmt);
$countRow = mysqli_fetch_assoc($countResult);
$items_count = (int)($countRow['count'] ?? 0);
mysqli_stmt_close($countStmt);
?>

<style>
    .reporter-profile{
        display:grid;
        grid-template-columns:1fr 380px;
        gap:28px;
        margin-bottom:32px;
        animation:fadeUp .6s ease;
    }

    .profile-main h2{
        margin:0 0 12px;
        font-size:36px;
        line-height:1.1;
        color:#fff;
        font-weight:800;
        letter-spacing:-.02em;
    }

    .profile-header{
        display:flex;
        align-items:center;
        gap:20px;
        margin-bottom:28px;
        padding:24px;
        background:rgba(255,255,255,.06);
        border:1px solid rgba(255,255,255,.08);
        border-radius:24px;
        backdrop-filter:blur(12px);
    }

    .avatar{
        width:90px;
        height:90px;
        border-radius:22px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:36px;
        background:linear-gradient(135deg,#38bdf8,#7c3aed);
        border:2px solid rgba(255,255,255,.2);
        box-shadow:0 16px 40px rgba(56,189,248,.2);
        flex-shrink:0;
    }

    .profile-info h3{
        margin:0 0 4px;
        color:#fff;
        font-size:24px;
        font-weight:800;
    }

    .profile-meta{
        display:flex;
        flex-wrap:wrap;
        gap:16px;
        margin-top:8px;
    }

    .meta-item{
        display:flex;
        align-items:center;
        gap:6px;
        color:rgba(255,255,255,.75);
        font-size:14px;
    }

    .stats-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
        gap:20px;
        margin-bottom:32px;
    }

    .stat-card{
        padding:24px;
        background:rgba(255,255,255,.08);
        border:1px solid rgba(255,255,255,.1);
        border-radius:20px;
        text-align:center;
        backdrop-filter:blur(12px);
        transition:.3s ease;
    }

    .stat-card:hover{
        transform:translateY(-4px);
        box-shadow:0 28px 60px rgba(0,0,0,.3);
    }

    .stat-number{
        font-size:36px;
        font-weight:800;
        color:#86efac;
        line-height:1;
        display:block;
    }

    .stat-label{
        color:rgba(255,255,255,.7);
        font-size:14px;
        font-weight:600;
        margin-top:8px;
        text-transform:uppercase;
        letter-spacing:.05em;
    }

    .items-section{
        background:rgba(255,255,255,.04);
        border:1px solid rgba(255,255,255,.08);
        border-radius:28px;
        overflow:hidden;
        box-shadow:0 24px 60px rgba(0,0,0,.22);
        backdrop-filter:blur(14px);
    }

    .section-header{
        padding:24px 28px;
        border-bottom:1px solid rgba(255,255,255,.08);
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    .section-title{
        font-size:20px;
        font-weight:800;
        color:#fff;
        margin:0;
    }

    .items-grid{
        display:grid;
        grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
        gap:20px;
        padding:28px;
    }

    .item-card{
        padding:20px;
        background:rgba(255,255,255,.06);
        border:1px solid rgba(255,255,255,.1);
        border-radius:20px;
        transition:.3s ease;
        cursor:pointer;
    }

    .item-card:hover{
        transform:translateY(-6px);
        box-shadow:0 24px 48px rgba(0,0,0,.25);
    }

    .item-thumb{
        width:100%;
        height:160px;
        border-radius:16px;
        background:rgba(255,255,255,.08);
        margin-bottom:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:48px;
        object-fit:cover;
    }

    .item-name{
        font-weight:800;
        color:#fff;
        font-size:16px;
        margin-bottom:8px;
        line-height:1.3;
    }

    .item-meta{
        display:flex;
        gap:12px;
        flex-wrap:wrap;
    }

    .meta-tag{
        padding:4px 12px;
        background:rgba(56,189,248,.15);
        color:#38bdf8;
        border-radius:12px;
        font-size:12px;
        font-weight:600;
    }

    .sidebar{
        display:flex;
        flex-direction:column;
        gap:24px;
    }

    .action-card{
        padding:28px;
        background:rgba(255,255,255,.06);
        border:1px solid rgba(255,255,255,.08);
        border-radius:24px;
        backdrop-filter:blur(12px);
    }

    .action-title{
        color:#fff;
        font-size:16px;
        font-weight:800;
        margin-bottom:20px;
    }

    .action-btn{
        width:100%;
        height:52px;
        border-radius:16px;
        border:none;
        font-size:15px;
        font-weight:700;
        cursor:pointer;
        transition:.3s ease;
        margin-bottom:12px;
        backdrop-filter:blur(12px);
    }

    .btn-verify{
        background:linear-gradient(135deg,#22c55e,#16a34a);
        color:#fff;
        box-shadow:0 16px 32px rgba(34,197,94,.3);
    }

    .btn-suspend{
        background:linear-gradient(135deg,#ef4444,#dc2626);
        color:#fff;
        box-shadow:0 16px 32px rgba(239,68,68,.3);
    }

    .btn-verify:hover,
    .btn-suspend:hover{
        transform:translateY(-2px);
        box-shadow:0 24px 48px rgba(0,0,0,.4);
    }

    .contact-list{
        display:flex;
        flex-direction:column;
        gap:12px;
    }

    .contact-item{
        display:flex;
        align-items:center;
        gap:12px;
        padding:12px;
        background:rgba(255,255,255,.04);
        border-radius:14px;
        color:rgba(255,255,255,.8);
        font-size:14px;
    }

    @keyframes fadeUp{
        from{opacity:0;transform:translateY(20px);}
        to{opacity:1;transform:translateY(0);}
    }

    @media (max-width:1100px){
        .reporter-profile{
            grid-template-columns:1fr;
        }
    }
</style>

<div class="reporter-profile">
    <div class="profile-main">
        <div class="profile-header">
            <div class="avatar">👤</div>
            <div class="profile-info">
                <h3><?php echo htmlspecialchars($reporter['name']); ?></h3>
                <div class="profile-meta">
                    <span class="meta-item">📧 <?php echo htmlspecialchars($reporter['email']); ?></span>
                    <span class="meta-item">Joined <?php echo date('M Y', strtotime($reporter['created_at'])); ?></span>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number"><?php echo $items_count; ?></span>
                <div class="stat-label">Items Reported</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">0</span>
                <div class="stat-label">Claims Made</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">✓</span>
                <div class="stat-label">Verified</div>
            </div>
        </div>

        <div class="items-section">
            <div class="section-header">
                <h3 class="section-title">Reported Items</h3>
                <span style="color:rgba(255,255,255,.6); font-size:14px;">
                    <?php echo mysqli_num_rows($itemsResult); ?> items
                </span>
            </div>
            <div class="items-grid">
                <?php if (mysqli_num_rows($itemsResult) > 0) { ?>
                    <?php while ($item = mysqli_fetch_assoc($itemsResult)) { ?>
                        <div class="item-card">
                            <div class="item-thumb" style="background-image:url('<?php echo htmlspecialchars($item['image'] ?? ''); ?>');">
                                <?php if (empty($item['image'])): ?>
                                    <?php echo $item['type'] === 'lost' ? '🔍' : '💎'; ?>
                                <?php endif; ?>
                            </div>
                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-meta">
                                <span class="meta-tag"><?php echo ucfirst($item['type']); ?></span>
                                <span class="meta-tag"><?php echo htmlspecialchars($item['category'] ?? 'Other'); ?></span>
                                <span class="meta-tag"><?php echo htmlspecialchars($item['location']); ?></span>
                                <span class="meta-tag"><?php echo $item['status']; ?></span>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div style="grid-column:1/-1; text-align:center; padding:40px; color:rgba(255,255,255,.4);">
                        No items reported yet
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="sidebar">
        <div class="action-card">
            <div class="action-title">Verification Status</div>
            <button class="action-btn btn-verify">✅ Verify Reporter</button>
            <button class="action-btn btn-suspend">⛔ Suspend Reporter</button>
        </div>

        <div class="action-card">
            <div class="action-title">Contact Information</div>
            <div class="contact-list">
                <div class="contact-item">📧 <?php echo htmlspecialchars($reporter['email']); ?></div>
                <?php 
                // Check if reporter has contact info in any item
                $contactSql = "SELECT DISTINCT reporter_contact FROM items1 WHERE user_id = ? AND reporter_contact IS NOT NULL AND reporter_contact != '' LIMIT 1";
                $contactStmt = mysqli_prepare($conn, $contactSql);
                mysqli_stmt_bind_param($contactStmt, "i", $reporter_id);
                mysqli_stmt_execute($contactStmt);
                $contactResult = mysqli_stmt_get_result($contactStmt);
                if ($contactRow = mysqli_fetch_assoc($contactResult)) {
                    echo '<div class="contact-item">📞 ' . htmlspecialchars($contactRow['reporter_contact']) . '</div>';
                }
                mysqli_stmt_close($contactStmt);
                ?>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('.btn-verify')?.addEventListener('click', function(){
    if(confirm('Verify this reporter?')) {
        alert('✅ Reporter verified!');
    }
});

document.querySelector('.btn-suspend')?.addEventListener('click', function(){
    if(confirm('Suspend this reporter?')) {
        alert('⛔ Reporter suspended!');
    }
});
</script>

<?php 
mysqli_stmt_close($reporterStmt);
mysqli_stmt_close($itemsStmt);
include "partials/footer.php"; 
?>