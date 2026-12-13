<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RecipeController extends Controller
{
    private function getRecipes()
    {
        $url = env('COOKSPACE_SHEETS_URL');
        $apiKey = env('COOKSPACE_API_KEY');

        if (!$url || !$apiKey) {
            throw new \Exception('Konfigurasi Google Sheets belum lengkap.');
        }

        $response = Http::timeout(30)->post($url, [
            'api_key' => $apiKey,
            'action' => 'getRecipes'
        ]);

        if (!$response->successful()) {
            throw new \Exception('Gagal menghubungi Google Apps Script.');
        }

        $result = $response->json();

        if (!is_array($result) || !(($result['success'] ?? false) === true || ($result['status'] ?? '') === 'success')) {
            throw new \Exception($result['message'] ?? 'Gagal mengambil resep.');
        }

        return $result['recipes'] ?? [];
    }

   public function index()
{
    $recipes = [];
    $error = null;

    try {
        $recipes = $this->getRecipes();
    } catch (\Throwable $e) {
        $error = $e->getMessage();
    }

    return view('resep.index', compact('recipes', 'error'));
}

    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect('/login');
        }

        return view('resep.tambah');
    }

    public function store(Request $request)
    {
        if (!$request->session()->get('logged_in')) {
            return redirect('/login')->withErrors([
                'login' => 'Silakan login terlebih dahulu.'
            ]);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'bahan' => 'required|string',
            'langkah' => 'required|string',
            'tingkat_kesulitan' => 'required|string',
            'waktu_memasak' => 'required|integer|min:1',
            'porsi' => 'required|integer|min:1',
            'foto_resep' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'foto_proses' => 'nullable|array|max:10',
            'foto_proses.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        try {
            $foto = $request->file('foto_resep');

            $dataFotoUtama = [
                'base64' => base64_encode(file_get_contents($foto->getRealPath())),
                'mime_type' => $foto->getMimeType(),
            ];

            $dataFotoProses = $this->encodeUploadedPhotos($request, 'foto_proses');

            if (count($dataFotoProses) > 10) {
                throw new \Exception('Maksimal 10 foto proses memasak.');
            }

            $this->sendToSheets([
                'action' => 'addRecipe',
                'id_anggota' => $request->session()->get('member_id'),
                'judul' => $validated['judul'],
                'kategori' => $validated['kategori'],
                'deskripsi' => $validated['deskripsi'],
                'bahan' => $validated['bahan'],
                'langkah' => $validated['langkah'],
                'tingkat_kesulitan' => $validated['tingkat_kesulitan'],
                'waktu_memasak' => $validated['waktu_memasak'],
                'porsi' => $validated['porsi'],
                'foto_resep' => $dataFotoUtama,
                'foto_proses' => $dataFotoProses,
            ]);

            return redirect()->route('resep.index')->with('success', 'Resep berhasil dibagikan!');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'resep' => 'Gagal menyimpan resep: ' . $e->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        try {
            $result = $this->sendToSheets([
                'action' => 'getRecipeDetail',
                'id_resep' => $id,
            ]);

            $recipe = $result['recipe'] ?? null;
            $author = $result['author'] ?? null;
            $comments = $result['comments'] ?? [];

            if (!$recipe || !$author) {
                return redirect()->route('resep.index')->withErrors([
                    'resep' => $result['message'] ?? 'Detail resep atau profil pembuat tidak ditemukan.'
                ]);
            }

            $fotoProses = $recipe['foto_proses'] ?? [];

            if (is_string($fotoProses)) {
                $decoded = json_decode($fotoProses, true);
                $fotoProses = is_array($decoded) ? $decoded : [];
            }

            if (!is_array($fotoProses)) {
                $fotoProses = [];
            }

            $foto_proses_array = $fotoProses;

            // Mengambil ulasan dan rating resep
            $reviewResult = $this->sendToSheets([
                'action' => 'getReviews',
                'id_resep' => $id,
            ]);

            $reviews = $reviewResult['reviews'] ?? [];

            // Mengambil balasan untuk setiap komentar
            $repliesByComment = [];

            foreach ($comments as $comment) {
                $commentId = $comment['id_komentar'] ?? null;

                if (!$commentId) {
                    continue;
                }

                try {
                    $replyResult = $this->sendToSheets([
                        'action' => 'getReplies',
                        'id_komentar' => $commentId,
                    ]);

                    $repliesByComment[$commentId] = $replyResult['replies'] ?? [];
                } catch (\Throwable $e) {
                    $repliesByComment[$commentId] = [];
                }
            }

            // Memeriksa apakah resep sudah menjadi favorit anggota
            $isFavorite = false;

            if (session()->get('logged_in') && session()->get('member_id')) {
                $favoriteResult = $this->sendToSheets([
                    'action' => 'getFavorites',
                    'id_anggota' => session()->get('member_id'),
                ]);

                $favorites = $favoriteResult['favorites'] ?? [];

                foreach ($favorites as $favorite) {
                    if (
                        (string) ($favorite['id_resep'] ?? '') === (string) $id
                    ) {
                        $isFavorite = true;
                        break;
                    }
                }
            }

            return view('resep.detail', compact(
                'recipe',
                'author',
                'comments',
                'foto_proses_array',
                'reviews',
                'repliesByComment',
                'isFavorite'
            ));

        } catch (\Throwable $e) {
            return redirect()->route('resep.index')->withErrors([
                'resep' => 'Gagal membuka detail resep: ' . $e->getMessage()
            ]);
        }
    }

    public function storeComment(Request $request, $id)
    {
        if (!$request->session()->get('logged_in') || !$request->session()->get('member_id')) {
            return redirect('/login')->withErrors([
                'login' => 'Silakan login terlebih dahulu untuk berkomentar.'
            ]);
        }

        $validated = $request->validate([
            'isi_komentar' => 'required|string|max:1000',
        ]);

        try {
            $this->sendToSheets([
                'action' => 'addComment',
                'id_resep' => $id,
                'id_anggota' => $request->session()->get('member_id'),
                'isi_komentar' => trim($validated['isi_komentar']),
            ]);

            return redirect()->route('resep.show', $id)
                ->with('success', 'Komentar berhasil dikirim.');
        } catch (\Throwable $e) {
            return redirect()->route('resep.show', $id)->withErrors([
                'komentar' => 'Gagal mengirim komentar: ' . $e->getMessage()
            ]);
        }
    }

    public function destroyComment($id)
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect('/login');
        }

        try {
            $this->sendToSheets([
                'action' => 'deleteComment',
                'id_komentar' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            return back()->with('success', 'Komentar berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'komentar' => 'Gagal menghapus komentar: ' . $e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect('/login');
        }

        try {
            $recipes = $this->getRecipes();

            $recipe = collect($recipes)->first(function ($item) use ($id) {
                return (string) ($item['id_resep'] ?? '') === (string) $id;
            });

            if (!$recipe) {
                return redirect()->route('resep.index')
                    ->withErrors(['resep' => 'Resep tidak ditemukan.']);
            }

            if ((string) ($recipe['id_anggota'] ?? '') !== (string) session()->get('member_id')) {
                return redirect()->route('resep.index')
                    ->withErrors(['resep' => 'Kamu tidak memiliki izin mengedit resep ini.']);
            }

            $fotoProses = $recipe['foto_proses'] ?? [];

            if (is_string($fotoProses)) {
                $fotoProses = json_decode($fotoProses, true);
            }

            if (!is_array($fotoProses)) {
                $fotoProses = [];
            }

            $foto_proses_array = $fotoProses;

            return view('resep.edit', compact('recipe', 'foto_proses_array'));

        } catch (\Throwable $e) {
            return redirect()->route('resep.index')->withErrors([
                'resep' => $e->getMessage()
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        if (!$request->session()->get('logged_in')) {
            return redirect('/login');
        }

        set_time_limit(180);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'bahan' => 'required|string',
            'langkah' => 'required|string',
            'tingkat_kesulitan' => 'required|string',
            'waktu_memasak' => 'required|integer|min:1',
            'porsi' => 'required|integer|min:1',
            'foto_resep' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'foto_proses' => 'nullable|array|max:10',
            'foto_proses.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        try {
            $dataFotoUtama = null;

            if ($request->hasFile('foto_resep')) {
                $foto = $request->file('foto_resep');

                $dataFotoUtama = [
                    'base64' => base64_encode(file_get_contents($foto->getRealPath())),
                    'mime_type' => $foto->getMimeType(),
                ];
            }

            $dataFotoProses = $this->encodeUploadedPhotos($request, 'foto_proses');

            if (count($dataFotoProses) > 10) {
                throw new \Exception('Maksimal 10 foto proses memasak.');
            }

            $dataUpdate = [
                'action' => 'updateRecipe',
                'id_resep' => $id,
                'id_anggota' => session()->get('member_id'),
                'judul' => $validated['judul'],
                'kategori' => $validated['kategori'],
                'deskripsi' => $validated['deskripsi'],
                'bahan' => $validated['bahan'],
                'langkah' => $validated['langkah'],
                'tingkat_kesulitan' => $validated['tingkat_kesulitan'],
                'waktu_memasak' => $validated['waktu_memasak'],
                'porsi' => $validated['porsi'],
                'foto_resep' => $dataFotoUtama,
                'foto_proses' => $dataFotoProses,
            ];

            if (count($dataFotoProses) > 0) {
                $dataUpdate['foto_proses'] = $dataFotoProses;
            }

            $this->sendToSheets($dataUpdate);

            return redirect()->route('resep.index')->with('success', 'Resep berhasil diperbarui!');

        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'resep' => 'Gagal memperbarui resep: ' . $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        if (!session()->get('logged_in')) {
            return redirect('/login')->withErrors([
                'login' => 'Silakan login terlebih dahulu.'
            ]);
        }

        try {
            $this->sendToSheets([
                'action' => 'deleteRecipe',
                'id_resep' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            return redirect()->route('resep.index')
                ->with('success', 'Resep berhasil dihapus.');

        } catch (\Throwable $e) {
            return redirect()->route('resep.index')->withErrors([
                'resep' => 'Gagal menghapus resep: ' . $e->getMessage()
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FITUR ULASAN DAN RATING
    |--------------------------------------------------------------------------
    */

    public function storeReview(Request $request, $id)
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect('/login')->withErrors([
                'login' => 'Silakan login untuk memberikan ulasan.'
            ]);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'isi_ulasan' => 'required|string|max:1000',
        ]);

        try {
            $this->sendToSheets([
                'action' => 'addReview',
                'id_resep' => $id,
                'id_anggota' => session()->get('member_id'),
                'rating' => $validated['rating'],
                'isi_ulasan' => trim($validated['isi_ulasan']),
            ]);

            return redirect()->route('resep.show', $id)
                ->with('success', 'Ulasan dan rating berhasil dikirim.');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'ulasan' => 'Gagal mengirim ulasan: ' . $e->getMessage()
            ]);
        }
    }

    /*
|--------------------------------------------------------------------------
| MENGHAPUS ULASAN DAN RATING MILIK SENDIRI
|--------------------------------------------------------------------------
*/

public function destroyReview($id)
{
    if (!session()->get('logged_in') || !session()->get('member_id')) {
        return redirect('/login');
    }

    try {
        $this->sendToSheets([
            'action' => 'deleteReview',
            'id_ulasan' => $id,
            'id_anggota' => session()->get('member_id'),
        ]);

        return back()->with('success', 'Rating dan ulasan berhasil dihapus.');

    } catch (\Throwable $e) {
        return back()->withErrors([
            'ulasan' => 'Gagal menghapus rating dan ulasan: ' . $e->getMessage()
        ]);
    }
}

    /*
    |--------------------------------------------------------------------------
    | FITUR BALASAN KOMENTAR
    |--------------------------------------------------------------------------
    */

    public function storeReply(Request $request, $id)
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect('/login')->withErrors([
                'login' => 'Silakan login untuk membalas komentar.'
            ]);
        }

        $validated = $request->validate([
            'isi_balasan' => 'required|string|max:1000',
        ]);

        try {
            $this->sendToSheets([
                'action' => 'addReply',
                'id_komentar' => $id,
                'id_anggota' => session()->get('member_id'),
                'isi_balasan' => trim($validated['isi_balasan']),
            ]);

            return back()->with('success', 'Balasan berhasil dikirim.');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'balasan' => 'Gagal mengirim balasan: ' . $e->getMessage()
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FITUR FAVORIT
    |--------------------------------------------------------------------------
    */

    public function addFavorite($id)
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect('/login')->withErrors([
                'login' => 'Silakan login untuk menyimpan resep favorit.'
            ]);
        }

        try {
            $this->sendToSheets([
                'action' => 'addFavorite',
                'id_anggota' => session()->get('member_id'),
                'id_resep' => $id,
            ]);

            return back()->with('success', 'Resep berhasil ditambahkan ke favorit.');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'favorit' => 'Gagal menambahkan favorit: ' . $e->getMessage()
            ]);
        }
    }

    public function removeFavorite($id)
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect('/login');
        }

        try {
            $this->sendToSheets([
                'action' => 'removeFavorite',
                'id_anggota' => session()->get('member_id'),
                'id_resep' => $id,
            ]);

            return back()->with('success', 'Resep berhasil dihapus dari favorit.');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'favorit' => 'Gagal menghapus favorit: ' . $e->getMessage()
            ]);
        }
    }

    public function favorites()
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect('/login');
        }

        try {
            $result = $this->sendToSheets([
                'action' => 'getFavorites',
                'id_anggota' => session()->get('member_id'),
            ]);

            $favorites = $result['favorites'] ?? [];

            return view('resep.favorit', compact('favorites'));

        } catch (\Throwable $e) {
            return view('resep.favorit', [
                'favorites' => [],
                'error' => $e->getMessage(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FITUR NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    public function notifications()
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect('/login');
        }

        try {
            $result = $this->sendToSheets([
                'action' => 'getNotifications',
                'id_anggota' => session()->get('member_id'),
            ]);

            $notifications = $result['notifications'] ?? [];

            return view('notifikasi.index', compact('notifications'));

        } catch (\Throwable $e) {
            return view('notifikasi.index', [
                'notifications' => [],
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function markNotificationRead($id)
    {
        if (!session()->get('logged_in') || !session()->get('member_id')) {
            return redirect('/login');
        }

        try {
            $this->sendToSheets([
                'action' => 'markNotificationRead',
                'id_notifikasi' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            return back()->with('success', 'Notifikasi ditandai sudah dibaca.');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'notifikasi' => 'Gagal memperbarui notifikasi: ' . $e->getMessage()
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | KONEKSI GOOGLE SHEETS
    |--------------------------------------------------------------------------
    */

    private function sendToSheets(array $data)
    {
        $url = env('COOKSPACE_SHEETS_URL');
        $apiKey = env('COOKSPACE_API_KEY');

        if (!$url || !$apiKey) {
            throw new \Exception('Konfigurasi Google Sheets belum lengkap.');
        }

        $data['api_key'] = $apiKey;

        $response = Http::connectTimeout(20)->timeout(180)->post($url, $data);

        if (!$response->successful()) {
            throw new \Exception('Gagal menghubungi Google Apps Script.');
        }

        $result = $response->json();

        if (!is_array($result) || !(($result['success'] ?? false) === true || ($result['status'] ?? '') === 'success')) {
            throw new \Exception($result['message'] ?? 'Permintaan gagal diproses.');
        }

        return $result;
    }

    private function encodeUploadedPhotos(Request $request, $field)
    {
        $hasil = [];

        if ($request->hasFile($field)) {
            foreach ($request->file($field) as $foto) {
                if (!$foto->isValid()) {
                    throw new \Exception('Salah satu foto gagal diunggah.');
                }

                $hasil[] = [
                    'base64' => base64_encode(file_get_contents($foto->getRealPath())),
                    'mime_type' => $foto->getMimeType(),
                ];
            }
        }

        return $hasil;
    }
}