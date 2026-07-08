@extends('layouts.user')

@section('title', 'Profil Saya - Lost & Found')
@section('page_title', 'Profil Saya')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- ====== TOMBOL KEMBALI ====== -->
    <div class="mb-4">
        <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
    <div id="toastSuccess" class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 transition-opacity duration-500">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div id="toastError" class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 transition-opacity duration-500">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
        <span>{{ session('error') }}</span>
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

    <!-- ====== INFORMASI PROFIL ====== -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 md:p-6 mb-6">
        <h3 class="font-semibold text-base md:text-lg text-gray-800 mb-4 pb-2 border-b">Informasi Profil</h3>
        
        <form method="POST" action="{{ route('user.update.profil') }}" id="profilForm">
            @csrf
            
            <!-- 1. Nama Lengkap -->
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" 
                       class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama') border-red-500 @enderror text-sm" 
                       required>
                @error('nama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. NIM -->
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">NIM <span class="text-red-500">*</span></label>
                <input type="text" name="nim" value="{{ old('nim', $profileDetail->nim ?? $user->nim_nip ?? '') }}" 
                       class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nim') border-red-500 @enderror text-sm" 
                       placeholder="Masukkan NIM Anda">
                <p class="text-[10px] text-gray-400 mt-1">NIM digunakan untuk identifikasi sebagai mahasiswa</p>
                @error('nim')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 3. Program Studi -->
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Program Studi <span class="text-red-500">*</span></label>
                <select name="program_studi" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('program_studi') border-red-500 @enderror text-sm">
                    <option value="">Pilih Program Studi</option>
                    <optgroup label="Sarjana Terapan (D4)">
                        <option value="D4 Rekayasa Perangkat Lunak" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Rekayasa Perangkat Lunak' ? 'selected' : '' }}>D4 Rekayasa Perangkat Lunak (RPL)</option>
                        <option value="D4 Keamanan Sistem Informasi" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Keamanan Sistem Informasi' ? 'selected' : '' }}>D4 Keamanan Sistem Informasi (KSI)</option>
                        <option value="D4 Teknik Listrik" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Teknik Listrik' ? 'selected' : '' }}>D4 Teknik Listrik</option>
                        <option value="D4 Teknik Mesin Produksi dan Perawatan" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Teknik Mesin Produksi dan Perawatan' ? 'selected' : '' }}>D4 Teknik Mesin Produksi dan Perawatan</option>
                        <option value="D4 Teknik Perancangan Jalan dan Jembatan" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Teknik Perancangan Jalan dan Jembatan' ? 'selected' : '' }}>D4 Teknik Perancangan Jalan dan Jembatan</option>
                        <option value="D4 Teknologi Rekayasa Arsitektur Perkapalan" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Teknologi Rekayasa Arsitektur Perkapalan' ? 'selected' : '' }}>D4 Teknologi Rekayasa Arsitektur Perkapalan</option>
                        <option value="D4 Administrasi Bisnis Internasional" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Administrasi Bisnis Internasional' ? 'selected' : '' }}>D4 Administrasi Bisnis Internasional</option>
                        <option value="D4 Akuntansi Keuangan Publik" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Akuntansi Keuangan Publik' ? 'selected' : '' }}>D4 Akuntansi Keuangan Publik</option>
                        <option value="D4 Bisnis Digital" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Bisnis Digital' ? 'selected' : '' }}>D4 Bisnis Digital</option>
                        <option value="D4 Bahasa Inggris untuk Komunikasi Bisnis dan Profesional" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D4 Bahasa Inggris untuk Komunikasi Bisnis dan Profesional' ? 'selected' : '' }}>D4 Bahasa Inggris untuk Komunikasi Bisnis dan Profesional</option>
                    </optgroup>
                    <optgroup label="Diploma III (D3)">
                        <option value="D3 Teknik Informatika" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D3 Teknik Informatika' ? 'selected' : '' }}>D3 Teknik Informatika</option>
                        <option value="D3 Teknik Sipil" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D3 Teknik Sipil' ? 'selected' : '' }}>D3 Teknik Sipil</option>
                        <option value="D3 Teknik Mesin" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D3 Teknik Mesin' ? 'selected' : '' }}>D3 Teknik Mesin</option>
                        <option value="D3 Teknik Elektronika" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D3 Teknik Elektronika' ? 'selected' : '' }}>D3 Teknik Elektronika</option>
                        <option value="D3 Teknik Perkapalan" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D3 Teknik Perkapalan' ? 'selected' : '' }}>D3 Teknik Perkapalan</option>
                        <option value="D3 Nautika" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D3 Nautika' ? 'selected' : '' }}>D3 Nautika</option>
                        <option value="D3 Ketatalaksanaan Pelayaran Niaga" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D3 Ketatalaksanaan Pelayaran Niaga' ? 'selected' : '' }}>D3 Ketatalaksanaan Pelayaran Niaga</option>
                        <option value="D3 Bahasa Inggris" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D3 Bahasa Inggris' ? 'selected' : '' }}>D3 Bahasa Inggris</option>
                    </optgroup>
                    <optgroup label="Diploma II (Fast Track)">
                        <option value="D2 Administrasi Jaringan Komputer" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D2 Administrasi Jaringan Komputer' ? 'selected' : '' }}>D2 Administrasi Jaringan Komputer</option>
                        <option value="D2 Teknik Manufaktur Mesin" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D2 Teknik Manufaktur Mesin' ? 'selected' : '' }}>D2 Teknik Manufaktur Mesin</option>
                        <option value="D2 Teknik Pengelasan dan Fabrikasi" {{ old('program_studi', $profileDetail->program_studi ?? '') == 'D2 Teknik Pengelasan dan Fabrikasi' ? 'selected' : '' }}>D2 Teknik Pengelasan dan Fabrikasi</option>
                    </optgroup>
                </select>
                @error('program_studi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 4. Semester -->
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Semester <span class="text-red-500">*</span></label>
                <select name="semester" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('semester') border-red-500 @enderror text-sm">
                    <option value="">Pilih Semester</option>
                    @for($i = 1; $i <= 14; $i++)
                        <option value="{{ $i }}" {{ old('semester', $profileDetail->semester ?? '') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                    @endfor
                </select>
                @error('semester')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 5. Tahun Masuk -->
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Tahun Masuk <span class="text-red-500">*</span></label>
                <select name="tahun_masuk" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('tahun_masuk') border-red-500 @enderror text-sm">
                    <option value="">Pilih Tahun Masuk</option>
                    @for($i = 2020; $i <= date('Y'); $i++)
                        <option value="{{ $i }}" {{ old('tahun_masuk', $profileDetail->tahun_masuk ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                @error('tahun_masuk')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 6. Nomor HP -->
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $user->nomor_hp ?? '') }}" 
                       class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nomor_hp') border-red-500 @enderror text-sm" 
                       placeholder="Masukkan nomor HP aktif" required>
                @error('nomor_hp')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-[10px] text-gray-400 mt-1">Nomor ini akan digunakan untuk konfirmasi klaim</p>
            </div>

            <!-- 7. Email -->
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" 
                       class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror text-sm" 
                       placeholder="Masukkan email (opsional)">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-[10px] text-gray-400 mt-1">Email digunakan untuk notifikasi tambahan</p>
            </div>

            <!-- 8. Role (Read Only) -->
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Status Akun</label>
                <input type="text" value="{{ ucfirst($user->role) }}" 
                       class="w-full border border-gray-200 rounded-lg p-2.5 bg-gray-50 text-gray-500 text-sm" 
                       disabled>
                <p class="text-[10px] text-gray-400 mt-1">Status akun tidak dapat diubah</p>
            </div>

            <div class="mt-6 pt-4 border-t">
                <button type="submit" id="submitProfilBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Update Profil
                </button>
            </div>
        </form>
    </div>

    <!-- ====== UBAH PASSWORD ====== -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 md:p-6">
        <h3 class="font-semibold text-base md:text-lg text-gray-800 mb-4 pb-2 border-b">Ubah Password</h3>
        
        <form method="POST" action="{{ route('user.update.password') }}" id="passwordForm">
            @csrf
            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Password Lama <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="password" name="password_lama" id="password_lama"
                           class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('password_lama') border-red-500 @enderror text-sm pr-10" 
                           placeholder="Masukkan password lama" required>
                    <button type="button" onclick="togglePassword('password_lama')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('password_lama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Password Baru <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="password" name="password_baru" id="password_baru" maxlength="8"
                           class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('password_baru') border-red-500 @enderror text-sm pr-10" 
                           placeholder="Masukkan password baru (maksimal 8 karakter)" required>
                    <button type="button" onclick="togglePassword('password_baru')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('password_baru')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-[10px] text-gray-400 mt-1">Password maksimal 8 karakter</p>
            </div>

            <div class="mb-4">
                <label class="block text-xs md:text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="password" name="konfirmasi_password" id="konfirmasi_password" maxlength="8"
                           class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('konfirmasi_password') border-red-500 @enderror text-sm pr-10" 
                           placeholder="Konfirmasi password baru" required>
                    <button type="button" onclick="togglePassword('konfirmasi_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('konfirmasi_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 pt-4 border-t">
                <button type="submit" id="submitPasswordBtn" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // ============================================================
    // TOAST NOTIFIKASI - 5 DETIK
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        // Toast success
        const successToast = document.getElementById('toastSuccess');
        if (successToast) {
            setTimeout(function() {
                successToast.style.opacity = '0';
                setTimeout(function() {
                    successToast.style.display = 'none';
                }, 500);
            }, 5000);
        }

        // Toast error
        const errorToast = document.getElementById('toastError');
        if (errorToast) {
            setTimeout(function() {
                errorToast.style.opacity = '0';
                setTimeout(function() {
                    errorToast.style.display = 'none';
                }, 500);
            }, 5000);
        }
    });

    // ============================================================
    // LOADING STATE SUBMIT PROFIL
    // ============================================================
    document.getElementById('profilForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitProfilBtn');
        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin h-5 w-5 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> MEMPROSES...';
        btn.classList.add('opacity-70', 'cursor-not-allowed');
        return true;
    });

    // ============================================================
    // LOADING STATE SUBMIT PASSWORD
    // ============================================================
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitPasswordBtn');
        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin h-5 w-5 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> MEMPROSES...';
        btn.classList.add('opacity-70', 'cursor-not-allowed');
        return true;
    });

    // ============================================================
    // TOGGLE PASSWORD VISIBILITY
    // ============================================================
    function togglePassword(id) {
        const input = document.getElementById(id);
        if (input) {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            const parent = input.parentElement;
            const btn = parent.querySelector('button');
            if (btn) {
                const svg = btn.querySelector('svg');
                if (type === 'text') {
                    svg.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    `;
                } else {
                    svg.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    `;
                }
            }
        }
    }
</script>
@endsection