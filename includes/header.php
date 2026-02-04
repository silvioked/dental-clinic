<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a href="<?= APP_URL ?>/index.php" class="logo"><?= htmlspecialchars(APP_NAME) ?></a>
        <nav>
            <?php if ($user): ?>
                <span class="user-name"><?= htmlspecialchars($user['full_name']) ?> (<?= $user['role'] === 'admin' ? 'Admin' : 'Patient' ?>)</span>
                <?php if ($user['role'] === 'user'): ?>
                    <a href="<?= APP_URL ?>/user/dashboard.php" class="<?= strpos($currentPage, 'dashboard') !== false ? 'active' : '' ?>">Dashboard</a>
                    <a href="<?= APP_URL ?>/user/book.php" class="<?= strpos($currentPage, 'book') !== false ? 'active' : '' ?>">Book</a>
                    <a href="<?= APP_URL ?>/user/appointments.php" class="<?= strpos($currentPage, 'appointments') !== false ? 'active' : '' ?>">My Appointments</a>
                <?php endif; ?>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="<?= APP_URL ?>/admin/dashboard.php" class="<?= strpos($currentPage, 'dashboard') !== false ? 'active' : '' ?>">Dashboard</a>
                    <a href="<?= APP_URL ?>/admin/appointments.php" class="<?= strpos($currentPage, 'appointments') !== false ? 'active' : '' ?>">Appointments</a>
                    <a href="<?= APP_URL ?>/admin/dentists.php" class="<?= strpos($currentPage, 'dentists') !== false ? 'active' : '' ?>">Dentists</a>
                    <a href="<?= APP_URL ?>/admin/services.php" class="<?= strpos($currentPage, 'services') !== false ? 'active' : '' ?>">Services</a>
                    <a href="<?= APP_URL ?>/admin/schedule.php" class="<?= strpos($currentPage, 'schedule') !== false ? 'active' : '' ?>">Hours</a>
                    <a href="<?= APP_URL ?>/admin/users.php" class="<?= strpos($currentPage, 'users') !== false ? 'active' : '' ?>">Users</a>
                <?php endif; ?>
                <a href="<?= APP_URL ?>/auth/logout.php">Logout</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-content">
