<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');

        $transaksiHariIni = Transaksi::whereDate('tgl_masuk', $today)->count();
        $sedangDicuci     = Transaksi::where('status_cucian', 'Proses')->count();
        $siapDiambil      = Transaksi::where('status_cucian', 'Selesai')->count();
        $pemasukanHariIni = Transaksi::whereDate('tgl_masuk', $today)
            ->where('status_bayar', 'Lunas')
            ->sum('total_harga');

        $transaksiTerbaru = Transaksi::with(['pelanggan', 'layanan'])
            ->latest('id_transaksi')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'transaksiHariIni',
            'sedangDicuci',
            'siapDiambil',
            'pemasukanHariIni',
            'transaksiTerbaru'
        ));
    }
}
