<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    protected $baseUrl;

    public function __construct()
    {
        // Memastikan base URL selalu berakhiran garis miring yang benar
        $this->baseUrl = rtrim(env('API_BASE_URL'), '/') . '/';
    }

    public function showLogin() {
        return view('auth.login');
    }

    public function processLogin(Request $request) {
        $response = Http::acceptJson()->post($this->baseUrl . 'api/auth/login', [
            'email' => $request->email,
            'password' => $request->password
        ]);

        if ($response->successful()) {
            $responseJson = $response->json();
            
            // Ambil data dari struktur yang baru kita temukan
            $payload = $responseJson['data'] ?? [];
            $user = $payload['user'] ?? [];
            $token = $payload['accessToken'] ?? '';
            
            // Simpan token dan data user ke Session
            Session::put('token', $token);
            Session::put('user', $user);

            // Cek role dari dalam array $user
            $role = $user['role'] ?? '';
            
            if (strtolower($role) === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
            return redirect()->intended('/member/dashboard');
        }

        $errorMessage = $response->json('message') ?? 'Gagal login: Kredensial salah atau ditolak oleh API.';
        return back()->withErrors(['message' => $errorMessage]);
    }

    public function showRegister() {
        return view('auth.register');
    }

   public function processRegister(Request $request) {
        // Tambahkan acceptJson() di sini juga
        $response = Http::acceptJson()->post($this->baseUrl . 'api/auth/register', [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation
        ]);

        if ($response->successful()) {
            return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
        }

        $errorMessage = $response->json('message') ?? 'Registrasi gagal. Pastikan data terisi dengan benar.';
        return back()->withErrors(['message' => $errorMessage]);
    }

    public function logout() {
        Session::flush();
        return redirect()->route('login');
    }
}