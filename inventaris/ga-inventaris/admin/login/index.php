<?php
/**
 * Login Page - GA Inventaris
 */

session_start();
require_once __DIR__ . '/../../config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: ' . ADMIN_URL . 'dashboard/');
    exit;
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi.';
    } else {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, table_name, action, new_data, ip_address, created_at) VALUES (?, 'users', 'login', ?, ?, NOW())");
            $stmt->execute([$user['id'], json_encode(['ip' => $_SERVER['REMOTE_ADDR']]), $_SERVER['REMOTE_ADDR']]);
            
            header('Location: ' . ADMIN_URL . 'dashboard/');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$app_name = get_setting('app_name', 'GA Inventaris');
$company_name = get_setting('company_name', 'PT. Cipta Kridatama');
$site_name = get_setting('site_name', 'Site BIB');
$theme_color = get_setting('theme_color', '#1e40af');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= htmlspecialchars($app_name) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --theme-color: <?= $theme_color ?>; }
        .bg-theme { background-color: var(--theme-color); }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-900 to-blue-700 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo Card -->
        <div class="bg-white rounded-t-2xl p-8 text-center">
            <div class="w-20 h-20 bg-theme rounded-full mx-auto flex items-center justify-center mb-4">
                <i class="fas fa-building text-white text-3xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($company_name) ?></h1>
            <p class="text-gray-500"><?= htmlspecialchars($site_name) ?></p>
            <p class="text-sm text-blue-600 mt-2"><?= htmlspecialchars($app_name) ?></p>
        </div>
        
        <!-- Login Form -->
        <div class="bg-gray-50 rounded-b-2xl p-8 shadow-2xl">
            <h2 class="text-xl font-semibold text-gray-700 mb-6 text-center">Login ke Sistem</h2>
            
            <?php if ($error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-gray-600 text-sm font-medium mb-2">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="username" required
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-600 text-sm font-medium mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" required id="password"
                            class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            placeholder="Masukkan password">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-theme text-white py-3 rounded-lg font-semibold hover:opacity-90 transition flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>
            </form>
            
            <p class="text-center text-gray-500 text-sm mt-6">
                General Affair Inventory System<br>
                &copy; <?= date('Y') ?> <?= htmlspecialchars($company_name) ?>
            </p>
        </div>
    </div>
    
    <script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    </script>
</body>
</html>
