<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Animasi saat mouse mengarah ke card (Hover) */
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-10px); /* Naik 10px */
            box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
            cursor: pointer;
        }

        /* Animasi Katalog Muncul dari Bawah (Entrance) */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in {
            animation: fadeInUp 0.6s ease-out forwards;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">📚 E-Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @if(Session::has('token'))
                        @if(Request::is('admin/*'))
                            <li class="nav-item"><a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Kelola Buku</a></li>
                            <li class="nav-item"><a class="nav-link {{ Request::is('admin/fines') ? 'active' : '' }}" href="{{ route('admin.fines') }}">Denda</a></li>
                        @elseif(Request::is('member/*'))
                            <li class="nav-item"><a class="nav-link {{ Request::is('member/dashboard') ? 'active' : '' }}" href="{{ route('member.dashboard') }}">Katalog</a></li>
                            <li class="nav-item"><a class="nav-link {{ Request::is('member/history') ? 'active' : '' }}" href="{{ route('member.history') }}">Riwayat Pinjaman</a></li>
                        @endif
                    @endif
                </ul>
                
                @if(Session::has('token'))
                <div class="d-flex align-items-center gap-3">
                    <span class="text-light">Halo, {{ Session::get('user')['name'] ?? 'Pengguna' }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Fungsi serbaguna untuk memunculkan SweetAlert sebelum form dikirim
        function confirmAction(event, form, title, text, confirmColor, confirmText) {
            event.preventDefault(); // Cegah form langsung terkirim
            
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Lanjutkan pengiriman form jika user klik 'Ya'
                }
            })
        }
    </script>
</body>
</html>