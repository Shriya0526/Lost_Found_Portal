<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* PROTECT ADMIN PAGES */
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin/login.php");
    exit();
}

/* DATABASE CONNECTION */
require_once __DIR__ . '/../../database/db.php';

if (!isset($conn) || !$conn) {
    die("Database connection failed. Please check database/db.php");
}

/* PAGE TITLE */
if (!isset($pageTitle)) {
    $pageTitle = "Admin Panel";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Campus Lost & Found</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        :root{
            --bg-1:#020617;
            --bg-2:#0f172a;
            --bg-3:#111827;
            --glass:rgba(255,255,255,0.06);
            --glass-2:rgba(255,255,255,0.04);
            --border:rgba(255,255,255,0.10);
            --text:rgba(255,255,255,0.95);
            --muted:rgba(255,255,255,0.68);
            --blue:#38bdf8;
            --indigo:#6366f1;
            --violet:#8b5cf6;
            --danger:#ef4444;
            --success:#22c55e;
            --warning:#f59e0b;
        }

        html,body{
            width:100%;
            overflow-x:hidden;
            background:linear-gradient(135deg,var(--bg-1),var(--bg-2),var(--bg-3));
            color:var(--text);
        }

        body{
            min-height:100vh;
            position:relative;
        }

        .admin-bg{
            position:fixed;
            inset:0;
            z-index:-2;
            background:
                radial-gradient(circle at 15% 20%, rgba(56,189,248,.18), transparent 25%),
                radial-gradient(circle at 85% 20%, rgba(99,102,241,.18), transparent 25%),
                radial-gradient(circle at 55% 80%, rgba(139,92,246,.14), transparent 22%),
                linear-gradient(135deg,#020617,#081225,#111827);
            animation:bgFloat 10s ease-in-out infinite alternate;
        }

        .admin-bg::after{
            content:"";
            position:absolute;
            inset:0;
            background:linear-gradient(90deg, transparent, rgba(255,255,255,0.03), transparent);
            transform:translateX(-100%);
            animation:shine 7s linear infinite;
        }

        @keyframes bgFloat{
            from{transform:scale(1) translateY(0px);}
            to{transform:scale(1.03) translateY(-10px);}
        }

        @keyframes shine{
            to{transform:translateX(100%);}
        }

        .admin-layout{
            display:flex;
            min-height:100vh;
            position:relative;
            z-index:1;
        }

        .main-area{
            flex:1;
            min-width:0;
            display:flex;
            flex-direction:column;
        }

        .topbar{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            padding:22px 28px;
            border-bottom:1px solid var(--border);
            background:rgba(255,255,255,0.03);
            backdrop-filter:blur(16px);
            position:sticky;
            top:0;
            z-index:50;
        }

        .topbar-left h1{
            font-size:28px;
            font-weight:800;
            line-height:1.2;
        }

        .topbar-left p{
            margin-top:4px;
            font-size:14px;
            color:var(--muted);
        }

        .topbar-right{
            display:flex;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
        }

        .admin-chip{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:12px 16px;
            border-radius:16px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            color:#fff;
            font-weight:600;
            white-space:nowrap;
        }

        .top-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:12px 20px;
            border-radius:16px;
            text-decoration:none;
            color:#fff;
            font-weight:700;
            white-space:nowrap;
            transition:.3s ease;
            border:1px solid transparent;
        }

        .top-btn:hover{
            transform:translateY(-2px);
        }

        .top-btn.primary{
            background:linear-gradient(135deg,var(--blue),var(--violet));
            box-shadow:0 12px 28px rgba(99,102,241,.30);
        }

        .top-btn.ghost{
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.10);
        }

        .page-content{
            padding:28px;
            flex:1;
        }

        .glass-card{
            background:var(--glass);
            border:1px solid var(--border);
            border-radius:24px;
            backdrop-filter:blur(16px);
            box-shadow:0 18px 40px rgba(0,0,0,.18);
        }

        @media (max-width:992px){
            .admin-layout{
                flex-direction:column;
            }

            .topbar{
                padding:18px;
                flex-direction:column;
                align-items:flex-start;
            }

            .page-content{
                padding:18px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-bg"></div>

    <div class="admin-layout">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <div class="main-area">
            <div class="topbar">
                <div class="topbar-left">
                    <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
                    <p>Campus Lost & Found Administration Panel</p>
                </div>

                <div class="topbar-right">
                    <div class="admin-chip">
                        👋 Hello, <?php echo htmlspecialchars($_SESSION['admin']['name'] ?? 'Admin'); ?>
                    </div>
                    <a href="../index.php" class="top-btn ghost">View Website</a>
                    <a href="logout.php" class="top-btn primary">Logout</a>
                </div>
            </div>

            <div class="page-content">