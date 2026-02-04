<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = 'Book appointment - ' . APP_NAME;
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/availability.php';
requireUser();
require_once __DIR__ . '/../includes/header.php';

$step = (int) ($_GET['step'] ?? 1);
$error = '';
$success = '';

$services = $pdo->query("SELECT id, name, description, price, duration_minutes FROM services WHERE is_active = 1")->fetchAll(PDO::FETCH_ASSOC);
$dentists = $pdo->query("SELECT id, name, specialization FROM dentists WHERE is_active = 1")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'choose_slot') {
        $service_id = (int) ($_POST['service_id'] ?? 0);
        $dentist_id = (int) ($_POST['dentist_id'] ?? 0);
        $date = trim($_POST['date'] ?? '');
        if (!$service_id || !$dentist_id || !$date) {
            $error = 'Please select service, dentist, and date.';
            $step = 1;
        } else {
            $_SESSION['book'] = ['service_id' => $service_id, 'dentist_id' => $dentist_id, 'date' => $date];
            header('Location: ' . APP_URL . '/user/book.php?step=2');
            exit;
        }
    } elseif ($action === 'confirm') {
        $slot_start = $_POST['slot_start'] ?? '';
        $book = $_SESSION['book'] ?? null;
        if (!$book || !$slot_start) {
            $error = 'Invalid session. Please start over.';
            $step = 1;
            unset($_SESSION['book']);
        } else {
            $svc = $pdo->query("SELECT duration_minutes FROM services WHERE id = " . (int)$book['service_id'])->fetch();
            $duration = $svc ? (int)$svc['duration_minutes'] : 30;
            $end = date('H:i', strtotime($slot_start . ' +' . $duration . ' minutes'));
            $stmt = $pdo->prepare("INSERT INTO appointments (user_id, dentist_id, service_id, appointment_date, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([currentUser()['id'], $book['dentist_id'], $book['service_id'], $book['date'], $slot_start, $end]);
            $dentist = $pdo->query("SELECT name FROM dentists WHERE id = " . (int)$book['dentist_id'])->fetch();
            $service = $pdo->query("SELECT name FROM services WHERE id = " . (int)$book['service_id'])->fetch();
            unset($_SESSION['book']);
            $success = 'Appointment booked. ' . $service['name'] . ' on ' . date('M j, Y', strtotime($book['date'])) . ' at ' . date('g:i A', strtotime($slot_start)) . ' with ' . $dentist['name'] . '.';
            $step = 1;
        }
    }
}

$book = $_SESSION['book'] ?? null;
if ($step === 2 && !$book) {
    header('Location: ' . APP_URL . '/user/book.php?step=1');
    exit;
}
?>
<div class="container page-container">
    <h1>Book an appointment</h1>
    <?php if ($error): ?><p class="message error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if ($success): ?><p class="message success"><?= htmlspecialchars($success) ?></p><?php endif; ?>

    <?php if ($step === 1): ?>
        <form method="post" class="card">
            <input type="hidden" name="action" value="choose_slot">
            <label>Service
                <select name="service_id" required>
                    <option value="">Select service</option>
                    <?php foreach ($services as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?> — $<?= number_format($s['price'], 2) ?> (<?= $s['duration_minutes'] ?> min)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Dentist
                <select name="dentist_id" required>
                    <option value="">Select dentist</option>
                    <?php foreach ($dentists as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?><?= $d['specialization'] ? ' — ' . htmlspecialchars($d['specialization']) : '' ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Preferred date <input type="date" name="date" required min="<?= date('Y-m-d') ?>"></label>
            <button type="submit" class="btn btn-primary">Show available times</button>
        </form>
    <?php else:
        $svc = $pdo->query("SELECT name, duration_minutes FROM services WHERE id = " . (int)$book['service_id'])->fetch();
        $dentist = $pdo->query("SELECT name FROM dentists WHERE id = " . (int)$book['dentist_id'])->fetch();
        $slots = getAvailableSlots($pdo, $book['date'], $book['dentist_id'], (int)$svc['duration_minutes']);
    ?>
        <div class="card">
            <p><strong>Service:</strong> <?= htmlspecialchars($svc['name']) ?> | <strong>Dentist:</strong> <?= htmlspecialchars($dentist['name']) ?> | <strong>Date:</strong> <?= date('l, M j', strtotime($book['date'])) ?></p>
            <?php if (empty($slots)): ?>
                <p class="message error">No available slots for this date. <a href="<?= APP_URL ?>/user/book.php?step=1">Choose another date</a>.</p>
            <?php else: ?>
                <form method="post">
                    <input type="hidden" name="action" value="confirm">
                    <p>Available times:</p>
                    <ul class="slot-list">
                        <?php foreach ($slots as $slot): ?>
                            <li><label><input type="radio" name="slot_start" value="<?= htmlspecialchars($slot['start']) ?>" required> <?= date('g:i A', strtotime($slot['start'])) ?></label></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="submit" class="btn btn-primary">Confirm booking</button>
                    <a href="<?= APP_URL ?>/user/book.php?step=1" class="btn btn-secondary">Change date/service</a>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
