@extends('layouts.user')

@section('title', 'Pengumuman')
@section('page_title', 'Pengumuman')

@section('content')
<div class="max-w-4xl mx-auto fade-in-up">
    
    <!-- ====== TOMBOL KEMBALI ====== -->
    <div class="mb-4">
        <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <h1 class="text-xl md:text-2xl font-bold text-gray-800 mb-2">Pengumuman</h1>
    <p class="text-xs md:text-sm text-gray-500 mb-6">Daftar pengumuman terbaru dari sistem Lost and Found Polbeng</p>

    @if($pengumuman->count() > 0)
        <div class="space-y-3 md:space-y-4" id="accordionPengumuman">
            @foreach($pengumuman as $index => $item)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-300">
                <!-- Header / Judul (bisa diklik) -->
                <div class="p-4 md:p-5 cursor-pointer hover:bg-gray-50 transition-all duration-200 flex justify-between items-center" 
                     onclick="togglePengumuman({{ $index }})">
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            @if($item->tipe == 'peringatan')
                                <span class="bg-red-100 text-red-600 text-[10px] md:text-xs px-2 py-0.5 rounded-full">Peringatan</span>
                            @elseif($item->tipe == 'baru')
                                <span class="bg-green-100 text-green-600 text-[10px] md:text-xs px-2 py-0.5 rounded-full">Baru</span>
                            @else
                                <span class="bg-blue-100 text-blue-600 text-[10px] md:text-xs px-2 py-0.5 rounded-full">Info</span>
                            @endif
                            <span class="text-[10px] md:text-xs text-gray-400">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i') }}</span>
                        </div>
                        <h3 class="font-bold text-gray-800 text-sm md:text-base">{{ $item->judul }}</h3>
                        <p class="text-gray-500 text-xs md:text-sm mt-1 line-clamp-2">{{ Str::limit($item->isi, 100) }}</p>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                        <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" id="iconPengumuman{{ $index }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Body / Isi (expand/collapse) -->
                <div id="bodyPengumuman{{ $index }}" class="hidden border-t border-gray-100 p-4 md:p-5 bg-gray-50">
                    <div class="text-gray-700 text-sm md:text-base leading-relaxed whitespace-pre-wrap">
                        {{ $item->isi }}
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-200 text-[10px] md:text-xs text-gray-400">
                        Dipublikasikan pada {{ \Carbon\Carbon::parse($item->created_at)->format('d F Y H:i') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $pengumuman->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border p-8 md:p-12 text-center text-gray-400">
            <svg class="w-12 md:w-16 h-12 md:h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6 3 3 0 000 6z"/>
            </svg>
            <p class="text-sm md:text-base">Belum ada pengumuman</p>
        </div>
    @endif
</div>

<script>
    function togglePengumuman(index) {
        const body = document.getElementById('bodyPengumuman' + index);
        const icon = document.getElementById('iconPengumuman' + index);
        
        // Tutup semua yang lain (opsional, biar cuma 1 yang terbuka)
        // document.querySelectorAll('[id^="bodyPengumuman"]').forEach(function(el) {
        //     if (el.id !== 'bodyPengumuman' + index) {
        //         el.classList.add('hidden');
        //         const idx = el.id.replace('bodyPengumuman', '');
        //         const ic = document.getElementById('iconPengumuman' + idx);
        //         if (ic) ic.classList.remove('rotate-180');
        //     }
        // });
        
        body.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>

<style>
    .rotate-180 {
        transform: rotate(180deg);
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection