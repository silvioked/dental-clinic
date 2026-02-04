<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'Manage services - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float) ($_POST['price'] ?? 0);
        $duration = (int) ($_POST['duration_minutes'] ?? 30);
        if ($name && $price >= 0) {
            $pdo->prepare("INSERT INTO services (name, description, price, duration_minutes) VALUES (?, ?, ?, ?)")->execute([$name, $description ?: null, $price, $duration ?: 30]);
        }
    } elseif ($action === 'edit' && $id) {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float) ($_POST['price'] ?? 0);
        $duration = (int) ($_POST['duration_minutes'] ?? 30);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        if ($name && $price >= 0) {
            $pdo->prepare("UPDATE services SET name = ?, description = ?, price = ?, duration_minutes = ?, is_active = ? WHERE id = ?")->execute([$name, $description ?: null, $price, $duration ?: 30, $is_active, $id]);
        }
    } elseif ($action === 'delete' && $id) {
        $pdo->prepare("UPDATE services SET is_active = 0 WHERE id = ?")->execute([$id]);
    }
    header('Location: ' . APP_URL . '/admin/services.php?msg=1');
    exit;
}

$services = $pdo->query("SELECT * FROM services ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container page-container">
    <h1>Manage services</h1>
    <?php if ($_GET['msg'] ?? ''): ?><p class="message success">Saved.</p><?php endif; ?>

    <div class="card">
        <h2>Add service</h2>
        <form method="post" class="form-inline">
            <input type="hidden" name="action" value="add">
            <label>Name <input type="text" name="name" required></label>
            <label>Description <input type="text" name="description"></label>
            <label>Price $ <input type="number" name="price" step="0.01" min="0" required></label>
            <label>Duration (min) <input type="number" name="duration_minutes" value="30" min="15" step="15"></label>
            <button type="submit" class="btn btn-primary">Add</button>
        </form>
    </div>

    <table class="data-table card">
        <thead>
            <tr><th>Name</th><th>Description</th><th>Price</th><th>Duration</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($services as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= htmlspecialchars(mb_substr($s['description'] ?? '', 0, 40)) ?><?= mb_strlen($s['description'] ?? '') > 40 ? '…' : '' ?></td>
                    <td>$<?= number_format($s['price'], 2) ?></td>
                    <td><?= $s['duration_minutes'] ?> min</td>
                    <td><?= $s['is_active'] ? 'Yes' : 'No' ?></td>
                    <td>
                        <a href="#" onclick="document.getElementById('edit-s-<?= $s['id'] ?>').style.display='block';return false">Edit</a>
                    </td>
                </tr>
                <tr id="edit-s-<?= $s['id'] ?>" style="display:none">
                    <td colspan="6">
                        <form method="post" class="edit-form-inline">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <label>Name <input type="text" name="name" value="<?= htmlspecialchars($s['name']) ?>" required></label>
                            <label>Description <input type="text" name="description" value="<?= htmlspecialchars($s['description'] ?? '') ?>"></label>
                            <label>Price $ <input type="number" name="price" step="0.01" min="0" value="<?= $s['price'] ?>" required></label>
                            <label>Duration <input type="number" name="duration_minutes" value="<?= $s['duration_minutes'] ?>" min="15" step="15"></label>
                            <label><input type="checkbox" name="is_active" <?= $s['is_active'] ? 'checked' : '' ?>> Active</label>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
