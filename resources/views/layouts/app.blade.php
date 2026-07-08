<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>@yield('title', 'Lost & Found - Polbeng')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-15px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in-up { animation: fadeInUp 0.5s ease forwards; }
        .fade-in-left { animation: fadeInLeft 0.5s ease forwards; }
        .slide-down { animation: slideDown 0.3s ease forwards; }
        
        .delay-100 { animation-delay: 0.1s; opacity: 0; animation-fill-mode: forwards; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; animation-fill-mode: forwards; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; animation-fill-mode: forwards; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; animation-fill-mode: forwards; }
        .delay-500 { animation-delay: 0.5s; opacity: 0; animation-fill-mode: forwards; }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
        }
        
        .navbar-public .nav-link {
            transition: all 0.2s ease;
            position: relative;
            padding: 0.5rem 0.25rem;
            font-weight: 500;
            color: #475569;
        }
        .navbar-public .nav-link:hover {
            color: #2563eb;
        }
        .navbar-public .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            transition: width 0.3s ease;
        }
        .navbar-public .nav-link:hover::after {
            width: 100%;
        }
        .navbar-public .nav-active {
            color: #2563eb !important;
            font-weight: 600;
        }
        .navbar-public .nav-active::after {
            width: 100% !important;
        }
        
        .badge-pending { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #d97706; }
        .badge-verified { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #059669; }
        .badge-closed { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: #2563eb; }
        .badge-ditolak { background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); color: #dc2626; }

        #mobileNav {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        #mobileNav.open {
            max-height: 500px;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .mobile-menu-btn { display: flex !important; }
        }
        @media (min-width: 769px) {
            .mobile-menu-btn { display: none !important; }
        }
        @media (max-width: 640px) {
            .auth-buttons .btn-login,
            .auth-buttons .btn-register {
                padding: 0.35rem 0.75rem;
                font-size: 0.7rem;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen">

    <!-- ====== NAVBAR PUBLIK ====== -->
    <nav class="navbar-public bg-white/90 backdrop-blur-sm shadow-sm border-b border-gray-100 px-4 py-3 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-polbeng.png') }}" class="h-10 w-auto" alt="Logo Polbeng">
                <div class="border-l border-gray-300 pl-3 hidden sm:block">
                    <span class="font-bold text-sm uppercase text-gray-800">Lost & Found</span>
                    <p class="text-[8px] text-gray-500 uppercase tracking-widest">Politeknik Negeri Bengkalis</p>
                </div>
            </div>

            <!-- NAVIGASI PUBLIK -->
            <div class="nav-links flex items-center gap-6">
                <a href="/" class="nav-link {{ request()->is('/') ? 'nav-active' : '' }}">Beranda</a>
                <a href="/pengumuman" class="nav-link {{ request()->is('pengumuman*') ? 'nav-active' : '' }}">Pengumuman</a>
                <a href="/galeri" class="nav-link {{ request()->is('galeri') ? 'nav-active' : '' }}">Galeri</a>
                <a href="/arsip" class="nav-link {{ request()->is('arsip') ? 'nav-active' : '' }}">Arsip</a>
                <a href="/panduan" class="nav-link {{ request()->is('panduan') ? 'nav-active' : '' }}">Panduan</a>
                <a href="/kontak" class="nav-link {{ request()->is('kontak') ? 'nav-active' : '' }}">Kontak</a>
            </div>

            <!-- AUTH BUTTONS -->
            <div class="flex items-center gap-3">
                <div class="auth-buttons flex gap-2">
                    <a href="/login" class="btn-login bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg text-sm transition shadow-sm">Login</a>
                    <a href="/register" class="btn-register bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-1.5 rounded-lg text-sm transition">Register</a>
                </div>
                <button id="mobileMenuBtn" class="mobile-menu-btn text-gray-600 hover:text-gray-800 p-1.5 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- MOBILE NAV -->
        <div id="mobileNav" class="container mx-auto mt-3 border-t border-gray-200 pt-3">
            <div class="space-y-1">
                <a href="/" class="block px-3 py-2 rounded-lg hover:bg-gray-50 {{ request()->is('/') ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600' }}">Beranda</a>
                <a href="/pengumuman" class="block px-3 py-2 rounded-lg hover:bg-gray-50 {{ request()->is('pengumuman*') ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600' }}">Pengumuman</a>
                <a href="/galeri" class="block px-3 py-2 rounded-lg hover:bg-gray-50 {{ request()->is('galeri') ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600' }}">Galeri</a>
                <a href="/arsip" class="block px-3 py-2 rounded-lg hover:bg-gray-50 {{ request()->is('arsip') ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600' }}">Arsip</a>
                <a href="/panduan" class="block px-3 py-2 rounded-lg hover:bg-gray-50 {{ request()->is('panduan') ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600' }}">Panduan</a>
                <a href="/kontak" class="block px-3 py-2 rounded-lg hover:bg-gray-50 {{ request()->is('kontak') ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600' }}">Kontak</a>
                <div class="border-t border-gray-200 pt-2 mt-2 flex gap-2">
                    <a href="/login" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">Login</a>
                    <a href="/register" class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm transition">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ====== MAIN CONTENT ====== -->
    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- ====== FOOTER PUBLIK ====== -->
    <footer class="bg-white border-t border-gray-200 py-4 mt-10">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center justify-center gap-2">
                <p class="text-[10px] text-gray-400 text-center">
                    &copy; {{ date('Y') }} Lost & Found - Politeknik Negeri Bengkalis
                </p>
            </div>
        </div>
    </footer>

    <!-- ====== TOAST ====== -->
    <div id="toastNotification" class="fixed bottom-5 right-5 z-[999999] hidden transition-all duration-500">
        <div class="px-5 py-3 rounded-lg shadow-xl flex items-center gap-2"></div>
    </div>

    @stack('scripts')

    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileNav = document.getElementById('mobileNav');
        if (mobileMenuBtn && mobileNav) {
            mobileMenuBtn.addEventListener('click', function() {
                mobileNav.classList.toggle('open');
            });
        }

        function showToast(message, type) {
            const toast = document.getElementById('toastNotification');
            const toastDiv = toast.querySelector('div');
            toastDiv.className = `px-5 py-3 rounded-lg shadow-xl flex items-center gap-2 ${type === 'success' ? 'bg-gradient-to-r from-green-500 to-green-600' : 'bg-gradient-to-r from-red-500 to-red-600'} text-white`;
            toastDiv.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    ${type === 'success' 
                        ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>' 
                        : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>'}
                </svg>
                <span>${message}</span>
            `;
            toast.classList.remove('hidden');
            toast.style.opacity = '1';
            
            setTimeout(function() {
                toast.style.opacity = '0';
                setTimeout(function() {
                    toast.classList.add('hidden');
                }, 500);
            }, 3000);
        }

        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function() {
                showToast('{{ session('success') }}', 'success');
            });
        @endif
        @if(session('error'))
            document.addEventListener('DOMContentLoaded', function() {
                showToast('{{ session('error') }}', 'error');
            });
        @endif
    </script>
    <script src="{{ asset('js/galeri.js') }}"></script>
</body>
</html>