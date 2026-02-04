<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';
$success = '';

if (isLoggedIn()) {
    $user = currentUser();
    if ($user['role'] === 'admin') {
        header('Location: ' . APP_URL . '/admin/dashboard.php');
    } else {
        header('Location: ' . APP_URL . '/user/dashboard.php');
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT id, email, password_hash, full_name, role FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'full_name' => $user['full_name'],
                'role' => $user['role'],
            ];
            if ($user['role'] === 'admin') {
                header('Location: ' . APP_URL . '/admin/dashboard.php');
            } else {
                header('Location: ' . APP_URL . '/user/dashboard.php');
            }
            exit;
        }
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login - ' . APP_NAME;
$showLogin = !isset($_GET['register']);
$regError = $_SESSION['register_error'] ?? '';
$regPost = $_SESSION['register_post'] ?? [];
if ($regError) { unset($_SESSION['register_error'], $_SESSION['register_post']); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body class="auth-page">
<header class="site-header">
    <div class="container">
        <a href="<?= APP_URL ?>/index.php" class="logo"><?= htmlspecialchars(APP_NAME) ?></a>
    </div>
</header>
<main class="main-content auth-content">
    <div class="auth-box">
        <h1><?= $showLogin ? 'Log in' : 'Create account' ?></h1>
        <?php if ($error || $regError): ?><p class="message error"><?= htmlspecialchars($error ?: $regError) ?></p><?php endif; ?>
        <?php if ($success): ?><p class="message success"><?= htmlspecialchars($success) ?></p><?php endif; ?>

        <?php if ($showLogin): ?>
            <form method="post" action="">
                <input type="hidden" name="action" value="login">
                <label>Email <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
                <label>Password <input type="password" name="password" required></label>
                <button type="submit">Log in</button>
            </form>
            <p class="auth-switch">Don't have an account? <a href="?register=1">Register</a></p>
        <?php else: ?>
            <form method="post" action="auth/register.php">
                <input type="hidden" name="action" value="register">
                <label>Full name <input type="text" name="full_name" required value="<?= htmlspecialchars($regPost['full_name'] ?? '') ?>"></label>
                <label>Email <input type="email" name="email" required value="<?= htmlspecialchars($regPost['email'] ?? '') ?>"></label>
                <label>Password <input type="password" name="password" required minlength="6"></label>
                <label>Phone (optional) <input type="tel" name="phone" value="<?= htmlspecialchars($regPost['phone'] ?? '') ?>"></label>
                <button type="submit">Register</button>
            </form>
            <p class="auth-switch">Already have an account? <a href="?">Log in</a></p>
        <?php endif; ?>
    </div>
</main>
<footer class="site-footer"><div class="container"><p>&copy; <?= date('Y') ?> <?= htmlspecialchars(APP_NAME) ?></p></div></footer>
</body>
</html>
