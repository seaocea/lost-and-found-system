@extends('layouts.app')

@section('title', 'Semua Pengumuman - Lost & Found Polbeng')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6 md:py-8 fade-in-up">
    
    <div class="mb-4">
        <a href="{{ route('beranda') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>
    </div>

    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Semua Pengumuman</h1>
    <p class="text-gray-500 text-sm mb-6">Daftar pengumuman terbaru dari sistem Lost and Found Polbeng</p>

    @if($pengumuman->count() > 0)
        <div class="space-y-4">
            @foreach($pengumuman as $item)
            <a href="{{ route('pengumuman.detail', $item->pengumuman_id) }}" 
               class="block bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition-all duration-300 hover:translate-x-1">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    @if($item->tipe == 'peringatan')
                        <span class="bg-red-100 text-red-600 text-xs px-2 py-0.5 rounded-full">Peringatan</span>
                    @elseif($item->tipe == 'baru')
                        <span class="bg-green-100 text-green-600 text-xs px-2 py-0.5 rounded-full">Baru</span>
                    @else
                        <span class="bg-blue-100 text-blue-600 text-xs px-2 py-0.5 rounded-full">Info</span>
                    @endif
                    <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i') }}</span>
                </div>
                <h3 class="font-bold text-gray-800 text-lg">{{ $item->judul }}</h3>
                <p class="text-gray-600 text-sm mt-1">{{ Str::limit($item->isi, 150) }}</p>
                <div class="mt-3 text-blue-500 text-sm flex items-center gap-1">
                    Baca Selengkapnya
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $pengumuman->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border p-10 text-center text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6 3 3 0 000 6z"/>
            </svg>
            <p>Belum ada pengumuman</p>
        </div>
    @endif
</div>
@endsection