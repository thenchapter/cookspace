<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        if (
            !$request->session()->get('logged_in') ||
            !$request->session()->get('member_id')
        ) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|min:3|max:30|alpha_dash',
            'email' => 'required|email|max:150',
            'bio' => 'nullable|string|max:500',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            $data = [
                'action' => 'updateUser',
                'api_key' => env('COOKSPACE_API_KEY'),
                'id_anggota' => $request->session()->get('member_id'),
                'nama' => $validated['nama'],
                'username' => $validated['username'],
                'email' => strtolower(trim($validated['email'])),
                'bio' => $validated['bio'] ?? '',
            ];

            if ($request->hasFile('foto_profil')) {
                $foto = $request->file('foto_profil');

                $data['foto_profil'] =
                    'data:' . $foto->getMimeType() . ';base64,' .
                    base64_encode(file_get_contents($foto->getRealPath()));
            }

            $response = Http::timeout(60)->post(
                env('COOKSPACE_SHEETS_URL'),
                $data
            );

            if (!$response->successful()) {
                throw new \Exception(
                    'Google Sheets memberikan HTTP ' . $response->status()
                );
            }

            $result = $response->json();

            if (!is_array($result) || !($result['success'] ?? false)) {
                $message = is_array($result)
                    ? ($result['message'] ?? 'Gagal memperbarui profil.')
                    : 'Respons Google Sheets tidak dapat dibaca.';

                return back()
                    ->withErrors(['profile' => $message])
                    ->withInput($request->except('foto_profil'));
            }

            $sessionData = [
                'member_name' => $validated['nama'],
                'member_username' => $validated['username'],
                'member_email' => strtolower(trim($validated['email'])),
                'member_bio' => $validated['bio'] ?? '',
            ];

            if ($request->hasFile('foto_profil')) {
                $sessionData['member_photo'] =
                    $this->getUpdatedProfilePhoto(
                        $request->session()->get('member_id')
                    );
            }

            $request->session()->put($sessionData);

            return redirect()
                ->route('profile.edit')
                ->with('success', 'Profil dan email berhasil diperbarui!');

        } catch (\Throwable $e) {
            return back()
                ->withErrors([
                    'profile' => 'Gagal memperbarui profil: ' . $e->getMessage()
                ])
                ->withInput($request->except('foto_profil'));
        }
    }

    /**
     * Menghapus akun anggota yang sedang login.
     */
    public function destroy(Request $request)
    {
        if (
            !$request->session()->get('logged_in') ||
            !$request->session()->get('member_id')
        ) {
            return redirect()->route('login');
        }

        $request->validate([
            'password' => 'required|string',
        ]);

        try {
            $memberId = trim(
                (string) $request->session()->get('member_id')
            );

            $email = $request->session()->get('member_email');

            if (!$memberId || !$email) {
                throw new \Exception(
                    'Identitas akun tidak ditemukan dalam sesi.'
                );
            }

            // 1. VERIFIKASI AKUN DAN PASSWORD
            $userResponse = Http::timeout(60)->post(
                env('COOKSPACE_SHEETS_URL'),
                [
                    'action' => 'findUser',
                    'api_key' => env('COOKSPACE_API_KEY'),
                    'login' => $email,
                ]
            );

            if (!$userResponse->successful()) {
                throw new \Exception(
                    'Tidak dapat memeriksa akun anggota.'
                );
            }

            $userResult = $userResponse->json();

            if (
                !is_array($userResult) ||
                !($userResult['success'] ?? false)
            ) {
                return back()->withErrors([
                    'delete_account' => 'Data akun tidak dapat diverifikasi.'
                ]);
            }

            $user = $userResult['user'] ?? [];

            if (
                empty($user['id_anggota']) ||
                (string) $user['id_anggota'] !== $memberId
            ) {
                return back()->withErrors([
                    'delete_account' => 'Identitas akun tidak cocok.'
                ]);
            }

            $passwordHash = $user['password_hash'] ?? '';

            if (
                empty($passwordHash) ||
                !Hash::check($request->password, $passwordHash)
            ) {
                return back()->withErrors([
                    'delete_account' => 'Kata sandi yang kamu masukkan salah.'
                ]);
            }

            // 2. PANGGIL PENGHAPUSAN AKUN DI APPS SCRIPT
            $deleteResponse = Http::timeout(120)->post(
                env('COOKSPACE_SHEETS_URL'),
                [
                    'action' => 'deleteAccount',
                    'api_key' => env('COOKSPACE_API_KEY'),
                    'id_anggota' => $memberId,
                ]
            );

            if (!$deleteResponse->successful()) {
                throw new \Exception(
                    'Gagal menghubungi layanan penghapusan akun.'
                );
            }

            $deleteResult = $deleteResponse->json();

            if (
                !is_array($deleteResult) ||
                !($deleteResult['success'] ?? false)
            ) {
                return back()->withErrors([
                    'delete_account' => is_array($deleteResult)
                        ? ($deleteResult['message'] ?? 'Akun gagal dihapus.')
                        : 'Respons penghapusan tidak dapat dibaca.'
                ]);
            }

            // 3. VERIFIKASI LAPORAN PENGHAPUSAN
            $deleted = $deleteResult['deleted'] ?? null;

            if (!is_array($deleted)) {
                return back()->withErrors([
                    'delete_account' =>
                        'Laporan penghapusan tidak ditemukan. ' .
                        'Periksa deployment Apps Script.'
                ]);
            }

            // Pastikan anggota benar-benar dilaporkan terhapus.
            if (
                !isset($deleted['Anggota']) ||
                (int) $deleted['Anggota'] !== 1
            ) {
                return back()->withErrors([
                    'delete_account' =>
                        'Penghapusan akun tidak terverifikasi. ' .
                        'Data anggota belum dapat dipastikan terhapus.'
                ]);
            }

            // Pastikan laporan penghapusan notifikasi tersedia.
            if (
                !isset($deleted['Notifikasi']) ||
                !is_numeric($deleted['Notifikasi']) ||
                (int) $deleted['Notifikasi'] < 0
            ) {
                return back()->withErrors([
                    'delete_account' =>
                        'Laporan penghapusan notifikasi tidak ditemukan.'
                ]);
            }

            // Pastikan ID anggota pada hasil sesuai dengan akun.
            if (
                !isset($deleteResult['id_anggota']) ||
                (string) $deleteResult['id_anggota'] !== $memberId
            ) {
                return back()->withErrors([
                    'delete_account' =>
                        'Identitas hasil penghapusan tidak cocok.'
                ]);
            }

            // 4. HAPUS SESI SETELAH HASIL TERVERIFIKASI
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')
                ->with(
                    'success',
                    'Akun Cookspace berhasil dihapus.'
                );

        } catch (\Throwable $e) {
            return back()->withErrors([
                'delete_account' =>
                    'Penghapusan akun gagal: ' . $e->getMessage()
            ]);
        }
    }

    private function getUpdatedProfilePhoto($memberId)
    {
        $response = Http::timeout(60)->post(
            env('COOKSPACE_SHEETS_URL'),
            [
                'action' => 'getUser',
                'api_key' => env('COOKSPACE_API_KEY'),
                'id_anggota' => $memberId,
            ]
        );

        $result = $response->json();

        if (
            is_array($result) &&
            ($result['success'] ?? false) &&
            !empty($result['user']['foto_profil'])
        ) {
            return $result['user']['foto_profil'];
        }

        return session('member_photo', '');
    }
}