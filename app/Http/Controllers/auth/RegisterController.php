<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    // Menampilkan halaman pendaftaran
    public function create()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran anggota
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|min:3|max:30|alpha_dash',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $response = Http::timeout(30)
                ->acceptJson()
                ->post(env('COOKSPACE_SHEETS_URL'), [
                    'action' => 'register',
                    'api_key' => env('COOKSPACE_API_KEY'),
                    'nama' => $validated['nama'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                ]);

            $result = $response->json();

            if (
                $response->successful() &&
                is_array($result) &&
                ($result['success'] ?? false)
            ) {
                return redirect('/login')
                    ->with(
                        'success',
                        'Pendaftaran berhasil! Silakan masuk ke akun Cookspace.'
                    );
            }

            $message = is_array($result)
                ? ($result['message'] ?? 'Pendaftaran gagal diproses.')
                : 'Respons Google Sheets tidak dapat dibaca.';

            return back()
                ->withErrors(['register' => $message])
                ->withInput(
                    $request->except('password', 'password_confirmation')
                );

        } catch (\Throwable $e) {

            Log::error('Pendaftaran Cookspace gagal: ' . $e->getMessage());

            return back()
                ->withErrors([
                    'register' => 'Gagal menghubungi Google Sheets. Silakan coba lagi.',
                ])
                ->withInput(
                    $request->except('password', 'password_confirmation')
                );
        }
    }
}