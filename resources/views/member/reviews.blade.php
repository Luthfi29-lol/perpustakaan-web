@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Komentar & Ulasan Buku</h2>
        
        <div>
            <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">Kembali ke Katalog</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            @forelse($reviews as $review)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold mb-1">
                                {{ is_array($review['member'] ?? null) ? ($review['member']['name'] ?? 'Member Anonim') : 'Member Anonim' }}
                            </h6>
                            <small class="text-muted">{{ substr($review['createdAt'] ?? '', 0, 10) }}</small>
                        </div>
                        
                        <div class="text-warning mb-2">
                            @php $rating = $review['rating'] ?? 0; @endphp
                            @for($i = 1; $i <= 5; $i++)
                                {!! $i <= $rating ? '&#9733;' : '&#9734;' !!}
                            @endfor
                        </div>

                        <p class="mb-0 text-dark">{{ $review['comment'] ?? 'Tidak ada komentar.' }}</p>
                    </div>
                </div>
            @empty
                <div class="alert alert-info text-center">
                    Belum ada ulasan untuk buku ini. Jadilah yang pertama memberikan ulasan setelah meminjamnya!
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection