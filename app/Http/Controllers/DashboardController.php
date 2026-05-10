<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\User;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang      = Barang::sum('jumlah');
        $totalUsers       = User::count();
        $totalPeminjaman  = Peminjaman::count();
        $peminjamanAktif  = Peminjaman::where('status', 'dipinjam')->count();

        // Data untuk chart kategori barang
        $categoryData = Barang::selectRaw('kategori, SUM(jumlah) as total')
            ->groupBy('kategori')
            ->get()
            ->map(fn($b) => ['name' => $b->kategori, 'value' => (int)$b->total]);

        // Data untuk chart status peminjaman
        $statusData = Peminjaman::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get()
            ->map(fn($p) => [
                'name'  => match($p->status) {
                    'dipinjam'     => 'Dipinjam',
                    'dikembalikan' => 'Dikembalikan',
                    'terlambat'    => 'Terlambat',
                    default        => $p->status,
                },
                'value' => (int)$p->total,
            ]);

        return view('dashboard.index', compact(
            'totalBarang', 'totalUsers', 'totalPeminjaman',
            'peminjamanAktif', 'categoryData', 'statusData'
        ));
    }
}
