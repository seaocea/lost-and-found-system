@extends('layouts.user')

@section('title', 'Kontak & Bantuan - Lost & Found')
@section('page_title', 'Kontak & Bantuan')

@section('content')
<div class="fade-in-up">

    <!-- ====== TOMBOL KEMBALI ====== -->
    <div class="mb-4">
        <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- ====== HEADER ====== -->
    <div class="text-center mb-6 md:mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Kontak & Bantuan</h1>
        <p class="text-sm md:text-base text-gray-500 mt-1">Hubungi kami jika ada pertanyaan, saran, atau masukan</p>
        <div class="w-20 h-1 bg-blue-600 mx-auto mt-3 rounded-full"></div>
    </div>

    <!-- ====== ALERT SUKSES / ERROR ====== -->
    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 text-sm flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 text-sm flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- ====== INFORMASI POS SATPAM ====== -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-5 md:p-6 border border-blue-200 mb-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center shadow-md">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 text-base md:text-lg">Informasi Pos Satpam</h3>
                <p class="text-xs md:text-sm text-gray-500">Lokasi dan kontak satpam Lost & Found</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4">
            <div class="bg-white/90 rounded-lg p-3 md:p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    <span class="font-semibold text-gray-700 text-xs md:text-sm">Lokasi</span>
                </div>
                <p class="text-xs md:text-sm text-gray-600">Pos Satpam - Gedung Teknik Informatika</p>
                <p class="text-[10px] md:text-xs text-gray-400">Politeknik Negeri Bengkalis</p>
            </div>

            <div class="bg-white/90 rounded-lg p-3 md:p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-semibold text-gray-700 text-xs md:text-sm">Jam Operasional</span>
                </div>
                <p class="text-xs md:text-sm text-gray-600 font-medium">24 Jam</p>
                <p class="text-[10px] md:text-xs text-gray-400">Setiap hari, termasuk hari libur</p>
            </div>

            <div class="bg-white/90 rounded-lg p-3 md:p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-semibold text-gray-700 text-xs md:text-sm">Kontak</span>
                </div>
                <p class="text-xs md:text-sm text-gray-600">
                    <a href="#" onclick="openWA()" class="text-green-600 hover:text-green-800 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        0838-3076-1955
                    </a>
                </p>
                <p class="text-[10px] md:text-xs text-gray-400">WhatsApp</p>
            </div>
        </div>

        <div class="mt-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-blue-700">Informasi</p>
                    <ul class="text-sm text-blue-600 space-y-1 mt-1 list-disc list-inside">
                        <li>Pos satpam buka 24 jam setiap hari.</li>
                        <li>Satpam melakukan patroli keamanan secara berkala.</li>
                        <li>Jika pos sedang kosong, satpam sedang patroli.</li>
                        <li>Untuk mengambil barang, bawa KTM atau KTP sebagai identitas.</li>
                        <li>Untuk darurat, chat via WhatsApp dengan template otomatis.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ====== GRID INFO KONTAK ====== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-5 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 text-center card-hover">
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-sm mb-1">Email</h3>
            <p class="text-gray-500 text-xs">polbeng@polbeng.ac.id</p>
            <p class="text-gray-500 text-xs">lostandfound@polbeng.ac.id</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 text-center card-hover">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-sm mb-1">WhatsApp</h3>
            <p class="text-gray-500 text-xs">0838-3076-1955</p>
            <p class="text-gray-500 text-xs">Chat & Telepon</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 text-center card-hover">
            <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-sm mb-1">Alamat</h3>
            <p class="text-gray-500 text-xs">Gedung Teknik Informatika</p>
            <p class="text-gray-500 text-xs">Politeknik Negeri Bengkalis</p>
            <p class="text-gray-500 text-xs">Kode Pos 28712</p>
        </div>
    </div>

    <!-- ====== FORM KIRIM SARAN ====== -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center shadow-md">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6 3 3 0 000 6z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-base text-gray-800">Kirim Saran / Masukan</h3>
                <p class="text-xs text-gray-500">Sampaikan saran atau masukan Anda untuk pengembangan sistem</p>
                <p class="text-xs text-blue-500 mt-1">Untuk pertanyaan darurat, silakan chat via WhatsApp di atas.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('user.kirim.saran') }}" id="formSaran">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ session('user')->nama ?? '' }}" required 
                           class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama') border-red-500 @enderror text-sm">
                    @error('nama')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ session('user')->email ?? '' }}" required 
                           class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror text-sm">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Saran / Masukan <span class="text-red-500">*</span></label>
                <textarea name="saran" rows="5" required 
                          class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('saran') border-red-500 @enderror text-sm"
                          placeholder="Tulis saran atau masukan Anda untuk pengembangan sistem Lost & Found..."></textarea>
                @error('saran')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-400 mt-1">Minimal 10 karakter</p>
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Saran
                </button>
                <button type="reset" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                    Reset
                </button>
            </div>
        </form>

        <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200 text-xs text-gray-500">
            <p><strong>Informasi:</strong> Saran/masukan Anda akan langsung diterima oleh admin. Terima kasih atas partisipasinya.</p>
            <p class="mt-1 text-blue-500">Untuk pertanyaan darurat, langsung chat via WhatsApp dengan tombol di atas.</p>
        </div>
    </div>
</div>

<script>
    // ===== OPEN WHATSAPP DENGAN TEMPLATE =====
    function openWA() {
        var user = @json(session('user'));
        var nama = user ? user.nama : 'User';
        var nomor = user ? user.nomor_hp : '';
        var nim = user ? user.nim_nip : '';
        
        var pesan = 'Halo, saya ' + nama;
        if (nim) {
            pesan += ' (NIM/NIP: ' + nim + ')';
        }
        if (nomor) {
            pesan += ', nomor HP saya ' + nomor;
        }
        pesan += '. Saya mau tanya soal Lost & Found. Mohon bantuannya. Terima kasih.';
        
        var url = 'https://wa.me/6283830761955?text=' + encodeURIComponent(pesan);
        window.open(url, '_blank');
    }

    // ===== FORM SUBMIT =====
    document.getElementById('formSaran').addEventListener('submit', function(e) {
        var submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<svg class="animate-spin h-5 w-5 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Mengirim...';
        return true;
    });
</script>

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