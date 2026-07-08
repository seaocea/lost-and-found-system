@extends('layouts.user')

@section('title', 'Detail Barang')
@section('page_title', 'Detail Barang')

@section('content')
<div class="max-w-4xl mx-auto fade-in-up">

    @if(isset($barang) && $barang)
    
    <div class="mb-4">
        @php
            $backUrl = session('user_detail_back_url', route('user.galeri'));
            $previousUrl = url()->previous();
            $isFromRiwayat = str_contains($previousUrl, 'riwayat-arsip');
            $isFromDashboard = str_contains($previousUrl, 'dashboard');
            $isFromDetailKlaim = str_contains($previousUrl, 'detail-klaim');
            $klaimId = session('user_detail_back_to_klaim', 0);
        @endphp

        @if($isFromDetailKlaim && $klaimId > 0)
            <a href="{{ route('user.detail.klaim', $klaimId) }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Detail Klaim
            </a>
        @elseif($isFromRiwayat)
            <a href="{{ route('user.riwayat.arsip', ['tab' => 'laporan']) }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Riwayat Laporan
            </a>
        @elseif($isFromDashboard)
            <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Dashboard
            </a>
        @else
            <a href="{{ $backUrl }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        @endif
    </div>

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 text-sm">
        {{ session('error') }}
    </div>
    @endif

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4 text-sm">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6">

            <div class="flex justify-between items-start mb-6 flex-wrap gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $barang->nama_barang }}</h1>
                    <p class="text-sm text-gray-500 mt-1">
                        @if($barang->tipe_laporan == 'hilang')
                            Laporan Hilang
                        @else
                            Laporan Temuan
                        @endif
                        • {{ \Carbon\Carbon::parse($barang->tanggal_kejadian)->format('d M Y') }}
                    </p>
                </div>
                <div>
                    @if($barang->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-700 text-sm px-3 py-1 rounded-full font-medium">Menunggu Verifikasi</span>
                    @elseif($barang->status == 'verified')
                        <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Terverifikasi</span>
                    @elseif($barang->status == 'menunggu_pengambilan')
                        <span class="bg-blue-100 text-blue-700 text-sm px-3 py-1 rounded-full font-medium">Menunggu Diambil</span>
                    @elseif($barang->status == 'closed')
                        @php
                            $isKadaluarsa = str_contains($barang->catatan_admin ?? '', 'otomatis diarsipkan');
                            $isDiambil = str_contains($barang->catatan_admin ?? '', 'sudah diambil');
                        @endphp
                        @if($isKadaluarsa)
                            <span class="bg-gray-200 text-gray-600 text-sm px-3 py-1 rounded-full font-medium">Kadaluarsa</span>
                        @elseif($isDiambil)
                            <span class="bg-gray-200 text-green-600 text-sm px-3 py-1 rounded-full font-medium">Selesai Diambil</span>
                        @else
                            <span class="bg-gray-200 text-gray-600 text-sm px-3 py-1 rounded-full font-medium">Selesai</span>
                        @endif
                    @else
                        <span class="bg-red-100 text-red-700 text-sm px-3 py-1 rounded-full font-medium">Ditolak</span>
                    @endif
                </div>
            </div>

            <!-- INFORMASI STATUS -->
            @if($barang->status == 'closed')
                @php
                    $isKadaluarsa = str_contains($barang->catatan_admin ?? '', 'otomatis diarsipkan');
                    $isDiambil = str_contains($barang->catatan_admin ?? '', 'sudah diambil');
                @endphp
                @if($isKadaluarsa)
                    <div class="mt-2 mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-r-lg">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-yellow-700 text-sm">Informasi Arsip</p>
                                <p class="text-sm text-yellow-600">Laporan ini sudah masuk arsip. Barang tidak dapat diklaim lagi.</p>
                            </div>
                        </div>
                    </div>
                @elseif($isDiambil)
                    <div class="mt-2 mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-green-700 text-sm">Barang Sudah Diambil</p>
                                <p class="text-sm text-green-600">Laporan ini sudah selesai. Barang sudah diambil oleh pemilik.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-2 mb-6 p-4 bg-gray-50 border-l-4 border-gray-500 rounded-r-lg">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-700 text-sm">Laporan Selesai</p>
                                <p class="text-sm text-gray-600">Laporan ini sudah selesai dan masuk arsip.</p>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <!-- GARIS PERINGATAN JIKA LAPORAN BELUM VERIFIKASI -->
            @if($barang->status == 'pending' && $barang->tipe_laporan == 'hilang')
                @php
                    $user = Session::get('user');
                    $isOwner = ($user && $user->user_id == $barang->user_id);
                @endphp
                @if($isOwner)
                    <div class="mt-2 mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-r-lg">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-yellow-700 text-sm">Menunggu Verifikasi Admin</p>
                                <p class="text-sm text-yellow-600">
                                    Laporan Anda sedang menunggu verifikasi admin. 
                                    <strong>Anda belum bisa mengkonfirmasi barang ini</strong> sampai admin memverifikasi laporan.
                                </p>
                                <p class="text-xs text-yellow-500 mt-1">
                                    Admin akan memverifikasi laporan maksimal 1x24 jam.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- FOTO / VIDEO DENGAN LIGHTBOX -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Galeri Barang
                        @php 
                            $files = $barang->foto_barang ? explode('|', $barang->foto_barang) : []; 
                            $lightboxFiles = [];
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
                                    $fileUrl = Storage::url($file);
                                    $fileName = basename($file);
                                    $lightboxFiles[] = ['url' => $fileUrl, 'isVideo' => $isVideo, 'name' => $fileName];
                                @endphp
                                <div class="galeri-thumbnail relative rounded-lg overflow-hidden shadow-sm group cursor-pointer" 
                                     style="aspect-ratio: 4/3;"
                                     onclick="openUserLightbox({{ $loop->index }})">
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
                                        <img 
                                            src="{{ $fileUrl }}" 
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                                            alt="{{ $barang->nama_barang }}"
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

                <!-- Info Barang -->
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
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Dilaporkan oleh</p>
                        <p class="text-gray-700">{{ $barang->nama_pelapor ?? 'Anonim' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Deskripsi</p>
                        <p class="text-gray-700 text-sm">{{ $barang->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>
                </div>
            </div>

            <!-- ============================================================ -->
            <!-- KONFIRMASI TEMUAN - HANYA UNTUK HILANG, TERVERIFIKASI, DAN PEMILIK -->
            <!-- ============================================================ -->
            @php
                $user = Session::get('user');
                $isOwner = ($user && $user->user_id == $barang->user_id);
            @endphp

            @if($barang->tipe_laporan == 'hilang' && $barang->status == 'verified' && $isOwner)
                
                <!-- CEK APAKAH SUDAH ADA TEMUAN YANG TERHUBUNG -->
                @if($barang->cocok_dengan && $barang->cocok_dengan > 0)
                    @php
                        $temuan = DB::table('laporan')
                            ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                            ->where('laporan.laporan_id', $barang->cocok_dengan)
                            ->where('laporan.tipe_laporan', 'ditemukan')
                            ->select('laporan.*', 'users.nama as nama_penemu', 'users.nomor_hp', 'lokasi.nama_lokasi as lokasi_temuan')
                            ->first();
                    @endphp

                    @if($temuan)
                        <!-- TAMPILKAN INFORMASI TEMUAN -->
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-lg">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div class="w-full">
                                    <p class="font-semibold text-blue-700 text-sm">Barang Ditemukan</p>
                                    <p class="text-sm text-blue-600 mt-1">
                                        Ada laporan temuan yang mirip dengan barang Anda:
                                        <strong>{{ $temuan->nama_barang }}</strong>
                                    </p>
                                    
                                    @if($temuan->deskripsi)
                                        <div class="mt-2 p-3 bg-white rounded-lg border border-blue-200">
                                            <p class="text-xs text-gray-500">Deskripsi Temuan:</p>
                                            <p class="text-sm text-gray-700">{{ $temuan->deskripsi }}</p>
                                        </div>
                                    @endif
                                    
                                    @if($temuan->foto_barang)
                                        <div class="mt-2">
                                            <p class="text-xs text-gray-500">Foto Barang yang Ditemukan:</p>
                                            <img src="{{ Storage::url(explode('|', $temuan->foto_barang)[0]) }}" 
                                                 class="w-32 h-32 object-cover rounded-lg mt-1 border border-blue-200"
                                                 onerror="this.src='https://placehold.co/128x128/1a1a1a/666?text=No+Image'">
                                        </div>
                                    @endif
                                    
                                    <div class="mt-2 text-xs text-gray-500 grid grid-cols-2 gap-1">
                                        <p>Lokasi: {{ $temuan->lokasi_temuan ?? '-' }}</p>
                                        <p>Tanggal: {{ \Carbon\Carbon::parse($temuan->tanggal_kejadian)->format('d M Y') }}</p>
                                        <p>Penemu: {{ $temuan->nama_penemu ?? 'Anonim' }}</p>
                                        @if($temuan->nomor_hp)
                                            <p>Kontak: {{ $temuan->nomor_hp }}</p>
                                        @endif
                                    </div>

                                    @if($temuan->status == 'ditolak')
                                        <div class="mt-2 p-2 bg-red-50 rounded border border-red-200">
                                            <p class="text-xs text-red-600">Laporan temuan ini ditolak.</p>
                                        </div>
                                    @endif

                                    <!-- TOMBOL KONFIRMASI - HANYA JIKA BELUM MENUNGGU PENGAMBILAN -->
                                    @if($barang->status != 'closed' && $barang->status != 'ditolak' && $temuan->status != 'ditolak' && $barang->status != 'menunggu_pengambilan')
                                        <div class="mt-4 flex flex-wrap gap-3 pt-3 border-t border-blue-200">
                                            <!-- TOMBOL INI BARANG SAYA -->
                                            <form method="POST" action="{{ route('user.konfirmasi.temuan', $barang->laporan_id) }}" 
                                                  onsubmit="return confirm('Apakah Anda yakin ini adalah barang Anda? Tindakan ini akan mengubah status laporan menjadi Menunggu Pengambilan.')">
                                                @csrf
                                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                                    Ini Barang Saya
                                                </button>
                                            </form>
                                            
                                            <!-- TOMBOL BUKAN BARANG SAYA -->
                                            <button onclick="showTolakTemuan()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition">
                                                Bukan Barang Saya
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-400 mt-2">
                                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Jika Anda yakin ini barang Anda, klik "Ini Barang Saya". Jika bukan, klik "Bukan Barang Saya".
                                        </p>
                                    @endif

                                    @if($barang->status == 'menunggu_pengambilan')
                                        <div class="mt-2 p-2 bg-yellow-50 rounded border border-yellow-200">
                                            <p class="text-xs text-yellow-600 font-semibold">Menunggu Pengambilan</p>
                                            <p class="text-xs text-yellow-600">Silakan datang ke Pos Satpam untuk mengambil barang.</p>
                                            <p class="text-xs text-yellow-500 mt-1">Batas waktu pengambilan 2 hari.</p>
                                        </div>
                                    @endif

                                    @if($barang->status == 'closed')
                                        <div class="mt-2 p-2 bg-green-50 rounded border border-green-200">
                                            <p class="text-xs text-green-600">Laporan sudah selesai. Barang sudah dikembalikan ke pemilik.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- TIDAK ADA TEMUAN YANG TERHUBUNG -->
                        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-r-lg">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="font-semibold text-yellow-700 text-sm">Belum Ada Laporan Temuan</p>
                                    <p class="text-sm text-yellow-600">
                                        Belum ada laporan temuan yang cocok dengan barang Anda. 
                                        Admin akan terus mencocokkan secara otomatis.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                @else
                    <!-- TIDAK ADA COCOK_DENGAN -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-r-lg">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-yellow-700 text-sm">Belum Ada Laporan Temuan</p>
                                <p class="text-sm text-yellow-600">
                                    Belum ada laporan temuan yang cocok dengan barang Anda. 
                                    Sistem akan mencocokkan secara otomatis.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

            @endif

            <!-- INFORMASI UNTUK PENEMU (BUKAN PEMILIK) -->
            @if($barang->tipe_laporan == 'hilang' && $barang->status != 'closed' && !$isOwner)
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-yellow-700">Menemukan barang ini?</p>
                            <p class="text-sm text-yellow-600 mt-1">
                                <a href="{{ route('user.temukan', $barang->laporan_id) }}" class="font-semibold underline">Laporkan sebagai temuan</a> 
                                dan serahkan ke Pos Satpam.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- INFORMASI UNTUK PEMILIK (BARANG DITEMUKAN) -->
            @if($barang->tipe_laporan == 'ditemukan' && $barang->status == 'verified')
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-green-700">Barang ini ditemukan</p>
                        <p class="text-sm text-green-600 mt-1">
                            Klik "Klaim" dan datang ke Pos Satpam dengan membawa identitas.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- TOMBOL AKSI -->
            <div class="border-t pt-6 mt-4 flex flex-wrap gap-2 md:gap-3">
                @php
                    $backUrl = session('user_detail_back_url', route('user.galeri'));
                    $isFromRiwayat = str_contains(url()->previous(), 'riwayat-arsip');
                    $isFromDashboard = str_contains(url()->previous(), 'dashboard');
                    $user = Session::get('user');
                    $isOwner = ($user && $user->user_id == $barang->user_id);
                @endphp

                @if($isFromRiwayat)
                    <a href="{{ route('user.riwayat.arsip', ['tab' => 'laporan']) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-xs md:text-sm transition">
                        Kembali ke Riwayat Laporan
                    </a>
                @elseif($isFromDashboard)
                    <a href="{{ route('user.dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-xs md:text-sm transition">
                        Kembali ke Dashboard
                    </a>
                @else
                    <a href="{{ $backUrl }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-xs md:text-sm transition">
                        Kembali
                    </a>
                @endif
                
                @if($barang->tipe_laporan == 'ditemukan' && $barang->status == 'verified')
                    <a href="{{ route('user.klaim.form', $barang->laporan_id) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-xs md:text-sm transition">
                        Klaim Barang
                    </a>
                @endif
                
                @if($barang->tipe_laporan == 'hilang' && $barang->status != 'closed' && (!$barang->cocok_dengan || $barang->cocok_dengan == 0) && !$isOwner)
                    <a href="{{ route('user.temukan', $barang->laporan_id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-xs md:text-sm transition">
                        Laporkan Temuan
                    </a>
                @endif

                @if($isOwner && ($barang->status == 'pending' || $barang->status == 'ditolak'))
                    <a href="{{ route('user.edit.laporan', $barang->laporan_id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-xs md:text-sm transition">
                        Edit Laporan
                    </a>
                @endif

                @if($barang->status == 'verified' && $barang->tipe_laporan == 'hilang' && $isOwner)
                    <a href="{{ route('user.download.pernyataan', $barang->laporan_id) }}" target="_blank" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-xs md:text-sm transition">
                        Download PDF
                    </a>
                @endif
            </div>

        </div>
    </div>

    @else
    <div class="bg-red-50 border-l-4 border-red-500 p-8 rounded-lg text-center">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <h2 class="text-xl font-bold text-red-700 mb-2">Barang Tidak Ditemukan</h2>
        <p class="text-red-600">Barang yang Anda cari mungkin telah dihapus atau tidak tersedia.</p>
        <a href="{{ route('user.galeri') }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
            Kembali ke Galeri
        </a>
    </div>
    @endif

</div>

<!-- MODAL TOLAK TEMUAN -->
<div id="modalTolakTemuan" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full mx-4 p-6 scale-in">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Bukan Barang Saya</h3>
                <p class="text-sm text-gray-500">Berikan alasan penolakan</p>
            </div>
        </div>
        
        <form method="POST" action="{{ route('user.tolak.temuan', $barang->laporan_id ?? 0) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan <span class="text-red-500">*</span></label>
                <textarea name="alasan" rows="4" 
                          class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                          placeholder="Jelaskan mengapa ini bukan barang Anda..." required></textarea>
                <p class="text-xs text-gray-400 mt-1">Alasan akan dikirim ke admin untuk ditinjau ulang.</p>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2.5 rounded-lg transition flex-1">
                    Kirim Penolakan
                </button>
                <button type="button" onclick="hideTolakTemuan()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- LIGHTBOX / SLIDER USER -->
<div id="userLightbox" class="fixed inset-0 bg-black bg-opacity-95 hidden items-center justify-center z-[9999]">
    <button onclick="closeUserLightbox()" class="absolute top-4 right-4 text-white text-4xl hover:text-gray-300 transition z-10">
        ✕
    </button>
    
    <button onclick="prevUserImage()" class="absolute left-4 text-white text-4xl hover:text-gray-300 transition z-10">
        ‹
    </button>
    
    <button onclick="nextUserImage()" class="absolute right-4 text-white text-4xl hover:text-gray-300 transition z-10">
        ›
    </button>
    
    <div id="userLightboxCounter" class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white text-sm bg-black/50 px-4 py-1 rounded-full z-10">
        1 / 10
    </div>
    
    <div id="userLightboxName" class="absolute top-4 left-4 text-white text-xs bg-black/50 px-3 py-1 rounded-full z-10 hidden">
        nama_file.jpg
    </div>
    
    <div id="userLightboxContent" class="max-w-4xl max-h-[80vh] flex items-center justify-center p-4">
        <img id="userLightboxImage" src="" class="max-w-full max-h-[80vh] object-contain hidden">
        <video id="userLightboxVideo" controls class="max-w-full max-h-[80vh] hidden" style="background: #000;">
            <source id="userLightboxVideoSource" src="" type="video/mp4">
        </video>
    </div>
</div>

<script>
    function showTolakTemuan() {
        document.getElementById('modalTolakTemuan').classList.remove('hidden');
        document.getElementById('modalTolakTemuan').classList.add('flex');
    }
    
    function hideTolakTemuan() {
        document.getElementById('modalTolakTemuan').classList.add('hidden');
        document.getElementById('modalTolakTemuan').classList.remove('flex');
    }
    
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('modalTolakTemuan');
        if (e.target === modal) {
            hideTolakTemuan();
        }
    });

    // ===================== LIGHTBOX / SLIDER USER =====================
    let userLightboxFiles = @json($lightboxFiles ?? []);
    let userLightboxCurrentIndex = 0;

    function openUserLightbox(index) {
        if (userLightboxFiles.length === 0) return;
        
        userLightboxCurrentIndex = index;
        showUserLightboxItem(index);
        document.getElementById('userLightbox').classList.remove('hidden');
        document.getElementById('userLightbox').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function showUserLightboxItem(index) {
        const item = userLightboxFiles[index];
        if (!item) return;
        
        const img = document.getElementById('userLightboxImage');
        const video = document.getElementById('userLightboxVideo');
        const videoSource = document.getElementById('userLightboxVideoSource');
        const counter = document.getElementById('userLightboxCounter');
        const nameDiv = document.getElementById('userLightboxName');
        
        counter.textContent = (index + 1) + ' / ' + userLightboxFiles.length;
        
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

    function closeUserLightbox() {
        document.getElementById('userLightbox').classList.add('hidden');
        document.getElementById('userLightbox').classList.remove('flex');
        document.body.style.overflow = 'auto';
        document.getElementById('userLightboxVideo').pause();
    }

    function prevUserImage() {
        if (userLightboxFiles.length <= 1) return;
        userLightboxCurrentIndex = (userLightboxCurrentIndex - 1 + userLightboxFiles.length) % userLightboxFiles.length;
        showUserLightboxItem(userLightboxCurrentIndex);
    }

    function nextUserImage() {
        if (userLightboxFiles.length <= 1) return;
        userLightboxCurrentIndex = (userLightboxCurrentIndex + 1) % userLightboxFiles.length;
        showUserLightboxItem(userLightboxCurrentIndex);
    }

    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('userLightbox');
        if (lightbox.classList.contains('hidden')) return;
        
        if (e.key === 'Escape') closeUserLightbox();
        if (e.key === 'ArrowLeft') prevUserImage();
        if (e.key === 'ArrowRight') nextUserImage();
    });

    let userTouchStartX = 0;
    let userTouchEndX = 0;

    document.addEventListener('touchstart', function(e) {
        const lightbox = document.getElementById('userLightbox');
        if (lightbox.classList.contains('hidden')) return;
        userTouchStartX = e.changedTouches[0].screenX;
    });

    document.addEventListener('touchend', function(e) {
        const lightbox = document.getElementById('userLightbox');
        if (lightbox.classList.contains('hidden')) return;
        userTouchEndX = e.changedTouches[0].screenX;
        handleUserSwipe();
    });

    function handleUserSwipe() {
        const threshold = 50;
        const diff = userTouchStartX - userTouchEndX;
        if (Math.abs(diff) < threshold) return;
        if (diff > 0) nextUserImage();
        else prevUserImage();
    }
</script>
@endsection