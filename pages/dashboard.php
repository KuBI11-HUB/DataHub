<?php
session_start();

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$products_response = @file_get_contents("https://dummyjson.com/products?limit=5");
$products = $products_response ? json_decode($products_response, true)['products'] : [];

$users_response = @file_get_contents("https://dummyjson.com/users?limit=4");
$users = $users_response ? json_decode($users_response, true)['users'] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — DataHub</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="../Assets/Images/favicon.ico">
</head>
<body>

<nav class="dash-navbar">
    <div class="dash-nav-left">
        <div class="dash-logo">Data<span>Hub</span></div>
        <ul class="dash-nav-links">
            <li><a href="dashboard.php" class="active"><i class="fa-solid fa-house icon-blue"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fa-solid fa-bag-shopping icon-blue"></i> Products</a></li>
            <li><a href="users.php"><i class="fa-solid fa-users icon-blue"></i> Users</a></li>
            <li><a href="posts.php"><i class="fa-solid fa-newspaper icon-blue"></i> Posts</a></li>
        </ul>
    </div>
    <div class="dash-nav-right">
        <div class="user-pill"><div class="user-dot"></div><?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?></div>
        <a href="logout.php" class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket icon-red"></i> Sign Out</a>
    </div>
</nav>

<div class="page-wrap">

    <div class="welcome-banner">
        <div>
            <h2>Good day, <?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?>! 👋</h2>
            <p>Signed in as <strong>@<?= htmlspecialchars($_SESSION['username'] ?? 'guest') ?></strong> — live API data is ready below.</p>
        </div>
        <span class="session-badge">● Session Active</span>
    </div>

    <div class="stat-grid">
        <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-bag-shopping" style="color:#2563EB"></i></div><div class="stat-label">Products</div><div class="stat-value">30</div><div class="stat-sub">From DummyJSON API</div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-users" style="color:#16A34A"></i></div><div class="stat-label">Users</div><div class="stat-value">20</div><div class="stat-sub">With cart data</div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-cart-shopping" style="color:#D97706"></i></div><div class="stat-label">Carts</div><div class="stat-value">Live</div><div class="stat-sub">Per user cart system</div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-newspaper" style="color:#9333EA"></i></div><div class="stat-label">Posts</div><div class="stat-value">20</div><div class="stat-sub">With tags & reactions</div></div>
    </div>

    <p class="fetched"><i class="fa-regular fa-clock"></i> Last fetched: <?= date('M d, Y h:i A') ?></p>

    <div class="dash-grid">

        <div class="dash-column">

            <div class="panel">
                <div class="panel-head">
                    <h3><i class="fa-solid fa-bag-shopping" style="color:#2563EB"></i> Latest Products</h3>
                    <a href="products.php">View all →</a>
                </div>
                <table class="mini-table">
                    <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th></tr></thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <td><div class="prod-cell"><img class="prod-thumb" src="<?= htmlspecialchars($p['thumbnail']) ?>" alt=""><span class="prod-title"><?= htmlspecialchars($p['title']) ?></span></div></td>
                            <td><span class="badge badge-blue"><?= htmlspecialchars($p['category']) ?></span></td>
                            <td class="prod-price">$<?= number_format($p['price'], 2) ?></td>
                            <td><span class="badge <?= $p['stock'] > 10 ? 'badge-green' : 'badge-red' ?>"><?= $p['stock'] > 10 ? 'In Stock' : 'Low' ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3><i class="fa-solid fa-circle-check" style="color:#22C55E"></i> API Endpoint Status</h3>
                    <span class="status-all-live">● All Live</span>
                </div>
                <?php foreach ([
                    ['dummyjson.com/products', 'Products with images, price & stock', '30 items'],
                    ['dummyjson.com/users',    'User profiles with avatars & email',  '20 users'],
                    ['dummyjson.com/carts',    'Shopping carts matched by userId',    'Live'],
                    ['dummyjson.com/posts',    'Posts with tags & reactions',         '20 posts'],
                ] as [$url, $desc, $count]): ?>
                <div class="api-row">
                    <div class="api-row-left">
                        <div class="live-dot"></div>
                        <div><div class="api-url"><?= $url ?></div><div class="api-meta"><?= $desc ?></div></div>
                    </div>
                    <span class="api-count"><?= $count ?></span>
                </div>
                <?php endforeach; ?>
            </div>

        </div>

        <div class="dash-column">

            <div class="panel">
                <div class="panel-head">
                    <h3><i class="fa-solid fa-users" style="color:#16A34A"></i> Recent Users</h3>
                    <a href="users.php">View all →</a>
                </div>
                <?php foreach ($users as $u): ?>
                <div class="user-row">
                    <img class="u-img" src="<?= htmlspecialchars($u['image']) ?>" alt="">
                    <div class="user-row-info">
                        <div class="user-row-name"><?= htmlspecialchars($u['firstName'].' '.$u['lastName']) ?></div>
                        <div class="user-row-email"><?= htmlspecialchars($u['email']) ?></div>
                    </div>
                    <span class="badge badge-blue"><?= $u['age'] ?>y</span>
                </div>
                <?php endforeach; ?>
                <div class="panel-footer"><a href="users.php">See all 20 users →</a></div>
            </div>

    <div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-layer-group" style="color:#2563EB"></i> Tech Stack</h3>
    </div>
    <?php foreach ([
        ['#EFF6FF','fa-brands fa-php',    '#2563EB','PHP 8',        'Backend & sessions', 'Backend','badge-blue'],
        ['#DCFCE7','fa-solid fa-database','#16A34A','MySQL',        'User auth database', 'DB',     'badge-green'],
        ['#FFF7ED','fa-solid fa-globe',   '#D97706','DummyJSON API','External REST API',  'API',    ''],
        ['#FAF5FF','fa-brands fa-js',     '#9333EA','JavaScript',   'Search & modal',     'JS',     ''], // Keep this empty string at the end!
    ] as [$bg, $icon, $color, $name, $desc, $tag, $badge]): ?>
    <div class="api-row">
        <div class="api-row-left">
            <div class="tech-icon" style="background:<?= $bg ?>"><i class="<?= $icon ?>" style="color:<?= $color ?>"></i></div>
            <div><div class="tech-name"><?= $name ?></div><div class="api-meta"><?= $desc ?></div></div>
        </div>
        <span class="badge <?= $badge ?>" <?= !$badge ? "style='background:$bg;color:$color'" : '' ?>><?= $tag ?></span>
    </div>
    <?php endforeach; ?>
</div>

        </div>

    </div>
</div>

<footer class="footer">
    DataHub &nbsp;|&nbsp; &copy; <?= date('Y') ?> ITP07 Final Project &nbsp;|&nbsp; Powered by <span>DummyJSON API</span>
</footer>

</body>
</html>