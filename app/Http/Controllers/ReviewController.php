<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Review;
use App\Models\Cafe;
use App\Helpers\ActivityLogger;

class ReviewController extends Controller
{
    /**
     * Submit review untuk cafe.
     * Hanya user yang pernah order di cafe tsb yang boleh review.
     */
    public function store(Request $request, string $cafeId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        if (Auth::user()->role !== 'user') {
            abort(403, 'Hanya pelanggan yang dapat memberi review.');
        }

        // Validasi UUID
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $cafeId)) {
            abort(404);
        }

        $cafe = Cafe::find($cafeId);
        if (!$cafe || $cafe->status !== 'approved') {
            abort(404);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5|max:500',
            'is_anonymous' => 'nullable|boolean',
        ], [
            'rating.required' => 'Pilih rating bintang.',
            'rating.min'      => 'Rating minimal 1 bintang.',
            'rating.max'      => 'Rating maksimal 5 bintang.',
            'komentar.min'    => 'Komentar minimal 5 karakter.',
            'komentar.max'    => 'Komentar maksimal 500 karakter.',
        ]);

        // Cek apakah user pernah order di cafe ini
        $hasOrdered = DB::table('transaksi')
            ->where('cafe_id', $cafeId)
            ->where('cust_id', Auth::id())
            ->where('status', 'Selesai')
            ->exists();

        if (!$hasOrdered) {
            return back()->with('error', 'Anda hanya bisa memberi review setelah menyelesaikan pesanan di cafe ini.');
        }

        // Cek apakah user sudah pernah review cafe ini
        $existing = Review::where('user_id', Auth::id())
            ->where('cafe_id', $cafeId)
            ->first();

        if ($existing) {
            // Update review
            $existing->update([
                'rating' => $validated['rating'],
                'komentar' => $validated['komentar'],
                'is_anonymous' => $validated['is_anonymous'] ?? false,
            ]);
            $message = 'Review berhasil diperbarui!';
        } else {
            Review::create([
                'user_id' => Auth::id(),
                'cafe_id' => $cafeId,
                'rating' => $validated['rating'],
                'komentar' => $validated['komentar'],
                'is_anonymous' => $validated['is_anonymous'] ?? false,
            ]);
            $message = 'Terima kasih atas review Anda!';
        }

        // Recalculate cafe rating
        $this->updateCafeRating($cafeId);

        ActivityLogger::log(
            'create_review',
            Cafe::class,
            $cafeId,
            'Review ' . $validated['rating'] . ' bintang untuk ' . $cafe->nama
        );

        return back()->with('success', $message);
    }

    /**
     * Hapus review (hanya yang punya).
     */
    public function destroy(int $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $review = Review::find($id);
        if (!$review || $review->user_id !== Auth::id()) {
            abort(403);
        }

        $cafeId = $review->cafe_id;
        $review->delete();

        $this->updateCafeRating($cafeId);

        ActivityLogger::log('delete_review', Review::class, $id);

        return back()->with('success', 'Review berhasil dihapus.');
    }

    /**
     * Recalculate rating cafe.
     */
    protected function updateCafeRating(string $cafeId): void
    {
        $stats = DB::table('reviews')
            ->where('cafe_id', $cafeId)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')
            ->first();

        DB::table('cafe')
            ->where('id', $cafeId)
            ->update([
                'avg_rating' => $stats ? round($stats->avg_rating, 2) : 0,
                'total_reviews' => $stats ? $stats->total : 0,
            ]);
    }

    /**
     * Get reviews untuk cafe (untuk AJAX).
     */
    public function getReviews(string $cafeId)
    {
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $cafeId)) {
            return response()->json(['error' => 'Invalid ID'], 400);
        }

        $reviews = DB::table('reviews')
            ->leftJoin('users', 'reviews.user_id', '=', 'users.id')
            ->where('reviews.cafe_id', $cafeId)
            ->orderBy('reviews.created_at', 'desc')
            ->select(
                'reviews.id',
                'reviews.rating',
                'reviews.komentar',
                'reviews.is_anonymous',
                'reviews.created_at',
                'users.name as user_name'
            )
            ->limit(50)
            ->get()
            ->map(function ($r) {
                if ($r->is_anonymous) {
                    $r->user_name = 'Anonim';
                } else {
                    // Mask nama: Andi W. (inisial saja)
                    $parts = explode(' ', $r->user_name);
                    $r->user_name = $parts[0] . ' ' . (isset($parts[1]) ? strtoupper(substr($parts[1], 0, 1)) . '.' : '');
                }
                return $r;
            });

        return response()->json($reviews);
    }
}