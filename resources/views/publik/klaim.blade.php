<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Klaim - Lost & Found Polbeng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up {
            animation: fadeInUp 0.5s ease forwards;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <!-- HEADER -->
    <header class="bg-white border-b border-gray-300 p-4 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/logo-polbeng.png') }}" alt="Logo Polbeng" class="h-10 w-auto">
            <div class="border-l border-gray-300 pl-4">
                <h1 class="font-bold text-sm uppercase text-gray-800 leading-tight">Politeknik Negeri Bengkalis</h1>
                <p class="text-[10px] text-gray-500 uppercase tracking-widest">Informatics Engineering</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">Welcome, {{ $user->nama }}</span>
            <a href="{{ route('logout') }}" class="text-sm text-red-500 hover:text-red-600">Logout</a>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 max-w-2xl">
        
        <div class="mb-4">
            <a href="{{ route('galeri') }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Galeri
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 fade-in-up">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Form Klaim Barang</h1>
            <p class="text-gray-500 text-sm mb-6">Isi form berikut untuk mengajukan klaim</p>

            <!-- Info Barang -->
            <div class="bg-blue-50 rounded-lg p-4 mb-6">
                <div class="flex items-center gap-3">
                    @if($barang->foto_barang)
                        <img src="{{ asset('storage/'.$barang->foto_barang) }}" class="w-16 h-16 object-cover rounded-lg">
                    @else
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                    <div>
                        <h3 class="font-bold text-gray-800">{{ $barang->nama_barang }}</h3>
                        <p class="text-sm text-gray-600">Lokasi: {{ $barang->lokasi_id ? DB::table('lokasi')->where('lokasi_id', $barang->lokasi_id)->value('nama_lokasi') : '-' }}</p>
                        <p class="text-xs text-gray-500">Tanggal: {{ \Carbon\Carbon::parse($barang->tanggal_kejadian)->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('klaim.proses') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="laporan_id" value="{{ $barang->laporan_id }}">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Anda</label>
                    <input type="text" value="{{ $user->nama }}" class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-50" readonly>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP / WhatsApp</label>
                    <input type="text" value="{{ $user->nomor_hp }}" class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-50" readonly>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Kepemilikan <span class="text-red-500">*</span></label>
                    <textarea name="deskripsi_bukti" rows="4" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" placeholder="Jelaskan bukti bahwa barang ini milik Anda (ciri-ciri khusus, stiker, dll)" required></textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Bukti (Opsional)</label>
                    <input type="file" name="bukti_foto" accept="image/*" class="w-full border border-gray-300 rounded-lg p-2">
                    <p class="text-xs text-gray-400 mt-1">Upload foto bukti kepemilikan jika ada</p>
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
                    Ajukan Klaim
                </button>
            </form>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-300 p-6 text-center mt-8">
        <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">LOST AND FOUND - POLITEKNIK NEGERI BENGKALIS</p>
    </footer>

</body>
</html>