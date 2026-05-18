<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$response = file_get_contents("https://dummyjson.com/products?limit=30");
$products = json_decode($response, true)['products'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — DataHub</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/x-icon" href="../Assets/Images/favicon.ico">
</head>
<body>

<nav class="dash-navbar">
    <div class="dash-nav-left">
        <div class="dash-logo">Data<span>Hub</span></div>
        <ul class="dash-nav-links">
            <li><a href="dashboard.php"><i class="fa-solid fa-house" style="color: #2563eb;"></i> Dashboard</a></li>
            <li><a href="products.php" class="active"><i class="fa-solid fa-bag-shopping" style="color: #2563eb;"></i> Products</a></li>
            <li><a href="users.php"><i class="fa-solid fa-users" style="color: #2563eb;"></i> Users</a></li>
            <li><a href="posts.php"><i class="fa-solid fa-newspaper" style="color: #2563eb;"></i> Posts</a></li>
        </ul>
    </div>
    <div class="dash-nav-right">
        <div class="user-pill">
            <div class="user-dot"></div>
            <?= htmlspecialchars($_SESSION['full_name']) ?>
        </div>
        <a href="logout.php" class="logout-btn">Sign Out</a>
    </div>
</nav>

<div class="page-wrap">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.75rem;">
        <div class="page-header" style="margin-bottom:0;">
            <h1><i class="fa-solid fa-bag-shopping" style="color: #2563eb;"></i> Products</h1>
            <p>Showing <?= count($products) ?> products from DummyJSON API</p>
        </div>
        <div class="search-bar">
            <span class="search-icon"><i class="fa-solid fa-magnifying-glass" style="color: #2563eb;"></i></span>
            <input type="text" id="searchInput" placeholder="Search by name or category...">
        </div>
    </div>

    <div class="product-grid" id="productGrid">
        <?php foreach ($products as $p): ?>
        <div class="product-card" data-title="<?= strtolower(htmlspecialchars($p['title'])) ?>" data-cat="<?= strtolower(htmlspecialchars($p['category'])) ?>">
            <img class="product-img" src="<?= htmlspecialchars($p['thumbnail']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy">
            <div class="product-body">
                <div class="product-title"><?= htmlspecialchars($p['title']) ?></div>
                <div style="margin:0.4rem 0;">
                    <span class="badge badge-blue"><?= htmlspecialchars($p['category']) ?></span>
                </div>
                <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                <div class="product-footer">
                    <span style="font-size:0.75rem;color:var(--text3);">Stock: <?= $p['stock'] ?></span>
                    <span class="badge <?= $p['stock'] > 10 ? 'badge-green' : 'badge-red' ?>">
                        <?= $p['stock'] > 10 ? 'In Stock' : 'Low Stock' ?>
                    </span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <p id="noResults" style="display:none;text-align:center;padding:3rem;color:var(--text3);">No products found.</p>
</div>

<footer class="footer">
    DataHub &nbsp;|&nbsp; &copy; <?= date('Y') ?> ITP07 Final Project &nbsp;|&nbsp; Powered by <span>DummyJSON API</span>
</footer>

<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    const cards = document.querySelectorAll('.product-card');
    let visible = 0;
    cards.forEach(c => {
        const match = c.dataset.title.includes(q) || c.dataset.cat.includes(q);
        c.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
});
</script>

</body>
</html>
