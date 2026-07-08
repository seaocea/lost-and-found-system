@extends('layouts.app')

@section('title', 'Kontak & Bantuan - Lost & Found Polbeng')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-4 md:py-6 fade-in-up">

    <!-- Header -->
    <div class="text-center mb-6 md:mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Kontak & Bantuan</h1>
        <p class="text-sm md:text-base text-gray-500 mt-1">Hubungi kami jika ada pertanyaan atau membutuhkan bantuan</p>
        <div class="w-20 h-1 bg-blue-600 mx-auto mt-3 rounded-full"></div>
    </div>

    <!-- ====== INFORMASI POS SATPAM ====== -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-5 md:p-6 border border-blue-200 mb-8">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center shadow-md">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 text-base md:text-lg">Informasi Pos Satpam</h3>
                <p class="text-sm text-gray-500">Lokasi dan kontak satpam Lost & Found</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white/90 rounded-lg p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    <span class="font-semibold text-gray-700">Lokasi</span>
                </div>
                <p class="text-sm text-gray-600">Pos Satpam - Gedung Teknik Informatika</p>
                <p class="text-xs text-gray-400">Politeknik Negeri Bengkalis</p>
            </div>

            <div class="bg-white/90 rounded-lg p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-semibold text-gray-700">Jam Operasional</span>
                </div>
                <p class="text-sm text-gray-600 font-medium">24 Jam</p>
                <p class="text-xs text-gray-400">Setiap hari, termasuk hari libur</p>
            </div>

            <div class="bg-white/90 rounded-lg p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-semibold text-gray-700">Kontak</span>
                </div>
                <p class="text-sm text-gray-600">
                    <a href="https://wa.me/6283830761955?text=Halo%2C%20saya%20mau%20tanya%20soal%20Lost%20%26%20Found.%0A%0AInfo%20singkat%3A%0A-%20Menemukan%20barang%3A%20laporkan%20via%20website%20atau%20hubungi%20kami%2C%20lalu%20titipkan%20ke%20Pos%20Satpam.%0A-%20Kehilangan%20barang%3A%20buat%20laporan%20di%20website%20atau%20hubungi%20kami.%0A-%20Ambil%20barang%3A%20datang%20ke%20Pos%20Satpam%20dengan%20membawa%20KTM%2FKTP.%0A%0AAda%20yang%20bisa%20dibantu%3F" target="_blank" class="text-green-600 hover:text-green-800 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        0838-3076-1955
                    </a>
                </p>
                <p class="text-xs text-gray-400">WhatsApp</p>
            </div>
        </div>

        <div class="mt-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-blue-700">Jadwal Patroli Satpam</p>
                    <ul class="text-sm text-blue-600 space-y-1 mt-1 list-disc list-inside">
                        <li>Pos satpam buka 24 jam setiap hari.</li>
                        <li>Satpam melakukan patroli keamanan secara berkala.</li>
                        <li>Jika pos sedang kosong, satpam sedang patroli.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-3 p-3 bg-yellow-50 border-l-4 border-yellow-500 rounded-r-lg">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-yellow-700">Informasi Penting</p>
                    <ul class="text-sm text-yellow-600 space-y-1 mt-1 list-disc list-inside">
                        <li>Pastikan membawa KTM atau KTP sebagai identitas saat mengambil barang.</li>
                        <li>Untuk laporan temuan, serahkan barang ke Pos Satpam.</li>
                        <li>Hubungi nomor WhatsApp di atas jika pos sedang kosong.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ====== INFO KONTAK LAINNYA ====== -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 text-center card-hover">
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 text-sm">Email</h3>
            <p class="text-xs text-gray-500">polbeng@polbeng.ac.id</p>
            <p class="text-xs text-gray-500">lostandfound@polbeng.ac.id</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 text-center card-hover">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 text-sm">Kontak</h3>
            <p class="text-xs text-gray-500">0838-3076-1955</p>
            <p class="text-xs text-gray-500">WhatsApp & Telepon</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 text-center card-hover">
            <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 text-sm">Alamat</h3>
            <p class="text-xs text-gray-500">Gedung Teknik Informatika</p>
            <p class="text-xs text-gray-500">Politeknik Negeri Bengkalis</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 text-center card-hover">
            <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 text-sm">Kode Pos</h3>
            <p class="text-xs text-gray-500">28712</p>
        </div>
    </div>

    <!-- ====== MAPS & FORM ====== -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Google Maps -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-800 text-base mb-3">Lokasi Kampus</h3>
            <div class="w-full h-64 md:h-72 rounded-lg overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d255026.6354133325!2d101.9349531!3d1.4775738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d4b0a8b8b8b8b%3A0x0!2sPoliteknik%20Negeri%20Bengkalis!5e0!3m2!1sid!2sid!4v1700000000000" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
            <div class="mt-3 text-xs text-gray-400 text-center">
                <p>Jl. Bathin Alam, Desa Sungai Alam, Kecamatan Bengkalis</p>
                <p>Kabupaten Bengkalis, Provinsi Riau - Indonesia</p>
                <p>Kode Pos 28712</p>
            </div>
        </div>

        <!-- Form Kirim Pesan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-800 text-base mb-3">Kirim Pesan atau Saran</h3>
            
            @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
            @endif

            <form method="POST" action="{{ route('kontak.kirim') }}">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required 
                           class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" required 
                           class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pesan / Saran</label>
                    <textarea name="pesan" rows="4" required 
                              class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                    Kirim Pesan
                </button>
            </form>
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
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }
</style>
@endsection