<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display all notifications for the authenticated user based on role access
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'all');

        $query = Notification::where('user_id', $user->id)
            ->with(['shipment.carrier', 'shipment.origin', 'shipment.destination'])
            ->latest();

        if ($filter === 'unread') {
            $query->where('is_read', false);
        } elseif ($filter === 'read') {
            $query->where('is_read', true);
        }

        $notifications = $query->paginate(12)->withQueryString();

        $unreadCount = Notification::where('user_id', $user->id)->where('is_read', false)->count();
        $totalCount = Notification::where('user_id', $user->id)->count();

        return view('notifications.index', compact('notifications', 'unreadCount', 'totalCount', 'filter', 'user'));
    }

    /**
     * Mark a single notification as read
     */
    public function markAsRead(Notification $notification): RedirectResponse
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $notification->markAsRead();

        if (request()->has('redirect_to') && request('redirect_to')) {
            return redirect(request('redirect_to'));
        }

        return back()->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }

    /**
     * Mark all unread notifications for the user as read
     */
    public function markAllAsRead(): RedirectResponse
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai sebagai telah dibaca.');
    }

    /**
     * Remove a notification
     */
    public function destroy(Notification $notification): RedirectResponse
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}

