<?php
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$current_user = current_user();
$app_name = get_setting('app_name', 'GA Inventaris');
$company_name = get_setting('company_name', 'PT. Cipta Kridatama');
$site_name = get_setting('site_name', 'Site BIB');
$logo_path = get_setting('logo_path', '');
$theme_color = get_setting('theme_color', '#1e40af');

// Current page detection
$current_page = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Dashboard' ?> - <?= htmlspecialchars($app_name) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --theme-color: <?= $theme_color ?>; }
        .bg-theme { background-color: var(--theme-color); }
        .text-theme { color: var(--theme-color); }
        .border-theme { border-color: var(--theme-color); }
        .sidebar-link.active { background-color: rgba(255,255,255,0.1); border-left: 3px solid white; }
    </style>
</head>
<body class="bg-gray-100">
<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-theme text-white flex flex-col shadow-lg">
        <!-- Logo -->
        <div class="p-4 border-b border-white/20">
            <div class="flex items-center space-x-3">
                <?php if ($logo_path && file_exists(__DIR__ . '/../../uploads/' . $logo_path)): ?>
                    <img src="<?= BASE_URL ?>uploads/<?= $logo_path ?>" alt="Logo" class="w-10 h-10 rounded">
                <?php else: ?>
                    <div class="w-10 h-10 bg-white/20 rounded flex items-center justify-center">
                        <i class="fas fa-building"></i>
                    </div>
                <?php endif; ?>
                <div>
                    <h1 class="font-bold text-sm"><?= htmlspecialchars($company_name) ?></h1>
                    <p class="text-xs opacity-75"><?= htmlspecialchars($site_name) ?></p>
                </div>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4">
            <ul class="space-y-1">
                <!-- Dashboard -->
                <li>
                    <a href="<?= ADMIN_URL ?>dashboard/" class="sidebar-link flex items-center px-4 py-3 hover:bg-white/10 transition <?= $current_page == 'dashboard' ? 'active' : '' ?>">
                        <i class="fas fa-tachometer-alt w-6"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <!-- Kendaraan -->
                <li class="pt-4">
                    <p class="px-4 text-xs uppercase opacity-50 mb-2">Modul Utama</p>
                </li>
                <li>
                    <a href="<?= ADMIN_URL ?>kendaraan/" class="sidebar-link flex items-center px-4 py-3 hover:bg-white/10 transition <?= $current_page == 'kendaraan' ? 'active' : '' ?>">
                        <i class="fas fa-truck w-6"></i>
                        <span>Aset Kendaraan</span>
                    </a>
                </li>
                
                <!-- Mess -->
                <li>
                    <a href="<?= ADMIN_URL ?>mess/" class="sidebar-link flex items-center px-4 py-3 hover:bg-white/10 transition <?= $current_page == 'mess' ? 'active' : '' ?>">
                        <i class="fas fa-home w-6"></i>
                        <span>Pengelolaan Mess</span>
                    </a>
                </li>
                
                <!-- ATK -->
                <li>
                    <a href="<?= ADMIN_URL ?>atk/" class="sidebar-link flex items-center px-4 py-3 hover:bg-white/10 transition <?= $current_page == 'atk' ? 'active' : '' ?>">
                        <i class="fas fa-box w-6"></i>
                        <span>Stok ATK</span>
                    </a>
                </li>
                
                <!-- Laporan -->
                <li class="pt-4">
                    <p class="px-4 text-xs uppercase opacity-50 mb-2">Laporan & Utilitas</p>
                </li>
                <li>
                    <a href="<?= ADMIN_URL ?>laporan/" class="sidebar-link flex items-center px-4 py-3 hover:bg-white/10 transition <?= $current_page == 'laporan' ? 'active' : '' ?>">
                        <i class="fas fa-file-alt w-6"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                
                <!-- Settings -->
                <li>
                    <a href="<?= ADMIN_URL ?>settings/" class="sidebar-link flex items-center px-4 py-3 hover:bg-white/10 transition <?= $current_page == 'settings' ? 'active' : '' ?>">
                        <i class="fas fa-cog w-6"></i>
                        <span>Pengaturan</span>
                    </a>
                </li>
                
                <?php if (has_role('admin')): ?>
                <!-- Admin Menu -->
                <li class="pt-4">
                    <p class="px-4 text-xs uppercase opacity-50 mb-2">Admin</p>
                </li>
                <li>
                    <a href="<?= ADMIN_URL ?>users/" class="sidebar-link flex items-center px-4 py-3 hover:bg-white/10 transition <?= $current_page == 'users' ? 'active' : '' ?>">
                        <i class="fas fa-users w-6"></i>
                        <span>Pengguna</span>
                    </a>
                </li>
                <li>
                    <a href="<?= ADMIN_URL ?>master/" class="sidebar-link flex items-center px-4 py-3 hover:bg-white/10 transition <?= $current_page == 'master' ? 'active' : '' ?>">
                        <i class="fas fa-database w-6"></i>
                        <span>Master Data</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <!-- User Info -->
        <div class="p-4 border-t border-white/20">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium"><?= htmlspecialchars($current_user['nama']) ?></p>
                        <p class="text-xs opacity-75"><?= ucfirst($current_user['role']) ?></p>
                    </div>
                </div>
                <a href="<?= ADMIN_URL ?>logout.php" class="text-white/75 hover:text-white" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800"><?= $page_title ?? 'Dashboard' ?></h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500"><?= date('l, d F Y') ?></span>
            </div>
        </header>
        
        <!-- Page Content -->
        <div class="p-6">
            <?php 
            $flash = get_flash();
            if ($flash): 
                $alertClass = $flash['type'] == 'success' ? 'bg-green-100 border-green-500 text-green-700' : 'bg-red-100 border-red-500 text-red-700';
            ?>
            <div class="<?= $alertClass ?> border-l-4 p-4 mb-6 rounded">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <?php endif; ?>
