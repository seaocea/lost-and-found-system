@extends('layouts.app')

@section('title', $pengumuman->judul . ' - Lost & Found Polbeng')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6 md:py-8 fade-in-up">
    
    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">
        <div class="flex flex-wrap items-center gap-2 mb-3">
            @if($pengumuman->tipe == 'peringatan')
                <span class="bg-red-100 text-red-600 text-xs px-2 py-0.5 rounded-full">Peringatan</span>
            @elseif($pengumuman->tipe == 'baru')
                <span class="bg-green-100 text-green-600 text-xs px-2 py-0.5 rounded-full">Baru</span>
            @else
                <span class="bg-blue-100 text-blue-600 text-xs px-2 py-0.5 rounded-full">Info</span>
            @endif
            <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($pengumuman->created_at)->format('d M Y H:i') }}</span>
        </div>

        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">{{ $pengumuman->judul }}</h1>
        
        <div class="prose prose-sm md:prose-base max-w-none text-gray-700 leading-relaxed">
            {!! nl2br(e($pengumuman->isi)) !!}
        </div>

        <div class="mt-6 pt-4 border-t border-gray-200 text-sm text-gray-400">
            Dipublikasikan pada {{ \Carbon\Carbon::parse($pengumuman->created_at)->format('d F Y H:i') }}
        </div>
    </div>
</div>
@endsection