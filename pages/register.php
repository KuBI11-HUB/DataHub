<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
require '../Config/db.php';

$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first    = trim($_POST['first-name']);
    $last     = trim($_POST['last-name']);
    $email    = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm-password'];

    if (empty($first) || empty($last) || empty($email) || empty($username) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email or username is already taken.";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $ins = $conn->prepare("INSERT INTO users (first_name, last_name, email, username, password) VALUES (?,?,?,?,?)");
            $ins->bind_param("sssss", $first, $last, $email, $username, $hashed);
            $ins->execute() ? $success = "Account created! You can now sign in." : $error = "Something went wrong. Try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — DataHub</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
    <link rel="icon" type="image/x-icon" href="Assets/Images/favicon.ico">
</head>
<body>
<main class="auth-page">

    <!-- Visual side -->
    <section class="auth-visual">
        <div class="auth-visual-content">
            <img src="../Assets/Images/undraw_sign-here_lxua.svg" alt="Sign Up Illustration" class="auth-visual-image">
            <h2>Start exploring live API data</h2>
            <p>Create your account and get instant access to products, users, carts, and posts from DummyJSON.</p>
        </div>
    </section>

    <!-- Form side -->
    <section class="auth-form-wrap">
        <div class="auth-form-inner">
            <div class="auth-brand">Data<span>Hub</span></div>
            <h1 class="auth-title">Create account</h1>
            <p class="auth-sub">Fill in your details to get started</p>

            <?php if ($error): ?>
                <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
                <a href="login.php" class="btn btn-primary btn-block" style="margin-top:0.5rem;">Go to Sign In →</a>
            <?php else: ?>

            <form method="POST" autocomplete="off">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first-name" placeholder="Juan" value="<?= htmlspecialchars($_POST['first-name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last-name" placeholder="dela Cruz" value="<?= htmlspecialchars($_POST['last-name'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="juan@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="juandc" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Min. 6 chars" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm-password" placeholder="Repeat" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block" style="margin-top:0.25rem;">Sign Up</button>
            </form>

            <?php endif; ?>

            <p class="auth-footer">Already have an account? <a href="login.php">Sign In</a></p>
        </div>
    </section>

</main>
</body>
</html>
