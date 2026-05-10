<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $barangs = Barang::when($search, function ($q) use ($search) {
            $q->where('nama', 'like', "%$search%")
              ->orWhere('kode', 'like', "%$search%")
              ->orWhere('kategori', 'like', "%$search%");
        })->latest()->get();

        return view('barang.index', compact('barangs', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'     => 'required|unique:barangs,kode',
            'nama'     => 'required',
            'kategori' => 'required',
            'jumlah'   => 'required|integer|min:0',
            'kondisi'  => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        ]);

        Barang::create($request->only('kode', 'nama', 'kategori', 'jumlah', 'kondisi'));

        return back()->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode'     => 'required|unique:barangs,kode,' . $barang->id,
            'nama'     => 'required',
            'kategori' => 'required',
            'jumlah'   => 'required|integer|min:0',
            'kondisi'  => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        ]);

        $barang->update($request->only('kode', 'nama', 'kategori', 'jumlah', 'kondisi'));

        return back()->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return back()->with('success', 'Barang berhasil dihapus!');
    }
}
