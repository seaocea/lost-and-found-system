<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Lost and Found Polbeng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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
        input:focus {
            transform: scale(1.01);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        button:active {
            transform: scale(0.97);
        }
        .btn-loading {
            pointer-events: none;
            opacity: 0.7;
        }
        .spinner {
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top: 2px solid white;
            width: 18px;
            height: 18px;
            animation: spin 0.6s linear infinite;
            display: inline-block;
            margin-right: 8px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
        }
        .form-error {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }
        .input-error {
            border-color: #dc2626 !important;
        }
        .help-text {
            color: #6b7280;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            line-height: 1.5;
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

    <main class="flex-grow flex items-center justify-center p-6 relative">

        @if(session('error'))
        <div id="toastError" class="toast fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md border border-gray-200 fade-in">
            
            <div class="mb-4">
                <a href="/reset-password" class="text-gray-500 hover:text-blue-600 text-sm transition flex items-center gap-1 group">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Verifikasi
                </a>
            </div>

            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-green-700 text-sm">Verifikasi Berhasil!</p>
                        <p class="text-sm text-green-600">
                            Akun atas nama <strong>{{ Session::get('reset_nama', 'User') }}</strong> telah terverifikasi.
                            Silakan buat password baru Anda.
                        </p>
                    </div>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-center mb-2 text-gray-800">Buat Password Baru</h2>
            <p class="text-center text-gray-500 text-sm mb-6">Masukkan password baru untuk akun Anda</p>

            @if($errors->any())
                <div class="bg-red-50 text-red-700 p-4 mb-4 rounded-lg border border-red-200 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('reset.password.baru.proses') }}" id="resetForm">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2 text-gray-700">Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password_baru" id="password_baru" maxlength="8" 
                            placeholder="Password baru (4-8 karakter)"
                            class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 text-sm pr-10 @error('password_baru') input-error @enderror" required>
                        <button type="button" class="password-toggle text-gray-500 hover:text-blue-600" onclick="togglePassword('password_baru')">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <p class="help-text">Password minimal 4 karakter, maksimal 8 karakter</p>
                    @error('password_baru')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2 text-gray-700">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input type="password" name="konfirmasi_password" id="konfirmasi_password" maxlength="8" 
                            placeholder="Konfirmasi password baru"
                            class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 text-sm pr-10 @error('konfirmasi_password') input-error @enderror" required>
                        <button type="button" class="password-toggle text-gray-500 hover:text-blue-600" onclick="togglePassword('konfirmasi_password')">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('konfirmasi_password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" id="submitBtn" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg text-sm transition-colors duration-200 flex items-center justify-center gap-2">
                    <span>RESET PASSWORD</span>
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <span class="text-gray-500">Ingat password?</span>
                <a href="/login" class="text-blue-600 font-semibold ml-1 hover:underline">Login</a>
            </div>

            {{-- ❌ TIDAK ADA INFO TAMBAHAN DI SINI --}}

        </div>
    </main>

    <footer class="bg-white border-t border-gray-300 p-4 text-center">
        <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">LOST AND FOUND - POLITEKNIK NEGERI BENGKALIS</p>
    </footer>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            if (input) {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
            }
        }

        setTimeout(function() {
            const errorToast = document.getElementById('toastError');
            if (errorToast) {
                errorToast.style.transition = 'opacity 0.5s ease';
                errorToast.style.opacity = '0';
                setTimeout(() => errorToast.style.display = 'none', 500);
            }
        }, 3000);

        const form = document.getElementById('resetForm');
        const submitBtn = document.getElementById('submitBtn');

        if (form) {
            form.addEventListener('submit', function(e) {
                if (submitBtn.classList.contains('btn-loading')) {
                    e.preventDefault();
                    return;
                }
                submitBtn.classList.add('btn-loading');
                const spinner = document.createElement('div');
                spinner.className = 'spinner';
                submitBtn.innerHTML = '';
                submitBtn.appendChild(spinner);
                submitBtn.appendChild(document.createTextNode(' MEMPROSES...'));
                return true;
            });
        }
    </script>
</body>
</html>