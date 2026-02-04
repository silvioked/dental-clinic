<?php
/**
 * Auth helpers: require login, require role, get current user
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function currentUser(): ?array {
    if (!isLoggedIn()) return null;
    return $_SESSION['user'] ?? null;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . APP_URL . '/index.php?login=1');
        exit;
    }
}

function requireAdmin(): void {
    requireLogin();
    $user = currentUser();
    if (!$user || $user['role'] !== 'admin') {
        header('Location: ' . APP_URL . '/index.php');
        exit;
    }
}

function requireUser(): void {
    requireLogin();
    $user = currentUser();
    if (!$user || $user['role'] !== 'user') {
        header('Location: ' . APP_URL . '/index.php');
        exit;
    }
}
