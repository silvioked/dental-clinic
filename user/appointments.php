<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'My appointments - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
requireUser();
require_once __DIR__ . '/../includes/header.php';

$userId = currentUser()['id'];
$tab = $_GET['tab'] ?? 'upcoming';
$rescheduleId = (int) ($_GET['reschedule'] ?? 0);

if ($tab === 'past') {
    $stmt = $pdo->prepare("
        SELECT a.id, a.appointment_date, a.start_time, a.end_time, a.status,
               d.name AS dentist_name, s.name AS service_name, s.price
        FROM appointments a
        JOIN dentists d ON d.id = a.dentist_id
        JOIN services s ON s.id = a.service_id
        WHERE a.user_id = ? AND (a.appointment_date < CURDATE() OR a.status IN ('cancelled', 'completed'))
        ORDER BY a.appointment_date DESC, a.start_time DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT a.id, a.appointment_date, a.start_time, a.end_time, a.status,
               d.name AS dentist_name, s.name AS service_name, s.price
        FROM appointments a
        JOIN dentists d ON d.id = a.dentist_id
        JOIN services s ON s.id = a.service_id
        WHERE a.user_id = ? AND a.appointment_date >= CURDATE() AND a.status NOT IN ('cancelled')
        ORDER BY a.appointment_date, a.start_time
    ");
}
$stmt->execute([$userId]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container page-container">
    <h1>My appointments</h1>
    <?php if (!empty($_SESSION['flash_success'])): ?><p class="message success"><?= htmlspecialchars($_SESSION['flash_success']) ?></p><?php unset($_SESSION['flash_success']); endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?><p class="message error"><?= htmlspecialchars($_SESSION['flash_error']) ?></p><?php unset($_SESSION['flash_error']); endif; ?>
    <nav class="tabs">
        <a href="?tab=upcoming" class="<?= $tab !== 'past' ? 'active' : '' ?>">Upcoming</a>
        <a href="?tab=past" class="<?= $tab === 'past' ? 'active' : '' ?>">Past</a>
    </nav>

    <?php if ($rescheduleId): ?>
        <p class="message info">To reschedule, <a href="<?= APP_URL ?>/user/book.php">book a new appointment</a> for your preferred time, then <a href="<?= APP_URL ?>/user/cancel.php?id=<?= $rescheduleId ?>" onclick="return confirm('Cancel the old appointment?')">cancel the old one</a>.</p>
    <?php endif; ?>

    <?php if (empty($appointments)): ?>
        <p><?= $tab === 'past' ? 'No past appointments.' : 'No upcoming appointments. <a href="' . APP_URL . '/user/book.php">Book one</a>.' ?></p>
    <?php else: ?>
        <ul class="appointment-list card-list">
            <?php foreach ($appointments as $a): ?>
                <li class="card">
                    <strong><?= htmlspecialchars($a['service_name']) ?></strong><br>
                    <?= date('l, M j, Y', strtotime($a['appointment_date'])) ?> · <?= date('g:i A', strtotime($a['start_time'])) ?>–<?= date('g:i A', strtotime($a['end_time'])) ?><br>
                    Dentist: <?= htmlspecialchars($a['dentist_name']) ?> · $<?= number_format($a['price'], 2) ?><br>
                    <span class="status status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span>
                    <?php if ($tab !== 'past' && !in_array($a['status'], ['cancelled', 'completed'])): ?>
                        <div class="actions">
                            <a href="<?= APP_URL ?>/user/book.php">Reschedule</a>
                            <a href="<?= APP_URL ?>/user/cancel.php?id=<?= $a['id'] ?>" class="link-danger" onclick="return confirm('Cancel this appointment?')">Cancel</a>
                        </div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
