@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')
<div class="card-custom mb-4">
    <h2 class="page-title mb-3">Data Pelanggan</h2>

    <!-- Form Tambah / Ubah Data sesuai Mockup F4 -->
    <div class="p-3 mb-4 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
        <h6 class="fw-bold mb-3 text-secondary">
            @if($editPelanggan)
                <i class="bi bi-pencil-square me-1"></i> Ubah Data Pelanggan ({{ $editPelanggan->nama }})
            @else
                <i class="bi bi-person-plus-fill me-1"></i> Form Tambah Pelanggan
            @endif
        </h6>

        <form action="{{ $editPelanggan ? route('pelanggan.update', $editPelanggan->id_pelanggan) : route('pelanggan.store') }}" method="POST">
            @csrf
            @if($editPelanggan)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Nama Pelanggan</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Andi Saputra"
                           value="{{ old('nama', $editPelanggan->nama ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789"
                           value="{{ old('no_hp', $editPelanggan->no_hp ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Alamat</label>
                    <input type="text" name="alamat" class="form-control" placeholder="Contoh: Bandung"
                           value="{{ old('alamat', $editPelanggan->alamat ?? '') }}">
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    {{ $editPelanggan ? 'Perbarui Data' : 'Simpan' }}
                </button>

                @if($editPelanggan)
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary btn-sm d-flex align-items-center">
                        Batal
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Pelanggan sesuai Mockup F4 -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Total Transaksi</th>
                    <th class="text-center" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggan as $idx => $p)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td class="fw-semibold">{{ $p->nama }}</td>
                        <td>{{ $p->no_hp }}</td>
                        <td>{{ $p->alamat ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $p->transaksis_count }} kali cuci
                            </span>
                            @if($p->transaksis_count % 10 == 9)
                                <span class="badge bg-warning text-dark ms-1" title="Cucian berikutnya berhak gratis 1x!">
                                    Promo Mendatang!
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('pelanggan.index', ['edit' => $p->id_pelanggan]) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    [Ubah]
                                </a>

                                <form action="{{ route('pelanggan.destroy', $p->id_pelanggan) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelanggan ini?')">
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
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
