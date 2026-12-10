<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        // Field "username" dan "email" diterima sebagai alias dari "login".
        $data = Validator::make([
            'login' => $request->input('login') ?? $request->input('username') ?? $request->input('email'),
            'password' => $request->input('password'),
        ], [
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'login.string' => 'Username atau email harus berupa teks.',
            'login.max' => 'Username atau email maksimal 150 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
        ])->validate();

        // Kunci sama dengan login web: percobaan gagal di web dan API dihitung bersama.
        $kunci = Str::lower($data['login']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return ApiResponse::galat("Terlalu banyak percobaan masuk. Coba lagi dalam {$detik} detik.", 429, null, ['Retry-After' => $detik]);
        }

        $kolom = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        // validate() memeriksa Hash::check di dalam Timebox: waktu respons tidak membedakan akun ada/tidak ada.
        // Tidak membuat sesi; API memakai token.
        $guard = Auth::guard('web');
        if (! $guard->validate([$kolom => $data['login'], 'password' => $data['password']])) {
            RateLimiter::hit($kunci, 60);

            return ApiResponse::galat('Username/email atau kata sandi salah.', 401);
        }
        RateLimiter::clear($kunci);

        /** @var User $user */
        $user = $guard->getLastAttempted();
        // Masa berlaku token diatur oleh config sanctum.expiration (menit).
        $token = $user->createToken('mobile')->plainTextToken;

        return ApiResponse::sukses('Berhasil masuk.', [
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => self::dataUser($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        // Hanya token yang sedang dipakai; token lain milik user yang sama tetap berlaku.
        $request->user()->currentAccessToken()->delete();

        return ApiResponse::sukses('Berhasil keluar.', null);
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::sukses('Data pengguna.', self::dataUser($request->user()));
    }

    public static function dataUser(User $user): array
    {
        $pd = $user->perangkatDaerah;

        return [
            'id' => $user->id,
            'nama' => $user->nama,
            'username' => $user->username,
            'email' => $user->email,
            'peran' => $user->peran,
            'perangkat_daerah' => $pd ? ['id' => $pd->id, 'nama' => $pd->nama, 'kode' => $pd->kode] : null,
        ];
    }
}
