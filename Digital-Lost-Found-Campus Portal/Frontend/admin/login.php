<?php
session_start();

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $admin_email = "shriyadixit02@gmail.com";
    $admin_password = "shriya2605";

    if ($email === $admin_email && $password === $admin_password) {
        $_SESSION['admin'] = [
            'name' => 'Shriya Admin',
            'email' => $admin_email
        ];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid admin email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
        body{
            min-height:100vh;
            background:radial-gradient(circle at top left,#1d4ed8,#0f172a 45%,#020617 100%);
            overflow:hidden;
            color:#fff;
        }
        .bg{
            position:fixed; inset:0;
            background:
                radial-gradient(circle at 20% 20%, rgba(59,130,246,.30), transparent 25%),
                radial-gradient(circle at 80% 30%, rgba(168,85,247,.22), transparent 25%),
                radial-gradient(circle at 50% 80%, rgba(34,211,238,.18), transparent 25%);
            animation: floatBg 8s ease-in-out infinite alternate;
        }
        @keyframes floatBg{
            from{transform:translateY(0px) scale(1);}
            to{transform:translateY(-12px) scale(1.03);}
        }
        .login-wrap{
            position:relative;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
        }
        .login-card{
            width:100%;
            max-width:560px;
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.12);
            backdrop-filter:blur(18px);
            border-radius:28px;
            box-shadow:0 25px 60px rgba(0,0,0,.35);
            padding:38px;
        }
        .logo{
            width:90px;height:90px;border-radius:50%;
            margin:0 auto 20px;
            display:flex;align-items:center;justify-content:center;
            font-size:42px;
            background:linear-gradient(135deg,rgba(96,165,250,.35),rgba(99,102,241,.35));
            border:1px solid rgba(255,255,255,.15);
        }
        h1{text-align:center;font-size:34px;font-weight:800;margin-bottom:8px;}
        .sub{text-align:center;color:rgba(255,255,255,.78);margin-bottom:28px;}
        label{display:block;margin-bottom:8px;font-weight:600;}
        .field{margin-bottom:18px;}
        input{
            width:100%;
            height:58px;
            border-radius:16px;
            border:1px solid rgba(255,255,255,0.14);
            background:rgba(255,255,255,0.07);
            color:#fff;
            padding:0 18px;
            outline:none;
        }
        input::placeholder{color:rgba(255,255,255,.58);}
        .btn{
            width:100%;
            height:58px;
            border:none;
            border-radius:16px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:#fff;
            font-size:18px;
            font-weight:700;
            cursor:pointer;
            box-shadow:0 14px 34px rgba(79,70,229,.35);
        }
        .btn:hover{transform:translateY(-2px);}
        .error{
            background:rgba(239,68,68,.12);
            border:1px solid rgba(239,68,68,.28);
            color:#fecaca;
            padding:12px 14px;
            border-radius:14px;
            margin-bottom:18px;
        }
        .demo{
            margin-top:22px;
            padding:16px;
            border-radius:18px;
            background:rgba(255,255,255,.07);
            border:1px solid rgba(255,255,255,.10);
            color:rgba(255,255,255,.82);
            line-height:1.8;
        }
    </style>
</head>
<body>
    <div class="bg"></div>

    <div class="login-wrap">
        <form method="POST" class="login-card">
            <div class="logo">🛡️</div>
            <h1>Campus Admin Portal</h1>
            <p class="sub">Lost & Found Management Dashboard</p>

            <?php if ($error != "") { ?>
                <div class="error"><?php echo $error; ?></div>
            <?php } ?>

            <div class="field">
                <label>Administrator Email</label>
                <input type="email" name="email" placeholder="Enter admin email" required>
            </div>

            <div class="field">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login" class="btn">Sign In to Admin Panel</button>

            <div class="demo">
                <strong>Admin Access</strong><br>
                Use your configured admin email and password.
            </div>
        </form>
    </div>
</body>
</html>