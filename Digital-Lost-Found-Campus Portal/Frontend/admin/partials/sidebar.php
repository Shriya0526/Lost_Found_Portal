<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
    .sidebar {
        width: 290px;
        min-width: 290px;
        background: rgba(255, 255, 255, 0.05);
        border-right: 1px solid rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(18px);
        display: flex;
        flex-direction: column;
        padding: 22px 16px;
        position: sticky;
        top: 0;
        height: 100vh;
    }

    .brand-box {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 10px 10px 24px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 18px;
    }

    .brand-icon {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #fff;
        background: linear-gradient(135deg, rgba(56, 189, 248, .28), rgba(99, 102, 241, .28));
        border: 1px solid rgba(255, 255, 255, .10);
        box-shadow: 0 12px 26px rgba(56, 189, 248, .12);
    }

    .brand-text h2 {
        font-size: 24px;
        font-weight: 800;
        line-height: 1.15;
    }

    .brand-text p {
        font-size: 13px;
        color: rgba(255, 255, 255, .68);
        margin-top: 4px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex: 1;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        text-decoration: none;
        color: rgba(255, 255, 255, .82);
        border-radius: 16px;
        transition: .3s ease;
        border: 1px solid transparent;
        font-weight: 600;
    }

    .sidebar-link:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.08);
        transform: translateX(4px);
    }

    .sidebar-link.active {
        color: #fff;
        background: linear-gradient(135deg, rgba(56, 189, 248, .18), rgba(139, 92, 246, .18));
        border-color: rgba(255, 255, 255, 0.10);
        box-shadow: 0 12px 28px rgba(99, 102, 241, .16);
    }

    .sidebar-footer {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .sidebar-footer .sidebar-link {
        margin-top: 8px;
    }

    @media (max-width:992px) {
        .sidebar {
            width: 100%;
            min-width: 100%;
            height: auto;
            position: relative;
        }

        .sidebar-menu {
            flex-direction: row;
            flex-wrap: wrap;
        }

        .sidebar-link {
            flex: 1 1 220px;
        }
    }

    @media (max-width:600px) {
        .brand-text h2 {
            font-size: 20px;
        }

        .sidebar-link {
            padding: 12px 14px;
            font-size: 14px;
        }
    }
</style>

<aside class="sidebar">
    <div class="brand-box">
        <div class="brand-icon">📍</div>
        <div class="brand-text">
            <h2>Campus Admin</h2>
            <p>Lost & Found Control Center</p>
        </div>
    </div>

    <nav class="sidebar-menu">
        <a href="dashboard.php" class="sidebar-link <?php echo ($currentPage === 'dashboard.php') ? 'active' : ''; ?>">
            📊 Dashboard
        </a>

        <a href="manage-items.php" class="sidebar-link <?php echo ($currentPage === 'manage-items.php') ? 'active' : ''; ?>">
            📦 Manage Items
        </a>

        <a href="lost-items.php" class="sidebar-link <?php echo ($currentPage === 'lost-items.php') ? 'active' : ''; ?>">
            ⚠️ Lost Items
        </a>
        
        <a href="found-items.php" class="sidebar-link <?php echo ($currentPage === 'found-items.php') ? 'active' : ''; ?>">
            🔍 Found Items
        </a>

        <a href="claim-requests.php" class="sidebar-link <?php echo ($currentPage === 'claim-requests.php') ? 'active' : ''; ?>">
            📋 Claim Requests
        </a>

        <a href="claimed-items.php" class="sidebar-link <?php echo ($currentPage === 'claimed-items.php') ? 'active' : ''; ?>">
            ✅ Claimed Items
        </a>

        <a href="reporters.php" class="sidebar-link <?php echo ($currentPage === 'reporters.php') ? 'active' : ''; ?>">
            👤 Reporters
        </a>

        <a href="notifications.php" class="sidebar-link <?php echo ($currentPage === 'notifications.php') ? 'active' : ''; ?>">
            🔔 Notifications
        </a>

        <a href="settings.php" class="sidebar-link <?php echo ($currentPage === 'settings.php') ? 'active' : ''; ?>">
            ⚙️ Settings
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="../index.php" class="sidebar-link">🌐 Back to Website</a>
        <a href="logout.php" class="sidebar-link">↩ Logout</a>
    </div>
</aside>