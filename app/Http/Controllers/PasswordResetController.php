<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    /**
     * Konstanta: masa aktif token reset (menit).
     */
    protected const TOKEN_TTL_MINUTES = 30;

    /**
     * Tampilkan form "Lupa Password".
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Proses permintaan reset link.
     *
     * Karena sistem tidak memiliki mail server di mode demo,
     * kita TETAP mengikuti best practice (token di tabel password_reset_tokens)
     * tapi untuk development token juga ditampilkan di session flash agar
     * developer bisa langsung mengujinya.
     */
    public function sendResetLink(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $request->validate([
            'email' => 'required|email|max:255',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        // Throttle: 3 permintaan per 10 menit per email
        $throttleKey = 'password-reset|' . strtolower($request->email);
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak permintaan. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $user = DB::table('users')->where('email', $request->email)->first();

        // Untuk mencegah email enumeration, SELALU tampilkan pesan sukses
        // meskipun user tidak ditemukan.
        if ($user) {
            $token = Str::random(64);

            // Hapus token lama untuk email ini
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            // Insert token baru
            DB::table('password_reset_tokens')->insert([
                'email'      => $request->email,
                'token'      => Hash::make($token),
                'created_at' => now(),
            ]);

            // Untuk development/demo: simpan plain token di session agar
            // bisa langsung dites. Di production, kirim via email.
            session()->flash('dev_token', $token);
            session()->flash('dev_email', $request->email);
        }

        RateLimiter::hit($throttleKey, 600);

        return back()->with('status', 'Jika email terdaftar, link reset password telah dikirim. Silakan cek email Anda (atau lihat pesan di bawah ini pada mode demo).');
    }

    /**
     * Tampilkan form reset password dengan token.
     */
    public function showResetForm(Request $request, $token)
    {
        $email = $request->query('email');

        if (! $email) {
            abort(404, 'Token tidak valid.');
        }

        $tokenData = $this->getValidToken($email, $token);

        if (! $tokenData) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Token tidak valid atau sudah kadaluarsa. Silakan minta link baru.']);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    /**
     * Proses reset password.
     */
    public function reset(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $request->validate([
            'email'    => 'required|email|max:255',
            'token'    => 'required|string',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.regex'     => 'Password baru harus mengandung huruf besar, huruf kecil, dan angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $tokenData = $this->getValidToken($validated['email'], $validated['token']);

        if (! $tokenData) {
            throw ValidationException::withMessages([
                'email' => 'Token tidak valid atau sudah kadaluarsa. Silakan minta link baru.',
            ]);
        }

        // Update password user
        DB::table('users')->where('email', $validated['email'])->update([
            'password'   => Hash::make($validated['password']),
            'updated_at' => now(),
        ]);

        // Hapus token (sekali pakai)
        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru Anda.');
    }

    /**
     * Cari token yang valid (belum kadaluarsa & cocok dengan hash).
     */
    protected function getValidToken(string $email, string $token): ?object
    {
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record) {
            return null;
        }

        // Cek kadaluarsa
        $created = \Carbon\Carbon::parse($record->created_at);
        if ($created->lt(now()->subMinutes(self::TOKEN_TTL_MINUTES))) {
            // Hapus token kadaluarsa
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return null;
        }

        // Verifikasi hash cocok
        if (! Hash::check($token, $record->token)) {
            return null;
        }

        return $record;
    }
}