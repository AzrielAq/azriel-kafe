<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * REST API: Booking (reservasi meja)
 * -----------------------------------
 * - User bisa liat booking sendiri
 * - User bisa buat booking baru
 * - User bisa batalkan booking
 *
 * Endpoint:
 *   GET    /api/bookings
 *   POST   /api/bookings
 *   GET    /api/bookings/{id}
 *   POST   /api/bookings/{id}/cancel
 */
class BookingController extends Controller
{
    /**
     * GET /api/bookings
     * Query: status (pending|confirmed|rejected|done|canceled), per_page
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) min((int) $request->input('per_page', 15), 50);

        $query = DB::table('booking')
            ->where('booking.cust_id', $user->id)
            ->leftJoin('cafe', 'cafe.id', '=', 'booking.cafe_id')
            ->leftJoin('cafe_table', 'cafe_table.id', '=', 'booking.table_id')
            ->select(
                'booking.*',
                'cafe.nama as cafe_nama',
                'cafe.foto_profil as cafe_foto',
                'cafe.alamat as cafe_alamat',
                'cafe_table.no_table',
                'cafe_table.max_person as table_capacity'
            )
            ->orderByDesc('booking.tgl');

        if ($status = $request->input('status')) {
            $query->where('booking.status', $status);
        }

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
     * POST /api/bookings
     * Body: { cafe_id, table_id, datetime (Y-m-d H:i:s), num_person, catatan? }
     * (Schema booking punya kolom `tgl` bertipe datetime, tidak ada kolom jam terpisah.)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cafe_id'   => 'required|string|exists:cafe,id',
            'table_id'  => 'required|string|exists:cafe_table,id',
            'datetime'  => 'required|date_format:Y-m-d H:i:s|after:now',
            'num_person'=> 'required|integer|min:1|max:50',
            'catatan'   => 'nullable|string|max:500',
        ]);

        $user = $request->user();

        // Cek table milik cafe yang benar
        $table = DB::table('cafe_table')
            ->where('id', $validated['table_id'])
            ->where('cafe_id', $validated['cafe_id'])
            ->first();
        if (! $table) {
            return response()->json(['message' => 'Meja tidak ditemukan di cafe ini.'], 422);
        }

        if ($validated['num_person'] > $table->max_person) {
            return response()->json([
                'message' => "Jumlah orang melebihi kapasitas meja ({$table->max_person}).",
            ], 422);
        }

        // Cek bentrok jadwal (±30 menit)
        $ts = strtotime($validated['datetime']);
        $tsBefore = date('Y-m-d H:i:s', $ts - 1800);
        $tsAfter  = date('Y-m-d H:i:s', $ts + 1800);

        $conflict = DB::table('booking')
            ->where('table_id', $validated['table_id'])
            ->whereBetween('tgl', [$tsBefore, $tsAfter])
            ->whereNotIn('status', ['rejected', 'canceled'])
            ->exists();
        if ($conflict) {
            return response()->json(['message' => 'Meja sudah di-booking di sekitar waktu tersebut.'], 422);
        }

        $id = (string) \Illuminate\Support\Str::uuid();
        DB::table('booking')->insert([
            'id'        => $id,
            'cafe_id'   => $validated['cafe_id'],
            'table_id'  => $validated['table_id'],
            'cust_id'   => $user->id,
            'tgl'       => $validated['datetime'],
            'num_person'=> $validated['num_person'],
            'catatan'   => $validated['catatan'] ?? null,
            'status'    => 'pending',
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        ActivityLogger::log($user->id, 'booking_create', "Booking baru: cafe={$validated['cafe_id']}, meja={$validated['table_id']}");

        return response()->json([
            'message' => 'Booking berhasil dibuat. Mohon tunggu konfirmasi vendor.',
            'data'    => DB::table('booking')->where('id', $id)->first(),
        ], 201);
    }

    /**
     * GET /api/bookings/{id}
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $booking = DB::table('booking')
            ->where('id', $id)
            ->where('cust_id', $user->id)
            ->leftJoin('cafe', 'cafe.id', '=', 'booking.cafe_id')
            ->leftJoin('cafe_table', 'cafe_table.id', '=', 'booking.table_id')
            ->select(
                'booking.*',
                'cafe.nama as cafe_nama',
                'cafe.alamat as cafe_alamat',
                'cafe.foto_profil as cafe_foto',
                'cafe_table.no_table',
                'cafe_table.max_person'
            )
            ->first();

        if (! $booking) {
            return response()->json(['message' => 'Booking tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $booking]);
    }

    /**
     * POST /api/bookings/{id}/cancel
     */
    public function cancel(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $booking = DB::table('booking')
            ->where('id', $id)
            ->where('cust_id', $user->id)
            ->first();

        if (! $booking) {
            return response()->json(['message' => 'Booking tidak ditemukan.'], 404);
        }

        if (in_array($booking->status, ['done', 'canceled', 'rejected'], true)) {
            return response()->json([
                'message' => "Booking tidak dapat dibatalkan (status: {$booking->status}).",
            ], 422);
        }

        DB::table('booking')->where('id', $id)->update([
            'status'    => 'canceled',
            'updated_at'=> now(),
        ]);

        return response()->json(['message' => 'Booking berhasil dibatalkan.']);
    }
}
