@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Riwayat Peminjaman Saya</h2>
        
        <div class="d-flex gap-2">
            <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">Kembali ke Katalog</a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Buku yang Sedang dan Pernah Dipinjam</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Pinjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tenggat Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $loan['loanCode'] ?? '-' }}</td>
                        <td>{{ substr($loan['loanDate'] ?? '-', 0, 10) }}</td>
                        <td>{{ substr($loan['dueDate'] ?? '-', 0, 10) }}</td>
                        <td>
                            @if(($loan['status'] ?? '') === 'borrowed')
                                <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                            @elseif(($loan['status'] ?? '') === 'returned')
                                <span class="badge bg-success">Dikembalikan</span>
                            @elseif(($loan['status'] ?? '') === 'overdue')
                                <span class="badge bg-danger">Terlambat</span>
                            @else
                                <span class="badge bg-secondary">{{ $loan['status'] ?? '-' }}</span>
                            @endif
                        </td>
                        <td>
                            @if(in_array(($loan['status'] ?? ''), ['borrowed', 'overdue']))
                                <form action="{{ route('member.return', $loan['_id'] ?? '') }}" method="POST" onsubmit="return confirm('Yakin ingin mengembalikan buku ini sekarang?');">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-primary">Kembalikan</button>
                                </form>
                            @elseif(($loan['status'] ?? '') === 'returned')
                                <button type="button" class="btn btn-sm btn-outline-success" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#reviewModal"
                                    onclick="document.getElementById('review_book_id').value = '{{ is_array($loan['book'] ?? null) ? ($loan['book']['_id'] ?? '') : ($loan['book'] ?? '') }}'">
                                    Beri Ulasan
                                </button>
                            @else
                                <span class="text-muted"><small>Selesai</small></span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada riwayat peminjaman buku.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Berikan Ulasan Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('member.reviews.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="bookId" id="review_book_id">
                    
                    <div class="mb-3">
                        <label>Rating (Bintang)</label>
                        <select name="rating" class="form-select" required>
                            <option value="5">⭐⭐⭐⭐⭐ (5/5 - Sangat Bagus)</option>
                            <option value="4">⭐⭐⭐⭐ (4/5 - Bagus)</option>
                            <option value="3">⭐⭐⭐ (3/5 - Lumayan)</option>
                            <option value="2">⭐⭐ (2/5 - Kurang)</option>
                            <option value="1">⭐ (1/5 - Kecewa)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Komentar</label>
                        <textarea name="comment" class="form-control" rows="3" placeholder="Bagaimana pendapatmu tentang buku ini?" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection