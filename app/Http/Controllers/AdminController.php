<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function index()
    {
        // Ambil token dari Session
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Tarik data buku dari API dengan menyertakan Token
        $response = Http::withToken($token)
                        ->acceptJson()
                        ->get($baseUrl . '/api/books');

        $books = [];
        if ($response->successful()) {
            $data = $response->json();
            
            // Ubah baris ini untuk menembus lapisan 'books'
            $books = $data['data']['books'] ?? [];
        }
        

        // Kirim data buku ke halaman view
        return view('admin.dashboard', compact('books'));
    }
    public function store(Request $request)
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Kita sesuaikan nama key-nya dengan kemauan API
        $response = Http::withToken($token)->acceptJson()->post($baseUrl . '/api/books', [
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            // Ubah year menjadi publishYear, dan pastikan tipe datanya angka (integer)
            'publishYear' => (int) $request->year, 
            // Ubah stock menjadi totalCopies, dan pastikan tipe datanya angka
            'totalCopies' => (int) $request->stock,
            
            // Kita tambahkan data default untuk kolom yang mungkin diwajibkan API
            'isbn' => 'ISBN-' . time(), // Bikin ISBN acak
            'category' => 'fiksi',
            'description' => 'Buku perpustakaan baru',
            'location' => 'Rak Baru'
        ]);

        if ($response->successful()) {
            return back()->with('success', 'Buku berhasil ditambahkan!');
        }

        $errorDetails = $response->json();
        $errorMessage = $errorDetails['message'] ?? 'Gagal menambahkan buku.';
        
        // Opsional: Kalau API mengirim detail error per kolom, kita tampilkan
        if (isset($errorDetails['errors'])) {
            $errorMessage .= ' Cek isian: ' . json_encode($errorDetails['errors']);
        }

        return back()->withErrors(['message' => $errorMessage]);
    }
    public function destroy($id)
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        $response = Http::withToken($token)->acceptJson()->delete($baseUrl . '/api/books/' . $id);

        if ($response->successful()) {
            return back()->with('success', 'Buku berhasil dihapus!');
        }

        return back()->withErrors(['message' => 'Gagal menghapus buku.']);
    }
    public function update(Request $request, $id)
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Gunakan method PUT untuk update data
        $response = Http::withToken($token)->acceptJson()->put($baseUrl . '/api/books/' . $id, [
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'publishYear' => (int) $request->year,
            'totalCopies' => (int) $request->stock,
            'category' => 'fiksi', // Kita samakan dengan syarat API saat Create
        ]);

        if ($response->successful()) {
            return back()->with('success', 'Data buku berhasil diperbarui!');
        }

        $errorMessage = $response->json('message') ?? 'Gagal memperbarui buku.';
        return back()->withErrors(['message' => $errorMessage]);
    }
    public function fines()
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Mengambil daftar semua denda
        $response = Http::withToken($token)->acceptJson()->get($baseUrl . '/api/fines');

        $fines = [];
        if ($response->successful()) {
            $data = $response->json();
            // Biasanya data denda ada di dalam $data['data'] atau $data['data']['fines']
            $fines = $data['data']['fines'] ?? ($data['data'] ?? []); 
        }

        return view('admin.fines', compact('fines'));
    }

    public function payFine(Request $request, $id)
    {
        $token = Session::get('token');
        $baseUrl = rtrim(env('API_BASE_URL'), '/');

        // Menembak endpoint bayar denda sesuai panduan Swagger
        $response = Http::withToken($token)->acceptJson()->put($baseUrl . '/api/fines/' . $id . '/pay', [
            'paymentMethod' => 'tunai',
            'notes' => 'Dibayar tunai di kasir perpustakaan'
        ]);

        if ($response->successful()) {
            return back()->with('success', 'Pembayaran denda berhasil diproses!');
        }

        $errorMessage = $response->json('message') ?? 'Gagal memproses pembayaran denda.';
        return back()->withErrors(['message' => $errorMessage]);
    }
}