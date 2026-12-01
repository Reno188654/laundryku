@extends('layouts.app')

@section('title', 'Laporan Keuangan Bulanan')

@section('content')
<div class="card-custom mb-4">
    <h2 class="page-title mb-3">Laporan Keuangan Bulanan</h2>

    <!-- Form Pilih Bulan & Cetak sesuai Mockup F4 -->
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-6">
            <form action="{{ route('laporan.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <label class="small fw-semibold text-secondary text-nowrap">Pilih Bulan:</label>
                <input type="month" name="bulan" class="form-control" style="max-width: 200px;" value="{{ $bulan }}">
                <button type="submit" class="btn btn-primary-custom text-nowrap">
                    <i class="bi bi-funnel me-1"></i> Tampilkan
                </button>
            </form>
        </div>

        <div class="col-md-6 text-md-end">
            <a href="{{ route('laporan.cetak', ['bulan' => $bulan]) }}" target="_blank" class="btn btn-success-custom">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </a>
        </div>
    </div>

    <!-- Ringkasan Keuangan sesuai Mockup F4 -->
    <div class="table-responsive mb-4">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 50%;">Keterangan</th>
                    <th class="text-end" style="width: 50%;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">Total Pemasukan (Transaksi Lunas)</td>
                    <td class="text-end fw-bold text-success fs-5">
                        Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold">Total Pengeluaran (Operasional)</td>
                    <td class="text-end fw-bold text-danger fs-5">
                        Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                    </td>
                </tr>
                <tr style="background-color: #E8F5E9;">
                    <td class="fw-bold fs-5" style="color: var(--color-primary)">Keuntungan Bersih</td>
                    <td class="text-end fw-bold fs-4 {{ $keuntunganBersih >= 0 ? 'text-success' : 'text-danger' }}">
                        Rp {{ number_format($keuntunganBersih, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    @if($totalBelumLunas > 0)
        <div class="alert alert-warning py-2 px-3 small mb-4">
            <i class="bi bi-info-circle me-1"></i> Catatan: Masih terdapat tagihan cucian belum lunas pada bulan ini sebesar <strong>Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</strong>.
        </div>
    @endif

    <!-- Rincian Transaksi Pemasukan -->
    <div class="mt-4">
        <h5 class="fw-bold text-secondary mb-3">
            <i class="bi bi-journal-text me-1"></i> Rincian Transaksi Pemasukan ({{ date('F Y', strtotime($bulan . '-01')) }})
        </h5>

        <div class="table-responsive mb-4">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 120px;">Tanggal</th>
                        <th>Nota</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $t)
                        <tr>
                            <td>{{ date('d-m-Y', strtotime($t->tgl_masuk)) }}</td>
                            <td class="fw-bold text-primary">{{ $t->no_nota }}</td>
                            <td>{{ $t->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $t->layanan->nama_layanan ?? '-' }} ({{ $t->jumlah }} {{ $t->layanan->satuan ?? 'kg' }})</td>
                            <td>
                                @if($t->status_bayar == 'Lunas')
                                    <span class="badge-lunas">Lunas</span>
                                @else
                                    <span class="badge-belum">Belum</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi pada bulan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rincian Pengeluaran -->
    <div class="mt-4">
        <h5 class="fw-bold text-secondary mb-3">
            <i class="bi bi-receipt me-1"></i> Rincian Pengeluaran Operasional ({{ date('F Y', strtotime($bulan . '-01')) }})
        </h5>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 120px;">Tanggal</th>
                        <th>Keterangan</th>
                        <th class="text-end">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengeluaran as $p)
                        <tr>
                            <td>{{ date('d-m-Y', strtotime($p->tanggal)) }}</td>
                            <td class="fw-semibold">{{ $p->keterangan }}</td>
                            <td class="text-end fw-bold text-danger">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Tidak ada pengeluaran pada bulan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
