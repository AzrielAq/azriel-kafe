<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * REST API: Cafe resources
 * ------------------------
 * Endpoint public-friendly untuk browsing cafe, menu, reviews.
 * Bisa dipanggil tanpa token (kecuali perlu akses data user).
 */
class CafeController extends Controller
{
    /**
     * GET /api/cafes
     * Query: q (search), kategori (comma-separated tags), sort (rating|name|newest), per_page, page
     * Returns: paginated list of approved cafes.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) min((int) $request->input('per_page', 12), 50);
        $perPage = max($perPage, 1);

        $query = DB::table('cafe')
            ->where('cafe.status', 'approved')
            ->select(
                'cafe.id',
                'cafe.nama',
                'cafe.alamat',
                'cafe.foto_profil',
                'cafe.deskripsi',
                'cafe.jam_operasional',
                'cafe.fasilitas',
                'cafe.galeri',
                'cafe.no_telp',
                'cafe.titik_geo',
                'cafe.is_open',
                'cafe.avg_rating',
                'cafe.total_reviews',
                'cafe.created_at',
                'users.name as vendor_name'
            )
            ->leftJoin('users', 'users.id', '=', 'cafe.vendor_id');

        if ($q = trim((string) $request->input('q', ''))) {
            $query->where(function ($w) use ($q) {
                $w->where('cafe.nama', 'like', "%{$q}%")
                  ->orWhere('cafe.alamat', 'like', "%{$q}%")
                  ->orWhere('cafe.deskripsi', 'like', "%{$q}%");
            });
        }

        // Filter berdasarkan tag fasilitas (misal: 'wifi,outdoor')
        if ($tags = $request->input('kategori')) {
            $tags = is_array($tags) ? $tags : explode(',', (string) $tags);
            foreach ($tags as $tag) {
                $tag = trim($tag);
                if ($tag !== '') {
                    $query->where('cafe.fasilitas', 'like', "%{$tag}%");
                }
            }
        }

        $sort = (string) $request->input('sort', 'rating');
        $query->when($sort === 'rating', fn ($q) => $q->orderByDesc('cafe.avg_rating'))
              ->when($sort === 'newest', fn ($q) => $q->orderByDesc('cafe.created_at'))
              ->when($sort === 'name',   fn ($q) => $q->orderBy('cafe.nama'))
              ->when(! in_array($sort, ['rating', 'newest', 'name'], true), fn ($q) => $q->orderByDesc('cafe.avg_rating'));

        $items = $query->paginate($perPage);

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

    /**
     * GET /api/cafes/{id}
     * Detail cafe + ringkasan (avg_rating, is_open, vendor name).
     */
    public function show(string $id): JsonResponse
    {
        $cafe = DB::table('cafe')
            ->where('cafe.id', $id)
            ->where('cafe.status', 'approved')
            ->leftJoin('users', 'users.id', '=', 'cafe.vendor_id')
            ->select('cafe.*', 'users.name as vendor_name')
            ->first();

        if (! $cafe) {
            return response()->json(['message' => 'Cafe tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $cafe]);
    }

    /**
     * GET /api/cafes/{id}/menu
     * Daftar menu (group by kategori). Hanya yang status "tersedia".
     */
    public function menu(string $id): JsonResponse
    {
        $cafe = DB::table('cafe')->where('id', $id)->where('status', 'approved')->first();
        if (! $cafe) {
            return response()->json(['message' => 'Cafe tidak ditemukan.'], 404);
        }

        $menus = DB::table('menu')
            ->where('cafe_id', $id)
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get(['id', 'nama_menu', 'kategori', 'harga', 'gambar', 'deskripsi', 'status']);

        // Group by kategori
        $grouped = $menus->groupBy('kategori');

        return response()->json([
            'cafe_id' => $id,
            'data'    => $menus,
            'grouped' => $grouped,
        ]);
    }

    /**
     * GET /api/cafes/{id}/reviews
     * List review user untuk cafe tertentu (exclude yang dihapus).
     */
    public function reviews(string $id): JsonResponse
    {
        $reviews = DB::table('reviews')
            ->where('cafe_id', $id)
            ->orderByDesc('created_at')
            ->get();

        // Ambil info user yang review (tanpa expose email)
        $userIds = $reviews->pluck('user_id')->unique()->filter()->values()->all();
        $users = $userIds
            ? DB::table('users')->whereIn('id', $userIds)->get(['id', 'name'])->keyBy('id')
            : collect();

        $payload = $reviews->map(function ($r) use ($users) {
            $user = $users[$r->user_id] ?? null;
            return [
                'id'           => $r->id,
                'rating'       => (int) $r->rating,
                'komentar'     => $r->komentar,
                'is_anonymous' => (bool) $r->is_anonymous,
                'created_at'   => $r->created_at,
                'reviewer'     => $r->is_anonymous
                    ? ['name' => 'Anonim']
                    : ['id' => $user->id ?? null, 'name' => $user->name ?? 'User'],
            ];
        });

        return response()->json([
            'data' => $payload,
            'meta' => [
                'total'        => $reviews->count(),
                'avg_rating'   => $reviews->count() ? round($reviews->avg('rating'), 2) : 0,
            ],
        ]);
    }

    /**
     * GET /api/cafes/{id}/gallery
     * Daftar foto ruangan + nama ruangan.
     */
    public function gallery(string $id): JsonResponse
    {
        $galleries = DB::table('gallery')
            ->where('cafe_id', $id)
            ->orderBy('lantai')
            ->orderBy('nama_ruangan')
            ->get(['id', 'gambar', 'nama_ruangan', 'lantai']);

        return response()->json(['data' => $galleries]);
    }

    /**
     * GET /api/cafes/{id}/tables
     * Daftar meja cafe (untuk booking). Public untuk cek ketersediaan.
     */
    public function tables(string $id): JsonResponse
    {
        $tables = DB::table('cafe_table')
            ->where('cafe_id', $id)
            ->orderBy('no_table')
            ->get(['id', 'no_table', 'max_person']);

        return response()->json(['data' => $tables]);
    }

    /**
     * GET /api/cafes/tags
     * List "kategori" / tag fasilitas yang tersedia (untuk filter).
     * Note: cafe.fasilitas adalah text yang berisi tag dipisah koma.
     */
    public function tags(): JsonResponse
    {
        $rows = DB::table('cafe')
            ->where('status', 'approved')
            ->whereNotNull('fasilitas')
            ->pluck('fasilitas');

        $allTags = [];
        foreach ($rows as $cell) {
            foreach (explode(',', (string) $cell) as $t) {
                $t = trim($t);
                if ($t !== '') {
                    $allTags[$t] = ($allTags[$t] ?? 0) + 1;
                }
            }
        }

        arsort($allTags);

        return response()->json([
            'data' => array_map(
                fn ($tag, $count) => ['tag' => $tag, 'count' => $count],
                array_keys($allTags),
                array_values($allTags)
            ),
        ]);
    }
}
