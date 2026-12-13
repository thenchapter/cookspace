<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class FollowController extends Controller
{
    // Mengirim data ke Google Sheets
    private function sendToSheets(array $data)
    {
        $url = env('COOKSPACE_SHEETS_URL');
        $apiKey = env('COOKSPACE_API_KEY');

        if (!$url || !$apiKey) {
            throw new \Exception('Konfigurasi Google Sheets belum lengkap.');
        }

        $data['api_key'] = $apiKey;

        $response = Http::connectTimeout(20)
            ->timeout(60)
            ->post($url, $data);

        if (!$response->successful()) {
            throw new \Exception('Gagal menghubungi Google Apps Script.');
        }

        $result = $response->json();

        if (
            !is_array($result) ||
            !(($result['success'] ?? false) === true ||
              ($result['status'] ?? '') === 'success')
        ) {
            throw new \Exception(
                $result['message'] ?? 'Permintaan Follow gagal diproses.'
            );
        }

        return $result;
    }

    // Mengikuti anggota
    public function follow($id)
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect()->route('login')
                ->withErrors([
                    'login' => 'Silakan login terlebih dahulu.'
                ]);
        }

        $followerId = session()->get('member_id');

        if ((string) $followerId === (string) $id) {
            return back()->withErrors([
                'follow' => 'Kamu tidak dapat mengikuti akun sendiri.'
            ]);
        }

        try {
            $this->sendToSheets([
                'action' => 'followMember',
                'id_pengikut' => $followerId,
                'id_diikuti' => $id,
            ]);

            return back()->with(
                'success',
                'Berhasil mengikuti anggota.'
            );

        } catch (\Throwable $e) {
            return back()->withErrors([
                'follow' => $e->getMessage()
            ]);
        }
    }

    // Berhenti mengikuti anggota
    public function unfollow($id)
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect()->route('login');
        }

        try {
            $this->sendToSheets([
                'action' => 'unfollowMember',
                'id_pengikut' => session()->get('member_id'),
                'id_diikuti' => $id,
            ]);

            return back()->with(
                'success',
                'Berhasil berhenti mengikuti anggota.'
            );

        } catch (\Throwable $e) {
            return back()->withErrors([
                'follow' => $e->getMessage()
            ]);
        }
    }

    // Menampilkan daftar pengikut
    public function followers($id)
    {
        try {
            $result = $this->sendToSheets([
                'action' => 'getFollowers',
                'id_anggota' => $id,
            ]);

            $members = $result['followers'] ?? [];

            return view('anggota.followers', [
                'members' => $members,
                'memberId' => $id,
                'title' => 'Pengikut',
            ]);

        } catch (\Throwable $e) {
            return back()->withErrors([
                'follow' => $e->getMessage()
            ]);
        }
    }

    // Menampilkan daftar akun yang diikuti
    public function following($id)
    {
        try {
            $result = $this->sendToSheets([
                'action' => 'getFollowing',
                'id_anggota' => $id,
            ]);

            $members = $result['following'] ?? [];

            return view('anggota.following', [
                'members' => $members,
                'memberId' => $id,
                'title' => 'Mengikuti',
            ]);

        } catch (\Throwable $e) {
            return back()->withErrors([
                'follow' => $e->getMessage()
            ]);
        }
    }
}