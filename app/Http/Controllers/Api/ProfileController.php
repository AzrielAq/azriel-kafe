<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * REST API: Profile-related resources
 * ------------------------------------
 * - Favorites (cafe favorit user)
 * - Notifications (notifikasi user)
 * - Reviews (submit review ke cafe)
 * - Activity log user sendiri
 */
class ProfileController extends Controller
{
    // ===========================================================
    // FAVORITES
    // ===========================================================

    /**
     * GET /api/favorites
     * List cafe favorit user.
     */
    public function favoritesIndex(Request $request): JsonResponse
    {
        $user = $request->user();

        $favorites = DB::table('favorites')
            ->where('favorites.user_id', $user->id)
            ->leftJoin('cafe', 'cafe.id', '=', 'favorites.cafe_id')
            ->select(
                'favorites.id as favorite_id',
                'favorites.created_at as favorited_at',
                'cafe.id as cafe_id',
                'cafe.nama',
                'cafe.alamat',
                'cafe.foto_profil',
                'cafe.avg_rating',

                'cafe.is_open'
            )
            ->orderByDesc('favorites.created_at')
            ->get();

        return response()->json(['data' => $favorites]);
    }

    /**
     * POST /api/favorites
     * Body: { cafe_id }
     */
    public function favoritesStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cafe_id' => 'required|string|exists:cafe,id',
        ]);

        $user = $request->user();

        // Cek apakah cafe approved
        $cafe = DB::table('cafe')->where('id', $validated['cafe_id'])->where('status', 'approved')->first();
        if (! $cafe) {
            return response()->json(['message' => 'Cafe tidak ditemukan.'], 404);
        }

        // Cek duplikat
        $exists = DB::table('favorites')
            ->where('user_id', $user->id)
            ->where('cafe_id', $validated['cafe_id'])
            ->exists();
        if ($exists) {
            return response()->json(['message' => 'Cafe sudah ada di favorit.'], 422);
        }

        DB::table('favorites')->insert([
            'user_id'    => $user->id,
            'cafe_id'    => $validated['cafe_id'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Cafe ditambahkan ke favorit.'], 201);
    }

    /**
     * DELETE /api/favorites/{cafe_id}
     */
    public function favoritesDestroy(Request $request, string $cafeId): JsonResponse
    {
        $user = $request->user();
        $deleted = DB::table('favorites')
            ->where('user_id', $user->id)
            ->where('cafe_id', $cafeId)
            ->delete();

        if (! $deleted) {
            return response()->json(['message' => 'Cafe tidak ada di favorit.'], 404);
        }

        return response()->json(['message' => 'Cafe dihapus dari favorit.']);
    }

    // ===========================================================
    // NOTIFICATIONS
    // ===========================================================

    /**
     * GET /api/notifications
     * Query: unread_only=true|false, per_page
     */
    public function notificationsIndex(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) min((int) $request->input('per_page', 20), 50);

        $query = DB::table('notifications')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at');

        if ($request->boolean('unread_only')) {
            $query->where('is_read', false);
        }

        $items = $query->paginate($perPage);

        $unread = DB::table('notifications')->where('user_id', $user->id)->where('is_read', false)->count();

        return response()->json([
            'data'        => $items->items(),
            'unread_count'=> $unread,
            'meta'        => [
                'current_page' => $items->currentPage(),
                'last_page'    => $items->lastPage(),
                'per_page'     => $items->perPage(),
                'total'        => $items->total(),
            ],
        ]);
    }

    /**
     * POST /api/notifications/{id}/read
     * Tandai 1 notifikasi sudah dibaca.
     */
    public function notificationMarkRead(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $updated = DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->update(['is_read' => true, 'updated_at' => now()]);

        if (! $updated) {
            return response()->json(['message' => 'Notifikasi tidak ditemukan.'], 404);
        }

        return response()->json(['message' => 'Notifikasi ditandai sudah dibaca.']);
    }

    /**
     * POST /api/notifications/read-all
     * Tandai semua notifikasi user sudah dibaca.
     */
    public function notificationMarkAllRead(Request $request): JsonResponse
    {
        $user = $request->user();
        $count = DB::table('notifications')
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'updated_at' => now()]);

        return response()->json([
            'message' => "{$count} notifikasi ditandai sudah dibaca.",
        ]);
    }

    // ===========================================================
    // REVIEWS
    // ===========================================================

    /**
     * POST /api/reviews
     * Body: { cafe_id, rating (1-5), komentar, is_anonymous? }
     */
    public function reviewStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cafe_id'      => 'required|string|exists:cafe,id',
            'rating'       => 'required|integer|min:1|max:5',
            'komentar'     => 'required|string|min:5|max:1000',
            'is_anonymous' => 'nullable|boolean',
        ]);

        $user = $request->user();

        // Validasi user pernah order di cafe ini
        $hasOrdered = DB::table('transaksi')
            ->where('cust_id', $user->id)
            ->where('cafe_id', $validated['cafe_id'])
            ->exists();

        if (! $hasOrdered) {
            return response()->json([
                'message' => 'Anda harus pernah order di cafe ini untuk memberi review.',
            ], 422);
        }

        // Cegah duplikat review
        $existing = DB::table('reviews')
            ->where('user_id', $user->id)
            ->where('cafe_id', $validated['cafe_id'])
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Anda sudah pernah mereview cafe ini. Hapus review lama dulu untuk memberi yang baru.',
            ], 422);
        }

        $id = (string) \Illuminate\Support\Str::uuid();
        DB::table('reviews')->insert([
            'id'          => $id,
            'user_id'     => $user->id,
            'cafe_id'     => $validated['cafe_id'],
            'rating'      => $validated['rating'],
            'komentar'    => $validated['komentar'],
            'is_anonymous'=> $validated['is_anonymous'] ?? false,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // Update rata-rata rating
        $avg = DB::table('reviews')->where('cafe_id', $validated['cafe_id'])->avg('rating');
        $count = DB::table('reviews')->where('cafe_id', $validated['cafe_id'])->count();
        DB::table('cafe')->where('id', $validated['cafe_id'])->update([
            'avg_rating'    => $avg,
            'total_reviews' => $count,
            'updated_at'    => now(),
        ]);

        return response()->json([
            'message' => 'Review berhasil dikirim.',
            'data'    => DB::table('reviews')->where('id', $id)->first(),
        ], 201);
    }

    /**
     * DELETE /api/reviews/{id}
     * Hapus review sendiri.
     */
    public function reviewDestroy(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $review = DB::table('reviews')->where('id', $id)->where('user_id', $user->id)->first();

        if (! $review) {
            return response()->json(['message' => 'Review tidak ditemukan.'], 404);
        }

        DB::table('reviews')->where('id', $id)->delete();

        // Recalculate rating
        $avg = DB::table('reviews')->where('cafe_id', $review->cafe_id)->avg('rating');
        $count = DB::table('reviews')->where('cafe_id', $review->cafe_id)->count();
        DB::table('cafe')->where('id', $review->cafe_id)->update([
            'avg_rating'    => $avg ?: 0,
            'total_reviews' => $count,
        ]);

        return response()->json(['message' => 'Review berhasil dihapus.']);
    }

    // ===========================================================
    // ACTIVITY LOGS (User lihat aktivitas sendiri)
    // ===========================================================

    /**
     * GET /api/activity-logs
     */
    public function activityLogs(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) min((int) $request->input('per_page', 25), 100);

        $items = DB::table('activity_logs')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json([
            'data' => $items->items(),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page'    => $items->lastPage(),
                'per_page'     => $items->perPage(),
                'total'        => $items->total(),
            ],
        ]);
    }
}
