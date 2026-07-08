@extends('layouts.admin')

@section('title', 'Detail Laporan')
@section('page_title', 'Detail Laporan')

@section('content')
@php
    if (!isset($laporanCocok)) {
        $laporanCocok = collect();
    }
    // Kumpulkan file untuk lightbox
    $files = $laporan->foto_barang ? explode('|', $laporan->foto_barang) : [];
    $lightboxFiles = [];
    $videoExtensions = ['mp4', 'mov', 'avi', 'webm', 'mkv', 'flv', 'wmv', 'm4v', '3gp'];
    foreach($files as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $isVideo = in_array($ext, $videoExtensions);
        $lightboxFiles[] = [
            'url' => Storage::url($file),
            'isVideo' => $isVideo,
            'name' => basename($file)
        ];
    }
@endphp
<div class="max-w-7xl mx-auto">

    <!-- TOMBOL KEMBALI -->
    <div class="mb-4">
        @php
            $previousUrl = url()->previous();
            $currentUrl = url()->current();
            
            $isSameDetail = str_contains($previousUrl, '/admin/detail/' . $laporan->laporan_id);
            $isFromDetail = str_contains($previousUrl, 'admin/detail/') && !$isSameDetail;
            $isFromLaporanHilang = str_contains($previousUrl, 'laporan-hilang') && !$isSameDetail && !$isFromDetail;
            $isFromLaporanTemuan = str_contains($previousUrl, 'laporan-temuan') && !$isSameDetail && !$isFromDetail;
            $isFromRiwayat = str_contains($previousUrl, 'riwayat-arsip') && !$isSameDetail && !$isFromDetail;
            $isFromKlaim = str_contains($previousUrl, 'klaim-barang') && !$isSameDetail && !$isFromDetail;
            $isFromDashboard = str_contains($previousUrl, 'dashboard') && !$isSameDetail && !$isFromDetail;
        @endphp

        @if($isFromDetail)
            <a href="{{ $previousUrl }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition bg-white px-4 py-2 rounded-lg shadow-sm border hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Detail Sebelumnya
            </a>
        @elseif($isFromLaporanHilang)
            <a href="{{ route('admin.laporan.hilang') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition bg-white px-4 py-2 rounded-lg shadow-sm border hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Laporan Kehilangan
            </a>
        @elseif($isFromLaporanTemuan)
            <a href="{{ route('admin.laporan.temuan') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition bg-white px-4 py-2 rounded-lg shadow-sm border hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Laporan Penemuan
            </a>
        @elseif($isFromRiwayat)
            <a href="{{ route('admin.riwayat.arsip') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition bg-white px-4 py-2 rounded-lg shadow-sm border hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Riwayat & Arsip
            </a>
        @elseif($isFromKlaim)
            <a href="{{ route('admin.klaim.barang') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition bg-white px-4 py-2 rounded-lg shadow-sm border hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Klaim
            </a>
        @elseif($isFromDashboard)
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition bg-white px-4 py-2 rounded-lg shadow-sm border hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
        @else
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition bg-white px-4 py-2 rounded-lg shadow-sm border hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
        @endif
    </div>

    <!-- ALERT -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI (2/3) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- KARTU UTAMA -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300">
                
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-100">
                    <div class="flex justify-between items-start flex-wrap gap-3">
                        <div>
                            <div class="flex items-center gap-3">
                                <h1 class="text-2xl font-bold text-gray-800">{{ $laporan->nama_barang }}</h1>
                                @if($laporan->tipe_laporan == 'hilang')
                                    <span class="bg-red-100 text-red-600 text-xs px-3 py-1 rounded-full font-medium">Hilang</span>
                                @else
                                    <span class="bg-green-100 text-green-600 text-xs px-3 py-1 rounded-full font-medium">Temuan</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-500 mt-1">
                                <span class="font-mono font-semibold text-blue-600">{{ $laporan->no_laporan ?? '#' . $laporan->laporan_id }}</span>
                                <span class="mx-2">•</span>
                                {{ \Carbon\Carbon::parse($laporan->tanggal_kejadian)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div>
                            @if($laporan->status == 'pending')
                                <span class="badge-status badge-pending">Menunggu Verifikasi</span>
                            @elseif($laporan->status == 'verified')
                                <span class="badge-status badge-verified">Terverifikasi</span>
                            @elseif($laporan->status == 'menunggu_pengambilan')
                                <span class="badge-status badge-menunggu">Menunggu Diambil</span>
                            @elseif($laporan->status == 'ditolak')
                                <span class="badge-status badge-ditolak">Ditolak</span>
                            @elseif($laporan->status == 'closed')
                                @php $isKadaluarsa = str_contains($laporan->catatan_admin ?? '', 'otomatis diarsipkan'); @endphp
                                @if($isKadaluarsa)
                                    <span class="badge-status badge-kadaluarsa">Kadaluarsa</span>
                                @else
                                    <span class="badge-status badge-closed">Selesai</span>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <!-- GALERI FOTO & VIDEO DENGAN LIGHTBOX -->
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Galeri Barang
                            @php 
                                $files = $laporan->foto_barang ? explode('|', $laporan->foto_barang) : []; 
                            @endphp
                            <span class="text-xs text-gray-400 font-normal">({{ count($files) }} file)</span>
                        </h3>
                        @php 
                            $videoExtensions = ['mp4', 'mov', 'avi', 'webm', 'mkv', 'flv', 'wmv', 'm4v', '3gp'];
                        @endphp
                        @if(count($files) > 0)
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @foreach($files as $index => $file)
                                    @php 
                                        $fileExtension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $isVideo = in_array($fileExtension, $videoExtensions);
                                        $fileUrl = Storage::url($file);
                                    @endphp
                                    <div class="relative rounded-lg overflow-hidden shadow-sm group cursor-pointer" 
                                         style="aspect-ratio: 4/3;" 
                                         onclick="openAdminLightbox({{ $index }})">
                                        @if($isVideo)
                                            <video class="w-full h-full object-cover" muted preload="metadata" style="background: #000;">
                                                <source src="{{ $fileUrl }}" type="video/{{ $fileExtension }}">
                                            </video>
                                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                                <div class="w-10 h-10 bg-black/50 rounded-full flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M8 5v14l11-7z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                            <span class="absolute bottom-1 right-1 bg-black/70 text-white text-[10px] px-1.5 py-0.5 rounded flex items-center gap-0.5">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M4 6h16v12H4z"/>
                                                    <path d="M10 9l6 3-6 3V9z" fill="white"/>
                                                </svg>
                                                Video
                                            </span>
                                        @else
                                            <img src="{{ $fileUrl }}" 
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                                                 alt="{{ $laporan->nama_barang }}"
                                                 onerror="this.src='https://placehold.co/400x300/1a1a1a/666?text=Gambar+Gagal+Dimuat'">
                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-all duration-300 flex items-center justify-center">
                                                <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                                </svg>
                                            </div>
                                            <span class="absolute bottom-1 right-1 bg-black/60 text-white text-[10px] px-1.5 py-0.5 rounded">Foto</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-400 mt-2">Klik foto/video untuk melihat lebih besar dan geser</p>
                        @else
                            <div class="w-full h-40 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
                                <div class="text-center">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-gray-400 text-sm mt-2">Tidak ada foto atau video</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Detail Barang -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-gray-400 uppercase tracking-wider font-medium">Kategori</label>
                            <p class="text-gray-800 font-medium">{{ $laporan->nama_kategori ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-400 uppercase tracking-wider font-medium">Lokasi</label>
                            <p class="text-gray-800 font-medium">{{ $laporan->nama_lokasi ?? '-' }}</p>
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs text-gray-400 uppercase tracking-wider font-medium">Deskripsi</label>
                            <p class="text-gray-600 mt-1 text-sm leading-relaxed">{{ $laporan->deskripsi ?? '-' }}</p>
                        </div>
                    </div>

                    @if($laporan->alasan_tolak)
                    <div class="mt-4 p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <p class="text-xs font-semibold text-red-600 uppercase tracking-wider">Alasan Ditolak</p>
                                <p class="text-red-700 text-sm mt-1">{{ $laporan->alasan_tolak }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- COCOKOLOGI -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300">
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-800">Cocokologi</h3>
                            <span class="text-xs bg-purple-100 text-purple-600 px-2 py-0.5 rounded-full">Pencocokan</span>
                            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">Nama & Kategori</span>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="toggleCocokologiMode('auto')" id="btnAutoMode" class="text-xs bg-purple-600 text-white px-3 py-1 rounded-lg hover:bg-purple-700 transition">Otomatis</button>
                            <button onclick="toggleCocokologiMode('manual')" id="btnManualMode" class="text-xs bg-blue-500 text-white px-3 py-1 rounded-lg hover:bg-blue-600 transition">Manual</button>
                        </div>
                    </div>
                </div>
                <div class="p-6">

                    @php
                        $isConnected = $laporan->cocok_dengan && $laporan->cocok_dengan > 0;
                        $connectedLaporan = null;
                        if ($isConnected) {
                            $connectedLaporan = DB::table('laporan')
                                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                                ->where('laporan.laporan_id', $laporan->cocok_dengan)
                                ->select('laporan.*', 'users.nama as nama_pelapor')
                                ->first();
                        }
                    @endphp

                    @if($isConnected && $connectedLaporan)
                        <div class="bg-green-50 rounded-xl p-5 border-2 border-green-200">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0">
                                    <div class="w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-md">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="font-bold text-green-800 text-lg">Laporan Terhubung</p>
                                    <p class="text-sm text-green-700 mt-1">Laporan ini telah terhubung dengan laporan:</p>
                                    <div class="mt-3 bg-white rounded-lg p-4 border border-green-200">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-semibold text-gray-800">{{ $connectedLaporan->nama_barang }}</p>
                                                <p class="text-xs text-gray-500">
                                                    <span class="font-mono font-semibold text-purple-600">{{ $connectedLaporan->no_laporan ?? '#' . $connectedLaporan->laporan_id }}</span>
                                                    <span class="mx-1">•</span>
                                                    @if($connectedLaporan->tipe_laporan == 'hilang')
                                                        <span class="text-red-500">Hilang</span>
                                                    @else
                                                        <span class="text-green-500">Temuan</span>
                                                    @endif
                                                    <span class="mx-1">•</span>
                                                    Pelapor: {{ $connectedLaporan->nama_pelapor ?? '-' }}
                                                </p>
                                            </div>
                                            <a href="{{ route('admin.detail', $connectedLaporan->laporan_id) }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium flex items-center gap-1 hover:gap-2 transition-all">
                                                Lihat Detail
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </div>
                                        @if($laporan->skor_cocok)
                                            <div class="mt-2 flex items-center gap-2">
                                                <span class="text-xs text-gray-500">Skor Kemiripan:</span>
                                                <span class="text-sm font-bold text-purple-600">{{ $laporan->skor_cocok }}%</span>
                                                <div class="flex-1 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                                    <div class="h-full bg-purple-500 rounded-full" style="width: {{ $laporan->skor_cocok }}%"></div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-3">
                                        <a href="{{ route('admin.batalkan.cocokologi', $laporan->laporan_id) }}" 
                                           onclick="return confirm('Yakin ingin membatalkan koneksi cocokologi ini?')"
                                           class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Batalkan Koneksi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div id="cocokologiLoading" class="text-center py-8">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-purple-500 border-t-transparent"></div>
                            <p class="text-sm text-gray-500 mt-3">Mencari laporan yang cocok...</p>
                            <p class="text-xs text-gray-400 mt-1">Menampilkan laporan dengan skor kemiripan >= 10%</p>
                        </div>
                        
                        <div id="cocokologiHasil" style="display: none;">
                            <div id="cocokologiInfo" class="bg-blue-50 border-l-4 border-blue-500 p-3 mb-4 rounded-r-lg">
                                <p class="text-sm text-blue-700 font-medium" id="cocokologiInfoText">Menampilkan laporan yang cocok</p>
                            </div>
                            
                            <div id="cocokologiAda" style="display: none;">
                                <div id="cocokologiList" class="space-y-3"></div>
                            </div>
                            
                            <div id="cocokologiTidakAda" style="display: none;">
                                <div class="bg-gray-50 rounded-xl p-8 text-center border-2 border-dashed border-gray-200">
                                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-gray-500 font-medium" id="cocokologiEmptyText">Belum ditemukan laporan yang cocok</p>
                                    <p class="text-sm text-gray-400 mt-1">Sistem akan terus mencari secara otomatis</p>
                                    <p class="text-xs text-blue-500 mt-1">Pastikan kategori dan nama barang sesuai</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex gap-3">
                            <button onclick="loadCocokologi()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                Refresh Otomatis
                            </button>
                            <button onclick="loadCocokologiManual()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                Cari Manual (Semua)
                            </button>
                        </div>
                    @endif

                    <div class="mt-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-blue-800 text-sm">Informasi Cocokologi</p>
                                <ul class="text-sm text-blue-700 list-disc list-inside space-y-1">
                                    <li><strong>Otomatis:</strong> Menampilkan laporan dengan skor kemiripan >= 10% (Nama + Kategori + Lokasi + Deskripsi)</li>
                                    <li><strong>Manual:</strong> Menampilkan semua laporan yang berpotensi cocok (termasuk yang hanya kategori sama)</li>
                                    <li>Laporan yang sudah dihubungkan tetap aktif sampai proses pengambilan barang selesai</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- CATATAN ADMIN -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300">
                <div class="bg-gradient-to-r from-yellow-50 to-amber-50 px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-800">Catatan Admin</h3>
                            @if($laporan->catatan_admin)
                                <span class="text-xs bg-green-100 text-green-600 px-2 py-0.5 rounded-full">Tersimpan</span>
                            @endif
                        </div>
                        <button onclick="toggleEditCatatan()" class="text-sm text-blue-500 hover:text-blue-700 transition flex items-center gap-1 hover:gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            {{ $laporan->catatan_admin ? 'Edit Catatan' : 'Tambah Catatan' }}
                        </button>
                    </div>
                </div>
                <div class="p-6">

                    <div id="viewCatatan" class="{{ $laporan->catatan_admin ? '' : 'hidden' }}">
                        @if($laporan->catatan_admin)
                            <div class="bg-blue-50 rounded-xl p-4 border-l-4 border-blue-500">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-gray-700 whitespace-pre-wrap leading-relaxed" id="catatanText">{{ $laporan->catatan_admin }}</p>
                                        <p class="text-xs text-gray-400 mt-2">Terakhir diperbarui: {{ \Carbon\Carbon::parse($laporan->updated_at)->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="bg-gray-50 rounded-xl p-8 text-center border-2 border-dashed border-gray-200">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <p class="text-gray-400">Belum ada catatan dari admin</p>
                            </div>
                        @endif
                    </div>

                    <div id="editCatatan" class="{{ $laporan->catatan_admin ? 'hidden' : '' }}">
                        <form id="formCatatan" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Isi Catatan</label>
                                
                                <div class="mb-3">
                                    <p class="text-xs text-gray-500 mb-1.5">Gunakan template cepat:</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        <button type="button" onclick="setCatatan('Laporan berhasil diverifikasi dan disetujui. Silakan tunggu informasi selanjutnya.')" 
                                                class="text-[10px] bg-green-50 hover:bg-green-100 text-green-600 px-2.5 py-1 rounded-lg transition border border-green-200">
                                            Setujui
                                        </button>
                                        <button type="button" onclick="setCatatan('Barang sudah siap diambil di Pos Satpam. Datang dengan membawa KTM atau KTP sebagai identitas. Batas waktu pengambilan 2 hari.')" 
                                                class="text-[10px] bg-blue-50 hover:bg-blue-100 text-blue-600 px-2.5 py-1 rounded-lg transition border border-blue-200">
                                            Siap Diambil
                                        </button>
                                        <button type="button" onclick="setCatatan('Batas waktu pengambilan akan berakhir dalam 1 hari. Segera ambil barang di Pos Satpam sebelum kadaluarsa.')" 
                                                class="text-[10px] bg-orange-50 hover:bg-orange-100 text-orange-600 px-2.5 py-1 rounded-lg transition border border-orange-200">
                                            Peringatan Pengambilan
                                        </button>
                                        <button type="button" onclick="setCatatan('Ada informasi tambahan mengenai laporan Anda. Silakan hubungi admin atau datang ke Pos Satpam untuk keterangan lebih lanjut.')" 
                                                class="text-[10px] bg-indigo-50 hover:bg-indigo-100 text-indigo-600 px-2.5 py-1 rounded-lg transition border border-indigo-200">
                                            Informasi Tambahan
                                        </button>
                                        <button type="button" onclick="setCatatan('Bawa surat pernyataan kepemilikan barang yang sudah diunduh dari sistem. Tunjukkan ke petugas satpam saat mengambil barang.')" 
                                                class="text-[10px] bg-teal-50 hover:bg-teal-100 text-teal-600 px-2.5 py-1 rounded-lg transition border border-teal-200">
                                            Bawa Surat Pernyataan
                                        </button>
                                        <button type="button" onclick="setCatatan('Laporan selesai. Barang sudah diambil oleh pemilik pada ' + new Date().toLocaleDateString('id-ID') + '.')" 
                                                class="text-[10px] bg-gray-50 hover:bg-gray-100 text-gray-600 px-2.5 py-1 rounded-lg transition border border-gray-200">
                                            Sudah Diambil
                                        </button>
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1">Klik template untuk mengisi catatan otomatis.</p>
                                </div>

                                <textarea id="catatanInput" rows="4" 
                                          class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                          placeholder="Tulis catatan untuk laporan ini...">{{ $laporan->catatan_admin ?? '' }}</textarea>
                            </div>
                            <div class="flex gap-3">
                                <button type="button" onclick="simpanCatatan()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl transition flex items-center gap-2 shadow-sm hover:shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Catatan
                                </button>
                                @if($laporan->catatan_admin)
                                    <button type="button" onclick="toggleEditCatatan()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-xl transition">
                                        Batal
                                    </button>
                                @endif
                            </div>
                            <div id="catatanLoading" class="hidden">
                                <div class="flex items-center gap-3 text-blue-600">
                                    <div class="animate-spin rounded-full h-5 w-5 border-2 border-blue-500 border-t-transparent"></div>
                                    <span>Menyimpan catatan...</span>
                                </div>
                            </div>
                            <div id="catatanSuccess" class="hidden">
                                <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded-r-lg">
                                    <p class="text-sm text-green-700 font-medium">Catatan berhasil disimpan!</p>
                                </div>
                            </div>
                            <div id="catatanError" class="hidden">
                                <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded-r-lg">
                                    <p class="text-sm text-red-700 font-medium">Gagal menyimpan catatan. Silakan coba lagi.</p>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="mt-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-blue-600">
                                    <strong>Info:</strong> Catatan admin akan disimpan dan dapat dilihat oleh user di halaman detail laporan mereka.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- KOLOM KANAN (1/3) -->
        <div class="lg:col-span-1 space-y-6">

            <!-- DATA PELAPOR -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300">
                <div class="bg-gradient-to-r from-blue-50 to-cyan-50 px-5 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-800">Data Pelapor</h3>
                    </div>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <span class="text-sm text-gray-500">Nama Pelapor</span>
                            <span class="text-sm font-semibold text-gray-800">{{ $laporan->nama_pelapor ?? '-' }}</span>
                        </div>
                        
                        @if(isset($laporan->program_studi))
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <span class="text-sm text-gray-500">Program Studi</span>
                            <span class="text-sm font-medium text-gray-800">{{ $laporan->program_studi ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <span class="text-sm text-gray-500">Semester</span>
                            <span class="text-sm font-medium text-gray-800">{{ $laporan->semester ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <span class="text-sm text-gray-500">Tahun Masuk</span>
                            <span class="text-sm font-medium text-gray-800">{{ $laporan->tahun_masuk ?? '-' }}</span>
                        </div>
                        @endif
                        
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <span class="text-sm text-gray-500">NIM / NIP</span>
                            <span class="text-sm font-medium text-gray-800">{{ $laporan->nim_nip ?? '-' }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <span class="text-sm text-gray-500">Email</span>
                            <span class="text-sm font-medium text-gray-800">{{ $laporan->email ?? '-' }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Nomor Kontak</span>
                            <span class="text-sm font-semibold text-gray-800">
                                @if($laporan->nomor_hp)
                                    <a href="https://wa.me/{{ $laporan->nomor_hp }}" 
                                       target="_blank" 
                                       class="text-green-600 hover:text-green-800 flex items-center gap-1 transition-all duration-200 hover:scale-105">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $laporan->nomor_hp }}
                                    </a>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AKSI ADMIN -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300">
                <div class="bg-gradient-to-r from-indigo-50 to-purple-50 px-5 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-800">Aksi Admin</h3>
                    </div>
                </div>
                <div class="p-5 space-y-3">

                    <!-- SISA WAKTU PENGAMBILAN -->
                    @if($laporan->status == 'menunggu_pengambilan' && isset($sisaHari))
                        @php
                            $sisaHariBersih = ceil($sisaHari);
                            $sisaJam = ceil(($sisaHari - floor($sisaHari)) * 24);
                            $batasWaktuFormatted = \Carbon\Carbon::parse($batasWaktu)->format('d/m/Y H:i');
                            $batasWaktuFull = \Carbon\Carbon::parse($batasWaktu)->format('d F Y H:i');
                            $tanggalBatasAkhir = \Carbon\Carbon::parse($batasWaktu)->format('d F Y');
                            
                            if ($sisaHariBersih <= 0 && $sisaJam <= 0) {
                                $sisaText = 'Waktu Habis!';
                                $sisaClass = 'text-red-600';
                                $warnaBorder = 'border-red-500';
                                $bgClass = 'bg-red-50';
                            } elseif ($sisaHariBersih <= 0 && $sisaJam > 0) {
                                $sisaText = $sisaJam . ' jam lagi';
                                $sisaClass = 'text-orange-600';
                                $warnaBorder = 'border-orange-500';
                                $bgClass = 'bg-orange-50';
                            } elseif ($sisaHariBersih == 1) {
                                $sisaText = $sisaHariBersih . ' hari lagi';
                                $sisaClass = 'text-orange-600';
                                $warnaBorder = 'border-orange-500';
                                $bgClass = 'bg-orange-50';
                            } else {
                                $sisaText = $sisaHariBersih . ' hari lagi';
                                $sisaClass = 'text-blue-600';
                                $warnaBorder = 'border-blue-500';
                                $bgClass = 'bg-blue-50';
                            }
                        @endphp
                        <div class="{{ $bgClass }} border-l-4 {{ $warnaBorder }} p-3 rounded-r-lg mb-2">
                            <p class="text-xs font-medium {{ str_replace('text-', 'text-', $sisaClass) }}">Batas Waktu Pengambilan</p>
                            <p class="text-sm {{ $sisaClass }}">
                                @if($sisaText == 'Waktu Habis!')
                                    <span class="text-red-600 font-medium">⚠️ Waktu Habis!</span>
                                    <br><span class="text-xs text-red-500">Melewati batas waktu 2 hari</span>
                                    <br><span class="text-xs text-red-400">Batas akhir: {{ $batasWaktuFull }}</span>
                                @else
                                    <span>Sisa <strong>{{ $sisaText }}</strong></span>
                                    <br><span class="text-xs">Batas akhir pengambilan: <strong class="text-blue-700">{{ $tanggalBatasAkhir }}</strong></span>
                                    <br><span class="text-xs text-gray-500">({{ $batasWaktuFormatted }})</span>
                                @endif
                            </p>
                        </div>
                    @endif

                    <!-- EDIT LAPORAN -->
                    <a href="{{ route('admin.edit.laporan', $laporan->laporan_id) }}" 
                       class="flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white w-full py-2.5 rounded-xl transition shadow-sm hover:shadow-md font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Laporan
                    </a>

                    <!-- SETUJUI LAPORAN -->
                    @if($laporan->status == 'pending')
                    <a href="{{ route('admin.verifikasi', $laporan->laporan_id) }}" 
                       onclick="return confirm('Setujui laporan ini? Laporan akan tampil di publik.')"
                       class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white w-full py-2.5 rounded-xl transition shadow-sm hover:shadow-md font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Setujui Laporan
                    </a>
                    @endif

                    <!-- TANDAI SELESAI -->
                    @if($laporan->status == 'verified')
                    <a href="{{ route('admin.tutup', $laporan->laporan_id) }}" 
                       onclick="return confirm('Tandai laporan ini sebagai selesai?')"
                       class="flex items-center justify-center gap-2 bg-blue-500 hover:bg-blue-600 text-white w-full py-2.5 rounded-xl transition shadow-sm hover:shadow-md font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Tandai Selesai
                    </a>
                    @endif

                    @if($laporan->status == 'menunggu_pengambilan')
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-3 rounded-r-lg mb-1">
                        <p class="text-xs text-yellow-700 font-medium">Menunggu Pengambilan</p>
                        <p class="text-xs text-yellow-600">Klaim sudah disetujui. Tunggu pengklaim datang.</p>
                        <p class="text-xs text-yellow-500">Jika barang tidak diambil dalam 2 hari, status akan otomatis kembali ke Terverifikasi.</p>
                    </div>
                    
                    <!-- ✅ TOMBOL TANDAI SELESAI - UNTUK SEMUA LAPORAN MENUNGGU PENGAMBILAN -->
                    <a href="{{ route('admin.tutup', $laporan->laporan_id) }}" 
                       onclick="return confirm('Konfirmasi bahwa barang sudah diambil/diselesaikan?')"
                       class="flex items-center justify-center gap-2 bg-purple-500 hover:bg-purple-600 text-white w-full py-2.5 rounded-xl transition shadow-sm hover:shadow-md font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                         Tandai Selesai
                    </a>

                    <!-- TOMBOL BATALKAN KLAIM -->
                    @php
                        $klaimData = DB::table('klaim')->where('laporan_id', $laporan->laporan_id)->first();
                    @endphp
                    @if($klaimData)
                    <form method="POST" action="{{ route('admin.klaim.batalkan', $klaimData->klaim_id) }}" 
                          onsubmit="return confirm('Yakin ingin membatalkan klaim ini? Status laporan akan kembali ke Terverifikasi dan barang bisa diklaim oleh orang lain.')">
                        @csrf
                        <button type="submit" class="flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white w-full py-2.5 rounded-xl transition shadow-sm hover:shadow-md font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Batalkan Klaim
                        </button>
                    </form>
                    @endif
                    @endif

                    <!-- HAPUS LAPORAN -->
                    <a href="{{ route('admin.hapus', ['id' => $laporan->laporan_id]) }}?from=detail" 
                       onclick="return confirm('Yakin hapus laporan ini? Tindakan ini tidak dapat dibatalkan!')"
                       class="flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white w-full py-2.5 rounded-xl transition shadow-sm hover:shadow-md font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Laporan
                    </a>
                </div>
            </div>

            <!-- DATA PETUGAS -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300">
                <div class="bg-gradient-to-r from-gray-50 to-slate-50 px-5 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-500 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-800">Data Petugas</h3>
                    </div>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-500">Nama Satpam</span>
                        <span class="text-sm font-medium text-gray-800">{{ $laporan->admin_nama ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">NIP / ID</span>
                        <span class="text-sm font-medium text-gray-800">{{ $laporan->admin_nip ?? '-' }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .badge-status {
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        text-align: center;
        min-width: 120px;
    }
    .badge-pending { background-color: #FCD34D; color: #92400E; }
    .badge-verified { background-color: #6EE7B7; color: #065F46; }
    .badge-menunggu { background-color: #93C5FD; color: #1E3A5F; }
    .badge-ditolak { background-color: #FCA5A5; color: #7F1D1D; }
    .badge-closed { background-color: #D1D5DB; color: #374151; }
    .badge-kadaluarsa { background-color: #FDE68A; color: #78350F; }
    
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .scale-in { animation: scaleIn 0.3s ease forwards; }
</style>

<script>
    // ===================== LIGHTBOX / SLIDER ADMIN =====================
    let adminLightboxFiles = @json($lightboxFiles);
    let adminLightboxCurrentIndex = 0;

    function openAdminLightbox(index) {
        if (adminLightboxFiles.length === 0) return;
        
        adminLightboxCurrentIndex = index;
        showAdminLightboxItem(index);
        document.getElementById('adminLightbox').classList.remove('hidden');
        document.getElementById('adminLightbox').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function showAdminLightboxItem(index) {
        const item = adminLightboxFiles[index];
        if (!item) return;
        
        const img = document.getElementById('adminLightboxImage');
        const video = document.getElementById('adminLightboxVideo');
        const videoSource = document.getElementById('adminLightboxVideoSource');
        const counter = document.getElementById('adminLightboxCounter');
        const nameDiv = document.getElementById('adminLightboxName');
        
        // Update counter
        counter.textContent = (index + 1) + ' / ' + adminLightboxFiles.length;
        
        // Update nama file
        if (item.name) {
            nameDiv.textContent = item.name;
            nameDiv.classList.remove('hidden');
        } else {
            nameDiv.classList.add('hidden');
        }
        
        if (item.isVideo) {
            img.classList.add('hidden');
            video.classList.remove('hidden');
            videoSource.src = item.url;
            video.load();
            video.play();
        } else {
            video.classList.add('hidden');
            video.pause();
            img.classList.remove('hidden');
            img.src = item.url;
        }
    }

    function closeAdminLightbox() {
        document.getElementById('adminLightbox').classList.add('hidden');
        document.getElementById('adminLightbox').classList.remove('flex');
        document.body.style.overflow = 'auto';
        document.getElementById('adminLightboxVideo').pause();
    }

    function prevAdminImage() {
        if (adminLightboxFiles.length <= 1) return;
        adminLightboxCurrentIndex = (adminLightboxCurrentIndex - 1 + adminLightboxFiles.length) % adminLightboxFiles.length;
        showAdminLightboxItem(adminLightboxCurrentIndex);
    }

    function nextAdminImage() {
        if (adminLightboxFiles.length <= 1) return;
        adminLightboxCurrentIndex = (adminLightboxCurrentIndex + 1) % adminLightboxFiles.length;
        showAdminLightboxItem(adminLightboxCurrentIndex);
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('adminLightbox');
        if (lightbox.classList.contains('hidden')) return;
        
        if (e.key === 'Escape') closeAdminLightbox();
        if (e.key === 'ArrowLeft') prevAdminImage();
        if (e.key === 'ArrowRight') nextAdminImage();
    });

    // Touch/swipe support
    let adminTouchStartX = 0;
    let adminTouchEndX = 0;

    document.addEventListener('touchstart', function(e) {
        const lightbox = document.getElementById('adminLightbox');
        if (lightbox.classList.contains('hidden')) return;
        adminTouchStartX = e.changedTouches[0].screenX;
    });

    document.addEventListener('touchend', function(e) {
        const lightbox = document.getElementById('adminLightbox');
        if (lightbox.classList.contains('hidden')) return;
        adminTouchEndX = e.changedTouches[0].screenX;
        handleAdminSwipe();
    });

    function handleAdminSwipe() {
        const threshold = 50;
        const diff = adminTouchStartX - adminTouchEndX;
        if (Math.abs(diff) < threshold) return;
        if (diff > 0) nextAdminImage();
        else prevAdminImage();
    }

    const currentLaporanId = {{ $laporan->laporan_id }};
    const isConnected = {{ $laporan->cocok_dengan && $laporan->cocok_dengan > 0 ? 'true' : 'false' }};
    let currentMode = 'auto';
    let cocokologiTimeout = null;
    
    function toggleEditCatatan() {
        const view = document.getElementById('viewCatatan');
        const edit = document.getElementById('editCatatan');
        view.classList.toggle('hidden');
        edit.classList.toggle('hidden');
    }

    function setCatatan(pesan) {
        document.getElementById('catatanInput').value = pesan;
    }

    function simpanCatatan() {
        const catatan = document.getElementById('catatanInput').value;
        if (catatan.trim() === '') {
            alert('Catatan tidak boleh kosong');
            return;
        }

        document.getElementById('catatanLoading').classList.remove('hidden');
        document.getElementById('catatanSuccess').classList.add('hidden');
        document.getElementById('catatanError').classList.add('hidden');

        fetch('{{ route("admin.simpan.catatan", $laporan->laporan_id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ catatan: catatan })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('catatanLoading').classList.add('hidden');
            if (data.success) {
                document.getElementById('catatanSuccess').classList.remove('hidden');
                document.getElementById('catatanText').textContent = catatan;
                document.getElementById('viewCatatan').classList.remove('hidden');
                document.getElementById('editCatatan').classList.add('hidden');
                
                const now = new Date();
                const timestamp = now.toLocaleDateString('id-ID') + ' ' + now.toLocaleTimeString('id-ID');
                document.querySelector('#viewCatatan .text-gray-400').textContent = 'Terakhir diperbarui: ' + timestamp;
                
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                document.getElementById('catatanError').classList.remove('hidden');
            }
        })
        .catch(error => {
            document.getElementById('catatanLoading').classList.add('hidden');
            document.getElementById('catatanError').classList.remove('hidden');
            console.error('Error:', error);
        });
    }

    function toggleCocokologiMode(mode) {
        currentMode = mode;
        if (mode === 'auto') {
            document.getElementById('btnAutoMode').className = 'text-xs bg-purple-600 text-white px-3 py-1 rounded-lg hover:bg-purple-700 transition';
            document.getElementById('btnManualMode').className = 'text-xs bg-gray-300 text-gray-600 px-3 py-1 rounded-lg hover:bg-gray-400 transition';
            loadCocokologi();
        } else {
            document.getElementById('btnManualMode').className = 'text-xs bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition';
            document.getElementById('btnAutoMode').className = 'text-xs bg-gray-300 text-gray-600 px-3 py-1 rounded-lg hover:bg-gray-400 transition';
            loadCocokologiManual();
        }
    }

    function loadCocokologi() {
        if (isConnected) {
            document.getElementById('cocokologiLoading').style.display = 'none';
            document.getElementById('cocokologiHasil').style.display = 'none';
            return;
        }

        document.getElementById('cocokologiLoading').style.display = 'block';
        document.getElementById('cocokologiHasil').style.display = 'none';

        if (cocokologiTimeout) clearTimeout(cocokologiTimeout);
        cocokologiTimeout = setTimeout(function() {
            document.getElementById('cocokologiLoading').style.display = 'none';
            document.getElementById('cocokologiHasil').style.display = 'block';
            document.getElementById('cocokologiTidakAda').style.display = 'block';
            document.getElementById('cocokologiEmptyText').textContent = 'Pencarian terlalu lama. Silakan coba lagi.';
            document.getElementById('cocokologiInfoText').textContent = 'Timeout - Silakan refresh';
        }, 10000);

        fetch(`/admin/cek-cocokologi/${currentLaporanId}`)
            .then(response => response.json())
            .then(data => {
                if (cocokologiTimeout) clearTimeout(cocokologiTimeout);
                document.getElementById('cocokologiLoading').style.display = 'none';
                document.getElementById('cocokologiHasil').style.display = 'block';
                
                if (data.error) {
                    document.getElementById('cocokologiTidakAda').style.display = 'block';
                    document.getElementById('cocokologiAda').style.display = 'none';
                    document.getElementById('cocokologiEmptyText').textContent = data.error;
                    return;
                }
                
                document.getElementById('cocokologiInfoText').textContent = data.info || 'Otomatis: Menampilkan laporan yang cocok';
                
                if (data.saran_cocok && data.saran_cocok.length > 0) {
                    document.getElementById('cocokologiAda').style.display = 'block';
                    document.getElementById('cocokologiTidakAda').style.display = 'none';
                    
                    const listContainer = document.getElementById('cocokologiList');
                    listContainer.innerHTML = '';
                    
                    let html = `
                        <div class="bg-blue-50 rounded-xl p-4 mb-4 border border-blue-200">
                            <p class="text-xs text-gray-500">Laporan Saat Ini</p>
                            <div class="flex justify-between items-center mt-1">
                                <div>
                                    <span class="font-semibold text-gray-800">${data.laporan_saat_ini.nama_barang}</span>
                                    <span class="ml-2 text-xs text-blue-600 bg-blue-100 px-2 py-0.5 rounded-full">${data.kategori_saat_ini || '-'}</span>
                                </div>
                                <span class="text-xs text-gray-400">${data.laporan_saat_ini.tipe_laporan == 'hilang' ? 'Hilang' : 'Temuan'}</span>
                            </div>
                            <div class="mt-2 text-xs text-gray-500">
                                <span class="font-medium">Status:</span> 
                                ${data.laporan_saat_ini.status == 'verified' ? 'Terverifikasi' : data.laporan_saat_ini.status}
                            </div>
                        </div>
                    `;
                    
                    data.saran_cocok.forEach((item) => {
                        const skor = item.skor_cocok || 0;
                        let skorColor = '';
                        let skorText = '';
                        
                        if (skor >= 80) {
                            skorColor = 'bg-green-100 text-green-700';
                            skorText = 'Sangat Cocok';
                        } else if (skor >= 60) {
                            skorColor = 'bg-yellow-100 text-yellow-700';
                            skorText = 'Cukup Cocok';
                        } else if (skor >= 40) {
                            skorColor = 'bg-orange-100 text-orange-700';
                            skorText = 'Mungkin Cocok';
                        } else {
                            skorColor = 'bg-gray-100 text-gray-600';
                            skorText = 'Kurang Cocok';
                        }
                        
                        const itemNoLaporan = item.no_laporan ?? '#' + item.laporan_id;
                        
                        let kategoriLabel = '';
                        if (item.kategori_sama) {
                            kategoriLabel = `<span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Kategori Sama ✓</span>`;
                        } else {
                            kategoriLabel = `<span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full">Kategori Berbeda</span>`;
                        }
                        
                        let namaLabel = '';
                        if (item.nama_sama_persis) {
                            namaLabel = `<span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full font-bold">Nama SAMA PERSIS ✓</span>`;
                        } else {
                            namaLabel = `<span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded-full">Nama Mirip</span>`;
                        }
                        
                        let buttonHubungkan = '';
                        if (item.skor_cocok >= 50) {
                            buttonHubungkan = `<button onclick="openModalHubungkan(${item.laporan_id}, '${item.nama_barang.replace(/'/g, "\\'")}', ${skor})" class="text-sm text-purple-500 hover:text-purple-700 transition font-medium">Hubungkan</button>`;
                        } else {
                            buttonHubungkan = `<span class="text-xs text-gray-400 italic">Skor terlalu rendah</span>`;
                        }
                        
                        html += `
                            <div class="bg-white rounded-xl border p-4 hover:shadow-md transition-all duration-300 ${item.kategori_sama ? 'border-green-200' : 'border-gray-200'}">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="font-mono text-xs text-gray-500">${itemNoLaporan}</span>
                                        <span class="ml-2 text-xs px-2 py-0.5 rounded-full ${skorColor}">${skorText} (${skor}%)</span>
                                    </div>
                                    <span class="text-xs text-gray-400">${item.tipe_laporan == 'hilang' ? 'Hilang' : 'Temuan'}</span>
                                </div>
                                <p class="font-semibold text-gray-800">${item.nama_barang}</p>
                                <p class="text-sm text-gray-500 mt-1">Pelapor: ${item.nama_pelapor || '-'}</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    ${kategoriLabel}
                                    ${namaLabel}
                                </div>
                                <div class="flex gap-3 mt-3 pt-3 border-t border-gray-100">
                                    <a href="/admin/detail/${item.laporan_id}" class="text-sm text-blue-500 hover:text-blue-700 transition" target="_blank">Detail</a>
                                    ${buttonHubungkan}
                                </div>
                            </div>
                        `;
                    });
                    
                    listContainer.innerHTML = html;
                    
                } else {
                    document.getElementById('cocokologiAda').style.display = 'none';
                    document.getElementById('cocokologiTidakAda').style.display = 'block';
                    document.getElementById('cocokologiEmptyText').textContent = 'Tidak ditemukan laporan dengan tipe berlawanan (Hilang ↔ Ditemukan).';
                }
            })
            .catch(error => {
                if (cocokologiTimeout) clearTimeout(cocokologiTimeout);
                console.error('Error:', error);
                document.getElementById('cocokologiLoading').style.display = 'none';
                document.getElementById('cocokologiHasil').style.display = 'block';
                document.getElementById('cocokologiTidakAda').style.display = 'block';
                document.getElementById('cocokologiEmptyText').textContent = 'Terjadi kesalahan: ' + error.message;
            });
    }

    function loadCocokologiManual() {
        if (isConnected) {
            document.getElementById('cocokologiLoading').style.display = 'none';
            document.getElementById('cocokologiHasil').style.display = 'none';
            return;
        }

        document.getElementById('cocokologiLoading').style.display = 'block';
        document.getElementById('cocokologiHasil').style.display = 'none';

        if (cocokologiTimeout) clearTimeout(cocokologiTimeout);
        cocokologiTimeout = setTimeout(function() {
            document.getElementById('cocokologiLoading').style.display = 'none';
            document.getElementById('cocokologiHasil').style.display = 'block';
            document.getElementById('cocokologiTidakAda').style.display = 'block';
            document.getElementById('cocokologiEmptyText').textContent = 'Pencarian terlalu lama. Silakan coba lagi.';
            document.getElementById('cocokologiInfoText').textContent = 'Timeout - Silakan refresh';
        }, 10000);

        fetch(`/admin/cek-cocokologi-manual/${currentLaporanId}`)
            .then(response => response.json())
            .then(data => {
                if (cocokologiTimeout) clearTimeout(cocokologiTimeout);
                document.getElementById('cocokologiLoading').style.display = 'none';
                document.getElementById('cocokologiHasil').style.display = 'block';
                
                if (data.error) {
                    document.getElementById('cocokologiTidakAda').style.display = 'block';
                    document.getElementById('cocokologiAda').style.display = 'none';
                    document.getElementById('cocokologiEmptyText').textContent = data.error;
                    return;
                }
                
                document.getElementById('cocokologiInfoText').textContent = data.info || 'Manual: Menampilkan semua laporan yang berpotensi cocok';
                
                if (data.saran_cocok && data.saran_cocok.length > 0) {
                    document.getElementById('cocokologiAda').style.display = 'block';
                    document.getElementById('cocokologiTidakAda').style.display = 'none';
                    
                    const listContainer = document.getElementById('cocokologiList');
                    listContainer.innerHTML = '';
                    
                    let html = `
                        <div class="bg-blue-50 rounded-xl p-4 mb-4 border border-blue-200">
                            <p class="text-xs text-gray-500">Laporan Saat Ini</p>
                            <div class="flex justify-between items-center mt-1">
                                <div>
                                    <span class="font-semibold text-gray-800">${data.laporan_saat_ini.nama_barang}</span>
                                    <span class="ml-2 text-xs text-blue-600 bg-blue-100 px-2 py-0.5 rounded-full">${data.kategori_saat_ini || '-'}</span>
                                </div>
                                <span class="text-xs text-gray-400">${data.laporan_saat_ini.tipe_laporan == 'hilang' ? 'Hilang' : 'Temuan'}</span>
                            </div>
                        </div>
                    `;
                    
                    data.saran_cocok.forEach((item) => {
                        const skor = item.skor_cocok || 0;
                        let skorColor = '';
                        let skorText = '';
                        
                        if (skor >= 80) {
                            skorColor = 'bg-green-100 text-green-700';
                            skorText = 'Sangat Cocok';
                        } else if (skor >= 60) {
                            skorColor = 'bg-yellow-100 text-yellow-700';
                            skorText = 'Cukup Cocok';
                        } else if (skor >= 40) {
                            skorColor = 'bg-orange-100 text-orange-700';
                            skorText = 'Mungkin Cocok';
                        } else if (skor > 0) {
                            skorColor = 'bg-gray-100 text-gray-600';
                            skorText = 'Kurang Cocok';
                        } else {
                            skorColor = 'bg-blue-50 text-blue-600';
                            skorText = 'Kategori Sama';
                        }
                        
                        const itemNoLaporan = item.no_laporan ?? '#' + item.laporan_id;
                        
                        let kategoriLabel = '';
                        if (item.kategori_sama) {
                            kategoriLabel = `<span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Kategori Sama ✓</span>`;
                        } else {
                            kategoriLabel = `<span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full">Kategori Berbeda</span>`;
                        }
                        
                        let namaLabel = '';
                        if (item.nama_sama_persis) {
                            namaLabel = `<span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full font-bold">Nama SAMA PERSIS ✓</span>`;
                        } else if (item.skor_cocok > 0 && item.skor_cocok < 40) {
                            namaLabel = `<span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded-full">Nama Mirip</span>`;
                        } else {
                            namaLabel = `<span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Nama Berbeda</span>`;
                        }
                        
                        let buttonHubungkan = `<button onclick="openModalHubungkan(${item.laporan_id}, '${item.nama_barang.replace(/'/g, "\\'")}', ${skor})" class="text-sm text-purple-500 hover:text-purple-700 transition font-medium">Hubungkan</button>`;
                        
                        html += `
                            <div class="bg-white rounded-xl border p-4 hover:shadow-md transition-all duration-300 ${item.kategori_sama ? 'border-green-200' : 'border-gray-200'}">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="font-mono text-xs text-gray-500">${itemNoLaporan}</span>
                                        <span class="ml-2 text-xs px-2 py-0.5 rounded-full ${skorColor}">${skorText} ${skor > 0 ? '(' + skor + '%)' : ''}</span>
                                    </div>
                                    <span class="text-xs text-gray-400">${item.tipe_laporan == 'hilang' ? 'Hilang' : 'Temuan'}</span>
                                </div>
                                <p class="font-semibold text-gray-800">${item.nama_barang}</p>
                                <p class="text-sm text-gray-500 mt-1">Pelapor: ${item.nama_pelapor || '-'}</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    ${kategoriLabel}
                                    ${namaLabel}
                                </div>
                                <div class="flex gap-3 mt-3 pt-3 border-t border-gray-100">
                                    <a href="/admin/detail/${item.laporan_id}" class="text-sm text-blue-500 hover:text-blue-700 transition" target="_blank">Detail</a>
                                    ${buttonHubungkan}
                                </div>
                            </div>
                        `;
                    });
                    
                    listContainer.innerHTML = html;
                    
                } else {
                    document.getElementById('cocokologiAda').style.display = 'none';
                    document.getElementById('cocokologiTidakAda').style.display = 'block';
                    document.getElementById('cocokologiEmptyText').textContent = 'Tidak ada laporan lain yang tersedia untuk dicocokkan.';
                }
            })
            .catch(error => {
                if (cocokologiTimeout) clearTimeout(cocokologiTimeout);
                console.error('Error:', error);
                document.getElementById('cocokologiLoading').style.display = 'none';
                document.getElementById('cocokologiHasil').style.display = 'block';
                document.getElementById('cocokologiTidakAda').style.display = 'block';
                document.getElementById('cocokologiEmptyText').textContent = 'Terjadi kesalahan: ' + error.message;
            });
    }

    function openModalHubungkan(targetId, namaBarang, skor) {
        document.getElementById('target_id').value = targetId;
        document.getElementById('detailLaporanTarget').innerHTML = `
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">${namaBarang}</p>
                    <p class="text-sm text-green-600">Skor Kemiripan: ${skor}%</p>
                    <p class="text-xs text-gray-500 mt-1">Hubungkan kedua laporan?</p>
                </div>
            </div>
        `;
        document.getElementById('formHubungkan').action = `/admin/hubungkan-laporan/${currentLaporanId}`;
        document.getElementById('modalHubungkan').classList.remove('hidden');
        document.getElementById('modalHubungkan').classList.add('flex');
    }
    
    function closeModalHubungkan() {
        document.getElementById('modalHubungkan').classList.add('hidden');
        document.getElementById('modalHubungkan').classList.remove('flex');
    }
    
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('modalHubungkan');
        if (e.target === modal) {
            closeModalHubungkan();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        if (!isConnected) {
            loadCocokologi();
        }
    });
</script>

<!-- LIGHTBOX / SLIDER ADMIN -->
<div id="adminLightbox" class="fixed inset-0 bg-black bg-opacity-95 hidden items-center justify-center z-[9999]">
    <button onclick="closeAdminLightbox()" class="absolute top-4 right-4 text-white text-4xl hover:text-gray-300 transition z-10">
        ✕
    </button>
    
    <!-- Tombol Previous -->
    <button onclick="prevAdminImage()" class="absolute left-4 text-white text-4xl hover:text-gray-300 transition z-10">
        ‹
    </button>
    
    <!-- Tombol Next -->
    <button onclick="nextAdminImage()" class="absolute right-4 text-white text-4xl hover:text-gray-300 transition z-10">
        ›
    </button>
    
    <!-- Counter -->
    <div id="adminLightboxCounter" class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white text-sm bg-black/50 px-4 py-1 rounded-full z-10">
        1 / 10
    </div>
    
    <!-- Nama File -->
    <div id="adminLightboxName" class="absolute top-4 left-4 text-white text-xs bg-black/50 px-3 py-1 rounded-full z-10 hidden">
        nama_file.jpg
    </div>
    
    <!-- Konten -->
    <div id="adminLightboxContent" class="max-w-4xl max-h-[80vh] flex items-center justify-center p-4">
        <img id="adminLightboxImage" src="" class="max-w-full max-h-[80vh] object-contain hidden">
        <video id="adminLightboxVideo" controls class="max-w-full max-h-[80vh] hidden" style="background: #000;">
            <source id="adminLightboxVideoSource" src="" type="video/mp4">
        </video>
    </div>
</div>

<!-- MODAL HUBUNGKAN -->
<div id="modalHubungkan" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 scale-in">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Hubungkan Laporan</h3>
                <p class="text-sm text-gray-500">Hubungkan dengan laporan yang cocok</p>
            </div>
        </div>
        <form method="POST" id="formHubungkan">
            @csrf
            <input type="hidden" name="target_id" id="target_id">
            <div id="detailLaporanTarget" class="bg-gray-50 rounded-xl p-4 mb-4 text-sm"></div>
            <div class="flex gap-3">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2.5 rounded-xl transition flex-1">
                    Hubungkan
                </button>
                <button type="button" onclick="closeModalHubungkan()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-xl transition">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection