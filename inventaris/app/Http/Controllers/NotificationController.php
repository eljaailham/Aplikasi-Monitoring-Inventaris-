<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Get all notifications for current user
     */
    public function index()
    {
        $notifications = Notification::forUser()
            ->orderByDesc('created_at')
            ->paginate(20);
        
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Get notifications for dropdown (API)
     */
    public function getNotifications()
    {
        // Generate alert notifications on-the-fly
        $service = new NotificationService();
        $service->generateAlerts();

        $notifications = Notification::forUser()
            ->orderByDesc('created_at')
            ->take(10)
            ->get();
        
        $unreadCount = Notification::forUser()->unread()->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Notification $notification)
    {
        $notification->markAsRead();
        
        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        Notification::forUser()
            ->unread()
            ->update(['read_at' => now()]);
        
        return response()->json(['success' => true]);
    }

    /**
     * Delete notification
     */
    public function destroy(Notification $notification)
    {
        $notification->delete();
        
        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    /**
     * Clear all notifications
     */
    public function clearAll()
    {
        Notification::forUser()->delete();
        
        return back()->with('success', 'Semua notifikasi berhasil dihapus.');
    }
}
