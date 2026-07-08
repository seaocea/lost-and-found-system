@extends('layouts.user')

@section('title', 'Detail Klaim')
@section('page_title', 'Detail Klaim')

@section('content')
<div class="max-w-5xl mx-auto fade-in-up">

    <!-- TOMBOL KEMBALI -->
    <div class="mb-4">
        @php
            $backUrl = session('user_klaim_detail_back_url', route('user.riwayat.arsip', ['tab' => 'klaim']));
        @endphp
        <a href="{{ $backUrl }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Riwayat Klaim
        </a>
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
        <div class="p-4 md:p-6">

            <!-- HEADER -->
            <div class="flex flex-wrap justify-between items-start gap-3 border-b border-gray-100 pb-4 mb-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Detail Klaim</h1>
                        <span class="text-xs text-gray-400 font-mono">#{{ $klaim->klaim_id }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-1">
                        <p class="text-xs text-gray-500">Diajukan: {{ \Carbon\Carbon::parse($klaim->created_at)->format('d/m/Y H:i') }}</p>
                        @if($klaim->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Menunggu Verifikasi</span>
                        @elseif($klaim->status == 'disetujui')
                            @if($klaim->tanggal_konfirmasi_ambil)
                                <span class="bg-gray-200 text-green-600 text-xs px-2 py-0.5 rounded-full">Selesai Diambil</span>
                            @else
                                <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full">Disetujui</span>
                            @endif
                        @else
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">Ditolak</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ===== PERBANDINGAN DUA BARANG ===== -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-6">

                <!-- KOLOM KIRI: BARANG YANG DILAPORKAN -->
                <div class="bg-blue-50 rounded-xl p-4 md:p-5 border-2 border-blue-200">
                    <div class="flex items-center gap-2 mb-4 pb-2 border-b border-blue-200">
                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-blue-800 text-sm">Barang Yang Dilaporkan</h4>
                        <span class="text-xs text-blue-500 ml-auto">{{ $klaim->tipe_laporan ?? 'Laporan' }}</span>
                    </div>
                    
                    @php
                        $laporanAsli = DB::table('laporan')
                            ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                            ->where('laporan.laporan_id', $klaim->laporan_id)
                            ->select('laporan.*', 'kategori_barang.nama_kategori', 'lokasi.nama_lokasi')
                            ->first();
                    @endphp

                    @if($laporanAsli)
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between border-b border-blue-200 pb-2">
                            <span class="text-xs text-blue-600 font-medium">Nama Barang</span>
                            <span class="font-semibold text-gray-800">{{ $laporanAsli->nama_barang }}</span>
                        </div>
                        <div class="flex justify-between border-b border-blue-200 pb-2">
                            <span class="text-xs text-blue-600 font-medium">Kategori</span>
                            <span class="font-medium text-gray-700">{{ $laporanAsli->nama_kategori ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-blue-200 pb-2">
                            <span class="text-xs text-blue-600 font-medium">Lokasi</span>
                            <span class="font-medium text-gray-700">{{ $laporanAsli->nama_lokasi ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-blue-200 pb-2">
                            <span class="text-xs text-blue-600 font-medium">Tanggal Kejadian</span>
                            <span class="font-medium text-gray-700">{{ \Carbon\Carbon::parse($laporanAsli->tanggal_kejadian)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-xs text-blue-600 font-medium">Status Laporan</span>
                            <span class="font-medium">
                                @if($laporanAsli->status == 'pending')
                                    <span class="text-yellow-600">Menunggu</span>
                                @elseif($laporanAsli->status == 'verified')
                                    <span class="text-green-600">Terverifikasi</span>
                                @elseif($laporanAsli->status == 'menunggu_pengambilan')
                                    <span class="text-blue-600">Menunggu Diambil</span>
                                @elseif($laporanAsli->status == 'closed')
                                    @php
                                        $isKadaluarsa = str_contains($laporanAsli->catatan_admin ?? '', 'otomatis diarsipkan');
                                    @endphp
                                    @if($isKadaluarsa)
                                        <span class="text-gray-500">Kadaluarsa</span>
                                    @else
                                        <span class="text-green-600">Selesai</span>
                                    @endif
                                @else
                                    <span class="text-red-600">Ditolak</span>
                                @endif
                            </span>
                        </div>
                        @if($laporanAsli->deskripsi)
                        <div class="mt-2 p-3 bg-white rounded-lg border border-blue-200">
                            <p class="text-xs text-blue-600 font-medium mb-1">Deskripsi</p>
                            <p class="text-sm text-gray-700">{{ $laporanAsli->deskripsi }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- FOTO BARANG YANG DILAPORKAN -->
                    @if($laporanAsli->foto_barang)
                    <div class="mt-4 pt-3 border-t border-blue-200">
                        <p class="text-xs text-blue-600 font-medium mb-2">Foto Barang</p>
                        <div class="grid grid-cols-2 gap-2">
                            @php $files = explode('|', $laporanAsli->foto_barang); @endphp
                            @foreach($files as $file)
                                @php 
                                    $isVideo = str_contains($file, '.mp4') || str_contains($file, '.mov') || str_contains($file, '.avi') || str_contains($file, '.webm');
                                    $fileUrl = asset('storage/'.$file);
                                @endphp
                                <div class="rounded-lg overflow-hidden border border-blue-200 bg-white shadow-sm cursor-pointer hover:opacity-90 transition" style="aspect-ratio: 4/3;" onclick="window.open('{{ $fileUrl }}')">
                                    @if($isVideo)
                                        <video controls class="w-full h-full object-cover">
                                            <source src="{{ $fileUrl }}" type="video/mp4">
                                        </video>
                                    @else
                                        <img src="{{ $fileUrl }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="mt-4 pt-3 border-t border-blue-200">
                        <div class="w-full h-20 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-xs text-blue-400">Tidak ada foto</span>
                        </div>
                    </div>
                    @endif
                    @else
                    <div class="text-center py-6 text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p class="text-sm">Data laporan tidak tersedia</p>
                    </div>
                    @endif
                </div>

                <!-- KOLOM KANAN: BUKTI KLAIM -->
                <div class="bg-green-50 rounded-xl p-4 md:p-5 border-2 border-green-200">
                    <div class="flex items-center gap-2 mb-4 pb-2 border-b border-green-200">
                        <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-green-800 text-sm">Bukti Klaim</h4>
                        <span class="text-xs text-green-500 ml-auto">Diajukan oleh</span>
                    </div>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between border-b border-green-200 pb-2">
                            <span class="text-xs text-green-600 font-medium">Pengklaim</span>
                            <span class="font-semibold text-gray-800">{{ $klaim->nama_pengklaim ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-green-200 pb-2">
                            <span class="text-xs text-green-600 font-medium">Nomor HP</span>
                            <span class="font-medium text-gray-700">{{ $klaim->nomor_hp ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-green-200 pb-2">
                            <span class="text-xs text-green-600 font-medium">Status Klaim</span>
                            <span class="font-medium">
                                @if($klaim->status == 'pending')
                                    <span class="text-yellow-600">Menunggu Verifikasi</span>
                                @elseif($klaim->status == 'disetujui')
                                    @if($klaim->tanggal_konfirmasi_ambil)
                                        <span class="text-green-600">Selesai Diambil</span>
                                    @else
                                        <span class="text-blue-600">Disetujui</span>
                                    @endif
                                @else
                                    <span class="text-red-600">Ditolak</span>
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-xs text-green-600 font-medium">Deskripsi Bukti</span>
                        </div>
                        <div class="p-3 bg-white rounded-lg border border-green-200">
                            <p class="text-sm text-gray-700">{{ $klaim->deskripsi_bukti ?? 'Tidak ada deskripsi' }}</p>
                        </div>
                    </div>

                    <!-- FOTO BUKTI -->
                    @if($klaim->bukti)
                    <div class="mt-4 pt-3 border-t border-green-200">
                        <p class="text-xs text-green-600 font-medium mb-2">Foto Bukti</p>
                        <div class="grid grid-cols-2 gap-2">
                            @php $buktiFiles = explode('|', $klaim->bukti); @endphp
                            @foreach($buktiFiles as $file)
                                @php 
                                    $isVideo = str_contains($file, '.mp4') || str_contains($file, '.mov') || str_contains($file, '.avi') || str_contains($file, '.webm');
                                    $fileUrl = asset('storage/'.$file);
                                @endphp
                                <div class="rounded-lg overflow-hidden border border-green-200 bg-white shadow-sm cursor-pointer hover:opacity-90 transition" style="aspect-ratio: 4/3;" onclick="window.open('{{ $fileUrl }}')">
                                    @if($isVideo)
                                        <video controls class="w-full h-full object-cover">
                                            <source src="{{ $fileUrl }}" type="video/mp4">
                                        </video>
                                    @else
                                        <img src="{{ $fileUrl }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="mt-4 pt-3 border-t border-green-200">
                        <div class="w-full h-20 bg-green-100 rounded-lg flex items-center justify-center">
                            <span class="text-xs text-green-400">Tidak ada foto bukti</span>
                        </div>
                    </div>
                    @endif

                    <!-- CATATAN ADMIN -->
                    @if($klaim->catatan_admin)
                    <div class="mt-4 pt-3 border-t border-green-200">
                        <p class="text-xs text-green-600 font-medium mb-1">Catatan Admin</p>
                        <div class="p-3 bg-white rounded-lg border border-green-200">
                            <p class="text-sm text-gray-700">{{ $klaim->catatan_admin }}</p>
                            <p class="text-xs text-gray-400 mt-1">Diperbarui: {{ \Carbon\Carbon::parse($klaim->updated_at)->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- ===== RIWAYAT STATUS ===== -->
            <div class="mt-6 pt-4 border-t border-gray-200">
                <h3 class="font-semibold text-gray-800 text-sm mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Riwayat Status
                </h3>
                <div class="space-y-3">
                    @php
                        $statuses = [
                            ['status' => 'pending', 'label' => 'Menunggu Verifikasi', 'color' => 'yellow', 'time' => $klaim->created_at],
                        ];
                        
                        if ($klaim->status == 'disetujui') {
                            $statuses[] = ['status' => 'disetujui', 'label' => 'Disetujui', 'color' => 'green', 'time' => $klaim->updated_at];
                            if ($klaim->tanggal_konfirmasi_ambil) {
                                $statuses[] = ['status' => 'selesai', 'label' => 'Selesai Diambil', 'color' => 'gray', 'time' => $klaim->tanggal_konfirmasi_ambil];
                            } else {
                                $statuses[] = ['status' => 'menunggu', 'label' => 'Menunggu Diambil', 'color' => 'blue', 'time' => $klaim->updated_at];
                            }
                        } elseif ($klaim->status == 'ditolak') {
                            $statuses[] = ['status' => 'ditolak', 'label' => 'Ditolak', 'color' => 'red', 'time' => $klaim->updated_at];
                        }
                    @endphp

                    @foreach($statuses as $idx => $stat)
                        <div class="flex items-start gap-3 {{ $idx > 0 ? 'border-t border-gray-200 pt-3' : '' }}">
                            <div class="flex-shrink-0 mt-0.5">
                                @if($stat['color'] == 'yellow')
                                    <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                                @elseif($stat['color'] == 'green')
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                @elseif($stat['color'] == 'blue')
                                    <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                @elseif($stat['color'] == 'red')
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                @else
                                    <div class="w-3 h-3 bg-gray-400 rounded-full"></div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap justify-between items-center">
                                    <span class="font-medium text-gray-800 text-sm">{{ $stat['label'] }}</span>
                                    <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($stat['time'])->format('d M Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- TOMBOL AKSI -->
            <div class="mt-6 pt-4 border-t border-gray-200 flex flex-wrap gap-3">
                <a href="{{ session('user_klaim_detail_back_url', route('user.riwayat.arsip', ['tab' => 'klaim'])) }}" 
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Kembali
                </a>

                <!-- LIHAT DETAIL LAPORAN -->
                @if($laporan)
                    <a href="{{ route('user.detail', $klaim->laporan_id) }}" 
                       class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg text-sm transition">
                        Lihat Detail Laporan
                    </a>
                @else
                    <span class="bg-gray-300 text-gray-500 px-6 py-2 rounded-lg text-sm cursor-not-allowed">
                        Barang Tidak Tersedia
                    </span>
                @endif

                <!-- EDIT KLAIM - HANYA PENDING -->
                @if($klaim->status == 'pending')
                    <a href="{{ route('user.edit.klaim', $klaim->klaim_id) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg text-sm transition">
                        Edit Klaim
                    </a>
                    <a href="{{ route('user.batal.klaim', $klaim->klaim_id) }}" 
                       onclick="return confirm('Yakin ingin membatalkan klaim ini?')"
                       class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg text-sm transition">
                        Batalkan Klaim
                    </a>
                @endif

                <!-- ❌ TOMBOL HAPUS KLAIM DIHAPUS -->
            </div>

        </div>
    </div>

</div>
@endsection