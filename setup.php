<?php
/**
 * One-time setup: create admin user and ensure DB is ready.
 * Run after importing sql/schema.sql
 */
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query("SELECT id, password_hash FROM users WHERE email = 'admin@clinic.com' LIMIT 1");
$existing = $stmt->fetch();
$hash = password_hash('admin123', PASSWORD_DEFAULT);

if ($existing) {
    if (!empty($existing['password_hash'])) {
        die('Admin user already exists. Delete this file after first run.');
    }
    $pdo->prepare("UPDATE users SET password_hash = ?, full_name = 'Clinic Admin', role = 'admin' WHERE id = ?")
        ->execute([$hash, $existing['id']]);
    echo "Admin password set: admin@clinic.com / admin123\n";
} else {
    $pdo->prepare("INSERT INTO users (email, password_hash, full_name, role) VALUES (?, ?, ?, 'admin')")
        ->execute(['admin@clinic.com', $hash, 'Clinic Admin']);
    echo "Admin user created: admin@clinic.com / admin123\n";
}
echo "Delete setup.php after first run.\n";
