<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $layanan = Layanan::latest('id_layanan')->get();
        $editLayanan = null;

        if ($request->filled('edit')) {
            $editLayanan = Layanan::find($request->edit);
        }

        return view('layanan.index', compact('layanan', 'editLayanan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:40',
            'harga'        => 'required|numeric|min:0',
            'satuan'       => 'required|string|max:10',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'harga.required'        => 'Harga wajib diisi.',
            'satuan.required'       => 'Satuan wajib dipilih (kg atau unit).',
        ]);

        Layanan::create($data);

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $data = $request->validate([
            'nama_layanan' => 'required|string|max:40',
            'harga'        => 'required|numeric|min:0',
            'satuan'       => 'required|string|max:10',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'harga.required'        => 'Harga wajib diisi.',
            'satuan.required'       => 'Satuan wajib dipilih (kg atau unit).',
        ]);

        $layanan->update($data);

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil dihapus!');
    }
}
