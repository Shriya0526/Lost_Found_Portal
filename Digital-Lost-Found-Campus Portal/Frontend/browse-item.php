<?php
include "components/header.php";
include "database/db.php";

$q = mysqli_query($conn, "SELECT * FROM items1 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Items</title>
    <style>
        body {
            margin: 0;
            background: #050816;
            color: white;
            font-family: Poppins, sans-serif;
            overflow-x: hidden;
        }

        #bgCanvas {
            position: fixed;
            top: 0;
            left: 0;
            z-index: -1;
        }

        .page-title {
            text-align: center;
            margin: 30px 0 10px;
            font-size: 32px;
        }

        .page-subtitle {
            text-align: center;
            color: rgba(255,255,255,0.7);
            margin-bottom: 25px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px 30px 40px;
        }

        .card {
            background: rgba(255,255,255,0.06);
            border-radius: 18px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.08);
            transition: 0.35s ease;
            max-width: 240px;
            width: 100%;
            margin: auto;
            box-shadow: 0 8px 20px rgba(0,0,0,0.18);
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 0 24px rgba(168, 85, 247, 0.4);
        }

        .card-img {
            position: relative;
            height: 165px;
            background: rgba(255,255,255,0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            border-radius: 12px;
        }

        .status {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .available {
            background: rgba(34, 197, 94, 0.18);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.25);
        }

        .claimed {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .card-body {
            padding: 14px;
        }

        .card-body h3 {
            margin: 0 0 8px;
            font-size: 16px;
            line-height: 1.3;
        }

        .desc {
            font-size: 12px;
            color: rgba(255,255,255,0.72);
            line-height: 1.5;
            min-height: 38px;
            margin-bottom: 10px;
        }

        .meta {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 12px;
            color: rgba(255,255,255,0.82);
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: rgba(255,255,255,0.7);
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                padding: 15px;
                gap: 15px;
            }

            .card {
                max-width: 100%;
            }

            .page-title {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

<canvas id="bgCanvas"></canvas>

<h2 class="page-title">Browse Items</h2>
<p class="page-subtitle">Latest reported lost and found items</p>

<div class="grid">
    <?php if(mysqli_num_rows($q) > 0){ ?>
        <?php while($row = mysqli_fetch_assoc($q)){ ?>
            <div class="card">
                <div class="card-img">
                    <img src="uploads/items/<?php echo htmlspecialchars($row['image']); ?>" alt="Item Image">
                    <span class="status <?php echo ($row['status'] == 'claimed') ? 'claimed' : 'available'; ?>">
                        <?php echo ($row['status'] == 'claimed') ? 'Claimed' : 'Available'; ?>
                    </span>
                </div>

                <div class="card-body">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="desc"><?php echo htmlspecialchars($row['description']); ?></p>

                    <div class="meta">
                        <span>📦 <?php echo htmlspecialchars($row['category']); ?></span>
                        <span>📍 <?php echo htmlspecialchars($row['location']); ?></span>
                        <span>🏷 <?php echo htmlspecialchars($row['type']); ?></span>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="empty">No items found. Add a new record and it will appear here.</div>
    <?php } ?>
</div>

<script>
const canvas = document.getElementById("bgCanvas");
const ctx = canvas.getContext("2d");

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let particles = [];
for (let i = 0; i < 80; i++) {
    particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2 + 1,
        dx: (Math.random() - 0.5) * 0.5,
        dy: (Math.random() - 0.5) * 0.5
    });
}

function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach(p => {
        p.x += p.dx;
        p.y += p.dy;

        if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
        if (p.y < 0 || p.y > canvas.height) p.dy *= -1;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = "rgba(168, 85, 247, 0.8)";
        ctx.fill();
    });

    requestAnimationFrame(animate);
}
animate();

window.addEventListener("resize", () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
});
</script>

</body>
</html>