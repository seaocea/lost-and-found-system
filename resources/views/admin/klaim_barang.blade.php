@extends('layouts.admin')

@section('title', 'Klaim Barang')
@section('page_title', 'Klaim Barang')

@section('content')
<div class="fade-in-up">

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4 flex items-center justify-between">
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
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 flex items-center justify-between">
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

    <!-- TOMBOL KEMBALI -->
    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-xl shadow-sm border-l-4 border-yellow-500 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Menunggu</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $klaim->where('status','pending')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border-l-4 border-blue-500 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Menunggu Diambil</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ $klaim->where('status','disetujui')->whereNull('tanggal_konfirmasi_ambil')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border-l-4 border-green-500 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Selesai Diambil</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $klaim->where('status','disetujui')->whereNotNull('tanggal_konfirmasi_ambil')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- SEARCH & FILTER -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" placeholder="Cari nama pengklaim / nama barang..." value="{{ request('search') }}" class="flex-1 border rounded-lg px-3 py-2 text-sm">
            <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Menunggu Diambil</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai Diambil</option>
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">Cari</button>
            <a href="{{ route('admin.klaim.barang') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition">Reset</a>
        </form>
    </div>

    <!-- TABEL KLAIM -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-gray-600 text-xs uppercase border-b">
                        <th class="px-5 py-3 text-left w-12">No</th>
                        <th class="px-5 py-3 text-left">Pengklaim</th>
                        <th class="px-5 py-3 text-left">Nama Barang</th>
                        <th class="px-5 py-3 text-left">Tanggal Klaim</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = ($klaim->currentPage() - 1) * $klaim->perPage() + 1; @endphp
                    @forelse($klaim as $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-center text-gray-500">{{ $no }}</td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-800">{{ $item->nama_pengklaim ?? '-' }}</div>
                            <div class="text-xs text-gray-400">{{ $item->nomor_hp ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-800">{{ $item->nama_barang }}</div>
                            <div class="text-xs text-gray-400">{{ $item->tipe_laporan == 'hilang' ? 'Hilang' : 'Temuan' }}</div>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3">
                            @if($item->status == 'pending')
                                <span class="badge-status badge-pending">Menunggu Verifikasi</span>
                            @elseif($item->status == 'disetujui')
                                @if($item->tanggal_konfirmasi_ambil)
                                    <span class="badge-status badge-closed">Selesai Diambil</span>
                                @else
                                    <span class="badge-status badge-menunggu">Menunggu Diambil</span>
                                @endif
                            @else
                                <span class="badge-status badge-ditolak">Ditolak</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center">
                            <a href="{{ route('admin.detail.klaim', $item->klaim_id) }}" class="text-blue-500 hover:text-blue-700">Detail</a>
                            <!-- TOMBOL HAPUS KLAIM -->
                            @if($item->status == 'pending' || $item->status == 'ditolak')
                                <span class="text-gray-300 mx-1">|</span>
                                <a href="{{ route('admin.hapus.klaim', $item->klaim_id) }}" 
                                   onclick="return confirm('Yakin ingin menghapus klaim ini? Tindakan ini tidak dapat dibatalkan!')"
                                   class="text-red-500 hover:text-red-700 font-medium">Hapus</a>
                            @endif
                        </td>
                    </tr>
                    @php $no++; @endphp
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-gray-400">Tidak ada data klaim</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t">
            {{ $klaim->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<style>
    .badge-status {
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        text-align: center;
        min-width: 120px;
    }
    .badge-pending { background-color: #FCD34D; color: #92400E; }
    .badge-verified { background-color: #6EE7B7; color: #065F46; }
    .badge-menunggu { background-color: #93C5FD; color: #1E3A5F; }
    .badge-ditolak { background-color: #FCA5A5; color: #7F1D1D; }
    .badge-closed { background-color: #D1D5DB; color: #374151; }
    .badge-kadaluarsa { background-color: #FDE68A; color: #78350F; }
</style>
@endsection