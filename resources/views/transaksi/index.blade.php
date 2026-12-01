@extends('layouts.app')

@section('title', 'Transaksi Cucian')

@section('content')
<div class="card-custom mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0">Transaksi Cucian</h2>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i> Data Pelanggan Baru
        </a>
    </div>

    <!-- Form Input Transaksi sesuai Mockup F4 -->
    <div class="p-3 mb-4 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
        <h6 class="fw-bold mb-3 text-secondary">
            <i class="bi bi-cart-plus-fill me-1"></i> Form Input Transaksi Baru
        </h6>

        <form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi">
            @csrf

            <div class="row g-3">
                <!-- 1. Pelanggan -->
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Pelanggan</label>
                    <select name="id_pelanggan" id="selectPelanggan" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelangganList as $p)
                            <option value="{{ $p->id_pelanggan }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                                {{ $p->nama }} ({{ $p->no_hp }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 2. Layanan -->
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Layanan</label>
                    <select name="id_layanan" id="selectLayanan" class="form-select" required>
                        <option value="" data-harga="0" data-satuan="kg">-- Pilih Layanan --</option>
                        @foreach($layananList as $l)
                            <option value="{{ $l->id_layanan }}" data-harga="{{ $l->harga }}" data-satuan="{{ $l->satuan }}" {{ old('id_layanan') == $l->id_layanan ? 'selected' : '' }}>
                                {{ $l->nama_layanan }} - Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 3. Berat / Jumlah -->
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">
                        Berat / Jumlah (<span id="labelSatuan">kg</span>)
                    </label>
                    <input type="number" step="0.1" name="jumlah" id="inputJumlah" class="form-control"
                           placeholder="Contoh: 3.5" value="{{ old('jumlah', 1) }}" required min="0.1">
                </div>

                <!-- 4. Antar Jemput -->
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Layanan Antar Jemput</label>
                    <select name="antar_jemput" class="form-select" required>
                        <option value="Tidak" {{ old('antar_jemput') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                        <option value="Ya" {{ old('antar_jemput') == 'Ya' ? 'selected' : '' }}>Ya (Antar Jemput)</option>
                    </select>
                </div>

                <!-- 5. Pembayaran -->
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status Pembayaran Awal</label>
                    <select name="status_bayar" class="form-select" required>
                        <option value="Belum" {{ old('status_bayar') == 'Belum' ? 'selected' : '' }}>Belum (Bayar saat ambil)</option>
                        <option value="Lunas" {{ old('status_bayar') == 'Lunas' ? 'selected' : '' }}>Lunas (Bayar di awal)</option>
                    </select>
                </div>

                <!-- 6. Catatan -->
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Catatan Tambahan</label>
                    <input type="text" name="catatan" class="form-control" placeholder="Contoh: Pisahkan pakaian putih" value="{{ old('catatan') }}">
                </div>

                <!-- 7. Pilihan Promo Cuci Ke-10 Gratis (Sesuai Opsi 4-B) -->
                <div class="col-12">
                    <div class="form-check p-2 bg-white rounded border">
                        <input class="form-check-input ms-1" type="checkbox" name="promo_ke_10" value="1" id="promoKe10">
                        <label class="form-check-label ms-2 fw-semibold text-success" for="promoKe10">
                            <i class="bi bi-gift-fill me-1"></i> Gunakan Promo Cuci ke-10 Gratis untuk Pelanggan Ini (Total Menjadi Rp 0)
                        </label>
                    </div>
                </div>

                <!-- Live Preview Total Biaya -->
                <div class="col-12">
                    <div class="p-3 bg-white rounded border d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-secondary">Estimasi Total Biaya:</span>
                        <span id="previewTotal" class="fs-4 fw-bold" style="color: var(--color-primary);">Rp 0</span>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary-custom px-4 py-2">
                    <i class="bi bi-check-circle-fill me-1"></i> Simpan Transaksi
                </button>
            </div>
        </form>
    </div>

    <!-- Filter & Pencarian -->
    <div class="row g-2 mb-3">
        <div class="col-md-4">
            <form action="{{ route('transaksi.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari No. Nota atau Nama..." value="{{ request('cari') }}">
                <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap"><i class="bi bi-search"></i> Cari</button>
            </form>
        </div>

        <div class="col-md-8 d-flex justify-content-md-end gap-2 flex-wrap">
            <a href="{{ route('transaksi.index') }}" class="btn btn-sm {{ !request('status_cucian') && !request('status_bayar') ? 'btn-primary-custom' : 'btn-outline-secondary' }}">
                Semua
            </a>
            <a href="{{ route('transaksi.index', ['status_cucian' => 'Proses']) }}" class="btn btn-sm {{ request('status_cucian') == 'Proses' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }}">
                Sedang Proses
            </a>
            <a href="{{ route('transaksi.index', ['status_cucian' => 'Selesai']) }}" class="btn btn-sm {{ request('status_cucian') == 'Selesai' ? 'btn-success-custom' : 'btn-outline-success' }}">
                Siap Diambil
            </a>
            <a href="{{ route('transaksi.index', ['status_bayar' => 'Belum']) }}" class="btn btn-sm {{ request('status_bayar') == 'Belum' ? 'btn-danger-custom' : 'btn-outline-danger' }}">
                Belum Lunas
            </a>
        </div>
    </div>

    <!-- Tabel Transaksi sesuai Mockup F4 -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Nota</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Berat/Qty</th>
                    <th>Total</th>
                    <th>Cucian</th>
                    <th>Bayar</th>
                    <th class="text-center" style="min-width: 280px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                    @php
                        // Template Teks Pemberitahuan siap salin (request #5)
                        $teksPemberitahuan = "Halo Kak {$t->pelanggan->nama},\nCucian Anda dengan No. Nota *{$t->no_nota}* di *LaundryKu* sudah SELESAI dan siap diambil.\nTotal Tagihan: Rp " . number_format($t->total_harga, 0, ',', '.') . " (" . ($t->status_bayar == 'Lunas' ? 'LUNAS' : 'BELUM DIBAYAR') . ").\nTerima kasih!";
                    @endphp
                    <tr>
                        <td class="fw-bold" style="color: var(--color-primary)">
                            {{ $t->no_nota }}
                            <div class="text-muted" style="font-size: 0.75rem;">{{ date('d/m/Y', strtotime($t->tgl_masuk)) }}</div>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $t->pelanggan->nama ?? '-' }}</span>
                            <div class="text-muted small">{{ $t->pelanggan->no_hp ?? '' }}</div>
                        </td>
                        <td>
                            {{ $t->layanan->nama_layanan ?? '-' }}
                            @if($t->antar_jemput == 'Ya')
                                <span class="badge bg-info text-dark" style="font-size: 0.7rem;">Antar Jemput</span>
                            @endif
                        </td>
                        <td>{{ $t->jumlah }} {{ $t->layanan->satuan ?? 'kg' }}</td>
                        <td class="fw-bold">
                            Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                            @if(str_contains($t->catatan ?? '', 'Promo'))
                                <span class="badge bg-success" style="font-size: 0.7rem;">Gratis</span>
                            @endif
                        </td>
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
                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                <!-- Tombol Ubah Status Cucian ke Selesai -->
                                @if($t->status_cucian == 'Proses')
                                    <form action="{{ route('transaksi.status', $t->id_transaksi) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status_cucian" value="Selesai">
                                        <button type="submit" class="btn btn-sm btn-success-custom py-1 px-2" title="Tandai Selesai">
                                            [Selesai]
                                        </button>
                                    </form>
                                @endif

                                <!-- Tombol Salin Pesan WA (sesuai request #5: teks bisa di copy) -->
                                @if($t->status_cucian == 'Selesai' || $t->status_cucian == 'Diambil')
                                    <button type="button" class="btn btn-sm btn-outline-success py-1 px-2"
                                            onclick='bukaModalSalin(@json($teksPemberitahuan))' title="Salin Pesan WA untuk Pelanggan">
                                        <i class="bi bi-clipboard"></i> [Salin Pesan]
                                    </button>
                                @endif

                                <!-- Tombol Ubah Status Cucian ke Diambil -->
                                @if($t->status_cucian == 'Selesai')
                                    <form action="{{ route('transaksi.status', $t->id_transaksi) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status_cucian" value="Diambil">
                                        <button type="submit" class="btn btn-sm btn-secondary py-1 px-2" title="Tandai Diambil">
                                            [Diambil]
                                        </button>
                                    </form>
                                @endif

                                <!-- Tombol Lunasi jika Belum Lunas -->
                                @if($t->status_bayar == 'Belum')
                                    <form action="{{ route('transaksi.lunasi', $t->id_transaksi) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Konfirmasi pelunasan pembayaran transaksi ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger-custom py-1 px-2" title="Tandai Lunas">
                                            [Lunasi]
                                        </button>
                                    </form>
                                @endif

                                <!-- Tombol Cetak Nota -->
                                <a href="{{ route('transaksi.nota', $t->id_transaksi) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="Lihat dan Cetak Nota">
                                    [Nota]
                                </a>

                                <!-- Tombol Hapus (jika salah) -->
                                <form action="{{ route('transaksi.destroy', $t->id_transaksi) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm text-danger border-0 p-1" title="Hapus Transaksi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi cucian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $transaksi->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    const selectLayanan = document.getElementById('selectLayanan');
    const inputJumlah   = document.getElementById('inputJumlah');
    const labelSatuan   = document.getElementById('labelSatuan');
    const previewTotal  = document.getElementById('previewTotal');
    const promoKe10     = document.getElementById('promoKe10');

    function hitungTotal() {
        const selectedOption = selectLayanan.options[selectLayanan.selectedIndex];
        const harga = parseFloat(selectedOption?.getAttribute('data-harga')) || 0;
        const satuan = selectedOption?.getAttribute('data-satuan') || 'kg';
        const jumlah = parseFloat(inputJumlah.value) || 0;

        labelSatuan.innerText = satuan;

        if (promoKe10.checked) {
            previewTotal.innerText = 'Rp 0 (PROMO GRATIS MEMBER)';
            previewTotal.className = 'fs-4 fw-bold text-success';
        } else {
            const total = Math.round(harga * jumlah);
            previewTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
            previewTotal.className = 'fs-4 fw-bold text-primary';
        }
    }

    selectLayanan.addEventListener('change', hitungTotal);
    inputJumlah.addEventListener('input', hitungTotal);
    promoKe10.addEventListener('change', hitungTotal);

    // Hitung pertama kali load
    hitungTotal();
</script>
@endpush
