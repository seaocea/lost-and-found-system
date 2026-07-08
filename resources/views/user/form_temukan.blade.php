@extends('layouts.user')

@section('title', 'Laporkan Temuan - Lost & Found')
@section('page_title', 'Laporkan Temuan')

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

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4 text-sm">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 text-sm">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-r-lg">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-semibold text-yellow-700 text-sm">Anda melaporkan barang yang mirip dengan:</p>
                    <div class="mt-2 flex items-center gap-4">
                        @if($barangHilang->foto_barang)
                            <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
                                <img src="{{ asset('storage/'.explode('|', $barangHilang->foto_barang)[0]) }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-800">{{ $barangHilang->nama_barang }}</p>
                            <p class="text-xs text-gray-500">{{ $barangHilang->no_laporan ?? '#' . $barangHilang->laporan_id }}</p>
                            <p class="text-xs text-gray-500">Lokasi: {{ $barangHilang->nama_lokasi ?? '-' }}</p>
                            <p class="text-xs text-gray-500">Tanggal: {{ \Carbon\Carbon::parse($barangHilang->tanggal_kejadian)->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-sm text-gray-600 mb-6">Silakan isi data barang yang Anda temukan di bawah ini:</p>

        <form method="POST" action="{{ route('user.temukan.proses') }}" enctype="multipart/form-data" id="formTemukan">
            @csrf
            <input type="hidden" name="laporan_hilang_id" value="{{ $barangHilang->laporan_id }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $barangHilang->nama_barang) }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_barang') border-red-500 @enderror text-sm" 
                               required minlength="3" maxlength="100">
                        @error('nama_barang')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-1">Minimal 3 karakter</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori_id" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('kategori_id') border-red-500 @enderror text-sm" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->kategori_id }}" {{ old('kategori_id', $barangHilang->kategori_id) == $kat->kategori_id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Ditemukan <span class="text-red-500">*</span></label>
                        <select name="lokasi_id" id="lokasi_select" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('lokasi_id') border-red-500 @enderror text-sm" required>
                            <option value="">Pilih Lokasi</option>
                            @foreach($lokasi as $loc)
                                <option value="{{ $loc->lokasi_id }}" {{ old('lokasi_id', $barangHilang->lokasi_id) == $loc->lokasi_id ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
                            @endforeach
                        </select>
                        @error('lokasi_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="lokasi_lainnya_div" style="display: none;" class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Lainnya</label>
                        <input type="text" name="lokasi_lainnya" id="lokasi_lainnya" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 text-sm" 
                               placeholder="Contoh: Gedung X - Lantai 3"
                               minlength="3" maxlength="100">
                        <p class="text-xs text-gray-400 mt-1">Minimal 3 karakter jika memilih Lainnya</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Ditemukan <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', date('Y-m-d')) }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('tanggal_kejadian') border-red-500 @enderror text-sm" required>
                        @error('tanggal_kejadian')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Barang yang Ditemukan <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi" rows="6" 
                                  class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('deskripsi') border-red-500 @enderror text-sm" 
                                  placeholder="Jelaskan kondisi barang yang Anda temukan (warna, ukuran, kondisi, ciri khusus, dll)" 
                                  required minlength="10" maxlength="5000">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-1">Minimal 10 karakter</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto / Video Barang yang Ditemukan <span class="text-xs text-gray-400">(Opsional)</span></label>
                        <input type="file" name="file_barang[]" multiple accept="image/*,video/*" 
                               class="w-full border border-gray-300 rounded-lg p-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('file_barang.*') border-red-500 @enderror">
                        <div class="mt-2 text-xs text-gray-500 space-y-1">
                            <p>📸 Format: JPG, PNG, GIF, MP4, MOV, AVI, WEBM</p>
                            <p>📦 Ukuran maksimal: <strong>10MB per file</strong></p>
                            <p>⏱️ Durasi video: Maksimal <strong>1 menit (60 detik)</strong></p>
                            <p class="text-blue-600">💡 Bisa pilih lebih dari satu file (gambar dan video bisa dicampur)</p>
                        </div>
                        @error('file_barang.*')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PERNYATAAN -->
                    <div class="mb-4 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5">
                                <input type="checkbox" name="pernyataan" id="pernyataan" value="1" required
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="pernyataan" class="text-sm text-gray-700 font-medium cursor-pointer">
                                    Saya menyatakan bahwa barang yang saya temukan ini adalah benar dan saya akan menyerahkannya ke Pos Satpam.
                                </label>
                                <p class="text-xs text-gray-500 mt-1">
                                    Dengan menyetujui pernyataan ini, saya bertanggung jawab penuh atas kebenaran data yang saya laporkan.
                                </p>
                                @error('pernyataan')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t flex flex-wrap gap-3">
                <button type="submit" id="submitBtn" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg transition duration-200 flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Kirim Laporan Temuan
                </button>
                <a href="{{ route('user.galeri') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var lokasiSelect = document.getElementById('lokasi_select');
        var lainnyaDiv = document.getElementById('lokasi_lainnya_div');
        var lokasiLainnya = document.getElementById('lokasi_lainnya');

        if (lokasiSelect) {
            lokasiSelect.addEventListener('change', function() {
                var selectedOption = this.options[this.selectedIndex];
                
                if (selectedOption && selectedOption.text === 'Lainnya') {
                    lainnyaDiv.style.display = 'block';
                    lokasiLainnya.required = true;
                    lokasiLainnya.setAttribute('minlength', '3');
                } else {
                    lainnyaDiv.style.display = 'none';
                    lokasiLainnya.value = '';
                    lokasiLainnya.required = false;
                    lokasiLainnya.removeAttribute('minlength');
                }
            });

            var selectedOption = lokasiSelect.options[lokasiSelect.selectedIndex];
            if (selectedOption && selectedOption.text === 'Lainnya') {
                lainnyaDiv.style.display = 'block';
                lokasiLainnya.required = true;
                lokasiLainnya.setAttribute('minlength', '3');
            }
        }

        document.getElementById('formTemukan').addEventListener('submit', function(e) {
            var pernyataan = document.getElementById('pernyataan');
            if (!pernyataan.checked) {
                e.preventDefault();
                alert('Anda harus menyetujui pernyataan terlebih dahulu dengan mencentang kotak yang tersedia.');
                pernyataan.focus();
                return false;
            }

            // ✅ CEK DURASI VIDEO
            var fileInput = document.querySelector('input[name="file_barang[]"]');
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
                document.getElementById('submitBtn').innerHTML = '<svg class="animate-spin h-5 w-5 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> MEMPROSES...';
                document.getElementById('formTemukan').submit();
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
                            document.getElementById('submitBtn').innerHTML = '<svg class="animate-spin h-5 w-5 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> MEMPROSES...';
                            document.getElementById('formTemukan').submit();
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
                            document.getElementById('submitBtn').innerHTML = '<svg class="animate-spin h-5 w-5 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> MEMPROSES...';
                            document.getElementById('formTemukan').submit();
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