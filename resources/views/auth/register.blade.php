<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Lost and Found Polbeng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
        }
        input, select, textarea {
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus, select:focus, textarea:focus {
            transform: scale(1.01);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        button[type="submit"] {
            transition: background-color 0.2s, transform 0.1s;
        }
        button[type="submit"]:active {
            transform: scale(0.98);
        }
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            0% { opacity: 0; transform: translate(-50%, -20px); }
            100% { opacity: 1; transform: translate(-50%, 0); }
        }
        .toast {
            animation: slideDown 0.4s ease forwards;
        }
        .help-text {
            color: #6b7280;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            line-height: 1.5;
        }
        .form-error {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }
        .input-error {
            border-color: #dc2626 !important;
        }
        .input-error:focus {
            ring-color: #dc2626 !important;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col font-sans">

    <header class="bg-white border-b border-gray-300 p-4 flex items-center gap-4 shadow-sm">
        <img src="{{ asset('images/logo-polbeng.png') }}" alt="Logo Polbeng" class="h-10 w-auto">
        <div class="border-l border-gray-300 pl-4">
            <h1 class="font-bold text-sm uppercase text-gray-800 leading-tight">Politeknik Negeri Bengkalis</h1>
            <p class="text-[10px] text-gray-500 uppercase tracking-widest">Lost and Found</p>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center py-12 px-6 relative">

        @if(session('success'))
        <div id="toastSuccess" class="toast fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div id="toastError" class="toast fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-lg border border-gray-200 fade-in">

            <div class="mb-4">
                <a href="/" class="text-gray-500 hover:text-blue-600 text-sm transition flex items-center gap-1 group">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            <h2 class="text-2xl font-bold text-center mb-2 text-gray-800">Daftar Akun</h2>
            <p class="text-center text-gray-500 text-sm mb-6">Lost and Found - Politeknik Negeri Bengkalis</p>

            @if($errors->any())
                <div class="bg-red-50 text-red-700 p-4 mb-4 rounded-lg border border-red-200 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.proses') }}" id="registerForm">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Nomor identitas (NIM, NIP, ID)
                        <span class="text-gray-400 text-xs font-normal"></span>
                    </label>
                    <input type="text" name="nim_nip" id="nim_nip" value="{{ old('nim_nip') }}" 
                        placeholder="Masukkan Nomor Identitas"
                        class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nim_nip') input-error @enderror"
                        autocomplete="off">
                    <p class="help-text">
                    
                    </p>
                    @error('nim_nip')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Nama Lengkap
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}" 
                        placeholder="Masukkan nama lengkap"
                        class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') input-error @enderror"
                        required autocomplete="off">
                    @error('nama')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Nomor Handphone
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp') }}" 
                        placeholder="Masukkan nomor handphone aktif"
                        class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nomor_hp') input-error @enderror"
                        required autocomplete="off">
                    <p class="help-text"></p>
                    @error('nomor_hp')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Password
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" maxlength="8" 
                            placeholder="Masukkan password"
                            class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10 @error('password') input-error @enderror"
                            required>
                        <button type="button" class="password-toggle text-gray-500 hover:text-blue-600" onclick="togglePassword('password')" aria-label="Tampilkan password">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <p class="help-text">Maksimal 8 karakter.</p>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Konfirmasi Password
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" maxlength="8" 
                            placeholder="Konfirmasi password"
                            class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10 @error('password_confirmation') input-error @enderror"
                            required>
                        <button type="button" class="password-toggle text-gray-500 hover:text-blue-600" onclick="togglePassword('password_confirmation')" aria-label="Tampilkan konfirmasi password">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" id="submitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition duration-200">
                    DAFTAR
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <span class="text-gray-500">Sudah punya akun?</span>
                <a href="/login" class="text-blue-600 font-semibold ml-1 hover:underline transition">Login</a>
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <p class="text-xs text-blue-700 leading-relaxed">
                    <strong class="block mb-1">Informasi Pendaftaran</strong>
                    <span class="block">
                        Mahasiswa cukup mengisi NIM. Dosen atau staf cukup mengisi NIP.
                        Akun akan langsung aktif dan terhubung dengan data profile Anda.
                    </span>
                </p>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-300 p-4 text-center">
        <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">LOST AND FOUND - POLITEKNIK NEGERI BENGKALIS</p>
    </footer>

    <script>
        // ===================== TOGGLE PASSWORD VISIBILITY =====================
        function togglePassword(id) {
            const input = document.getElementById(id);
            if (input) {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
            }
        }

        // ===================== AUTO FILL NAMA DARI NIM/NIP =====================
        document.addEventListener('DOMContentLoaded', function() {
            const nimNipInput = document.getElementById('nim_nip');
            const namaInput = document.getElementById('nama');
            let typingTimer;

            if (nimNipInput) {
                nimNipInput.addEventListener('input', function() {
                    clearTimeout(typingTimer);
                    const value = this.value.trim();
                    
                    if (value.length >= 3) {
                        typingTimer = setTimeout(function() {
                            fetchNamaFromNimNip(value);
                        }, 500);
                    }
                });
            }

            function fetchNamaFromNimNip(value) {
                fetch('/cek-nim-nip?nim_nip=' + encodeURIComponent(value))
                    .then(response => response.json())
                    .then(data => {
                        if (data.found && data.nama) {
                            if (namaInput && namaInput.value.trim() === '') {
                                namaInput.value = data.nama;
                            }
                        }
                    })
                    .catch(error => {
                        console.log('Gagal mengambil data:', error);
                    });
            }
        });

        // ===================== HILANGKAN TOAST SETELAH 3 DETIK =====================
        setTimeout(function() {
            const successToast = document.getElementById('toastSuccess');
            const errorToast = document.getElementById('toastError');
            if (successToast) {
                successToast.style.transition = 'opacity 0.5s ease';
                successToast.style.opacity = '0';
                setTimeout(function() {
                    successToast.style.display = 'none';
                }, 500);
            }
            if (errorToast) {
                errorToast.style.transition = 'opacity 0.5s ease';
                errorToast.style.opacity = '0';
                setTimeout(function() {
                    errorToast.style.display = 'none';
                }, 500);
            }
        }, 3000);

        // ===================== LOADING STATE SUBMIT =====================
        const form = document.getElementById('registerForm');
        const submitBtn = document.getElementById('submitBtn');

        if (form) {
            form.addEventListener('submit', function(e) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'MEMPROSES...';
                submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
                return true;
            });
        }
    </script>
