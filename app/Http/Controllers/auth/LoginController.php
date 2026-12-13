<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        try {
            $response = Http::timeout(30)
                ->acceptJson()
                ->post(env('COOKSPACE_SHEETS_URL'), [
                    'action' => 'findUser',
                    'api_key' => env('COOKSPACE_API_KEY'),
                    'login' => $validated['login'],
                ]);

            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                !($result['success'] ?? false)
            ) {
                return back()
                    ->withErrors([
                        'login' => 'Email atau username tidak ditemukan.',
                    ])
                    ->withInput($request->only('login'));
            }

            $user = $result['user'] ?? null;

            if (
                !$user ||
                !Hash::check(
                    $validated['password'],
                    $user['password_hash'] ?? ''
                )
            ) {
                return back()
                    ->withErrors([
                        'login' => 'Password yang kamu masukkan salah.',
                    ])
                    ->withInput($request->only('login'));
            }

            // Perbarui session setelah login berhasil
            $request->session()->regenerate();

            // Ambil URL foto profil dari Google Sheets
            $fotoProfil = $user['foto_profil'] ?? '';

            if (is_string($fotoProfil)) {
                $fotoProfil = trim($fotoProfil);
            } else {
                $fotoProfil = '';
            }

            // Simpan data anggota ke session
            $request->session()->put([
                'logged_in' => true,
                'member_id' => $user['id_anggota'],
                'member_name' => $user['nama'],
                'member_username' => $user['username'],
                'member_email' => $user['email'],
                'member_photo' => $fotoProfil,
                'foto_profil' => $fotoProfil,
                'member_bio' => $user['bio'] ?? '',
            ]);

            // Catat ID anggota untuk pemeriksaan notifikasi
            Log::info('Cookspace login berhasil', [
                'member_id' => $user['id_anggota'],
                'member_name' => $user['nama'],
            ]);

            return redirect('/')
                ->with(
                    'success',
                    'Selamat datang di Cookspace, ' . $user['nama'] . '!'
                );

        } catch (\Throwable $e) {

            Log::error('Login Cookspace gagal: ' . $e->getMessage());

            return back()
                ->withErrors([
                    'login' => 'Terjadi kesalahan saat menghubungi Google Sheets.',
                ])
                ->withInput($request->only('login'));
        }
    }

    public function destroy(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Kamu berhasil keluar dari Cookspace.');
    }
}