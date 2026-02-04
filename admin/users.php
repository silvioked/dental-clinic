<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'Manage users - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$users = $pdo->query("SELECT id, email, full_name, phone, role, created_at FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container page-container">
    <h1>Manage users</h1>

    <table class="data-table card">
        <thead>
            <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['full_name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['phone'] ?? '') ?></td>
                    <td><span class="role role-<?= $u['role'] ?>"><?= $u['role'] === 'admin' ? 'Admin' : 'Patient' ?></span></td>
                    <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
