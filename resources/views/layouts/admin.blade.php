<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>@yield('title', 'Admin Panel - Lost & Found')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    <style>
        * {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
        }
        
        #sidebar {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 9999;
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
            width: 16rem;
            overflow-y: auto;
        }
        
        #sidebar {
            transform: translateX(0);
        }
        #sidebar.sidebar-hidden {
            transform: translateX(-100%);
        }
        
        .main-content {
            margin-left: 16rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
            flex: 1;
        }
        .main-content-expanded {
            margin-left: 0;
        }
        
        body {
            overflow-x: hidden;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }
        
        .menu-item {
            transition: all 0.3s ease;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .menu-item:hover {
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
            transform: translateX(6px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .menu-active {
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }
        
        .fade-in-up { animation: fadeInUp 0.5s ease forwards; }
        .fade-in-left { animation: fadeInLeft 0.5s ease forwards; }
        .scale-in { animation: scaleIn 0.3s ease forwards; }
        .slide-in-right { animation: slideInRight 0.3s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
        .pulse { animation: pulse 0.5s ease-in-out; }
        
        .delay-100 { animation-delay: 0.1s; opacity: 0; animation-fill-mode: forwards; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; animation-fill-mode: forwards; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; animation-fill-mode: forwards; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; animation-fill-mode: forwards; }
        .delay-500 { animation-delay: 0.5s; opacity: 0; animation-fill-mode: forwards; }
        .delay-600 { animation-delay: 0.6s; opacity: 0; animation-fill-mode: forwards; }
        .delay-700 { animation-delay: 0.7s; opacity: 0; animation-fill-mode: forwards; }
        .delay-800 { animation-delay: 0.8s; opacity: 0; animation-fill-mode: forwards; }
        .delay-900 { animation-delay: 0.9s; opacity: 0; animation-fill-mode: forwards; }
        .delay-1000 { animation-delay: 1s; opacity: 0; animation-fill-mode: forwards; }
        .delay-1100 { animation-delay: 1.1s; opacity: 0; animation-fill-mode: forwards; }
        
        .badge-pending { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #d97706; }
        .badge-verified { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #059669; }
        .badge-closed { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: #2563eb; }
        .badge-ditolak { background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); color: #dc2626; }
        .badge-disetujui { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #059669; }
        
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #1e3a8a; }
        ::-webkit-scrollbar-thumb { background: #60a5fa; border-radius: 3px; }
        
        .spinner {
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top: 2px solid white;
            width: 20px;
            height: 20px;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .toggle-btn { transition: all 0.2s ease; }
        .toggle-btn:hover { background-color: #e5e7eb; transform: scale(1.05); }
        
        .notif-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            font-size: 10px;
            font-weight: bold;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .notif-item {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .notif-item:hover {
            background-color: #f3f4f6;
            transform: translateX(-2px);
        }
        .notif-item-unread {
            background: linear-gradient(90deg, #eff6ff 0%, #ffffff 100%);
            border-left: 3px solid #3b82f6;
        }

        #notifDropdown {
            z-index: 999999 !important;
            position: absolute !important;
            top: calc(100% + 8px) !important;
            right: 0 !important;
            min-width: 320px !important;
            max-width: 400px !important;
            background: white !important;
            border-radius: 12px !important;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15) !important;
            border: 1px solid rgba(226, 232, 240, 0.8) !important;
        }

        #notifDropdown .notif-header {
            background: linear-gradient(135deg, #eff6ff, #ffffff);
            border-radius: 12px 12px 0 0;
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        #notifDropdown .notif-body {
            max-height: 360px;
            overflow-y: auto;
            border-radius: 0 0 12px 12px;
        }

        #notifBtn {
            position: relative !important;
            z-index: 999999 !important;
        }

        .notif-wrapper {
            position: relative !important;
            z-index: 999999 !important;
        }

        .btn-loading {
            pointer-events: none !important;
            opacity: 0.7 !important;
        }

        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.sidebar-hidden {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
            #notifDropdown {
                min-width: 280px !important;
                right: -60px !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-gray-100 to-gray-200">

<div class="flex">

    <!-- SIDEBAR ADMIN -->
    <aside id="sidebar" class="w-64 min-h-screen text-white p-5 shrink-0 fixed top-0 left-0 h-full overflow-y-auto shadow-2xl">
        <div class="flex items-center gap-3 mb-8 pb-4 border-b border-blue-700 fade-in-left">
            <img src="{{ asset('images/logo-polbeng.png') }}" class="h-12 w-auto" alt="Logo Polbeng">
            <div>
                <h2 class="text-xl font-bold tracking-wide">Lost & Found</h2>
                <p class="text-[10px] text-blue-200">Admin Panel</p>
            </div>
        </div>

        <ul class="space-y-1 text-sm">
            <li class="fade-in-left delay-100">
                <a href="{{ route('admin.dashboard') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.dashboard') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li class="border-t border-blue-700 my-2"></li>
            <li class="fade-in-left delay-200">
                <a href="{{ route('admin.laporan.hilang') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.laporan.hilang') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Laporan Kehilangan
                </a>
            </li>
            <li class="fade-in-left delay-300">
                <a href="{{ route('admin.laporan.temuan') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.laporan.temuan') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Laporan Penemuan
                </a>
            </li>
            <li class="fade-in-left delay-400">
                <a href="{{ route('admin.klaim.barang') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.klaim.barang') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Klaim Barang
                </a>
            </li>
            <li class="fade-in-left delay-500">
                <a href="{{ route('admin.input.laporan') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.input.laporan') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Input Laporan Manual
                </a>
            </li>
            <li class="fade-in-left delay-600">
                <a href="{{ route('admin.riwayat.arsip') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.riwayat.arsip') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                    Riwayat & Arsip
                </a>
            </li>
            <li class="border-t border-blue-700 my-2"></li>
            <li class="fade-in-left delay-800">
                <a href="{{ route('admin.pengumuman') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.pengumuman') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6 3 3 0 000 6z"/>
                    </svg>
                    Pengumuman Publik
                </a>
            </li>
            <li class="fade-in-left delay-900">
                <a href="{{ route('admin.kontak.bantuan') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.kontak.bantuan') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Kontak & Bantuan
                </a>
            </li>
            <li class="border-t border-blue-700 my-2"></li>
            <li class="fade-in-left delay-1000">
                <a href="{{ route('admin.profil') }}" class="menu-item px-3 py-2.5 {{ request()->routeIs('admin.profil') ? 'menu-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profil Saya
                </a>
            </li>
        </ul>

        <div class="absolute bottom-5 left-0 right-0 px-5 fade-in-left delay-1100">
            <a href="/logout" onclick="return confirm('Yakin ingin logout?')" class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white text-sm font-semibold py-2.5 rounded-lg transition-all duration-200 shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT ADMIN -->
    <main id="mainContent" class="main-content flex-1 p-6">
        <!-- TOPBAR ADMIN -->
        <div class="bg-white/90 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 p-4 mb-6 scale-in" style="position: relative; z-index: 100;">
            <div class="flex justify-between items-center flex-wrap gap-3">
                <div class="flex items-center space-x-3">
                    <button id="toggleBtn" class="toggle-btn text-gray-500 hover:text-gray-700 p-2 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">@yield('page_title', 'Dashboard Admin')</h1>
                        <p class="text-xs text-gray-500">Kelola data Lost and Found</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <!-- NOTIFIKASI ADMIN -->
                    <div class="notif-wrapper">
                        <button id="notifBtn" class="text-gray-600 hover:text-blue-600 transition relative p-2 rounded-full hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14V11a6 6 0 10-12 0v3c0 .386-.149.735-.405 1.001L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9"/>
                            </svg>
                            <span id="notifCount" class="notif-badge" style="display: none;">0</span>
                        </button>
                        <div id="notifDropdown" class="hidden">
                            <div class="notif-header flex justify-between items-center">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14V11a6 6 0 10-12 0v3c0 .386-.149.735-.405 1.001L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9"/>
                                    </svg>
                                    <span class="font-semibold text-gray-800">Notifikasi</span>
                                </div>
                                <button onclick="bacaSemuaNotifikasi(event)" id="btnBacaSemua" class="text-xs text-blue-500 hover:text-blue-700 transition flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Tandai semua
                                </button>
                            </div>
                            <div id="notifList" class="notif-body divide-y divide-slate-100">
                                <div class="p-6 text-center text-gray-400 text-sm flex flex-col items-center gap-2">
                                    <div class="spinner"></div>
                                    <span>Memuat notifikasi...</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ADMIN INFO -->
                    <div class="flex items-center gap-3 border-l pl-4 border-gray-200">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 rounded-full flex items-center justify-center shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-gray-700">{{ session('user')->nama ?? 'Admin' }}</span>
                            <p class="text-[10px] text-gray-400">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @yield('content')
    </main>

</div>

<!-- TOAST -->
<div id="toastNotification" class="fixed bottom-5 right-5 z-[9999999] hidden transition-all duration-500">
    <div class="px-5 py-3 rounded-lg shadow-lg flex items-center gap-2"></div>
</div>

<!-- MODAL DETAIL NOTIFIKASI -->
<div id="modalNotifDetail" class="fixed inset-0 z-[999999] hidden flex items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full mx-4 p-6 scale-in">
        <div class="flex justify-between items-start mb-4">
            <h3 class="text-lg font-bold text-gray-800" id="modalNotifJudul">Detail Notifikasi</h3>
            <button onclick="closeNotifDetail()" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="mb-4 max-h-60 overflow-y-auto">
            <p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed" id="modalNotifPesan">Isi notifikasi...</p>
        </div>
        <button onclick="closeNotifDetail()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
            Tutup
        </button>
    </div>
</div>

<script>
    // ========== FUNGSI GET CSRF TOKEN ==========
    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    // ========== TOGGLE SIDEBAR ==========
    const toggleBtn = document.getElementById('toggleBtn');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('sidebar-hidden');
            mainContent.classList.toggle('main-content-expanded');
        });
    }

    // ========== NOTIFIKASI ==========
    const notifBtn = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    
    if (notifBtn && notifDropdown) {
        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            notifDropdown.classList.toggle('hidden');
            if (!notifDropdown.classList.contains('hidden')) {
                loadNotifikasi();
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (notifDropdown && !notifDropdown.contains(e.target) && e.target !== notifBtn && !notifBtn.contains(e.target)) {
            notifDropdown.classList.add('hidden');
        }
    });

    if (notifDropdown) {
        notifDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatTimeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now - date;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);
        
        if (diffMins < 1) return 'Baru saja';
        if (diffMins < 60) return diffMins + ' menit lalu';
        if (diffHours < 24) return diffHours + ' jam lalu';
        if (diffDays < 7) return diffDays + ' hari lalu';
        return date.toLocaleDateString('id-ID');
    }

    function loadNotifikasi() {
        fetch('/admin/notifikasi/json')
            .then(response => response.json())
            .then(data => {
                const notifList = document.getElementById('notifList');
                const notifCountSpan = document.getElementById('notifCount');
                
                if (data.count > 0) {
                    notifCountSpan.style.display = 'flex';
                    notifCountSpan.innerText = data.count > 99 ? '99+' : data.count;
                    notifCountSpan.classList.add('pulse');
                    setTimeout(function() {
                        notifCountSpan.classList.remove('pulse');
                    }, 500);
                } else {
                    notifCountSpan.style.display = 'none';
                }
                
                if (data.notifikasi && data.notifikasi.length > 0) {
                    let html = '';
                    data.notifikasi.forEach(function(notif, index) {
                        const isUnread = !notif.is_dibaca;
                        const animDelay = index * 0.05;
                        
                        let borderColor = '';
                        let bgColor = '';
                        let labelText = '';
                        let labelColor = '';
                        
                        if (notif.judul && (notif.judul.includes('Pengumuman') || notif.judul.includes('pengumuman'))) {
                            borderColor = 'border-blue-500';
                            bgColor = 'bg-blue-50';
                            labelText = 'Pengumuman';
                            labelColor = 'text-blue-600';
                        } else if (notif.judul && (notif.judul.includes('Ditolak') || notif.judul.includes('Gagal'))) {
                            borderColor = 'border-red-500';
                            bgColor = 'bg-red-50';
                            labelText = 'Ditolak';
                            labelColor = 'text-red-600';
                        } else if (notif.judul && (notif.judul.includes('Disetujui') || notif.judul.includes('Berhasil') || notif.judul.includes('Selesai'))) {
                            borderColor = 'border-green-500';
                            bgColor = 'bg-green-50';
                            labelText = 'Berhasil';
                            labelColor = 'text-green-600';
                        } else if (notif.judul && (notif.judul.includes('Peringatan') || notif.judul.includes('Kadaluarsa'))) {
                            borderColor = 'border-yellow-500';
                            bgColor = 'bg-yellow-50';
                            labelText = 'Peringatan';
                            labelColor = 'text-yellow-600';
                        } else if (notif.judul && (notif.judul.includes('Klaim') || notif.judul.includes('klaim'))) {
                            borderColor = 'border-purple-500';
                            bgColor = 'bg-purple-50';
                            labelText = 'Klaim';
                            labelColor = 'text-purple-600';
                        } else {
                            borderColor = 'border-gray-300';
                            bgColor = 'bg-gray-50';
                            labelText = 'Info';
                            labelColor = 'text-gray-600';
                        }
                        
                        let linkUrl = notif.link || '#';
                        let isPengumuman = notif.judul && (notif.judul.includes('Pengumuman') || notif.judul.includes('pengumuman'));
                        
                        if (isPengumuman) {
                            linkUrl = '/admin/pengumuman';
                        }
                        
                        if (!linkUrl || linkUrl === '/' || linkUrl === '') {
                            linkUrl = '#';
                        }
                        
                        let pesanFull = escapeHtml(notif.pesan);
                        let pesanShort = pesanFull.length > 80 ? pesanFull.substring(0, 80) + '...' : pesanFull;
                        
                        let unreadClass = isUnread ? 'notif-item-unread' : 'hover:bg-gray-50';
                        
                        html += `
                            <div class="notif-item block p-4 border-l-4 ${borderColor} ${bgColor} ${unreadClass}"
                                 style="animation: slideInRight 0.3s ease forwards; animation-delay: ${animDelay}s; opacity: 0;"
                                 data-link="${linkUrl}"
                                 data-judul="${escapeHtml(notif.judul)}"
                                 data-pesan="${pesanFull}"
                                 data-id="${notif.notifikasi_id}">
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0">
                                        ${isUnread ? '<div class="w-2 h-2 bg-blue-500 rounded-full mt-2 animate-pulse"></div>' : '<div class="w-2 h-2 bg-gray-300 rounded-full mt-2"></div>'}
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <span class="text-xs font-semibold ${labelColor}">${labelText}</span>
                                                <p class="text-sm font-semibold ${isUnread ? 'text-blue-600' : 'text-gray-800'} mt-0.5">${escapeHtml(notif.judul)}</p>
                                            </div>
                                            <span class="text-xs text-gray-400 whitespace-nowrap ml-2">${formatTimeAgo(notif.created_at)}</span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">${pesanShort}</p>
                                        ${isUnread ? '<p class="text-xs text-blue-500 mt-1 font-medium">Belum dibaca</p>' : ''}
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    notifList.innerHTML = html;
                    
                    document.querySelectorAll('.notif-item').forEach(function(item) {
                        item.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            
                            const link = this.dataset.link;
                            const judul = this.dataset.judul;
                            const pesan = this.dataset.pesan;
                            const id = this.dataset.id;
                            
                            fetch('/admin/baca-notifikasi/' + id, {
                                method: 'GET',
                                headers: {
                                    'X-CSRF-TOKEN': getCsrfToken()
                                }
                            });
                            
                            let isPengumuman = judul && (judul.includes('Pengumuman') || judul.includes('pengumuman'));
                            
                            if (isPengumuman) {
                                window.location.href = '/admin/pengumuman';
                                return;
                            }
                            
                            if (link && link !== '#' && link !== '/' && !link.includes('undefined')) {
                                window.location.href = link;
                                return;
                            }
                            
                            showNotifDetail(judul, pesan);
                        });
                    });
                } else {
                    notifList.innerHTML = `
                        <div class="p-8 text-center text-gray-400 text-sm flex flex-col items-center gap-2">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14V11a6 6 0 10-12 0v3c0 .386-.149.735-.405 1.001L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9"/>
                            </svg>
                            <span>Tidak ada notifikasi</span>
                        </div>
                    `;
                }
            })
            .catch(function(error) {
                console.error('Error:', error);
                document.getElementById('notifList').innerHTML = `
                    <div class="p-6 text-center text-red-400 text-sm">
                        Gagal memuat notifikasi
                    </div>
                `;
            });
    }

    function showNotifDetail(judul, pesan) {
        const modal = document.getElementById('modalNotifDetail');
        document.getElementById('modalNotifJudul').textContent = judul || 'Detail Notifikasi';
        document.getElementById('modalNotifPesan').textContent = pesan || 'Tidak ada informasi tambahan.';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeNotifDetail() {
        const modal = document.getElementById('modalNotifDetail');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function bacaSemuaNotifikasi(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        const btn = document.getElementById('btnBacaSemua');
        
        if (btn.classList.contains('btn-loading')) {
            return;
        }
        
        btn.classList.add('btn-loading');
        btn.disabled = true;
        btn.innerHTML = `
            <svg class="animate-spin h-3 w-3 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memproses...
        `;
        
        fetch('/admin/baca-semua-notifikasi', { 
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': getCsrfToken(),
                'Content-Type': 'application/json'
            }
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            loadNotifikasi();
            document.getElementById('notifCount').style.display = 'none';
            notifDropdown.classList.add('hidden');
            if (data.success) {
                showToast(data.message || 'Semua notifikasi ditandai sudah dibaca', 'success');
            }
        })
        .catch(function() {
            showToast('Gagal menandai notifikasi, silakan coba lagi', 'error');
        })
        .finally(function() {
            btn.classList.remove('btn-loading');
            btn.disabled = false;
            btn.innerHTML = `
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Tandai semua
            `;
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

    setInterval(loadNotifikasi, 10000);
    document.addEventListener('DOMContentLoaded', loadNotifikasi);
</script>
<script src="{{ asset('js/galeri.js') }}"></script>
@stack('scripts')
</body>
</html>