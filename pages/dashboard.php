<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — DataHub</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<nav class="dash-navbar">
    <div class="dash-nav-left">
        <div class="dash-logo">Data<span>Hub</span></div>
        <ul class="dash-nav-links">
            <li><a href="dashboard.php" class="active"><i class="fa-solid fa-house" style="color: #2563eb;"></i>Dashboard</a></li>
            <li><a href="products.php"><i class="fa-solid fa-bag-shopping" style="color: #2563eb;"></i>Products</a></li>
            <li><a href="users.php"><i class="fa-solid fa-users" style="color: #2563eb;"></i> Users</a></li>
            <li><a href="posts.php"><i class="fa-solid fa-align-right" style="color: #2563eb;"></i>  Posts</a></li>
        </ul>
    </div>
    <div class="dash-nav-right">
        <div class="user-pill">
            <div class="user-dot"></div>
            <?= htmlspecialchars($_SESSION['full_name']) ?>
        </div>
        <a href="logout.php" class="logout-btn"> <i class="fa-solid fa-arrow-right-from-bracket" style="color: #eb2550;"></i> Sign Out</a>
    </div>
</nav>

<div class="page-wrap">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div>
            <h2>Good day, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h2>
            <p>You're signed in as @<?= htmlspecialchars($_SESSION['username']) ?> — explore live API data below.</p>
        </div>
        <span class="badge badge-green" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25);">● Session Active</span>
    </div>

    <!-- Stats -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-bag-shopping" style="color: #2563eb;"></i></div>
            <div class="stat-label">Products</div>
            <div class="stat-value">30</div>
            <div class="stat-sub">From DummyJSON API</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-users" style="color: #2563eb;"></i></div>
            <div class="stat-label">Users</div>
            <div class="stat-value">20</div>
            <div class="stat-sub">With cart data</div>  
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-cart-arrow-down" style="color: #2563eb;"></i></div>
            <div class="stat-label">Carts</div>
            <div class="stat-value">Live</div>
            <div class="stat-sub">Per user cart system</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-align-right" style="color: #2563eb;"></i></div>
            <div class="stat-label">Posts</div>
            <div class="stat-value">20</div>
            <div class="stat-sub">With tags & reactions</div>
        </div>
    </div>

    <!-- Nav cards -->
    <div class="page-header">
        <h1>Quick Access</h1>
        <p>Navigate to any section</p>
    </div>

    <div class="nav-card-grid">
        <a href="products.php" class="nav-card">
            <div class="icon"><i class="fa-solid fa-bag-shopping" style="color: #2563eb;"></i></div>
            <h3>Products</h3>
            <p>Browse 30 products with images, categories, prices, and stock status.</p>
        </a>
        <a href="users.php" class="nav-card">
            <div class="icon"><i class="fa-solid fa-users" style="color: #2563eb;"></i></div>
            <h3>Users & Carts</h3>  
            <p>View user profiles and click to inspect their individual cart contents.</p>
        </a>

        <a href="posts.php" class="nav-card">
            <div class="icon"><i class="fa-solid fa-align-right" style="color: #2563eb;"></i></div>
            <h3>Posts</h3>
            <p>Read posts with hashtag tags, body text, and like/dislike reactions.</p>
        </a>
        <a href="logout.php" class="nav-card" style="border-color:#FECACA;">
            <div class="icon"><i class="fa-solid fa-arrow-right-from-bracket" style="color: #2563eb;"></i></div>
            <h3>Sign Out</h3>
            <p>End your current session and return to the login page securely.</p>
        </a>
    </div>

</div>

<footer class="footer">
    DataHub &nbsp;|&nbsp; &copy; <?= date('Y') ?> ITP07 Final Project &nbsp;|&nbsp; Powered by <span>DummyJSON API</span>
</footer>

</body>
</html>
