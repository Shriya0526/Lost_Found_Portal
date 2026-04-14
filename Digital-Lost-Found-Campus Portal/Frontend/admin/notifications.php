<?php
$pageTitle = "Notifications";
include "partials/header.php";

/* Fetch unread notifications */
$notifSql = "SELECT * FROM notifications1 WHERE status = 'unread' ORDER BY created_at DESC LIMIT 15";
$notifResult = mysqli_query($conn, $notifSql);

/* Fetch recent activity */
$activitySql = "
    SELECT 
        'item' as type,
        i.name,
        i.user_id,
        i.created_at,
        CONCAT(u.name, ' submitted new ', i.type, ' item') as message
    FROM items1 i 
    JOIN users u ON i.user_id = u.id 
    WHERE i.created_at > DATE_SUB(NOW(), INTERVAL 1 DAY)
    
    UNION ALL
    
    SELECT 
        'claim' as type,
        i.name,
        c.user_id,
        c.created_at,
        CONCAT(u.name, ' submitted claim for item') as message
    FROM claims1 c 
    JOIN items1 i ON c.item_id = i.id
    JOIN users u ON c.user_id = u.id
    WHERE c.created_at > DATE_SUB(NOW(), INTERVAL 1 DAY)
    
    UNION ALL

    SELECT
        'message' as type,
        NULL as name,
        m.sender_id as user_id,
        m.created_at,
        CONCAT(us.name, ' sent a message: ', m.message) as message
    FROM messages1 m
    JOIN users us ON m.sender_id = us.id
    WHERE m.created_at > DATE_SUB(NOW(), INTERVAL 1 DAY)

    ORDER BY created_at DESC 
    LIMIT 10
";
$activityResult = mysqli_query($conn, $activitySql);

/* Mark notifications as read when viewed */
$markReadSql = "UPDATE notifications1 SET status = 'read' WHERE status = 'unread'";
mysqli_query($conn, $markReadSql);
?>

<style>
    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 24px;
        flex-wrap: wrap;
        animation: fadeUp .55s ease;
    }

    .page-head h2 {
        margin: 0 0 8px;
        font-size: 34px;
        line-height: 1.1;
        color: #fff;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .page-head p {
        margin: 0;
        color: rgba(255, 255, 255, .68);
        font-size: 15px;
    }

    .panel {
        background: rgba(255, 255, 255, .04);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .22);
        backdrop-filter: blur(14px);
        animation: fadeUp .8s ease;
        max-height: 70vh;
        overflow-y: auto;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 20px 28px;
        border-bottom: 1px solid rgba(255, 255, 255, .06);
        transition: .28s ease;
        cursor: pointer;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-item:hover {
        background: rgba(255, 255, 255, .06);
        transform: translateX(8px);
    }

    .activity-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
        margin-top: 4px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
    }

    .activity-icon.bell {
        background: linear-gradient(135deg, #f59e0b, #eab308);
        color: #fff;
    }

    .activity-icon.item {
        background: linear-gradient(135deg, #38bdf8, #7c3aed);
        color: #fff;
    }

    .activity-icon.claim {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
    }

    .activity-icon.message {
        background: linear-gradient(135deg, #ec4899, #8b5cf6);
        color: #fff;
    }

    .activity-text {
        flex: 1;
        min-width: 0;
    }

    .activity-text>div {
        color: #fff;
        font-weight: 600;
        font-size: 15px;
        line-height: 1.4;
        margin-bottom: 4px;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .activity-text small {
        color: rgba(255, 255, 255, .6);
        font-size: 13px;
        font-weight: 500;
    }

    .empty-state {
        padding: 60px 40px;
        text-align: center;
        color: rgba(255, 255, 255, .4);
    }

    .empty-state .icon {
        font-size: 64px;
        display: block;
        margin-bottom: 20px;
        opacity: .3;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width:768px) {
        .panel {
            margin: 0 -16px;
            border-radius: 0;
            max-height: 60vh;
        }

        .activity-item {
            padding: 16px 20px;
            gap: 12px;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }
    }
</style>

<div class="page-head">
    <div>
        <h2>Notifications</h2>
        <p>Recent updates and alerts for admin</p>
    </div>
</div>

<div class="panel">
    <?php if (($activityResult && mysqli_num_rows($activityResult) > 0) || ($notifResult && mysqli_num_rows($notifResult) > 0)): ?>

        <?php if ($activityResult) {
            mysqli_data_seek($activityResult, 0);
        } ?>
        <?php while ($activityResult && $activity = mysqli_fetch_assoc($activityResult)): ?>
            <?php
            $activityType = $activity['type'] ?? 'item';
            $icon = '💎';
            if ($activityType === 'claim') $icon = '✅';
            if ($activityType === 'message') $icon = '💬';
            ?>
            <div class="activity-item" title="<?php echo htmlspecialchars((string)($activity['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                <div class="activity-icon <?php echo htmlspecialchars($activityType, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo $icon; ?>
                </div>
                <div class="activity-text">
                    <div><?php echo htmlspecialchars((string)($activity['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                    <small><?php echo !empty($activity['created_at']) ? date('d/m/Y, g:i A', strtotime($activity['created_at'])) : ''; ?></small>
                </div>
            </div>
        <?php endwhile; ?>

        <?php if ($notifResult) {
            mysqli_data_seek($notifResult, 0);
        } ?>
        <?php while ($notif = mysqli_fetch_assoc($notifResult)): ?>
            <div class="activity-item">
                <div class="activity-icon bell">🔔</div>
                <div class="activity-text">
                    <div><?php echo htmlspecialchars((string)($notif['text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                    <small><?php echo !empty($notif['created_at']) ? date('d/m/Y, g:i A', strtotime($notif['created_at'])) : ''; ?></small>
                </div>
            </div>
        <?php endwhile; ?>

    <?php else: ?>
        <div class="empty-state">
            <div class="icon">🔔</div>
            <p>No notifications yet</p>
            <small style="color:rgba(255,255,255,.4);">Recent activity will appear here</small>
        </div>
    <?php endif; ?>
</div>

<script>
    document.querySelectorAll('.activity-item').forEach(item => {
        item.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
</script>

<?php include "partials/footer.php"; ?>