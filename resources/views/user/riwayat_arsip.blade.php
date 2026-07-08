@extends('layouts.user')

@section('title', 'Riwayat Laporan & Klaim')
@section('page_title', 'Riwayat Laporan & Klaim')

@section('content')
<div class="fade-in-up">

    <div class="mb-4">
        <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="flex border-b border-gray-200">
            <a href="{{ route('user.riwayat.arsip', ['tab' => 'laporan']) }}" 
               class="flex-1 text-center py-3 px-4 text-sm font-medium transition-all duration-200 {{ $tab == 'laporan' ? 'bg-blue-50 text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Laporan Saya
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">{{ $laporan->total() }}</span>
                </div>
            </a>
            <a href="{{ route('user.riwayat.arsip', ['tab' => 'klaim']) }}" 
               class="flex-1 text-center py-3 px-4 text-sm font-medium transition-all duration-200 {{ $tab == 'klaim' ? 'bg-blue-50 text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Klaim Saya
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">{{ $klaim->total() }}</span>
                </div>
            </a>
        </div>
    </div>

    @if($tab == 'laporan')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100 bg-gray-50">
            <form method="GET" action="{{ route('user.riwayat.arsip') }}" class="flex flex-wrap gap-2 md:gap-3">
                <input type="hidden" name="tab" value="laporan">
                <input type="text" name="search_laporan" placeholder="Cari nama barang atau kategori..." value="{{ request('search_laporan') }}" 
                       class="flex-1 min-w-[150px] border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                
                <select name="jenis_laporan" class="border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="all" {{ request('jenis_laporan') == 'all' ? 'selected' : '' }}>Semua Jenis</option>
                    <option value="hilang" {{ request('jenis_laporan') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                    <option value="ditemukan" {{ request('jenis_laporan') == 'ditemukan' ? 'selected' : '' }}>Ditemukan</option>
                </select>
                
                <select name="kategori_laporan" class="border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="all" {{ request('kategori_laporan') == 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach(\DB::table('kategori_barang')->get() as $kat)
                        <option value="{{ $kat->kategori_id }}" {{ request('kategori_laporan') == $kat->kategori_id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                
                <select name="status_laporan" class="border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="all" {{ request('status_laporan') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ request('status_laporan') == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="verified" {{ request('status_laporan') == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="menunggu_pengambilan" {{ request('status_laporan') == 'menunggu_pengambilan' ? 'selected' : '' }}>Menunggu Diambil</option>
                    <option value="ditolak" {{ request('status_laporan') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="closed" {{ request('status_laporan') == 'closed' ? 'selected' : '' }}>Selesai / Kadaluarsa</option>
                </select>
                
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm transition">Cari</button>
                <a href="{{ route('user.riwayat.arsip', ['tab' => 'laporan']) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm transition">Reset</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs md:text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-[10px] md:text-xs uppercase tracking-wider border-b">
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold">No</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold">Nama Barang</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold">Kategori</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold">Tipe</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold hidden sm:table-cell">Tanggal</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold">Status</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-center font-semibold" style="min-width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = ($laporan->currentPage() - 1) * $laporan->perPage() + 1; @endphp
                    @forelse($laporan as $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-3 md:px-5 py-2 md:py-3 text-center text-gray-500">{{ $no }}</td>
                        <td class="px-3 md:px-5 py-2 md:py-3 font-medium text-gray-800">{{ $item->nama_barang }}</td>
                        <td class="px-3 md:px-5 py-2 md:py-3 text-gray-600">{{ $item->nama_kategori ?? '-' }}</td>
                        <td class="px-3 md:px-5 py-2 md:py-3">
                            @if($item->tipe_laporan == 'hilang')
                                <span class="text-red-500 font-medium">Hilang</span>
                            @else
                                <span class="text-green-500 font-medium">Ditemukan</span>
                            @endif
                        </td>
                        <td class="px-3 md:px-5 py-2 md:py-3 text-gray-500 hidden sm:table-cell">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="px-3 md:px-5 py-2 md:py-3">
                            @if($item->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Menunggu Verifikasi</span>
                            @elseif($item->status == 'verified')
                                <span class="bg-green-100 text-green-700 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Terverifikasi</span>
                            @elseif($item->status == 'menunggu_pengambilan')
                                <span class="bg-blue-100 text-blue-700 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Menunggu Diambil</span>
                            @elseif($item->status == 'ditolak')
                                <span class="bg-red-100 text-red-700 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Ditolak</span>
                            @elseif($item->status == 'closed')
                                @php
                                    $isKadaluarsa = str_contains($item->catatan_admin ?? '', 'otomatis diarsipkan');
                                    $isDiambil = str_contains($item->catatan_admin ?? '', 'sudah diambil');
                                @endphp
                                @if($isKadaluarsa)
                                    <span class="bg-gray-200 text-gray-600 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Kadaluarsa</span>
                                @elseif($isDiambil)
                                    <span class="bg-gray-200 text-green-600 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Selesai Diambil</span>
                                @else
                                    <span class="bg-gray-200 text-gray-600 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Selesai</span>
                                @endif
                            @endif
                        </td>
                        <td class="px-3 md:px-5 py-2 md:py-3 text-center whitespace-nowrap text-[10px] md:text-xs">
                            <a href="{{ route('user.detail', $item->laporan_id) }}" class="text-blue-500 hover:text-blue-700 font-medium">Detail</a>
                            
                            @if($item->status == 'pending' || $item->status == 'ditolak')
                                <span class="text-gray-300 mx-0.5">|</span>
                                <a href="{{ route('user.edit.laporan', $item->laporan_id) }}" class="text-yellow-500 hover:text-yellow-700 font-medium">Edit</a>
                            @endif
                            
                            @if($item->status == 'verified' && $item->tipe_laporan == 'hilang')
                                <span class="text-gray-300 mx-0.5">|</span>
                                <a href="{{ route('user.download.pernyataan', $item->laporan_id) }}" target="_blank" class="text-purple-500 hover:text-purple-700 font-medium">PDF</a>
                            @endif
                        </td>
                    </tr>
                    @php $no++; @endphp
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 md:py-12 text-gray-400 text-xs md:text-sm">
                            @if(request('search_laporan') || request('status_laporan') || request('jenis_laporan') || request('kategori_laporan'))
                                Tidak ada laporan yang sesuai dengan filter
                            @else
                                Belum ada laporan
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 md:px-6 py-3 border-t border-gray-100">
            {{ $laporan->appends(['tab' => 'laporan', 'search_laporan' => request('search_laporan'), 'status_laporan' => request('status_laporan'), 'jenis_laporan' => request('jenis_laporan'), 'kategori_laporan' => request('kategori_laporan')])->links() }}
        </div>
    </div>

    @endif

    @if($tab == 'klaim')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100 bg-gray-50">
            <form method="GET" action="{{ route('user.riwayat.arsip') }}" class="flex flex-wrap gap-2 md:gap-3">
                <input type="hidden" name="tab" value="klaim">
                <input type="text" name="search_klaim" placeholder="Cari nama barang..." value="{{ request('search_klaim') }}" 
                       class="flex-1 min-w-[150px] border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <select name="status_klaim" class="border border-gray-300 rounded-lg px-3 py-1.5 md:py-2 text-xs md:text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="all" {{ request('status_klaim') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ request('status_klaim') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ request('status_klaim') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status_klaim') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm transition">Cari</button>
                <a href="{{ route('user.riwayat.arsip', ['tab' => 'klaim']) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm transition">Reset</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs md:text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-[10px] md:text-xs uppercase tracking-wider border-b">
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold">No</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold">Nama Barang</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold hidden sm:table-cell">Tanggal Klaim</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-left font-semibold">Status</th>
                        <th class="px-3 md:px-5 py-2 md:py-3 text-center font-semibold" style="min-width: 280px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = ($klaim->currentPage() - 1) * $klaim->perPage() + 1; @endphp
                    @forelse($klaim as $item)
                    @php
                        $laporanStatus = DB::table('laporan')->where('laporan_id', $item->laporan_id)->value('status');
                        $laporanMasihAda = DB::table('laporan')->where('laporan_id', $item->laporan_id)->exists();
                    @endphp
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-3 md:px-5 py-2 md:py-3 text-center text-gray-500">{{ $no }}</td>
                        <td class="px-3 md:px-5 py-2 md:py-3 font-medium text-gray-800">{{ $item->nama_barang ?? 'Barang tidak tersedia' }}</td>
                        <td class="px-3 md:px-5 py-2 md:py-3 text-gray-500 hidden sm:table-cell">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="px-3 md:px-5 py-2 md:py-3">
                            @if($item->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Menunggu</span>
                            @elseif($item->status == 'disetujui')
                                @if($item->tanggal_konfirmasi_ambil)
                                    <span class="bg-gray-200 text-green-600 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Selesai Diambil</span>
                                @else
                                    <span class="bg-blue-100 text-blue-700 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Disetujui</span>
                                @endif
                            @else
                                <span class="bg-red-100 text-red-700 text-[10px] px-2 py-0.5 rounded-full font-medium whitespace-nowrap">Ditolak</span>
                            @endif
                            @if(!$laporanMasihAda)
                                <br><span class="text-[9px] text-red-500 font-medium">(Laporan sudah dihapus)</span>
                            @endif
                        </td>
                        <td class="px-3 md:px-5 py-2 md:py-3 text-center whitespace-nowrap text-[10px] md:text-xs">
                            <a href="{{ route('user.detail.klaim', $item->klaim_id) }}" class="text-blue-500 hover:text-blue-700 font-medium">Detail</a>
                            
                            @if($item->status == 'pending')
                                <span class="text-gray-300 mx-0.5">|</span>
                                <a href="{{ route('user.edit.klaim', $item->klaim_id) }}" class="text-yellow-500 hover:text-yellow-700 font-medium">Edit</a>
                            @endif
                            
                            @if($item->status == 'pending')
                                <span class="text-gray-300 mx-0.5">|</span>
                                <a href="{{ route('user.batal.klaim', $item->klaim_id) }}" 
                                   onclick="return confirm('Yakin ingin membatalkan klaim ini?')"
                                   class="text-red-500 hover:text-red-700 font-medium">Batal</a>
                            @endif
                            
                            @if($laporanStatus == 'pending' || $laporanStatus == 'ditolak')
                                <span class="text-gray-300 mx-0.5">|</span>
                                <a href="{{ route('user.edit.laporan', $item->laporan_id) }}" class="text-yellow-500 hover:text-yellow-700 font-medium">Edit Laporan</a>
                            @endif
                            
                            @if($laporanMasihAda)
                                <span class="text-gray-300 mx-0.5">|</span>
                                <a href="{{ route('user.detail', $item->laporan_id) }}" class="text-purple-500 hover:text-purple-700 font-medium">Lihat Barang</a>
                            @else
                                <span class="text-gray-300 mx-0.5">|</span>
                                <span class="text-gray-400 font-medium cursor-not-allowed">Barang Dihapus</span>
                            @endif
                        </td>
                    </tr>
                    @php $no++; @endphp
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 md:py-12 text-gray-400 text-xs md:text-sm">
                            @if(request('search_klaim') || request('status_klaim'))
                                Tidak ada klaim yang sesuai dengan filter
                            @else
                                Belum ada klaim
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 md:px-6 py-3 border-t border-gray-100">
            {{ $klaim->appends(['tab' => 'klaim', 'search_klaim' => request('search_klaim'), 'status_klaim' => request('status_klaim')])->links() }}
        </div>
    </div>

    @endif

</div>
@endsection