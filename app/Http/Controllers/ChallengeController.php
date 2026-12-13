<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChallengeController extends Controller
{
    // KONEKSI KE GOOGLE APPS SCRIPT
    private function api($data)
    {
        $url = env('COOKSPACE_SHEETS_URL');
        $key = env('COOKSPACE_API_KEY');

        return Http::timeout(60)->post($url, array_merge($data, [
            'api_key' => $key
        ]));
    }

    // DAFTAR TANTANGAN
    public function index()
    {
        $response = $this->api([
            'action' => 'getChallenges'
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return view('tantangan.index', [
                'tantangan' => []
            ])->with('error', $json['message'] ?? 'Gagal mengambil data tantangan.');
        }

        return view('tantangan.index', [
            'tantangan' => $json['challenges'] ?? []
        ]);
    }

    // FORM TAMBAH TANTANGAN
    public function create()
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        return view('tantangan.create');
    }

    // SIMPAN TANTANGAN BARU
    public function store(Request $request)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|in:Memasak,Mingguan,Dessert,Makanan Sehat,Kreasi Resep',
            'deskripsi' => 'required|string',
            'tema' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'aturan' => 'required|string',
        ]);

        $response = $this->api([
            'action' => 'addChallenge',
            'id_pembuat' => session('member_id'),
            'judul' => $request->judul,
            'jenis' => $request->jenis,
            'deskripsi' => $request->deskripsi,
            'tema' => $request->tema,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'aturan' => $request->aturan,
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return back()->withInput()->with(
                'error',
                $json['message'] ?? 'Gagal menambahkan tantangan.'
            );
        }

        return redirect()->route('tantangan.index')
            ->with('success', 'Tantangan berhasil ditambahkan!');
    }

    // DETAIL TANTANGAN
    public function show($id)
    {
        $response = $this->api([
            'action' => 'getChallengeDetail',
            'id_tantangan' => $id,
            'id_anggota' => session('member_id'),
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            abort(404, $json['message'] ?? 'Tantangan tidak ditemukan.');
        }

        return view('tantangan.show', [
            'tantangan' => $json['challenge'] ?? [],
            'peserta' => $json['members'] ?? $json['participants'] ?? [],
            'hasil' => $json['results'] ?? [],
        ]);
    }

    // FORM EDIT TANTANGAN
    public function edit($id)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $response = $this->api([
            'action' => 'getChallengeDetail',
            'id_tantangan' => $id,
            'id_anggota' => session('member_id'),
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return redirect()->route('tantangan.index')
                ->with('error', $json['message'] ?? 'Tantangan tidak ditemukan.');
        }

        $tantangan = $json['challenge'] ?? [];

        if (
            (string) ($tantangan['id_pembuat'] ?? '') !==
            (string) session('member_id')
        ) {
            return redirect()->route('tantangan.index')
                ->with('error', 'Kamu tidak memiliki izin untuk mengedit tantangan ini.');
        }

        return view('tantangan.edit', [
            'tantangan' => $tantangan
        ]);
    }

    // SIMPAN PERUBAHAN TANTANGAN
    public function update(Request $request, $id)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|in:Memasak,Mingguan,Dessert,Makanan Sehat,Kreasi Resep',
            'deskripsi' => 'required|string',
            'tema' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'aturan' => 'required|string',
        ]);

        $response = $this->api([
            'action' => 'updateChallenge',
            'id_tantangan' => $id,
            'id_pembuat' => session('member_id'),
            'judul' => $request->judul,
            'jenis' => $request->jenis,
            'deskripsi' => $request->deskripsi,
            'tema' => $request->tema,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'aturan' => $request->aturan,
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return back()->withInput()->with(
                'error',
                $json['message'] ?? 'Gagal memperbarui tantangan.'
            );
        }

        return redirect()->route('tantangan.show', $id)
            ->with('success', 'Tantangan berhasil diperbarui!');
    }

    // HAPUS TANTANGAN
    public function destroy($id)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $response = $this->api([
            'action' => 'deleteChallenge',
            'id_tantangan' => $id,
            'id_pembuat' => session('member_id'),
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return redirect()->route('tantangan.index')
                ->with('error', $json['message'] ?? 'Gagal menghapus tantangan.');
        }

        return redirect()->route('tantangan.index')
            ->with('success', 'Tantangan berhasil dihapus!');
    }

    // DAFTAR TANTANGAN
    public function daftar($id)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $response = $this->api([
            'action' => 'registerChallenge',
            'id_tantangan' => $id,
            'id_anggota' => session('member_id'),
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return back()->with(
                'error',
                $json['message'] ?? 'Gagal mendaftar tantangan.'
            );
        }

        return back()->with('success', 'Berhasil mendaftar tantangan!');
    }

    // KIRIM HASIL TANTANGAN
    public function kirimHasil(Request $request, $id)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'judul_hasil' => 'required|string|max:150',
            'deskripsi_hasil' => 'nullable|string|max:2000',
            'foto_hasil' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $foto = $request->file('foto_hasil');

        $fotoBase64 = 'data:' . $foto->getMimeType() . ';base64,' .
            base64_encode(file_get_contents($foto->getRealPath()));

        $response = $this->api([
            'action' => 'submitChallenge',
            'id_tantangan' => $id,
            'id_anggota' => session('member_id'),
            'judul_hasil' => $request->judul_hasil,
            'deskripsi_hasil' => $request->deskripsi_hasil ?? '',
            'foto_hasil' => $fotoBase64,
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return back()->withInput()->with(
                'error',
                $json['message'] ?? 'Gagal mengirim hasil tantangan.'
            );
        }

        return back()->with('success', 'Hasil tantangan berhasil dikirim!');
    }

    // KELUAR DARI TANTANGAN
    public function leave($id)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $response = $this->api([
            'action' => 'leaveChallenge',
            'id_tantangan' => $id,
            'id_anggota' => session('member_id'),
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return back()->with(
                'error',
                $json['message'] ?? 'Gagal keluar dari tantangan.'
            );
        }

        return redirect()->route('tantangan.index')
            ->with('success', 'Kamu berhasil keluar dari tantangan.');
    }

    // EDIT HASIL TANTANGAN
    public function editHasil(Request $request, $id)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'judul_hasil' => 'required|string|max:150',
            'deskripsi_hasil' => 'nullable|string|max:2000',
            'foto_hasil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data = [
            'action' => 'updateChallengeResult',
            'id_hasil' => $id,
            'id_anggota' => session('member_id'),
            'judul_hasil' => $request->judul_hasil,
            'deskripsi_hasil' => $request->deskripsi_hasil ?? '',
        ];

        if ($request->hasFile('foto_hasil')) {
            $foto = $request->file('foto_hasil');

            $data['foto_hasil'] = 'data:' . $foto->getMimeType() . ';base64,' .
                base64_encode(file_get_contents($foto->getRealPath()));
        }

        $response = $this->api($data);
        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return back()->withInput()->with(
                'error',
                $json['message'] ?? 'Gagal memperbarui hasil tantangan.'
            );
        }

        return back()->with('success', 'Hasil tantangan berhasil diperbarui!');
    }

    // HAPUS HASIL TANTANGAN
    public function hapusHasil($id)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $response = $this->api([
            'action' => 'deleteChallengeResult',
            'id_hasil' => $id,
            'id_anggota' => session('member_id'),
        ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || !($json['success'] ?? false)) {
            return back()->with(
                'error',
                $json['message'] ?? 'Gagal menghapus hasil tantangan.'
            );
        }

        return back()->with('success', 'Hasil tantangan berhasil dihapus!');
    }
}