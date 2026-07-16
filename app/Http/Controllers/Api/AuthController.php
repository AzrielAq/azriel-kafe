<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * REST API Authentication Controller
 * ----------------------------------
 * Endpoint token-based auth dengan Laravel Sanctum.
 * HP client bisa pakai token ini di header:
 *   Authorization: Bearer <token>
 *
 * Token disimpan di table `personal_access_tokens` dan bisa di-revoke
 * via endpoint /auth/logout atau dari dashboard user (Sanctum).
 */
class AuthController extends Controller
{
    /**
     * POST /api/auth/login
     * Body: { email, password, device_name? }
     * Returns: { user, token, token_type, expires_at }
     */
    public function login(Request $request): JsonResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $credentials = $request->validate([
            'email'       => 'required|email|max:255',
            'password'    => 'required|string|min:1',
            'device_name' => 'nullable|string|max:100',
        ]);

        // Throttle 5 percobaan / menit / IP + email
        $throttleKey = strtolower($credentials['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'message' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ], 429);
        }

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'message' => 'Email atau password salah.',
                'errors'  => ['email' => ['Email atau password salah.']],
            ], 422);
        }

        if ($user->status === 'suspended') {
            return response()->json([
                'message' => 'Akun Anda telah disuspend oleh Admin. Hubungi customer service.',
            ], 403);
        }

        RateLimiter::clear($throttleKey);

        // Defensive: status null → set 'active'
        if (empty($user->status)) {
            $user->status = 'active';
            $user->save();
        }

        $deviceName = $credentials['device_name']
            ?? $request->userAgent()
            ?? 'unknown-device';

        // Create Sanctum token (expired setelah 30 hari, bisa di-refresh)
        $token = $user->createToken(
            $deviceName,
            ['*'],                  // abilities penuh
            now()->addDays(30)      // expired 30 hari
        );

        return response()->json([
            'message'    => 'Login berhasil.',
            'token'      => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->accessToken->expires_at?->toIso8601String(),
            'user'       => [
                'id'        => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role'      => $user->role,
                'status'    => $user->status,
                'cafe_id'   => $user->cafe_id,
                'created_at'=> $user->created_at,
            ],
        ]);
    }

    /**
     * POST /api/auth/register
     * Body: { name, email, password, password_confirmation, role?, invite_code? }
     * role default: user. Kalau punya invite_code valid → karyawan.
     * Returns: { user, token }
     */
    public function register(Request $request): JsonResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $throttleKey = 'register|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'message' => "Terlalu banyak percobaan registrasi. Coba lagi dalam {$seconds} detik.",
            ], 429);
        }

        $allowedRoles = ['user', 'vendor'];
        $inviteCode   = trim((string) $request->input('invite_code', ''));
        $cafeIdBind   = null;
        $employeeCode = null;

        if ($inviteCode !== '') {
            $validInvites = [
                'KARYAWAN2026' => [
                    'cafe_id' => DB::table('cafe')->where('status', 'approved')->value('id'),
                    'role'    => 'karyawan',
                ],
            ];

            if (! isset($validInvites[$inviteCode])) {
                return response()->json([
                    'message' => 'Kode undangan tidak valid.',
                    'errors'  => ['invite_code' => ['Kode undangan tidak valid.']],
                ], 422);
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
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
            'role'        => ['nullable', Rule::in($allowedRoles)],
            'invite_code' => 'nullable|string|max:50',
        ], [
            'name.regex'         => 'Nama hanya boleh berisi huruf, spasi, titik, strip, dan apostrof.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.regex'     => 'Password harus mengandung huruf besar, huruf kecil, dan angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $finalRole = $validated['role'] ?? 'user';
        if ($inviteCode !== '' && isset($validInvites[$inviteCode])) {
            $finalRole  = 'karyawan';
            $cafeIdBind = $validInvites[$inviteCode]['cafe_id'];
        }

        $user = User::create([
            'name'          => trim($validated['name']),
            'email'         => strtolower(trim($validated['email'])),
            'password'      => Hash::make($validated['password']),
            'role'          => $finalRole,
            'status'        => 'active',
            'cafe_id'       => $cafeIdBind,
            'employee_code' => $employeeCode,
        ]);

        RateLimiter::clear($throttleKey);

        $deviceName = $request->input('device_name')
            ?? $request->userAgent()
            ?? 'unknown-device';

        $token = $user->createToken($deviceName, ['*'], now()->addDays(30));

        return response()->json([
            'message'    => 'Registrasi berhasil.',
            'token'      => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->accessToken->expires_at?->toIso8601String(),
            'user'       => [
                'id'        => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role'      => $user->role,
                'status'    => $user->status,
                'cafe_id'   => $user->cafe_id,
            ],
        ], 201);
    }

    /**
     * POST /api/auth/logout
     * Header: Authorization: Bearer <token>
     * Revoke current access token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil. Token sudah di-revoke.',
        ]);
    }

    /**
     * POST /api/auth/logout-all
     * Revoke semua token user (logout dari semua device).
     */
    public function logoutAll(Request $request): JsonResponse
    {
        $deleted = $request->user()->tokens()->delete();

        return response()->json([
            'message' => "Berhasil logout dari {$deleted} device.",
        ]);
    }

    /**
     * GET /api/auth/me
     * Ambil profil user yang sedang login (berdasarkan token).
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'user' => [
                'id'        => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role'      => $user->role,
                'status'    => $user->status,
                'cafe_id'   => $user->cafe_id,
                'employee_code' => $user->employee_code,
                'created_at'=> $user->created_at,
            ],
        ]);
    }

    /**
     * POST /api/auth/refresh
     * Generate token baru & revoke yang lama. Berguna setelah 30 hari.
     */
    public function refresh(Request $request): JsonResponse
    {
        $user        = $request->user();
        $oldToken    = $user->currentAccessToken();
        $deviceName  = $oldToken->name;

        $oldToken->delete();

        $newToken = $user->createToken($deviceName, ['*'], now()->addDays(30));

        return response()->json([
            'message'    => 'Token berhasil di-refresh.',
            'token'      => $newToken->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $newToken->accessToken->expires_at?->toIso8601String(),
        ]);
    }
}
