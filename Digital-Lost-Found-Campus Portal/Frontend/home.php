<?php
include "components/header.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#050816 0%, #0a1023 45%, #07111f 100%);
            color:#f4f7ff;
            min-height:100vh;
            overflow-x:hidden;
        }

        canvas{
            position:fixed;
            top:0;
            left:0;
            z-index:-1;
        }

        .container{
            max-width:1250px;
            margin:auto;
            padding:35px 20px 60px;
            animation:fadeUp 0.9s ease;
        }

        .hero{
            text-align:center;
            margin-bottom:30px;
            padding:30px 20px;
            border-radius:24px;
            background:rgba(255,255,255,0.04);
            border:1px solid rgba(255,255,255,0.08);
            backdrop-filter:blur(14px);
            box-shadow:0 0 35px rgba(122,0,255,0.18);
        }

        .hero h1{
            font-size:38px;
            font-weight:700;
            margin-bottom:10px;
            color:#ffffff;
        }

        .hero p{
            font-size:15px;
            color:rgba(255,255,255,0.75);
            max-width:650px;
            margin:auto;
            line-height:1.7;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:18px;
            margin:28px 0 10px;
        }

        .stat-card{
            padding:20px;
            border-radius:20px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            backdrop-filter:blur(14px);
            box-shadow:0 0 18px rgba(122,0,255,0.15);
            transition:0.3s ease;
        }

        .stat-card:hover{
            transform:translateY(-6px);
            box-shadow:0 0 25px rgba(122,0,255,0.28);
        }

        .stat-card h3{
            font-size:14px;
            color:rgba(255,255,255,0.75);
            margin-bottom:8px;
            font-weight:500;
        }

        .stat-card .value{
            font-size:28px;
            font-weight:700;
            color:#ffffff;
        }

        .section-title{
            font-size:24px;
            font-weight:600;
            margin:35px 0 18px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:22px;
        }

        .card{
            position:relative;
            padding:22px;
            border-radius:22px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            backdrop-filter:blur(18px);
            box-shadow:0 0 22px rgba(122,0,255,0.18);
            transition:0.35s ease;
            overflow:hidden;
        }

        .card::before{
            content:"";
            position:absolute;
            top:-60px;
            right:-60px;
            width:140px;
            height:140px;
            background:radial-gradient(circle, rgba(122,0,255,0.24), transparent 65%);
            border-radius:50%;
        }

        .card:hover{
            transform:translateY(-8px) scale(1.01);
            box-shadow:0 0 30px rgba(122,0,255,0.3);
            border-color:rgba(122,0,255,0.35);
        }

        .icon{
            width:58px;
            height:58px;
            border-radius:16px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:25px;
            margin-bottom:16px;
            background:linear-gradient(135deg, rgba(0,229,255,0.18), rgba(122,0,255,0.18));
            border:1px solid rgba(255,255,255,0.08);
            box-shadow:inset 0 0 15px rgba(255,255,255,0.03);
        }

        .card h3{
            font-size:20px;
            margin-bottom:10px;
            font-weight:600;
            color:#fff;
        }

        .card p{
            font-size:14px;
            line-height:1.7;
            color:rgba(255,255,255,0.74);
            min-height:66px;
        }

        .btn{
            display:inline-block;
            margin-top:14px;
            padding:11px 20px;
            border-radius:12px;
            text-decoration:none;
            color:white;
            font-weight:600;
            background:linear-gradient(45deg,#00d9ff,#7a00ff);
            box-shadow:0 0 16px rgba(122,0,255,0.28);
            transition:0.3s ease;
        }

        .btn:hover{
            transform:scale(1.05);
            box-shadow:0 0 22px rgba(122,0,255,0.45);
        }

        .logout{
            text-align:center;
            margin-top:42px;
        }

        .logout button{
            padding:12px 24px;
            border:none;
            border-radius:12px;
            background:linear-gradient(45deg,#ff3b3b,#b30000);
            color:white;
            font-weight:600;
            cursor:pointer;
            transition:0.3s ease;
            box-shadow:0 0 16px rgba(255,0,0,0.22);
        }

        .logout button:hover{
            transform:scale(1.05);
            box-shadow:0 0 20px rgba(255,0,0,0.4);
        }

        @keyframes fadeUp{
            from{
                opacity:0;
                transform:translateY(35px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        @media(max-width:768px){
            .hero h1{
                font-size:28px;
            }

            .hero p{
                font-size:14px;
            }

            .section-title{
                font-size:20px;
            }

            .card p{
                min-height:auto;
            }
        }
    </style>
</head>
<body>

<canvas id="bg"></canvas>

<div class="container">

    <div class="hero">
        <h1>Welcome to Campus Lost & Found</h1>
        <p>Your smart campus recovery dashboard to report items, browse records, track claims, view AI matching suggestions, and stay updated with alerts in one place.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Features</h3>
            <div class="value">7</div>
        </div>

        <div class="stat-card">
            <h3>System Mode</h3>
            <div class="value">Active</div>
        </div>

        <div class="stat-card">
            <h3>User Access</h3>
            <div class="value">Secure</div>
        </div>

        <div class="stat-card">
            <h3>AI Support</h3>
            <div class="value">Enabled</div>
        </div>
    </div>

    <h2 class="section-title">Features</h2>

    <div class="grid">

        <div class="card">
            <div class="icon">📦</div>
            <h3>Report Item</h3>
            <p>Submit lost or found item details with image, category, location, and reporting information for faster recovery.</p>
            <a href="report-item.php" class="btn">Open</a>
        </div>

        <div class="card">
            <div class="icon">🔍</div>
            <h3>Browse Items</h3>
            <p>Explore the latest item records and check recently reported lost and found entries across the campus system.</p>
            <a href="browse-item.php" class="btn">Browse</a>
        </div>

        <div class="card">
            <div class="icon">🤖</div>
            <h3>AI Matching</h3>
            <p>View smart match suggestions based on item name, category, location, and description similarity.</p>
            <a href="ai-matching.php" class="btn">Check</a>
        </div>

        <div class="card">
            <div class="icon">📝</div>
            <h3>My Claims</h3>
            <p>Track claim requests you submitted and review item claim status updates from the recovery process.</p>
            <a href="my-claims.php" class="btn">View</a>
        </div>

        <div class="card">
            <div class="icon">💬</div>
            <h3>Chat System</h3>
            <p>Connect with the finder or owner through the communication module for easier verification and coordination.</p>
            <a href="chat.php" class="btn">Open Chat</a>
        </div>

        <div class="card">
            <div class="icon">🏆</div>
            <h3>Leaderboard</h3>
            <p>See top student contributors and encourage a helpful campus community through recognition and points.</p>
            <a href="leaderboard.php" class="btn">View</a>
        </div>

        <div class="card">
            <div class="icon">🔔</div>
            <h3>Notifications</h3>
            <p>Check item alerts, claim updates, and system messages so you never miss an important activity.</p>
            <a href="notifications.php" class="btn">View Alerts</a>
        </div>

    </div>

    <div class="logout">
        <form action="logout.php" method="post">
            <button type="submit">Logout</button>
        </form>
    </div>

</div>

<script>
const canvas = document.getElementById("bg");
const ctx = canvas.getContext("2d");

function resizeCanvas(){
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener("resize", resizeCanvas);

const particles = [];
for(let i = 0; i < 90; i++){
    particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2.2 + 0.5,
        dx: (Math.random() - 0.5) * 0.45,
        dy: (Math.random() - 0.5) * 0.45
    });
}

function drawLines(){
    for(let i = 0; i < particles.length; i++){
        for(let j = i + 1; j < particles.length; j++){
            const dx = particles[i].x - particles[j].x;
            const dy = particles[i].y - particles[j].y;
            const distance = Math.sqrt(dx * dx + dy * dy);

            if(distance < 120){
                ctx.beginPath();
                ctx.moveTo(particles[i].x, particles[i].y);
                ctx.lineTo(particles[j].x, particles[j].y);
                ctx.strokeStyle = "rgba(122,0,255,0.10)";
                ctx.lineWidth = 1;
                ctx.stroke();
            }
        }
    }
}

function animate(){
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach(p => {
        p.x += p.dx;
        p.y += p.dy;

        if(p.x <= 0 || p.x >= canvas.width) p.dx *= -1;
        if(p.y <= 0 || p.y >= canvas.height) p.dy *= -1;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = "#9b4dff";
        ctx.fill();
    });

    drawLines();
    requestAnimationFrame(animate);
}
animate();
</script>

</body>
</html>