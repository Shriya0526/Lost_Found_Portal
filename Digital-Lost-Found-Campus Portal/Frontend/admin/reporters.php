<?php
$pageTitle = "Manage Reporters";
include "partials/header.php";

$search = trim($_GET['search'] ?? '');

$sql = "SELECT 
            u.id,
            u.name,
            u.email,
            COUNT(i.id) AS items_reported,
            MAX(i.created_at) AS last_reported
        FROM users u
        LEFT JOIN items1 i ON u.id = i.user_id
        WHERE u.name IS NOT NULL AND u.name != ''
        GROUP BY u.id, u.name, u.email
        HAVING items_reported > 0";

$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (u.name LIKE ? OR u.email LIKE ?)";
    $searchLike = "%" . $search . "%";
    $params[] = $searchLike;
    $params[] = $searchLike;
    $types .= "ss";
}

$sql .= " ORDER BY last_reported DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$reporters = mysqli_stmt_get_result($stmt);

$countSql = "SELECT COUNT(DISTINCT user_id) AS total FROM items1 WHERE user_id IS NOT NULL";
$countRes = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countRes);
$total_reporters = $countRow['total'] ?? 0;
?>

<style>
    .page-head{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:18px;
        margin-bottom:24px;
        flex-wrap:wrap;
        animation:fadeUp .55s ease;
    }

    .page-head h2{
        margin:0 0 8px;
        font-size:34px;
        line-height:1.1;
        color:#fff;
        font-weight:800;
        letter-spacing:-.03em;
    }

    .page-head p{
        margin:0;
        color:rgba(255,255,255,.68);
        font-size:15px;
    }

    .page-count{
        padding:12px 16px;
        border-radius:16px;
        background:rgba(255,255,255,.06);
        border:1px solid rgba(255,255,255,.08);
        color:#fff;
        font-weight:700;
        box-shadow:0 10px 30px rgba(0,0,0,.15);
        backdrop-filter:blur(12px);
    }

    .toolbar.single{
        display:grid;
        grid-template-columns:1fr;
        gap:14px;
        margin-bottom:22px;
        animation:fadeUp .7s ease;
        max-width:500px;
    }

    .input{
        height:50px;
        border-radius:16px;
        border:1px solid rgba(255,255,255,.08);
        outline:none;
        background:rgba(255,255,255,.06);
        color:#fff;
        padding:0 16px;
        font-size:14px;
        transition:.28s ease;
        backdrop-filter:blur(10px);
    }

    .input::placeholder{
        color:rgba(255,255,255,.5);
    }

    .input:focus{
        border-color:rgba(56,189,248,.45);
        box-shadow:0 0 0 4px rgba(56,189,248,.10);
        transform:translateY(-1px);
    }

    .table-card{
        background:rgba(255,255,255,.04);
        border:1px solid rgba(255,255,255,.08);
        border-radius:28px;
        overflow:hidden;
        box-shadow:0 24px 60px rgba(0,0,0,.22);
        backdrop-filter:blur(14px);
        animation:fadeUp .9s ease;
    }

    .table-wrap{
        overflow-x:auto;
    }

    table{
        width:100%;
        border-collapse:separate;
        border-spacing:0;
        min-width:1050px;
    }

    thead th{
        text-align:left;
        padding:20px 22px;
        color:#ffffff;
        font-size:13px;
        letter-spacing:.08em;
        font-weight:800;
        border-bottom:1px solid rgba(255,255,255,.08);
        background:rgba(255,255,255,.03);
        white-space:nowrap;
    }

    tbody tr{
        transition:.28s ease;
    }

    tbody tr:hover{
        background:rgba(255,255,255,.035);
    }

    tbody td{
        padding:18px 22px;
        vertical-align:middle;
        color:#f3f4f6;
        border-bottom:1px solid rgba(255,255,255,.06);
    }

    tbody tr:last-child td{
        border-bottom:none;
    }

    .thumb-row{
        display:flex;
        align-items:center;
        gap:14px;
        min-width:220px;
    }

    .thumb{
        width:56px;
        height:56px;
        border-radius:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:24px;
        background:linear-gradient(135deg,rgba(56,189,248,.2),rgba(124,58,237,.2));
        border:1px solid rgba(255,255,255,.12);
        box-shadow:0 8px 16px rgba(0,0,0,.16);
        flex-shrink:0;
        transition:.3s ease;
    }

    tbody tr:hover .thumb{
        transform:scale(1.08);
        box-shadow:0 12px 24px rgba(56,189,248,.2);
    }

    .item-title{
        font-weight:800;
        color:#fff;
        font-size:16px;
        line-height:1.35;
        margin-bottom:4px;
    }

    .sub{
        color:rgba(255,255,255,.62);
        font-size:13px;
        line-height:1.45;
    }

    .items-count{
        font-weight:800;
        font-size:18px;
        color:#86efac;
        background:rgba(34,197,94,.12);
        padding:8px 16px;
        border-radius:12px;
        display:inline-block;
    }

    .badge{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-width:92px;
        padding:8px 14px;
        border-radius:999px;
        font-size:12px;
        font-weight:800;
        text-transform:capitalize;
        letter-spacing:.02em;
        border:1px solid transparent;
    }

    .badge.pending{
        background:rgba(245,158,11,.14);
        color:#fcd34d;
        border-color:rgba(245,158,11,.22);
    }

    .badge.verified{
        background:rgba(34,197,94,.14);
        color:#86efac;
        border-color:rgba(34,197,94,.22);
    }

    .actions{
        display:flex;
        align-items:center;
        gap:10px;
    }

    .icon-btn{
        width:40px;
        height:40px;
        border-radius:14px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        text-decoration:none;
        color:#fff;
        font-size:15px;
        font-weight:700;
        border:1px solid rgba(255,255,255,.08);
        background:rgba(255,255,255,.05);
        transition:.28s ease;
        backdrop-filter:blur(10px);
        box-shadow:0 10px 20px rgba(0,0,0,.14);
    }

    .icon-btn:hover{
        transform:translateY(-3px) scale(1.05);
        background:rgba(56,189,248,.18);
        border-color:rgba(56,189,248,.28);
        box-shadow:0 14px 28px rgba(56,189,248,.18);
    }

    .empty-state{
        padding:40px 20px;
        text-align:center;
        color:rgba(255,255,255,.65);
        font-weight:600;
    }

    @keyframes fadeUp{
        from{
            opacity:0;
            transform:translateY(18px);
        }
        to{
            opacity:1;
            transform:translateY(0);
        }
    }

    @media (max-width: 900px){
        .page-head{
            flex-direction:column;
            align-items:flex-start;
        }

        .toolbar.single{
            grid-template-columns:1fr;
        }

        .page-head h2{
            font-size:28px;
        }
    }
