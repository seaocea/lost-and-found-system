@extends('layouts.user')

@section('title', 'Edit Laporan')
@section('page_title', 'Edit Laporan')

@section('content')
<div class="max-w-4xl mx-auto fade-in-up">

    <!-- TOMBOL KEMBALI -->
    <div class="mb-4">
        <a href="{{ route('user.riwayat.arsip', ['tab' => 'laporan']) }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Riwayat Laporan
        </a>
    </div>

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 text-sm">
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="mb-4">
            <h2 class="text-xl font-bold text-gray-800">Edit Laporan</h2>
            <p class="text-sm text-gray-500">Perbaiki data laporan Anda</p>
            <div class="mt-2">
                <span class="text-xs text-gray-400">Status: </span>
                @if($laporan->status == 'pending')
                    <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Menunggu Verifikasi</span>
                @else
                    <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">Ditolak</span>
                @endif
            </div>
        </div>

        <!-- Alert Informasi -->
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-lg">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-semibold text-yellow-700">Informasi</p>
                    <p class="text-sm text-yellow-600">
                        Setelah mengedit laporan, status akan kembali menjadi <strong>"Menunggu Verifikasi"</strong> 
                        dan admin akan memverifikasi ulang. File foto/video lama akan diganti dengan yang baru jika Anda upload ulang.
                    </p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('user.update.laporan', $laporan->laporan_id) }}" enctype="multipart/form-data" id="editForm">
            @csrf
            @method('POST')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Kolom Kiri -->
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Laporan <span class="text-red-500">*</span></label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="tipe_laporan" value="hilang" {{ old('tipe_laporan', $laporan->tipe_laporan) == 'hilang' ? 'checked' : '' }} class="w-4 h-4 text-red-600" required>
                                <span class="{{ old('tipe_laporan', $laporan->tipe_laporan) == 'hilang' ? 'text-red-600 font-medium' : 'text-gray-700' }}">Barang Hilang</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="tipe_laporan" value="ditemukan" {{ old('tipe_laporan', $laporan->tipe_laporan) == 'ditemukan' ? 'checked' : '' }} class="w-4 h-4 text-green-600" required>
                                <span class="{{ old('tipe_laporan', $laporan->tipe_laporan) == 'ditemukan' ? 'text-green-600 font-medium' : 'text-gray-700' }}">Barang Ditemukan</span>
                            </label>
                        </div>
                        @error('tipe_laporan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jika Ditemukan -->
                    <div id="infoDitemukan" class="bg-green-50 border-l-4 border-green-500 p-3 mb-4 rounded-lg {{ old('tipe_laporan', $laporan->tipe_laporan) == 'ditemukan' ? '' : 'hidden' }}">
                        <p class="text-sm text-green-700">
                            Setelah mengedit laporan ini, serahkan barang ke Pos Satpam agar pemilik bisa mengambilnya.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $laporan->nama_barang) }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_barang') border-red-500 @enderror text-sm" 
                               placeholder="Contoh: Dompet Hitam, Kunci Motor, HP Samsung" required>
                        @error('nama_barang')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori_id" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('kategori_id') border-red-500 @enderror text-sm" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->kategori_id }}" {{ old('kategori_id', $laporan->kategori_id) == $kat->kategori_id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi <span class="text-red-500">*</span></label>
                        <select name="lokasi_id" id="lokasi_select" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('lokasi_id') border-red-500 @enderror text-sm" required>
                            <option value="">Pilih Lokasi</option>
                            @foreach($lokasi as $loc)
                                <option value="{{ $loc->lokasi_id }}" {{ old('lokasi_id', $laporan->lokasi_id) == $loc->lokasi_id ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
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
                               placeholder="Contoh: Gedung X - Lantai 3, Ruang Serbaguna, dll">
                        <p class="text-xs text-gray-400 mt-1">Isi jika lokasi tidak tersedia di pilihan</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kejadian <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', $laporan->tanggal_kejadian) }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('tanggal_kejadian') border-red-500 @enderror text-sm" required>
                        @error('tanggal_kejadian')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi" rows="6" 
                                  class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('deskripsi') border-red-500 @enderror text-sm" 
                                  placeholder="Jelaskan ciri-ciri barang secara detail (warna, ukuran, merek, kondisi, dll)" required>{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-1">Semakin detail deskripsi, semakin mudah pemilik menemukan barangnya.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto / Video Barang</label>
                        @if($laporan->foto_barang)
                            <div class="mb-3">
                                <p class="text-xs text-gray-500 mb-2">File saat ini:</p>
                                <div class="grid grid-cols-3 gap-2">
                                    @php
                                        $files = explode('|', $laporan->foto_barang);
                                    @endphp
                                    @foreach($files as $file)
                                        @php
                                            $isVideo = str_contains($file, '.mp4') || str_contains($file, '.mov') || str_contains($file, '.avi') || str_contains($file, '.webm');
                                        @endphp
                                        <div class="relative rounded-lg overflow-hidden border border-gray-200" style="aspect-ratio: 1/1;">
                                            @if($isVideo)
                                                <video controls class="w-full h-full object-cover">
                                                    <source src="{{ asset('storage/'.$file) }}" type="video/mp4">
                                                </video>
                                            @else
                                                <img src="{{ asset('storage/'.$file) }}" class="w-full h-full object-cover">
                                            @endif
                                            <span class="absolute bottom-1 right-1 bg-black/60 text-white text-[8px] px-1 py-0.5 rounded">File</span>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="text-xs text-yellow-600 mt-2">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    Upload file baru akan <strong>mengganti semua file lama</strong>.
                                </p>
                            </div>
                        @endif
                        <input type="file" name="file_barang[]" multiple accept="image/*,video/*" 
                               class="w-full border border-gray-300 rounded-lg p-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('file_barang.*') border-red-500 @enderror">
                        <div class="mt-2 text-xs text-gray-500 space-y-1">
                            <p>Ukuran maksimal: 10MB per file</p>
                            <p>Durasi video: Maksimal 1 menit (60 detik)</p>
                            <p class="text-blue-600">Upload file baru akan menggantikan semua file yang ada.</p>
                        </div>
                        @error('file_barang.*')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-6 pt-4 border-t">
                <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Update Laporan
                </button>
                <a href="{{ route('user.riwayat.arsip', ['tab' => 'laporan']) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tampilkan info tambahan jika pilih "Ditemukan"
        document.querySelectorAll('input[name="tipe_laporan"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                var info = document.getElementById('infoDitemukan');
                if (this.value === 'ditemukan') {
                    info.classList.remove('hidden');
                } else {
                    info.classList.add('hidden');
                }
            });
        });

        // Lokasi Lainnya
        const lokasiSelect = document.getElementById('lokasi_select');
        const lainnyaDiv = document.getElementById('lokasi_lainnya_div');
        const lokasiLainnya = document.getElementById('lokasi_lainnya');

        if (lokasiSelect) {
            lokasiSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                
                if (selectedOption && selectedOption.text === 'Lainnya') {
                    lainnyaDiv.style.display = 'block';
                    lokasiLainnya.required = false;
                } else {
                    lainnyaDiv.style.display = 'none';
                    lokasiLainnya.value = '';
                }
            });

            // Trigger on load
            const selectedOption = lokasiSelect.options[lokasiSelect.selectedIndex];
            if (selectedOption && selectedOption.text === 'Lainnya') {
                lainnyaDiv.style.display = 'block';
            }
        }
    });
</script>
@endsection