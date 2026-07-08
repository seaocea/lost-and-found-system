@extends('layouts.admin')

@section('title', 'Input Laporan Manual')
@section('page_title', 'Input Laporan Manual')

@section('content')
<div class="max-w-4xl mx-auto fade-in-up">

    <!-- TAMPILKAN ERROR VALIDASI -->
    @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4">
        <p class="font-semibold">Terjadi kesalahan validasi:</p>
        <ul class="list-disc list-inside mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4">
        <p class="font-semibold">Sukses!</p>
        <p>{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4">
        <p class="font-semibold">Error!</p>
        <p>{{ session('error') }}</p>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm text-gray-500 mb-6">Form untuk menambahkan laporan secara manual oleh petugas satpam/admin</p>

        <form method="POST" action="{{ route('admin.store.laporan') }}" enctype="multipart/form-data" id="inputForm">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kolom Kiri -->
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Laporan <span class="text-red-500">*</span></label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="tipe_laporan" value="hilang" {{ old('tipe_laporan') == 'hilang' ? 'checked' : '' }} required> Barang Hilang
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="radio" name="tipe_laporan" value="ditemukan" {{ old('tipe_laporan') == 'ditemukan' ? 'checked' : '' }} required> Barang Ditemukan
                            </label>
                        </div>
                        @error('tipe_laporan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ===== NAMA BARANG ===== -->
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

                    <!-- ===== KATEGORI - AUTO DETECT ===== -->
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
                                    <span class="font-semibold">Terdeteksi:</span> 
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
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
                        @error('tanggal_kejadian')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Kolom Kanan (TETAP SAMA) -->
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pelapor <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor') }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
                        <p class="text-xs text-gray-400 mt-1">Jika sudah terdaftar, akan terhubung otomatis. Jika belum, akan dibuatkan akun.</p>
                        @error('nama_pelapor')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP Pelapor <span class="text-red-500">*</span></label>
                        <input type="tel" name="nomor_hp" value="{{ old('nomor_hp') }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
                        @error('nomor_hp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" 
                                  class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" 
                                  placeholder="Jelaskan ciri-ciri barang...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto / Video Bukti</label>
                        <input type="file" name="foto_barang[]" multiple accept="image/*,video/*" 
                               class="w-full border border-gray-300 rounded-lg p-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <div class="mt-2 text-xs text-gray-500 space-y-1">
                            <p>Ukuran maksimal: 10MB per file</p>
                            <p>Durasi video: Maksimal 1 menit (60 detik)</p>
                            <p class="text-green-600">Bisa pilih lebih dari satu file sekaligus (CTRL + klik)</p>
                        </div>
                        @error('foto_barang.*')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-6 pt-4 border-t">
                <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">Simpan Laporan</button>
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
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
    document.getElementById('inputForm').addEventListener('submit', function(e) {
        // CEK LOKASI MANUAL
        if (lokasiManualDiv.style.display === 'block' && !lokasiManualInput.value.trim()) {
            e.preventDefault();
            alert('Silakan isi lokasi manual terlebih dahulu.');
            lokasiManualInput.focus();
            return false;
        }
        
        // CEK FILE (TETAP OPSIONAL UNTUK ADMIN)
        const fileInput = document.querySelector('input[name="foto_barang[]"]');
        if (fileInput.files.length > 0) {
            const files = fileInput.files;
            const MAX_DURATION = 60;
            let hasVideo = false;
            let processed = 0;
            let totalVideoFiles = 0;
            let videoErrors = [];

            for (let file of files) {
                if (file.type.startsWith('video/')) {
                    totalVideoFiles++;
                    hasVideo = true;
                }
            }

            if (hasVideo) {
                e.preventDefault();
                
                for (let file of files) {
                    if (file.type.startsWith('video/')) {
                        const video = document.createElement('video');
                        video.preload = 'metadata';
                        
                        video.onloadedmetadata = function() {
                            const duration = video.duration;
                            URL.revokeObjectURL(video.src);
                            processed++;
                            
                            if (duration > MAX_DURATION) {
                                videoErrors.push('Video "' + file.name + '" durasi ' + Math.round(duration) + ' detik (max 60 detik). Silakan potong video.');
                            }
                            
                            if (processed === totalVideoFiles) {
                                if (videoErrors.length > 0) {
                                    alert(videoErrors.join('\n'));
                                    return false;
                                }
                                document.getElementById('submitBtn').disabled = true;
                                document.getElementById('submitBtn').innerHTML = 'Memproses...';
                                document.getElementById('inputForm').submit();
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
                                document.getElementById('submitBtn').innerHTML = 'Memproses...';
                                document.getElementById('inputForm').submit();
                            }
                        };
                        
                        video.src = URL.createObjectURL(file);
                    }
                }
                
                if (totalVideoFiles === 0) {
                    document.getElementById('submitBtn').disabled = true;
                    document.getElementById('submitBtn').innerHTML = 'Memproses...';
                    document.getElementById('inputForm').submit();
                }
                
                return false;
            }
        }
        
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('submitBtn').innerHTML = 'Memproses...';
        document.getElementById('inputForm').submit();
    });
});
</script>
@endsection