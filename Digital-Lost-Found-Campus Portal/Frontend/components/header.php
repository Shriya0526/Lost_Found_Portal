<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
    :root {
        --bg-glass: rgba(255, 255, 255, 0.06);
        --border-glass: rgba(255, 255, 255, 0.10);
        --text-soft: rgba(255, 255, 255, 0.78);
        --cyan: #00e5ff;
        --purple: #7a00ff;
        --pink: #d946ef;
        --danger: #ff3b3b;
        --shadow: 0 0 25px rgba(122, 0, 255, 0.22);
    }

    * {
        box-sizing: border-box;
    }

    html {
        scroll-padding-top: 90px;
    }

    .header-wrap {
        position: sticky;
        top: 0;
        z-index: 1000;
        padding: 14px 16px 0;
    }

    .header {
        max-width: 1280px;
        margin: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 14px 18px;
        border-radius: 22px;
        background: rgba(8, 12, 30, 0.62);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid var(--border-glass);
        box-shadow:
            0 10px 30px rgba(0, 0, 0, 0.22),
            0 0 28px rgba(122, 0, 255, 0.14);
        position: relative;
        overflow: hidden;
    }

    .header::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 12% 20%, rgba(0, 229, 255, 0.14), transparent 28%),
            radial-gradient(circle at 85% 10%, rgba(122, 0, 255, 0.18), transparent 30%);
        pointer-events: none;
    }

    .logo {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: white;
        min-width: max-content;
    }

    .logo-badge {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(0, 229, 255, 0.22), rgba(122, 0, 255, 0.24));
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow:
            inset 0 0 16px rgba(255, 255, 255, 0.05),
            0 0 18px rgba(122, 0, 255, 0.22);
        font-size: 20px;
        animation: floatGlow 3s ease-in-out infinite;
    }

    .logo-text {
        display: flex;
        flex-direction: column;
        line-height: 1.1;
    }

    .logo-title {
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.3px;
        color: #fff;
    }

    .logo-sub {
        font-size: 11px;
        color: var(--text-soft);
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }

    .menu-toggle {
        display: none;
        width: 46px;
        height: 46px;
        border: none;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.06);
        color: white;
        cursor: pointer;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: var(--shadow);
        transition: 0.3s ease;
    }

    .menu-toggle:hover {
        transform: scale(1.05);
        box-shadow: 0 0 22px rgba(122, 0, 255, 0.34);
    }

    .menu-toggle span,
    .menu-toggle span::before,
    .menu-toggle span::after {
        display: block;
        position: relative;
        width: 18px;
        height: 2px;
        margin: auto;
        background: white;
        border-radius: 20px;
        transition: 0.3s ease;
        content: "";
    }

    .menu-toggle span::before {
        position: absolute;
        top: -6px;
        left: 0;
    }

    .menu-toggle span::after {
        position: absolute;
        top: 6px;
        left: 0;
    }

    .nav {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .nav a {
        position: relative;
        text-decoration: none;
        color: white;
        font-size: 14px;
        font-weight: 500;
        padding: 10px 14px;
        border-radius: 12px;
        transition: 0.3s ease;
        overflow: hidden;
        border: 1px solid transparent;
    }

    .nav a::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(0, 229, 255, 0.14), rgba(122, 0, 255, 0.14));
        opacity: 0;
        transition: 0.3s ease;
        border-radius: 12px;
    }

    .nav a span {
        position: relative;
        z-index: 1;
    }

    .nav a:hover {
        transform: translateY(-2px);
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 18px rgba(122, 0, 255, 0.16);
    }

    .nav a:hover::before {
        opacity: 1;
    }

    .nav a.active {
        color: #fff;
        background: linear-gradient(135deg, rgba(0, 229, 255, 0.18), rgba(122, 0, 255, 0.20));
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow: 0 0 18px rgba(122, 0, 255, 0.22);
    }

    .logout-btn {
        background: linear-gradient(135deg, rgba(255, 59, 59, 0.85), rgba(179, 0, 0, 0.92));
        border: 1px solid rgba(255, 255, 255, 0.10) !important;
        box-shadow: 0 0 18px rgba(255, 0, 0, 0.18);
    }

    .logout-btn:hover {
        box-shadow: 0 0 22px rgba(255, 0, 0, 0.30) !important;
    }

    @keyframes floatGlow {

        0%,
        100% {
            transform: translateY(0);
            box-shadow:
                inset 0 0 16px rgba(255, 255, 255, 0.05),
                0 0 18px rgba(122, 0, 255, 0.22);
        }

        50% {
            transform: translateY(-3px);
            box-shadow:
                inset 0 0 16px rgba(255, 255, 255, 0.07),
                0 0 24px rgba(0, 229, 255, 0.18),
                0 0 28px rgba(122, 0, 255, 0.26);
        }
    }

    @media (max-width: 900px) {
        .menu-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        .nav {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            left: 0;
            display: none;
            flex-direction: column;
            align-items: stretch;
            padding: 14px;
            border-radius: 18px;
            background: rgba(8, 12, 30, 0.92);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 16px 34px rgba(0, 0, 0, 0.28);
        }

        .nav.show {
            display: flex;
            animation: dropIn 0.28s ease;
        }

        .nav a {
            width: 100%;
        }

        .logo-title {
            font-size: 16px;
        }

        .logo-sub {
            font-size: 10px;
        }
    }

    @keyframes dropIn {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="header-wrap">
    <header class="header">
        <a href="dashboard.php" class="logo">
            <div class="logo-badge">📦</div>
            <div class="logo-text">
                <div class="logo-title">Campus Portal</div>
                <div class="logo-sub">Lost & Found</div>
            </div>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
            <span></span>
        </button>

        <nav class="nav" id="mainNav">
            <a href="dashboard.php" class="<?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>"><span>Dashboard</span></a>
            <a href="report-item.php" class="<?php echo ($currentPage == 'report-item.php') ? 'active' : ''; ?>"><span>Report</span></a>
            <a href="browse-item.php" class="<?php echo ($currentPage == 'browse-item.php') ? 'active' : ''; ?>"><span>Browse</span></a>
            <a href="ai-matching.php" class="<?php echo ($currentPage == 'ai-matching.php') ? 'active' : ''; ?>"><span>AI Matching</span></a>
            <a href="my-claims.php" class="<?php echo ($currentPage == 'my-claims.php') ? 'active' : ''; ?>"><span>My Claims</span></a>
            <a href="chat.php" class="<?php echo ($currentPage == 'chat.php') ? 'active' : ''; ?>"><span>Chat</span></a>
            <a href="notifications.php" class="<?php echo ($currentPage == 'notifications.php') ? 'active' : ''; ?>"><span>Alerts</span></a>
            <a href="leaderboard.php" class="<?php echo ($currentPage == 'leaderboard.php') ? 'active' : ''; ?>"><span>Leaderboard</span></a>

            <?php if (isset($_SESSION['user'])) { ?>
                <a href="logout.php" class="logout-btn"><span>Logout</span></a>
            <?php } else { ?>
                <a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>"><span>Login</span></a>
            <?php } ?>
        </nav>
    </header>
</div>

<script>
    const menuToggle = document.getElementById("menuToggle");
    const mainNav = document.getElementById("mainNav");

    if (menuToggle && mainNav) {
        menuToggle.addEventListener("click", () => {
            mainNav.classList.toggle("show");
        });

        document.addEventListener("click", (e) => {
            if (!mainNav.contains(e.target) && !menuToggle.contains(e.target)) {
                mainNav.classList.remove("show");
            }
        });

        window.addEventListener("resize", () => {
            if (window.innerWidth > 900) {
                mainNav.classList.remove("show");
            }
        });
    }
</script>