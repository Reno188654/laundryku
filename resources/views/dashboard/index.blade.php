@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card-custom mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title mb-1">Dashboard</h2>
            <p class="text-muted mb-0">Selamat datang, <strong>{{ Auth::user()->nama_lengkap ?? 'Admin Laundry' }}</strong>.</p>
        </div>
        <div>
            <a href="{{ route('transaksi.index') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
            </a>
        </div>
    </div>

    <!-- 4 Kotak Ringkasan sesuai Mockup F4 -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-number">{{ $transaksiHariIni }}</div>
                <div class="stat-label">Transaksi Hari Ini</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-number">{{ $sedangDicuci }}</div>
                <div class="stat-label">Sedang Dicuci</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-number">{{ $siapDiambil }}</div>
                <div class="stat-label">Siap Diambil</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-number">Rp {{ number_format($pemasukanHariIni, 0, ',', '.') }}</div>
                <div class="stat-label">Pemasukan Hari Ini</div>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi Terkini -->
    <div class="mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0 text-secondary"><i class="bi bi-clock-history me-1"></i> 5 Transaksi Terkini</h5>
            <a href="{{ route('transaksi.index') }}" class="small text-decoration-none fw-semibold" style="color: var(--color-primary)">
                Lihat Semua Transaksi &rarr;
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nota</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Jumlah / Berat</th>
                        <th>Total</th>
                        <th>Cucian</th>
                        <th>Bayar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $t)
                        <tr>
                            <td class="fw-bold text-primary">{{ $t->no_nota }}</td>
                            <td>{{ $t->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $t->layanan->nama_layanan ?? '-' }}</td>
                            <td>{{ $t->jumlah }} {{ $t->layanan->satuan ?? 'kg' }}</td>
                            <td class="fw-semibold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if($t->status_cucian == 'Proses')
                                    <span class="badge-proses">Proses</span>
                                @elseif($t->status_cucian == 'Selesai')
                                    <span class="badge-selesai">Selesai</span>
                                @else
                                    <span class="badge-diambil">Diambil</span>
                                @endif
                            </td>
                            <td>
                                @if($t->status_bayar == 'Lunas')
                                    <span class="badge-lunas">Lunas</span>
                                @else
                                    <span class="badge-belum">Belum</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transaksi.nota', $t->id_transaksi) }}" class="btn btn-sm btn-outline-primary" title="Cetak Nota">
                                    <i class="bi bi-receipt"></i> Nota
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
