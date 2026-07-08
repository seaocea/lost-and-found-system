@extends('layouts.app')

@section('title', 'Beranda - Lost & Found Polbeng')

@section('content')
<!-- HERO SECTION -->
<section class="text-center py-3 md:py-6 fade-in-up">
    <div class="flex justify-center mb-2 md:mb-3">
        <img src="{{ asset('images/logo-polbeng.png') }}" class="h-10 md:h-14 transition-all duration-300 hover:scale-105" alt="Logo Polbeng">
    </div>
    <h1 class="text-base md:text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent px-4">
        Sistem Informasi Barang Hilang & Ditemukan
    </h1>
    <p class="text-gray-600 mt-1 text-xs md:text-sm">Politeknik Negeri Bengkalis</p>
    <p class="text-gray-500 mt-1 max-w-2xl mx-auto text-[10px] md:text-sm leading-relaxed px-4">
        Platform digital untuk membantu mahasiswa dan civitas akademika menemukan atau 
        melaporkan barang hilang dan ditemukan di lingkungan kampus.
    </p>
    <div class="w-full max-w-4xl mx-auto mt-2 md:mt-4 overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:shadow-xl px-4">
        <img src="{{ asset('images/politeknik-negeri-bengkalis.jpg') }}" class="w-full h-24 md:h-56 object-cover transition-transform duration-500 hover:scale-105" alt="Kampus Polbeng">
    </div>
</section>

<!-- ============================================================ -->
<!-- STATISTIK - UKURAN SEDANG -->
<!-- ============================================================ -->
<div class="grid grid-cols-3 gap-3 md:gap-4 px-2 md:px-8 mt-4 md:mt-6">
    <a href="{{ route('galeri', ['jenis' => 'hilang']) }}" 
       class="bg-white rounded-xl shadow-md p-3 md:p-4 text-center card-hover transition-all duration-300 hover:shadow-lg border border-gray-200">
        <div class="flex flex-col items-center">
            <svg class="w-5 md:w-7 h-5 md:h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="text-[10px] md:text-xs text-gray-500 mt-1 font-medium">Hilang</p>
            <p class="text-lg md:text-2xl font-bold text-red-500">{{ $totalHilang }}</p>
        </div>
    </a>

    <a href="{{ route('galeri', ['jenis' => 'ditemukan']) }}" 
       class="bg-white rounded-xl shadow-md p-3 md:p-4 text-center card-hover transition-all duration-300 hover:shadow-lg border border-gray-200">
        <div class="flex flex-col items-center">
            <svg class="w-5 md:w-7 h-5 md:h-7 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-[10px] md:text-xs text-gray-500 mt-1 font-medium">Ditemukan</p>
            <p class="text-lg md:text-2xl font-bold text-green-600">{{ $totalTemuan }}</p>
        </div>
    </a>

    <div class="bg-white rounded-xl shadow-md p-3 md:p-4 text-center card-hover transition-all duration-300 hover:shadow-lg border border-gray-200">
        <div class="flex flex-col items-center">
            <svg class="w-5 md:w-7 h-5 md:h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-[10px] md:text-xs text-gray-500 mt-1 font-medium">Total</p>
            <p class="text-lg md:text-2xl font-bold text-blue-600">{{ $totalLaporan }}</p>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- PENGUMUMAN - BISA DIKLIK KE DETAIL -->
