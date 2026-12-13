<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Pool;

class KomunitasController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER: KONEKSI GOOGLE SHEETS
    |--------------------------------------------------------------------------
    */

    private function sheetsRequest(array $data)
    {
        return Http::connectTimeout(10)
            ->timeout(25)
            ->post(
                env('COOKSPACE_SHEETS_URL'),
                array_merge([
                    'api_key' => env('COOKSPACE_API_KEY'),
                ], $data)
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: FORMAT URL FOTO GOOGLE DRIVE
    |--------------------------------------------------------------------------
    */

    private function formatFotoUrl($foto)
    {
        if (empty($foto) || !is_string($foto)) {
            return null;
        }

        $foto = trim($foto);

        if (filter_var($foto, FILTER_VALIDATE_URL)) {
            if (preg_match('/\/file\/d\/([^\/?]+)/', $foto, $match)) {
                return 'https://drive.google.com/thumbnail?id='
                    . $match[1] . '&sz=w1200';
            }

            if (
                str_contains($foto, 'drive.google.com') &&
                preg_match('/[?&]id=([^&]+)/', $foto, $match)
            ) {
                return 'https://drive.google.com/thumbnail?id='
                    . $match[1] . '&sz=w1200';
            }

            return $foto;
        }

        return 'https://drive.google.com/thumbnail?id='
            . $foto . '&sz=w1200';
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: MENYIAPKAN DATA FOTO
    |--------------------------------------------------------------------------
    */

    private function prepareFotoData(array $data): array
    {
        // Foto komunitas atau foto postingan.
        $postPhotoKeys = [
            'foto',
            'Foto',
            'foto_komunitas',
            'Foto_Komunitas',
            'foto_postingan',
            'Foto_Postingan',
        ];

        foreach ($postPhotoKeys as $key) {
            if (!empty($data[$key])) {
                $url = $this->formatFotoUrl($data[$key]);

                if ($url) {
                    $data['foto'] = $url;
                    $data['Foto'] = $url;
                    break;
                }
            }
        }

        // Foto profil diproses terpisah.
        $profilePhoto = $data['foto_profil']
            ?? $data['Foto_Profil']
            ?? null;

        if (!empty($profilePhoto)) {
            $profileUrl = $this->formatFotoUrl($profilePhoto);

            $data['foto_profil'] = $profileUrl;
            $data['Foto_Profil'] = $profileUrl;
        }

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: MENGUBAH DATA MENJADI ARRAY
    |--------------------------------------------------------------------------
    */

    private function prepareListFoto($items): array
    {
        if (!is_array($items)) {
            return [];
        }

        foreach ($items as $index => $item) {
            if (is_array($item)) {
                $items[$index] = $this->prepareFotoData($item);
            }
        }

        return $items;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: MEMERIKSA LOGIN
    |--------------------------------------------------------------------------
    */

    private function checkLogin()
    {
        return session()->get('logged_in')
            && session()->get('member_id');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: MENGAMBIL DATA FOLLOW ANGGOTA
    |--------------------------------------------------------------------------
    */

    private function prepareFollowData(array $members): array
    {
        $currentMemberId = (string) session()->get('member_id', '');

        foreach ($members as $index => $member) {
            $memberId = (string) ($member['id_anggota'] ?? '');

            $members[$index]['total_followers'] = 0;
            $members[$index]['total_following'] = 0;
            $members[$index]['is_following'] = false;

            if ($memberId === '') {
                continue;
            }

            try {
                $statsResponse = $this->sheetsRequest([
                    'action' => 'getFollowStats',
                    'id_anggota' => $memberId,
                ]);

                $statsResult = $statsResponse->json();

                if (
                    $statsResponse->successful() &&
                    is_array($statsResult) &&
                    !empty($statsResult['success'])
                ) {
                    $members[$index]['total_followers'] =
                        (int) ($statsResult['total_followers'] ?? 0);

                    $members[$index]['total_following'] =
                        (int) ($statsResult['total_following'] ?? 0);
                }

                if (
                    $currentMemberId !== '' &&
                    $currentMemberId !== $memberId
                ) {
                    $statusResponse = $this->sheetsRequest([
                        'action' => 'getFollowStatus',
                        'id_pengikut' => $currentMemberId,
                        'id_diikuti' => $memberId,
                    ]);

                    $statusResult = $statusResponse->json();

                    if (
                        $statusResponse->successful() &&
                        is_array($statusResult) &&
                        !empty($statusResult['success'])
                    ) {
                        $members[$index]['is_following'] =
                            (bool) ($statusResult['is_following'] ?? false);
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $members;
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN DAFTAR KOMUNITAS
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $communities = [];

        try {
            $response = $this->sheetsRequest([
                'action' => 'getCommunities',
            ]);

            $result = $response->json();

            if (
                $response->successful() &&
                is_array($result) &&
                !empty($result['success'])
            ) {
                $communities = $this->prepareListFoto(
                    $result['communities'] ?? []
                );
            } else {
                return view('komunitas.index', compact('communities'))
                    ->with(
                        'error',
                        $result['message'] ?? 'Gagal mengambil data komunitas.'
                    );
            }
        } catch (\Throwable $e) {
            return view('komunitas.index', compact('communities'))
                ->with('error', 'Tidak dapat terhubung ke Google Sheets.');
        }

        return view('komunitas.index', compact('communities'));
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN FORM BUAT KOMUNITAS
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('komunitas.create');
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN KOMUNITAS
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        if (!$this->checkLogin()) {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_komunitas' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:2000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            $data = [
                'action' => 'createCommunity',
                'id_pembuat' => session()->get('member_id'),
                'nama_komunitas' => $request->nama_komunitas,
                'kategori' => $request->kategori,
                'deskripsi' => $request->deskripsi,
            ];

            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');

                $data['foto'] = [
                    'base64' => base64_encode(
                        file_get_contents($foto->getRealPath())
                    ),
                    'mime_type' => $foto->getMimeType(),
                ];
            }

            $response = $this->sheetsRequest($data);
            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        $result['message'] ?? 'Komunitas gagal disimpan.'
                    );
            }

            return redirect()
                ->route('komunitas.index')
                ->with('success', 'Komunitas berhasil dibuat.');

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi kesalahan saat menghubungkan ke Google Sheets.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN DETAIL KOMUNITAS
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        try {
            // Mengambil detail komunitas.
            $response = $this->sheetsRequest([
                'action' => 'getCommunityDetail',
                'id_komunitas' => $id,
                'id_anggota' => session()->get('member_id', ''),
            ]);

            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return redirect()
                    ->route('komunitas.index')
                    ->with(
                        'error',
                        $result['message'] ?? 'Gagal mengambil detail komunitas.'
                    );
            }

            $community = $result['community'] ?? [];
            $members = $result['members'] ?? [];
            $joined = $result['joined'] ?? false;

            $community = $this->prepareFotoData($community);
            $members = $this->prepareListFoto($members);

            $currentMemberId = (string) session()->get('member_id', '');

            // Nilai awal Follow.
            foreach ($members as $index => $member) {
                $members[$index]['total_followers'] = 0;
                $members[$index]['total_following'] = 0;
                $members[$index]['is_following'] = false;
            }

            /*
             * Ambil data Follow secara paralel.
             * Ini menghindari permintaan satu per satu yang terlalu lama.
             */
            $requests = [];

            foreach ($members as $index => $member) {
                $memberId = (string) ($member['id_anggota'] ?? '');

                if ($memberId === '') {
                    continue;
                }

                $requests['stats_' . $index] = [
                    'action' => 'getFollowStats',
                    'id_anggota' => $memberId,
                ];

                if (
                    $currentMemberId !== '' &&
                    $currentMemberId !== $memberId
                ) {
                    $requests['status_' . $index] = [
                        'action' => 'getFollowStatus',
                        'id_pengikut' => $currentMemberId,
                        'id_diikuti' => $memberId,
                    ];
                }
            }

            if (!empty($requests)) {
                $url = env('COOKSPACE_SHEETS_URL');
                $apiKey = env('COOKSPACE_API_KEY');

                try {
                    $responses = Http::pool(
                        function (Pool $pool) use ($requests, $url, $apiKey) {
                            $pending = [];

                            foreach ($requests as $key => $data) {
                                $pending[$key] = $pool
                                    ->as($key)
                                    ->connectTimeout(10)
                                    ->timeout(15)
                                    ->post(
                                        $url,
                                        array_merge(
                                            ['api_key' => $apiKey],
                                            $data
                                        )
                                    );
                            }

                            return $pending;
                        }
                    );

                    foreach ($members as $index => $member) {
                        $statsKey = 'stats_' . $index;
                        $statusKey = 'status_' . $index;

                        if (isset($responses[$statsKey])) {
                            try {
                                $statsResult = $responses[$statsKey]->json();

                                if (
                                    $responses[$statsKey]->successful() &&
                                    is_array($statsResult) &&
                                    !empty($statsResult['success'])
                                ) {
                                    $members[$index]['total_followers'] =
                                        (int) ($statsResult['total_followers'] ?? 0);

                                    $members[$index]['total_following'] =
                                        (int) ($statsResult['total_following'] ?? 0);
                                }
                            } catch (\Throwable $e) {
                                // Gunakan nilai awal jika permintaan gagal.
                            }
                        }

                        if (isset($responses[$statusKey])) {
                            try {
                                $statusResult = $responses[$statusKey]->json();

                                if (
                                    $responses[$statusKey]->successful() &&
                                    is_array($statusResult) &&
                                    !empty($statusResult['success'])
                                ) {
                                    $members[$index]['is_following'] =
                                        (bool) ($statusResult['is_following'] ?? false);
                                }
                            } catch (\Throwable $e) {
                                // Gunakan status awal jika permintaan gagal.
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    // Fitur komunitas tetap ditampilkan jika Follow gagal.
                }
            }

            // Mengambil postingan, komentar, dan status Like.
            $posts = [];

            try {
                $postResponse = $this->sheetsRequest([
                    'action' => 'getCommunityPosts',
                    'id_komunitas' => $id,
                    'id_anggota' => $currentMemberId,
                ]);

                $postResult = $postResponse->json();

                if (
                    $postResponse->successful() &&
                    is_array($postResult) &&
                    !empty($postResult['success'])
                ) {
                    $posts = $this->prepareListFoto(
                        $postResult['posts'] ?? []
                    );
                }
            } catch (\Throwable $e) {
                $posts = [];
            }

            return view('komunitas.detail', compact(
                'community',
                'members',
                'joined',
                'posts'
            ));

        } catch (\Throwable $e) {
            return redirect()
                ->route('komunitas.index')
                ->with(
                    'error',
                    'Tidak dapat terhubung ke Google Sheets.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GABUNG KE KOMUNITAS
    |--------------------------------------------------------------------------
    */

    public function join($id)
    {
        if (!$this->checkLogin()) {
            return redirect()->route('login');
        }

        try {
            $response = $this->sheetsRequest([
                'action' => 'joinCommunity',
                'id_komunitas' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return redirect()
                    ->route('komunitas.detail', $id)
                    ->with(
                        'error',
                        $result['message'] ?? 'Gagal bergabung dengan komunitas.'
                    );
            }

            return redirect()
                ->route('komunitas.detail', $id)
                ->with(
                    'success',
                    $result['message'] ?? 'Berhasil bergabung dengan komunitas.'
                );

        } catch (\Throwable $e) {
            return redirect()
                ->route('komunitas.detail', $id)
                ->with('error', 'Tidak dapat terhubung ke Google Sheets.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | KELUAR DARI KOMUNITAS
    |--------------------------------------------------------------------------
    */

    public function leave($id)
    {
        if (!$this->checkLogin()) {
            return redirect()->route('login');
        }

        try {
            $response = $this->sheetsRequest([
                'action' => 'leaveCommunity',
                'id_komunitas' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return redirect()
                    ->route('komunitas.detail', $id)
                    ->with(
                        'error',
                        $result['message'] ?? 'Gagal keluar dari komunitas.'
                    );
            }

            return redirect()
                ->route('komunitas.detail', $id)
                ->with(
                    'success',
                    $result['message'] ?? 'Berhasil keluar dari komunitas.'
                );

        } catch (\Throwable $e) {
            return redirect()
                ->route('komunitas.detail', $id)
                ->with('error', 'Tidak dapat terhubung ke Google Sheets.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN POSTINGAN KOMUNITAS
    |--------------------------------------------------------------------------
    */

    public function storePost(Request $request, $id)
    {
        if (!$this->checkLogin()) {
            return redirect()->route('login');
        }

        $request->validate([
            'isi_postingan' => 'required|string|max:5000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            $data = [
                'action' => 'addCommunityPost',
                'id_komunitas' => $id,
                'id_anggota' => session()->get('member_id'),
                'isi_postingan' => $request->isi_postingan,
            ];

            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');

                $data['foto'] = [
                    'base64' => base64_encode(
                        file_get_contents($foto->getRealPath())
                    ),
                    'mime_type' => $foto->getMimeType(),
                ];
            }

            $response = $this->sheetsRequest($data);
            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return redirect()
                    ->route('komunitas.detail', $id)
                    ->with(
                        'error',
                        $result['message'] ?? 'Postingan gagal dikirim.'
                    );
            }

            return redirect()
                ->route('komunitas.detail', $id)
                ->with('success', 'Postingan berhasil dibagikan.');

        } catch (\Throwable $e) {
            return redirect()
                ->route('komunitas.detail', $id)
                ->with(
                    'error',
                    'Terjadi kesalahan saat mengirim postingan.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LIKE POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function likePost($id)
    {
        if (!$this->checkLogin()) {
            return redirect()->route('login');
        }

        try {
            $response = $this->sheetsRequest([
                'action' => 'likeCommunityPost',
                'id_postingan' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return back()->with(
                    'error',
                    $result['message'] ?? 'Gagal menyukai postingan.'
                );
            }

            return back()->with(
                'success',
                $result['message'] ?? 'Postingan berhasil disukai.'
            );

        } catch (\Throwable $e) {
            return back()->with(
                'error',
                'Tidak dapat mengirim Like ke Google Sheets.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UNLIKE POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function unlikePost($id)
    {
        if (!$this->checkLogin()) {
            return redirect()->route('login');
        }

        try {
            $response = $this->sheetsRequest([
                'action' => 'unlikeCommunityPost',
                'id_postingan' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return back()->with(
                    'error',
                    $result['message'] ?? 'Gagal menghapus Like.'
                );
            }

            return back()->with(
                'success',
                $result['message'] ?? 'Like berhasil dihapus.'
            );

        } catch (\Throwable $e) {
            return back()->with(
                'error',
                'Tidak dapat menghapus Like dari Google Sheets.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN KOMENTAR POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function storeComment(Request $request, $id)
    {
        if (!$this->checkLogin()) {
            return redirect()->route('login');
        }

        $request->validate([
            'isi_komentar' => 'required|string|max:1000',
        ]);

        try {
            $response = $this->sheetsRequest([
                'action' => 'addCommunityComment',
                'id_postingan' => $id,
                'id_anggota' => session()->get('member_id'),
                'isi_komentar' => $request->isi_komentar,
            ]);

            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        $result['message'] ?? 'Komentar gagal dikirim.'
                    );
            }

            return back()->with(
                'success',
                $result['message'] ?? 'Komentar berhasil dikirim.'
            );

        } catch (\Throwable $e) {
            return back()->with(
                'error',
                'Tidak dapat mengirim komentar ke Google Sheets.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MENGHAPUS KOMENTAR POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function deleteComment($id, $commentId)
    {
        if (!$this->checkLogin()) {
            return redirect()->route('login');
        }

        try {
            $response = $this->sheetsRequest([
                'action' => 'deleteCommunityComment',
                'id_komentar' => $commentId,
                'id_anggota' => session()->get('member_id'),
            ]);

            $result = $response->json();

            if (
                !$response->successful() ||
                !is_array($result) ||
                empty($result['success'])
            ) {
                return redirect()
                    ->route('komunitas.detail', $id)
                    ->with(
                        'error',
                        $result['message'] ?? 'Komentar gagal dihapus.'
                    );
            }

            return redirect()
                ->route('komunitas.detail', $id)
                ->with(
                    'success',
                    $result['message'] ?? 'Komentar berhasil dihapus.'
                );

        } catch (\Throwable $e) {
            return redirect()
                ->route('komunitas.detail', $id)
                ->with(
                    'error',
                    'Tidak dapat menghapus komentar dari Google Sheets.'
                );
        }
    }
}