<?php
require_once __DIR__ . '/../config.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare('UPDATE users SET is_active = 1 WHERE id = :id AND role = "teacher"');
    $stmt->execute(['id'=>$id]);
}
header('Location: dashboard.php'); exit;
