<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: ' . APP_URL . '/user/appointments.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM appointments WHERE id = ? AND user_id = ? AND status NOT IN ('cancelled')");
$stmt->execute([$id, currentUser()['id']]);
if (!$stmt->fetch()) {
    $_SESSION['flash_error'] = 'Appointment not found or already cancelled.';
} else {
    $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?")->execute([$id]);
    $_SESSION['flash_success'] = 'Appointment cancelled.';
}
header('Location: ' . APP_URL . '/user/appointments.php');
exit;
