@extends('layouts.app')

@section('title', 'Data Pengeluaran')

@section('content')
<div class="card-custom mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0">Catat Pengeluaran</h2>

        <form action="{{ route('pengeluaran.index') }}" method="GET" class="d-flex gap-2 align-items-center">
            <label class="small fw-semibold text-secondary text-nowrap">Filter Bulan:</label>
            <input type="month" name="bulan" class="form-control form-control-sm" value="{{ $bulanDipilih }}" onchange="this.form.submit()">
        </form>
    </div>

    <!-- Form Tambah / Ubah Pengeluaran -->
    <div class="p-3 mb-4 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
        <h6 class="fw-bold mb-3 text-secondary">
            @if($editPengeluaran)
                <i class="bi bi-pencil-square me-1"></i> Ubah Data Pengeluaran
            @else
                <i class="bi bi-cash-stack me-1"></i> Form Tambah Pengeluaran
            @endif
        </h6>

        <form action="{{ $editPengeluaran ? route('pengeluaran.update', $editPengeluaran->id_pengeluaran) : route('pengeluaran.store') }}" method="POST">
            @csrf
            @if($editPengeluaran)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                           value="{{ old('tanggal', $editPengeluaran->tanggal ?? date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Keterangan Biaya</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Beli deterjen 5kg, parfum, plastik laundry"
                           value="{{ old('keterangan', $editPengeluaran->keterangan ?? '') }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control" placeholder="Contoh: 50000"
                           value="{{ old('nominal', $editPengeluaran->nominal ?? '') }}" required min="1">
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    {{ $editPengeluaran ? 'Perbarui Pengeluaran' : 'Simpan Pengeluaran' }}
                </button>

                @if($editPengeluaran)
                    <a href="{{ route('pengeluaran.index', ['bulan' => $bulanDipilih]) }}" class="btn btn-secondary btn-sm d-flex align-items-center">
                        Batal
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Ringkasan Pengeluaran -->
    <div class="alert alert-secondary d-flex justify-content-between align-items-center py-2 px-3 mb-3">
        <span><i class="bi bi-calendar-event me-1"></i> Total Pengeluaran Bulan <strong>{{ date('F Y', strtotime($bulanDipilih . '-01')) }}</strong>:</span>
        <span class="fs-5 fw-bold text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
    </div>

    <!-- Tabel Pengeluaran -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Nominal</th>
                    <th>Dicatat Oleh</th>
                    <th class="text-center" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengeluaran as $idx => $p)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ date('d-m-Y', strtotime($p->tanggal)) }}</td>
                        <td class="fw-semibold">{{ $p->keterangan }}</td>
                        <td class="text-danger fw-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                        <td>{{ $p->user->nama_lengkap ?? 'Admin' }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('pengeluaran.index', ['bulan' => $bulanDipilih, 'edit' => $p->id_pengeluaran]) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    [Ubah]
                                </a>

                                <form action="{{ route('pengeluaran.destroy', $p->id_pengeluaran) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pengeluaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2">
                                        [Hapus]
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada catatan pengeluaran pada bulan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
