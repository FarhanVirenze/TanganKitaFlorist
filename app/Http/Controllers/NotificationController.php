<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notifications = Auth::user()->notifications()->recent()->paginate(20);
        $unreadCount = Auth::user()->notifications()->unread()->count();
        
        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Display a listing of the resource for Customer.
     */
    public function userIndex()
    {
        $notifications = Auth::user()->notifications()
            ->where('type', '!=', 'stock_low')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.user_index', compact('notifications'));
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sebagai dibaca.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        Auth::user()->notifications()->unread()->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sebagai dibaca.');
    }
}
