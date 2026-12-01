<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - LaundryKu</title>

    <!-- Bootstrap 5 CSS & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #1565C0;
            --color-success: #2E7D32;
            --color-bg: #F4F6F8;
            --color-danger: #C62828;
            --color-warning: #EF6C00;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--color-bg);
            color: #2D3748;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navbar */
        .navbar-custom {
            background-color: var(--color-primary);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 0.75rem 1.5rem;
        }

        .navbar-custom .navbar-brand {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }

        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.15);
        }

        /* Cards and Elements */
        .card-custom {
            background: #ffffff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            padding: 1.5rem;
        }

        .page-title {
            color: var(--color-primary);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .table-custom {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .table-custom thead th {
            background-color: var(--color-primary);
            color: #ffffff;
            font-weight: 600;
            padding: 0.75rem 1rem;
            border: none;
        }

        .table-custom thead th:first-child {
            border-top-left-radius: 8px;
        }

        .table-custom thead th:last-child {
            border-top-right-radius: 8px;
        }

        .table-custom tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #EDF2F7;
            background: #ffffff;
        }

        .table-custom tbody tr:hover td {
            background-color: #F8FAFC;
        }

        /* Buttons matching color palette */
        .btn-primary-custom {
            background-color: var(--color-primary);
            color: #ffffff;
            border: none;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 6px;
        }
        .btn-primary-custom:hover {
            background-color: #0D47A1;
            color: #ffffff;
        }

        .btn-success-custom {
            background-color: var(--color-success);
            color: #ffffff;
            border: none;
            font-weight: 600;
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
        }
        .btn-success-custom:hover {
            background-color: #1B5E20;
            color: #ffffff;
        }

        .btn-danger-custom {
            background-color: var(--color-danger);
            color: #ffffff;
            border: none;
            font-weight: 600;
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
        }
        .btn-danger-custom:hover {
            background-color: #B71C1C;
            color: #ffffff;
        }

        /* Stat cards */
        .stat-card {
            background: #E3F2FD;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid #BBDEFB;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .stat-card .stat-number {
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 0.25rem;
        }
        .stat-card .stat-label {
            font-size: 0.9rem;
            color: #546E7A;
            font-weight: 500;
        }

        /* Badge status */
        .badge-proses {
            background-color: #FFF3E0;
            color: #E65100;
            border: 1px solid #FFE0B2;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            font-weight: 600;
        }
        .badge-selesai {
            background-color: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            font-weight: 600;
        }
        .badge-diambil {
            background-color: #ECEFF1;
            color: #455A64;
            border: 1px solid #CFD8DC;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            font-weight: 600;
        }
        .badge-belum {
            background-color: #FFEBEE;
            color: #C62828;
            border: 1px solid #FFCDD2;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            font-weight: 600;
        }
        .badge-lunas {
            background-color: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            font-weight: 600;
        }

        @media print {
            .navbar-custom, .btn, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .card-custom {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Top Navigation Bar sesuai F3 & F4 -->
    <nav class="navbar navbar-expand-lg navbar-custom no-print">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
                <i class="bi bi-water me-2"></i> LaundryKu
            </a>
            <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <i class="bi bi-list fs-2 text-white"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                            Pelanggan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" href="{{ route('layanan.index') }}">
                            Layanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">
                            Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}" href="{{ route('pengeluaran.index') }}">
                            Pengeluaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                            Laporan
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3 text-white">
                        <small class="opacity-75">Halo,</small> <strong>{{ Auth::user()->nama_lengkap ?? 'Kasir' }}</strong>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm px-3" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                                Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="container-fluid px-lg-4 py-4 flex-grow-1">
        <!-- Flash Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <strong><i class="bi bi-exclamation-octagon-fill me-2"></i> Terjadi kesalahan input:</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Modal Salin Pesan (Pengganti tombol WA sesuai request #5) -->
    <div class="modal fade" id="modalSalinPesan" tabindex="-1" aria-labelledby="modalSalinLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header text-white" style="background-color: var(--color-primary);">
                    <h5 class="modal-title" id="modalSalinLabel"><i class="bi bi-chat-quote-fill me-2"></i> Teks Pemberitahuan Pelanggan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-2">Salin teks di bawah ini lalu tempel (paste) ke chat pelanggan:</p>
                    <textarea id="salinPesanTextarea" class="form-control" rows="5" readonly style="background-color: #F8FAFC; font-family: monospace;"></textarea>
                    <div id="copyAlert" class="text-success small mt-2 fw-semibold d-none">
                        <i class="bi bi-check-circle"></i> Pesan berhasil disalin ke clipboard!
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-success-custom btn-sm" onclick="salinKeClipboard()">
                        <i class="bi bi-clipboard-check me-1"></i> Salin Teks
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function bukaModalSalin(pesan) {
            document.getElementById('salinPesanTextarea').value = pesan;
            document.getElementById('copyAlert').classList.add('d-none');
            const modal = new bootstrap.Modal(document.getElementById('modalSalinPesan'));
            modal.show();
        }

        function salinKeClipboard() {
            const textarea = document.getElementById('salinPesanTextarea');
            textarea.select();
            textarea.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(textarea.value).then(() => {
                document.getElementById('copyAlert').classList.remove('d-none');
            }).catch(() => {
                // fallback
                document.execCommand('copy');
                document.getElementById('copyAlert').classList.remove('d-none');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
