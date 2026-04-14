<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "database/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "components/header.php";

$user = $_SESSION['user'];
$user_id = is_array($user) ? (int)($user['id'] ?? 0) : (int)$user;

if (!$user_id) {
    die("Invalid session user");
}

if (isset($_POST['send'])) {
    $receiver_id = isset($_POST['receiver_id']) ? (int)$_POST['receiver_id'] : 0;
    $message = trim($_POST['message'] ?? '');

    if ($receiver_id > 0 && $message !== '') {

        $msgStmt = mysqli_prepare($conn, "INSERT INTO messages1 (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($msgStmt, "iis", $user_id, $receiver_id, $message);
        mysqli_stmt_execute($msgStmt);
        mysqli_stmt_close($msgStmt);

        $senderName = 'User';
        $senderStmt = mysqli_prepare($conn, "SELECT name FROM users WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($senderStmt, "i", $user_id);
        mysqli_stmt_execute($senderStmt);
        $senderRes = mysqli_stmt_get_result($senderStmt);
        if ($senderRow = mysqli_fetch_assoc($senderRes)) {
            $senderName = $senderRow['name'] ?? 'User';
        }
        mysqli_stmt_close($senderStmt);

        $notifTitle = "New Chat Message";
        $notifMessage = $senderName . " sent you a message: " . $message;

        $notifSql = "INSERT INTO notifications1 (user_id, title, message, status, created_at) VALUES (?, ?, ?, 'unread', NOW())";
        $notifStmt = mysqli_prepare($conn, $notifSql);

        if (!$notifStmt) {
            die("Prepare failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($notifStmt, "iss", $receiver_id, $notifTitle, $notifMessage);

        if (!mysqli_stmt_execute($notifStmt)) {
            die("Execute failed: " . mysqli_stmt_error($notifStmt));
        }
    }
}

$users = mysqli_query($conn, "SELECT id, name FROM users WHERE id != $user_id ORDER BY name ASC");

$stmt = mysqli_prepare($conn, "
    SELECT m.*, 
           s.name AS sender_name,
           r.name AS receiver_name
    FROM messages1 m
    LEFT JOIN users s ON m.sender_id = s.id
    LEFT JOIN users r ON m.receiver_id = r.id
    WHERE m.sender_id = ? OR m.receiver_id = ?
    ORDER BY m.id DESC
");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $user_id);
mysqli_stmt_execute($stmt);
$messages = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat System</title>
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
            max-width: 1100px;
            margin: auto;
            padding: 30px 20px;
        }

        .title {
            text-align: center;
            margin-bottom: 25px;
        }

        .layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 20px;
        }

        .panel {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 20px;
            backdrop-filter: blur(15px);
            box-shadow: 0 0 20px rgba(122, 0, 255, 0.16);
        }

        select,
        textarea,
        button {
            width: 100%;
            margin-top: 10px;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-family: Poppins, sans-serif;
        }

        select,
        textarea {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }

        textarea {
            height: 110px;
            resize: none;
        }

        button {
            background: linear-gradient(45deg, #00d9ff, #7a00ff);
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        .msg {
            padding: 14px;
            border-radius: 14px;
            margin-bottom: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.07);
        }

        .msg p {
            margin: 6px 0;
            color: rgba(255, 255, 255, 0.78);
        }

        .small {
            font-size: 12px;
            color: #bdbdf5;
        }

        @media(max-width:768px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <canvas id="bg"></canvas>

    <div class="container">
        <div class="title">
            <h1>Chat System</h1>
            <p>Send messages to other users about item recovery</p>
        </div>

        <div class="layout">
            <div class="panel">
                <h3>Send Message</h3>
                <form method="POST">
                    <select name="receiver_id" required>
                        <option value="">Select User</option>
                        <?php while ($u = mysqli_fetch_assoc($users)) {
                            $uid = (int)($u['id'] ?? 0);
                            $uname = $u['name'] ?? $u['username'] ?? $u['full_name'] ?? $u['email'] ?? 'User';
                            if ($uid == $user_id) continue;
                        ?>
                            <option value="<?php echo $uid; ?>">
                                <?php echo htmlspecialchars((string)$uname, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php } ?>
                    </select>

                    <textarea name="message" placeholder="Type your message..." required></textarea>
                    <button type="submit" name="send">Send</button>
                </form>
            </div>

            <div class="panel">
                <h3>Recent Messages</h3>
                <?php if ($messages && mysqli_num_rows($messages) > 0) { ?>
                    <?php while ($m = mysqli_fetch_assoc($messages)) { ?>
                        <div class="msg">
                            <div class="small">
                                <?php echo htmlspecialchars((string)($m['sender_name'] ?? 'Unknown'), ENT_QUOTES, 'UTF-8'); ?>
                                →
                                <?php echo htmlspecialchars((string)($m['receiver_name'] ?? 'Unknown'), ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <p><?php echo htmlspecialchars((string)($m['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                            <div class="small">
                                <?php echo htmlspecialchars((string)($m['created_at'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <p>No messages yet.</p>
                <?php } ?>
            </div>
        </div>
    </div>

    <script>
        const canvas = document.getElementById("bg");
        const ctx = canvas.getContext("2d");

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resizeCanvas();
        window.addEventListener("resize", resizeCanvas);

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