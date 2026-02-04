<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'Manage dentists - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $specialization = trim($_POST['specialization'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        if ($name) {
            $pdo->prepare("INSERT INTO dentists (name, specialization, bio) VALUES (?, ?, ?)")->execute([$name, $specialization ?: null, $bio ?: null]);
            $message = 'Dentist added.';
        }
    } elseif ($action === 'edit' && $id) {
        $name = trim($_POST['name'] ?? '');
        $specialization = trim($_POST['specialization'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        if ($name) {
            $pdo->prepare("UPDATE dentists SET name = ?, specialization = ?, bio = ?, is_active = ? WHERE id = ?")->execute([$name, $specialization ?: null, $bio ?: null, $is_active, $id]);
            $message = 'Dentist updated.';
        }
    } elseif ($action === 'delete' && $id) {
        $pdo->prepare("UPDATE dentists SET is_active = 0 WHERE id = ?")->execute([$id]);
        $message = 'Dentist deactivated.';
    }
    header('Location: ' . APP_URL . '/admin/dentists.php?msg=1');
    exit;
}

$dentists = $pdo->query("SELECT * FROM dentists ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container page-container">
    <h1>Manage dentists</h1>
    <?php if ($_GET['msg'] ?? ''): ?><p class="message success">Saved.</p><?php endif; ?>

    <div class="card">
        <h2>Add dentist</h2>
        <form method="post" class="form-inline">
            <input type="hidden" name="action" value="add">
            <label>Name <input type="text" name="name" required></label>
            <label>Specialization <input type="text" name="specialization"></label>
            <label>Bio <textarea name="bio" rows="2"></textarea></label>
            <button type="submit" class="btn btn-primary">Add</button>
        </form>
    </div>

    <table class="data-table card">
        <thead>
            <tr><th>Name</th><th>Specialization</th><th>Bio</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($dentists as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['name']) ?></td>
                    <td><?= htmlspecialchars($d['specialization'] ?? '') ?></td>
                    <td><?= htmlspecialchars(mb_substr($d['bio'] ?? '', 0, 50)) ?><?= mb_strlen($d['bio'] ?? '') > 50 ? '…' : '' ?></td>
                    <td><?= $d['is_active'] ? 'Yes' : 'No' ?></td>
                    <td>
                        <a href="#" onclick="document.getElementById('edit-<?= $d['id'] ?>').style.display='block';return false">Edit</a>
                    </td>
                </tr>
                <tr id="edit-<?= $d['id'] ?>" style="display:none">
                    <td colspan="5">
                        <form method="post" class="edit-form-inline">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="<?= $d['id'] ?>">
                            <label>Name <input type="text" name="name" value="<?= htmlspecialchars($d['name']) ?>" required></label>
                            <label>Specialization <input type="text" name="specialization" value="<?= htmlspecialchars($d['specialization'] ?? '') ?>"></label>
                            <label>Bio <textarea name="bio" rows="2"><?= htmlspecialchars($d['bio'] ?? '') ?></textarea></label>
                            <label><input type="checkbox" name="is_active" <?= $d['is_active'] ? 'checked' : '' ?>> Active</label>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
