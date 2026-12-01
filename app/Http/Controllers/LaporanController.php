<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Tampilkan laporan bulanan
     */
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('Y-m'));

        $parts = explode('-', $bulan);
        $tahun = $parts[0] ?? date('Y');
        $bln   = $parts[1] ?? date('m');

        // Transaksi pada bulan tersebut
        $transaksi = Transaksi::with(['pelanggan', 'layanan'])
            ->whereYear('tgl_masuk', $tahun)
            ->whereMonth('tgl_masuk', $bln)
            ->orderBy('tgl_masuk', 'asc')
            ->get();

        // Pengeluaran pada bulan tersebut
        $pengeluaran = Pengeluaran::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bln)
            ->orderBy('tanggal', 'asc')
            ->get();

        // Perhitungan Keuangan
        // Pemasukan = Transaksi yang lunas (atau semua total transaksi sesuai kebijakan pembukuan)
        $totalPemasukan = $transaksi->where('status_bayar', 'Lunas')->sum('total_harga');
        $totalBelumLunas = $transaksi->where('status_bayar', 'Belum')->sum('total_harga');
        $totalPengeluaran = $pengeluaran->sum('nominal');
        $keuntunganBersih = $totalPemasukan - $totalPengeluaran;

        return view('laporan.index', compact(
            'bulan',
            'transaksi',
            'pengeluaran',
            'totalPemasukan',
            'totalBelumLunas',
            'totalPengeluaran',
            'keuntunganBersih'
        ));
    }

    /**
     * Tampilkan halaman khusus cetak laporan bulanan
     */
    public function cetak(Request $request)
    {
        $bulan = $request->input('bulan', date('Y-m'));

        $parts = explode('-', $bulan);
        $tahun = $parts[0] ?? date('Y');
        $bln   = $parts[1] ?? date('m');

        $transaksi = Transaksi::with(['pelanggan', 'layanan'])
            ->whereYear('tgl_masuk', $tahun)
            ->whereMonth('tgl_masuk', $bln)
            ->orderBy('tgl_masuk', 'asc')
            ->get();

        $pengeluaran = Pengeluaran::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bln)
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalPemasukan = $transaksi->where('status_bayar', 'Lunas')->sum('total_harga');
        $totalPengeluaran = $pengeluaran->sum('nominal');
        $keuntunganBersih = $totalPemasukan - $totalPengeluaran;

        return view('laporan.cetak', compact(
            'bulan',
            'transaksi',
            'pengeluaran',
            'totalPemasukan',
            'totalPengeluaran',
            'keuntunganBersih'
        ));
    }
}
