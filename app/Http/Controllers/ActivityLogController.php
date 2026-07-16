<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ActivityLog;
use App\Helpers\ActivityLogger;

class ActivityLogController extends Controller
{
    /**
     * Halaman activity log user (di profil).
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $query = ActivityLog::where('user_id', Auth::id());

        // Filter berdasarkan action
        if ($action = $request->query('action')) {
            $query->where('action', $action);
        }

        // Filter berdasarkan tanggal
        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(30);

        // List distinct action untuk filter
        $actions = ActivityLog::where('user_id', Auth::id())
            ->distinct()
            ->pluck('action');

        return view('user.activity-log', compact('logs', 'actions'));
    }

    /**
     * Untuk admin: lihat semua activity log.
     */
    public function adminIndex(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $query = ActivityLog::with('user');

        if ($userId = $request->query('user_id')) {
            $query->where('user_id', $userId);
        }
        if ($action = $request->query('action')) {
            $query->where('action', $action);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(50);
        $actions = ActivityLog::distinct()->pluck('action');

        return view('admin.activity-logs', compact('logs', 'actions'));
    }

    /**
     * Statistik aktivitas (JSON, untuk chart dashboard).
     */
    public function stats()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'vendor'])) {
            abort(403);
        }

        $days = (int) request()->query('days', 30);
        $days = max(1, min(365, $days));

        $stats = ActivityLog::selectRaw('DATE(created_at) as date, action, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('date', 'action')
            ->orderBy('date')
            ->get();

        return response()->json($stats);
    }
}