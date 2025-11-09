<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$token = $_GET['token'] ?? '';
if (!$token) { echo 'Invalid token'; exit; }

$stmt = $pdo->prepare("SELECT ev.*, u.email FROM email_verifications ev JOIN users u ON ev.user_id=u.id WHERE ev.token = ? AND ev.used = 0");
$stmt->execute([$token]);
$row = $stmt->fetch();
if (!$row) {
    echo 'Token invalid or already used.';
    exit;
}

$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE users SET email_verified = 1 WHERE id = ?")->execute([$row['user_id']]);
    $pdo->prepare("UPDATE email_verifications SET used = 1 WHERE id = ?")->execute([$row['id']]);
    $pdo->commit();
    echo 'Email verified. You may now <a href="login.php">login</a>.';
} catch (Exception $e) {
    $pdo->rollBack();
    echo 'Verification failed.';
}
