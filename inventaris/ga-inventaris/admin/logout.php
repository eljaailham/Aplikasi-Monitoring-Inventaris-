<?php
/**
 * Logout Handler
 */
session_start();
require_once __DIR__ . '/../config/database.php';

// Log activity before destroying session
if (isset($_SESSION['user_id'])) {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, table_name, action, ip_address, created_at) VALUES (?, 'users', 'logout', ?, NOW())");
    $stmt->execute([$_SESSION['user_id'], $_SERVER['REMOTE_ADDR']]);
}

session_destroy();
header('Location: ' . ADMIN_URL . 'login/');
exit;
