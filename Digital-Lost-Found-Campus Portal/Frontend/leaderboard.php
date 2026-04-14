<?php
include "components/header.php";
include "database/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$res = mysqli_query($conn, "
    SELECT u.name, COUNT(i.id) AS total_reports
    FROM users u
    LEFT JOIN items1 i ON u.id = i.user_id
    GROUP BY u.id
    ORDER BY total_reports DESC, u.name ASC
    LIMIT 20
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Leaderboard</title>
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
            max-width: 900px;
            margin: auto;
            padding: 30px 20px;
        }

        .title {
            text-align: center;
            margin-bottom: 25px;
        }

        .board {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            overflow: hidden;
            box-shadow: 0 0 20px rgba(122, 0, 255, 0.16);
        }

        .row {
            display: grid;
            grid-template-columns: 90px 1fr 140px;
            gap: 10px;
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            align-items: center;
        }

        .row:last-child {
            border-bottom: none;
        }

        .head {
            background: rgba(122, 0, 255, 0.12);
            font-weight: 600;
        }

        .rank {
            font-weight: 700;
            color: #c4b5fd;
        }

        .points {
            text-align: right;
            color: #93c5fd;
            font-weight: 600;
        }

        @media(max-width:600px) {
            .row {
                grid-template-columns: 60px 1fr 90px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
    <canvas id="bg"></canvas>

    <div class="container">
        <div class="title">
            <h1>Leaderboard</h1>
            <p>Top student contributors in the campus lost and found community</p>
        </div>

        <div class="board">
            <div class="row head">
                <div>Rank</div>
                <div>Name</div>
                <div style="text-align:right;">Reports</div>
            </div>

            <?php
            $rank = 1;
            while ($row = mysqli_fetch_assoc($res)) {
            ?>
                <div class="row">
                    <div class="rank">#<?php echo $rank++; ?></div>
                    <div><?php echo htmlspecialchars($row['name']); ?></div>
                    <div class="points"><?php echo $row['total_reports']; ?></div>
                </div>
            <?php } ?>
        </div>
    </div>

    <script>
        const canvas = document.getElementById("bg");
        const ctx = canvas.getContext("2d");
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        let p = [];
        for (let i = 0; i < 70; i++) {
            p.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                r: Math.random() * 2
            });
        }

        function a() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            p.forEach(e => {
                ctx.beginPath();
                ctx.arc(e.x, e.y, e.r, 0, Math.PI * 2);
                ctx.fillStyle = "#7a00ff";
                ctx.fill();
            });
            requestAnimationFrame(a);
        }
        a();
    </script>
</body>

</html>