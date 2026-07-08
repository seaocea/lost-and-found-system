@extends('layouts.app')

@section('title', 'Detail Barang - Lost & Found Polbeng')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6 md:py-8 fade-in-up">

    <!-- Tombol Kembali -->
    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden">

        <!-- Header -->
        <div class="p-4 md:p-6 border-b border-gray-100">
            <div class="flex flex-wrap justify-between items-start gap-2">
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">{{ $barang->nama_barang }}</h1>
                    <div class="flex flex-wrap items-center gap-2 mt-1">
                        @if($barang->tipe_laporan == 'hilang')
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">Hilang</span>
                        @else
                            <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full">Temuan</span>
                        @endif

                        @if($barang->status == 'verified')
                            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full">Aktif</span>
                        @elseif($barang->status == 'closed')
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Arsip</span>
                        @elseif($barang->status == 'pending')
                            <span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full">Menunggu</span>
                        @elseif($barang->status == 'menunggu_pengambilan')
                            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full">Menunggu Diambil</span>
                        @else
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">Ditolak</span>
                        @endif
                    </div>
                </div>
                <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($barang->created_at)->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Body -->
        <div class="p-4 md:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- ===== GALERI FOTO & VIDEO DENGAN LIGHTBOX ===== -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Galeri Barang
                        @php 
                            $files = $barang->foto_barang ? explode('|', $barang->foto_barang) : []; 
                        @endphp
                        <span class="text-xs text-gray-400 font-normal">({{ count($files) }} file)</span>
                    </h3>
                    
                    @if(count($files) > 0)
                        <div class="galeri-container grid grid-cols-2 md:grid-cols-3 gap-3">
                            @php 
                                $videoExtensions = ['mp4', 'mov', 'avi', 'webm', 'mkv', 'flv', 'wmv', 'm4v', '3gp'];
                            @endphp
                            @foreach($files as $index => $file)
                                @php 
                                    $fileExtension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                    $isVideo = in_array($fileExtension, $videoExtensions);
                                    $fileUrl = asset('storage/' . $file);
                                    $fileName = basename($file);
                                @endphp
                                <div class="galeri-thumbnail relative rounded-lg overflow-hidden shadow-sm group cursor-pointer" 
                                     style="aspect-ratio: 4/3;"
                                     data-url="{{ $fileUrl }}"
                                     data-type="{{ $isVideo ? 'video' : 'image' }}"
                                     data-name="{{ $fileName }}">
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
                                        <span class="absolute bottom-1 right-1 bg-black/70 text-white text-[10px] px-1.5 py-0.5 rounded">Video</span>
                                    @else
                                        <img src="{{ $fileUrl }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $barang->nama_barang }}">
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
                        <p class="text-xs text-gray-400 mt-2">Klik pada gambar/video untuk melihat galeri dengan geser</p>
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

                <!-- Info -->
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Nama Barang</p>
                        <p class="font-medium text-gray-800">{{ $barang->nama_barang }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Kategori</p>
                        <p class="text-gray-700">{{ $barang->nama_kategori ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Lokasi</p>
                        <p class="text-gray-700">{{ $barang->nama_lokasi ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Tanggal Kejadian</p>
                        <p class="text-gray-700">{{ \Carbon\Carbon::parse($barang->tanggal_kejadian)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Deskripsi</p>
                        <p class="text-gray-700 text-sm">{{ $barang->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>
                </div>
            </div>

            <!-- INFORMASI ARSIP -->
            @if($barang->status == 'closed')
                @php
                    $isKadaluarsa = str_contains($barang->catatan_admin ?? '', 'otomatis diarsipkan');
                    $isDiambil = str_contains($barang->catatan_admin ?? '', 'sudah diambil');
                @endphp
                
                <div class="mt-6 p-4 bg-gray-50 border-l-4 border-gray-500 rounded-r-lg">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            @if($isKadaluarsa)
                                <p class="text-sm font-semibold text-yellow-700">Barang Kadaluarsa</p>
                                <p class="text-sm text-gray-600">
                                    Laporan ini sudah masuk arsip karena <strong>melewati batas waktu 30 hari</strong> 
                                    dan tidak ada aktivitas klaim. Barang <strong>tidak dapat diklaim lagi</strong>.
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Tanggal laporan: {{ \Carbon\Carbon::parse($barang->created_at)->format('d F Y') }}
                                </p>
                            @elseif($isDiambil)
                                <p class="text-sm font-semibold text-green-700">Barang Sudah Diambil</p>
                                <p class="text-sm text-green-600">
                                    Laporan ini sudah selesai. Barang sudah diambil oleh pemilik.
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Tanggal pengambilan: {{ \Carbon\Carbon::parse($barang->updated_at)->format('d F Y') }}
                                </p>
                            @else
                                <p class="text-sm font-semibold text-gray-700">Laporan Selesai</p>
                                <p class="text-sm text-gray-600">
                                    Laporan ini sudah selesai dan masuk arsip.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if($barang->status == 'verified' && $barang->tipe_laporan == 'ditemukan')
            <div class="mt-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-green-700">Barang Ini Ditemukan!</p>
                        <p class="text-sm text-green-600">
                            Jika ini adalah barang Anda, silakan <a href="{{ route('user.klaim.form', $barang->laporan_id) }}" class="font-semibold underline">klaim barang</a> 
                            atau datang ke Pos Satpam.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            @if($barang->status == 'menunggu_pengambilan')
            <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-blue-700">Menunggu Pengambilan</p>
                        <p class="text-sm text-blue-600">
                            Pemilik sudah mengkonfirmasi barang ini. Silakan datang ke Pos Satpam untuk mengambil barang.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Tombol Aksi -->
            <div class="mt-6 flex flex-wrap gap-3 pt-4 border-t border-gray-100">
                <a href="{{ url()->previous() }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Kembali
                </a>

                @if($barang->status == 'verified' && $barang->tipe_laporan == 'ditemukan')
                    <a href="{{ route('user.klaim.form', $barang->laporan_id) }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg text-sm transition">
                        Klaim Barang
                    </a>
                @endif

                @if($barang->status == 'verified' && $barang->tipe_laporan == 'hilang')
                    <a href="{{ route('user.temukan', $barang->laporan_id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg text-sm transition">
                        Laporkan sebagai Temuan
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .badge-pending { background-color: #FCD34D; color: #92400E; }
    .badge-verified { background-color: #6EE7B7; color: #065F46; }
    .badge-closed { background-color: #D1D5DB; color: #374151; }
    .badge-ditolak { background-color: #FCA5A5; color: #7F1D1D; }
    .fade-in-up {
        animation: fadeInUp 0.5s ease forwards;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection