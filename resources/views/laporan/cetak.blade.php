<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan Bulanan - {{ date('F Y', strtotime($bulan . '-01')) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #000;
            background: #fff;
            padding: 20px;
        }

        .header-laporan {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header-laporan h2 {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .table-laporan {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table-laporan th, .table-laporan td {
            border: 1px solid #000;
            padding: 6px 10px;
            font-size: 13px;
        }

        .table-laporan th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .signature-box {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak / Kembali -->
    <div class="no-print mb-4 d-flex gap-2">
        <button onclick="window.print()" class="btn btn-success">
            <i class="bi bi-printer"></i> Cetak / Simpan ke PDF
        </button>
        <button onclick="window.close()" class="btn btn-secondary">
            Tutup Halaman
        </button>
    </div>

    <!-- Kop Laporan -->
    <div class="header-laporan">
        <h2>LAUNDRYKU</h2>
        <p class="mb-0">Sistem Informasi Pengelolaan Kasir Laundry Berbasis Web</p>
        <p class="mb-0 small text-muted">Jl. Babakan Surabaya No. 12, Kiaracondong, Bandung | Telp: 0812-3456-7890</p>
        <h4 class="mt-3 fw-bold text-uppercase">Laporan Rekapitulasi Keuangan Bulanan</h4>
        <p class="mb-0">Periode: <strong>{{ date('F Y', strtotime($bulan . '-01')) }}</strong></p>
    </div>

    <!-- Ringkasan Laporan Keuangan -->
    <h6 class="fw-bold mb-2">I. RINGKASAN KEUANGAN</h6>
    <table class="table-laporan mb-4" style="max-width: 500px;">
        <tr>
            <th class="text-start">Total Pemasukan (Cucian Lunas)</th>
            <td class="text-end fw-bold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th class="text-start">Total Pengeluaran (Operasional)</th>
            <td class="text-end fw-bold">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
        </tr>
        <tr style="background-color: #e8f5e9;">
            <th class="text-start fs-6">KEUNTUNGAN BERSIH</th>
            <td class="text-end fw-bold fs-6">Rp {{ number_format($keuntunganBersih, 0, ',', '.') }}</td>
        </tr>
    </table>

    <!-- Rincian Pemasukan -->
    <h6 class="fw-bold mb-2">II. RINCIAN TRANSAKSI CUCIAN</h6>
    <table class="table-laporan mb-4">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Tanggal</th>
                <th>No. Nota</th>
                <th>Nama Pelanggan</th>
                <th>Layanan</th>
                <th>Jumlah</th>
                <th>Status Bayar</th>
                <th>Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $idx => $t)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ date('d-m-Y', strtotime($t->tgl_masuk)) }}</td>
                    <td class="fw-bold">{{ $t->no_nota }}</td>
                    <td>{{ $t->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $t->layanan->nama_layanan ?? '-' }}</td>
                    <td class="text-center">{{ $t->jumlah }} {{ $t->layanan->satuan ?? 'kg' }}</td>
                    <td class="text-center">{{ $t->status_bayar }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-2 text-muted">Tidak ada transaksi pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Rincian Pengeluaran -->
    <h6 class="fw-bold mb-2">III. RINCIAN PENGELUARAN OPERASIONAL</h6>
    <table class="table-laporan mb-4">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Tanggal</th>
                <th>Keterangan Pengeluaran</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengeluaran as $idx => $p)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ date('d-m-Y', strtotime($p->tanggal)) }}</td>
                    <td>{{ $p->keterangan }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-2 text-muted">Tidak ada pengeluaran pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan Kasir / Pemilik -->
    <div class="row mt-5">
        <div class="col-6"></div>
        <div class="col-6 text-end pe-5">
            <p class="mb-1">Bandung, {{ date('d F Y') }}</p>
            <p class="mb-5">Mengetahui, Pemilik LaundryKu</p>
            <p class="fw-bold mb-0 text-decoration-underline">Admin / Kasir Laundry</p>
        </div>
    </div>

</body>
</html>
