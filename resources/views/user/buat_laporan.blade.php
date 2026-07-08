@extends('layouts.user')

@section('title', 'Buat Laporan')
@section('page_title', 'Buat Laporan Barang')

@section('content')
<div class="max-w-4xl mx-auto fade-in-up">

    <div class="mb-4">
        <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Dashboard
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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm text-gray-500 mb-6">Form untuk melaporkan barang hilang atau barang yang Anda temukan</p>

        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-lg">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-semibold text-blue-700">Panduan</p>
                    <ul class="text-sm text-blue-600 space-y-1 mt-1">
                        <li>• Jika Anda kehilangan barang, pilih <strong>"Hilang"</strong></li>
                        <li>• Jika Anda menemukan barang, pilih <strong>"Ditemukan"</strong></li>
                        <li>• Untuk barang temuan, setelah lapor serahkan ke Pos Satpam</li>
                        <li>• <strong>Foto/Video barang WAJIB</strong> diupload sebagai bukti</li>
                    </ul>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('user.store.laporan') }}" enctype="multipart/form-data" id="formLaporan">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Laporan <span class="text-red-500">*</span></label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="tipe_laporan" value="hilang" {{ old('tipe_laporan') == 'hilang' ? 'checked' : '' }} class="w-4 h-4 text-red-600" required>
                                <span class="{{ old('tipe_laporan') == 'hilang' ? 'text-red-600 font-medium' : 'text-gray-700' }}">Barang Hilang</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="tipe_laporan" value="ditemukan" {{ old('tipe_laporan') == 'ditemukan' ? 'checked' : '' }} class="w-4 h-4 text-green-600" required>
                                <span class="{{ old('tipe_laporan') == 'ditemukan' ? 'text-green-600 font-medium' : 'text-gray-700' }}">Barang Ditemukan</span>
                            </label>
                        </div>
                        @error('tipe_laporan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="infoDitemukan" class="bg-green-50 border-l-4 border-green-500 p-3 mb-4 rounded-lg {{ old('tipe_laporan') == 'ditemukan' ? '' : 'hidden' }}">
                        <p class="text-sm text-green-700">
                            Setelah mengisi laporan ini, serahkan barang ke Pos Satpam agar pemilik bisa mengambilnya.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang') }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_barang') border-red-500 @enderror text-sm" 
                               placeholder="Contoh: HP/Handphone, Dompet, Kunci Motor, dll" required>
                        @error('nama_barang')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-1"></p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori_id" id="kategori_select" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('kategori_id') border-red-500 @enderror text-sm" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->kategori_id }}" {{ old('kategori_id') == $kat->kategori_id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                        <div id="detectedKategoriInfo" class="mt-2 hidden">
                            <div class="bg-green-50 border-l-4 border-green-500 p-2 rounded-r-lg">
                                <p class="text-xs text-green-700">
                                    <span class="font-semibold">🔍 Terdeteksi:</span> 
                                    <span id="detectedKategoriNama" class="font-bold text-green-800"></span>
                                    <span class="text-gray-400 ml-2">(kategori otomatis, Anda bisa mengubah)</span>
                                </p>
                            </div>
                        </div>
                        @error('kategori_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ===== LOKASI ===== -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi <span class="text-red-500">*</span></label>
                        
                        <select name="lokasi_id" id="lokasi_select" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('lokasi_id') border-red-500 @enderror text-sm">
                            <option value="">Pilih Lokasi dari daftar</option>
                            <option value="manual" id="lokasi_manual_option">Ketik Lokasi Manual</option>
                            @foreach($lokasi as $loc)
                                <option value="{{ $loc->lokasi_id }}" {{ old('lokasi_id') == $loc->lokasi_id ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
                            @endforeach
                        </select>
                        
                        <div id="lokasi_manual_div" style="display: none;" class="mt-2">
                            <div class="flex items-center gap-2">
                                <input type="text" name="lokasi_manual" id="lokasi_manual" 
                                       class="flex-1 border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" 
                                       placeholder="Ketik lokasi Anda... Contoh: Gedung X - Lantai X - Ruangan X dll">
                                <button type="button" id="btnKembaliLokasi" class="text-gray-400 hover:text-gray-600 text-sm px-2">
                                    ✕ Batal
                                </button>
                            </div>
                            <p class="text-xs text-blue-500 mt-1"></p>
                        </div>
                        
                        @error('lokasi_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kejadian <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', date('Y-m-d')) }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('tanggal_kejadian') border-red-500 @enderror text-sm" required>
                        @error('tanggal_kejadian')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi" rows="5" 
                                  class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('deskripsi') border-red-500 @enderror text-sm" 
                                  placeholder="Jelaskan ciri-ciri barang secara detail (warna, ukuran, merek, kondisi, dll)" required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-1">Semakin detail deskripsi, semakin mudah menemukan barangnya.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto / Video Barang <span class="text-red-500">*</span></label>
                        <input type="file" name="file_barang[]" multiple accept="image/*,video/*" required
                               class="w-full border border-gray-300 rounded-lg p-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('file_barang.*') border-red-500 @enderror">
                        <div class="mt-2 text-xs text-gray-500 space-y-1">
                            <p>Format: JPG, PNG, GIF, MP4, MOV, AVI, WEBM</p>
                            <p>Ukuran maksimal: <strong>10MB per file</strong></p>
                            <p>Durasi video: Maksimal <strong>1 menit (60 detik)</strong></p>
                            <p class="text-blue-600">Bisa pilih lebih dari satu file (gambar dan video bisa dicampur)</p>
                            <p class="text-red-500 font-medium">Foto/Video WAJIB diupload!</p>
                        </div>
                        @error('file_barang.*')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PERNYATAAN KONDISIONAL -->
                    <div id="pernyataanHilang" class="mb-4 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg {{ old('tipe_laporan') == 'hilang' || old('tipe_laporan') == '' ? '' : 'hidden' }}">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5">
                                <input type="checkbox" name="pernyataan" id="pernyataan" value="1" required
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="pernyataan" class="text-sm text-gray-700 font-medium cursor-pointer">
                                    Saya menyatakan bahwa data yang saya isi adalah benar dan barang yang dilaporkan adalah <strong>milik saya</strong>.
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

                    <div id="pernyataanDitemukan" class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg {{ old('tipe_laporan') == 'ditemukan' ? '' : 'hidden' }}">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5">
                                <input type="checkbox" name="pernyataan" id="pernyataan_ditemukan" value="1" required
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="pernyataan_ditemukan" class="text-sm text-gray-700 font-medium cursor-pointer">
                                    Saya menyatakan bahwa data yang saya isi adalah benar dan barang yang dilaporkan <strong>benar saya temukan</strong>.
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

            <div class="flex gap-3 mt-6 pt-4 border-t">
                <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition duration-200 text-sm">
                    Kirim Laporan
                </button>
                <a href="{{ route('user.dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition duration-200 text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===== TOGGLE PERNYATAAN =====
    document.querySelectorAll('input[name="tipe_laporan"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            var info = document.getElementById('infoDitemukan');
            var pernyataanHilang = document.getElementById('pernyataanHilang');
            var pernyataanDitemukan = document.getElementById('pernyataanDitemukan');
            
            if (this.value === 'ditemukan') {
                info.classList.remove('hidden');
                pernyataanHilang.classList.add('hidden');
                pernyataanDitemukan.classList.remove('hidden');
                document.getElementById('pernyataan').removeAttribute('required');
                document.getElementById('pernyataan_ditemukan').setAttribute('required', 'required');
            } else {
                info.classList.add('hidden');
                pernyataanHilang.classList.remove('hidden');
                pernyataanDitemukan.classList.add('hidden');
                document.getElementById('pernyataan_ditemukan').removeAttribute('required');
                document.getElementById('pernyataan').setAttribute('required', 'required');
            }
        });
    });

    // ===== LOKASI MANUAL =====
    const lokasiSelect = document.getElementById('lokasi_select');
    const lokasiManualDiv = document.getElementById('lokasi_manual_div');
    const lokasiManualInput = document.getElementById('lokasi_manual');
    const btnKembaliLokasi = document.getElementById('btnKembaliLokasi');

    if (lokasiSelect) {
        lokasiSelect.addEventListener('change', function() {
            if (this.value === 'manual') {
                lokasiManualDiv.style.display = 'block';
                lokasiManualInput.required = true;
                lokasiManualInput.focus();
                this.value = '';
            } else {
                lokasiManualDiv.style.display = 'none';
                lokasiManualInput.required = false;
                lokasiManualInput.value = '';
            }
        });
    }

    if (btnKembaliLokasi) {
        btnKembaliLokasi.addEventListener('click', function() {
            lokasiManualDiv.style.display = 'none';
            lokasiManualInput.required = false;
            lokasiManualInput.value = '';
            lokasiSelect.value = '';
        });
    }

    // ================================================================
    // ===== DETEKSI KATEGORI OTOMATIS - VERSI FIX =====
    // ================================================================
    const namaBarangInput = document.getElementById('nama_barang');
    const kategoriSelect = document.getElementById('kategori_select');
    const detectedInfo = document.getElementById('detectedKategoriInfo');
    const detectedNama = document.getElementById('detectedKategoriNama');
    let isUserSelected = false;

    // Keyword mapping LENGKAP
    const keywordMapping = {
        'Elektronik': ['hp', 'handphone', 'smartphone', 'samsung', 'oppo', 'vivo', 'xiaomi', 'iphone', 'charger', 'kabel', 'powerbank', 'laptop', 'notebook', 'keyboard', 'mouse', 'headset', 'earphone', 'speaker', 'tv', 'monitor', 'harddisk', 'flashdisk', 'memory', 'ram', 'printer', 'scanner', 'router', 'modem', 'kamera', 'redmi', 'realme', 'asus', 'lenovo', 'acer', 'dell'],
        'Aksesoris': ['gelang', 'cincin', 'kalung', 'anting', 'jam tangan', 'kacamata', 'topi', 'ikat pinggang', 'bros', 'pin'],
        'Kartu & Dokumen': ['ktp', 'sim', 'atm', 'kartu', 'ktm', 'kartu mahasiswa', 'kartu pelajar', 'kartu dosen', 'ijazah', 'sertifikat', 'surat', 'dokumen', 'akta', 'paspor', 'visa', 'bpjs', 'npwp'],
        'Dompet & Tas': ['dompet', 'wallet', 'tas', 'ransel', 'backpack', 'totebag', 'sling bag', 'koper', 'pouch'],
        'Kunci': ['kunci', 'gantungan kunci', 'key', 'remote', 'smart key', 'keyless', 'kunci kost'],
        'Kendaraan & Transportasi': ['sepeda', 'sepeda listrik', 'sepeda lipat', 'sepeda gunung', 'sepeda balap', 'bmx', 'skuter', 'scooter', 'skateboard', 'helm', 'motor', 'honda', 'mobil', 'sepeda motor', 'sepeda ontel', 'sepeda anak', 'sepeda mini'],
        'Pakaian': ['baju', 'kaos', 'kemeja', 'jaket', 'hoodie', 'sweater', 'celana', 'rok', 'sarung tangan', 'almet', 'almamater', 'kaos oblong', 'kemeja batik', 'seragam'],
        'Alas Kaki': ['sepatu', 'sandal', 'boots', 'pansus', 'pantofel', 'sepatu sport', 'sepatu kulit', 'sepatu sekolah'],
        'Botol Minum': ['botol', 'tumbler', 'termos', 'botol minum'],
        'Alat Tulis & Buku': ['buku', 'pulpen', 'pensil', 'penggaris', 'penghapus', 'spidol', 'stabilo', 'post it', 'kertas', 'amplop', 'map', 'binder', 'klip', 'stapler', 'notes', 'buku catatan', 'buku tulis'],
        'Lainnya': []
    };

    function detectKategori() {
        const nama = namaBarangInput.value.trim().toLowerCase();
        
        // Jika user sudah pilih manual, skip auto detect
        if (isUserSelected && kategoriSelect.value !== '') {
            return;
        }
        
        // Jika nama kurang dari 2 karakter, reset
        if (nama.length < 2) {
            detectedInfo.classList.add('hidden');
            if (!isUserSelected) {
                kategoriSelect.value = '';
            }
            return;
        }

        let detected = null;
        
        // Loop semua kategori dan keyword
        for (const [kategori, keywords] of Object.entries(keywordMapping)) {
            for (const keyword of keywords) {
                // Gunakan indexOf() untuk kompatibilitas maksimal
                if (nama.indexOf(keyword) !== -1) {
                    detected = kategori;
                    break;
                }
            }
            if (detected) break;
        }

        // Jika ada kategori terdeteksi
        if (detected) {
            // Cari option yang sesuai
            for (let option of kategoriSelect.options) {
                if (option.text === detected) {
                    detectedNama.textContent = option.text;
                    detectedInfo.classList.remove('hidden');
                    kategoriSelect.value = option.value;
                    // Trigger change event
                    const event = new Event('change');
                    kategoriSelect.dispatchEvent(event);
                    return;
                }
            }
        }

        // Jika tidak terdeteksi
        detectedInfo.classList.add('hidden');
        if (!isUserSelected) {
            kategoriSelect.value = '';
        }
    }

    // Event listener untuk input nama barang
    let typingTimer;
    if (namaBarangInput) {
        namaBarangInput.addEventListener('input', function() {
            clearTimeout(typingTimer);
            isUserSelected = false;
            typingTimer = setTimeout(detectKategori, 300);
        });
    }

    // Event listener untuk perubahan kategori (manual)
    if (kategoriSelect) {
        kategoriSelect.addEventListener('change', function() {
            if (this.value !== '') {
                isUserSelected = true;
                detectedInfo.classList.add('hidden');
            } else {
                isUserSelected = false;
                detectKategori();
            }
        });
    }

    // ===== DETEKSI AWAL (jika ada nilai default) =====
    if (namaBarangInput && namaBarangInput.value.trim().length >= 2) {
        detectKategori();
    }

    // ===== SUBMIT VALIDASI =====
    document.getElementById('formLaporan').addEventListener('submit', function(e) {
        var pernyataan = document.getElementById('pernyataan');
        var pernyataanDitemukan = document.getElementById('pernyataan_ditemukan');
        var tipeLaporan = document.querySelector('input[name="tipe_laporan"]:checked');
        
        if (!tipeLaporan) {
            e.preventDefault();
            alert('Silakan pilih tipe laporan terlebih dahulu.');
            return false;
        }
        
        if (tipeLaporan.value === 'hilang') {
            if (!pernyataan.checked) {
                e.preventDefault();
                alert('Anda harus menyetujui pernyataan terlebih dahulu.');
                pernyataan.focus();
                return false;
            }
        } else {
            if (!pernyataanDitemukan.checked) {
                e.preventDefault();
                alert('Anda harus menyetujui pernyataan terlebih dahulu.');
                pernyataanDitemukan.focus();
                return false;
            }
        }
        
        // CEK LOKASI MANUAL
        if (lokasiManualDiv.style.display === 'block' && !lokasiManualInput.value.trim()) {
            e.preventDefault();
            alert('Silakan isi lokasi manual terlebih dahulu.');
            lokasiManualInput.focus();
            return false;
        }
        
        // CEK FILE
        var fileInput = document.querySelector('input[name="file_barang[]"]');
        if (fileInput.files.length === 0) {
            e.preventDefault();
            alert('Foto/Video barang WAJIB diupload!');
            fileInput.focus();
            return false;
        }
        
        return true;
    });
});
</script>
@endsection