<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar transaksi dan form input transaksi baru
     */
    public function index(Request $request)
    {
        $pelangganList = Pelanggan::orderBy('nama', 'asc')->get();
        $layananList   = Layanan::orderBy('nama_layanan', 'asc')->get();

        $query = Transaksi::with(['pelanggan', 'layanan', 'user'])->latest('id_transaksi');

        // Filter berdasarkan status jika ada
        if ($request->filled('status_cucian')) {
            $query->where('status_cucian', $request->status_cucian);
        }

        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->status_bayar);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function($q) use ($cari) {
                $q->where('no_nota', 'like', "%{$cari}%")
                  ->orWhereHas('pelanggan', function($sub) use ($cari) {
                      $sub->where('nama', 'like', "%{$cari}%");
                  });
            });
        }

        $transaksi = $query->paginate(15)->withQueryString();

        return view('transaksi.index', compact('pelangganList', 'layananList', 'transaksi'));
    }

    /**
     * Simpan transaksi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_layanan'   => 'required|exists:layanan,id_layanan',
            'jumlah'       => 'required|numeric|min:0.1',
            'antar_jemput' => 'required|in:Tidak,Ya',
            'status_bayar' => 'required|in:Belum,Lunas',
            'catatan'      => 'nullable|string|max:100',
        ], [
            'id_pelanggan.required' => 'Silakan pilih pelanggan.',
            'id_layanan.required'   => 'Silakan pilih layanan.',
            'jumlah.required'       => 'Berat atau jumlah cucian wajib diisi.',
            'jumlah.min'            => 'Jumlah minimal 0.1.',
        ]);

        $layanan = Layanan::findOrFail($request->id_layanan);

        // Nomor nota otomatis: LDR-YYMMDD-XXX
        $prefix = 'LDR-' . date('ymd') . '-';
        $lastTransaksi = Transaksi::where('no_nota', 'like', $prefix . '%')->latest('id_transaksi')->first();
        if ($lastTransaksi) {
            $lastNumber = (int) substr($lastTransaksi->no_nota, -3);
            $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '001';
        }
        $noNota = $prefix . $nextNumber;

        // Hitung total harga otomatis (harga x berat/jumlah)
        $totalHarga = round($layanan->harga * $request->jumlah);

        // Cek promo cuci ke-10 (sesuai opsi 4-B)
        $catatan = $request->catatan;
        if ($request->boolean('promo_ke_10')) {
            $totalHarga = 0;
            $catatan = trim($catatan . ' (Promo Gratis Cuci Ke-10 Member)');
        }

        Transaksi::create([
            'no_nota'       => $noNota,
            'id_pelanggan'  => $request->id_pelanggan,
            'id_layanan'    => $request->id_layanan,
            'id_user'       => Auth::id(),
            'tgl_masuk'     => date('Y-m-d'),
            'jumlah'        => $request->jumlah,
            'total_harga'   => $totalHarga,
            'antar_jemput'  => $request->antar_jemput,
            'status_cucian' => 'Proses',
            'status_bayar'  => $request->status_bayar,
            'catatan'       => $catatan,
        ]);

        return redirect()->route('transaksi.index')->with('success', "Transaksi berhasil disimpan dengan Nomor Nota: $noNota");
    }

    /**
     * Ubah status cucian (Proses -> Selesai -> Diambil)
     */
    public function updateStatus(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'status_cucian' => 'required|in:Proses,Selesai,Diambil',
        ]);

        $transaksi->status_cucian = $request->status_cucian;
        $transaksi->save();

        return back()->with('success', "Status cucian nota {$transaksi->no_nota} diubah menjadi {$transaksi->status_cucian}.");
    }

    /**
     * Lunasi tagihan pembayaran
     */
    public function lunasi($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->status_bayar = 'Lunas';
        $transaksi->save();

        return back()->with('success', "Pembayaran untuk nota {$transaksi->no_nota} berhasil DILUNASI!");
    }

    /**
     * Tampilkan dan cetak nota cucian
     */
    public function cetakNota($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'layanan', 'user'])->findOrFail($id);

        return view('transaksi.nota', compact('transaksi'));
    }

    /**
     * Hapus transaksi (jika salah input)
     */
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return back()->with('success', 'Data transaksi berhasil dihapus!');
    }
}
