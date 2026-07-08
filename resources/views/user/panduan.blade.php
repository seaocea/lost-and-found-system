@extends('layouts.user')

@section('title', 'Panduan - Lost & Found')
@section('page_title', 'Panduan Penggunaan')

@section('content')
<div class="fade-in-up">
    
    <div class="mb-4">
        <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-4 md:p-6 mb-4 md:mb-6 text-center">
        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mx-auto mb-3 shadow-md">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <h2 class="text-lg md:text-xl font-bold text-gray-800">Panduan Penggunaan Aplikasi</h2>
        <p class="text-gray-600 text-xs md:text-sm mt-1">Sistem Informasi Barang Hilang dan Ditemukan - Politeknik Negeri Bengkalis</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-5 card-hover">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <h3 class="font-bold text-sm md:text-base">1. Membuat Laporan</h3>
            </div>
            <ul class="space-y-1 text-[10px] md:text-xs text-gray-600">
                <li>Login ke akun Anda terlebih dahulu</li>
                <li>Klik menu "Buat Laporan" di sidebar</li>
                <li>Pilih jenis laporan (Hilang atau Ditemukan)</li>
                <li>Isi data barang dengan lengkap dan detail</li>
                <li>Upload foto/video bukti (WAJIB)</li>
                <li>Centang pernyataan dan klik "Kirim Laporan"</li>
                <li>Laporan akan diverifikasi oleh admin maksimal 1x24 jam</li>
            </ul>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-5 card-hover">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-sm md:text-base">2. Mengajukan Klaim</h3>
            </div>
            <ul class="space-y-1 text-[10px] md:text-xs text-gray-600">
                <li>Login ke akun Anda</li>
                <li>Buka Galeri dan filter "Ditemukan"</li>
                <li>Klik "Klaim" pada item yang sesuai</li>
                <li>Isi bukti kepemilikan dengan jelas</li>
                <li>Upload foto/video bukti (opsional)</li>
                <li>Tunggu verifikasi dari admin</li>
                <li>Jika disetujui, ambil barang di Pos Satpam</li>
            </ul>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-5 card-hover">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h3 class="font-bold text-sm md:text-base">3. Status Laporan & Klaim</h3>
            </div>
            <ul class="space-y-1 text-[10px] md:text-xs text-gray-600">
                <li><span class="inline-block w-2 h-2 bg-yellow-500 rounded-full mr-1"></span> Menunggu - Sedang diproses admin</li>
                <li><span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-1"></span> Diverifikasi/Disetujui - Laporan/klaim diterima</li>
                <li><span class="inline-block w-2 h-2 bg-gray-500 rounded-full mr-1"></span> Selesai - Barang sudah dikembalikan</li>
            </ul>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-5 card-hover">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-sm md:text-base">4. Profil & Keamanan</h3>
            </div>
            <ul class="space-y-1 text-[10px] md:text-xs text-gray-600">
                <li>Klik "Profil Saya" untuk mengedit data</li>
                <li>Update nomor HP dan email jika diperlukan</li>
                <li>Ganti password secara berkala untuk keamanan</li>
                <li>Password maksimal 8 karakter</li>
                <li>NIM digunakan untuk identifikasi mahasiswa</li>
            </ul>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-5 mt-4 md:mt-6">
        <h3 class="font-bold text-sm md:text-base text-gray-800 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Pertanyaan Umum (FAQ)
        </h3>
        <div class="space-y-3">
            <div class="border-b border-gray-100 pb-3">
                <p class="font-semibold text-xs md:text-sm text-gray-800">Q: Apakah bisa upload video sebagai bukti?</p>
                <p class="text-[10px] md:text-xs text-gray-600">A: Ya, Anda bisa upload video (MP4/MOV) maksimal 1 menit atau 10MB.</p>
            </div>
            <div class="border-b border-gray-100 pb-3">
                <p class="font-semibold text-xs md:text-sm text-gray-800">Q: Berapa lama proses verifikasi laporan/klaim?</p>
                <p class="text-[10px] md:text-xs text-gray-600">A: Admin akan melakukan verifikasi maksimal 1x24 jam.</p>
            </div>
            <div class="border-b border-gray-100 pb-3">
                <p class="font-semibold text-xs md:text-sm text-gray-800">Q: Apakah bisa mengajukan klaim tanpa login?</p>
                <p class="text-[10px] md:text-xs text-gray-600">A: Tidak. Anda harus login terlebih dahulu untuk mengajukan klaim.</p>
            </div>
            <div class="border-b border-gray-100 pb-3">
                <p class="font-semibold text-xs md:text-sm text-gray-800">Q: Bagaimana jika laporan saya ditolak?</p>
                <p class="text-[10px] md:text-xs text-gray-600">A: Anda bisa mengedit laporan dan mengirim ulang. Admin akan memverifikasi ulang.</p>
            </div>
            <div>
                <p class="font-semibold text-xs md:text-sm text-gray-800">Q: Bagaimana cara mengambil barang yang sudah diklaim?</p>
                <p class="text-[10px] md:text-xs text-gray-600">A: Datang ke Pos Satpam dengan membawa KTM atau KTP sebagai identitas. Batas waktu pengambilan 2 hari.</p>
            </div>
        </div>
    </div>

</div>

<style>
    .fade-in-up { animation: fadeInUp 0.5s ease forwards; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }
</style>
@endsection