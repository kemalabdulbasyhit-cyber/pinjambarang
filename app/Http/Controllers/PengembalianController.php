<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->where('status', 'dipinjam')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%$search%"))
                  ->orWhereHas('barang', fn($b) => $b->where('nama', 'like', "%$search%"));
            })
            ->latest()
            ->get();

        return view('pengembalian.index', compact('peminjamans', 'search'));
    }

    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_dikembalikan' => 'required|date',
        ]);

        $tanggalKembali      = $peminjaman->tanggal_kembali;
        $tanggalDikembalikan = \Carbon\Carbon::parse($request->tanggal_dikembalikan);

        $selisihHari = $tanggalDikembalikan->diffInDays($tanggalKembali, false);
        $denda       = $selisihHari < 0 ? abs($selisihHari) * 5000 : 0;
        $status      = $denda > 0 ? 'terlambat' : 'dikembalikan';

        $peminjaman->update([
            'tanggal_dikembalikan' => $request->tanggal_dikembalikan,
            'status'               => $status,
            'denda'                => $denda,
        ]);

        // Kembalikan stok barang
        $peminjaman->barang->increment('jumlah', $peminjaman->jumlah);

        $msg = 'Barang berhasil dikembalikan!';
        if ($denda > 0) {
            $msg .= ' Denda: Rp ' . number_format($denda, 0, ',', '.');
        }

        return back()->with('success', $msg);
    }
}
