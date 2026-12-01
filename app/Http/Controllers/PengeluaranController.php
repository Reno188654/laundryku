<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $bulanDipilih = $request->input('bulan', date('Y-m'));

        $query = Pengeluaran::with('user')->orderBy('tanggal', 'desc');

        if ($request->filled('bulan')) {
            $parts = explode('-', $bulanDipilih);
            if (count($parts) === 2) {
                $query->whereYear('tanggal', $parts[0])
                      ->whereMonth('tanggal', $parts[1]);
            }
        }

        $pengeluaran = $query->get();
        $totalPengeluaran = $pengeluaran->sum('nominal');

        $editPengeluaran = null;
        if ($request->filled('edit')) {
            $editPengeluaran = Pengeluaran::find($request->edit);
        }

        return view('pengeluaran.index', compact('pengeluaran', 'totalPengeluaran', 'bulanDipilih', 'editPengeluaran'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string|max:80',
            'nominal'    => 'required|numeric|min:1',
        ], [
            'tanggal.required'    => 'Tanggal pengeluaran wajib diisi.',
            'keterangan.required' => 'Keterangan pengeluaran wajib diisi.',
            'nominal.required'    => 'Nominal pengeluaran wajib diisi.',
        ]);

        $data['id_user'] = Auth::id();

        Pengeluaran::create($data);

        return redirect()->route('pengeluaran.index', ['bulan' => substr($data['tanggal'], 0, 7)])
                         ->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function update(Request $request, $id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        $data = $request->validate([
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string|max:80',
            'nominal'    => 'required|numeric|min:1',
        ]);

        $pengeluaran->update($data);

        return redirect()->route('pengeluaran.index', ['bulan' => substr($data['tanggal'], 0, 7)])
                         ->with('success', 'Data pengeluaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $bulan = substr($pengeluaran->tanggal, 0, 7);
        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index', ['bulan' => $bulan])
                         ->with('success', 'Data pengeluaran berhasil dihapus!');
    }
}
