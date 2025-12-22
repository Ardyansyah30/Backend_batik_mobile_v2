<?php

namespace App\Http\Controllers;

use App\Models\Batik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Exception;

class BatikController extends Controller
{
    /**
     * Mengambil semua data batik publik dengan URL gambar.
     */
    public function index(): JsonResponse
    {
        try {
            $batiks = Batik::all()->map(function ($batik) {
                $batik->image_url = $batik->path ? Storage::url($batik->path) : null;
                return $batik;
            });

            return response()->json(['batiks' => $batiks]);

        } catch (Exception $e) {
            Log::error('Error saat mengambil data batik: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan server saat mengambil data.'], 500);
        }
    }

    /**
     * Menampilkan riwayat batik user (harus login).
     */
    public function myBatiks(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        try {
            $batiks = $user->batiks()->get()->map(function ($batik) {
                $batik->image_url = Storage::url($batik->path);
                return $batik;
            });

            return response()->json(['batiks' => $batiks]);

        } catch (Exception $e) {
            Log::error('Error saat mengambil riwayat batik: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan server saat mengambil riwayat.'], 500);
        }
    }

    /**
     * Simpan data batik (TANPA LOGIN).
     * Jika user login → user_id disimpan.
     * Jika user tidak login → user_id = null.
     */
    public function store(Request $request): JsonResponse
    {
        Log::info('Permintaan store batik diterima.', $request->all());

        try {
            // Validasi
            $validator = Validator::make($request->all(), [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
                'is_minangkabau_batik' => 'required|in:true,false',
                'batik_name' => 'required_if:is_minangkabau_batik,true|nullable|string|max:255',
                'description' => 'required_if:is_minangkabau_batik,true|nullable|string',
                'origin' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                Log::error('Validasi gagal.', ['errors' => $validator->errors()]);
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Upload gambar
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('batik_images', $filename, 'public');

            if (!$path) {
                return response()->json(['error' => 'Gagal menyimpan file gambar.'], 500);
            }

            // Tentukan jika batik minangkabau
            $isMinangkabau = $request->input('is_minangkabau_batik') === 'true';

            // User ID (null jika tidak login)
            $userId = Auth::check() ? Auth::id() : null;

            // Tentukan isi teks
            $batikName = $isMinangkabau ? $request->input('batik_name') : 'Bukan Batik Minangkabau';
            $description = $isMinangkabau ? $request->input('description') : 'Gambar bukan motif batik Minangkabau.';
            $origin = $isMinangkabau ? $request->input('origin') : 'N/A';

            // Simpan database
            $batik = Batik::create([
                'user_id' => $userId,
                'filename' => $filename,
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'is_minangkabau_batik' => $isMinangkabau,
                'batik_name' => $batikName,
                'description' => $description,
                'origin' => $origin,
            ]);

            $batik->image_url = Storage::url($batik->path);

            return response()->json([
                'message' => 'Batik berhasil disimpan!',
                'data' => $batik
            ], 201);

        } catch (Exception $e) {
            Log::error('Error saat menyimpan batik: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan server.'], 500);
        }
    }

    /**
     * Menampilkan satu data batik.
     */
    public function show(Batik $batik): JsonResponse
    {
        $batik->image_url = Storage::url($batik->path);
        return response()->json(['data' => $batik]);
    }

    /**
     * Hapus batik (HARUS LOGIN).
     */
    public function destroy($id): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $batik = Batik::where('id', $id)->where('user_id', $user->id)->first();

        if (!$batik) {
            return response()->json(['message' => 'Riwayat tidak ditemukan.'], 404);
        }

        try {
            if ($batik->path && Storage::disk('public')->exists($batik->path)) {
                Storage::disk('public')->delete($batik->path);
            }

            $batik->delete();

            return response()->json(['message' => 'Riwayat berhasil dihapus.']);

        } catch (Exception $e) {
            Log::error('Gagal menghapus batik: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal menghapus riwayat.'], 500);
        }
    }

    /**
     * Update batik (HARUS LOGIN).
     */
    public function update(Request $request, Batik $batik): JsonResponse
    {
        try {
            if ($batik->user_id !== Auth::id()) {
                return response()->json(['message' => 'Anda tidak memiliki izin.'], 403);
            }

            $validator = Validator::make($request->all(), [
                'is_minangkabau_batik' => 'sometimes|in:true,false',
                'batik_name' => 'required_if:is_minangkabau_batik,true|nullable|string|max:255',
                'description' => 'required_if:is_minangkabau_batik,true|nullable|string',
                'origin' => 'nullable|string|max:255',
                'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:10240',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            if ($request->hasFile('image')) {
                if ($batik->path && Storage::disk('public')->exists($batik->path)) {
                    Storage::disk('public')->delete($batik->path);
                }

                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('batik_images', $filename, 'public');

                $batik->update([
                    'filename' => $filename,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }

            $batik->update($request->except('image'));
            $batik->image_url = Storage::url($batik->path);

            return response()->json(['message' => 'Batik berhasil diperbarui.', 'data' => $batik]);

        } catch (Exception $e) {
            Log::error('Gagal memperbarui batik: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memperbarui batik.'], 500);
        }
    }

    /**
     * Hapus semua riwayat user (HARUS LOGIN).
     */
    public function deleteAllBatiks(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        try {
            $batiks = $user->batiks()->get();

            if ($batiks->isEmpty()) {
                return response()->json(['message' => 'Tidak ada riwayat.'], 404);
            }

            foreach ($batiks as $batik) {
                if ($batik->path && Storage::disk('public')->exists($batik->path)) {
                    Storage::disk('public')->delete($batik->path);
                }
            }

            $user->batiks()->delete();

            return response()->json(['message' => 'Semua riwayat berhasil dihapus.']);

        } catch (Exception $e) {
            Log::error('Gagal menghapus semua riwayat: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal menghapus semua riwayat.'], 500);
        }
    }
}
