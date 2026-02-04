<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'Clinic hours - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$hours = $pdo->query("SELECT day_of_week, open_time, close_time FROM clinic_hours ORDER BY day_of_week")->fetchAll(PDO::FETCH_ASSOC);
$byDay = [];
foreach ($hours as $h) {
    $byDay[(int)$h['day_of_week']] = ['open' => substr($h['open_time'], 0, 5), 'close' => substr($h['close_time'], 0, 5)];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    for ($d = 0; $d <= 6; $d++) {
        $open = trim($_POST["open_$d"] ?? '');
        $close = trim($_POST["close_$d"] ?? '');
        if ($open !== '' && $close !== '') {
            $openTime = strlen($open) === 5 ? $open . ':00' : $open;
            $closeTime = strlen($close) === 5 ? $close . ':00' : $close;
            $stmt = $pdo->prepare("SELECT id FROM clinic_hours WHERE day_of_week = ?");
            $stmt->execute([$d]);
            if ($stmt->fetch()) {
                $pdo->prepare("UPDATE clinic_hours SET open_time = ?, close_time = ? WHERE day_of_week = ?")->execute([$openTime, $closeTime, $d]);
            } else {
                $pdo->prepare("INSERT INTO clinic_hours (day_of_week, open_time, close_time) VALUES (?, ?, ?)")->execute([$d, $openTime, $closeTime]);
            }
        }
    }
    header('Location: ' . APP_URL . '/admin/schedule.php?msg=1');
    exit;
}
?>
<div class="container page-container">
    <h1>Clinic working hours</h1>
    <?php if ($_GET['msg'] ?? ''): ?><p class="message success">Hours saved.</p><?php endif; ?>

    <div class="card">
        <p>Set open and close times for each day. Leave empty to close.</p>
        <form method="post">
            <table class="data-table">
                <thead>
                    <tr><th>Day</th><th>Open</th><th>Close</th></tr>
                </thead>
                <tbody>
                    <?php for ($d = 0; $d <= 6; $d++): ?>
                        <tr>
                            <td><?= $days[$d] ?></td>
                            <td><input type="time" name="open_<?= $d ?>" value="<?= htmlspecialchars($byDay[$d]['open'] ?? '') ?>"></td>
                            <td><input type="time" name="close_<?= $d ?>" value="<?= htmlspecialchars($byDay[$d]['close'] ?? '') ?>"></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary">Save hours</button>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
