<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use App\Helpers\ActivityLogger;
use App\Helpers\NotificationHelper;

class BookingController extends Controller
{
    /**
     * Durasi reservasi default (jam). Dua booking di meja yang sama
     * dianggap bentrok jika waktunya berdekatan dalam rentang ini.
     */
    protected const RESERVATION_DURATION_HOURS = 2;

    /**
     * Batas maksimum orang per booking (sesuai UI max 11).
     */
    protected const MAX_PERSONS = 20;

    /**
     * Batas hari ke depan untuk booking.
     */
    protected const MAX_DAYS_AHEAD = 90;

    public function store(Request $request, $cafe_id)
    {
        // Throttle: 5 booking per jam per user
        $throttleKey = 'booking|' . (Auth::id() ?? $request->ip());
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'tgl' => "Terlalu banyak percobaan booking. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        // Validasi cafe_id format UUID (sama seperti controller lain)
        if (! preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $cafe_id)) {
            abort(404);
        }

        $validated = $request->validate([
            'nama'       => 'required|string|min:2|max:100|regex:/^[\pL\s\.\-\']+$/u',
            'email'      => 'required|email:rfc|max:255',
            'no_telp'    => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{8,11}$/'],
            'tgl'        => 'required|date|after:now|before:' . now()->addDays(self::MAX_DAYS_AHEAD)->toDateTimeString(),
            'num_person' => 'required|integer|min:1|max:' . self::MAX_PERSONS,
            'table_id'   => 'required|string|size:36',
            'catatan'    => 'nullable|string|min:3|max:500',
        ], [
            'nama.regex'         => 'Nama hanya boleh berisi huruf, spasi, dan tanda baca umum.',
            'no_telp.regex'      => 'Nomor telepon harus format Indonesia (08xxxxxxxxxx).',
            'tgl.after'          => 'Waktu reservasi harus di masa depan.',
            'tgl.before'         => 'Reservasi maksimal ' . self::MAX_DAYS_AHEAD . ' hari ke depan.',
            'num_person.max'     => 'Maksimal ' . self::MAX_PERSONS . ' orang per booking. Hubungi cafe untuk grup besar.',
            'catatan.min'        => 'Catatan terlalu singkat.',
            'catatan.max'        => 'Catatan terlalu panjang (maks 500 karakter).',
        ]);

        // PERBAIKAN: Cek cafe exists, approved, dan buka
        $cafe = DB::table('cafe')->where('id', $cafe_id)->first();
        if (! $cafe) {
            return back()->with('error', 'Cafe tidak ditemukan.');
        }
        if ($cafe->status !== 'approved') {
            return back()->with('error', 'Cafe belum disetujui oleh admin.');
        }
        if (empty($cafe->is_open)) {
            return back()->with('error', 'Cafe sedang tutup. Tidak dapat menerima reservasi.');
        }

        // PERBAIKAN: Cek meja milik cafe tersebut
        $table = DB::table('cafe_table')->where('id', $validated['table_id'])->where('cafe_id', $cafe_id)->first();
        if (! $table) {
            return back()->with('error', 'Meja tidak valid atau bukan milik cafe ini.');
        }

        // Validasi jumlah orang vs kapasitas meja
        if ($validated['num_person'] > $table->max_person) {
            return back()->with('error', 'Jumlah orang (' . $validated['num_person'] . ') melebihi kapasitas meja ' . $table->no_table . ' (maks ' . $table->max_person . ' orang).');
        }

        // PERBAIKAN: Cek double-booking dengan window durasi reservasi
        $bookingTime = Carbon::parse($validated['tgl']);

        $conflict = DB::table('booking')
            ->where('cafe_id', $cafe_id)
            ->where('table_id', $validated['table_id'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereBetween('tgl', [
                $bookingTime->copy()->subHours(self::RESERVATION_DURATION_HOURS)->toDateTimeString(),
                $bookingTime->copy()->addHours(self::RESERVATION_DURATION_HOURS)->toDateTimeString(),
            ])
            ->exists();

        if ($conflict) {
            return back()->with('error', 'Maaf, meja ' . $table->no_table . ' sudah dipesan pada waktu tersebut (atau ±' . self::RESERVATION_DURATION_HOURS . ' jam). Silakan pilih meja atau waktu lain.');
        }

        // Insert booking
        $bookingId = Str::uuid()->toString();
        DB::table('booking')->insert([
            'id'         => $bookingId,
            'cafe_id'    => $cafe_id,
            'table_id'   => $validated['table_id'],
            'cust_id'    => Auth::id(),
            'num_person' => $validated['num_person'],
            'tgl'        => $validated['tgl'],
            'catatan'    => $validated['catatan'] ?? null,
            'status'     => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        ActivityLogger::log(
            'create_booking',
            'App\\Models\\Booking',
            $bookingId,
            'Booking di ' . $cafe->nama . ' untuk ' . $validated['num_person'] . ' orang'
        );
        NotificationHelper::bookingStatusChanged(
            Auth::id(),
            'pending',
            $bookingId,
            $cafe->nama
        );

        RateLimiter::hit($throttleKey, 3600);

        return back()->with('success', 'Reservasi berhasil diajukan untuk ' . $validated['num_person'] . ' orang di Meja ' . $table->no_table . '. Silakan menunggu konfirmasi dari pihak cafe.');
    }
}