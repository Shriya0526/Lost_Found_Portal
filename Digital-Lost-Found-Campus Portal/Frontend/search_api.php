<?php
include "database/db.php";

$search = trim($_GET['search'] ?? '');
$type   = trim($_GET['type'] ?? '');

$sql = "SELECT DISTINCT * FROM items1 WHERE status = 'open'";

/* SEARCH */
if ($search !== '') {
    $safe = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (
        name LIKE '%$safe%' OR
        description LIKE '%$safe%' OR
        category LIKE '%$safe%' OR
        location LIKE '%$safe%'
    )";
}

/* TYPE */
if ($type !== '') {
    $safeType = mysqli_real_escape_string($conn, $type);
    $sql .= " AND type = '$safeType'";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

/* NO DATA */
if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div style='color:white;text-align:center;'>No items found 😔</div>";
    exit;
}

/* LOOP */
while ($row = mysqli_fetch_assoc($result)) {

    $id   = (int)$row['id'];
    $name = htmlspecialchars($row['name']);
    $desc = htmlspecialchars($row['description']);
    $location = htmlspecialchars($row['location'] ?? 'Unknown');
    $category = htmlspecialchars($row['category'] ?? 'General');
    $status = strtolower($row['status']);

    /* STATUS FIX */
    $statusText  = ($status == 'claimed') ? 'Claimed' : 'Available';
    $statusClass = ($status == 'claimed') ? 'claimed' : 'available';

    /* IMAGE FIX */
    $img = !empty($row['image'])
        ? "uploads/items/" . $row['image']
        : "uploads/items/default.png";
?>

<div class="card">

    <div class="card-img">
        <span class="status <?php echo $statusClass; ?>">
            <?php echo $statusText; ?>
        </span>

        <img src="<?php echo $img; ?>"
             onerror="this.src='uploads/items/default.png'">
    </div>

    <div class="card-body">

        <h3><?php echo substr($name,0,25); ?></h3>

        <p class="desc"><?php echo substr($desc,0,60); ?></p>

        <div class="meta">
            <span>📍 <?php echo $location; ?></span>
            <span>📦 <?php echo $category; ?></span>
        </div>

        <div class="actions">
            <button class="viewBtn" data-id="<?php echo $id; ?>">View</button>

            <button class="claimBtn"
                data-id="<?php echo $id; ?>"
                <?php echo ($status == 'claimed') ? 'disabled' : ''; ?>>
                <?php echo ($status == 'claimed') ? 'Claimed' : 'Claim'; ?>
            </button>
        </div>

    </div>

</div>

<?php
}
?>