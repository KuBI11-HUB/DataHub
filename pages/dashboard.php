<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$products = json_decode(file_get_contents("https://dummyjson.com/products?limit=5"), true)['products'] ?? [];
$users    = json_decode(file_get_contents("https://dummyjson.com/users?limit=4"),    true)['users']    ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — DataHub</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .stat-card:nth-child(1){border-top:3px solid #2563EB}
        .stat-card:nth-child(2){border-top:3px solid #16A34A}
        .stat-card:nth-child(3){border-top:3px solid #D97706}
        .stat-card:nth-child(4){border-top:3px solid #9333EA}
        .dash-grid{display:grid;grid-template-columns:1fr 300px;gap:1.25rem}
        .panel{background:#fff;border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow)}
        .panel-head{display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid var(--border)}
        .panel-head h3{font-size:.9rem;font-weight:600;display:flex;align-items:center;gap:.5rem}
        .panel-head a,.panel-footer a{font-size:.78rem;font-weight:600;color:var(--blue);text-decoration:none}
        .panel-footer{padding:.75rem 1.25rem;border-top:1px solid var(--border);background:var(--bg)}
        .mini-table{width:100%;border-collapse:collapse}
        .mini-table th{padding:.6rem 1.25rem;text-align:left;font-size:.7rem;font-weight:600;color:var(--text2);text-transform:uppercase;background:var(--bg);border-bottom:1px solid var(--border)}
        .mini-table td{padding:.8rem 1.25rem;font-size:.845rem;border-bottom:1px solid var(--border);vertical-align:middle}
        .mini-table tr:last-child td{border-bottom:none}
        .mini-table tbody tr:hover td{background:var(--bg)}
        .prod-cell{display:flex;align-items:center;gap:.65rem}
        .prod-thumb{width:34px;height:34px;border-radius:8px;object-fit:contain;background:var(--bg);border:1px solid var(--border);padding:2px}
        .api-row{display:flex;align-items:center;justify-content:space-between;padding:.8rem 1.25rem;border-bottom:1px solid var(--border)}
        .api-row:last-child{border-bottom:none}
        .api-row-left{display:flex;align-items:center;gap:.65rem}
        .live-dot{width:7px;height:7px;border-radius:50%;background:#22C55E;box-shadow:0 0 0 3px rgba(34,197,94,.2)}
        .api-url{font-family:monospace;font-size:.75rem;color:var(--blue);font-weight:600}
        .api-meta{font-size:.7rem;color:var(--text3)}
        .api-count{font-size:.72rem;font-weight:600;color:var(--text2);background:var(--bg);border:1px solid var(--border);padding:.18rem .55rem;border-radius:50px}
        .user-row{display:flex;align-items:center;gap:.75rem;padding:.75rem 1.25rem;border-bottom:1px solid var(--border)}
        .user-row:hover{background:var(--bg)}
        .u-img{width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid var(--border)}
        .fetched{font-size:.72rem;color:var(--text3);margin:.5rem 0 1.5rem;display:flex;align-items:center;gap:.4rem}
        @media(max-width:900px){.dash-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>

<nav class="dash-navbar">
    <div class="dash-nav-left">
        <div class="dash-logo">Data<span>Hub</span></div>
        <ul class="dash-nav-links">
            <li><a href="dashboard.php" class="active"><i class="fa-solid fa-house" style="color:#2563eb"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fa-solid fa-bag-shopping" style="color:#2563eb"></i> Products</a></li>
            <li><a href="users.php"><i class="fa-solid fa-users" style="color:#2563eb"></i> Users</a></li>
            <li><a href="posts.php"><i class="fa-solid fa-newspaper" style="color:#2563eb"></i> Posts</a></li>
        </ul>
    </div>
    <div class="dash-nav-right">
        <div class="user-pill"><div class="user-dot"></div><?= htmlspecialchars($_SESSION['full_name']) ?></div>
        <a href="logout.php" class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket" style="color:#eb2550"></i> Sign Out</a>
    </div>
</nav>

<div class="page-wrap">

    <div class="welcome-banner">
        <div>
            <h2>Good day, <?= htmlspecialchars($_SESSION['full_name']) ?>! 👋</h2>
            <p>Signed in as <strong>@<?= htmlspecialchars($_SESSION['username']) ?></strong> — live API data is ready below.</p>
        </div>
        <span style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.25);padding:.3rem .85rem;border-radius:50px;font-size:.78rem;font-weight:600">● Session Active</span>
    </div>

    <div class="stat-grid">
        <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-bag-shopping" style="color:#2563EB"></i></div><div class="stat-label">Products</div><div class="stat-value">30</div><div class="stat-sub">From DummyJSON API</div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-users" style="color:#16A34A"></i></div><div class="stat-label">Users</div><div class="stat-value">20</div><div class="stat-sub">With cart data</div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-cart-shopping" style="color:#D97706"></i></div><div class="stat-label">Carts</div><div class="stat-value">Live</div><div class="stat-sub">Per user cart system</div></div>
        <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-newspaper" style="color:#9333EA"></i></div><div class="stat-label">Posts</div><div class="stat-value">20</div><div class="stat-sub">With tags & reactions</div></div>
    </div>

    <p class="fetched"><i class="fa-regular fa-clock"></i> Last fetched: <?= date('M d, Y h:i A') ?></p>

    <div class="dash-grid">

        <div style="display:flex;flex-direction:column;gap:1.25rem">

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
                            <td><div class="prod-cell"><img class="prod-thumb" src="<?= htmlspecialchars($p['thumbnail']) ?>" alt=""><span style="font-weight:500;font-size:.82rem"><?= htmlspecialchars($p['title']) ?></span></div></td>
                            <td><span class="badge badge-blue"><?= htmlspecialchars($p['category']) ?></span></td>
                            <td style="font-weight:700;color:#2563EB">$<?= number_format($p['price'], 2) ?></td>
                            <td><span class="badge <?= $p['stock'] > 10 ? 'badge-green' : 'badge-red' ?>"><?= $p['stock'] > 10 ? 'In Stock' : 'Low' ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3><i class="fa-solid fa-circle-check" style="color:#22C55E"></i> API Endpoint Status</h3>
                    <span style="font-size:.72rem;color:#22C55E;font-weight:600">● All Live</span>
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

        <div style="display:flex;flex-direction:column;gap:1.25rem">

            <div class="panel">
                <div class="panel-head">
                    <h3><i class="fa-solid fa-users" style="color:#16A34A"></i> Recent Users</h3>
                    <a href="users.php">View all →</a>
                </div>
                <?php foreach ($users as $u): ?>
                <div class="user-row">
                    <img class="u-img" src="<?= htmlspecialchars($u['image']) ?>" alt="">
                    <div style="flex:1;min-width:0">
                        <div style="font-size:.845rem;font-weight:600"><?= htmlspecialchars($u['firstName'].' '.$u['lastName']) ?></div>
                        <div style="font-size:.72rem;color:var(--text3)"><?= htmlspecialchars($u['email']) ?></div>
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
                    ['#FAF5FF','fa-brands fa-js',     '#9333EA','JavaScript',   'Search & modal',     'JS',     ''],
                ] as [$bg, $icon, $color, $name, $desc, $tag, $badge]): ?>
                <div class="api-row">
                    <div class="api-row-left">
                        <div style="width:28px;height:28px;background:<?= $bg ?>;border-radius:6px;display:flex;align-items:center;justify-content:center"><i class="<?= $icon ?>" style="color:<?= $color ?>"></i></div>
                        <div><div style="font-size:.82rem;font-weight:600"><?= $name ?></div><div class="api-meta"><?= $desc ?></div></div>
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