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

$user = $_SESSION['user'];
$user_id = is_array($user) ? (int)($user['id'] ?? 0) : (int)$user;

if (!$user_id) {
    die("Invalid session user");
}

/* Mark all unread notifications as read for this user */
$updateStmt = mysqli_prepare($conn, "UPDATE notifications1 SET status = 'read' WHERE user_id = ? AND status = 'unread'");
mysqli_stmt_bind_param($updateStmt, "i", $user_id);
mysqli_stmt_execute($updateStmt);

/* Fetch notifications */
$stmt = mysqli_prepare($conn, "SELECT * FROM notifications1 WHERE user_id = ? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body{margin:0;font-family:Poppins,sans-serif;background:#050816;color:white;overflow-x:hidden;}
        canvas{position:fixed;top:0;left:0;z-index:-1;}
        .container{max-width:1000px;margin:auto;padding:30px 20px;}
        .title{text-align:center;margin-bottom:25px;}
        .list{display:flex;flex-direction:column;gap:16px;}
        .note{
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:18px;
            padding:18px;
            backdrop-filter:blur(16px);
            box-shadow:0 0 18px rgba(122,0,255,0.14);
        }
        .head{
            display:flex;
            justify-content:space-between;
            gap:10px;
            align-items:center;
        }
        .badge{
            padding:5px 10px;
            border-radius:999px;
            font-size:11px;
            font-weight:600;
            text-transform:capitalize;
        }
        .unread{
            background:rgba(59,130,246,0.18);
            color:#93c5fd;
        }
        .read{
            background:rgba(34,197,94,0.18);
            color:#86efac;
        }
        .text{
            margin-top:10px;
            color:rgba(255,255,255,0.78);
            line-height:1.6;
        }
        .time{
            margin-top:8px;
            font-size:12px;
            color:#b9b9d8;
        }
    </style>
</head>
<body>
<canvas id="bg"></canvas>

<div class="container">
    <div class="title">
        <h1>Notification Alerts</h1>
        <p>Track unread updates and important system messages</p>
    </div>

    <div class="list">
        <?php if ($res && mysqli_num_rows($res) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                <?php
                    $status = strtolower(trim((string)($row['status'] ?? 'unread')));
                    $badgeClass = ($status === 'read') ? 'read' : 'unread';
                    $statusText = $row['status'] ?? 'unread';
                    $messageText = $row['text'] ?? ($row['message'] ?? 'No message available');
                    $createdAt = $row['created_at'] ?? 'No date available';
                ?>
                <div class="note">
                    <div class="head">
                        <strong>Alert</strong>
                        <span class="badge <?php echo $badgeClass; ?>">
                            <?php echo htmlspecialchars((string)$statusText, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>
                    <div class="text">
                        <?php echo htmlspecialchars((string)$messageText, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <div class="time">
                        <?php echo htmlspecialchars((string)$createdAt, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="note">No notifications available.</div>
        <?php } ?>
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

let p = [];
for(let i=0; i<70; i++){
    p.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2
    });
}

function a(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
    p.forEach(e=>{
        ctx.beginPath();
        ctx.arc(e.x,e.y,e.r,0,Math.PI*2);
        ctx.fillStyle = "#7a00ff";
        ctx.fill();
    });
    requestAnimationFrame(a);
}
a();
</script>
</body>
</html>