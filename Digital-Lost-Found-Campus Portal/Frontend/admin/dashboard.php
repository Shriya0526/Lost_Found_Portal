<?php
$pageTitle = "Dashboard";
include __DIR__ . '/partials/header.php';

$total_items = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM items1"))['total'] ?? 0;
$total_claims = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM claims1"))['total'] ?? 0;
$total_claimed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM items1 WHERE status='claimed'"))['total'] ?? 0;
?>

<div class="panel">
    <h1 style="font-size:36px; margin-bottom:10px;">Admin Dashboard</h1>
    <p style="color:rgba(255,255,255,.72); margin-bottom:24px;">
        Welcome to the Campus Lost & Found control panel.
    </p>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;">
        <div class="panel">
            <h3>Total Items</h3>
            <p style="font-size:32px;font-weight:800;margin-top:8px;"><?php echo $total_items; ?></p>
        </div>

        <div class="panel">
            <h3>Total Claims</h3>
            <p style="font-size:32px;font-weight:800;margin-top:8px;"><?php echo $total_claims; ?></p>
        </div>

        <div class="panel">
            <h3>Claimed Items</h3>
            <p style="font-size:32px;font-weight:800;margin-top:8px;"><?php echo $total_claimed; ?></p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>