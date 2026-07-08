@extends('layouts.app')

@section('title', 'Panduan - Lost & Found Polbeng')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-4 md:py-6 fade-in-up">

    <!-- Header -->
    <div class="text-center mb-4 md:mb-6">
        <h1 class="text-xl md:text-3xl font-bold text-gray-800">Panduan Penggunaan</h1>
        <p class="text-xs md:text-sm text-gray-500 mt-1">Sistem Informasi Barang Hilang dan Ditemukan - Politeknik Negeri Bengkalis</p>
    </div>

    <!-- Langkah-langkah -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-5 mb-4 md:mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 md:p-5 card-hover">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-sm md:text-base font-bold text-blue-600">1</span>
                </div>
                <h3 class="font-bold text-gray-800 text-sm md:text-base">Registrasi Akun</h3>
            </div>
            <ul class="text-[10px] md:text-sm text-gray-600 space-y-1 list-disc list-inside">
                <li>Klik "Daftar" pada halaman utama</li>
                <li>Isi data lengkap (Nama, No HP, Password)</li>
                <li>Mahasiswa isi NIM, Dosen/Staf isi NIP</li>
                <li>Klik "Daftar" dan login untuk mulai menggunakan</li>
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 md:p-5 card-hover">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <span class="text-sm md:text-base font-bold text-green-600">2</span>
                </div>
                <h3 class="font-bold text-gray-800 text-sm md:text-base">Membuat Laporan</h3>
            </div>
            <ul class="text-[10px] md:text-sm text-gray-600 space-y-1 list-disc list-inside">
                <li>Login ke akun Anda</li>
                <li>Klik menu "Buat Laporan"</li>
                <li>Pilih jenis (Hilang atau Ditemukan)</li>
                <li>Isi data barang dengan lengkap</li>
                <li>Upload foto/video jika ada</li>
                <li>Klik "Kirim Laporan"</li>
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 md:p-5 card-hover">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                    <span class="text-sm md:text-base font-bold text-yellow-600">3</span>
                </div>
                <h3 class="font-bold text-gray-800 text-sm md:text-base">Mengajukan Klaim</h3>
            </div>
            <ul class="text-[10px] md:text-sm text-gray-600 space-y-1 list-disc list-inside">
                <li>Buka Galeri dan filter "Ditemukan"</li>
                <li>Klik "Klaim" pada barang yang sesuai</li>
                <li>Isi bukti kepemilikan</li>
                <li>Tunggu verifikasi admin</li>
                <li>Datang ke Pos Satpam jika disetujui</li>
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 md:p-5 card-hover">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <span class="text-sm md:text-base font-bold text-red-600">4</span>
                </div>
                <h3 class="font-bold text-gray-800 text-sm md:text-base">Status Laporan</h3>
            </div>
            <ul class="text-[10px] md:text-sm text-gray-600 space-y-1">
                <li><span class="inline-block w-2 h-2 bg-yellow-500 rounded-full mr-1"></span> Menunggu - Sedang diproses admin</li>
                <li><span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-1"></span> Diverifikasi - Laporan diterima</li>
                <li><span class="inline-block w-2 h-2 bg-red-500 rounded-full mr-1"></span> Ditolak - Ada alasan tertentu</li>
                <li><span class="inline-block w-2 h-2 bg-gray-500 rounded-full mr-1"></span> Selesai - Barang sudah dikembalikan</li>
            </ul>
        </div>
    </div>

    <!-- Informasi Tambahan -->
    <div class="bg-blue-50 rounded-lg border border-blue-100 p-3 md:p-5">
        <h3 class="font-bold text-blue-800 text-sm md:text-base mb-2">Informasi Penting</h3>
        <ul class="text-[10px] md:text-sm text-blue-700 space-y-1 list-disc list-inside">
            <li>Laporan akan otomatis masuk arsip setelah 30 hari</li>
            <li>Barang temuan harus diserahkan ke Pos Satpam</li>
            <li>Klaim barang memerlukan bukti kepemilikan yang valid</li>
            <li>Jika ada kendala, hubungi admin melalui halaman Kontak</li>
        </ul>
    </div>
</div>
@endsection