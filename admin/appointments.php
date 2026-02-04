<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'Manage appointments - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$filter = $_GET['filter'] ?? 'all';
$period = $_GET['period'] ?? 'upcoming';
$editId = (int) ($_GET['edit'] ?? 0);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id) {
        if ($_POST['action'] === 'approve') {
            $pdo->prepare("UPDATE appointments SET status = 'approved' WHERE id = ?")->execute([$id]);
            $message = 'Appointment approved.';
        } elseif ($_POST['action'] === 'cancel') {
            $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?")->execute([$id]);
            $message = 'Appointment cancelled.';
        } elseif ($_POST['action'] === 'reschedule') {
            $date = trim($_POST['date'] ?? '');
            $time = trim($_POST['time'] ?? '');
            if ($date && $time) {
                $stmt = $pdo->prepare("SELECT service_id FROM appointments WHERE id = ?");
                $stmt->execute([$id]);
                $row = $stmt->fetch();
                $svc = $row ? $pdo->query("SELECT duration_minutes FROM services WHERE id = " . (int)$row['service_id'])->fetch() : null;
                $duration = $svc ? (int)$svc['duration_minutes'] : 30;
                $end = date('H:i', strtotime($time . ' +' . $duration . ' minutes'));
                $pdo->prepare("UPDATE appointments SET appointment_date = ?, start_time = ?, end_time = ? WHERE id = ?")->execute([$date, $time, $end, $id]);
                $message = 'Appointment rescheduled.';
            }
        }
    }
    header('Location: ' . APP_URL . '/admin/appointments.php?period=' . $period . '&filter=' . $filter . ($message ? '&msg=1' : ''));
    exit;
}

$sql = "
    SELECT a.id, a.appointment_date, a.start_time, a.end_time, a.status,
           u.full_name AS patient, u.email, d.name AS dentist, s.name AS service, s.price
    FROM appointments a
    JOIN users u ON u.id = a.user_id
    JOIN dentists d ON d.id = a.dentist_id
    JOIN services s ON s.id = a.service_id
    WHERE 1=1
";
$params = [];
if ($period === 'past') {
    $sql .= " AND (a.appointment_date < CURDATE() OR a.status IN ('cancelled', 'completed'))";
} else {
    $sql .= " AND a.appointment_date >= CURDATE() AND a.status NOT IN ('cancelled')";
}
if ($filter === 'pending') $sql .= " AND a.status = 'pending'";
$sql .= " ORDER BY a.appointment_date " . ($period === 'past' ? 'DESC' : 'ASC') . ", a.start_time " . ($period === 'past' ? 'DESC' : 'ASC');
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$editApp = null;
if ($editId) {
    foreach ($appointments as $a) { if ((int)$a['id'] === $editId) { $editApp = $a; break; } }
    if (!$editApp) {
        $editApp = $pdo->prepare("SELECT a.*, u.full_name AS patient, d.name AS dentist, s.name AS service FROM appointments a JOIN users u ON u.id = a.user_id JOIN dentists d ON d.id = a.dentist_id JOIN services s ON s.id = a.service_id WHERE a.id = ?");
        $editApp->execute([$editId]);
        $editApp = $editApp->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<div class="container page-container">
    <h1>Manage appointments</h1>
    <?php if ($_GET['msg'] ?? ''): ?><p class="message success"><?= htmlspecialchars($message ?: 'Saved.') ?></p><?php endif; ?>

    <nav class="tabs">
        <a href="?period=upcoming" class="<?= $period !== 'past' ? 'active' : '' ?>">Upcoming</a>
        <a href="?period=past" class="<?= $period === 'past' ? 'active' : '' ?>">Past</a>
    </nav>
    <p>
        <a href="?period=<?= $period ?>&filter=all" class="btn btn-small <?= $filter === 'all' ? 'active' : '' ?>">All</a>
        <a href="?period=<?= $period ?>&filter=pending" class="btn btn-small <?= $filter === 'pending' ? 'active' : '' ?>">Pending</a>
    </p>

    <?php if ($editApp): ?>
        <div class="card edit-form">
            <h2>Edit appointment #<?= $editApp['id'] ?></h2>
            <form method="post">
                <input type="hidden" name="id" value="<?= $editApp['id'] ?>">
                <p>Patient: <?= htmlspecialchars($editApp['patient']) ?> | Service: <?= htmlspecialchars($editApp['service']) ?> | Dentist: <?= htmlspecialchars($editApp['dentist']) ?></p>
                <label>Date <input type="date" name="date" value="<?= htmlspecialchars($editApp['appointment_date']) ?>" required></label>
                <label>Time <input type="time" name="time" value="<?= htmlspecialchars(substr($editApp['start_time'], 0, 5)) ?>" required></label>
                <button type="submit" name="action" value="reschedule" class="btn btn-primary">Reschedule</button>
                <?php if ($editApp['status'] === 'pending'): ?>
                    <button type="submit" name="action" value="approve" class="btn btn-secondary">Approve</button>
                <?php endif; ?>
                <button type="submit" name="action" value="cancel" class="btn btn-danger" onclick="return confirm('Cancel this appointment?')">Cancel</button>
            </form>
        </div>
    <?php endif; ?>

    <?php if (empty($appointments)): ?>
        <p>No appointments found.</p>
    <?php else: ?>
        <table class="data-table card">
            <thead>
                <tr><th>Date</th><th>Time</th><th>Patient</th><th>Dentist</th><th>Service</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><?= date('M j, Y', strtotime($a['appointment_date'])) ?></td>
                        <td><?= date('g:i A', strtotime($a['start_time'])) ?></td>
                        <td><?= htmlspecialchars($a['patient']) ?></td>
                        <td><?= htmlspecialchars($a['dentist']) ?></td>
                        <td><?= htmlspecialchars($a['service']) ?></td>
                        <td><span class="status status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                        <td><a href="?period=<?= $period ?>&filter=<?= $filter ?>&edit=<?= $a['id'] ?>">Edit</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
