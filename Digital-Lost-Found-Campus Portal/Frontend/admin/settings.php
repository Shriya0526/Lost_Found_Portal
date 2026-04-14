<?php
$pageTitle = "Settings";
include "partials/header.php";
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

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
        gap: 28px;
        margin-bottom: 32px;
        animation: fadeUp .7s ease;
    }

    .settings-card {
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 24px;
        padding: 32px;
        backdrop-filter: blur(14px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
        transition: .3s ease;
    }

    .settings-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 32px 80px rgba(0, 0, 0, .3);
    }

    .card-title {
        color: #fff;
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 28px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .input-group {
        position: relative;
        margin-bottom: 20px;
    }

    .input,
    .textarea,
    .select {
        width: 100%;
        height: 52px;
        padding: 0 20px 0 20px;
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 16px;
        background: rgba(255, 255, 255, .08);
        color: #fff !important;
        font-size: 15px;
        backdrop-filter: blur(12px);
        transition: .28s ease;
        box-sizing: border-box;
    }

    /* FIXED SELECT DROPDOWN */
    .select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 16px center;
        background-repeat: no-repeat;
        background-size: 16px;
        padding-right: 48px;
        cursor: pointer;
    }

    .select option {
        background: #1a1a1e !important;
        color: #ffffff !important;
        padding: 12px !important;
        font-size: 15px !important;
    }

    .select option:hover,
    .select option:focus,
    .select option:checked {
        background: #38bdf8 !important;
        color: #ffffff !important;
    }

    .select option[selected] {
        background: #16a34a !important;
        color: #ffffff !important;
    }

    .textarea {
        height: 120px;
        padding: 16px 20px;
        resize: vertical;
        font-family: inherit;
    }

    .input:focus,
    .textarea:focus,
    .select:focus {
        outline: none;
        border-color: rgba(56, 189, 248, .4);
        background: rgba(255, 255, 255, .12);
        box-shadow: 0 0 0 4px rgba(56, 189, 248, .1);
        transform: translateY(-1px);
    }

    .input::placeholder,
    .textarea::placeholder {
        color: rgba(255, 255, 255, .5);
    }

    .label {
        display: block;
        color: rgba(255, 255, 255, .9);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
        letter-spacing: .01em;
    }

    .switch-group {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px 20px;
        background: rgba(255, 255, 255, .04);
        border-radius: 16px;
        margin-bottom: 20px;
    }

    .switch {
        position: relative;
        width: 52px;
        height: 28px;
        background: rgba(255, 255, 255, .1);
        border-radius: 999px;
        cursor: pointer;
        transition: .3s ease;
        flex-shrink: 0;
    }

    .switch.active {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        box-shadow: 0 4px 16px rgba(34, 197, 94, .3);
    }

    .switch::after {
        content: '';
        position: absolute;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #fff;
        top: 2px;
        left: 2px;
        transition: .3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .2);
    }

    .switch.active::after {
        transform: translateX(24px);
    }

    .switch-label {
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        user-select: none;
    }

    .btn-group {
        display: flex;
        gap: 12px;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid rgba(255, 255, 255, .08);
    }

    .btn {
        flex: 1;
        height: 52px;
        border-radius: 16px;
        border: none;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: .3s ease;
        backdrop-filter: blur(12px);
    }

    .btn-primary {
        background: linear-gradient(135deg, #38bdf8, #7c3aed);
        color: #fff;
        box-shadow: 0 16px 32px rgba(124, 58, 237, .3);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, .1);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .2);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 24px 48px rgba(0, 0, 0, .4);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        margin-left: 12px;
    }

    .status-active {
        background: rgba(34, 197, 94, .2);
        color: #86efac;
    }

    .system-info {
        background: rgba(255, 255, 255, .03);
        border: 1px solid rgba(255, 255, 255, .06);
        border-radius: 20px;
        padding: 24px;
        margin-top: 20px;
        font-size: 14px;
    }

    .system-info h4 {
        color: #fff;
        margin: 0 0 16px;
        font-size: 16px;
        font-weight: 700;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        color: rgba(255, 255, 255, .8);
    }

    .info-value {
        color: #fff;
        font-weight: 600;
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

    @media (max-width:900px) {
        .settings-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .btn-group {
            flex-direction: column;
        }
    }
</style>

<div class="page-head">
    <div>
        <h2>Settings</h2>
        <p>Configure system preferences and admin details</p>
    </div>
</div>

<div class="settings-grid">
    <!-- General Settings -->
    <div class="settings-card">
        <h3 class="card-title">General Settings</h3>

        <div class="form-row">
            <div class="form-group">
                <label class="label">System Name</label>
                <input type="text" class="input" placeholder="Lost & Found System" value="Lost & Found System">
            </div>
            <div class="form-group">
                <label class="label">Default Timezone</label>
                <select class="select">
                    <option selected>Asia/Kolkata (IST)</option>
                    <option>America/New_York (EST)</option>
                    <option>Europe/London (GMT)</option>
                    <option>Australia/Sydney (AEST)</option>
                    <option>Asia/Tokyo (JST)</option>
                    <option>Asia/Dubai (GST)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="label">Admin Email</label>
            <input type="email" class="input" placeholder="admin@lostfound.com" value="admin@system.com">
        </div>

        <div class="form-group">
            <label class="label">System Message</label>
            <textarea class="textarea" placeholder="Welcome message for users...">Welcome to the Lost & Found System. Report lost items and claim found items efficiently.</textarea>
        </div>

        <div class="switch-group">
            <div class="switch active" data-setting="notifications"></div>
            <div class="switch-label">Email notifications enabled</div>
        </div>

        <div class="switch-group">
            <div class="switch" data-setting="maintenance"></div>
            <div class="switch-label">Maintenance mode</div>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary">Save Changes</button>
            <button class="btn btn-secondary">Reset to Default</button>
        </div>
    </div>

    <!-- Security & Access -->
    <div class="settings-card">
        <h3 class="card-title">Security & Access</h3>

        <div class="form-row">
            <div class="form-group">
                <label class="label">Current Password</label>
                <input type="password" class="input" placeholder="••••••••">
            </div>
            <div class="form-group">
                <label class="label">New Password</label>
                <input type="password" class="input" placeholder="••••••••">
            </div>
        </div>

        <div class="form-group">
            <label class="label">Confirm Password</label>
            <input type="password" class="input" placeholder="••••••••">
        </div>

        <div class="switch-group">
            <div class="switch active" data-setting="2fa"></div>
            <div class="switch-label">Two-Factor Authentication <span class="status-badge status-active">Active</span></div>
        </div>

        <div class="switch-group">
            <div class="switch" data-setting="session-timeout"></div>
            <div class="switch-label">Auto session timeout (30min)</div>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary">Update Password</button>
            <button class="btn btn-secondary">Cancel</button>
        </div>
    </div>

    <!-- System Info (Read-only) -->
    <div class="settings-card">
        <h3 class="card-title">System Information</h3>

        <div class="system-info">
            <h4>Server Status</h4>
            <div class="info-row">
                <span>PHP Version</span>
                <span class="info-value">8.2.12</span>
            </div>
            <div class="info-row">
                <span>MySQL Version</span>
                <span class="info-value">8.0.35</span>
            </div>
            <div class="info-row">
                <span>Total Items</span>
                <span class="info-value">127</span>
            </div>
            <div class="info-row">
                <span>Total Users</span>
                <span class="info-value">45</span>
            </div>
            <div class="info-row">
                <span>Active Claims</span>
                <span class="info-value">12</span>
            </div>
            <div class="info-row">
                <span>Last Backup</span>
                <span class="info-value">Apr 11, 2026</span>
            </div>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary">Create Backup</button>
            <button class="btn btn-secondary">Clear Cache</button>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.switch').forEach(switchEl => {
        switchEl.addEventListener('click', function() {
            this.classList.toggle('active');
        });
    });

    document.querySelectorAll('.btn-primary').forEach(btn => {
        btn.addEventListener('click', function() {
            // Simulate save
            this.textContent = 'Saved!';
            this.style.background = 'linear-gradient(135deg, #22c55e, #16a34a)';
            setTimeout(() => {
                this.textContent = 'Save Changes';
                this.style.background = '';
            }, 2000);
        });
    });
</script>

<?php include "partials/footer.php"; ?>