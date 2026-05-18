<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
require '../Config/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['username']);
    $password   = $_POST['password'];

    if (empty($identifier) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, first_name, last_name, username, password FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Incorrect password. Please try again.";
            }
        } else {
            $error = " No account found with that username or email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — DataHub</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/x-icon" href="Assets/Images/favicon.ico">
</head>
<body>
<main class="auth-page">


    <section class="auth-form-wrap" style="border-left:none; border-right:1px solid var(--border);">
        <div class="auth-form-inner">
            <div class="auth-brand">Data<span>Hub</span></div>
            <h1 class="auth-title">Welcome back!</h1>
            <p class="auth-sub">Sign in to access your dashboard</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation" style="color: rgb(235, 37, 37);"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username or Email</label>
                    <input type="text" name="username" placeholder="Enter username or email" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Your password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block" style="margin-top:0.25rem;">Log In</button>
            </form>

            <p class="auth-footer">Don't have an account? <a href="register.php">Sign Up</a></p>
            <p class="auth-footer" style="margin-top:0.5rem;"><a href="../index.php" style="color:var(--text3);">← Back to Home</a></p>
        </div>
    </section>

    <section class="auth-visual">
        <div class="auth-visual-content">
            <img src="../Assets/Images/undraw_access-account_aydp.svg" alt="Sign In Illustration" class="auth-visual-image">
            <h2>Your API dashboard awaits</h2>
            <p>Sign in to explore live data from DummyJSON — products, users, carts, and posts all in one place.</p>
        </div>
    </section>

</main>
</body>
</html>
