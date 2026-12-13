<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    private function sendToSheets(array $data): array
    {
        $url = env('COOKSPACE_SHEETS_URL');
        $apiKey = env('COOKSPACE_API_KEY');

        if (!$url || !$apiKey) {
            throw new \Exception(
                'URL atau API Key Google Sheets belum diatur di file .env.'
            );
        }

        $data['api_key'] = $apiKey;

        $response = Http::timeout(180)
            ->acceptJson()
            ->post($url, $data);

        if (!$response->successful()) {
            throw new \Exception(
                'Gagal menghubungi Google Sheets. HTTP ' .
                $response->status()
            );
        }

        $result = $response->json();

        if (!is_array($result)) {
            throw new \Exception(
                'Respons Google Sheets tidak valid.'
            );
        }

        if (!($result['success'] ?? false)) {
            throw new \Exception(
                $result['message'] ?? 'Permintaan gagal diproses.'
            );
        }

        return $result;
    }

    private function requireLogin()
    {
        if (
            !session()->get('logged_in') ||
            !session()->get('member_id')
        ) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }

    private function encodePhoto($file): string
    {
        return 'data:' . $file->getMimeType() . ';base64,' .
            base64_encode(
                file_get_contents($file->getRealPath())
            );
    }

    // Menampilkan daftar acara
    public function index()
    {
        try {
            $result = $this->sendToSheets([
                'action' => 'getEvents',
            ]);

            return view('acara.index', [
                'events' => $result['events'] ?? [],
                'error' => null,
            ]);

        } catch (\Throwable $e) {
            Log::error(
                'Gagal mengambil acara: ' . $e->getMessage()
            );

            return view('acara.index', [
                'events' => [],
                'error' => 'Gagal mengambil data acara. Silakan coba lagi.',
            ]);
        }
    }

    // Menampilkan form tambah acara
    public function create()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        return view('acara.create');
    }

    // Menampilkan detail acara
    public function show($id)
    {
        try {
            $result = $this->sendToSheets([
                'action' => 'getEventDetail',
                'id_acara' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            $event = $result['event'] ?? null;

            if (!$event) {
                return redirect()->route('acara.index')
                    ->withErrors([
                        'error' => 'Detail acara tidak ditemukan.'
                    ]);
            }

            return view('acara.detail', [
                'event' => $event,
                'registered' => $result['registered'] ?? false,
                'total_pendaftar' => $result['total_pendaftar'] ?? 0,
            ]);

        } catch (\Throwable $e) {
            Log::error(
                'Gagal mengambil detail acara: ' . $e->getMessage()
            );

            return redirect()->route('acara.index')
                ->withErrors([
                    'error' => 'Detail acara gagal dimuat.'
                ]);
        }
    }

    // Menambahkan acara baru
    public function store(Request $request)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama_acara' => 'required|string|max:150',
            'deskripsi' => 'required|string|max:3000',
            'tanggal_acara' => 'required|date',
            'waktu_acara' => 'required',
            'lokasi' => 'required|string|max:255',
            'jenis_acara' => 'required|string|max:100',
            'kapasitas' => 'required|integer|min:1',
            'foto_acara' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            $foto = null;

            if ($request->hasFile('foto_acara')) {
                $foto = $this->encodePhoto(
                    $request->file('foto_acara')
                );
            }

            $this->sendToSheets([
                'action' => 'addEvent',
                'id_penyelenggara' => session()->get('member_id'),
                'nama_acara' => $validated['nama_acara'],
                'deskripsi' => $validated['deskripsi'],
                'tanggal_acara' => $validated['tanggal_acara'],
                'waktu_acara' => $validated['waktu_acara'],
                'lokasi' => $validated['lokasi'],
                'jenis_acara' => $validated['jenis_acara'],
                'kapasitas' => $validated['kapasitas'],
                'foto_acara' => $foto,
            ]);

            return redirect()->route('acara.index')
                ->with('success', 'Acara berhasil ditambahkan!');

        } catch (\Throwable $e) {
            Log::error(
                'Gagal menambahkan acara: ' . $e->getMessage()
            );

            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'Acara gagal ditambahkan: ' . $e->getMessage()
                ]);
        }
    }

    // Mendaftar ke acara
    public function daftar(Request $request, $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        try {
            $this->sendToSheets([
                'action' => 'registerEvent',
                'id_acara' => $id,
                'id_anggota' => session()->get('member_id'),
            ]);

            return redirect()->route('acara.show', $id)
                ->with('success', 'Berhasil mendaftar acara!');

        } catch (\Throwable $e) {
            Log::error(
                'Gagal mendaftar acara: ' . $e->getMessage()
            );

            return redirect()->route('acara.show', $id)
                ->withErrors([
                    'error' => $e->getMessage()
                ]);
        }
    }
}