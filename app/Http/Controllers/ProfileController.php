<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil user (customer).
     */
    public function index()
    {
        $user = Auth::user();

        // Statistik pesanan user
        $stats = [
            'total'     => DB::table('transaksi')->where('cust_id', $user->id)->count(),
            'selesai'   => DB::table('transaksi')->where('cust_id', $user->id)->where('status', 'Selesai')->count(),
            'aktif'     => DB::table('transaksi')->where('cust_id', $user->id)->whereIn('status', ['Masuk', 'Dibayar', 'Diproses', 'Siap Diambil'])->count(),
            'komplain'  => DB::table('transaksi')->where('cust_id', $user->id)->where('status', 'Komplain')->count(),
            'total_belanja' => DB::table('transaksi')->where('cust_id', $user->id)->where('status', 'Selesai')->sum('total_harga'),
        ];

        return view('profil.index', compact('user', 'stats'));
    }

    /**
     * Update informasi dasar user (nama & email).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        // Throttle update profil: 10x per 5 menit
        $throttleKey = 'profile-update|' . $user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            throw ValidationException::withMessages([
                'name' => 'Terlalu banyak percobaan update. Coba lagi nanti.',
            ]);
        }

        $validated = $request->validate([
            'name'  => 'required|string|min:2|max:100|regex:/^[\pL\s\.\-\']+$/u',
            'email' => [
                'required', 'string', 'email:rfc', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'name.regex'   => 'Nama hanya boleh berisi huruf, spasi, titik, strip, dan apostrof.',
            'name.min'     => 'Nama minimal 2 karakter.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        DB::table('users')->where('id', $user->id)->update([
            'name'       => trim($validated['name']),
            'email'      => strtolower(trim($validated['email'])),
            'updated_at' => now(),
        ]);

        RateLimiter::hit($throttleKey, 300);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Ganti password.
     * Validasi password lama untuk keamanan.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $throttleKey = 'password-change|' . $user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'current_password' => 'Terlalu banyak percobaan. Coba lagi dalam beberapa menit.',
            ]);
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password'         => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'different:current_password',
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.min'             => 'Password baru minimal 8 karakter.',
            'password.regex'           => 'Password baru harus mengandung huruf besar, huruf kecil, dan angka.',
            'password.confirmed'       => 'Konfirmasi password baru tidak cocok.',
            'password.different'       => 'Password baru harus berbeda dengan password lama.',
        ]);

        // Verifikasi password lama
        if (! Hash::check($validated['current_password'], $user->password)) {
            RateLimiter::hit($throttleKey, 300);
            throw ValidationException::withMessages([
                'current_password' => 'Password lama salah.',
            ]);
        }

        DB::table('users')->where('id', $user->id)->update([
            'password'   => Hash::make($validated['password']),
            'updated_at' => now(),
        ]);

        RateLimiter::clear($throttleKey);

        // Regenerate session untuk keamanan (session fixation prevention)
        $request->session()->regenerate();

        return back()->with('success', 'Password berhasil diubah. Silakan gunakan password baru saat login berikutnya.');
    }
}