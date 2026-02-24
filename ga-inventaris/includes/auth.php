<?php
/**
 * Authentication & Session Handler
 */

session_start();

require_once __DIR__ . '/../config/database.php';

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Get current user data
function current_user() {
    if (!is_logged_in()) return null;
    
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Check role
function has_role($role) {
    $user = current_user();
    return $user && $user['role'] === $role;
}

// Require login
function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . ADMIN_URL . 'login/');
        exit;
    }
}

// Require admin role
function require_admin() {
    require_login();
    if (!has_role('admin')) {
        $_SESSION['error'] = 'Akses ditolak. Anda bukan admin.';
        header('Location: ' . ADMIN_URL . 'dashboard/');
        exit;
    }
}

// Login user
function login($username, $password) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nama'];
        $_SESSION['user_role'] = $user['role'];
        
        // Log activity
        log_activity($user['id'], 'users', 'login', null, ['ip' => $_SERVER['REMOTE_ADDR']]);
        
        return true;
    }
    return false;
}

// Logout user
function logout() {
    if (is_logged_in()) {
        log_activity($_SESSION['user_id'], 'users', 'logout', null, null);
    }
    session_destroy();
    header('Location: ' . ADMIN_URL . 'login/');
    exit;
}

// Log activity
function log_activity($user_id, $table_name, $action, $old_data = null, $new_data = null) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, table_name, action, old_data, new_data, ip_address, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $user_id,
            $table_name,
            $action,
            $old_data ? json_encode($old_data) : null,
            $new_data ? json_encode($new_data) : null,
            $_SERVER['REMOTE_ADDR'] ?? null
        ]);
    } catch (Exception $e) {
        // Silent fail for logging
    }
}

// Flash messages
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
