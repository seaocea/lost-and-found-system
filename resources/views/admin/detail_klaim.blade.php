@extends('layouts.admin')

@section('title', 'Detail Klaim - Admin')
@section('page_title', 'Detail Klaim')

@section('content')
@php
    // HITUNG SISA WAKTU PENGAMBILAN
    $sisaHari = null;
    $batasWaktu = null;
    $sisaText = null;
    $sisaClass = null;
    $warnaBorder = null;
    $bgClass = null;
    $tanggalBatasAkhir = null;
    $batasWaktuFormatted = null;
    $batasWaktuFull = null;
    
    if ($klaim->status == 'disetujui' && !$klaim->tanggal_konfirmasi_ambil && isset($klaim->updated_at)) {
        $updatedAt = \Carbon\Carbon::parse($klaim->updated_at);
        $batasWaktu = $updatedAt->copy()->addDays(2);
        $sisaHari = ceil(now()->diffInDays($batasWaktu, false));
        if ($sisaHari < 0) {
            $sisaHari = 0;
        }
        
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
    }
@endphp

<div class="fade-in-up">

    {{-- ===== TOMBOL KEMBALI ===== --}}
    @php
        $backUrl = session('admin_klaim_detail_back_url', route('admin.klaim.barang'));
        if (str_contains($backUrl, '/admin/klaim/detail/' . $klaim->klaim_id)) {
            $backUrl = route('admin.klaim.barang');
        }
    @endphp

    <div class="mb-4">
        <a href="{{ $backUrl }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Klaim
        </a>
    </div>

    {{-- ===== ALERT ===== --}}
    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4 text-sm flex items-center justify-between">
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
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 text-sm flex items-center justify-between">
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

    {{-- ===== KARTU DETAIL KLAIM ===== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6">

            {{-- HEADER --}}
            <div class="flex flex-wrap justify-between items-start gap-3 border-b border-gray-100 pb-4 mb-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Detail Klaim #{{ $klaim->klaim_id }}</h1>
                        <span class="text-xs text-gray-400 font-mono">{{ $klaim->no_laporan ?? '#' . $klaim->laporan_id }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-1">
                        @if($klaim->status == 'pending')
                            <span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full">Menunggu Verifikasi</span>
                        @elseif($klaim->status == 'disetujui')
                            @if($klaim->tanggal_konfirmasi_ambil)
                                <span class="text-xs bg-gray-200 text-green-600 px-2 py-1 rounded-full">Selesai Diambil</span>
                            @else
                                <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full">Disetujui</span>
                            @endif
                        @else
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">Ditolak</span>
                        @endif
                    </div>
                </div>
                <div class="text-xs text-gray-400 text-right">
                    <p>Diajukan: {{ \Carbon\Carbon::parse($klaim->created_at)->format('d M Y H:i') }}</p>
                    <p>Diperbarui: {{ \Carbon\Carbon::parse($klaim->updated_at)->format('d M Y H:i') }}</p>
                </div>
            </div>

            {{-- ===== BATAS WAKTU PENGAMBILAN ===== --}}
            @if($klaim->status == 'disetujui' && !$klaim->tanggal_konfirmasi_ambil && isset($sisaHari))
                <div class="{{ $bgClass }} border-l-4 {{ $warnaBorder }} p-3 rounded-r-lg mb-4">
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

            {{-- ===== PERBANDINGAN BARANG ===== --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                {{-- KOLOM KIRI: BARANG DARI LAPORAN --}}
                <div class="bg-blue-50 rounded-lg p-5 border border-blue-200">
                    <h4 class="font-semibold text-blue-800 text-sm mb-4 flex items-center gap-2 border-b border-blue-200 pb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Barang Yang Dilaporkan
                        <span class="text-xs text-blue-500 font-normal ml-auto">{{ $klaim->tipe_laporan ?? '-' }}</span>
                    </h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between border-b border-blue-200 pb-2">
                            <span class="text-xs text-blue-600">Nama Barang</span>
                            <span class="font-medium text-gray-800">{{ $klaim->nama_barang ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-blue-200 pb-2">
                            <span class="text-xs text-blue-600">Kategori</span>
                            <span class="font-medium text-gray-800">{{ $klaim->nama_kategori ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-blue-200 pb-2">
                            <span class="text-xs text-blue-600">Lokasi</span>
                            <span class="font-medium text-gray-800">{{ $klaim->nama_lokasi ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-blue-200 pb-2">
                            <span class="text-xs text-blue-600">Tanggal Kejadian</span>
                            <span class="font-medium text-gray-800">{{ $klaim->tanggal_kejadian ? \Carbon\Carbon::parse($klaim->tanggal_kejadian)->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-xs text-blue-600">Deskripsi</span>
                            <span class="font-medium text-gray-800 text-right max-w-[60%] text-sm leading-relaxed">{{ $klaim->deskripsi_barang ?? '-' }}</span>
                        </div>
                    </div>

                    {{-- FOTO BARANG --}}
                    @if($klaim->foto_laporan)
                        <div class="mt-4 pt-3 border-t border-blue-200">
                            <p class="text-xs text-blue-600 mb-2 font-medium">Foto Barang</p>
                            <div class="grid grid-cols-2 gap-2">
                                @php $files = explode('|', $klaim->foto_laporan); @endphp
                                @foreach($files as $file)
                                    @php 
                                        $isVideo = str_contains($file, '.mp4') || str_contains($file, '.mov') || str_contains($file, '.avi') || str_contains($file, '.webm');
                                        $fileUrl = Storage::url($file);
                                    @endphp
                                    <div class="rounded-lg overflow-hidden border border-blue-200 bg-white shadow-sm cursor-pointer hover:opacity-90 transition" style="aspect-ratio: 4/3;" onclick="window.open('{{ $fileUrl }}')">
                                        @if($isVideo)
                                            <video controls class="w-full h-full object-cover">
                                                <source src="{{ $fileUrl }}" type="video/mp4">
                                            </video>
                                        @else
                                            <img src="{{ $fileUrl }}" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/400x300/1a1a1a/666?text=No+Image'">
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
                </div>

                {{-- KOLOM KANAN: BUKTI KLAIM --}}
                <div class="bg-green-50 rounded-lg p-5 border border-green-200">
                    <h4 class="font-semibold text-green-800 text-sm mb-4 flex items-center gap-2 border-b border-green-200 pb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Bukti Klaim
                    </h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between border-b border-green-200 pb-2">
                            <span class="text-xs text-green-600">Pengklaim</span>
                            <span class="font-medium text-gray-800">{{ $klaim->nama_pengklaim ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-green-200 pb-2">
                            <span class="text-xs text-green-600">Nomor HP</span>
                            <span class="font-medium text-gray-800">{{ $klaim->nomor_hp ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-green-200 pb-2">
                            <span class="text-xs text-green-600">Status Klaim</span>
                            <span class="font-medium">
                                @if($klaim->status == 'pending')
                                    <span class="text-yellow-600">Menunggu</span>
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
                            <span class="text-xs text-green-600">Deskripsi Bukti</span>
                            <span class="font-medium text-gray-800 text-right max-w-[60%] text-sm leading-relaxed">{{ $klaim->deskripsi_bukti ?? '-' }}</span>
                        </div>
                    </div>

                    {{-- FOTO BUKTI --}}
                    @if($klaim->bukti)
                        <div class="mt-4 pt-3 border-t border-green-200">
                            <p class="text-xs text-green-600 mb-2 font-medium">Foto Bukti</p>
                            <div class="grid grid-cols-2 gap-2">
                                @php $buktiFiles = explode('|', $klaim->bukti); @endphp
                                @foreach($buktiFiles as $file)
                                    @php 
                                        $isVideo = str_contains($file, '.mp4') || str_contains($file, '.mov') || str_contains($file, '.avi') || str_contains($file, '.webm');
                                        $fileUrl = Storage::url($file);
                                    @endphp
                                    <div class="rounded-lg overflow-hidden border border-green-200 bg-white shadow-sm cursor-pointer hover:opacity-90 transition" style="aspect-ratio: 4/3;" onclick="window.open('{{ $fileUrl }}')">
                                        @if($isVideo)
                                            <video controls class="w-full h-full object-cover">
                                                <source src="{{ $fileUrl }}" type="video/mp4">
                                            </video>
                                        @else
                                            <img src="{{ $fileUrl }}" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/400x300/1a1a1a/666?text=No+Image'">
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

                    {{-- CATATAN ADMIN KLAIM --}}
                    @if($klaim->catatan_admin)
                        <div class="mt-4 pt-3 border-t border-green-200">
                            <p class="text-xs text-green-600 font-medium">Catatan Admin</p>
                            <div class="mt-1 p-3 bg-white rounded-lg border border-green-200">
                                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $klaim->catatan_admin }}</p>
                                <p class="text-xs text-gray-400 mt-1">Diperbarui: {{ \Carbon\Carbon::parse($klaim->updated_at)->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ===== FORM CATATAN KLAIM ===== --}}
            <div class="mt-4 pt-4 border-t border-gray-200">
                <h3 class="font-semibold text-gray-800 text-sm mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Tambah Catatan Klaim
                </h3>
                <p class="text-xs text-gray-500 mb-2">Catatan admin wajib diisi sebelum menyetujui klaim</p>
                <div class="flex flex-wrap gap-2 mb-2">
                    <button type="button" onclick="setCatatanKlaim('Klaim disetujui. Silakan ambil barang di Pos Satpam. Bawa KTM atau KTP sebagai identitas. Batas waktu pengambilan 2 hari.')" 
                            class="bg-green-100 text-green-700 text-xs px-3 py-1.5 rounded-lg hover:bg-green-200 transition">
                        Setujui Klaim
                    </button>
                    <button type="button" onclick="setCatatanKlaim('Silakan ambil barang di Pos Satpam. Bawa KTM atau KTP sebagai identitas. Batas waktu pengambilan 2 hari.')" 
                            class="bg-blue-100 text-blue-700 text-xs px-3 py-1.5 rounded-lg hover:bg-blue-200 transition">
                        Siap Diambil
                    </button>
                    <button type="button" onclick="setCatatanKlaim('Barang sudah diambil oleh pemilik. Terima kasih atas laporan Anda.')" 
                            class="bg-gray-100 text-gray-700 text-xs px-3 py-1.5 rounded-lg hover:bg-gray-200 transition">
                        Sudah Diambil
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.klaim.catatan', $klaim->klaim_id) }}" class="mt-2">
                    @csrf
                    <textarea name="catatan_admin" id="catatan_klaim_text" rows="3" 
                              class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 text-sm" 
                              placeholder="Tulis catatan untuk pengklaim..." required></textarea>
                    <button type="submit" class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
                        Simpan Catatan
                    </button>
                </form>
            </div>

            {{-- ===== TOMBOL AKSI ===== --}}
            <div class="mt-6 pt-4 border-t border-gray-200 flex flex-wrap gap-3">
                {{-- KEMBALI --}}
                <a href="{{ $backUrl }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                    Kembali
                </a>

                {{-- LIHAT LAPORAN --}}
                <a href="{{ route('admin.detail', $klaim->laporan_id) }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm transition">
                    Lihat Laporan
                </a>

                {{-- ✅ SETUJUI KLAIM - HANYA UNTUK PENDING --}}
                @if($klaim->status == 'pending')
                    <form method="POST" action="{{ route('admin.verifikasi.klaim', $klaim->klaim_id) }}" class="inline"
                          onsubmit="return confirm('Setujui klaim ini? Barang akan menunggu pengambilan.')">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition">
                            Setujui Klaim
                        </button>
                    </form>
                @endif

                {{-- ✅ KONFIRMASI DIAMBIL - HANYA UNTUK DISETUJUI & BELUM DIAMBIL --}}
                @if($klaim->status == 'disetujui' && !$klaim->tanggal_konfirmasi_ambil)
                    <form method="POST" action="{{ route('admin.klaim.konfirmasi.ambil', $klaim->klaim_id) }}" class="inline" 
                          onsubmit="return confirm('Konfirmasi bahwa barang sudah diambil oleh pemilik?')">
                        @csrf
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
                            Konfirmasi Diambil
                        </button>
                    </form>
                @endif

                {{-- HAPUS KLAIM --}}
                @if($klaim->status != 'disetujui' || $klaim->tanggal_konfirmasi_ambil)
                    <a href="{{ route('admin.hapus.klaim', $klaim->klaim_id) }}" 
                       onclick="return confirm('Yakin ingin menghapus klaim ini?')" 
                       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition">
                        Hapus Klaim
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>

<script>
    // ===== SET CATATAN KLAIM =====
    function setCatatanKlaim(pesan) {
        document.getElementById('catatan_klaim_text').value = pesan;
    }
</script>

<style>
    .fade-in-up {
        animation: fadeInUp 0.5s ease forwards;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection