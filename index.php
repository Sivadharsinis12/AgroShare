<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AgroShare – Farm Equipment Sharing Platform</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

body{
    background:#f7faf7;
    color:#111;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 60px;
    background:#f7faf7;
}

.logo{
    font-weight:700;
    color:#16a34a;
    font-size:20px;
}

.nav-links a{
    margin:0 15px;
    text-decoration:none;
    color:#222;
    font-size:14px;
}

.nav-actions a{
    margin-left:15px;
    text-decoration:none;
    font-size:14px;
}

.btn-green{
    background:#22c55e;
    color:#000;
    padding:10px 18px;
    border-radius:8px;
    font-weight:600;
}

/* HERO */
.hero{
    margin:20px 60px;
    border-radius:18px;
    overflow:hidden;
    position:relative;
}

.hero img{
    width:100%;
    height:420px;
    object-fit:cover;
}

.hero-content{
    position:absolute;
    top:80px;
    left:70px;
    max-width:520px;
    color:#fff;
}

.hero-content h1{
    font-size:42px;
    font-weight:800;
    margin-bottom:15px;
}

.hero-content p{
    font-size:15px;
    line-height:1.6;
    margin-bottom:25px;
}

.hero-buttons a{
    margin-right:15px;
    padding:12px 22px;
    border-radius:10px;
    font-size:14px;
    font-weight:600;
    text-decoration:none;
}

.btn-dark{
    background:#111;
    color:#fff;
}

.btn-light{
    background:#22c55e;
    color:#000;
}

/* STATS */
.stats{
    display:flex;
    justify-content:center;
    gap:30px;
    margin:40px 60px;
}

.stat-box{
    background:#fff;
    padding:25px 40px;
    border-radius:14px;
    text-align:center;
    min-width:220px;
}

.stat-box h2{
    font-size:26px;
    font-weight:800;
}

/* SECTION */
.section{
    padding:40px 60px;
}

.section h2{
    font-size:32px;
    font-weight:800;
    margin-bottom:10px;
}

.section p{
    color:#555;
    max-width:600px;
}

/* FEATURES */
.features{
    display:flex;
    gap:30px;
    margin-top:30px;
}

.feature{
    background:#fff;
    padding:30px;
    border-radius:16px;
    flex:1;
}

.feature h4{
    margin-top:15px;
    font-size:18px;
}

.feature p{
    font-size:14px;
    margin-top:10px;
}

/* CTA */
.cta{
    margin:60px;
    background:#22e01f;
    border-radius:20px;
    padding:60px;
    text-align:center;
}

.cta h2{
    font-size:36px;
    font-weight:900;
}

.cta p{
    margin:15px 0 30px;
}

.cta a{
    margin:0 10px;
    padding:14px 28px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
}

/* FOOTER */
.footer{
    background:#f7faf7;
    padding:50px 60px;
    display:flex;
    justify-content:space-between;
    border-top:1px solid #ddd;
}

.footer h4{
    margin-bottom:10px;
}

.footer a{
    display:block;
    text-decoration:none;
    color:#333;
    font-size:14px;
    margin:6px 0;
}

.copyright{
    text-align:center;
    padding:20px;
    font-size:13px;
    color:#555;
}
</style>
</head>

<body>

<!-- NAV -->
<div class="navbar">
    <div class="logo">🌱 AgroShare</div>

    <div class="nav-links">
        <a href="#">Home</a>
        <a href="#">Explore</a>
        <a href="#">How it Works</a>
    </div>

    <div class="nav-actions">
        <a href="#">Login</a>
        <a class="btn-green" href="broswse.php">Get Started</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <img src="images/tractor.jpeg" alt="Farm Equipment">
    <div class="hero-content">
        <h1>AgroShare – Farm Equipment Sharing Platform</h1>
        <p>
            Rent, share, and access farm machinery with ease.
            Empowering farmers with the tools they need, when they need them.
        </p>
        <div class="hero-buttons">
            <a class="btn-light" href="browse.php">Get Started →</a>
            <a class="btn-dark" href="#">Browse Machinery</a>
        </div>
    </div>
</div>

<!-- STATS -->
<div class="stats">
    <div class="stat-box">
        <p>FARMERS JOINED</p>
        <h2>5,000+</h2>
    </div>
    <div class="stat-box">
        <p>EQUIPMENT LISTED</p>
        <h2>1,200+</h2>
    </div>
    <div class="stat-box">
        <p>SUCCESSFUL RENTALS</p>
        <h2>10k+</h2>
    </div>
</div>

<!-- SECTION -->
<div class="section">
    <h2>Simplify Your Farming Operations</h2>
    <p>
        Our platform makes it easy to find or list agricultural machinery.
        We handle the logistics so you can focus on the harvest.
    </p>

    <div class="features">
        <div class="feature">
            <h4>Browse</h4>
            <p>Search through tractors, harvesters, and irrigation tools near you.</p>
        </div>
        <div class="feature">
            <h4>Book</h4>
            <p>Secure rentals with real-time availability and easy booking.</p>
        </div>
        <div class="feature">
            <h4>Farm</h4>
            <p>Get productive with the right equipment delivered to your field.</p>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="cta">
    <h2>Ready to scale your farm with the best equipment?</h2>
    <p>Join thousands of farmers already sharing equipment.</p>
    <a class="btn-dark" href="#">Create an Account</a>
    <a class="btn-light" href="#">Contact Sales</a>
</div>

<!-- FOOTER -->
<div class="footer">
    <div>
        <h4>🌱 AgroShare</h4>
        <p>Connecting farmers with the machinery they need.</p>
    </div>
    <div>
        <h4>Platform</h4>
        <a href="#">Browse Equipment</a>
        <a href="#">List Machinery</a>
        <a href="#">Pricing</a>
    </div>
    <div>
        <h4>Company</h4>
        <a href="#">About Us</a>
        <a href="#">Blog</a>
        <a href="#">Careers</a>
    </div>
    <div>
        <h4>Legal</h4>
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Cookies</a>
    </div>
</div>

<div class="copyright">
    © 2024 AgroShare. All rights reserved.
</div>

</body>
</html>
