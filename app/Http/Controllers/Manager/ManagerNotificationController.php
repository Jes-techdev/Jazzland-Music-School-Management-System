<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManagerNotificationController extends Controller
{
    /**
     * Display the manager's notifications.
     */
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        $unreadCount = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('manager.notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Open a notification and mark it as read.
     */
    public function open(string $notificationId)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $notificationId)
            ->firstOrFail();

        if ($notification->unread()) {
            $notification->markAsRead();
        }

        $url = $notification->data['url'] ?? null;

        // Only allow links to approved internal manager pages.
        if (
            is_string($url) &&
            preg_match(
                '#^/manager/(appointments|programmes|students|instructors)(/\d+)?$#',
                $url
            )
        ) {
            return redirect($url);
        }

        return redirect()->route('manager.notifications');
    }

    /**
     * Mark one notification as read.
     */
    public function markAsRead(string $notificationId)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $notificationId)
            ->firstOrFail();

        if ($notification->unread()) {
            $notification->markAsRead();
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all manager notifications as read.
     */
    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with(
            'success',
            'All notifications marked as read.'
        );
    }
}
