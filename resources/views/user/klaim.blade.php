@extends('layouts.user')

@section('title', 'Form Klaim - Lost & Found Polbeng')
@section('page_title', 'Form Klaim Barang')

@section('content')
<div class="max-w-4xl mx-auto fade-in-up">

    <div class="mb-4">
        <a href="{{ route('user.galeri') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Galeri
        </a>
    </div>

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 text-sm">
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-2">Form Klaim Barang</h1>
        <p class="text-gray-500 text-sm mb-6">Isi form berikut untuk mengajukan klaim barang yang ditemukan</p>

        <div class="bg-blue-50 rounded-lg p-4 mb-6 border border-blue-200">
            <div class="flex items-center gap-4">
                
                @if($barang->foto_barang)
                    @php
                        $files = array_values(array_filter(explode('|', $barang->foto_barang)));
                        $firstFile = $files[0] ?? null;
                        $extension = $firstFile ? strtolower(pathinfo($firstFile, PATHINFO_EXTENSION)) : '';
                    @endphp

                    <!-- UKURAN DIPERBESAR: w-32 h-32 -->
                    <div class="w-32 h-32 rounded-lg overflow-hidden flex-shrink-0 border border-blue-200 bg-gray-100">
                        @if($firstFile)
                            @if(in_array($extension, ['mp4','mov','avi','webm']))
                                <video
                                    class="w-full h-full object-cover"
                                    controls
                                    muted
                                    preload="metadata">
                                    <source src="{{ Storage::url($firstFile) }}" type="video/{{ $extension }}">
                                    Browser Anda tidak mendukung video.
                                </video>
                            @else
                                <img
                                    src="{{ Storage::url($firstFile) }}"
                                    alt="{{ $barang->nama_barang }}"
                                    class="w-full h-full object-cover"
                                    onerror="this.src='https://placehold.co/128x128/1a1a1a/666?text=No+Image'">
                            @endif
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400 text-xs">
                                Tidak ada file
                            </div>
                        @endif
                    </div>
                @else
                    <!-- UKURAN DIPERBESAR: w-32 h-32 -->
                    <div class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2z"/>
                        </svg>
                    </div>
                @endif

                <div>
                    <h3 class="font-bold text-gray-800 text-lg">{{ $barang->nama_barang }}</h3>
                    <p class="text-sm text-gray-600">Lokasi: {{ DB::table('lokasi')->where('lokasi_id', $barang->lokasi_id)->value('nama_lokasi') ?? '-' }}</p>
                    <p class="text-xs text-gray-500">Tanggal: {{ \Carbon\Carbon::parse($barang->tanggal_kejadian)->format('d M Y') }}</p>
                    <p class="text-xs text-gray-500">No. Laporan: {{ $barang->no_laporan ?? '#' . $barang->laporan_id }}</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('klaim.proses') }}" enctype="multipart/form-data" id="formKlaim">
            @csrf
            <input type="hidden" name="laporan_id" value="{{ $barang->laporan_id }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Anda</label>
                        <input type="text" value="{{ $user->nama }}" class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-50 text-sm" readonly>
                    </div>
                </div>
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP / WhatsApp</label>
                        <input type="text" value="{{ $user->nomor_hp }}" class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-50 text-sm" readonly>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Bukti Kepemilikan <span class="text-red-500">*</span>
                </label>
                <textarea name="deskripsi_bukti" rows="4" 
                          class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('deskripsi_bukti') border-red-500 @enderror text-sm" 
                          placeholder="Jelaskan bukti bahwa barang ini milik Anda (ciri-ciri khusus, stiker, warna, ukuran, dll)" required>{{ old('deskripsi_bukti') }}</textarea>
                @error('deskripsi_bukti')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto / Video Bukti <span class="text-xs text-gray-400">(Opsional)</span></label>
                <input type="file" name="file_bukti[]" multiple accept="image/*,video/*" 
                       class="w-full border border-gray-300 rounded-lg p-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('file_bukti.*') border-red-500 @enderror">
                <div class="mt-2 text-xs text-gray-500 space-y-1">
                    <p>Format: JPG, PNG, GIF, MP4, MOV, AVI, WEBM</p>
                    <p>Ukuran maksimal: <strong>10MB per file</strong></p>
                    <p>Durasi video: Maksimal <strong>1 menit (60 detik)</strong></p>
                    <p class="text-blue-600">Bisa pilih lebih dari satu file (gambar dan video bisa dicampur)</p>
                </div>
                @error('file_bukti.*')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg mb-6">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5">
                        <input type="checkbox" name="pernyataan" id="pernyataan" value="1" required
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="pernyataan" class="text-sm text-gray-700 font-medium cursor-pointer">
                            Saya menyatakan bahwa data yang saya isi adalah benar dan barang yang diklaim adalah milik saya.
                        </label>
                        <p class="text-xs text-gray-500 mt-1">Dengan menyetujui pernyataan ini, saya bertanggung jawab penuh atas kebenaran data yang saya ajukan.</p>
                        @error('pernyataan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" id="submitBtn" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Ajukan Klaim
                </button>
                <a href="{{ route('user.galeri') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-semibold text-blue-700 text-sm">Informasi Penting</p>
                <ul class="text-sm text-blue-600 space-y-1 mt-1 list-disc list-inside">
                    <li>Klaim akan diverifikasi oleh admin maksimal 1x24 jam</li>
                    <li>Pastikan bukti kepemilikan yang Anda berikan jelas dan valid</li>
                    <li>Jika klaim disetujui, Anda akan mendapat notifikasi dan bisa mengambil barang di Pos Satpam</li>
                    <li>Bawa KTM atau KTP sebagai identitas saat mengambil barang</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('formKlaim').addEventListener('submit', function(e) {
            var pernyataan = document.getElementById('pernyataan');
            if (!pernyataan.checked) {
                e.preventDefault();
                alert('Anda harus menyetujui pernyataan terlebih dahulu dengan mencentang kotak yang tersedia.');
                pernyataan.focus();
                return false;
            }

            var fileInput = document.querySelector('input[name="file_bukti[]"]');
            var files = fileInput.files;
            var MAX_DURATION = 60;
            var videoErrors = [];
            var processed = 0;
            var totalVideoFiles = 0;

            if (files.length === 0) {
                return true;
            }

            e.preventDefault();

            for (var i = 0; i < files.length; i++) {
                if (files[i].type.startsWith('video/')) {
                    totalVideoFiles++;
                }
            }

            if (totalVideoFiles === 0) {
                document.getElementById('submitBtn').disabled = true;
                document.getElementById('submitBtn').innerHTML = 'MEMPROSES...';
                document.getElementById('formKlaim').submit();
                return true;
            }

            for (var i = 0; i < files.length; i++) {
                if (files[i].type.startsWith('video/')) {
                    var video = document.createElement('video');
                    video.preload = 'metadata';
                    
                    video.onloadedmetadata = function() {
                        var duration = video.duration;
                        URL.revokeObjectURL(video.src);
                        processed++;
                        
                        if (duration > MAX_DURATION) {
                            videoErrors.push('Video "' + video.name + '" durasi ' + Math.round(duration) + ' detik (max 60 detik). Silakan potong video.');
                        }
                        
                        if (processed === totalVideoFiles) {
                            if (videoErrors.length > 0) {
                                alert(videoErrors.join('\n'));
                                return false;
                            }
                            document.getElementById('submitBtn').disabled = true;
                            document.getElementById('submitBtn').innerHTML = 'MEMPROSES...';
                            document.getElementById('formKlaim').submit();
                        }
                    };
                    
                    video.onerror = function() {
                        processed++;
                        if (processed === totalVideoFiles) {
                            if (videoErrors.length > 0) {
                                alert(videoErrors.join('\n'));
                                return false;
                            }
                            document.getElementById('submitBtn').disabled = true;
                            document.getElementById('submitBtn').innerHTML = 'MEMPROSES...';
                            document.getElementById('formKlaim').submit();
                        }
                    };
                    
                    video.name = files[i].name;
                    video.src = URL.createObjectURL(files[i]);
                }
            }
            
            return false;
        });
    });
</script>
@endsection