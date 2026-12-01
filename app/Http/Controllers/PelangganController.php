<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = Pelanggan::withCount('transaksis')->latest('id_pelanggan')->get();
        $editPelanggan = null;

        if ($request->filled('edit')) {
            $editPelanggan = Pelanggan::find($request->edit);
        }

        return view('pelanggan.index', compact('pelanggan', 'editPelanggan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:50',
            'no_hp'  => 'required|string|max:15',
            'alamat' => 'nullable|string|max:100',
        ], [
            'nama.required'  => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP/WhatsApp wajib diisi.',
        ]);

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $data = $request->validate([
            'nama'   => 'required|string|max:50',
            'no_hp'  => 'required|string|max:15',
            'alamat' => 'nullable|string|max:100',
        ], [
            'nama.required'  => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP/WhatsApp wajib diisi.',
        ]);

        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}
