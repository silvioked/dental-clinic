<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'Admin dashboard - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$today = $pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE() AND status NOT IN ('cancelled')")->fetchColumn();
$week = $pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND status NOT IN ('cancelled')")->fetchColumn();
$month = $pdo->query("SELECT COUNT(*) FROM appointments WHERE YEAR(appointment_date) = YEAR(CURDATE()) AND MONTH(appointment_date) = MONTH(CURDATE()) AND status NOT IN ('cancelled')")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();

$stmt = $pdo->query("
    SELECT a.id, a.appointment_date, a.start_time, a.status, u.full_name AS patient, d.name AS dentist, s.name AS service
    FROM appointments a
    JOIN users u ON u.id = a.user_id
    JOIN dentists d ON d.id = a.dentist_id
    JOIN services s ON s.id = a.service_id
    WHERE a.appointment_date >= CURDATE() AND a.status NOT IN ('cancelled')
    ORDER BY a.appointment_date, a.start_time LIMIT 10
");
$upcoming = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container page-container">
    <h1>Admin dashboard</h1>

    <section class="stats grid">
        <div class="card stat-card">
            <h3>Today</h3>
            <p class="stat-number"><?= (int) $today ?></p>
            <p>appointments</p>
        </div>
        <div class="card stat-card">
            <h3>This week</h3>
            <p class="stat-number"><?= (int) $week ?></p>
            <p>appointments</p>
        </div>
        <div class="card stat-card">
            <h3>This month</h3>
            <p class="stat-number"><?= (int) $month ?></p>
            <p>appointments</p>
        </div>
        <div class="card stat-card">
            <h3>Pending approval</h3>
            <p class="stat-number"><?= (int) $pending ?></p>
        </div>
    </section>

    <section class="card">
        <h2>Upcoming appointments</h2>
        <?php if (empty($upcoming)): ?>
            <p>No upcoming appointments.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr><th>Date</th><th>Time</th><th>Patient</th><th>Dentist</th><th>Service</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($upcoming as $a): ?>
                        <tr>
                            <td><?= date('M j, Y', strtotime($a['appointment_date'])) ?></td>
                            <td><?= date('g:i A', strtotime($a['start_time'])) ?></td>
                            <td><?= htmlspecialchars($a['patient']) ?></td>
                            <td><?= htmlspecialchars($a['dentist']) ?></td>
                            <td><?= htmlspecialchars($a['service']) ?></td>
                            <td><span class="status status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                            <td><a href="<?= APP_URL ?>/admin/appointments.php?edit=<?= $a['id'] ?>">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <p><a href="<?= APP_URL ?>/admin/appointments.php" class="btn btn-secondary">View all appointments</a></p>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
