@extends('layouts.app')

@section('title', 'Data Layanan & Harga')

@section('content')
<div class="card-custom mb-4">
    <h2 class="page-title mb-3">Data Layanan & Harga</h2>

    <!-- Form Tambah / Ubah Data sesuai Mockup F4 -->
    <div class="p-3 mb-4 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
        <h6 class="fw-bold mb-3 text-secondary">
            @if($editLayanan)
                <i class="bi bi-pencil-square me-1"></i> Ubah Data Layanan ({{ $editLayanan->nama_layanan }})
            @else
                <i class="bi bi-tag-fill me-1"></i> Form Tambah Layanan
            @endif
        </h6>

        <form action="{{ $editLayanan ? route('layanan.update', $editLayanan->id_layanan) : route('layanan.store') }}" method="POST">
            @csrf
            @if($editLayanan)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Kiloan, Cuci Sofa"
                           value="{{ old('nama_layanan', $editLayanan->nama_layanan ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Harga per Satuan (Rp)</label>
                    <input type="number" name="harga" class="form-control" placeholder="Contoh: 6000"
                           value="{{ old('harga', $editLayanan->harga ?? '') }}" required min="0">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Satuan</label>
                    <select name="satuan" class="form-select" required>
                        <option value="kg" {{ old('satuan', $editLayanan->satuan ?? '') == 'kg' ? 'selected' : '' }}>kg (Kilogram)</option>
                        <option value="unit" {{ old('satuan', $editLayanan->satuan ?? '') == 'unit' ? 'selected' : '' }}>unit (Satuan/Pcs)</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    {{ $editLayanan ? 'Perbarui Data' : 'Simpan' }}
                </button>

                @if($editLayanan)
                    <a href="{{ route('layanan.index') }}" class="btn btn-secondary btn-sm d-flex align-items-center">
                        Batal
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Layanan sesuai Mockup F4 -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th class="text-center" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanan as $idx => $l)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td class="fw-semibold">{{ $l->nama_layanan }}</td>
                        <td>Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $l->satuan }}</span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('layanan.index', ['edit' => $l->id_layanan]) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    [Ubah]
                                </a>

                                <form action="{{ route('layanan.destroy', $l->id_layanan) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')">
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
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada layanan tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
