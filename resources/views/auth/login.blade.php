<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lost and Found Polbeng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeInScale {
            0% { opacity: 0; transform: scale(0.95); }
            100% { opacity: 1; transform: scale(1); }
        }
        .animate-fade-scale {
            animation: fadeInScale 0.4s ease-out forwards;
        }
        @keyframes slideDown {
            0% { opacity: 0; transform: translate(-50%, -20px); }
            100% { opacity: 1; transform: translate(-50%, 0); }
        }
        .toast {
            animation: slideDown 0.4s ease forwards;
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
        input, button, a {
            transition: all 0.2s ease;
        }
        input:focus {
            transform: scale(1.01);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }
        button:active {
            transform: scale(0.97);
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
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

        <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md border border-gray-200 animate-fade-scale">
            
            <div class="mb-4">
                <a href="/" class="text-gray-500 hover:text-blue-600 text-sm transition flex items-center gap-1 group">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            <h2 class="text-2xl font-bold text-center mb-2 text-gray-800">Login</h2>
            <p class="text-center text-gray-500 text-sm mb-6">Silakan login untuk melanjutkan</p>

            <form method="POST" action="/login" id="loginForm">
                @csrf
                
                <!-- ===== TAMBAHKAN HIDDEN INPUT UNTUK REDIRECT ===== -->
                @if(request()->has('redirect_to'))
                    <input type="hidden" name="redirect_to" value="{{ request()->redirect_to }}">
                @endif
                
                <div class="mb-5">
                    <label class="block text-sm font-semibold mb-2 text-gray-700">Nama / Nomor Handphone</label>
                    <input type="text" name="login" placeholder="Nama atau Nomor Handphone"
                        class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 text-sm transition"
                        value="{{ old('login') }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2 text-gray-700">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" maxlength="8" placeholder="Password"
                            class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 text-sm transition pr-10"
                            required>
                        <button type="button" id="togglePassword" class="password-toggle text-gray-500 hover:text-blue-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Password maksimal 8 karakter</p>
                </div>

                <div class="text-right mb-6">
                    <a href="{{ route('reset.password.form') }}" class="text-xs text-blue-500 hover:text-blue-700 hover:underline transition">
                        Lupa password?
                    </a>
                </div>

                <button type="submit" id="submitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg text-sm transition-colors duration-200 shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                    <span>LOGIN</span>
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <span class="text-gray-500">Belum punya akun?</span>
                <a href="/register" class="text-blue-600 font-semibold ml-1 hover:underline transition hover:text-blue-800">Register</a>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-300 p-4 text-center">
        <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">LOST AND FOUND - POLITEKNIK NEGERI BENGKALIS</p>
    </footer>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                const eyeIcon = this.querySelector('svg');
                if (type === 'text') {
                    eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />`;
                } else {
                    eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
                }
            });
        }

        setTimeout(function() {
            const successToast = document.getElementById('toastSuccess');
            const errorToast = document.getElementById('toastError');
            if (successToast) {
                successToast.style.transition = 'opacity 0.5s ease';
                successToast.style.opacity = '0';
                setTimeout(() => successToast.style.display = 'none', 500);
            }
            if (errorToast) {
                errorToast.style.transition = 'opacity 0.5s ease';
                errorToast.style.opacity = '0';
                setTimeout(() => errorToast.style.display = 'none', 500);
            }
        }, 3000);

        const form = document.getElementById('loginForm');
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