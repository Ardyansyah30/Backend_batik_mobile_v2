<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; // Tambahkan ini untuk fungsi login/logout

class AuthController extends Controller
{
    /**
     * Handle user registration.
     * Endpoint: POST /api/register
     */
    public function register(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. Buat token autentikasi (opsional, jika Anda ingin user langsung login setelah register)
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Kirim respons berhasil
        return response()->json([
            'message' => 'Registrasi berhasil.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user, // Mengirimkan data user
        ], 201);
    }

    /**
     * Handle user login.
     * Endpoint: POST /api/login
     */
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // 2. Coba autentikasi user
        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // 3. Ambil user yang terautentikasi
        $user = Auth::user();

        // 4. Hapus token lama user (opsional, untuk keamanan)
        $user->tokens()->delete();

        // 5. Buat token baru
        $token = $user->createToken('auth_token')->plainTextToken;

        // 6. Kirim respons berhasil
        return response()->json([
            'message' => 'Login berhasil!',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user, // Mengirimkan data user
        ], 200);
    }

    /**
     * Handle user logout.
     * Endpoint: POST /api/logout
     */
    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan user
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil!'], 200);
    }

    /**
     * Mengirim kode reset password ke email pengguna.
     * Endpoint: POST /api/forgot-password
     */
    public function forgotPassword(Request $request)
    {
        // 1. Validasi email
        $request->validate(['email' => 'required|email']);

        $email = $request->email;

        // 2. Periksa apakah email ada di database
        $user = User::where('email', $email)->first();
        if (!$user) {
            // Kirim respons sukses palsu untuk mencegah enumerasi email
            return response()->json(['message' => 'Jika email Anda terdaftar, kami telah mengirimkan kode reset password.'], 200);
        }

        // 3. Hapus token lama yang mungkin ada
        DB::table('password_resets')->where('email', $email)->delete();

        // 4. Buat token baru (misalnya 6 digit angka)
        $token = Str::random(6); // atau rand(100000, 999999) jika ingin angka saja

        // 5. Simpan token ke tabel 'password_resets'
        DB::table('password_resets')->insert([
            'email' => $email,
            'token' => $token,
            'created_at' => now(),
        ]);

        // 6. Kirim token ke email pengguna
        // Catatan: Anda perlu mengonfigurasi Mail di Laravel terlebih dahulu (file .env dan config/mail.php).
        Mail::raw("Kode reset password Anda adalah: $token", function ($message) use ($email) {
            $message->to($email)->subject('Kode Reset Password');
        });

        return response()->json(['message' => 'Kode reset password telah dikirimkan ke email Anda.'], 200);
    }

    /**
     * Memproses reset password dengan token yang diberikan.
     * Endpoint: POST /api/reset-password
     */
    public function resetPassword(Request $request)
    {
        // 1. Validasi semua input
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $email = $request->email;
        $token = $request->token;

        // 2. Cari token di database
        $passwordReset = DB::table('password_resets')
            ->where('email', $email)
            ->where('token', $token)
            ->first();

        // 3. Periksa token
        if (!$passwordReset) {
            throw ValidationException::withMessages([
                'token' => ['Kode reset tidak valid.'],
            ]);
        }

        // 4. Periksa apakah token sudah kedaluwarsa (misalnya 60 menit)
        if (Carbon::parse($passwordReset->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_resets')->where('email', $email)->delete();
            throw ValidationException::withMessages([
                'token' => ['Kode reset sudah kedaluwarsa.'],
            ]);
        }

        // 5. Perbarui password pengguna
        $user = User::where('email', $email)->first();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // 6. Hapus token dari database agar tidak bisa digunakan lagi
        DB::table('password_resets')->where('email', $email)->delete();

        return response()->json(['message' => 'Password berhasil diubah.'], 200);
    }
}