<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . APP_URL . '/user/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');

    if (!$full_name || !$email || !$password) {
        $error = 'Please fill in name, email, and password.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (email, password_hash, full_name, phone, role) VALUES (?, ?, ?, ?, 'user')")
                ->execute([$email, $hash, $full_name, $phone ?: null]);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['user'] = [
                'id' => (int) $pdo->lastInsertId(),
                'email' => $email,
                'full_name' => $full_name,
                'role' => 'user',
            ];
            header('Location: ' . APP_URL . '/user/dashboard.php');
            exit;
        }
    }
}

if ($error) {
    $_SESSION['register_error'] = $error;
    $_SESSION['register_post'] = $_POST;
    header('Location: ' . APP_URL . '/index.php?register=1');
    exit;
}
