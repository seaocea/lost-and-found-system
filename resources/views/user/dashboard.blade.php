@extends('layouts.user')

@section('title', 'Dashboard User')
@section('page_title', 'Dashboard')

@section('content')
<div class="fade-in-up">

    <!-- BANNER SELAMAT DATANG (UNTUK USER BARU - HILANG 3 DETIK) -->
    @if(isset($isNewUser) && $isNewUser)
    <div id="welcomeBanner" class="bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 p-4 mb-4 rounded-r-lg transition-all duration-500">
        <div class="flex items-start gap-3">
            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-md">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-gray-800 text-lg">Selamat Datang di Lost & Found Polbeng</h2>
                <p class="text-sm text-gray-600 mt-1">
                    Halo <strong>{{ session('user')->nama ?? 'User' }}</strong>! Anda telah berhasil bergabung.
                    Silakan mulai dengan membuat laporan atau melihat galeri barang.
                </p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('user.form.laporan') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg text-sm transition">
                        Buat Laporan
                    </a>
                    <a href="{{ route('user.galeri') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-1.5 rounded-lg text-sm transition">
                        Lihat Galeri
                    </a>
                    <a href="{{ route('user.panduan') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded-lg text-sm transition">
                        Baca Panduan
                    </a>
                </div>
            </div>
            <button onclick="closeWelcomeBanner()" class="text-gray-400 hover:text-gray-600 transition flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    @endif

    <!-- PERINGATAN KADALUARSA -->
    @if(isset($laporanAkanKadaluarsa) && $laporanAkanKadaluarsa->count() > 0)
    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-4 rounded-r-lg">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div class="w-full">
                <p class="font-semibold text-yellow-700 text-sm">Peringatan Kadaluarsa</p>
                <p class="text-sm text-yellow-600">
                    Laporan Anda akan segera kadaluarsa dalam beberapa hari:
                </p>
                <ul class="text-sm text-yellow-600 list-disc list-inside mt-1 space-y-1">
                    @foreach($laporanAkanKadaluarsa as $item)
                        <li>
                            <a href="{{ route('user.detail', $item->laporan_id) }}" class="underline hover:text-yellow-800">
                                {{ $item->nama_barang }}
                            </a>
                            <span class="text-xs text-yellow-500">
                                (akan kadaluarsa dalam {{ 30 - \Carbon\Carbon::parse($item->created_at)->diffInDays(now()) }} hari)
                            </span>
                        </li>
                    @endforeach
                </ul>
                <p class="text-xs text-yellow-500 mt-2">
                    Segera ambil barang di Pos Satpam sebelum kadaluarsa.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- PENGUMUMAN -->
    @if(isset($pengumuman) && $pengumuman->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-4 md:mb-6">
        <div class="px-3 md:px-6 py-2.5 md:py-4 border-b border-gray-100 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 md:w-5 md:h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6 3 3 0 000 6z"/>
                </svg>
                <h3 class="font-bold text-gray-800 text-sm md:text-base">Pengumuman</h3>
            </div>
            <a href="{{ route('user.pengumuman') }}" class="text-blue-500 hover:text-blue-700 text-xs md:text-sm flex items-center gap-1 transition-all hover:gap-2">
                Lihat Semua
                <svg class="w-3 md:w-4 h-3 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="p-3 md:p-4 divide-y divide-gray-100">
            @foreach($pengumuman as $item)
            <a href="{{ route('user.pengumuman') }}" 
               class="block py-2.5 md:py-3 first:pt-0 last:pb-0 hover:translate-x-1 transition-transform duration-200 cursor-pointer">
                <p class="font-medium text-gray-800 text-xs md:text-sm hover:text-blue-600">{{ $item->judul }}</p>
                <p class="text-[10px] md:text-xs text-gray-500 mt-0.5">{{ Str::limit($item->isi, 120) }}</p>
                <p class="text-[9px] md:text-xs text-gray-400 mt-0.5">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- STATISTIK -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 md:gap-4 mb-4 md:mb-6">
        <div class="bg-white rounded-xl shadow-sm border-l-4 border-green-500 p-3 md:p-4 card-hover">
            <div>
                <p class="text-[9px] md:text-[10px] text-gray-500 uppercase tracking-wider font-medium">Terverifikasi</p>
                <p class="text-xl md:text-2xl font-bold text-green-600 mt-0.5">{{ $laporanDisetujui }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border-l-4 border-yellow-500 p-3 md:p-4 card-hover">
            <div>
                <p class="text-[9px] md:text-[10px] text-gray-500 uppercase tracking-wider font-medium">Total Klaim</p>
                <p class="text-xl md:text-2xl font-bold text-yellow-600 mt-0.5">{{ $totalKlaim }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border-l-4 border-purple-500 p-3 md:p-4 card-hover">
            <div>
                <p class="text-[9px] md:text-[10px] text-gray-500 uppercase tracking-wider font-medium">Menunggu</p>
                <p class="text-xl md:text-2xl font-bold text-purple-600 mt-0.5">{{ $menunggu }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border-l-4 border-blue-500 p-3 md:p-4 card-hover">
            <div>
                <p class="text-[9px] md:text-[10px] text-gray-500 uppercase tracking-wider font-medium">Total Laporan</p>
                <p class="text-xl md:text-2xl font-bold text-blue-600 mt-0.5">{{ $totalLaporan }}</p>
            </div>
        </div>
    </div>

    <!-- PANDUAN SINGKAT -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4 mb-4 md:mb-6">
        <div class="bg-blue-50 rounded-xl p-3 md:p-4 border border-blue-100">
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 md:w-5 md:h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <div>
                    <h4 class="font-semibold text-blue-800 text-xs md:text-sm">Menemukan Barang?</h4>
                    <p class="text-[10px] md:text-xs text-blue-600 mt-0.5">
                        <a href="{{ route('user.form.laporan') }}" class="font-semibold underline hover:text-blue-800">Laporkan</a> sebagai temuan, lalu serahkan ke Pos Satpam.
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-green-50 rounded-xl p-3 md:p-4 border border-green-100">
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 md:w-5 md:h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <h4 class="font-semibold text-green-800 text-xs md:text-sm">Kehilangan Barang?</h4>
                    <p class="text-[10px] md:text-xs text-green-600 mt-0.5">
                        Cek <a href="{{ route('user.galeri') }}" class="font-semibold underline hover:text-green-800">Galeri</a> atau 
                        <a href="{{ route('user.form.laporan') }}" class="font-semibold underline hover:text-green-800">laporkan</a> sebagai hilang.
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-purple-50 rounded-xl p-3 md:p-4 border border-purple-100">
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 md:w-5 md:h-5 text-purple-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <div>
                    <h4 class="font-semibold text-purple-800 text-xs md:text-sm">Surat Pernyataan</h4>
                    <p class="text-[10px] md:text-xs text-purple-600 mt-0.5">
                        Download surat pernyataan dari menu 
                        <a href="{{ route('user.riwayat.arsip', ['tab' => 'laporan']) }}" class="font-semibold underline hover:text-purple-800">Riwayat Laporan & Klaim</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- LAPORAN TERBARU -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-3 md:px-6 py-2.5 md:py-4 border-b border-gray-100 flex justify-between items-center flex-wrap gap-2">
            <div>
                <h3 class="font-bold text-gray-800 text-sm md:text-base">Laporan Terbaru Anda</h3>
                <p class="text-[10px] md:text-xs text-gray-500">Daftar laporan yang baru Anda buat</p>
            </div>
            <a href="{{ route('user.riwayat.arsip', ['tab' => 'laporan']) }}" class="text-xs md:text-sm text-blue-500 hover:text-blue-700 font-medium">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-[10px] md:text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-gray-500 text-[9px] md:text-xs uppercase tracking-wider border-b">
                        <th class="px-2 md:px-5 py-2 md:py-3 text-left font-semibold">No</th>
                        <th class="px-2 md:px-5 py-2 md:py-3 text-left font-semibold">Nama Barang</th>
                        <th class="px-2 md:px-5 py-2 md:py-3 text-left font-semibold">Tipe</th>
                        <th class="px-2 md:px-5 py-2 md:py-3 text-left font-semibold hidden sm:table-cell">Tanggal</th>
                        <th class="px-2 md:px-5 py-2 md:py-3 text-left font-semibold">Status</th>
                        <th class="px-2 md:px-5 py-2 md:py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @forelse($laporanTerbaru as $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-2 md:px-5 py-2 md:py-3 text-center text-gray-500">{{ $no }}</td>
                        <td class="px-2 md:px-5 py-2 md:py-3 font-medium text-gray-800">{{ $item->nama_barang }}</td>
                        <td class="px-2 md:px-5 py-2 md:py-3">
                            @if($item->tipe_laporan == 'hilang')
                                <span class="text-red-500 font-medium">Hilang</span>
                            @else
                                <span class="text-green-500 font-medium">Ditemukan</span>
                            @endif
                        </td>
                        <td class="px-2 md:px-5 py-2 md:py-3 text-gray-500 hidden sm:table-cell">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>
                        <td class="px-2 md:px-5 py-2 md:py-3">
                            @if($item->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 text-[8px] md:text-[10px] px-1.5 md:px-2.5 py-0.5 rounded-full font-medium">Menunggu</span>
                            @elseif($item->status == 'verified')
                                <span class="bg-green-100 text-green-700 text-[8px] md:text-[10px] px-1.5 md:px-2.5 py-0.5 rounded-full font-medium">Terverifikasi</span>
                            @elseif($item->status == 'ditolak')
                                <span class="bg-red-100 text-red-700 text-[8px] md:text-[10px] px-1.5 md:px-2.5 py-0.5 rounded-full font-medium">Ditolak</span>
                            @elseif($item->status == 'closed')
                                @php
                                    $isKadaluarsa = str_contains($item->catatan_admin ?? '', 'otomatis diarsipkan');
                                    $isDiambil = str_contains($item->catatan_admin ?? '', 'sudah diambil');
                                @endphp
                                @if($isKadaluarsa)
                                    <span class="bg-gray-200 text-gray-600 text-[8px] md:text-[10px] px-1.5 md:px-2.5 py-0.5 rounded-full font-medium">Kadaluarsa</span>
                                @elseif($isDiambil)
                                    <span class="bg-gray-200 text-green-600 text-[8px] md:text-[10px] px-1.5 md:px-2.5 py-0.5 rounded-full font-medium">Selesai Diambil</span>
                                @else
                                    <span class="bg-gray-200 text-gray-600 text-[8px] md:text-[10px] px-1.5 md:px-2.5 py-0.5 rounded-full font-medium">Selesai</span>
                                @endif
                            @endif
                        </td>
                        <td class="px-2 md:px-5 py-2 md:py-3 text-center whitespace-nowrap">
                            <!-- TOMBOL DETAIL -->
                            <a href="{{ route('user.detail', $item->laporan_id) }}" class="text-blue-500 hover:text-blue-700 font-medium">Detail</a>
                            
                            <!-- TOMBOL EDIT - HANYA PENDING & DITOLAK -->
                            @if($item->status == 'pending' || $item->status == 'ditolak')
                                <span class="text-gray-300 mx-0.5">|</span>
                                <a href="{{ route('user.edit.laporan', $item->laporan_id) }}" class="text-yellow-500 hover:text-yellow-700 font-medium">Edit</a>
                            @endif
                            
                            <!-- TOMBOL PDF SURAT PERNYATAAN - HANYA UNTUK TERVERIFIKASI HILANG -->
                            @if($item->status == 'verified' && $item->tipe_laporan == 'hilang')
                                <span class="text-gray-300 mx-0.5">|</span>
                                <a href="{{ route('user.download.pernyataan', $item->laporan_id) }}" target="_blank" class="text-purple-500 hover:text-purple-700 font-medium">PDF</a>
                            @endif
                        </td>
                    </tr>
                    @php $no++; @endphp
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 md:py-10 text-gray-400 text-xs md:text-sm">Belum ada laporan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function closeWelcomeBanner() {
        var banner = document.getElementById('welcomeBanner');
        if (banner) {
            banner.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            banner.style.opacity = '0';
            banner.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                banner.style.display = 'none';
            }, 500);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var banner = document.getElementById('welcomeBanner');
        if (banner) {
            setTimeout(function() {
                closeWelcomeBanner();
            }, 3000);
        }
    });
</script>
@endsection