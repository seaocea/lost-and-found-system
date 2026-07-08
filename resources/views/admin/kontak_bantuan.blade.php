@extends('layouts.admin')

@section('title', 'Kontak & Bantuan - Admin')
@section('page_title', 'Kontak & Bantuan')

@section('content')
<div class="fade-in-up">

    <!-- ====== TOMBOL KEMBALI ====== -->
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- ====== ALERT ====== -->
    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4 text-sm flex items-center justify-between">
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
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 text-sm flex items-center justify-between">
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

    <!-- ====== INFORMASI POS SATPAM ====== -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-200 mb-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center shadow-md">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Informasi Pos Satpam</h3>
                <p class="text-sm text-gray-500">Lokasi dan kontak satpam Lost & Found</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white/80 rounded-lg p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    <span class="font-semibold text-gray-700 text-sm">Lokasi</span>
                </div>
                <p class="text-sm text-gray-600">Pos Satpam - Depan Gerbang Utama</p>
                <p class="text-xs text-gray-400">Politeknik Negeri Bengkalis</p>
            </div>

            <div class="bg-white/80 rounded-lg p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-semibold text-gray-700 text-sm">Jam Operasional</span>
                </div>
                <p class="text-sm text-gray-600 font-medium">24 Jam</p>
                <p class="text-xs text-gray-400">Setiap hari, termasuk hari libur</p>
            </div>

            <div class="bg-white/80 rounded-lg p-4 border border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-semibold text-gray-700 text-sm">Kontak</span>
                </div>
                <p class="text-sm text-gray-600">
                    <a href="https://wa.me/6283830761955" target="_blank" class="text-green-600 hover:text-green-800 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        0838-3076-1955
                    </a>
                </p>
                <p class="text-xs text-gray-400">WhatsApp</p>
            </div>
        </div>

        <div class="mt-4 p-3 bg-yellow-50 border-l-4 border-yellow-500 rounded-r-lg">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-yellow-700">Informasi Penting</p>
                    <ul class="text-sm text-yellow-600 space-y-1 mt-1">
                        <li>• Pos satpam buka 24 jam untuk melayani pengambilan dan penerimaan barang.</li>
                        <li>• Satpam melakukan patroli secara berkala untuk keamanan kampus.</li>
                        <li>• Jika pos sedang kosong, satpam sedang patroli. Hubungi nomor WhatsApp di atas.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ====== PANDUAN PENGGUNAAN ADMIN ====== -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="font-bold text-lg mb-4">Panduan Penggunaan Admin Panel</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">1</span>
                <p>Dashboard menampilkan statistik keseluruhan laporan</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">2</span>
                <p>Grafik aktivitas dapat dilihat per minggu/bulan/tahun</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">3</span>
                <p>Laporan dapat diverifikasi, ditolak, atau diedit</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">4</span>
                <p>Fitur cocokologi membantu mencocokkan laporan hilang dan temuan</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">5</span>
                <p>Klaim barang dapat disetujui, ditolak, atau dibatalkan</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">6</span>
                <p>Pengumuman publik akan tampil di halaman beranda user</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">7</span>
                <p>Pastikan barang yang diklaim sesuai sebelum konfirmasi ambil</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">8</span>
                <p>Hubungi satpam via WhatsApp jika ada kendala di lapangan</p>
            </div>
        </div>
    </div>

    <!-- ====== PESAN MASUK ====== -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between items-center flex-wrap gap-3">
            <div>
                <h3 class="font-bold text-gray-800">Pesan & Saran dari Pengguna</h3>
                <p class="text-sm text-gray-500">
                    @if(request()->has('search') && request('search') != '')
                        Hasil pencarian: "{{ request('search') }}"
                    @elseif(request()->has('lihat_semua') && request('lihat_semua') == '1')
                        Menampilkan semua pesan ({{ $pesan->total() }} pesan)
                    @else
                        Menampilkan pesan terbaru dari {{ $pesan->total() }} pesan
                    @endif
                </p>
            </div>
            <div class="flex gap-2 flex-wrap">
                @if(!request()->has('lihat_semua') || request('lihat_semua') != '1')
                <a href="{{ route('admin.kontak.bantuan', ['lihat_semua' => 1] + (request()->has('search') ? ['search' => request('search')] : [])) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                    Lihat Semua
                </a>
                @else
                <a href="{{ route('admin.kontak.bantuan') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                    Tampilkan 2 Terbaru
                </a>
                @endif
                <form method="GET" class="flex gap-2" onsubmit="return true;">
                    @if(request()->has('lihat_semua'))
                    <input type="hidden" name="lihat_semua" value="{{ request('lihat_semua') }}">
                    @endif
                    <input type="text" name="search" placeholder="Cari nama atau pesan..." value="{{ request('search') }}" 
                           class="border rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 w-40 md:w-56">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-sm transition">Cari</button>
                    <a href="{{ route('admin.kontak.bantuan') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-sm transition">Reset</a>
                </form>
            </div>
        </div>

        <div class="divide-y">
            @php
                // Jika ada search atau lihat_semua = 1, tampilkan semua, else tampilkan 2 terbaru
                $isSearch = request()->has('search') && request('search') != '';
                $isLihatSemua = request()->has('lihat_semua') && request('lihat_semua') == 1;
                
                $pesanDisplay = ($isSearch || $isLihatSemua) ? $pesan : $pesan->take(2);
            @endphp

            @forelse($pesanDisplay as $item)
            <div class="p-4 hover:bg-gray-50 transition cursor-pointer group" onclick="showDetailPesan({{ $item->id }})">
                <div class="flex justify-between items-start">
                    <div class="flex-1 min-w-0">
                        <!-- BARIS 1: Nama + Status + Tanggal -->
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="font-semibold text-gray-800 text-sm">{{ $item->nama }}</p>
                            <p class="text-xs text-gray-400 truncate max-w-[150px]">{{ $item->kontak ?? $item->email ?? '-' }}</p>
                            @if(!$item->is_read)
                            <span class="bg-red-100 text-red-600 text-[10px] px-2 py-0.5 rounded-full font-medium">Baru</span>
                            @endif
                            <span class="text-xs text-gray-400 ml-auto">{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</span>
                        </div>

                        <!-- BARIS 2: Isi Pesan (1 baris, di-truncate) -->
                        <p class="text-gray-600 text-sm truncate mt-1">{{ Str::limit($item->pesan, 80) }}</p>

                        <!-- LINK AKSI (hover muncul) -->
                        <div class="flex items-center gap-3 mt-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                            @if(!$item->is_read)
                            <a href="{{ route('admin.baca.pesan', $item->id) }}" 
                               onclick="event.stopPropagation();" 
                               class="text-blue-500 hover:text-blue-700 text-xs transition">
                                Tandai Dibaca
                            </a>
                            <span class="text-gray-300 text-xs">|</span>
                            @endif
                            <a href="{{ route('admin.hapus.pesan', $item->id) }}" 
                               onclick="event.stopPropagation(); return confirm('Yakin ingin menghapus pesan ini?')" 
                               class="text-red-500 hover:text-red-700 text-xs transition">
                                Hapus
                            </a>
                            <span class="text-gray-300 text-xs">|</span>
                            <span class="text-blue-500 text-xs hover:text-blue-700 cursor-pointer" onclick="event.stopPropagation(); showDetailPesan({{ $item->id }})">
                                Detail
                            </span>
                        </div>
                    </div>
                    <!-- IKON PANAH -->
                    <div class="ml-3 text-gray-300 group-hover:text-blue-500 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-10 text-center text-gray-400">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                @if(request()->has('search') && request('search') != '')
                    <p>Tidak ada pesan yang sesuai dengan pencarian "{{ request('search') }}"</p>
                @else
                    <p>Belum ada pesan masuk</p>
                @endif
            </div>
            @endforelse

            <!-- TAMPILKAN INFORMASI SISA PESAN (jika tidak lihat semua dan tidak search) -->
            @if(!$isSearch && !$isLihatSemua && $pesan->total() > 2)
            <div class="p-4 bg-gray-50 text-center">
                <p class="text-sm text-gray-500">
                    Masih ada <strong class="text-blue-600">{{ $pesan->total() - 2 }}</strong> pesan lainnya. 
                    <a href="{{ route('admin.kontak.bantuan', ['lihat_semua' => 1]) }}" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Semua →</a>
                </p>
            </div>
            @endif
        </div>

        <!-- PAGINATION (hanya tampil jika lihat_semua = 1 atau search) -->
        @if($isSearch || $isLihatSemua)
        <div class="px-4 py-3 border-t">
            {{ $pesan->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>

<!-- ====== MODAL DETAIL PESAN ====== -->
<div id="modalDetailPesan" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full mx-4 p-6 scale-in">
        <div class="flex justify-between items-start mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800" id="modalPesanJudul">Detail Pesan</h3>
                    <p class="text-xs text-gray-500" id="modalPesanTanggal"></p>
                </div>
            </div>
            <button onclick="closeDetailPesan()" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="mb-4 space-y-3">
            <div class="grid grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg">
                <div>
                    <p class="text-xs text-gray-400 font-medium">Nama</p>
                    <p class="text-sm font-semibold text-gray-800" id="modalPesanNama">-</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-medium">Kontak</p>
                    <p class="text-sm font-semibold text-gray-800" id="modalPesanKontak">-</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-medium">Status</p>
                    <p id="modalPesanStatus">-</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-medium">Dikirim</p>
                    <p class="text-sm font-semibold text-gray-800" id="modalPesanWaktu">-</p>
                </div>
            </div>

            <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                <p class="text-xs text-gray-400 font-medium mb-2">Isi Pesan</p>
                <p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed" id="modalPesanIsi"></p>
            </div>
        </div>

        <div class="flex gap-3">
            <button onclick="closeDetailPesan()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
    .fade-in-up { animation: fadeInUp 0.5s ease forwards; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .scale-in { animation: scaleIn 0.3s ease forwards; }
    .truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>

<script>
    // ===== DETAIL PESAN (AJAX) =====
    function showDetailPesan(id) {
        const modal = document.getElementById('modalDetailPesan');
        
        // Tampilkan loading
        document.getElementById('modalPesanNama').textContent = 'Memuat...';
        document.getElementById('modalPesanKontak').textContent = 'Memuat...';
        document.getElementById('modalPesanIsi').textContent = 'Memuat data...';
        document.getElementById('modalPesanStatus').innerHTML = '<span class="text-gray-400">Memuat...</span>';
        document.getElementById('modalPesanTanggal').textContent = 'Memuat...';
        document.getElementById('modalPesanWaktu').textContent = 'Memuat...';
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        fetch('/admin/kontak/detail/' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalPesanNama').textContent = data.nama || '-';
                document.getElementById('modalPesanKontak').textContent = data.kontak || data.email || '-';
                document.getElementById('modalPesanIsi').textContent = data.pesan || 'Tidak ada isi pesan.';
                document.getElementById('modalPesanTanggal').textContent = data.created_at ? 'Dikirim: ' + new Date(data.created_at).toLocaleString('id-ID') : '-';
                document.getElementById('modalPesanWaktu').textContent = data.created_at ? new Date(data.created_at).toLocaleString('id-ID') : '-';
                
                if (data.is_read) {
                    document.getElementById('modalPesanStatus').innerHTML = '<span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full">Sudah Dibaca</span>';
                } else {
                    document.getElementById('modalPesanStatus').innerHTML = '<span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full">Belum Dibaca</span>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('modalPesanNama').textContent = 'Gagal memuat data';
                document.getElementById('modalPesanIsi').textContent = 'Terjadi kesalahan saat memuat detail pesan.';
            });
    }

    function closeDetailPesan() {
        const modal = document.getElementById('modalDetailPesan');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // ===== TUTUP MODAL KETIKA KLIK LUAR =====
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('modalDetailPesan');
        if (e.target === modal) {
            closeDetailPesan();
        }
    });
</script>
@endsection