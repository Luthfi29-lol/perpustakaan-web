@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Dashboard Admin - Kelola Buku</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card shadow animate-fade-in">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Buku Perpustakaan</h5>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">+ Tambah Buku</button>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Total Buku</th> <th>Tersedia</th> <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $book['title'] ?? '-' }}</td>
                        <td>{{ $book['author'] ?? '-' }}</td>
                        <td>{{ $book['publisher'] ?? '-' }}</td>
                        <td>{{ $book['publishYear'] ?? '-' }}</td>
                        
                        <td class="fw-bold">{{ $book['totalCopies'] ?? '-' }}</td>
                        <td class="text-success">{{ $book['availableCopies'] ?? '0' }}</td>
                        
                        <td>
                            <button type="button" class="btn btn-sm btn-warning mb-1" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editBookModal"
                                onclick="fillEditForm('{{ $book['_id'] ?? '' }}', '{{ $book['title'] ?? '' }}', '{{ $book['author'] ?? '' }}', '{{ $book['publisher'] ?? '' }}', '{{ $book['publishYear'] ?? '' }}', '{{ $book['totalCopies'] ?? $book['availableCopies'] ?? '0' }}')">
                                Edit
                            </button>

                            <form action="{{ route('admin.books.destroy', $book['_id'] ?? '') }}" method="POST" class="d-inline" onsubmit="confirmAction(event, this, 'Hapus Buku?', 'Data buku yang dihapus tidak bisa dikembalikan!', '#dc3545', 'Ya, Hapus!')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger mb-1">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Data buku kosong.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Buku Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.books.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul Buku</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Penulis</label>
                        <input type="text" name="author" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Penerbit</label>
                        <input type="text" name="publisher" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Tahun Terbit</label>
                        <input type="number" name="year" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Stok</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Data Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editBookForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul Buku</label>
                        <input type="text" name="title" id="edit_title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Penulis</label>
                        <input type="text" name="author" id="edit_author" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Penerbit</label>
                        <input type="text" name="publisher" id="edit_publisher" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Tahun Terbit</label>
                        <input type="number" name="year" id="edit_year" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Stok</label>
                        <input type="number" name="stock" id="edit_stock" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function fillEditForm(id, title, author, publisher, year, stock) {
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_author').value = author;
        document.getElementById('edit_publisher').value = publisher;
        document.getElementById('edit_year').value = year;
        document.getElementById('edit_stock').value = stock;

        const form = document.getElementById('editBookForm');
        form.action = `/admin/books/${id}`;
    }
</script>
@endsection