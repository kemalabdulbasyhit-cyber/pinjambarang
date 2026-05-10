@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-1">Dashboard</h1>
        <p class="text-gray-500">Selamat datang di Sistem Peminjaman Barang</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card p-6 hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Total Barang</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $totalBarang }}</h3>
                    <p class="text-xs text-green-600 mt-2 font-medium">✅ Tersedia</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>

        <div class="card p-6 hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Total User</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</h3>
                    <p class="text-xs text-blue-600 mt-2 font-medium">👥 Terdaftar</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="card p-6 hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Total Peminjaman</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $totalPeminjaman }}</h3>
                    <p class="text-xs text-green-600 mt-2 font-medium">📋 Transaksi</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
            </div>
        </div>

        <div class="card p-6 hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Peminjaman Aktif</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $peminjamanAktif }}</h3>
                    <p class="text-xs text-orange-600 mt-2 font-medium">⚠️ Belum Kembali</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Kategori Barang</h3>
            @if($categoryData->count() > 0)
                <canvas id="categoryChart" height="220"></canvas>
            @else
                <div class="h-52 flex items-center justify-center text-gray-400">Tidak ada data barang</div>
            @endif
        </div>

        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Peminjaman</h3>
            @if($statusData->count() > 0)
                <canvas id="statusChart" height="220"></canvas>
            @else
                <div class="h-52 flex items-center justify-center text-gray-400">Tidak ada data peminjaman</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const categoryData = @json($categoryData);
const statusData   = @json($statusData);

if (categoryData.length > 0) {
    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: categoryData.map(d => d.name),
            datasets: [{ label: 'Jumlah', data: categoryData.map(d => d.value), backgroundColor: 'rgba(99,102,241,0.8)', borderRadius: 8, borderSkipped: false }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f3f4f6' } }, x: { grid: { display: false } } } }
    });
}

if (statusData.length > 0) {
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusData.map(d => d.name),
            datasets: [{ data: statusData.map(d => d.value), backgroundColor: ['#3B82F6','#10B981','#EF4444'], borderWidth: 0 }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { padding: 20 } } }, cutout: '65%' }
    });
}
</script>
@endpush
