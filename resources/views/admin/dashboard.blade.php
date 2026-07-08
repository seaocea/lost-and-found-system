@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('page_title', 'Dashboard')

@section('content')
<!-- STATISTIK CARD -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">
    
    <!-- Card 1: Barang Hilang -->
    <div onclick="window.location.href='{{ route('admin.laporan.hilang') }}'" 
         class="bg-white rounded-xl shadow-sm border-l-4 border-red-500 p-5 cursor-pointer hover:shadow-md transition-all duration-300 fade-in-up delay-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider">Barang Hilang Aktif</p>
                <p class="text-3xl font-bold text-red-600 mt-1">{{ $totalHilang }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 2: Barang Ditemukan -->
    <div onclick="window.location.href='{{ route('admin.laporan.temuan') }}'" 
         class="bg-white rounded-xl shadow-sm border-l-4 border-green-500 p-5 cursor-pointer hover:shadow-md transition-all duration-300 fade-in-up delay-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider">Barang Temuan Aktif</p>
                <p class="text-3xl font-bold text-green-600 mt-1">{{ $totalTemuan }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 3: Menunggu Verifikasi -->
    <div onclick="window.location.href='{{ route('admin.laporan.hilang') }}?status=pending'" 
         class="bg-white rounded-xl shadow-sm border-l-4 border-yellow-500 p-5 cursor-pointer hover:shadow-md transition-all duration-300 fade-in-up delay-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider">Menunggu Verifikasi</p>
                <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $pending }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 4: Total Laporan Aktif -->
    <div class="bg-white rounded-xl shadow-sm border-l-4 border-blue-500 p-5 hover:shadow-md transition-all duration-300 fade-in-up delay-400">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider">Total Laporan Aktif</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">{{ $totalLaporan }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-1">Laporan selesai: {{ $selesai }} (di Arsip)</p>
    </div>
</div>

<!-- GRAFIK AKTIVITAS LAPORAN -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6 fade-in-up">
    <div class="flex justify-between items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="font-bold text-gray-800">Grafik Aktivitas Laporan</h2>
            <p class="text-sm text-gray-500">Tren laporan kehilangan dan temuan</p>
        </div>
        <div class="flex space-x-2 text-sm">
            <button id="btnMingguan" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white transition">Mingguan</button>
            <button id="btnBulanan" class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 transition">Bulanan</button>
            <button id="btnTahunan" class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 transition">Tahunan</button>
        </div>
    </div>
    <div class="w-full h-80" style="position: relative; height: 350px; width: 100%;">
        <canvas id="chartLaporan" style="width: 100% !important; height: 100% !important;"></canvas>
    </div>
</div>

<!-- LAPORAN TERBARU -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden fade-in-up">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center flex-wrap gap-3">
        <div>
            <h2 class="font-bold text-gray-800">Laporan Terbaru</h2>
            <p class="text-sm text-gray-500">Daftar laporan terbaru yang masih aktif</p>
        </div>
        <a href="{{ route('admin.laporan.hilang') }}" class="text-sm text-blue-500 hover:text-blue-700">Lihat Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-gray-600 text-xs uppercase border-b">
                    <th class="px-5 py-3 text-left">No</th>
                    <th class="px-5 py-3 text-left">Pelapor</th>
                    <th class="px-5 py-3 text-left">Nama Barang</th>
                    <th class="px-5 py-3 text-left">Jenis</th>
                    <th class="px-5 py-3 text-left">Tanggal</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($laporan as $item)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-center text-gray-500">{{ $no }}</td>
                    <td class="px-5 py-3">
                        @if($item->nama_pelapor_manual)
                            {{ $item->nama_pelapor_manual }}
                        @else
                            {{ $item->nama_pelapor ?? '-' }}
                        @endif
                    </td>
                    <td class="px-5 py-3 font-medium">{{ $item->nama_barang }}</td>
                    <td class="px-5 py-3">
                        @if($item->tipe_laporan == 'hilang')
                            <span class="text-red-500 text-xs font-medium">Hilang</span>
                        @else
                            <span class="text-green-500 text-xs font-medium">Temuan</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d/m/Y') }}</td>
                    <td class="px-5 py-3">
                        @if($item->status == 'pending')
                            <span class="badge-pending text-xs px-2 py-1 rounded-full">Menunggu</span>
                        @elseif($item->status == 'verified')
                            <span class="badge-verified text-xs px-2 py-1 rounded-full">Diverifikasi</span>
                        @elseif($item->status == 'menunggu_pengambilan')
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Menunggu Pengambilan</span>
                        @elseif($item->status == 'ditolak')
                            <span class="badge-ditolak text-xs px-2 py-1 rounded-full">Ditolak</span>
                        @else
                            <span class="badge-closed text-xs px-2 py-1 rounded-full">Selesai</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-center">
                        <a href="{{ route('admin.detail', $item->laporan_id) }}" class="text-blue-500 hover:text-blue-700">Detail</a>
                    </td>
                </tr>
                @php $no++; @endphp
                @empty
                <tr>
                    <td colspan="7" class="text-center py-10 text-gray-400">Tidak ada laporan aktif</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let chart;
    const weeklyData = {
        labels: @json($weeklyLabels),
        hilang: @json($weeklyHilang),
        temuan: @json($weeklyTemuan)
    };
    const monthlyData = {
        labels: @json($monthlyLabels),
        hilang: @json($monthlyHilang),
        temuan: @json($monthlyTemuan)
    };
    const yearlyData = {
        labels: @json($yearlyLabels),
        hilang: @json($yearlyHilang),
        temuan: @json($yearlyTemuan)
    };

    function loadChart(period) {
        let labels, hilangData, temuanData;
        const buttons = ['btnMingguan', 'btnBulanan', 'btnTahunan'];
        buttons.forEach(btn => {
            document.getElementById(btn).classList.remove('bg-blue-600', 'text-white');
            document.getElementById(btn).classList.add('bg-gray-100');
        });

        if (period === 'weekly') {
            document.getElementById('btnMingguan').classList.remove('bg-gray-100');
            document.getElementById('btnMingguan').classList.add('bg-blue-600', 'text-white');
            labels = weeklyData.labels;
            hilangData = weeklyData.hilang;
            temuanData = weeklyData.temuan;
        } else if (period === 'monthly') {
            document.getElementById('btnBulanan').classList.remove('bg-gray-100');
            document.getElementById('btnBulanan').classList.add('bg-blue-600', 'text-white');
            labels = monthlyData.labels;
            hilangData = monthlyData.hilang;
            temuanData = monthlyData.temuan;
        } else {
            document.getElementById('btnTahunan').classList.remove('bg-gray-100');
            document.getElementById('btnTahunan').classList.add('bg-blue-600', 'text-white');
            labels = yearlyData.labels;
            hilangData = yearlyData.hilang;
            temuanData = yearlyData.temuan;
        }

        if (chart) chart.destroy();
        const ctx = document.getElementById('chartLaporan').getContext('2d');
        
        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    { 
                        label: 'Barang Hilang', 
                        data: hilangData, 
                        borderColor: '#ef4444', 
                        backgroundColor: 'rgba(239, 68, 68, 0.1)', 
                        borderWidth: 2, 
                        fill: true, 
                        tension: 0.4, 
                        pointBackgroundColor: '#ef4444',
                        pointRadius: 4,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    },
                    { 
                        label: 'Barang Ditemukan', 
                        data: temuanData, 
                        borderColor: '#10b981', 
                        backgroundColor: 'rgba(16, 185, 129, 0.1)', 
                        borderWidth: 2, 
                        fill: true, 
                        tension: 0.4, 
                        pointBackgroundColor: '#10b981',
                        pointRadius: 4,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }
                ]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { 
                    legend: { 
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 10,
                            padding: 20
                        }
                    }, 
                    tooltip: { 
                        mode: 'index', 
                        intersect: false 
                    } 
                }, 
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        grid: { 
                            color: 'rgba(0,0,0,0.05)' 
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    document.getElementById('btnMingguan').addEventListener('click', () => loadChart('weekly'));
    document.getElementById('btnBulanan').addEventListener('click', () => loadChart('monthly'));
    document.getElementById('btnTahunan').addEventListener('click', () => loadChart('yearly'));
    
    document.addEventListener('DOMContentLoaded', function() {
        loadChart('weekly');
    });

    window.addEventListener('resize', function() {
        if (chart) {
            chart.resize();
        }
    });
</script>
@endpush