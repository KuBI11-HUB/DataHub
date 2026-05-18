<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$users = json_decode(file_get_contents("https://dummyjson.com/users?limit=20"), true)['users'] ?? [];
$carts = json_decode(file_get_contents("https://dummyjson.com/carts"), true)['carts'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users — DataHub</title>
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
            <li><a href="products.php"><i class="fa-solid fa-bag-shopping" style="color: #2563eb;"></i> Products</a></li>
            <li><a href="users.php" class="active"><i class="fa-solid fa-users" style="color: #2563eb;"></i> Users</a></li>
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
    <div class="page-header">
        <h1><i class="fa-solid fa-users" style="color: #2563eb;"></i> Users</h1>
        <p>Showing <?= count($users) ?> users — click View Cart to see purchases</p>
    </div>

    <div class="table-wrap">
        <div class="table-head">
            <div>
                <h3>User Directory</h3>
                <p>From DummyJSON users API</p>
            </div>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Age</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td style="color:var(--text3);font-size:0.78rem;"><?= $i + 1 ?></td>
                    <td>
                        <div class="user-info">
                            <img class="avatar" src="<?= htmlspecialchars($u['image']) ?>" alt="">
                            <div>
                                <div class="name"><?= htmlspecialchars($u['firstName'] . ' ' . $u['lastName']) ?></div>
                                <div class="handle">@<?= htmlspecialchars($u['username']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--text2);font-size:0.82rem;"><?= htmlspecialchars($u['email']) ?></td>
                    <td style="font-size:0.82rem;"><?= htmlspecialchars($u['phone']) ?></td>
                    <td><span class="badge badge-blue"><?= $u['age'] ?></span></td>
                    <td>
                        <button class="btn btn-secondary" style="padding:0.35rem 0.75rem;font-size:0.78rem;"
                            onclick='openCart(<?= $u["id"] ?>, "<?= htmlspecialchars($u["firstName"]." ".$u["lastName"], ENT_QUOTES) ?>", "<?= htmlspecialchars($u["image"], ENT_QUOTES) ?>", "@<?= htmlspecialchars($u["username"], ENT_QUOTES) ?>")'>
                            <i class="fa-solid fa-cart-arrow-down" style="color: #2563eb;"></i> View Cart
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<footer class="footer">
    DataHub &nbsp;|&nbsp; &copy; <?= date('Y') ?> ITP07 Final Project &nbsp;|&nbsp; Powered by <span>DummyJSON API</span>
</footer>

<!-- CART MODAL -->
<div class="modal-overlay" id="cartModal">
    <div class="modal">
        <button class="modal-close" onclick="closeCart()">✕</button>
        <div class="modal-header">
            <img id="mAvatar" class="avatar" style="width:46px;height:46px;" src="" alt="">
            <div>
                <h3 id="mName"></h3>
                <p id="mHandle"></p>
            </div>
        </div>
        <div id="mBody"></div>
    </div>
</div>

<script>
const allCarts = <?= json_encode($carts) ?>;

function openCart(userId, name, avatar, handle) {
    document.getElementById('mName').textContent   = name;
    document.getElementById('mHandle').textContent = handle;
    document.getElementById('mAvatar').src         = avatar;

    const userCarts = allCarts.filter(c => c.userId === userId);
    const body = document.getElementById('mBody');

    if (!userCarts.length) {
        body.innerHTML = '<p style="text-align:center;color:var(--text3);padding:2rem;">No carts found for this user.</p>';
    } else {
        body.innerHTML = userCarts.map(cart => `
            <div style="margin-bottom:1.25rem;">
                <p style="font-size:0.78rem;font-weight:700;color:var(--text2);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.75rem;">Cart #${cart.id}</p>
                <div class="cart-stats">
                    <div class="cart-stat"><div class="val">${cart.totalProducts}</div><div class="lbl">Products</div></div>
                    <div class="cart-stat"><div class="val">${cart.totalQuantity}</div><div class="lbl">Items</div></div>
                    <div class="cart-stat"><div class="val">$${cart.total.toFixed(2)}</div><div class="lbl">Total</div></div>
                </div>
                <div>
                    ${cart.products.map(p => `
                        <div class="cart-item">
                            <span class="cart-item-name">${p.title}</span>
                            <span class="cart-item-qty">×${p.quantity}</span>
                            <span class="cart-item-price">$${p.total.toFixed(2)}</span>
                        </div>
                    `).join('')}
                </div>
            </div>
        `).join('');
    }

    document.getElementById('cartModal').classList.add('active');
}

function closeCart() {
    document.getElementById('cartModal').classList.remove('active');
}

document.getElementById('cartModal').addEventListener('click', function(e) {
    if (e.target === this) closeCart();
});
</script>

</body>
</html>
