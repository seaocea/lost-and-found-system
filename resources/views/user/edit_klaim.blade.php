@extends('layouts.user')

@section('title', 'Edit Klaim')
@section('page_title', 'Edit Klaim')

@section('content')
<div class="max-w-3xl mx-auto fade-in-up">

    <!-- TOMBOL KEMBALI -->
    <div class="mb-4">
        <a href="{{ route('user.riwayat.arsip', ['tab' => 'klaim']) }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <!-- Info Barang -->
        <div class="bg-blue-50 rounded-lg p-4 mb-6">
            <div class="flex items-center gap-4">
                <div>
                    <h3 class="font-bold text-gray-800 text-sm md:text-base">{{ $klaim->nama_barang }}</h3>
                    <p class="text-sm text-gray-600">Status Klaim: 
                        @if($klaim->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Menunggu</span>
                        @elseif($klaim->status == 'disetujui')
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Disetujui</span>
                        @else
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">Ditolak</span>
                        @endif
                    </p>
                    <p class="text-xs text-gray-500">Tanggal Klaim: {{ \Carbon\Carbon::parse($klaim->created_at)->format('d M Y H:i') }}</p>
                    @if(isset($klaim->laporan_status))
                        <p class="text-xs text-gray-500">Status Laporan: 
                            @if($klaim->laporan_status == 'pending')
                                <span class="text-yellow-600">Menunggu</span>
                            @elseif($klaim->laporan_status == 'verified')
                                <span class="text-green-600">Terverifikasi</span>
                            @elseif($klaim->laporan_status == 'ditolak')
                                <span class="text-red-600">Ditolak</span>
                            @else
                                <span class="text-gray-600">Selesai</span>
                            @endif
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('user.update.klaim', $klaim->klaim_id) }}" enctype="multipart/form-data">
            @csrf

            <!-- Bukti Kepemilikan -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Kepemilikan <span class="text-red-500">*</span></label>
                <textarea name="deskripsi_bukti" rows="4" 
                          class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('deskripsi_bukti') border-red-500 @enderror text-sm" 
                          placeholder="Jelaskan bukti bahwa barang ini milik Anda (ciri-ciri khusus, stiker, warna, ukuran, dll)" required>{{ old('deskripsi_bukti', $klaim->deskripsi_bukti) }}</textarea>
                @error('deskripsi_bukti')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload File Bukti -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto / Video Bukti (Opsional)</label>
                @if($klaim->bukti)
                    <div class="mb-2 text-xs text-gray-500">
                        File saat ini: 
                        @php
                            $files = explode('|', $klaim->bukti);
                        @endphp
                        @foreach($files as $file)
                            <span class="inline-block bg-gray-100 px-2 py-1 rounded mr-1">{{ basename($file) }}</span>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="file_bukti[]" multiple accept="image/*,video/*" 
                       class="w-full border border-gray-300 rounded-lg p-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('file_bukti.*') border-red-500 @enderror">
                <p class="text-xs text-gray-400 mt-1">Upload ulang untuk mengganti file lama (maks 10MB per file)</p>
                @error('file_bukti.*')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Update Klaim
                </button>
                <a href="{{ route('user.riwayat.arsip', ['tab' => 'klaim']) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection