@extends('layouts.app')

@section('content')
<div class="row mt-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard Admin - Kelola Denda</h2>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary me-2">Kembali ke Buku</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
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
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Daftar Denda Member</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Denda</th>
                            <th>Alasan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fines as $fine)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $fine['fineCode'] ?? '-' }}</td>
                            <td>{{ $fine['reason'] ?? '-' }}</td>
                            <td>Rp {{ number_format($fine['amount'] ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @if(($fine['status'] ?? '') === 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                @endif
                            </td>
                            <td>
                                @if(($fine['status'] ?? '') !== 'paid')
                                    <form action="{{ route('admin.fines.pay', $fine['_id'] ?? '') }}" method="POST" onsubmit="return confirm('Proses pembayaran tunai untuk denda ini?');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success">Proses Bayar</button>
                                    </form>
                                @else
                                    <span class="text-muted"><small>Selesai</small></span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada catatan denda saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection