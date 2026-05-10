<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%$search%"))
                  ->orWhereHas('barang', fn($b) => $b->where('nama', 'like', "%$search%"));
            })
            ->latest()
            ->get();

        $barangs = Barang::where('jumlah', '>', 0)->get();
        $users   = User::all();

        return view('peminjaman.index', compact('peminjamans', 'barangs', 'users', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'barang_id'      => 'required|exists:barangs,id',
            'jumlah'         => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->jumlah < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok barang tidak mencukupi!'])->withInput();
        }

        Peminjaman::create([
            'user_id'         => $request->user_id,
            'barang_id'       => $request->barang_id,
            'jumlah'          => $request->jumlah,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'keterangan'      => $request->keterangan,
            'status'          => 'dipinjam',
            'denda'           => 0,
        ]);

        // Kurangi stok barang
        $barang->decrement('jumlah', $request->jumlah);

        return back()->with('success', 'Peminjaman berhasil ditambahkan!');
    }
}