</style>

<div class="page-head">
    <div>
        <h2>Manage Reporters</h2>
        <p>View and verify students who report items</p>
    </div>
    <div class="page-count">Total Reporters: <?php echo (int)$total_reporters; ?></div>
</div>

<form method="GET" class="toolbar single">
    <input
        type="text"
        name="search"
        class="input"
        placeholder="Search reporters..."
        value="<?php echo htmlspecialchars($search); ?>"
    >
</form>

<div class="table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>REPORTER</th>
                    <th>CONTACT INFO</th>
                    <th>ITEMS REPORTED</th>
                    <th>LAST REPORTED</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($reporters && mysqli_num_rows($reporters) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($reporters)) { ?>
                        <tr>
                            <td>
                                <div class="thumb-row">
                                    <div class="thumb">👤</div>
                                    <div>
                                        <div class="item-title"><?php echo htmlspecialchars($row['name'] ?? 'Unknown'); ?></div>
                                        <div class="sub">ID: <?php echo (int)($row['id'] ?? 0); ?></div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['email'] ?? '-'); ?>
                            </td>

                            <td>
                                <span class="items-count"><?php echo (int)($row['items_reported'] ?? 0); ?></span>
                            </td>

                            <td>
                                <?php 
                                echo !empty($row['last_reported']) ? 
                                    date('d/m/Y', strtotime($row['last_reported'])) : 
                                    '-'; 
                                ?>
                            </td>

                            <td>
                                <span class="badge pending">Pending</span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="view-reporter.php?id=<?php echo (int)$row['id']; ?>" class="icon-btn" title="View Profile">👁</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">No reporters found.</div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "partials/footer.php"; ?>