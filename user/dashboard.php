<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'Dashboard - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
requireUser();
require_once __DIR__ . '/../includes/header.php';

$userId = currentUser()['id'];
$stmt = $pdo->prepare("
    SELECT a.id, a.appointment_date, a.start_time, a.end_time, a.status,
           d.name AS dentist_name, s.name AS service_name, s.price
    FROM appointments a
    JOIN dentists d ON d.id = a.dentist_id
    JOIN services s ON s.id = a.service_id
    WHERE a.user_id = ? AND a.appointment_date >= CURDATE() AND a.status NOT IN ('cancelled')
    ORDER BY a.appointment_date, a.start_time LIMIT 5
");
$stmt->execute([$userId]);
$upcoming = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container page-container">
    <h1>Welcome, <?= htmlspecialchars(currentUser()['full_name']) ?></h1>
    <p>Book an appointment or manage your existing ones.</p>

    <section class="card">
        <h2>Quick actions</h2>
        <ul class="action-list">
            <li><a href="<?= APP_URL ?>/user/book.php" class="btn btn-primary">Book an appointment</a></li>
            <li><a href="<?= APP_URL ?>/user/appointments.php" class="btn btn-secondary">View all my appointments</a></li>
        </ul>
    </section>

    <section class="card">
        <h2>Upcoming appointments</h2>
        <?php if (empty($upcoming)): ?>
            <p>You have no upcoming appointments. <a href="<?= APP_URL ?>/user/book.php">Book one now</a>.</p>
        <?php else: ?>
            <ul class="appointment-list">
                <?php foreach ($upcoming as $a): ?>
                    <li>
                        <strong><?= htmlspecialchars($a['service_name']) ?></strong> —
                        <?= date('M j, Y', strtotime($a['appointment_date'])) ?> at <?= date('g:i A', strtotime($a['start_time'])) ?>
                        with <?= htmlspecialchars($a['dentist_name']) ?>
                        <span class="status status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span>
                        <a href="<?= APP_URL ?>/user/appointments.php?reschedule=<?= $a['id'] ?>">Reschedule</a>
                        <a href="<?= APP_URL ?>/user/cancel.php?id=<?= $a['id'] ?>" class="link-danger" onclick="return confirm('Cancel this appointment?')">Cancel</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
