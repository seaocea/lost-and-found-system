@extends('layouts.admin')

@section('title', 'Riwayat & Arsip')
@section('page_title', 'Riwayat & Arsip Laporan')

@section('content')
<div class="fade-in-up">
    
    <!-- INFORMASI -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mb-4">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-semibold text-blue-700 text-sm">Informasi</p>
                <ul class="text-sm text-blue-600 space-y-1 mt-1">
                    <li><strong>Laporan Aktif</strong> - Laporan yang masih berjalan (menunggu verifikasi, terverifikasi, menunggu diambil)</li>
                    <li><strong>Laporan Arsip</strong> - Laporan yang sudah selesai (closed) dan tidak dapat diubah lagi</li>
                    <li>Gunakan filter di bawah untuk mencari berdasarkan periode, jenis, kategori, atau status</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div class="bg-white rounded-xl shadow-sm border-l-4 border-red-500 p-5 hover:shadow-md transition-all duration-300 fade-in-up delay-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Barang Hilang</p>
                    <p class="text-3xl font-bold text-red-600 mt-1">{{ $totalHilang }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border-l-4 border-green-500 p-5 hover:shadow-md transition-all duration-300 fade-in-up delay-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Barang Temuan</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $totalTemuan }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border-l-4 border-purple-500 p-5 hover:shadow-md transition-all duration-300 fade-in-up delay-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Selesai / Arsip</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1">{{ $totalSelesai }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border-l-4 border-blue-500 p-5 hover:shadow-md transition-all duration-300 fade-in-up delay-400">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Total Laporan</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ $totalSemua }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER PERIODE & SEARCH LENGKAP -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-4 items-end" id="filterForm">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Periode</label>
                <select name="periode" id="periodeSelect" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="semua" {{ $periode == 'semua' ? 'selected' : '' }}>Semua</option>
                    <option value="mingguan" {{ $periode == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                    <option value="bulanan" {{ $periode == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="tahunan" {{ $periode == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div>
            <div id="tahunDiv" style="display: {{ $periode != 'semua' ? 'block' : 'none' }};">
                <label class="block text-xs text-gray-500 mb-1">Tahun</label>
                <select name="tahun" id="tahunSelect" class="border rounded-lg px-3 py-2 text-sm">
                    @foreach($tahunTersedia as $thn)
                        <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                    @endforeach
                </select>
            </div>
            <div id="bulanDiv" style="display: {{ $periode == 'bulanan' ? 'block' : 'none' }};">
                <label class="block text-xs text-gray-500 mb-1">Bulan</label>
                <select name="bulan" id="bulanSelect" class="border rounded-lg px-3 py-2 text-sm">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                    @endfor
                </select>
            </div>
            <div id="mingguDiv" style="display: {{ $periode == 'mingguan' ? 'block' : 'none' }};">
                <label class="block text-xs text-gray-500 mb-1">Minggu ke-</label>
                <select name="minggu" id="mingguSelect" class="border rounded-lg px-3 py-2 text-sm">
                    @for($w = 1; $w <= 52; $w++)
                        <option value="{{ $w }}" {{ request('minggu', date('W')) == $w ? 'selected' : '' }}>Minggu ke-{{ $w }}</option>
                    @endfor
                </select>
            </div>

            <!-- SEARCH LENGKAP -->
            <div>
                <label class="block text-xs text-gray-500 mb-1">Cari Nama / Pelapor</label>
                <input type="text" name="search" placeholder="Nama barang / pelapor..." value="{{ request('search') }}" 
                       class="border rounded-lg px-3 py-2 text-sm w-48">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Jenis</label>
                <select name="jenis" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="hilang" {{ request('jenis') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                    <option value="ditemukan" {{ request('jenis') == 'ditemukan' ? 'selected' : '' }}>Ditemukan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Kategori</label>
                <select name="kategori" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @php
                        $kategoriList = DB::table('kategori_barang')->get();
                    @endphp
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->kategori_id }}" {{ request('kategori') == $kat->kategori_id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Status</label>
                <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="menunggu_pengambilan" {{ request('status') == 'menunggu_pengambilan' ? 'selected' : '' }}>Menunggu Diambil</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">Filter</button>
                <a href="{{ route('admin.riwayat.arsip') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition">Reset</a>
            </div>

            <!-- EXPORT DROPDOWN -->
            <div class="ml-auto relative">
                <button type="button" onclick="toggleExportDropdown()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Export
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="exportDropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border z-50 hidden">
                    <div class="px-3 py-2 bg-gray-50 border-b text-xs font-semibold text-gray-500 uppercase">Pilih Data</div>
                    <button onclick="exportToExcel('semua')" class="block w-full text-left px-4 py-2 text-sm hover:bg-green-50 hover:text-green-600 transition">Excel - Semua Data</button>
                    <button onclick="exportToExcel('aktif')" class="block w-full text-left px-4 py-2 text-sm hover:bg-green-50 hover:text-green-600 transition">Excel - Laporan Aktif</button>
                    <button onclick="exportToExcel('arsip')" class="block w-full text-left px-4 py-2 text-sm hover:bg-green-50 hover:text-green-600 transition rounded-b-lg">Excel - Laporan Arsip</button>
                    <div class="border-t my-1"></div>
                    <button onclick="exportToPDF('semua')" class="block w-full text-left px-4 py-2 text-sm hover:bg-red-50 hover:text-red-600 transition">PDF - Semua Data</button>
                    <button onclick="exportToPDF('aktif')" class="block w-full text-left px-4 py-2 text-sm hover:bg-red-50 hover:text-red-600 transition">PDF - Laporan Aktif</button>
                    <button onclick="exportToPDF('arsip')" class="block w-full text-left px-4 py-2 text-sm hover:bg-red-50 hover:text-red-600 transition rounded-b-lg">PDF - Laporan Arsip</button>
                </div>
            </div>
        </form>
        
        <!-- INFORMASI FILTER AKTIF -->
        @if(request('search') || request('jenis') || request('kategori') || request('status') || request('periode') != 'semua')
        <div class="mt-3 text-xs text-gray-500 flex flex-wrap gap-2 items-center border-t pt-3">
            <span class="font-medium text-gray-700">Filter aktif:</span>
            @if(request('search')) 
                <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">Cari: "{{ request('search') }}"</span> 
            @endif
            @if(request('jenis')) 
                <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">Jenis: {{ request('jenis') == 'hilang' ? 'Hilang' : 'Temuan' }}</span> 
            @endif
            @if(request('kategori')) 
                @php $katNama = DB::table('kategori_barang')->where('kategori_id', request('kategori'))->value('nama_kategori'); @endphp
                <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">Kategori: {{ $katNama ?? '-' }}</span> 
            @endif
            @if(request('status')) 
                <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">Status: {{ ucfirst(str_replace('_', ' ', request('status'))) }}</span> 
            @endif
            @if(request('periode') != 'semua') 
                <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">Periode: {{ ucfirst(request('periode')) }}</span> 
            @endif
            <a href="{{ route('admin.riwayat.arsip') }}" class="text-red-500 hover:underline font-medium">Hapus semua filter</a>
        </div>
        @endif
    </div>

    <!-- LAPORAN AKTIF -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <div class="w-1 h-6 bg-green-500 rounded"></div>
                <h2 class="text-lg font-bold text-gray-800">Laporan Aktif</h2>
                <span class="text-sm text-gray-400">({{ $laporanAktif->total() }} laporan)</span>
                <span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">menunggu verifikasi, terverifikasi, menunggu diambil</span>
            </div>
            <a href="{{ route('admin.riwayat.arsip') }}" class="text-sm text-blue-500 hover:text-blue-700">Refresh</a>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="activeTable">
                    <thead class="bg-gray-50">
                        <tr class="text-gray-600 text-xs uppercase border-b">
                            <th class="px-5 py-3 text-left w-12">No</th>
                            <th class="px-5 py-3 text-left">Pelapor</th>
                            <th class="px-5 py-3 text-left">Nama Barang</th>
                            <th class="px-5 py-3 text-left">Jenis</th>
                            <th class="px-5 py-3 text-left">Tanggal</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = ($laporanAktif->currentPage() - 1) * $laporanAktif->perPage() + 1; @endphp
                        @forelse($laporanAktif as $item)
                        <tr class="border-b hover:bg-gray-50 transition" data-laporan-id="{{ $item->laporan_id }}">
                            <td class="px-5 py-3 text-center text-gray-500">{{ $no }}</td>
                            <td class="px-5 py-3">
                                @if($item->nama_pelapor_manual)
                                    {{ $item->nama_pelapor_manual }}
                                @else
                                    {{ $item->nama_pelapor ?? '-' }}
                                @endif
                            </td>
                            <td class="px-5 py-3 font-medium">{{ $item->nama_barang }}</td>
                            <td class="px-5 py-3">
                                @if($item->tipe_laporan == 'hilang')
                                    <span class="text-red-500 text-xs font-medium">Hilang</span>
                                @else
                                    <span class="text-green-500 text-xs font-medium">Temuan</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">
                                @if($item->status == 'pending')
                                    <span class="badge-status badge-pending">Menunggu Verifikasi</span>
                                @elseif($item->status == 'verified')
                                    <span class="badge-status badge-verified">Terverifikasi</span>
                                @elseif($item->status == 'menunggu_pengambilan')
                                    <span class="badge-status badge-menunggu">Menunggu Diambil</span>
                                @else
                                    <span class="badge-status badge-closed">Selesai</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center">
                                <a href="{{ route('admin.detail', $item->laporan_id) }}" class="text-blue-500 hover:text-blue-700">Detail</a>
                            </td>
                        </tr>
                        @php $no++; @endphp
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-gray-400">Tidak ada laporan aktif</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t">
                {{ $laporanAktif->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <!-- LAPORAN ARSIP -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <div class="w-1 h-6 bg-yellow-500 rounded"></div>
                <h2 class="text-lg font-bold text-gray-800">Laporan Arsip</h2>
                <span class="text-sm text-gray-400">({{ $laporanArsipList->total() }} laporan)</span>
                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">closed (selesai / kadaluarsa)</span>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="arsipTable">
                    <thead class="bg-gray-50">
                        <tr class="text-gray-600 text-xs uppercase border-b">
                            <th class="px-5 py-3 text-left w-12">No</th>
                            <th class="px-5 py-3 text-left">Pelapor</th>
                            <th class="px-5 py-3 text-left">Nama Barang</th>
                            <th class="px-5 py-3 text-left">Jenis</th>
                            <th class="px-5 py-3 text-left">Tanggal</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = ($laporanArsipList->currentPage() - 1) * $laporanArsipList->perPage() + 1; @endphp
                        @forelse($laporanArsipList as $item)
                        <tr class="border-b hover:bg-gray-50 transition" data-laporan-id="{{ $item->laporan_id }}">
                            <td class="px-5 py-3 text-center text-gray-500">{{ $no }}</td>
                            <td class="px-5 py-3">
                                @if($item->nama_pelapor_manual)
                                    {{ $item->nama_pelapor_manual }}
                                @else
                                    {{ $item->nama_pelapor ?? '-' }}
                                @endif
                            </td>
                            <td class="px-5 py-3 font-medium">{{ $item->nama_barang }}</td>
                            <td class="px-5 py-3">
                                @if($item->tipe_laporan == 'hilang')
                                    <span class="text-red-500 text-xs font-medium">Hilang</span>
                                @else
                                    <span class="text-green-500 text-xs font-medium">Temuan</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">
                                @php
                                    $isKadaluarsa = str_contains($item->catatan_admin ?? '', 'otomatis diarsipkan');
                                    $isDiambil = str_contains($item->catatan_admin ?? '', 'sudah diambil');
                                @endphp
                                @if($isKadaluarsa)
                                    <span class="badge-status badge-kadaluarsa">Kadaluarsa</span>
                                @elseif($isDiambil)
                                    <span class="badge-status badge-closed">Sudah Diambil</span>
                                @else
                                    <span class="badge-status badge-closed">Selesai</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center">
                                <a href="{{ route('admin.detail', $item->laporan_id) }}" class="text-blue-500 hover:text-blue-700">Detail</a>
                            </td>
                        </tr>
                        @php $no++; @endphp
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-gray-400">Tidak ada laporan arsip</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t">
                {{ $laporanArsipList->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<style>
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

<script>
    // ===== PERIODE SELECTOR =====
    const periodeSelect = document.getElementById('periodeSelect');
    const tahunDiv = document.getElementById('tahunDiv');
    const bulanDiv = document.getElementById('bulanDiv');
    const mingguDiv = document.getElementById('mingguDiv');
    
    if (periodeSelect) {
        periodeSelect.addEventListener('change', function() {
            if (this.value === 'semua') {
                tahunDiv.style.display = 'none';
                bulanDiv.style.display = 'none';
                mingguDiv.style.display = 'none';
            } else if (this.value === 'mingguan') {
                tahunDiv.style.display = 'block';
                bulanDiv.style.display = 'none';
                mingguDiv.style.display = 'block';
            } else if (this.value === 'bulanan') {
                tahunDiv.style.display = 'block';
                bulanDiv.style.display = 'block';
                mingguDiv.style.display = 'none';
            } else {
                tahunDiv.style.display = 'block';
                bulanDiv.style.display = 'none';
                mingguDiv.style.display = 'none';
            }
            document.getElementById('filterForm').submit();
        });
    }

    // ===== EXPORT DROPDOWN =====
    function toggleExportDropdown() {
        const dropdown = document.getElementById('exportDropdown');
        dropdown.classList.toggle('hidden');
    }

    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('exportDropdown');
        if (!e.target.closest('.relative') && dropdown) {
            dropdown.classList.add('hidden');
        }
    });

    // ============================================================
    // EXPORT TO EXCEL
    // ============================================================
    function exportToExcel(type) {
        let rows = [];
        let title = 'Semua Laporan';
        let tableId = 'activeTable';
        
        if (type === 'aktif') {
            title = 'Laporan Aktif';
            tableId = 'activeTable';
        } else if (type === 'arsip') {
            title = 'Laporan Arsip';
            tableId = 'arsipTable';
        } else {
            title = 'Semua Laporan';
            // Ambil dari activeTable
            const activeTable = document.getElementById('activeTable');
            if (activeTable) {
                const activeRows = activeTable.querySelectorAll('tbody tr');
                activeRows.forEach(row => {
                    const cols = row.querySelectorAll('td');
                    if (cols.length > 0 && cols[0]?.textContent.trim() !== 'Tidak ada laporan aktif') {
                        rows.push([
                            cols[0]?.textContent.trim() || '',
                            cols[1]?.textContent.trim() || '',
                            cols[2]?.textContent.trim() || '',
                            cols[3]?.textContent.trim() || '',
                            cols[4]?.textContent.trim() || '',
                            cols[5]?.textContent.trim() || ''
                        ]);
                    }
                });
            }
            // Ambil dari arsipTable
            const arsipTable = document.getElementById('arsipTable');
            if (arsipTable) {
                const arsipRows = arsipTable.querySelectorAll('tbody tr');
                arsipRows.forEach(row => {
                    const cols = row.querySelectorAll('td');
                    if (cols.length > 0 && cols[0]?.textContent.trim() !== 'Tidak ada laporan arsip') {
                        rows.push([
                            cols[0]?.textContent.trim() || '',
                            cols[1]?.textContent.trim() || '',
                            cols[2]?.textContent.trim() || '',
                            cols[3]?.textContent.trim() || '',
                            cols[4]?.textContent.trim() || '',
                            cols[5]?.textContent.trim() || ''
                        ]);
                    }
                });
            }
            
            if (rows.length === 0) {
                alert('Tidak ada data untuk di-export');
                return;
            }
            
            let csv = [];
            csv.push('"LOST AND FOUND - POLITEKNIK NEGERI BENGKALIS"');
            csv.push('"Jl. Bathin Alam, Desa Sungai Alam, Kecamatan Bengkalis"');
            csv.push('"Kabupaten Bengkalis, Provinsi Riau - Indonesia 28712"');
            csv.push('""');
            csv.push('"LAPORAN RIWAYAT & ARSIP"');
            csv.push('"' + title + '"');
            csv.push('"Dicetak: ' + new Date().toLocaleDateString('id-ID') + ' ' + new Date().toLocaleTimeString('id-ID') + '"');
            csv.push('""');
            csv.push('"No","Pelapor","Nama Barang","Jenis","Tanggal Kejadian","Status"');
            
            rows.forEach((row, index) => {
                csv.push('"' + (index + 1) + '","' + (row[1] || '') + '","' + (row[2] || '') + '","' + (row[3] || '') + '","' + (row[4] || '') + '","' + (row[5] || '') + '"');
            });
            
            csv.push('""');
            csv.push('"Total Laporan: ' + rows.length + '"');
            csv.push('""');
            csv.push('"Mengetahui,"');
            csv.push('"Kepala Satuan Pengamanan"');
            csv.push('""');
            csv.push('"(_______________________)"');
            csv.push('"Nama: ___________________"');
            
            const blob = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'laporan_riwayat_arsip_' + type + '_' + new Date().toISOString().slice(0,10) + '.csv';
            link.click();
            document.getElementById('exportDropdown').classList.add('hidden');
            return;
        }
        
        // Untuk tipe aktif atau arsip saja
        const table = document.getElementById(tableId);
        if (!table) {
            alert('Tidak ada data untuk di-export');
            return;
        }
        
        const rowsData = table.querySelectorAll('tbody tr');
        rowsData.forEach(row => {
            const cols = row.querySelectorAll('td');
            if (cols.length > 0 && cols[0]?.textContent.trim() !== 'Tidak ada laporan aktif' && cols[0]?.textContent.trim() !== 'Tidak ada laporan arsip') {
                rows.push([
                    cols[0]?.textContent.trim() || '',
                    cols[1]?.textContent.trim() || '',
                    cols[2]?.textContent.trim() || '',
                    cols[3]?.textContent.trim() || '',
                    cols[4]?.textContent.trim() || '',
                    cols[5]?.textContent.trim() || ''
                ]);
            }
        });
        
        if (rows.length === 0) {
            alert('Tidak ada data untuk di-export');
            return;
        }
        
        let csv = [];
        csv.push('"LOST AND FOUND - POLITEKNIK NEGERI BENGKALIS"');
        csv.push('"Jl. Bathin Alam, Desa Sungai Alam, Kecamatan Bengkalis"');
        csv.push('"Kabupaten Bengkalis, Provinsi Riau - Indonesia 28712"');
        csv.push('""');
        csv.push('"LAPORAN RIWAYAT & ARSIP"');
        csv.push('"' + title + '"');
        csv.push('"Dicetak: ' + new Date().toLocaleDateString('id-ID') + ' ' + new Date().toLocaleTimeString('id-ID') + '"');
        csv.push('""');
        csv.push('"No","Pelapor","Nama Barang","Jenis","Tanggal Kejadian","Status"');
        
        rows.forEach((row, index) => {
            csv.push('"' + (index + 1) + '","' + (row[1] || '') + '","' + (row[2] || '') + '","' + (row[3] || '') + '","' + (row[4] || '') + '","' + (row[5] || '') + '"');
        });
        
        csv.push('""');
        csv.push('"Total Laporan: ' + rows.length + '"');
        csv.push('""');
        csv.push('"Mengetahui,"');
        csv.push('"Kepala Satuan Pengamanan"');
        csv.push('""');
        csv.push('"(_______________________)"');
        csv.push('"Nama: ___________________"');
        
        const blob = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'laporan_riwayat_arsip_' + type + '_' + new Date().toISOString().slice(0,10) + '.csv';
        link.click();
        document.getElementById('exportDropdown').classList.add('hidden');
    }

    // ============================================================
    // EXPORT TO PDF
    // ============================================================
    function exportToPDF(type) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('landscape', 'mm', 'a4');
        const pageWidth = doc.internal.pageSize.getWidth();
        
        try {
            const img = new Image();
            img.src = '{{ asset("images/logo-polbeng.png") }}';
            doc.addImage(img, 'PNG', 14, 10, 20, 20);
        } catch(e) {}
        
        doc.setFontSize(14);
        doc.setFont('helvetica', 'bold');
        doc.text('LOST AND FOUND', pageWidth/2, 16, { align: 'center' });
        doc.setFontSize(12);
        doc.text('POLITEKNIK NEGERI BENGKALIS', pageWidth/2, 24, { align: 'center' });
        doc.setFontSize(9);
        doc.setFont('helvetica', 'normal');
        doc.text('Jl. Bathin Alam, Desa Sungai Alam, Kecamatan Bengkalis', pageWidth/2, 30, { align: 'center' });
        doc.text('Kabupaten Bengkalis, Provinsi Riau - Indonesia 28712', pageWidth/2, 35, { align: 'center' });
        
        doc.setDrawColor(0);
        doc.setLineWidth(0.5);
        doc.line(14, 40, pageWidth - 14, 40);
        doc.line(14, 42, pageWidth - 14, 42);
        
        let title = 'SEMUA LAPORAN';
        if (type === 'aktif') title = 'LAPORAN AKTIF';
        else if (type === 'arsip') title = 'LAPORAN ARSIP';
        
        doc.setFontSize(14);
        doc.setFont('helvetica', 'bold');
        doc.text('LAPORAN RIWAYAT & ARSIP', pageWidth/2, 54, { align: 'center' });
        doc.setFontSize(11);
        doc.setFont('helvetica', 'normal');
        doc.text(title, pageWidth/2, 62, { align: 'center' });
        doc.setFontSize(9);
        doc.text('Dicetak: ' + new Date().toLocaleDateString('id-ID') + ' ' + new Date().toLocaleTimeString('id-ID'), pageWidth/2, 68, { align: 'center' });
        
        let tableData = [];
        const headers = ['No', 'Pelapor', 'Nama Barang', 'Jenis', 'Tanggal', 'Status'];
        
        if (type === 'semua') {
            const activeTable = document.getElementById('activeTable');
            if (activeTable) {
                const rows = activeTable.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const cols = row.querySelectorAll('td');
                    if (cols.length > 0 && cols[0]?.textContent.trim() !== 'Tidak ada laporan aktif') {
                        tableData.push([
                            cols[0]?.textContent.trim() || '',
                            cols[1]?.textContent.trim() || '',
                            cols[2]?.textContent.trim() || '',
                            cols[3]?.textContent.trim() || '',
                            cols[4]?.textContent.trim() || '',
                            cols[5]?.textContent.trim() || ''
                        ]);
                    }
                });
            }
            const arsipTable = document.getElementById('arsipTable');
            if (arsipTable) {
                const rows = arsipTable.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const cols = row.querySelectorAll('td');
                    if (cols.length > 0 && cols[0]?.textContent.trim() !== 'Tidak ada laporan arsip') {
                        tableData.push([
                            cols[0]?.textContent.trim() || '',
                            cols[1]?.textContent.trim() || '',
                            cols[2]?.textContent.trim() || '',
                            cols[3]?.textContent.trim() || '',
                            cols[4]?.textContent.trim() || '',
                            cols[5]?.textContent.trim() || ''
                        ]);
                    }
                });
            }
        } else {
            const tableId = type === 'arsip' ? 'arsipTable' : 'activeTable';
            const table = document.getElementById(tableId);
            if (table) {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const cols = row.querySelectorAll('td');
                    if (cols.length > 0 && cols[0]?.textContent.trim() !== 'Tidak ada laporan aktif' && cols[0]?.textContent.trim() !== 'Tidak ada laporan arsip') {
                        tableData.push([
                            cols[0]?.textContent.trim() || '',
                            cols[1]?.textContent.trim() || '',
                            cols[2]?.textContent.trim() || '',
                            cols[3]?.textContent.trim() || '',
                            cols[4]?.textContent.trim() || '',
                            cols[5]?.textContent.trim() || ''
                        ]);
                    }
                });
            }
        }
        
        if (tableData.length === 0) {
            alert('Tidak ada data untuk di-export');
            document.getElementById('exportDropdown').classList.add('hidden');
            return;
        }
        
        tableData = tableData.map((row, index) => {
            return [(index + 1).toString(), row[1] || '', row[2] || '', row[3] || '', row[4] || '', row[5] || ''];
        });
        
        doc.autoTable({
            head: [headers],
            body: tableData,
            startY: 76,
            theme: 'grid',
            styles: { fontSize: 7, cellPadding: 2, valign: 'middle', halign: 'center' },
            headStyles: { fillColor: [30, 58, 138], textColor: [255, 255, 255], fontSize: 8, fontStyle: 'bold' },
            alternateRowStyles: { fillColor: [245, 247, 250] },
            margin: { left: 14, right: 14 },
            pageBreak: 'auto'
        });
        
        const finalY = doc.previousAutoTable.finalY + 10;
        if (finalY < 250) {
            doc.setFontSize(9);
            doc.text('Total Laporan: ' + tableData.length, 14, finalY + 5);
            doc.text('Dicetak: ' + new Date().toLocaleDateString('id-ID'), 14, finalY + 12);
            
            doc.setFontSize(10);
            doc.text('Mengetahui,', pageWidth - 50, finalY + 5);
            doc.text('Kepala Satuan Pengamanan', pageWidth - 50, finalY + 12);
            doc.text('(_______________________)', pageWidth - 50, finalY + 30);
            doc.text('Nama: ___________________', pageWidth - 50, finalY + 37);
        }
        
        doc.save('laporan_riwayat_arsip_' + type + '_' + new Date().toISOString().slice(0,10) + '.pdf');
        document.getElementById('exportDropdown').classList.add('hidden');
    }
</script>
@endsection