</body>
</html><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Lost and Found Polbeng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
        }
        input, select, textarea {
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus, select:focus, textarea:focus {
            transform: scale(1.01);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        button[type="submit"] {
            transition: background-color 0.2s, transform 0.1s;
        }
        button[type="submit"]:active {
            transform: scale(0.98);
        }
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            0% { opacity: 0; transform: translate(-50%, -20px); }
            100% { opacity: 1; transform: translate(-50%, 0); }
        }
        .toast {
            animation: slideDown 0.4s ease forwards;
        }
        .help-text {
            color: #6b7280;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            line-height: 1.5;
        }
        .form-error {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }
        .input-error {
            border-color: #dc2626 !important;
        }
        .input-error:focus {
            ring-color: #dc2626 !important;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col font-sans">

    <header class="bg-white border-b border-gray-300 p-4 flex items-center gap-4 shadow-sm">
        <img src="{{ asset('images/logo-polbeng.png') }}" alt="Logo Polbeng" class="h-10 w-auto">
        <div class="border-l border-gray-300 pl-4">
            <h1 class="font-bold text-sm uppercase text-gray-800 leading-tight">Politeknik Negeri Bengkalis</h1>
            <p class="text-[10px] text-gray-500 uppercase tracking-widest">Lost and Found</p>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center py-12 px-6 relative">

        @if(session('success'))
        <div id="toastSuccess" class="toast fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div id="toastError" class="toast fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-lg border border-gray-200 fade-in">

            <div class="mb-4">
                <a href="/" class="text-gray-500 hover:text-blue-600 text-sm transition flex items-center gap-1 group">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            <h2 class="text-2xl font-bold text-center mb-2 text-gray-800">Daftar Akun</h2>
            <p class="text-center text-gray-500 text-sm mb-6">Lost and Found - Politeknik Negeri Bengkalis</p>

            @if($errors->any())
                <div class="bg-red-50 text-red-700 p-4 mb-4 rounded-lg border border-red-200 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.proses') }}" id="registerForm">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        NIM atau NIP
                        <span class="text-gray-400 text-xs font-normal">(opsional)</span>
                    </label>
                    <input type="text" name="nim_nip" id="nim_nip" value="{{ old('nim_nip') }}" 
                        placeholder="Masukkan NIM atau NIP"
                        class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nim_nip') input-error @enderror"
                        autocomplete="off">
                    <p class="help-text">
                        Isi jika Anda bagian dari Civitas Akademika Polbeng. NIM untuk mahasiswa, NIP untuk dosen atau staf.
                    </p>
                    @error('nim_nip')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Nama Lengkap
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}" 
                        placeholder="Masukkan nama lengkap"
                        class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') input-error @enderror"
                        required autocomplete="off">
                    @error('nama')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Nomor Handphone
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp') }}" 
                        placeholder="Masukkan nomor handphone aktif"
                        class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nomor_hp') input-error @enderror"
                        required autocomplete="off">
                    <p class="help-text">Minimal 10 digit, maksimal 13 digit. Contoh: 081234567890</p>
                    @error('nomor_hp')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Password
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" maxlength="8" 
                            placeholder="Masukkan password"
                            class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10 @error('password') input-error @enderror"
                            required>
                        <button type="button" class="password-toggle text-gray-500 hover:text-blue-600" onclick="togglePassword('password')" aria-label="Tampilkan password">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <p class="help-text">Minimal 4 karakter, maksimal 8 karakter.</p>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-1 text-gray-700">
                        Konfirmasi Password
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" maxlength="8" 
                            placeholder="Konfirmasi password"
                            class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10 @error('password_confirmation') input-error @enderror"
                            required>
                        <button type="button" class="password-toggle text-gray-500 hover:text-blue-600" onclick="togglePassword('password_confirmation')" aria-label="Tampilkan konfirmasi password">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" id="submitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition duration-200">
                    DAFTAR
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <span class="text-gray-500">Sudah punya akun?</span>
                <a href="/login" class="text-blue-600 font-semibold ml-1 hover:underline transition">Login</a>
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <p class="text-xs text-blue-700 leading-relaxed">
                    <strong class="block mb-1">Informasi Pendaftaran</strong>
                    <span class="block">
                        Mahasiswa cukup mengisi NIM. Dosen atau staf cukup mengisi NIP.
                        Akun akan langsung aktif dan terhubung dengan data profile Anda.
                    </span>
                </p>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-300 p-4 text-center">
        <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">LOST AND FOUND - POLITEKNIK NEGERI BENGKALIS</p>
    </footer>

    <script>
        // ===================== TOGGLE PASSWORD VISIBILITY =====================
        function togglePassword(id) {
            const input = document.getElementById(id);
            if (input) {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
            }
        }

        // ===================== AUTO FILL NAMA DARI NIM/NIP =====================
        document.addEventListener('DOMContentLoaded', function() {
            const nimNipInput = document.getElementById('nim_nip');
            const namaInput = document.getElementById('nama');
            let typingTimer;

            if (nimNipInput) {
                nimNipInput.addEventListener('input', function() {
                    clearTimeout(typingTimer);
                    const value = this.value.trim();
                    
                    if (value.length >= 3) {
                        typingTimer = setTimeout(function() {
                            fetchNamaFromNimNip(value);
                        }, 500);
                    }
                });
            }

            function fetchNamaFromNimNip(value) {
                fetch('/cek-nim-nip?nim_nip=' + encodeURIComponent(value))
                    .then(response => response.json())
                    .then(data => {
                        if (data.found && data.nama) {
                            if (namaInput && namaInput.value.trim() === '') {
                                namaInput.value = data.nama;
                            }
                        }
                    })
                    .catch(error => {
                        console.log('Gagal mengambil data:', error);
                    });
            }
        });

        // ===================== HILANGKAN TOAST SETELAH 3 DETIK =====================
        setTimeout(function() {
            const successToast = document.getElementById('toastSuccess');
            const errorToast = document.getElementById('toastError');
            if (successToast) {
                successToast.style.transition = 'opacity 0.5s ease';
                successToast.style.opacity = '0';
                setTimeout(function() {
                    successToast.style.display = 'none';
                }, 500);
            }
            if (errorToast) {
                errorToast.style.transition = 'opacity 0.5s ease';
                errorToast.style.opacity = '0';
                setTimeout(function() {
                    errorToast.style.display = 'none';
                }, 500);
            }
        }, 3000);

        // ===================== LOADING STATE SUBMIT =====================
        const form = document.getElementById('registerForm');
        const submitBtn = document.getElementById('submitBtn');

        if (form) {
            form.addEventListener('submit', function(e) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'MEMPROSES...';
                submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
                return true;
            });
        }
    </script>
</body>
</html>