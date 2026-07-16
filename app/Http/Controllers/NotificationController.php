<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;
use App\Helpers\NotificationHelper;

class NotificationController extends Controller
{
    /**
     * Halaman daftar notifikasi user.
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Tandai semua sudah dibaca saat halaman dibuka
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('user.notifications', compact('notifications'));
    }

    /**
     * API: Get latest unread notifications (untuk polling di navbar).
     */
    public function latest()
    {
        if (!Auth::check()) {
            return response()->json(['notifications' => [], 'unread_count' => 0]);
        }

        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => NotificationHelper::unreadCount(Auth::id()),
        ]);
    }

    /**
     * API: Get unread count only (untuk badge counter).
     */
    public function unreadCount()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        return response()->json([
            'count' => NotificationHelper::unreadCount(Auth::id()),
        ]);
    }

    /**
     * Tandai 1 notifikasi sudah dibaca.
     */
    public function markRead(int $id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false], 401);
        }

        $notif = Notification::where('user_id', Auth::id())->find($id);
        if ($notif) {
            $notif->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Tandai semua sudah dibaca.
     */
    public function markAllRead()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    /**
     * Hapus 1 notifikasi.
     */
    public function destroy(int $id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false], 401);
        }

        $notif = Notification::where('user_id', Auth::id())->find($id);
        if ($notif) {
            $notif->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}