<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentNotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(15);

        $unreadCount = $user->unreadNotifications()->count();

        return view('student.notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    
    public function open($notificationId)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($notificationId);

        $url = $notification->data['url'] ?? null;

        $notification->markAsRead();

        if (!$url) {
            return redirect()
                ->route('student.notifications')
                ->with('success', 'Notification marked as read.');
        }

        $parsedUrl = parse_url($url);

        if (
            $parsedUrl === false ||
            isset($parsedUrl['scheme']) ||
            isset($parsedUrl['host']) ||
            isset($parsedUrl['port']) ||
            isset($parsedUrl['user']) ||
            isset($parsedUrl['pass'])
        ) {
            return redirect()
                ->route('student.notifications')
                ->with('error', 'The notification destination is invalid.');
        }

        $destination = $parsedUrl['path'] ?? '';

        // Only allow approved internal student portal destinations.
        $allowedDestinations = [
            '#^/student/lessons(?:/\d+)?$#',
            '#^/student/programmes$#',
            '#^/student/programme-sessions/\d+$#',
            '#^/student/appointments(?:/\d+)?$#',
        ];

        $allowed = false;

        foreach ($allowedDestinations as $pattern) {
            if (preg_match($pattern, $destination)) {
                $allowed = true;
                break;
            }
        }

        if (!$allowed) {
            return redirect()
                ->route('student.notifications')
                ->with('error', 'The notification destination is invalid.');
        }

        return redirect()->to($destination);
    }


    public function markAsRead($notificationId)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($notificationId);

        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
