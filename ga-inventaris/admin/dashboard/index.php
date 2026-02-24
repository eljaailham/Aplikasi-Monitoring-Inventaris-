<?php
/**
 * Dashboard - GA Inventaris
 */

$page_title = 'Dashboard';
require_once __DIR__ . '/../../includes/admin/header.php';

$pdo = getDB();

// Get statistics
$stats = [
    'vehicles' => $pdo->query("SELECT COUNT(*) FROM vehicles")->fetchColumn() ?: 0,
    'vehicles_good' => $pdo->query("SELECT COUNT(*) FROM vehicles WHERE kondisi = 'baik'")->fetchColumn() ?: 0,
    'mess_rooms' => $pdo->query("SELECT COUNT(*) FROM mess_rooms")->fetchColumn() ?: 0,
    'mess_occupied' => $pdo->query("SELECT COUNT(*) FROM mess_rooms WHERE status = 'terisi'")->fetchColumn() ?: 0,
    'atk_items' => $pdo->query("SELECT COUNT(*) FROM atk_items")->fetchColumn() ?: 0,
    'atk_low_stock' => $pdo->query("SELECT COUNT(*) FROM atk_items WHERE stok <= min_stok")->fetchColumn() ?: 0,
];

// Calculate percentages
$vehicle_health = $stats['vehicles'] > 0 ? round(($stats['vehicles_good'] / $stats['vehicles']) * 100) : 0;
$mess_occupancy = $stats['mess_rooms'] > 0 ? round(($stats['mess_occupied'] / $stats['mess_rooms']) * 100) : 0;

// Recent activities
$activities = $pdo->query("
    SELECT al.*, u.nama as user_name 
    FROM activity_logs al 
    LEFT JOIN users u ON al.user_id = u.id 
    ORDER BY al.created_at DESC 
    LIMIT 10
")->fetchAll();

// Vehicles needing service soon
$service_soon = $pdo->query("
    SELECT * FROM vehicles 
    WHERE servis_next <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) 
    ORDER BY servis_next ASC 
    LIMIT 5
")->fetchAll();

// Low stock ATK
$low_stock = $pdo->query("
    SELECT * FROM atk_items 
    WHERE stok <= min_stok 
    ORDER BY stok ASC 
    LIMIT 5
")->fetchAll();
?>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Kendaraan -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Kendaraan</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= $stats['vehicles'] ?></h3>
                <p class="text-sm text-green-600 mt-1">
                    <i class="fas fa-check-circle"></i> <?= $stats['vehicles_good'] ?> kondisi baik
                </p>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-truck text-blue-500 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Mess -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Kamar Mess</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= $stats['mess_rooms'] ?></h3>
                <p class="text-sm text-orange-600 mt-1">
                    <i class="fas fa-user"></i> <?= $stats['mess_occupied'] ?> terisi (<?= $mess_occupancy ?>%)
                </p>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-home text-green-500 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- ATK -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Item ATK</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= $stats['atk_items'] ?></h3>
                <p class="text-sm text-red-600 mt-1">
                    <i class="fas fa-exclamation-triangle"></i> <?= $stats['atk_low_stock'] ?> stok rendah
                </p>
            </div>
            <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-box text-yellow-500 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Total Aset -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Aset</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= $stats['vehicles'] + $stats['mess_rooms'] + $stats['atk_items'] ?></h3>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-chart-line"></i> Semua kategori
                </p>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-chart-pie text-purple-500 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Pie Chart - Asset Distribution -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Aset</h3>
        <div class="h-64">
            <canvas id="assetChart"></canvas>
        </div>
    </div>
    
    <!-- Pie Chart - Mess Occupancy -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Occupancy Mess</h3>
        <div class="h-64">
            <canvas id="messChart"></canvas>
        </div>
    </div>
</div>

<!-- Tables Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Service Soon -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-wrench text-orange-500 mr-2"></i>Jadwal Servis Terdekat
            </h3>
            <a href="<?= ADMIN_URL ?>kendaraan/" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
        </div>
        <?php if (empty($service_soon)): ?>
            <p class="text-gray-500 text-center py-8">Tidak ada kendaraan yang perlu servis dalam 7 hari ke depan.</p>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">No. Polisi</th>
                        <th class="px-4 py-2 text-left">Jenis</th>
                        <th class="px-4 py-2 text-left">Tanggal Servis</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($service_soon as $v): ?>
                    <tr class="border-t">
                        <td class="px-4 py-2 font-medium"><?= htmlspecialchars($v['no_polisi']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($v['jenis']) ?></td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 bg-orange-100 text-orange-700 rounded text-xs">
                                <?= date('d/m/Y', strtotime($v['servis_next'])) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Low Stock ATK -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>Stok ATK Rendah
            </h3>
            <a href="<?= ADMIN_URL ?>atk/" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
        </div>
        <?php if (empty($low_stock)): ?>
            <p class="text-gray-500 text-center py-8">Semua stok ATK dalam kondisi aman.</p>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama Barang</th>
                        <th class="px-4 py-2 text-center">Stok</th>
                        <th class="px-4 py-2 text-center">Min. Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($low_stock as $item): ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"><?= htmlspecialchars($item['nama']) ?></td>
                        <td class="px-4 py-2 text-center">
                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs font-bold">
                                <?= $item['stok'] ?>
                            </span>
                        </td>
                        <td class="px-4 py-2 text-center text-gray-500"><?= $item['min_stok'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-white rounded-xl shadow-sm p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-history text-blue-500 mr-2"></i>Aktivitas Terbaru
    </h3>
    <?php if (empty($activities)): ?>
        <p class="text-gray-500 text-center py-8">Belum ada aktivitas tercatat.</p>
    <?php else: ?>
    <div class="space-y-3">
        <?php foreach ($activities as $act): ?>
        <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                <?php
                $icon = 'fa-edit';
                if ($act['action'] == 'create') $icon = 'fa-plus';
                elseif ($act['action'] == 'delete') $icon = 'fa-trash';
                elseif ($act['action'] == 'login') $icon = 'fa-sign-in-alt';
                elseif ($act['action'] == 'logout') $icon = 'fa-sign-out-alt';
                ?>
                <i class="fas <?= $icon ?> text-blue-500"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm text-gray-800">
                    <span class="font-medium"><?= htmlspecialchars($act['user_name'] ?? 'System') ?></span>
                    melakukan <span class="font-medium"><?= $act['action'] ?></span>
                    pada <span class="text-blue-600"><?= $act['table_name'] ?></span>
                </p>
                <p class="text-xs text-gray-500"><?= date('d/m/Y H:i', strtotime($act['created_at'])) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
// Asset Distribution Chart
new Chart(document.getElementById('assetChart'), {
    type: 'doughnut',
    data: {
        labels: ['Kendaraan', 'Kamar Mess', 'Item ATK'],
        datasets: [{
            data: [<?= $stats['vehicles'] ?>, <?= $stats['mess_rooms'] ?>, <?= $stats['atk_items'] ?>],
            backgroundColor: ['#3b82f6', '#22c55e', '#eab308'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Mess Occupancy Chart
new Chart(document.getElementById('messChart'), {
    type: 'doughnut',
    data: {
        labels: ['Terisi', 'Kosong'],
        datasets: [{
            data: [<?= $stats['mess_occupied'] ?>, <?= $stats['mess_rooms'] - $stats['mess_occupied'] ?>],
            backgroundColor: ['#22c55e', '#e5e7eb'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/admin/footer.php'; ?>
