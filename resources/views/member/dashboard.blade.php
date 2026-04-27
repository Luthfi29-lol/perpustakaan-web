@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Dashboard Member - Perpustakaan</h2>
        
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#changePasswordModal">Ganti Password</button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <h4 class="mb-3">Katalog Buku Tersedia</h4>
    <div class="row">
        @forelse($books as $book)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm card-hover animate-fade-in">
                <div class="bg-secondary text-white text-center py-5">
                    <i class="fs-1">📚</i>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $book['title'] ?? 'Judul Tidak Diketahui' }}</h5>
                    <p class="card-text text-muted mb-1"><small>Penulis: {{ $book['author'] ?? '-' }}</small></p>
                    <p class="card-text text-muted"><small>Tahun: {{ $book['publishYear'] ?? '-' }}</small></p>
                    <div class="mb-3">
                        @php
                            $rating = $book['rating'] ?? 0;
                            $totalReviews = $book['totalReviews'] ?? 0;
                        @endphp
                        <span class="text-warning fs-5">
                            @for($i = 1; $i <= 5; $i++)
                                {!! $i <= $rating ? '&#9733;' : '&#9734;' !!}
                            @endfor
                        </span>
                        <small class="text-muted">({{ $totalReviews }} ulasan)</small>
                        
                        <a href="{{ route('member.book.reviews', $book['_id'] ?? '') }}" class="btn btn-sm btn-outline-info w-100 mt-2">Baca Ulasan</a>
                        </div>
                    
                    <div class="mt-auto">
                        <span class="badge bg-info text-dark mb-2">Stok: {{ $book['availableCopies'] ?? '0' }}</span>
                        
                        @if(($book['availableCopies'] ?? 0) > 0)
                            <form action="{{ route('member.borrow', $book['_id'] ?? '') }}" method="POST" class="m-0" onsubmit="confirmAction(event, this, 'Pinjam Buku Ini?', 'Pastikan kamu mengembalikannya tepat waktu ya.', '#0d6efd', 'Ya, Pinjam!')">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Pinjam Buku</button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100" disabled>Stok Habis</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">Belum ada buku di perpustakaan.</div>
        </div>
        @endforelse
    </div>
</div>

<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title">Ganti Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('member.update_password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Password Lama</label>
                        <input type="password" name="currentPassword" class="form-control" placeholder="Masukkan password saat ini" required>
                    </div>
                    <div class="mb-3">
                        <label>Password Baru</label>
                        <input type="password" name="newPassword" class="form-control" placeholder="Masukkan password baru" required>
                    </div>
                    <div class="mb-3">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="newPassword_confirmation" class="form-control" placeholder="Ketik ulang password baru" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-secondary">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection