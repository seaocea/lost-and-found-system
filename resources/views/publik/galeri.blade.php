@extends('layouts.app')

@section('title', 'Galeri Barang - Lost & Found Polbeng')

@section('content')
<div class="fade-in-up">

    <!-- TOMBOL KEMBALI -->
    <div class="mb-4">
        <a href="{{ route('beranda') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>
    </div>

    <h1 class="text-2xl font-bold text-gray-800 mb-2">Galeri Barang</h1>
    <p class="text-gray-500 text-sm mb-6">Koleksi barang hilang dan temuan yang telah diverifikasi</p>

    <!-- ALERT UNTUK PENEMU -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-lg">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-semibold text-blue-700 text-sm">Informasi untuk Penemu</p>
                <p class="text-sm text-blue-600 mt-0.5">
                    Jika Anda <strong>menemukan barang</strong> yang mirip dengan yang ada di galeri ini, 
                    jangan klik "Klaim". Silakan <strong>buat laporan baru</strong> dengan tipe 
                    <strong>"Ditemukan"</strong> melalui menu di sidebar setelah login.
                </p>
                <p class="text-xs text-blue-500 mt-1">
                    Setelah melapor, serahkan barang ke <strong>Pos Satpam</strong> untuk diproses lebih lanjut.
                </p>
            </div>
        </div>
    </div>

    <!-- FILTER -->
    <div class="flex flex-wrap gap-3 mb-6">
        <a href="{{ route('galeri') }}" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition duration-200 {{ !request('jenis') ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            Semua
        </a>
        <a href="{{ route('galeri', ['jenis' => 'hilang']) }}" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition duration-200 {{ request('jenis') == 'hilang' ? 'bg-red-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            Barang Hilang
        </a>
        <a href="{{ route('galeri', ['jenis' => 'ditemukan']) }}" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition duration-200 {{ request('jenis') == 'ditemukan' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            Barang Ditemukan
        </a>
    </div>

    <!-- INDIKATOR FILTER -->
    @if(request('jenis') == 'hilang')
        <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg text-sm">
            Menampilkan: Barang Hilang
            <a href="{{ route('galeri') }}" class="ml-3 text-gray-400 hover:text-gray-600">Hapus filter</a>
        </div>
    @elseif(request('jenis') == 'ditemukan')
        <div class="mb-4 p-3 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg text-sm">
            Menampilkan: Barang Ditemukan
            <a href="{{ route('galeri') }}" class="ml-3 text-gray-400 hover:text-gray-600">Hapus filter</a>
        </div>
    @endif

    <!-- GRID BARANG -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($semuaBarang as $item)
        <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover fade-in-up">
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
                        <div class="h-48 overflow-hidden relative bg-black">
                            <video class="w-full h-full object-cover" muted preload="metadata" onclick="this.paused ? this.play() : this.pause()" style="background: #000;">
                                <source src="{{ $fileUrl }}" type="video/{{ $fileExtension }}">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="w-10 h-10 bg-black/50 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                            <span class="absolute bottom-2 right-2 bg-black/70 text-white text-[10px] px-2 py-0.5 rounded flex items-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M4 6h16v12H4z"/>
                                    <path d="M10 9l6 3-6 3V9z" fill="white"/>
                                </svg>
                                Video
                            </span>
                        </div>
                    @else
                        <div class="h-48 overflow-hidden relative">
                            <img src="{{ $fileUrl }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        </div>
                    @endif
                @else
                    <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                @endif
            </a>
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <a href="{{ route('barang.detail', $item->laporan_id) }}" class="font-bold text-lg text-gray-800 hover:text-blue-600 transition">
                        {{ $item->nama_barang }}
                    </a>
                    @if($item->tipe_laporan == 'hilang')
                        <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">Hilang</span>
                    @else
                        <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full">Temuan</span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 line-clamp-2">{{ Str::limit($item->deskripsi, 80) }}</p>
                <div class="mt-3">
                    <p class="text-sm text-gray-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        {{ $item->nama_lokasi ?? '-' }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d M Y') }}</p>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('barang.detail', $item->laporan_id) }}" 
                       class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm transition">
                        Detail
                    </a>
                    @if($item->tipe_laporan == 'ditemukan' && $item->status == 'verified')
                        @if(Session::has('user'))
                            <a href="{{ route('user.klaim.form', $item->laporan_id) }}" 
                               class="flex-1 text-center bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg text-sm transition">
                                Klaim
                            </a>
                        @else
                            <a href="{{ route('login') }}?redirect_to={{ base64_encode(route('user.klaim.form', $item->laporan_id)) }}" 
                               class="flex-1 text-center bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg text-sm transition">
                                Klaim
                            </a>
                        @endif
                    @elseif($item->tipe_laporan == 'hilang' && $item->status == 'verified')
                        @if(Session::has('user'))
                            <a href="{{ route('user.temukan', $item->laporan_id) }}" 
                               class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg text-sm transition">
                                Temukan?
                            </a>
                        @else
                            <a href="{{ route('login') }}?redirect_to={{ base64_encode(route('user.temukan', $item->laporan_id)) }}" 
                               class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg text-sm transition">
                                Temukan?
                            </a>
                        @endif
                    @endif
                </div>

                <!-- CATATAN UNTUK PENEMU -->
                @if($item->tipe_laporan == 'hilang' && $item->status == 'verified')
                <div class="mt-2 text-[10px] text-gray-400 text-center border-t pt-2">
                    Menemukan barang ini? 
                    <a href="{{ route('user.temukan', $item->laporan_id) }}" class="text-blue-500 hover:underline">Laporkan sebagai temuan</a>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-12">
            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-gray-400">Belum ada data barang</p>
        </div>
        @endforelse
    </div>

    <!-- PAGINATION -->
    <div class="mt-8">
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
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection