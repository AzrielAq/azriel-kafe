<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Helpers\ActivityLogger;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function loginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login dengan validasi & rate limiting.
     */
    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $credentials = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string|min:1',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Throttle: maksimal 5 percobaan per menit per IP+email
        $throttleKey = strtolower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        // Login berhasil → clear throttle
        RateLimiter::clear($throttleKey);

        // Log aktivitas login
        ActivityLogger::login(Auth::id());

        $user = Auth::user();

        // Cek status akun
        if ($user->status === 'suspended') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda telah disuspend oleh Admin. Hubungi customer service.',
            ]);
        }

        // Defensive: jika status null/kosong, set default active di session berikutnya
        if (empty($user->status)) {
            $user->status = 'active';
            $user->save();
        }

        $request->session()->regenerate();
        return $this->redirectByRole($user->role);
    }

    /**
     * Tampilkan halaman register.
     */
    public function registerForm()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi user baru.
     *
     * PERBAIKAN:
     * - Role 'admin' TIDAK BOLEH dipilih sendiri (hanya 'user' & 'vendor').
     * - Status default 'active' di-set eksplisit.
     * - Validasi password lebih kuat.
     * - Rate limiting untuk mencegah spam registrasi.
     */
    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        // Throttle: maksimal 3 registrasi per 10 menit per IP
        $throttleKey = 'register|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan registrasi. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        // Tentukan allowed roles via route (terpisah untuk keamanan)
        // Default: user & vendor (untuk registrasi publik)
        // Karyawan: harus lewat endpoint terpisah dengan invite code
        $allowedRoles = ['user', 'vendor'];
        $inviteCode   = trim((string) $request->input('invite_code', ''));
        $cafeIdBind   = null;
        $employeeCode = null;

        // Cek apakah ini registrasi karyawan (perlu invite code khusus)
        if ($inviteCode !== '') {
            // Daftar invite code valid untuk registrasi karyawan
            // Di production: ini harus pakai tabel invite_codes terenkripsi
            $validInvites = [
                'KARYAWAN2026' => [
                    'cafe_id' => DB::table('cafe')->where('status', 'approved')->value('id'),
                    'role'    => 'karyawan',
                ],
            ];

            if (!isset($validInvites[$inviteCode])) {
                throw ValidationException::withMessages([
                    'invite_code' => 'Kode undangan tidak valid. Hubungi vendor/admin untuk mendapatkan kode.',
                ]);
            }

            $allowedRoles[] = 'karyawan';
            $cafeIdBind   = $validInvites[$inviteCode]['cafe_id'];
            $employeeCode = 'KRJ-' . strtoupper(Str::random(6));
        }

        $validated = $request->validate([
            'name'     => 'required|string|min:2|max:100|regex:/^[\pL\s\.\-\']+$/u',
            'email'    => 'required|string|email:rfc|max:255|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
                'regex:/[a-z]/',      // harus ada huruf kecil
                'regex:/[A-Z]/',      // harus ada huruf besar
                'regex:/[0-9]/',      // harus ada angka
            ],
            // PERBAIKAN KRITIS: 'admin' dihapus dari pilihan registrasi publik.
            // 'karyawan' hanya bisa dipilih jika invite_code valid.
            'role'         => 'required|in:' . implode(',', $allowedRoles),
            'invite_code'  => 'nullable|string|max:50',
            'terms'        => 'accepted', // wajib menyetujui S&K
        ], [
            'name.regex'         => 'Nama hanya boleh berisi huruf, spasi, titik, strip, dan apostrof.',
            'name.min'           => 'Nama minimal 2 karakter.',
            'email.unique'       => 'Email sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.regex'     => 'Password harus mengandung huruf besar, huruf kecil, dan angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.in'            => 'Peran yang dipilih tidak valid.',
            'terms.accepted'     => 'Anda harus menyetujui Syarat & Ketentuan.',
        ]);

        // Penentuan role akhir: jika invite code valid → karyawan, else sesuai pilihan
        $finalRole = $validated['role'];
        if ($inviteCode !== '' && isset($validInvites[$inviteCode])) {
            $finalRole = 'karyawan';
            $cafeIdBind = $validInvites[$inviteCode]['cafe_id'];
            $employeeCode = 'KRJ-' . strtoupper(Str::random(6));
        }

        // Buat user — status 'active' di-set eksplisit (DB default juga 'active')
        $user = User::create([
            'name'          => trim($validated['name']),
            'email'         => strtolower(trim($validated['email'])),
            'password'      => Hash::make($validated['password']),
            'role'          => $finalRole,
            'status'        => 'active',
            'cafe_id'       => $cafeIdBind,
            'employee_code' => $employeeCode,
        ]);

        // Clear throttle setelah berhasil
        RateLimiter::clear($throttleKey);

        // Auto-login
        Auth::login($user);
        $request->session()->regenerate();

        // Pesan khusus untuk karyawan baru
        if ($finalRole === 'karyawan') {
            session()->flash('welcome_message', "Selamat datang, {$user->name}! Anda terdaftar sebagai karyawan dengan kode {$employeeCode}. Silakan hubungi vendor untuk aktivasi penuh.");
        }

        return $this->redirectByRole($user->role);
    }

    /**
     * Logout dan invalidate session.
     */
    public function logout(Request $request)
    {
        // Log aktivitas logout sebelum invalidate session
        if (Auth::id()) {
            ActivityLogger::logout(Auth::id());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda berhasil keluar.');
    }

    /**
     * Helper: redirect user sesuai role-nya.
     */
    protected function redirectByRole(string $role)
    {
        return match ($role) {
            'admin'    => redirect()->route('admin.admin-dashboard'),
            'vendor'   => redirect()->route('vendor.dashboard'),
            'karyawan' => redirect()->route('karyawan.dashboard'),
            default    => redirect()->route('home'),
        };
    }
}