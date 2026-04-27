<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class MemberController extends Controller
{
    public function index()
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Tarik data buku untuk ditampilkan ke Member
        $response = Http::withToken($token)->acceptJson()->get($baseUrl . '/api/books');

        $books = [];
        if ($response->successful()) {
            $data = $response->json();
            $books = $data['data']['books'] ?? []; 
        }

        return view('member.dashboard', compact('books'));
    }
    public function updatePassword(Request $request)
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        if ($request->newPassword !== $request->newPassword_confirmation) {
            return back()->withErrors(['message' => 'Konfirmasi password baru tidak cocok dengan password baru.']);
        }

        $response = Http::withToken($token)->acceptJson()->put($baseUrl . '/api/auth/update-password', [
            'currentPassword' => $request->currentPassword,
            'newPassword' => $request->newPassword,
        ]);

        if ($response->successful()) {
            return back()->with('success', 'Password berhasil diperbarui! Silakan gunakan password baru pada login berikutnya.');
        }

        $errorMessage = $response->json('message') ?? 'Gagal memperbarui password.';
        return back()->withErrors(['message' => $errorMessage]);
    }

   public function borrow($id)
    {
        $token = Session::get('token');
        $user = Session::get('user'); // Ambil data member yang sedang login dari session
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        $memberId = $user['id'] ?? ($user['_id'] ?? '');

        $response = Http::withToken($token)->acceptJson()->post($baseUrl . '/api/loans/borrow', [
            'bookId' => $id,
            'memberId' => $memberId,
            'notes' => 'Dipinjam melalui sistem web' // Parameter notes sesuai di gambar
        ]);

        if ($response->successful()) {
            return back()->with('success', 'Buku berhasil dipinjam! Selesaikan batas waktu pengembalian sesuai info sistem.');
        }

        // Tangkap pesan error dari API (misal: limit tercapai, denda belum dibayar, dll)
        $errorDetails = $response->json();
        $errorMessage = $errorDetails['message'] ?? 'Gagal meminjam buku.';
        
        if (isset($errorDetails['errors'])) {
            $errorMessage .= ' Detail: ' . json_encode($errorDetails['errors']);
        }

        return back()->withErrors(['message' => $errorMessage]);
    }
    public function history()
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Mengambil daftar peminjaman. API otomatis memfilter hanya milik member ini.
        $response = Http::withToken($token)->acceptJson()->get($baseUrl . '/api/loans');

        $loans = [];
        if ($response->successful()) {
            $data = $response->json();
            $loans = $data['data']['loans'] ?? ($data['data'] ?? []); 
        }

        return view('member.history', compact('loans'));
    }

    public function returnBook($id)
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Menembak endpoint pengembalian buku
        $response = Http::withToken($token)->acceptJson()->put($baseUrl . '/api/loans/' . $id . '/return');

        if ($response->successful()) {
            return back()->with('success', 'Buku berhasil dikembalikan! Jika terlambat, denda akan otomatis masuk ke sistem.');
        }

        $errorMessage = $response->json('message') ?? 'Gagal mengembalikan buku.';
        return back()->withErrors(['message' => $errorMessage]);
    }
    public function storeReview(Request $request)
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Menembak endpoint POST /api/reviews
        $response = Http::withToken($token)->acceptJson()->post($baseUrl . '/api/reviews', [
            'bookId' => $request->bookId,
            'rating' => (int) $request->rating, // Rating harus berupa angka
            'comment' => $request->comment,
        ]);

        if ($response->successful()) {
            return back()->with('success', 'Ulasan berhasil dikirim! Terima kasih atas pendapatmu.');
        }

        // Menangkap error jika buku belum dikembalikan atau sudah pernah diulas
        $errorMessage = $response->json('message') ?? 'Gagal mengirim ulasan.';
        return back()->withErrors(['message' => $errorMessage]);
    }
    public function bookReviews($id)
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Menembak API untuk mengambil ulasan berdasarkan ID buku
        $response = Http::withToken($token)->acceptJson()->get($baseUrl . '/api/reviews', [
            'bookId' => $id
        ]);

        $reviews = [];
        if ($response->successful()) {
            $data = $response->json();
            // Data ulasan biasanya ada di dalam $data['data']
            $reviews = $data['data']['reviews'] ?? ($data['data'] ?? []); 
        }

        return view('member.reviews', compact('reviews'));
    }
}