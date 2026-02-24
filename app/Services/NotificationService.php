<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\AtkItem;
use App\Models\Vehicle;
use App\Models\Setting;
use Carbon\Carbon;

class NotificationService
{
    /**
     * Generate all alert notifications based on settings
     */
    public function generateAlerts(): void
    {
        // Check if low stock alert is enabled
        if (Setting::get('low_stock_alert', '1') === '1') {
            $this->generateLowStockAlerts();
        }

        // Check if service alert is enabled
        if (Setting::get('service_alert', '1') === '1') {
            $days = (int) Setting::get('service_alert_days', '7');
            $this->generateServiceAlerts($days);
        }
    }

    /**
     * Generate low stock alerts for ATK items
     */
    public function generateLowStockAlerts(): void
    {
        $lowStockItems = AtkItem::whereColumn('stok', '<=', 'min_stok')->get();

        foreach ($lowStockItems as $item) {
            // Check if notification already exists for this item today
            $exists = Notification::where('type', 'low_stock')
                ->where('data->item_id', $item->id)
                ->whereDate('created_at', today())
                ->exists();

            if (!$exists) {
                Notification::create([
                    'user_id' => null, // Global notification
                    'type' => 'low_stock',
                    'title' => 'Stok Rendah: ' . $item->nama,
                    'message' => "Stok {$item->nama} saat ini {$item->stok} {$item->satuan}, di bawah minimum {$item->min_stok} {$item->satuan}. Segera lakukan pengadaan.",
                    'icon' => 'fa-exclamation-triangle',
                    'color' => 'red',
                    'link' => route('atk.edit', $item->id),
                    'data' => [
                        'item_id' => $item->id,
                        'item_name' => $item->nama,
                        'current_stock' => $item->stok,
                        'min_stock' => $item->min_stok,
                    ],
                ]);
            }
        }
    }

    /**
     * Generate service due alerts for vehicles
     */
    public function generateServiceAlerts(int $daysBeforeService = 7): void
    {
        $targetDate = Carbon::now()->addDays($daysBeforeService);
        
        $vehicles = Vehicle::whereNotNull('servis_next')
            ->where('servis_next', '<=', $targetDate)
            ->where('servis_next', '>=', today())
            ->get();

        foreach ($vehicles as $vehicle) {
            // Check if notification already exists for this vehicle today
            $exists = Notification::where('type', 'service_due')
                ->where('data->vehicle_id', $vehicle->id)
                ->whereDate('created_at', today())
                ->exists();

            if (!$exists) {
                $daysLeft = (int) Carbon::now()->diffInDays($vehicle->servis_next, false);
                $urgency = $daysLeft <= 3 ? 'red' : ($daysLeft <= 7 ? 'yellow' : 'blue');
                
                Notification::create([
                    'user_id' => null, // Global notification
                    'type' => 'service_due',
                    'title' => "Jadwal Servis: {$vehicle->no_polisi}",
                    'message' => "Kendaraan {$vehicle->no_polisi} ({$vehicle->merk} {$vehicle->model}) dijadwalkan servis pada " . Carbon::parse($vehicle->servis_next)->format('d/m/Y') . " ({$daysLeft} hari lagi).",
                    'icon' => 'fa-wrench',
                    'color' => $urgency,
                    'link' => route('kendaraan.edit', $vehicle->id),
                    'data' => [
                        'vehicle_id' => $vehicle->id,
                        'vehicle_no' => $vehicle->no_polisi,
                        'service_date' => $vehicle->servis_next,
                        'days_left' => $daysLeft,
                    ],
                ]);
            }
        }
    }

    /**
     * Create a custom notification
     */
    public function createNotification(
        string $type,
        string $title,
        string $message,
        ?int $userId = null,
        string $icon = 'fa-bell',
        string $color = 'blue',
        ?string $link = null,
        ?array $data = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'color' => $color,
            'link' => $link,
            'data' => $data,
        ]);
    }

    /**
     * Get unread count for user
     */
    public function getUnreadCount(?int $userId = null): int
    {
        return Notification::forUser($userId)->unread()->count();
    }

    /**
     * Get recent notifications for user
     */
    public function getRecentNotifications(?int $userId = null, int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return Notification::forUser($userId)
            ->orderByDesc('created_at')
            ->take($limit)
            ->get();
    }
}
