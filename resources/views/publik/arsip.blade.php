@extends('layouts.app')

@section('title', 'Arsip - Lost & Found Polbeng')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-4 md:py-6 fade-in-up">

    <!-- Header -->
    <div class="mb-4 md:mb-6">
        <h1 class="text-xl md:text-2xl font-bold bg-gradient-to-r from-gray-700 to-gray-500 bg-clip-text text-transparent">Arsip Laporan</h1>
        <p class="text-xs md:text-sm text-gray-500">Daftar laporan yang sudah selesai dan tidak dapat diklaim</p>
    </div>

    <!-- STATISTIK ARSIP -->
    <div class="grid grid-cols-3 gap-3 md:gap-5 px-4 md:px-12 mt-4 md:mt-6">
        <div class="bg-white rounded-xl shadow-md p-3 md:p-5 text-center card-hover transition-all duration-300 hover:shadow-lg border border-gray-200">
            <div class="flex flex-col items-center">
                <svg class="w-6 md:w-8 h-6 md:h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <p class="text-xs md:text-sm text-gray-500 mt-1 font-medium">Hilang</p>
                <p class="text-xl md:text-3xl font-bold text-red-500">{{ $statistik['hilang'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-3 md:p-5 text-center card-hover transition-all duration-300 hover:shadow-lg border border-gray-200">
            <div class="flex flex-col items-center">
                <svg class="w-6 md:w-8 h-6 md:h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs md:text-sm text-gray-500 mt-1 font-medium">Ditemukan</p>
                <p class="text-xl md:text-3xl font-bold text-green-600">{{ $statistik['temuan'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-3 md:p-5 text-center card-hover transition-all duration-300 hover:shadow-lg border border-gray-200">
            <div class="flex flex-col items-center">
                <svg class="w-6 md:w-8 h-6 md:h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-xs md:text-sm text-gray-500 mt-1 font-medium">Total</p>
                <p class="text-xl md:text-3xl font-bold text-blue-600">{{ $statistik['total'] }}</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-3 md:p-4 mt-4 md:mt-6 mb-4 md:mb-6">
        <form method="GET" class="flex flex-wrap gap-2 md:gap-3">
            <input type="text" name="search" placeholder="Cari nama barang / pelapor..." value="{{ request('search') }}" 
                   class="flex-1 min-w-[150px] border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm focus:ring-2 focus:ring-blue-500">
            <select name="tahun" class="border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm">
                <option value="">Semua Tahun</option>
                @foreach($tahunTersedia as $thn)
                    <option value="{{ $thn }}" {{ request('tahun') == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                @endforeach
            </select>
            <select name="jenis" class="border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm">
                <option value="">Semua Jenis</option>
                <option value="hilang" {{ request('jenis') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                <option value="ditemukan" {{ request('jenis') == 'ditemukan' ? 'selected' : '' }}>Ditemukan</option>
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm transition">Cari</button>
            <a href="{{ route('arsip') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm transition">Reset</a>
        </form>
        
        @if(request('search') || request('tahun') || request('jenis'))
        <div class="mt-2 text-xs text-gray-500">
            Filter aktif: 
            @if(request('search')) <span class="font-medium text-blue-600">"{{ request('search') }}"</span> @endif
            @if(request('tahun')) <span class="font-medium text-blue-600">Tahun {{ request('tahun') }}</span> @endif
            @if(request('jenis')) <span class="font-medium text-blue-600">{{ request('jenis') == 'hilang' ? 'Hilang' : 'Ditemukan' }}</span> @endif
            <a href="{{ route('arsip') }}" class="text-red-500 hover:underline ml-1">Hapus filter</a>
        </div>
        @endif
    </div>

    <!-- Grid Arsip -->
    @if($arsipBarang->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach($arsipBarang as $item)
            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:border-gray-300">
                <a href="{{ route('barang.detail', $item->laporan_id) }}">
                    @if($item->foto_barang)
                        <div class="overflow-hidden h-32 md:h-44 relative">
                            @php
                                $firstFile = explode('|', $item->foto_barang)[0];
                                $isVideo = str_contains($firstFile, '.mp4') || str_contains($firstFile, '.mov') || str_contains($firstFile, '.avi');
                            @endphp
                            @if($isVideo)
                                <video src="{{ asset('storage/'.$firstFile) }}" class="w-full h-32 md:h-44 object-cover"></video>
                            @else
                                <img src="{{ asset('storage/'.$firstFile) }}" class="w-full h-32 md:h-44 object-cover" alt="{{ $item->nama_barang }}">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        </div>
                    @else
                        <div class="w-full h-32 md:h-44 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative">
                            <svg class="w-10 md:w-14 h-10 md:h-14 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    @endif
                    <!-- ===== ICON ARSIP DIHAPUS ===== -->
                </a>
                <div class="p-3 md:p-4">
                    <div class="flex justify-between items-start mb-1">
                        <a href="{{ route('barang.detail', $item->laporan_id) }}" class="font-semibold text-gray-800 hover:text-blue-600 transition text-sm md:text-base line-clamp-1">
                            {{ $item->nama_barang }}
                        </a>
                        <!-- ===== BADGE ARSIP DI SINI JUGA DIHAPUS ===== -->
                    </div>
                    
                    <!-- Status Arsip -->
                    @php
                        $isKadaluarsa = str_contains($item->catatan_admin ?? '', 'otomatis diarsipkan');
                        $isDiambil = str_contains($item->catatan_admin ?? '', 'sudah diambil');
                    @endphp
                    
                    <div class="mt-1">
                        @if($isKadaluarsa)
                            <span class="text-xs text-yellow-600 bg-yellow-50 px-2 py-0.5 rounded-full">Kadaluarsa</span>
                            <p class="text-[10px] text-gray-400 mt-0.5">Melewati batas waktu 30 hari</p>
                        @elseif($isDiambil)
                            <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Sudah Diambil</span>
                            <p class="text-[10px] text-gray-400 mt-0.5">Barang sudah diambil oleh pemilik</p>
                        @else
                            <span class="text-xs text-gray-500 bg-gray-50 px-2 py-0.5 rounded-full">Selesai</span>
                        @endif
                    </div>
                    
                    <p class="text-[10px] md:text-xs text-gray-500 line-clamp-2 mt-1">{{ Str::limit($item->deskripsi, 50) }}</p>
                    <div class="mt-2 pt-2 border-t border-gray-100 flex justify-between items-center text-[10px] md:text-xs">
                        <span class="text-gray-400">{{ $item->tipe_laporan == 'hilang' ? 'Hilang' : 'Ditemukan' }}</span>
                        <span class="text-gray-400">{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6 md:mt-8">
            {{ $arsipBarang->appends(request()->query())->links() }}
        </div>
    @else
        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl shadow-sm border border-gray-200 p-10 md:p-16 text-center">
            <svg class="w-16 md:w-20 h-16 md:h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
            </svg>
            <p class="text-gray-500 text-base md:text-lg font-medium">Tidak ada data arsip</p>
            <p class="text-gray-400 text-xs md:text-sm mt-1">
                @if(request('search') || request('tahun') || request('jenis'))
                    Tidak ada arsip yang sesuai dengan filter yang dipilih.
                @else
                    Laporan akan otomatis masuk arsip setelah melewati batas waktu 30 hari.
                @endif
            </p>
        </div>
    @endif
</div>

<style>
    .fade-in-up {
        animation: fadeInUp 0.5s ease forwards;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection