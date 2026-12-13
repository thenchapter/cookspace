<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Client\Pool;

class NotifikasiController extends Controller
{
    // Mengirim permintaan ke Google Apps Script
    private function sendToSheets(array $data)
    {
        $url = env('COOKSPACE_SHEETS_URL');
        $apiKey = env('COOKSPACE_API_KEY');

        if (!$url || !$apiKey) {
            throw new \Exception('Konfigurasi Google Sheets belum lengkap.');
        }

        $data['api_key'] = $apiKey;

        $response = Http::connectTimeout(8)
            ->timeout(20)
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
                $result['message'] ?? 'Permintaan gagal diproses.'
            );
        }

        return $result;
    }

    // Membaca respons Google Apps Script
    private function getResponseList($response, string $key): array
    {
        if (!$response || !$response->successful()) {
            return [];
        }

        $result = $response->json();

        if (
            !is_array($result) ||
            !(($result['success'] ?? false) === true ||
              ($result['status'] ?? '') === 'success')
        ) {
            return [];
        }

        $items = $result[$key] ?? [];

        return is_array($items) ? $items : [];
    }

    // Menampilkan halaman utama
    public function home()
    {
        $url = env('COOKSPACE_SHEETS_URL');
        $apiKey = env('COOKSPACE_API_KEY');

        $memberId = session()->get('logged_in')
            ? session()->get('member_id')
            : null;

        $cacheKey = 'cookspace_home_' . ($memberId ?: 'guest');

        $homeData = Cache::remember(
            $cacheKey,
            now()->addSeconds(15),
            function () use ($url, $apiKey, $memberId) {

                $data = [
                    'members' => [],
                    'recipes' => [],
                    'challenges' => [],
                    'belumDibaca' => 0,
                ];

                if (!$url || !$apiKey) {
                    return $data;
                }

                try {
                    // Semua permintaan dijalankan bersamaan.
                    $responses = Http::pool(
                        function (Pool $pool) use (
                            $url,
                            $apiKey,
                            $memberId
                        ) {
                            $requests = [
                                'members' => $pool
                                    ->as('members')
                                    ->connectTimeout(8)
                                    ->timeout(20)
                                    ->post($url, [
                                        'action' => 'getMembers',
                                        'api_key' => $apiKey,
                                    ]),

                                'recipes' => $pool
                                    ->as('recipes')
                                    ->connectTimeout(8)
                                    ->timeout(20)
                                    ->post($url, [
                                        'action' => 'getRecipes',
                                        'api_key' => $apiKey,
                                    ]),

                                'challenges' => $pool
                                    ->as('challenges')
                                    ->connectTimeout(8)
                                    ->timeout(20)
                                    ->post($url, [
                                        'action' => 'getChallenges',
                                        'api_key' => $apiKey,
                                    ]),
                            ];

                            if ($memberId) {
                                $requests['notifications'] = $pool
                                    ->as('notifications')
                                    ->connectTimeout(8)
                                    ->timeout(20)
                                    ->post($url, [
                                        'action' => 'getNotifications',
                                        'api_key' => $apiKey,
                                        'id_anggota' => $memberId,
                                    ]);
                            }

                            return $requests;
                        }
                    );

                    // Data anggota
                    $data['members'] = $this->getResponseList(
                        $responses['members'] ?? null,
                        'members'
                    );

                    // Tiga resep pertama
                    $allRecipes = $this->getResponseList(
                        $responses['recipes'] ?? null,
                        'recipes'
                    );

                    $data['recipes'] = collect($allRecipes)
                        ->take(3)
                        ->values()
                        ->all();

                    // Tantangan aktif
                    $allChallenges = $this->getResponseList(
                        $responses['challenges'] ?? null,
                        'challenges'
                    );

                    $data['challenges'] = collect($allChallenges)
                        ->filter(function ($challenge) {
                            return strtolower(
                                trim($challenge['status'] ?? '')
                            ) === 'aktif';
                        })
                        ->values()
                        ->all();

                    // Jumlah notifikasi belum dibaca
                    if ($memberId) {
                        $notifications = $this->getResponseList(
                            $responses['notifications'] ?? null,
                            'notifications'
                        );

                        $data['belumDibaca'] = collect($notifications)
                            ->filter(function ($notification) {
                                return trim(
                                    $notification['status'] ?? ''
                                ) === 'Belum dibaca';
                            })
                            ->count();
                    }

                } catch (\Throwable $e) {
                    \Log::error(
                        'Gagal mengambil data halaman utama Cookspace: ' .
                        $e->getMessage()
                    );
                }

                return $data;
            }
        );

        return view('welcome', [
            'members' => $homeData['members'],
            'recipes' => $homeData['recipes'],
            'challenges' => $homeData['challenges'],
            'belumDibaca' => $homeData['belumDibaca'],
        ]);
    }

    // Menampilkan daftar notifikasi
    public function index()
    {
        if (
            !session()->get('logged_in') ||
            !session()->get('member_id')
        ) {
            return redirect()->route('login');
        }

        try {
            $result = $this->sendToSheets([
                'action' => 'getNotifications',
                'id_anggota' => session()->get('member_id'),
            ]);

            $notifications = $result['notifications'] ?? [];

            $belumDibaca = collect($notifications)
                ->filter(function ($notification) {
                    return trim(
                        $notification['status'] ?? ''
                    ) === 'Belum dibaca';
                })
                ->count();

            return view('notifikasi.index', [
                'notifications' => $notifications,
                'total' => count($notifications),
                'belumDibaca' => $belumDibaca,
            ]);

        } catch (\Throwable $e) {
            return back()->withErrors([
                'notifikasi' => $e->getMessage()
            ]);
        }
    }

    // Menandai notifikasi sudah dibaca
    public function read($id)
    {
        if (
            !session()->get('logged_in') ||
            !session()->get('member_id')
        ) {
            return redirect()->route('login');
        }

        try {
            $this->sendToSheets([
                'action' => 'markNotificationRead',
                'id_notifikasi' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            // Hapus cache halaman utama agar jumlah notifikasi diperbarui.
            Cache::forget(
                'cookspace_home_' . session()->get('member_id')
            );

            return redirect()->route('notifikasi.index')
                ->with('success', 'Notifikasi sudah dibaca.');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'notifikasi' => $e->getMessage()
            ]);
        }
    }
}