<!-- ============================================================ -->
@if($pengumuman->count() > 0)
<section class="px-2 md:px-8 mt-4 md:mt-6 fade-in-up">
    <div class="flex justify-between items-center mb-2">
        <div class="flex items-center gap-2">
            <svg class="w-3 md:w-4 h-3 md:h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6 3 3 0 000 6z"/>
            </svg>
            <h3 class="font-bold text-gray-800 text-xs md:text-sm">Pengumuman</h3>
        </div>
        <a href="{{ route('pengumuman.semua') }}" class="text-blue-500 hover:text-blue-700 text-[10px] md:text-xs flex items-center gap-1 transition-all hover:gap-2">
            Lihat Semua
            <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
    
    <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 border-l-4 border-yellow-400 p-2 md:p-4 rounded-r-xl shadow-sm transition-all duration-300 hover:shadow-md">
        @foreach($pengumuman as $item)
        <!-- ===== BISA DIKLIK KE DETAIL PENGUMUMAN ===== -->
        <a href="{{ route('pengumuman.detail', $item->pengumuman_id) }}" 
           class="block mb-2 last:mb-0 pb-2 last:pb-0 hover:translate-x-1 transition-transform duration-200 cursor-pointer border-b last:border-0 border-yellow-200">
            <div class="flex flex-wrap items-center gap-1 mb-0.5">
                @if($item->tipe == 'peringatan')
                    <span class="bg-red-100 text-red-600 text-[8px] md:text-[10px] px-1.5 py-0.5 rounded-full flex items-center gap-1">
                        <svg class="w-2 h-2 md:w-3 md:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Peringatan
                    </span>
                @elseif($item->tipe == 'baru')
                    <span class="bg-green-100 text-green-600 text-[8px] md:text-[10px] px-1.5 py-0.5 rounded-full flex items-center gap-1">
                        <svg class="w-2 h-2 md:w-3 md:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Baru
                    </span>
                @else
                    <span class="bg-blue-100 text-blue-600 text-[8px] md:text-[10px] px-1.5 py-0.5 rounded-full flex items-center gap-1">
                        <svg class="w-2 h-2 md:w-3 md:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Info
                    </span>
                @endif
                <span class="text-[8px] text-gray-400">{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</span>
            </div>
            <p class="font-semibold text-gray-800 text-xs md:text-sm">{{ $item->judul }}</p>
            <p class="text-[10px] text-gray-600 mt-0.5">{{ Str::limit($item->isi, 60) }}</p>
        </a>
        @endforeach
    </div>
</section>
@endif

<!-- ============================================================ -->
<!-- BARANG DITEMUKAN TERBARU (3 ITEM) -->
<!-- ============================================================ -->
<section class="px-2 md:px-8 mt-4 md:mt-8">
    <div class="flex justify-between items-center mb-2">
        <h2 class="text-sm md:text-lg font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Barang Ditemukan</h2>
        <a href="{{ route('galeri', ['jenis' => 'ditemukan']) }}" class="text-blue-500 hover:text-blue-700 text-[10px] md:text-xs flex items-center gap-1 transition-all hover:gap-2">
            Lihat Semua 
            <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 md:gap-4">
        @forelse($barangTemuan as $item)
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden card-hover border border-gray-100">
            <a href="{{ route('barang.detail', $item->laporan_id) }}">
                <!-- ===== FOTO / VIDEO ===== -->
                @php 
                    $videoExtensions = ['mp4', 'mov', 'avi', 'webm', 'mkv', 'flv', 'wmv', 'm4v', '3gp'];
                    $firstFile = $item->foto_barang ? explode('|', $item->foto_barang)[0] : null;
                    $isVideo = false;
                    $fileUrl = null;
                    
                    if ($firstFile) {
                        $fileExtension = strtolower(pathinfo($firstFile, PATHINFO_EXTENSION));
                        $isVideo = in_array($fileExtension, $videoExtensions);
                        $fileUrl = asset('storage/'.$firstFile);
                    }
                @endphp
                @if($firstFile)
                    @if($isVideo)
                        <div class="overflow-hidden h-28 md:h-40 relative bg-black">
                            <video class="w-full h-28 md:h-40 object-cover" muted preload="metadata" onclick="this.paused ? this.play() : this.pause()" style="background: #000;">
                                <source src="{{ $fileUrl }}" type="video/{{ $fileExtension }}">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="w-8 h-8 md:w-10 md:h-10 bg-black/50 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 md:w-5 md:h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>
                            <span class="absolute bottom-1 right-1 bg-black/70 text-white text-[8px] px-1.5 py-0.5 rounded flex items-center gap-0.5">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M4 6h16v12H4z"/>
                                    <path d="M10 9l6 3-6 3V9z" fill="white"/>
                                </svg>
                                Video
                            </span>
                        </div>
                    @else
                        <div class="overflow-hidden h-28 md:h-40">
                            <img src="{{ $fileUrl }}" class="w-full h-28 md:h-40 object-cover transition-transform duration-500 hover:scale-110" alt="{{ $item->nama_barang }}">
                        </div>
                    @endif
                @else
                    <div class="w-full h-28 md:h-40 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <svg class="w-6 md:w-10 h-6 md:h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </a>
            <div class="p-2 md:p-3">
                <div class="flex justify-between items-start mb-0.5">
                    <a href="{{ route('barang.detail', $item->laporan_id) }}" class="font-semibold text-gray-800 hover:text-blue-600 transition text-xs md:text-sm line-clamp-1">
                        {{ $item->nama_barang }}
                    </a>
                    <span class="text-[8px] md:text-[10px] bg-green-100 text-green-600 px-1.5 py-0.5 rounded-full whitespace-nowrap">Temuan</span>
                </div>
                <p class="text-[10px] md:text-xs text-gray-500 line-clamp-1">{{ Str::limit($item->deskripsi, 30) }}</p>
                <div class="mt-1 flex justify-between items-center text-[8px] md:text-[10px] text-gray-400">
                    <span>{{ $item->nama_lokasi ?? '-' }}</span>
                    <span>{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d M Y') }}</span>
                </div>
                <!-- TOMBOL AKSI -->
                <div class="mt-1.5 flex gap-2">
                    <a href="{{ route('barang.detail', $item->laporan_id) }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white py-1 rounded-lg text-[10px] md:text-xs transition">
                        Detail
                    </a>
                    @if($item->tipe_laporan == 'ditemukan' && $item->status == 'verified')
                        @if(Session::has('user'))
                            <a href="{{ route('user.klaim.form', $item->laporan_id) }}" class="flex-1 text-center bg-green-600 hover:bg-green-700 text-white py-1 rounded-lg text-[10px] md:text-xs transition">
                                Klaim
                            </a>
                        @else
                            <a href="{{ route('login') }}?redirect_to={{ base64_encode(route('user.klaim.form', $item->laporan_id)) }}" class="flex-1 text-center bg-green-600 hover:bg-green-700 text-white py-1 rounded-lg text-[10px] md:text-xs transition">
                                Klaim
                            </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-3 text-center py-3 md:py-6 text-xs md:text-sm">Belum ada barang ditemukan</p>
        @endforelse
    </div>
</section>

<!-- ============================================================ -->
<!-- BARANG HILANG TERBARU (3 ITEM) -->
<!-- ============================================================ -->
<section class="px-2 md:px-8 mt-4 md:mt-8 mb-3 md:mb-6">
    <div class="flex justify-between items-center mb-2">
        <h2 class="text-sm md:text-lg font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Barang Hilang</h2>
        <a href="{{ route('galeri', ['jenis' => 'hilang']) }}" class="text-blue-500 hover:text-blue-700 text-[10px] md:text-xs flex items-center gap-1 transition-all hover:gap-2">
            Lihat Semua 
            <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 md:gap-4">
        @forelse($barangHilang as $item)
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden card-hover border border-gray-100">
            <a href="{{ route('barang.detail', $item->laporan_id) }}">
                <!-- ===== FOTO / VIDEO ===== -->
                @php 
                    $videoExtensions = ['mp4', 'mov', 'avi', 'webm', 'mkv', 'flv', 'wmv', 'm4v', '3gp'];
                    $firstFile = $item->foto_barang ? explode('|', $item->foto_barang)[0] : null;
                    $isVideo = false;
                    $fileUrl = null;
                    
                    if ($firstFile) {
                        $fileExtension = strtolower(pathinfo($firstFile, PATHINFO_EXTENSION));
                        $isVideo = in_array($fileExtension, $videoExtensions);
                        $fileUrl = asset('storage/'.$firstFile);
                    }
                @endphp
                @if($firstFile)
                    @if($isVideo)
                        <div class="overflow-hidden h-28 md:h-40 relative bg-black">
                            <video class="w-full h-28 md:h-40 object-cover" muted preload="metadata" onclick="this.paused ? this.play() : this.pause()" style="background: #000;">
                                <source src="{{ $fileUrl }}" type="video/{{ $fileExtension }}">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="w-8 h-8 md:w-10 md:h-10 bg-black/50 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 md:w-5 md:h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>
                            <span class="absolute bottom-1 right-1 bg-black/70 text-white text-[8px] px-1.5 py-0.5 rounded flex items-center gap-0.5">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M4 6h16v12H4z"/>
                                    <path d="M10 9l6 3-6 3V9z" fill="white"/>
                                </svg>
                                Video
                            </span>
                        </div>
                    @else
                        <div class="overflow-hidden h-28 md:h-40">
                            <img src="{{ $fileUrl }}" class="w-full h-28 md:h-40 object-cover transition-transform duration-500 hover:scale-110" alt="{{ $item->nama_barang }}">
                        </div>
                    @endif
                @else
                    <div class="w-full h-28 md:h-40 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <svg class="w-6 md:w-10 h-6 md:h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </a>
            <div class="p-2 md:p-3">
                <div class="flex justify-between items-start mb-0.5">
                    <a href="{{ route('barang.detail', $item->laporan_id) }}" class="font-semibold text-gray-800 hover:text-blue-600 transition text-xs md:text-sm line-clamp-1">
                        {{ $item->nama_barang }}
                    </a>
                    <span class="text-[8px] md:text-[10px] bg-red-100 text-red-600 px-1.5 py-0.5 rounded-full whitespace-nowrap">Hilang</span>
                </div>
                <p class="text-[10px] md:text-xs text-gray-500 line-clamp-1">{{ Str::limit($item->deskripsi, 30) }}</p>
                <div class="mt-1 flex justify-between items-center text-[8px] md:text-[10px] text-gray-400">
                    <span>{{ $item->nama_lokasi ?? '-' }}</span>
                    <span>{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d M Y') }}</span>
                </div>
                <!-- TOMBOL AKSI -->
                <div class="mt-1.5 flex gap-2">
                    <a href="{{ route('barang.detail', $item->laporan_id) }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white py-1 rounded-lg text-[10px] md:text-xs transition">
                        Detail
                    </a>
                    @if($item->tipe_laporan == 'hilang' && $item->status == 'verified')
                        @if(Session::has('user'))
                            <a href="{{ route('user.temukan', $item->laporan_id) }}" class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-1 rounded-lg text-[10px] md:text-xs transition">
                                Temukan?
                            </a>
                        @else
                            <a href="{{ route('login') }}?redirect_to={{ base64_encode(route('user.temukan', $item->laporan_id)) }}" class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-1 rounded-lg text-[10px] md:text-xs transition">
                                Temukan?
                            </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-3 text-center py-3 md:py-6 text-xs md:text-sm">Belum ada barang hilang</p>
        @endforelse
    </div>
</section>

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
</style>
@endsection