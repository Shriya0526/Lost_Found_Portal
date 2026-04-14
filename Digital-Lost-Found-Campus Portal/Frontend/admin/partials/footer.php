<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>Campus Lost & Found</h3>
                <p>
                    A smart portal to help students report lost items, browse found items,
                    submit claims, and reconnect belongings with their owners faster.
                </p>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="browse.php">Browse Items</a></li>
                    <li><a href="report-item.php">Report Item</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Portal Features</h4>
                <ul>
                    <li><a href="index.php#features">AI Matching</a></li>
                    <li><a href="index.php#how-it-works">Claim Process</a></li>
                    <li><a href="index.php#stats">Live Stats</a></li>
                    <li><a href="admin/login.php">Admin Panel</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Contact</h4>
                <p>Email: shriyadixit02@gmail.com</p>
                <p>Location: Pune, Maharashtra, India</p>
                <p>System: Campus Lost & Found Portal</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> Campus Lost & Found. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
    .site-footer{
        margin-top:70px;
        background:linear-gradient(135deg,#020617,#0f172a,#111827);
        border-top:1px solid rgba(255,255,255,0.08);
        padding:55px 24px 20px;
    }

    .footer-container{
        max-width:1280px;
        margin:auto;
    }

    .footer-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
        gap:30px;
        margin-bottom:28px;
    }

    .footer-col{
        background:rgba(255,255,255,0.04);
        border:1px solid rgba(255,255,255,0.08);
        border-radius:22px;
        padding:24px;
        backdrop-filter:blur(12px);
        transition:0.3s ease;
    }

    .footer-col:hover{
        transform:translateY(-4px);
        box-shadow:0 16px 34px rgba(0,0,0,0.22);
    }

    .footer-col h3,
    .footer-col h4{
        margin-bottom:14px;
        color:#fff;
        font-weight:700;
    }

    .footer-col p,
    .footer-col li,
    .footer-col a{
        color:rgba(255,255,255,0.76);
        font-size:15px;
        line-height:1.8;
        text-decoration:none;
        list-style:none;
    }

    .footer-col ul{
        list-style:none;
        padding:0;
    }

    .footer-col a:hover{
        color:#22d3ee;
    }

    .footer-bottom{
        text-align:center;
        padding-top:18px;
        border-top:1px solid rgba(255,255,255,0.08);
    }

    .footer-bottom p{
        color:rgba(255,255,255,0.68);
        font-size:14px;
    }

    @media (max-width:640px){
        .site-footer{
            padding:40px 16px 18px;
        }

        .footer-col{
            padding:20px;
        }
    }
</style>

</body>
</html>