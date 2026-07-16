<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Favorite;
use App\Models\Cafe;
use App\Helpers\ActivityLogger;

class FavoriteController extends Controller
{
    /**
     * Toggle favorit (add/remove) untuk user.
     * Return JSON untuk AJAX.
     */
    public function toggle(string $cafeId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'redirect' => route('login'),
            ], 401);
        }

        if (Auth::user()->role !== 'user') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pelanggan yang dapat memfavoritkan cafe.',
            ], 403);
        }

        // Validasi UUID
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $cafeId)) {
            return response()->json([
                'success' => false,
                'message' => 'ID cafe tidak valid.',
            ], 400);
        }

        $cafe = Cafe::find($cafeId);
        if (!$cafe || $cafe->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Cafe tidak ditemukan.',
            ], 404);
        }

        $existing = Favorite::where('user_id', Auth::id())
            ->where('cafe_id', $cafeId)
            ->first();

        if ($existing) {
            $existing->delete();
            ActivityLogger::log('remove_favorite', Cafe::class, $cafeId, 'Hapus favorit: ' . $cafe->nama);
            return response()->json([
                'success' => true,
                'is_favorite' => false,
                'message' => 'Dihapus dari favorit.',
            ]);
        }

        Favorite::create([
            'user_id' => Auth::id(),
            'cafe_id' => $cafeId,
        ]);
        ActivityLogger::log('add_favorite', Cafe::class, $cafeId, 'Tambah favorit: ' . $cafe->nama);

        return response()->json([
            'success' => true,
            'is_favorite' => true,
            'message' => 'Ditambahkan ke favorit!',
        ]);
    }

    /**
     * List cafe favorit user (untuk profil).
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $favorites = DB::table('favorites')
            ->join('cafe', 'favorites.cafe_id', '=', 'cafe.id')
            ->where('favorites.user_id', Auth::id())
            ->where('cafe.status', 'approved')
            ->orderBy('favorites.created_at', 'desc')
            ->select(
                'cafe.id',
                'cafe.nama',
                'cafe.alamat',
                'cafe.foto_profil',
                'cafe.jam_operasional',
                'cafe.is_open',
                'cafe.avg_rating',
                'cafe.total_reviews',
                'favorites.created_at as favorited_at'
            )
            ->get();

        return view('user.favorites', compact('favorites'));
    }

    /**
     * Cek status favorit untuk AJAX.
     */
    public function check(string $cafeId)
    {
        if (!Auth::check()) {
            return response()->json(['is_favorite' => false]);
        }

        $isFavorite = Favorite::where('user_id', Auth::id())
            ->where('cafe_id', $cafeId)
            ->exists();

        return response()->json(['is_favorite' => $isFavorite]);
    }
}