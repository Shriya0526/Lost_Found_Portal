<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "database/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
include "components/header.php";

$user_id = (int)($_SESSION['user']['id'] ?? 0);

if ($user_id <= 0) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT 
            c.*,
            i.name AS item_name,
            i.image,
            i.category,
            i.location,
            i.status AS item_status
        FROM claims1 c
        LEFT JOIN items1 i ON c.item_id = i.id
        WHERE c.user_id = ?
        ORDER BY c.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Claims</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background: #050816;
            color: white;
            overflow-x: hidden;
        }

        canvas {
            position: fixed;
            top: 0;
            left: 0;
            z-index: -1;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 20px 60px;
        }

        .title {
            text-align: center;
            margin-bottom: 30px;
        }

        .title h1 {
            margin: 0;
            font-size: 34px;
        }

        .title p {
            color: rgba(255, 255, 255, 0.72);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 18px;
            backdrop-filter: blur(16px);
            box-shadow: 0 0 20px rgba(122, 0, 255, 0.18);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 0 26px rgba(122, 0, 255, 0.35);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: contain;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 14px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin: 0 0 10px;
        }

        .card p {
            margin: 6px 0;
            color: rgba(255, 255, 255, 0.78);
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
            margin-right: 8px;
        }

        .approved {
            background: rgba(34, 197, 94, 0.18);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.25);
        }

        .pending {
            background: rgba(250, 204, 21, 0.16);
            color: #fde68a;
            border: 1px solid rgba(250, 204, 21, 0.24);
        }

        .rejected {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .claimed {
            background: rgba(59, 130, 246, 0.18);
            color: #93c5fd;
            border: 1px solid rgba(59, 130, 246, 0.25);
        }

        .empty {
            text-align: center;
            padding: 40px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.7);
        }

        .remark {
            margin-top: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 13px;
            color: rgba(255, 255, 255, 0.82);
        }
    </style>
</head>

<body>
    <canvas id="bg"></canvas>

    <div class="container">
        <div class="title">
            <h1>My Claims</h1>
            <p>Track your submitted claim requests and item recovery status</p>
        </div>

        <?php if ($res && mysqli_num_rows($res) > 0) { ?>
            <div class="grid">
                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <?php
                    $img = !empty($row['image']) ? "uploads/items/" . htmlspecialchars($row['image']) : "assets/no-image.png";
                    $claimStatus = strtolower(trim($row['status'] ?? 'pending'));
                    $itemStatus = strtolower(trim($row['item_status'] ?? ''));
                    ?>
                    <div class="card">
                        <img src="<?php echo $img; ?>" alt="Claim item" onerror="this.onerror=null;this.src='assets/no-image.png';">
                        <h3><?php echo htmlspecialchars($row['item_name'] ?? 'Unknown Item'); ?></h3>
                        <p>📦 <?php echo htmlspecialchars($row['category'] ?? 'N/A'); ?></p>
                        <p>📍 <?php echo htmlspecialchars($row['location'] ?? 'N/A'); ?></p>
                        <p>🆔 Student ID: <?php echo htmlspecialchars($row['student_id'] ?? 'N/A'); ?></p>
                        <p>📧 <?php echo htmlspecialchars($row['email'] ?? 'N/A'); ?></p>
                        <p>📅 Claim Date: <?php echo !empty($row['claim_date']) ? date('d/m/Y h:i A', strtotime($row['claim_date'])) : 'N/A'; ?></p>

                        <span class="badge <?php echo in_array($claimStatus, ['pending', 'approved', 'rejected']) ? $claimStatus : 'pending'; ?>">
                            <?php echo ucfirst($claimStatus); ?>
                        </span>

                        <?php if ($itemStatus === 'claimed' && $claimStatus === 'approved') { ?>
                            <span class="badge claimed">Item Claimed</span>
                        <?php } ?>

                        <?php if (!empty($row['admin_remark'])) { ?>
                            <div class="remark">Admin Remark: <?php echo htmlspecialchars($row['admin_remark']); ?></div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty">You have not submitted any claims yet.</div>
        <?php } ?>
    </div>

    <script>
        const canvas = document.getElementById("bg");
        const ctx = canvas.getContext("2d");

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }

        resizeCanvas();

        let particles = [];
        for (let i = 0; i < 80; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                r: Math.random() * 2
            });
        }

        function draw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = "#7a00ff";
                ctx.fill();
            });
            requestAnimationFrame(draw);
        }

        draw();
        window.addEventListener('resize', resizeCanvas);
    </script>
</body>

</html>