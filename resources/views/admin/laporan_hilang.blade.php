@extends('layouts.admin')

@section('title', 'Laporan Penemuan')
@section('page_title', 'Laporan Penemuan')

@section('content')
<div class="fade-in-up">

    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mb-4">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-semibold text-blue-700 text-sm">Informasi</p>
                <p class="text-sm text-blue-600">
                    Menampilkan laporan temuan yang masih aktif (belum selesai). 
                    Laporan yang sudah selesai (Closed) otomatis masuk ke <a href="{{ route('admin.riwayat.arsip') }}" class="underline font-medium">Riwayat dan Arsip</a>.
                </p>
            </div>
        </div>
    </div>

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

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">
        <div class="bg-white rounded-xl shadow-sm border-l-4 border-green-500 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Barang Temuan Aktif</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $laporan->total() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border-l-4 border-blue-500 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Terverifikasi</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ $laporan->where('status','verified')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border-l-4 border-yellow-500 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Menunggu Verifikasi</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $laporan->where('status','pending')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border-l-4 border-purple-500 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Menunggu Diambil</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1">{{ $laporan->where('status','menunggu_pengambilan')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" placeholder="Cari nama barang / pelapor..." value="{{ request('search') }}" class="flex-1 border rounded-lg px-3 py-2 text-sm">
            <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="menunggu_pengambilan" {{ request('status') == 'menunggu_pengambilan' ? 'selected' : '' }}>Menunggu Diambil</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Cari</button>
            <a href="{{ route('admin.laporan.temuan') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-gray-600 text-xs uppercase border-b">
                        <th class="px-5 py-3 text-left">No</th>
                        <th class="px-5 py-3 text-left">Pelapor</th>
                        <th class="px-5 py-3 text-left">Nama Barang</th>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Lokasi</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = ($laporan->currentPage() - 1) * $laporan->perPage() + 1; @endphp
                    @forelse($laporan as $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-center text-gray-500">{{ $no }}</td>
                        <td class="px-5 py-3">
                            @if($item->nama_pelapor_manual)
                                {{ $item->nama_pelapor_manual }}
                            @else
                                {{ $item->nama_pelapor ?? '-' }}
                            @endif
                        </td>
                        <td class="px-5 py-3 font-medium">{{ $item->nama_barang }}</td>
                        <td class="px-5 py-3">{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d/m/Y') }}</td>
                        <td class="px-5 py-3">{{ DB::table('lokasi')->where('lokasi_id', $item->lokasi_id)->value('nama_lokasi') ?? '-' }}</td>
                        <td class="px-5 py-3">
                            @if($item->status == 'pending')
                                <span class="badge-status badge-pending">Menunggu Verifikasi</span>
                            @elseif($item->status == 'verified')
                                <span class="badge-status badge-verified">Terverifikasi</span>
                            @elseif($item->status == 'menunggu_pengambilan')
                                <span class="badge-status badge-menunggu">Menunggu Diambil</span>
                            @elseif($item->status == 'ditolak')
                                <span class="badge-status badge-ditolak">Ditolak</span>
                            @elseif($item->status == 'closed')
                                @php $isKadaluarsa = str_contains($item->catatan_admin ?? '', 'otomatis diarsipkan'); @endphp
                                @if($isKadaluarsa)
                                    <span class="badge-status badge-kadaluarsa">Kadaluarsa</span>
                                @else
                                    <span class="badge-status badge-closed">Selesai</span>
                                @endif
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center">
                            <a href="{{ route('admin.detail', $item->laporan_id) }}" class="text-blue-500 hover:text-blue-700">Detail</a>
                        </td>
                    </tr>
                    @php $no++; @endphp
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-gray-400">Tidak ada data laporan aktif</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t">
            {{ $laporan->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<style>
    /* ====== BADGE STATUS ====== */
     .badge-status {
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
        text-align: center;
        min-width: 110px;
        letter-spacing: 0.3px;
    }
    .badge-pending { background-color: #FCD34D; color: #92400E; }
    .badge-verified { background-color: #6EE7B7; color: #065F46; }
    .badge-menunggu { background-color: #93C5FD; color: #1E3A5F; }
    .badge-closed { background-color: #D1D5DB; color: #374151; }
    .badge-kadaluarsa { background-color: #FDE68A; color: #78350F; }
</style>
@endsection