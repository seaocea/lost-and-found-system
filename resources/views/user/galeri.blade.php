@extends('layouts.user')

@section('title', 'Galeri Barang')
@section('page_title', 'Galeri Barang')

@section('content')
<div class="fade-in-up">
    
    <!-- TOMBOL KEMBALI -->
    <div class="mb-4">
        <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- Alert Info untuk Penemu -->
    @if(request('jenis') != 'ditemukan')
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-lg">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-semibold text-blue-700">Informasi</p>
                <p class="text-sm text-blue-600">
                    Jika Anda menemukan barang yang mirip, jangan klik "Klaim". 
                    Silakan <a href="{{ route('user.temukan', 0) }}" class="font-semibold underline">laporkan sebagai temuan</a> 
                    dengan mengisi form yang tersedia, lalu serahkan barang ke Pos Satpam.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Filter -->
    <div class="flex flex-wrap gap-3 mb-6">
        <a href="{{ route('user.galeri') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ !request('jenis') ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
            Semua
        </a>
        <a href="{{ route('user.galeri', ['jenis' => 'hilang']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request('jenis') == 'hilang' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
            Hilang
        </a>
        <a href="{{ route('user.galeri', ['jenis' => 'ditemukan']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request('jenis') == 'ditemukan' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
            Ditemukan
        </a>
    </div>

    <!-- Grid Barang -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse($semuaBarang as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition card-hover">
            <!-- Foto / Video -->
            <div class="h-40 bg-gray-200 relative">
                @if($item->foto_barang)
                    @php
                        $files = array_values(array_filter(explode('|', $item->foto_barang)));
                        $firstFile = $files[0] ?? null;
                        $isVideo = $firstFile ? (str_contains($firstFile, '.mp4') || str_contains($firstFile, '.mov') || str_contains($firstFile, '.avi') || str_contains($firstFile, '.webm')) : false;
                        $fileUrl = $firstFile ? Storage::url($firstFile) : null;
                    @endphp
                    @if($firstFile && $fileUrl)
                        @if($isVideo)
                            <video class="w-full h-40 object-cover" muted preload="metadata" style="background: #000;">
                                <source src="{{ $fileUrl }}" type="video/mp4">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="w-10 h-10 bg-black/50 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>
                        @else
                            <img src="{{ $fileUrl }}" class="w-full h-40 object-cover" alt="{{ $item->nama_barang }}" onerror="this.src='https://placehold.co/400x160/1a1a1a/666?text=No+Image'">
                        @endif
                    @else
                        <div class="w-full h-40 flex items-center justify-center bg-gray-100">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                @else
                    <div class="w-full h-40 flex items-center justify-center bg-gray-100">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
                
                <!-- Badge Tipe -->
                <div class="absolute top-2 left-2">
                    @if($item->tipe_laporan == 'hilang')
                        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">Hilang</span>
                    @else
                        <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">Ditemukan</span>
                    @endif
                </div>
                
                <!-- Badge Status -->
                @if($item->status == 'closed')
                <div class="absolute top-2 right-2">
                    <span class="bg-gray-500 text-white text-xs px-2 py-1 rounded-full">Selesai</span>
                </div>
                @endif
            </div>

            <!-- Info -->
            <div class="p-4">
                <h3 class="font-bold text-gray-800 text-sm line-clamp-1">{{ $item->nama_barang }}</h3>
                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $item->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                <p class="text-xs text-gray-400 mt-2">
                    <span class="font-medium">Lokasi:</span> {{ $item->nama_lokasi ?? '-' }}
                </p>
                <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d M Y') }}</p>

                <!-- Informasi Status Barang -->
                @if($item->status == 'closed')
                <div class="mt-2 text-xs text-green-600 font-medium">
                    Barang sudah diambil oleh pemilik
                </div>
                @endif

                <!-- Tombol Aksi -->
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('user.detail', $item->laporan_id) }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white py-1.5 rounded-lg text-xs transition">
                        Detail
                    </a>
                    @if($item->tipe_laporan == 'ditemukan' && $item->status != 'closed')
                        <a href="{{ route('user.klaim.form', $item->laporan_id) }}" class="flex-1 text-center bg-green-600 hover:bg-green-700 text-white py-1.5 rounded-lg text-xs transition">
                            Klaim
                        </a>
                    @elseif($item->tipe_laporan == 'hilang' && $item->status != 'closed')
                        <a href="{{ route('user.temukan', $item->laporan_id) }}" class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-1.5 rounded-lg text-xs transition">
                            Temukan?
                        </a>
                    @endif
                </div>

                <!-- Catatan untuk Penemu -->
                @if($item->tipe_laporan == 'hilang' && $item->status != 'closed')
                <div class="mt-2 text-[10px] text-gray-400 text-center border-t pt-2">
                    Menemukan barang ini? <a href="{{ route('user.temukan', $item->laporan_id) }}" class="text-blue-500 hover:underline">Laporkan sebagai temuan</a>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-gray-400">Belum ada data barang</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $semuaBarang->appends(request()->query())->links() }}
    </div>
</div>

<style>
    .fade-in-up {
        animation: fadeInUp 0.5s ease forwards;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection