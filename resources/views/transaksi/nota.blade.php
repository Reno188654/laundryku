@extends('layouts.app')

@section('title', 'Nota ' . $transaksi->no_nota)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card-custom p-4 shadow-sm border bg-white" id="notaPrintArea">
            <!-- Header Nota -->
            <div class="text-center pb-3 border-bottom">
                <h3 class="fw-bold mb-0" style="color: var(--color-primary); letter-spacing: 1px;">
                    <i class="bi bi-water"></i> LAUNDRYKU
                </h3>
                <p class="text-muted small mb-0">Sistem Informasi Pengelolaan Kasir Laundry</p>
                <p class="small text-secondary mb-0">Jl. Babakan Surabaya No. 12, Kiaracondong, Bandung</p>
                <p class="small text-secondary mb-0">Telp / WhatsApp: 0812-3456-7890</p>
            </div>

            <!-- Detail Nota -->
            <div class="py-3 border-bottom small">
                <div class="row g-1">
                    <div class="col-6">
                        <span class="text-muted">No. Nota:</span>
                        <div class="fw-bold text-dark">{{ $transaksi->no_nota }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <span class="text-muted">Tanggal:</span>
                        <div class="fw-semibold">{{ date('d F Y', strtotime($transaksi->tgl_masuk)) }}</div>
                    </div>
                    <div class="col-6 mt-2">
                        <span class="text-muted">Pelanggan:</span>
                        <div class="fw-bold">{{ $transaksi->pelanggan->nama ?? '-' }}</div>
                        <div class="text-muted">{{ $transaksi->pelanggan->no_hp ?? '-' }}</div>
                    </div>
                    <div class="col-6 mt-2 text-end">
                        <span class="text-muted">Kasir:</span>
                        <div class="fw-semibold">{{ $transaksi->user->nama_lengkap ?? 'Kasir Laundry' }}</div>
                        <div class="text-muted">{{ $transaksi->pelanggan->alamat ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <!-- Tabel Rincian -->
            <div class="py-3 border-bottom">
                <table class="w-100 small">
                    <thead>
                        <tr class="border-bottom text-muted">
                            <th class="py-1">Layanan</th>
                            <th class="text-center py-1">Jumlah</th>
                            <th class="text-end py-1">Tarif</th>
                            <th class="text-end py-1">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="py-2">
                                <span class="fw-bold">{{ $transaksi->layanan->nama_layanan }}</span>
                                @if($transaksi->antar_jemput == 'Ya')
                                    <div class="text-muted" style="font-size: 0.75rem;">+ Antar Jemput</div>
                                @endif
                                @if($transaksi->catatan)
                                    <div class="text-muted fst-italic" style="font-size: 0.75rem;">Ket: {{ $transaksi->catatan }}</div>
                                @endif
                            </td>
                            <td class="text-center py-2">{{ $transaksi->jumlah }} {{ $transaksi->layanan->satuan }}</td>
                            <td class="text-end py-2">Rp {{ number_format($transaksi->layanan->harga, 0, ',', '.') }}</td>
                            <td class="text-end py-2 fw-semibold">
                                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Total Biaya & Status -->
            <div class="py-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fs-6 fw-bold">TOTAL BIAYA:</span>
                    <span class="fs-4 fw-bold" style="color: var(--color-primary)">
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center small">
                    <div>
                        Status Cucian:
                        <span class="fw-bold {{ $transaksi->status_cucian == 'Selesai' ? 'text-success' : 'text-primary' }}">
                            {{ strtoupper($transaksi->status_cucian) }}
                        </span>
                    </div>
                    <div>
                        Pembayaran:
                        @if($transaksi->status_bayar == 'Lunas')
                            <span class="badge bg-success fs-6 py-1 px-3">LUNAS</span>
                        @else
                            <span class="badge bg-danger fs-6 py-1 px-3">BELUM LUNAS</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Syarat & Ketentuan -->
            <div class="pt-3 text-center text-muted" style="font-size: 0.75rem;">
                <p class="mb-1"><strong>Syarat & Ketentuan Cucian:</strong></p>
                <p class="mb-1">1. Pengambilan barang wajib menyertakan nota ini.</p>
                <p class="mb-1">2. Cucian yang tidak diambil lebih dari 30 hari bukan tanggung jawab kami.</p>
                <p class="mb-0 fw-semibold">Terima kasih telah mempercayakan cucian Anda kepada LaundryKu!</p>
            </div>
        </div>

        <!-- Tombol Aksi (Tidak tercetak) -->
        <div class="d-flex justify-content-between mt-3 no-print">
            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Transaksi
            </a>

            <div class="d-flex gap-2">
                @php
                    $teksWA = "Halo Kak {$transaksi->pelanggan->nama},\nCucian Anda dengan No. Nota *{$transaksi->no_nota}* di *LaundryKu* sudah SELESAI dan siap diambil.\nTotal Tagihan: Rp " . number_format($transaksi->total_harga, 0, ',', '.') . " (" . ($transaksi->status_bayar == 'Lunas' ? 'LUNAS' : 'BELUM DIBAYAR') . ").\nTerima kasih!";
                @endphp
                <button type="button" class="btn btn-outline-success" onclick='bukaModalSalin(@json($teksWA))'>
                    <i class="bi bi-clipboard me-1"></i> Salin Teks
                </button>

                <button type="button" class="btn btn-success-custom" onclick="window.print()">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Nota
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
