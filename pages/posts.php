<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$posts = json_decode(file_get_contents("https://dummyjson.com/posts?limit=20"), true)['posts'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts — DataHub</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/x-icon" href="Assets/Images/favicon.ico">
    <link rel="icon" type="image/x-icon" href="../Assets/Images/favicon.ico">
</head>
<body>

<nav class="dash-navbar">
    <div class="dash-nav-left">
        <div class="dash-logo">Data<span>Hub</span></div>
        <ul class="dash-nav-links">
            <li><a href="dashboard.php"><i class="fa-solid fa-house" style="color: #2563eb;"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fa-solid fa-bag-shopping" style="color: #2563eb;"></i> Products</a></li>
            <li><a href="users.php"><i class="fa-solid fa-users" style="color: #2563eb;"></i> Users</a></li>
            <li><a href="posts.php" class="active"><i class="fa-solid fa-newspaper" style="color: #2563eb;"></i> Posts</a></li>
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
        <h1><i class="fa-solid fa-newspaper" style="color: #2563eb;"></i> Posts</h1>
        <p>Showing <?= count($posts) ?> posts from DummyJSON API</p>
    </div>

    <div class="post-grid">
        <?php foreach ($posts as $post): ?>
        <div class="post-card">
            <div class="post-title"><?= htmlspecialchars($post['title']) ?></div>
            <div class="post-body"><?= htmlspecialchars($post['body']) ?></div>
            <?php if (!empty($post['tags'])): ?>
            <div class="post-tags">
                <?php foreach ($post['tags'] as $tag): ?>
                    <span class="post-tag">#<?= htmlspecialchars($tag) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <div class="post-footer">
                <span class="badge badge-gray">Post #<?= $post['id'] ?></span>
                <span><i class="fa-regular fa-thumbs-up" style="color: #2563eb;"></i> <?= $post['reactions']['likes'] ?? 0 ?> &nbsp; <i class="fa-regular fa-thumbs-down" style="color: #2563eb;"></i> <?= $post['reactions']['dislikes'] ?? 0 ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<footer class="footer">
    DataHub &nbsp;|&nbsp; &copy; <?= date('Y') ?> ITP07 Final Project &nbsp;|&nbsp; Powered by <span>DummyJSON API</span>
</footer>

</body>
</html>
