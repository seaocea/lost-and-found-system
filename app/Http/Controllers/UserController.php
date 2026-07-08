<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserController extends Controller
{
    // ===================== CHECK LOGIN =====================
    private function checkLogin()
    {
        if (!Session::has('user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $user = Session::get('user');
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Anda login sebagai admin, tidak bisa mengakses halaman user');
        }
        
        return null;
    }

    // ===================== NOTIFIKASI =====================
    private function getNotifikasiCount()
    {
        $user = session('user');
        if (!$user || !isset($user->user_id)) return 0;
        return DB::table('notifikasi')->where('user_id', $user->user_id)->where('is_dibaca', false)->count();
    }

    private function getNotifikasiList()
    {
        $user = session('user');
        if (!$user || !isset($user->user_id)) return [];
        return DB::table('notifikasi')
            ->where('user_id', $user->user_id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
    }

    // ===================== CLEAN NOTIFIKASI =====================
    private function cleanNotifikasi($text)
    {
        if (empty($text)) return '';
        $text = preg_replace('/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u', '', $text);
        $text = trim(preg_replace('/\s+/', ' ', $text));
        return $text;
    }

    // ===================== CREATE NOTIFIKASI (FILTER PENTING - PERSONAL) =====================
    private function createNotifikasi($userId, $judul, $pesan, $link = null)
    {
        try {
            $user = DB::table('users')->where('user_id', $userId)->where('status', 'active')->first();
            if (!$user) {
                return;
            }

            $personalNotifikasi = [
                'Selamat Datang di Lost & Found Polbeng',
                'Panduan Singkat',
                'Peringatan Kadaluarsa',
                'Laporan Berhasil Dikirim',
                'Laporan Temuan Berhasil Dikirim',
                'Laporan Disetujui',
                'Klaim Disetujui',
                'Klaim Ditolak',
                'Klaim Berhasil Diajukan',
                'Barang Siap Diambil',
                'Barang Sudah Diambil',
                'Klaim Disetujui oleh Pemilik',
                'Klaim Ditolak oleh Pemilik',
                'Catatan Admin',
                'Akun Dibuat Otomatis',
                'Akun Disetujui',
                'Pengumuman Baru'
            ];
            
            if (!in_array($judul, $personalNotifikasi)) {
                return;
            }
            
            $judul = $this->cleanNotifikasi($judul);
            $pesan = $this->cleanNotifikasi($pesan);
            
            $existing = DB::table('notifikasi')
                ->where('user_id', $userId)
                ->where('judul', $judul)
                ->where('pesan', 'like', '%' . substr($pesan, 0, 50) . '%')
                ->where('created_at', '>', now()->subHour())
                ->first();
            
            if ($existing) {
                return;
            }
            
            DB::table('notifikasi')->insert([
                'user_id' => $userId,
                'judul' => $judul,
                'pesan' => $pesan,
                'link' => $link,
                'is_dibaca' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            $this->hapusNotifikasiLama();
            
        } catch (\Exception $e) {
            Log::error('Error creating notification: ' . $e->getMessage());
        }
    }

    // ===================== NOTIFIKASI KE ADMIN =====================
    private function notifikasiKeAdmin($judul, $pesan, $link = null)
    {
        try {
            $penting = [
                'Laporan Baru (Manual)',
                'Laporan Baru Perlu Diverifikasi',
                'Klaim Baru Diajukan',
                'Laporan Diverifikasi',
                'Klaim Disetujui',
                'Klaim Ditolak',
                'Laporan Dihubungkan',
                'Pengumuman Baru',
                'Laporan Diperbarui oleh User',
                'Temuan Baru Perlu Diverifikasi',
                'Klaim Dikonfirmasi Pemilik',
                'Klaim Ditolak Pemilik',
                'Saran Baru dari User',
                'Catatan Klaim Ditambahkan'
            ];
            
            if (!in_array($judul, $penting)) {
                return;
            }
            
            $admins = DB::table('users')->where('role', 'admin')->where('status', 'active')->get();
            foreach ($admins as $admin) {
                $this->createNotifikasi($admin->user_id, $judul, $pesan, $link);
            }
        } catch (\Exception $e) {
            Log::error('Error notifikasi ke admin: ' . $e->getMessage());
        }
    }

    // ===================== NOTIFIKASI KE SEMUA USER (HANYA PENGUMUMAN) =====================
    private function notifikasiKeSemuaUser($judul, $pesan, $link = null)
    {
        try {
            if ($judul != 'Pengumuman Baru') {
                return;
            }
            
            $users = DB::table('users')->where('role', 'user')->where('status', 'active')->get();
            foreach ($users as $user) {
                $existing = DB::table('notifikasi')
                    ->where('user_id', $user->user_id)
                    ->where('judul', 'Pengumuman Baru')
                    ->where('created_at', '>', now()->subDays(3))
                    ->first();
                
                if ($existing) {
                    continue;
                }
                
                $this->createNotifikasi($user->user_id, $judul, $pesan, $link);
            }
        } catch (\Exception $e) {
            Log::error('Error notifikasi ke semua user: ' . $e->getMessage());
        }
    }

    // ===================== HAPUS NOTIFIKASI LAMA =====================
    private function hapusNotifikasiLama()
    {
        try {
            $user = session('user');
            if (!$user || !isset($user->user_id)) return;
            
            DB::table('notifikasi')
                ->where('user_id', $user->user_id)
                ->where('is_dibaca', 1)
                ->where('created_at', '<', now()->subDays(5))
                ->delete();
            
            DB::table('notifikasi')
                ->where('user_id', $user->user_id)
                ->where('judul', 'Pengumuman Baru')
                ->where('created_at', '<', now()->subDays(3))
                ->delete();
            
            DB::table('notifikasi')
                ->where('user_id', $user->user_id)
                ->where('is_dibaca', 0)
                ->where('created_at', '<', now()->subDays(7))
                ->delete();
            
            $count = DB::table('notifikasi')
                ->where('user_id', $user->user_id)
                ->count();
            
            if ($count > 10) {
                $notifs = DB::table('notifikasi')
                    ->where('user_id', $user->user_id)
                    ->orderBy('created_at', 'desc')
                    ->skip(10)
                    ->take(100)
                    ->pluck('notifikasi_id');
                
                if ($notifs->isNotEmpty()) {
                    DB::table('notifikasi')->whereIn('notifikasi_id', $notifs)->delete();
                }
            }
            
        } catch (\Exception $e) {
            Log::error('Error hapus notifikasi lama: ' . $e->getMessage());
        }
    }

    // ===================== GENERATE NO LAPORAN =====================
    private function generateNoLaporan()
    {
        $lastLaporan = DB::table('laporan')
            ->orderBy('laporan_id', 'desc')
            ->first();

        if ($lastLaporan && $lastLaporan->no_laporan) {
            $lastNumber = (int) substr($lastLaporan->no_laporan, 1);
            $number = $lastNumber + 1;
        } else {
            $number = 1;
        }

        return '#' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    // ===================== DETEKSI KATEGORI OTOMATIS =====================
    private function autoDetectKategori($namaBarang)
    {
        $nama = strtolower(trim($namaBarang));
        
        $kategoriMap = [
            'Elektronik' => ['hp', 'handphone', 'smartphone', 'samsung', 'oppo', 'vivo', 'xiaomi', 'iphone', 'charger', 'kabel', 'powerbank', 'laptop', 'notebook', 'keyboard', 'mouse', 'headset', 'earphone', 'speaker', 'tv', 'monitor', 'harddisk', 'flashdisk', 'memory', 'ram', 'printer', 'scanner', 'router', 'modem', 'kamera', 'redmi', 'realme', 'asus', 'lenovo', 'acer', 'dell'],
            'Aksesoris' => ['gelang', 'cincin', 'kalung', 'anting', 'jam tangan', 'kacamata', 'topi', 'ikat pinggang', 'bros', 'pin'],
            'Kartu & Dokumen' => ['ktp', 'sim', 'atm', 'kartu', 'ktm', 'kartu mahasiswa', 'kartu pelajar', 'kartu dosen', 'ijazah', 'sertifikat', 'surat', 'dokumen', 'akta', 'paspor', 'visa', 'bpjs', 'npwp'],
            'Dompet & Tas' => ['dompet', 'wallet', 'tas', 'ransel', 'backpack', 'totebag', 'sling bag', 'koper', 'pouch'],
            'Kunci' => ['kunci', 'gantungan kunci', 'key', 'remote', 'smart key', 'keyless', 'kunci kost'],
            'Kendaraan & Transportasi' => ['sepeda', 'sepeda listrik', 'sepeda lipat', 'sepeda gunung', 'sepeda balap', 'bmx', 'skuter', 'scooter', 'skateboard', 'helm', 'motor', 'honda', 'mobil'],
            'Pakaian' => ['baju', 'kaos', 'kemeja', 'jaket', 'hoodie', 'sweater', 'celana', 'rok', 'sarung tangan', 'almet', 'almamater'],
            'Alas Kaki' => ['sepatu', 'sandal', 'boots', 'pansus', 'pantofel'],
            'Botol Minum' => ['botol', 'tumbler', 'termos'],
            'Alat Tulis & Buku' => ['buku', 'pulpen', 'pensil', 'penggaris', 'penghapus', 'spidol', 'stabilo', 'post it', 'kertas', 'amplop', 'map', 'binder', 'klip', 'stapler', 'notes'],
            'Lainnya' => []
        ];
        
        foreach ($kategoriMap as $kategori => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($nama, $keyword) !== false) {
                    $kategoriData = DB::table('kategori_barang')
                        ->where('nama_kategori', $kategori)
                        ->first();
                    
                    if ($kategoriData) {
                        return [
                            'kategori_id' => $kategoriData->kategori_id,
                            'nama_kategori' => $kategoriData->nama_kategori
                        ];
                    }
                }
            }
        }
        
        $defaultKategori = DB::table('kategori_barang')
            ->where('nama_kategori', 'Lainnya')
            ->first();
        
        return $defaultKategori ? [
            'kategori_id' => $defaultKategori->kategori_id,
            'nama_kategori' => $defaultKategori->nama_kategori
        ] : null;
    }

    // ===================== NOTIFIKASI JSON =====================
    public function notifikasiJson()
    {
        try {
            $user = session('user');
            if (!$user) {
                return response()->json(['count' => 0, 'notifikasi' => []]);
            }
            
            $this->hapusNotifikasiLama();
            
            $notifikasi = DB::table('notifikasi')
                ->where('user_id', $user->user_id)
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
                ->map(function($item) {
                    $item->judul = $this->cleanNotifikasi($item->judul);
                    $item->pesan = $this->cleanNotifikasi($item->pesan);
                    return $item;
                });
            
            $count = DB::table('notifikasi')
                ->where('user_id', $user->user_id)
                ->where('is_dibaca', false)
                ->count();
            
            return response()->json([
                'count' => $count,
                'notifikasi' => $notifikasi
            ]);
        } catch (\Exception $e) {
            Log::error('Error notifikasi json user: ' . $e->getMessage());
            return response()->json(['count' => 0, 'notifikasi' => []]);
        }
    }

    public function bacaNotifikasi($id)
    {
        try {
            $user = session('user');
            if (!$user) {
                return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
            }
            
            $notif = DB::table('notifikasi')->where('notifikasi_id', $id)->first();
            
            if (!$notif) {
                return back()->with('error', 'Notifikasi tidak ditemukan');
            }
            
            if ($notif->user_id != $user->user_id) {
                return back()->with('error', 'Anda tidak memiliki akses ke notifikasi ini');
            }
            
            DB::table('notifikasi')->where('notifikasi_id', $id)->update([
                'is_dibaca' => true,
                'updated_at' => now()
            ]);
            
            if ($notif->link) {
                return redirect($notif->link);
            }
            
            return back();
        } catch (\Exception $e) {
            Log::error('Error baca notifikasi user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan.');
        }
    }

    public function bacaSemuaNotifikasi()
    {
        try {
            $user = session('user');
            DB::table('notifikasi')->where('user_id', $user->user_id)->update([
                'is_dibaca' => true,
                'updated_at' => now()
            ]);
            return response()->json(['success' => true, 'message' => 'Semua notifikasi ditandai sudah dibaca']);
        } catch (\Exception $e) {
            Log::error('Error baca semua notifikasi user: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }

    // ===================== DASHBOARD =====================
    public function dashboard()
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');
            
            $this->hapusNotifikasiLama();
            
            $isNewUser = false;
            $laporanCount = DB::table('laporan')->where('user_id', $user->user_id)->count();
            $klaimCount = DB::table('klaim')->where('user_id', $user->user_id)->count();
            
            if ($laporanCount == 0 && $klaimCount == 0) {
                $isNewUser = true;
            }
            
            if ($isNewUser) {
                $existingWelcome = DB::table('notifikasi')
                    ->where('user_id', $user->user_id)
                    ->where('judul', 'like', '%Selamat Datang%')
                    ->first();
                
                if (!$existingWelcome) {
                    $this->createNotifikasi(
                        $user->user_id,
                        'Selamat Datang di Lost & Found Polbeng',
                        'Selamat datang ' . $user->nama . '. Anda telah berhasil bergabung. Silakan mulai dengan membuat laporan atau melihat galeri barang.',
                        '/user/galeri'
                    );
                    
                    $this->createNotifikasi(
                        $user->user_id,
                        'Panduan Singkat',
                        '1. Buat laporan jika kehilangan atau menemukan barang. 2. Cek galeri untuk melihat barang yang dilaporkan. 3. Ajukan klaim jika menemukan barang Anda.',
                        '/user/panduan'
                    );
                }
            }
            
            $batasPeringatan = Carbon::now()->subDays(23);
            $laporanAkanKadaluarsa = DB::table('laporan')
                ->where('user_id', $user->user_id)
                ->where('status', 'verified')
                ->where('created_at', '<', $batasPeringatan)
                ->where('created_at', '>', Carbon::now()->subDays(30))
                ->get();
            
            foreach ($laporanAkanKadaluarsa as $item) {
                $existingWarning = DB::table('notifikasi')
                    ->where('user_id', $user->user_id)
                    ->where('judul', 'like', '%Kadaluarsa%')
                    ->where('pesan', 'like', '%' . $item->nama_barang . '%')
                    ->where('created_at', '>', now()->subHours(24))
                    ->first();
                
                if (!$existingWarning) {
                    $this->createNotifikasi(
                        $user->user_id,
                        'Peringatan Kadaluarsa',
                        'Laporan "' . $item->nama_barang . '" akan segera kadaluarsa dalam ' . (30 - Carbon::parse($item->created_at)->diffInDays(now())) . ' hari. Segera ambil barang di Pos Satpam.',
                        '/user/galeri/detail/' . $item->laporan_id
                    );
                }
            }
            
            $laporanDisetujui = DB::table('laporan')
                ->where('user_id', $user->user_id)
                ->where('status', 'verified')
                ->count();
                
            $totalKlaim = DB::table('klaim')
                ->where('user_id', $user->user_id)
                ->count();
                
            $totalLaporan = DB::table('laporan')
                ->where('user_id', $user->user_id)
                ->count();
                
            $menunggu = $totalLaporan - $laporanDisetujui;
            
            $laporanTerbaru = DB::table('laporan')
                ->where('user_id', $user->user_id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
                
            $pengumuman = DB::table('pengumuman')
                ->where('is_active', 1)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.dashboard', compact(
                'laporanDisetujui', 'totalKlaim', 'menunggu', 'totalLaporan',
                'laporanTerbaru', 'pengumuman', 'laporanAkanKadaluarsa',
                'notifikasiCount', 'notifikasiList', 'isNewUser'
            ));
        } catch (\Exception $e) {
            Log::error('Error dashboard user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat dashboard.');
        }
    }

   // ===================== GALERI USER (DIPERBAIKI) =====================
public function galeriUser(Request $request)
{
    $check = $this->checkLogin();
    if ($check) return $check;

    try {
        $jenis = $request->get('jenis');
        
        $query = DB::table('laporan')
            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
            ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
            ->select(
                'laporan.*', 
                'lokasi.nama_lokasi', 
                'kategori_barang.nama_kategori'
            )
            ->where('laporan.status', 'verified'); // ✅ HANYA YANG TERVERIFIKASI
        
        if ($jenis == 'hilang') {
            $query->where('laporan.tipe_laporan', 'hilang');
        } elseif ($jenis == 'ditemukan') {
            $query->where('laporan.tipe_laporan', 'ditemukan');
        }
        
        // ✅ URUTKAN DARI YANG TERBARU
        $semuaBarang = $query->orderBy('laporan.created_at', 'desc')->paginate(12);

        $notifikasiCount = $this->getNotifikasiCount();
        $notifikasiList = $this->getNotifikasiList();
        
        return view('user.galeri', compact('semuaBarang', 'jenis', 'notifikasiCount', 'notifikasiList'));
    } catch (\Exception $e) {
        Log::error('Error galeri user: ' . $e->getMessage());
        return back()->with('error', 'Terjadi kesalahan saat memuat galeri.');
    }
}
    // ===================== DETAIL BARANG =====================
    public function detailBarang($id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $barang = DB::table('laporan')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->select(
                    'laporan.*', 
                    'lokasi.nama_lokasi', 
                    'kategori_barang.nama_kategori', 
                    'users.nama as nama_pelapor',
                    'users.nomor_hp'
                )
                ->where('laporan.laporan_id', $id)
                ->first();
                
            if (!$barang) {
                return redirect()->route('user.galeri')->with('error', 'Barang tidak ditemukan atau sudah dihapus.');
            }

            $previousUrl = url()->previous();
            $isFromDetailKlaim = str_contains($previousUrl, 'detail-klaim');
            
            if ($isFromDetailKlaim) {
                preg_match('/detail-klaim\/(\d+)/', $previousUrl, $matches);
                if (isset($matches[1])) {
                    session(['user_detail_back_to_klaim' => $matches[1]]);
                }
                session(['user_detail_back_url' => $previousUrl]);
            } else {
                if (!str_contains($previousUrl, '/user/galeri/detail/') && !str_contains($previousUrl, '/user/detail/')) {
                    session(['user_detail_back_url' => $previousUrl]);
                }
            }

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.detail', compact('barang', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error detail barang user: ' . $e->getMessage());
            return redirect()->route('user.galeri')->with('error', 'Terjadi kesalahan saat memuat detail barang.');
        }
    }

    // ===================== RIWAYAT & ARSIP =====================
    public function riwayatArsip(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');
            $tab = $request->get('tab', 'laporan');
            
            $queryLaporan = DB::table('laporan')
                ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->where('laporan.user_id', $user->user_id)
                ->select('laporan.*', 'kategori_barang.nama_kategori', 'lokasi.nama_lokasi', 'users.nama as nama_pelapor');

            if ($request->has('search_laporan') && $request->search_laporan != '') {
                $search = $request->search_laporan;
                $queryLaporan->where(function($q) use ($search) {
                    $q->where('laporan.nama_barang', 'like', '%' . $search . '%')
                      ->orWhere('kategori_barang.nama_kategori', 'like', '%' . $search . '%');
                });
            }

            if ($request->has('jenis_laporan') && $request->jenis_laporan != 'all' && $request->jenis_laporan != '') {
                $queryLaporan->where('laporan.tipe_laporan', $request->jenis_laporan);
            }

            if ($request->has('kategori_laporan') && $request->kategori_laporan != 'all' && $request->kategori_laporan != '') {
                $queryLaporan->where('laporan.kategori_id', $request->kategori_laporan);
            }

            if ($request->has('status_laporan') && $request->status_laporan != 'all' && $request->status_laporan != '') {
                $queryLaporan->where('laporan.status', $request->status_laporan);
            }

            $laporan = $queryLaporan->orderBy('laporan.created_at', 'desc')->paginate(10);

            $queryKlaim = DB::table('klaim')
                ->leftJoin('laporan', 'klaim.laporan_id', '=', 'laporan.laporan_id')
                ->leftJoin('users', 'klaim.user_id', '=', 'users.user_id')
                ->where('klaim.user_id', $user->user_id)
                ->select(
                    'klaim.*', 
                    'laporan.nama_barang', 
                    'laporan.tipe_laporan', 
                    'laporan.no_laporan',
                    'users.nama as nama_pengklaim',
                    'users.nomor_hp'
                );

            if ($request->has('search_klaim') && $request->search_klaim != '') {
                $search = $request->search_klaim;
                $queryKlaim->where('laporan.nama_barang', 'like', '%' . $search . '%');
            }

            if ($request->has('status_klaim') && $request->status_klaim != 'all' && $request->status_klaim != '') {
                $queryKlaim->where('klaim.status', $request->status_klaim);
            }

            $klaim = $queryKlaim->orderBy('klaim.created_at', 'desc')->paginate(10);

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.riwayat_arsip', compact(
                'laporan', 'klaim', 'tab',
                'notifikasiCount', 'notifikasiList'
            ));
        } catch (\Exception $e) {
            Log::error('Error riwayat arsip: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== DETAIL KLAIM USER =====================
    public function detailKlaimUser($id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');

            $klaim = DB::table('klaim')
                ->leftJoin('laporan', 'klaim.laporan_id', '=', 'laporan.laporan_id')
                ->leftJoin('users', 'klaim.user_id', '=', 'users.user_id')
                ->where('klaim.klaim_id', $id)
                ->where('klaim.user_id', $user->user_id)
                ->select(
                    'klaim.*', 
                    'laporan.nama_barang', 
                    'laporan.tipe_laporan', 
                    'laporan.no_laporan',
                    'laporan.deskripsi as deskripsi_barang',
                    'laporan.status as laporan_status',
                    'users.nama as nama_pengklaim',
                    'users.nomor_hp'
                )
                ->first();

            if (!$klaim) {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('error', 'Klaim tidak ditemukan');
            }

            $previousUrl = url()->previous();
            if (!str_contains($previousUrl, '/user/detail-klaim/')) {
                session(['user_klaim_detail_back_url' => $previousUrl]);
            }

            $laporan = DB::table('laporan')
                ->where('laporan_id', $klaim->laporan_id)
                ->first();

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.detail_klaim', compact('klaim', 'laporan', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error detail klaim user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat detail klaim.');
        }
    }

    // ===================== DOWNLOAD PDF PERNYATAAN =====================
    public function downloadPernyataan($id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');
            
            $laporan = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->where('laporan.laporan_id', $id)
                ->where('laporan.user_id', $user->user_id)
                ->select(
                    'laporan.*',
                    'users.nama as nama_pelapor',
                    'users.nomor_hp',
                    'users.nim_nip',
                    'kategori_barang.nama_kategori',
                    'lokasi.nama_lokasi'
                )
                ->first();

            if (!$laporan) {
                return back()->with('error', 'Laporan tidak ditemukan');
            }

            if ($laporan->status != 'verified' && $laporan->status != 'menunggu_pengambilan') {
                return back()->with('error', 'Laporan belum diverifikasi, belum bisa download pernyataan.');
            }

            if ($laporan->tipe_laporan != 'hilang') {
                return back()->with('error', 'PDF pernyataan hanya untuk laporan hilang.');
            }

            $profile = DB::table('profile_mahasiswa')
                ->where('user_id', $user->user_id)
                ->first();

            $html = '
            <html>
            <head>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        font-size: 10px;
                        line-height: 1.4;
                    }
                    .header { 
                        text-align: center; 
                        border-bottom: 2px solid #1e3a8a; 
                        padding-bottom: 10px; 
                        margin-bottom: 15px; 
                    }
                    .header h1 { 
                        color: #1e3a8a; 
                        margin: 0; 
                        font-size: 16px;
                    }
                    .header p { 
                        margin: 2px 0; 
                        color: #666; 
                        font-size: 9px;
                    }
                    .title { 
                        text-align: center; 
                        font-size: 14px; 
                        font-weight: bold; 
                        margin: 15px 0; 
                    }
                    .content { 
                        margin: 10px 0; 
                    }
                    .content p { 
                        line-height: 1.6; 
                        font-size: 10px;
                    }
                    .table-info { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin: 10px 0; 
                        font-size: 9px;
                    }
                    .table-info td { 
                        padding: 5px 8px; 
                        border: 1px solid #ddd; 
                    }
                    .table-info .label { 
                        background: #f3f4f6; 
                        font-weight: bold; 
                        width: 30%; 
                    }
                    .ttd { 
                        margin-top: 30px; 
                        display: flex; 
                        justify-content: space-between; 
                    }
                    .ttd div { 
                        text-align: center; 
                    }
                    .ttd .line { 
                        margin-top: 30px; 
                        border-top: 1px solid #000; 
                        width: 180px; 
                        display: inline-block; 
                    }
                    .ttd .label-ttd { 
                        margin-top: 3px; 
                        font-size: 9px; 
                    }
                    .footer { 
                        margin-top: 20px; 
                        text-align: center; 
                        font-size: 8px; 
                        color: #999;
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h1>POLITEKNIK NEGERI BENGKALIS</h1>
                    <p>Jl. Bathin Alam, Desa Sungai Alam, Kecamatan Bengkalis</p>
                    <p>Kabupaten Bengkalis, Provinsi Riau - Indonesia 28712</p>
                </div>

                <div class="title">
                    SURAT PERNYATAAN KEPEMILIKAN BARANG
                </div>

                <div class="content">
                    <p>Saya yang bertanda tangan di bawah ini:</p>
                    
                    <table class="table-info">
                        <tr>
                            <td class="label">Nama Lengkap</td>
                            <td>' . $user->nama . '</td>
                        </tr>
                        <tr>
                            <td class="label">NIM / NIP</td>
                            <td>' . ($profile->nim ?? $user->nim_nip ?? '-') . '</td>
                        </tr>
                        <tr>
                            <td class="label">Program Studi</td>
                            <td>' . ($profile->program_studi ?? '-') . '</td>
                        </tr>
                        <tr>
                            <td class="label">Nomor HP</td>
                            <td>' . $user->nomor_hp . '</td>
                        </tr>
                        <tr>
                            <td class="label">Nama Barang</td>
                            <td>' . $laporan->nama_barang . '</td>
                        </tr>
                        <tr>
                            <td class="label">Kategori</td>
                            <td>' . ($laporan->nama_kategori ?? '-') . '</td>
                        </tr>
                        <tr>
                            <td class="label">Lokasi Kejadian</td>
                            <td>' . ($laporan->nama_lokasi ?? '-') . '</td>
                        </tr>
                        <tr>
                            <td class="label">Tanggal Kejadian</td>
                            <td>' . Carbon::parse($laporan->tanggal_kejadian)->format('d F Y') . '</td>
                        </tr>
                        <tr>
                            <td class="label">Tanggal Laporan</td>
                            <td>' . Carbon::parse($laporan->created_at)->format('d F Y') . '</td>
                        </tr>
                    </table>

                    <p>
                        Dengan ini menyatakan bahwa barang dengan nama <strong>"' . $laporan->nama_barang . '"</strong> 
                        yang saya laporkan hilang pada tanggal ' . Carbon::parse($laporan->tanggal_kejadian)->format('d F Y') . ' 
                        adalah benar milik saya.
                    </p>

                    <p>
                        Saya bertanggung jawab penuh atas kebenaran data dan informasi yang saya sampaikan dalam laporan ini.
                        Apabila di kemudian hari terbukti data yang saya sampaikan tidak benar, saya bersedia menerima sanksi sesuai dengan ketentuan yang berlaku.
                    </p>

                    <p style="margin-top: 15px; text-align: right; font-size: 10px;">
                        Bengkalis, ' . Carbon::now()->format('d F Y') . '
                    </p>

                    <div class="ttd">
                        <div>
                            <p style="font-size: 10px; margin-bottom: 5px;">Mengetahui,</p>
                            <p style="font-size: 10px; margin: 0;">Kepala Satuan Pengamanan</p>
                            <div class="line"></div>
                            <p class="label-ttd">(_______________________)</p>
                        </div>
                        <div>
                            <p style="font-size: 10px; margin-bottom: 5px;">Yang Menyatakan,</p>
                            <p style="font-size: 10px; margin: 0;">' . $user->nama . '</p>
                            <div class="line"></div>
                            <p class="label-ttd">(_______________________)</p>
                        </div>
                    </div>
                </div>

                <div class="footer">
                    Dokumen ini dicetak dari Sistem Lost & Found - Politeknik Negeri Bengkalis
                </div>
            </body>
            </html>
            ';

            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 15,
                'margin_bottom' => 15,
                'default_font_size' => 10,
            ]);

            $mpdf->WriteHTML($html);

            $filename = 'pernyataan_' . ($laporan->no_laporan ?? '') . '_' . date('Ymd') . '.pdf';
            
            return $mpdf->Output($filename, 'D');

        } catch (\Exception $e) {
            Log::error('Error download pernyataan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat download pernyataan: ' . $e->getMessage());
        }
    }

    // ===================== FORM KLAIM =====================
    public function formKlaim($id)
    {
        if (!Session::has('user')) {
            $redirectUrl = route('user.klaim.form', $id);
            Session::put('redirect_after_login', $redirectUrl);
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu untuk mengklaim barang');
        }
        
        try {
            $barang = DB::table('laporan')
                ->where('laporan_id', $id)
                ->where('tipe_laporan', 'ditemukan')
                ->where('status', 'verified')
                ->first();
            
            if (!$barang) {
                return redirect()->route('user.galeri')->with('error', 'Barang tidak ditemukan atau sudah tidak tersedia');
            }
            
            $user = Session::get('user');

            $semuaBarang = collect();

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();
            
            return view('user.klaim', compact('barang', 'user', 'semuaBarang', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error form klaim: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat form klaim.');
        }
    }

    // ===================== PROSES KLAIM =====================
    public function prosesKlaim(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) return $check;
        
        $request->validate([
            'laporan_id' => 'required|exists:laporan,laporan_id',
            'deskripsi_bukti' => 'required|string|min:10|max:5000',
            'file_bukti.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,gif,mp4,mov,avi,webm'
        ], [
            'deskripsi_bukti.required' => 'Bukti kepemilikan wajib diisi.',
            'deskripsi_bukti.min' => 'Bukti kepemilikan minimal 10 karakter.',
            'deskripsi_bukti.max' => 'Bukti kepemilikan maksimal 5000 karakter.',
        ]);
        
        try {
            $user = Session::get('user');
            $laporanId = $request->laporan_id;
            
            $laporan = DB::table('laporan')->where('laporan_id', $laporanId)->first();
            
            if (!$laporan) {
                return back()->with('error', 'Laporan tidak ditemukan.');
            }
            
            if ($laporan->status != 'verified') {
                return back()->with('error', 'Laporan ini tidak dapat diklaim karena statusnya: ' . ucfirst($laporan->status) . '. Silakan hubungi admin.');
            }
            
            $klaimDisetujui = DB::table('klaim')
                ->where('laporan_id', $laporanId)
                ->where('status', 'disetujui')
                ->first();
            
            if ($klaimDisetujui) {
                return back()->with('error', 'Barang ini sudah diklaim dan sedang menunggu pengambilan.');
            }
            
            $klaimUser = DB::table('klaim')
                ->where('laporan_id', $laporanId)
                ->where('user_id', $user->user_id)
                ->first();
            
            if ($klaimUser) {
                if ($klaimUser->status == 'pending') {
                    return back()->with('error', 'Anda sudah mengajukan klaim untuk barang ini dan sedang menunggu verifikasi admin. Silakan tunggu.');
                }
                
                if ($klaimUser->status == 'disetujui') {
                    return back()->with('error', 'Anda sudah berhasil mengklaim barang ini. Silakan ambil barang di Pos Satpam.');
                }
                
                if ($klaimUser->status == 'ditolak') {
                    if ($klaimUser->bukti) {
                        $oldFiles = explode('|', $klaimUser->bukti);
                        foreach ($oldFiles as $oldFile) {
                            if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                                Storage::disk('public')->delete($oldFile);
                            }
                        }
                    }
                    DB::table('klaim')->where('klaim_id', $klaimUser->klaim_id)->delete();
                }
            }
            
            $klaimPendingLain = DB::table('klaim')
                ->where('laporan_id', $laporanId)
                ->where('status', 'pending')
                ->where('user_id', '!=', $user->user_id)
                ->first();
            
            if ($klaimPendingLain) {
                return back()->with('error', 'Barang ini sedang dalam proses klaim oleh pengguna lain. Tunggu hingga selesai.');
            }
            
            $filePaths = [];
            if ($request->hasFile('file_bukti')) {
                foreach ($request->file('file_bukti') as $file) {
                    if ($file->isValid()) {
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
                        $path = $file->storeAs('bukti_klaim', $filename, 'public');
                        $filePaths[] = $path;
                    }
                }
            }
            
            DB::beginTransaction();
            
            DB::table('klaim')->insert([
                'laporan_id' => $laporanId,
                'user_id' => $user->user_id,
                'bukti' => implode('|', $filePaths),
                'deskripsi_bukti' => $request->deskripsi_bukti,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            $this->createNotifikasi(
                $user->user_id,
                'Klaim Berhasil Diajukan',
                'Klaim untuk barang "' . ($laporan->nama_barang ?? '') . '" berhasil diajukan. Menunggu verifikasi admin.',
                '/user/riwayat-arsip?tab=klaim'
            );
            
            $admins = DB::table('users')->where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $this->createNotifikasi(
                    $admin->user_id,
                    'Klaim Baru Diajukan',
                    $user->nama . ' mengajukan klaim untuk barang ' . ($laporan->nama_barang ?? '') . ' (' . ($laporan->no_laporan ?? '') . ')',
                    '/admin/klaim-barang'
                );
            }
            
            DB::commit();
            
            return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('success', 'Klaim berhasil diajukan, menunggu verifikasi admin');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error proses klaim: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== FORM TEMUKAN =====================
    public function formTemukan($id)
    {
        if (!Session::has('user')) {
            $redirectUrl = route('user.temukan', $id);
            Session::put('redirect_after_login', $redirectUrl);
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu untuk melaporkan temuan');
        }

        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $barangHilang = DB::table('laporan')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->where('laporan.laporan_id', $id)
                ->where('laporan.tipe_laporan', 'hilang')
                ->where('laporan.status', 'verified')
                ->select('laporan.*', 'lokasi.nama_lokasi', 'kategori_barang.nama_kategori', 'users.nama as nama_pelapor')
                ->first();

            if (!$barangHilang) {
                return redirect()->route('user.galeri')->with('error', 'Barang tidak ditemukan');
            }

            $user = Session::get('user');
            $kategori = DB::table('kategori_barang')->get();
            $lokasi = DB::table('lokasi')->get();

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.form_temukan', compact('barangHilang', 'user', 'kategori', 'lokasi', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error form temukan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat form temukan.');
        }
    }

    // ===================== PROSES TEMUKAN =====================
    public function prosesTemukan(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        $request->validate([
            'laporan_hilang_id' => 'required|exists:laporan,laporan_id',
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori_barang,kategori_id',
            'lokasi_id' => 'required|exists:lokasi,lokasi_id',
            'deskripsi' => 'required|string|min:10|max:5000',
            'file_barang.*' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,mp4,mov,avi,webm',
            'pernyataan' => 'required|accepted'
        ]);

        try {
            $user = Session::get('user');

            $lokasi_id = $request->lokasi_id;
            $lokasiLainnya = DB::table('lokasi')->where('nama_lokasi', 'Lainnya')->first();
            
            if ($request->lokasi_id == $lokasiLainnya->lokasi_id && $request->lokasi_lainnya) {
                $existing = DB::table('lokasi')->where('nama_lokasi', $request->lokasi_lainnya)->first();
                if ($existing) {
                    $lokasi_id = $existing->lokasi_id;
                } else {
                    $lokasi_id = DB::table('lokasi')->insertGetId([
                        'nama_lokasi' => $request->lokasi_lainnya,
                        'deskripsi' => 'Lokasi tambahan dari input user',
                        'created_at' => now()
                    ]);
                }
            }

            $kategori_id = $request->kategori_id;
            if (empty($kategori_id) || $kategori_id == '') {
                $detected = $this->autoDetectKategori($request->nama_barang);
                if ($detected && isset($detected['kategori_id'])) {
                    $kategori_id = $detected['kategori_id'];
                }
            }

            $filePaths = [];
            if ($request->hasFile('file_barang')) {
                foreach ($request->file('file_barang') as $file) {
                    if ($file->isValid()) {
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
                        $path = $file->storeAs('laporan', $filename, 'public');
                        $filePaths[] = $path;
                    }
                }
            }

            $no_laporan = $this->generateNoLaporan();

            DB::beginTransaction();

            $laporan_id = DB::table('laporan')->insertGetId([
                'user_id' => $user->user_id,
                'no_laporan' => $no_laporan,
                'tipe_laporan' => 'ditemukan',
                'nama_barang' => $request->nama_barang,
                'kategori_id' => $kategori_id,
                'lokasi_id' => $lokasi_id,
                'deskripsi' => $request->deskripsi,
                'foto_barang' => implode('|', $filePaths),
                'tanggal_kejadian' => $request->tanggal_kejadian ?? now()->toDateString(),
                'status' => 'pending',
                'cocok_dengan' => $request->laporan_hilang_id,
                'catatan_admin' => 'Pernyataan: ' . ($request->pernyataan ? 'Disetujui' : 'Tidak disetujui'),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::table('laporan')->where('laporan_id', $request->laporan_hilang_id)->update([
                'cocok_dengan' => $laporan_id,
                'updated_at' => now()
            ]);

            $barangHilang = DB::table('laporan')->where('laporan_id', $request->laporan_hilang_id)->first();

            $this->createNotifikasi(
                $user->user_id,
                'Laporan Temuan Berhasil Dikirim',
                'Laporan temuan untuk "' . $request->nama_barang . '" (' . $no_laporan . ') berhasil dikirim. Admin akan segera memproses.',
                '/user/riwayat-arsip?tab=laporan'
            );

            $admins = DB::table('users')->where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $this->createNotifikasi(
                    $admin->user_id,
                    'Temuan Baru Perlu Diverifikasi',
                    $user->nama . ' melaporkan temuan untuk: ' . ($barangHilang->nama_barang ?? '') . ' (' . ($barangHilang->no_laporan ?? '') . ')',
                    '/admin/detail/' . $laporan_id
                );
            }

            if ($barangHilang && $barangHilang->user_id) {
                $this->createNotifikasi(
                    $barangHilang->user_id,
                    'Barang Anda Dilaporkan Ditemukan',
                    'Seseorang melaporkan temuan yang mirip dengan barang Anda "' . ($barangHilang->nama_barang ?? '') . '". Admin akan segera memproses.',
                    '/user/galeri/detail/' . $barangHilang->laporan_id
                );
            }
            
            DB::commit();
            return redirect()->route('user.riwayat.arsip', ['tab' => 'laporan'])->with('success', 'Laporan temuan berhasil dikirim! Admin akan segera memproses.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error proses temukan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    // ===================== KONFIRMASI TEMUAN =====================
    public function konfirmasiTemuan(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');
            $barang = DB::table('laporan')->where('laporan_id', $id)->first();
            
            if (!$barang || $barang->user_id != $user->user_id) {
                return back()->with('error', 'Anda tidak memiliki akses');
            }

            if ($barang->tipe_laporan != 'hilang') {
                return back()->with('error', 'Hanya laporan hilang yang bisa dikonfirmasi');
            }

            $temuan = DB::table('laporan')
                ->where('laporan_id', $barang->cocok_dengan)
                ->where('tipe_laporan', 'ditemukan')
                ->first();

            if (!$temuan) {
                return back()->with('error', 'Tidak ada laporan temuan yang terhubung');
            }

            DB::beginTransaction();

            DB::table('laporan')->where('laporan_id', $id)->update([
                'status' => 'menunggu_pengambilan',
                'updated_at' => now()
            ]);

            DB::table('laporan')->where('laporan_id', $temuan->laporan_id)->update([
                'status' => 'menunggu_pengambilan',
                'updated_at' => now()
            ]);

            DB::table('laporan')->where('laporan_id', $id)->update([
                'catatan_admin' => 'Pemilik mengkonfirmasi barang ini miliknya. Silakan ambil barang di Pos Satpam.',
                'updated_at' => now()
            ]);

            DB::table('klaim')->insert([
                'laporan_id' => $id,
                'user_id' => $user->user_id,
                'bukti' => null,
                'deskripsi_bukti' => 'Dikonfirmasi langsung oleh pemilik melalui fitur Temukan.',
                'status' => 'disetujui',
                'catatan_admin' => 'Dikonfirmasi oleh pemilik. Menunggu pengambilan.',
                'tanggal_konfirmasi_ambil' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->createNotifikasi(
                $temuan->user_id,
                'Klaim Disetujui oleh Pemilik',
                'Pemilik barang (' . $user->nama . ') telah mengkonfirmasi bahwa ' . $barang->nama_barang . ' adalah miliknya. Terima kasih telah melapor.',
                '/user/galeri/detail/' . $temuan->laporan_id
            );

            $admins = DB::table('users')->where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $this->createNotifikasi(
                    $admin->user_id,
                    'Klaim Dikonfirmasi Pemilik',
                    $user->nama . ' mengkonfirmasi bahwa ' . $barang->nama_barang . ' adalah miliknya. Menunggu pengambilan barang.',
                    '/admin/detail/' . $id
                );
            }
            
            DB::commit();
            return back()->with('success', 'Anda telah mengkonfirmasi bahwa ini adalah barang Anda. Silakan datang ke Pos Satpam untuk mengambil barang.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error konfirmasi temuan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== TOLAK TEMUAN =====================
    public function tolakTemuan(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        $request->validate([
            'alasan' => 'required|string|min:10|max:1000'
        ]);

        try {
            $user = Session::get('user');
            $barang = DB::table('laporan')->where('laporan_id', $id)->first();
            
            if (!$barang || $barang->user_id != $user->user_id) {
                return back()->with('error', 'Anda tidak memiliki akses');
            }

            if ($barang->tipe_laporan != 'hilang') {
                return back()->with('error', 'Hanya laporan hilang yang bisa ditolak');
            }

            $temuan = DB::table('laporan')
                ->where('laporan_id', $barang->cocok_dengan)
                ->where('tipe_laporan', 'ditemukan')
                ->first();

            if (!$temuan) {
                return back()->with('error', 'Tidak ada laporan temuan yang terhubung');
            }

            DB::beginTransaction();

            DB::table('laporan')->where('laporan_id', $id)->update([
                'status' => 'verified',
                'cocok_dengan' => null,
                'updated_at' => now()
            ]);

            DB::table('laporan')->where('laporan_id', $temuan->laporan_id)->update([
                'status' => 'verified',
                'cocok_dengan' => null,
                'alasan_tolak' => 'Pemilik menolak. Alasan: ' . $request->alasan,
                'updated_at' => now()
            ]);

            $this->createNotifikasi(
                $temuan->user_id,
                'Klaim Ditolak oleh Pemilik',
                'Pemilik barang menyatakan bahwa ' . $barang->nama_barang . ' bukan miliknya. Alasan: ' . $request->alasan,
                '/user/galeri/detail/' . $temuan->laporan_id
            );

            $admins = DB::table('users')->where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $this->createNotifikasi(
                    $admin->user_id,
                    'Klaim Ditolak Pemilik',
                    $user->nama . ' menolak klaim untuk ' . $barang->nama_barang . '. Alasan: ' . $request->alasan,
                    '/admin/detail/' . $id
                );
            }
            
            DB::commit();
            return back()->with('success', 'Penolakan berhasil dikirim. Admin akan meninjau ulang.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error tolak temuan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== FORM LAPORAN =====================
    public function formLaporan()
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $kategori = DB::table('kategori_barang')->get();
            $lokasi = DB::table('lokasi')->get();

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.buat_laporan', compact('kategori', 'lokasi', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error form laporan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat form laporan.');
        }
    }

    // ===================== STORE LAPORAN =====================
    public function storeLaporan(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        $request->validate([
            'tipe_laporan' => 'required|in:hilang,ditemukan',
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori_barang,kategori_id',
            'lokasi_id' => 'required|exists:lokasi,lokasi_id',
            'tanggal_kejadian' => 'required|date|before_or_equal:today',
            'deskripsi' => 'required|string|min:10|max:5000',
            'file_barang.*' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,mp4,mov,avi,webm',
            'pernyataan' => 'required|accepted'
        ]);

        try {
            $user = Session::get('user');

            $lokasi_id = $request->lokasi_id;
            $lokasiLainnya = DB::table('lokasi')->where('nama_lokasi', 'Lainnya')->first();
            
            if ($request->lokasi_id == $lokasiLainnya->lokasi_id && $request->lokasi_lainnya) {
                $existing = DB::table('lokasi')->where('nama_lokasi', $request->lokasi_lainnya)->first();
                if ($existing) {
                    $lokasi_id = $existing->lokasi_id;
                } else {
                    $lokasi_id = DB::table('lokasi')->insertGetId([
                        'nama_lokasi' => $request->lokasi_lainnya,
                        'deskripsi' => 'Lokasi tambahan dari input user',
                        'created_at' => now()
                    ]);
                }
            }

            $kategori_id = $request->kategori_id;
            if (empty($kategori_id) || $kategori_id == '') {
                $detected = $this->autoDetectKategori($request->nama_barang);
                if ($detected && isset($detected['kategori_id'])) {
                    $kategori_id = $detected['kategori_id'];
                }
            }

            $no_laporan = $this->generateNoLaporan();

            $filePaths = [];
            if ($request->hasFile('file_barang')) {
                foreach ($request->file('file_barang') as $file) {
                    if ($file->isValid()) {
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
                        $path = $file->storeAs('laporan', $filename, 'public');
                        $filePaths[] = $path;
                    }
                }
            }

            $cekDuplikat = DB::table('laporan')
                ->where('user_id', $user->user_id)
                ->where('nama_barang', $request->nama_barang)
                ->where('tipe_laporan', $request->tipe_laporan)
                ->whereIn('status', ['pending', 'verified'])
                ->where('created_at', '>', now()->subHours(24))
                ->first();

            if ($cekDuplikat) {
                return back()->with('error', 'Anda sudah membuat laporan untuk barang "' . $request->nama_barang . '" dalam 24 jam terakhir. Silakan cek riwayat laporan Anda.')->withInput();
            }

            DB::beginTransaction();

            $laporan_id = DB::table('laporan')->insertGetId([
                'user_id' => $user->user_id,
                'no_laporan' => $no_laporan,
                'tipe_laporan' => $request->tipe_laporan,
                'nama_barang' => $request->nama_barang,
                'kategori_id' => $kategori_id,
                'lokasi_id' => $lokasi_id,
                'deskripsi' => $request->deskripsi,
                'foto_barang' => implode('|', $filePaths),
                'tanggal_kejadian' => $request->tanggal_kejadian,
                'status' => 'pending',
                'catatan_admin' => 'Pernyataan: ' . ($request->pernyataan ? 'Disetujui' : 'Tidak disetujui'),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->createNotifikasi(
                $user->user_id,
                'Laporan Berhasil Dikirim',
                'Laporan "' . $request->nama_barang . '" (' . $no_laporan . ') berhasil dikirim. Menunggu verifikasi admin.',
                '/user/riwayat-arsip?tab=laporan'
            );

            $admins = DB::table('users')->where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $this->createNotifikasi(
                    $admin->user_id,
                    'Laporan Baru Perlu Diverifikasi',
                    $user->nama . ' melaporkan: ' . $request->nama_barang . ' (' . $no_laporan . ') - Tipe: ' . ucfirst($request->tipe_laporan),
                    '/admin/detail/' . $laporan_id
                );
            }
            
            DB::commit();
            return redirect()->route('user.riwayat.arsip', ['tab' => 'laporan'])->with('success', 'Laporan ' . $no_laporan . ' berhasil dikirim');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error store laporan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    // ===================== EDIT LAPORAN =====================
    public function editLaporan($id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');
            
            $laporan = DB::table('laporan')
                ->where('laporan_id', $id)
                ->where('user_id', $user->user_id)
                ->first();

            if (!$laporan) {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'laporan'])->with('error', 'Laporan tidak ditemukan');
            }

            if (!in_array($laporan->status, ['pending', 'ditolak'])) {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'laporan'])->with('error', 'Laporan dengan status "' . ucfirst($laporan->status) . '" tidak bisa diedit.');
            }

            $kategori = DB::table('kategori_barang')->get();
            $lokasi = DB::table('lokasi')->get();
            
            $oldFiles = $laporan->foto_barang ? explode('|', $laporan->foto_barang) : [];
            
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.edit_laporan', compact('laporan', 'kategori', 'lokasi', 'oldFiles', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error edit laporan user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== UPDATE LAPORAN =====================
    public function updateLaporan(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        $request->validate([
            'tipe_laporan' => 'required|in:hilang,ditemukan',
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori_barang,kategori_id',
            'lokasi_id' => 'required|exists:lokasi,lokasi_id',
            'tanggal_kejadian' => 'required|date|before_or_equal:today',
            'deskripsi' => 'required|string|min:10|max:5000',
            'file_barang.*' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,mp4,mov,avi,webm'
        ]);

        try {
            $user = Session::get('user');

            $laporan = DB::table('laporan')
                ->where('laporan_id', $id)
                ->where('user_id', $user->user_id)
                ->first();

            if (!$laporan) {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'laporan'])->with('error', 'Laporan tidak ditemukan');
            }

            if (!in_array($laporan->status, ['pending', 'ditolak'])) {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'laporan'])->with('error', 'Laporan dengan status "' . ucfirst($laporan->status) . '" tidak bisa diedit.');
            }

            $lokasi_id = $request->lokasi_id;
            $lokasiLainnya = DB::table('lokasi')->where('nama_lokasi', 'Lainnya')->first();
            
            if ($request->lokasi_id == $lokasiLainnya->lokasi_id && $request->lokasi_lainnya) {
                $existing = DB::table('lokasi')->where('nama_lokasi', $request->lokasi_lainnya)->first();
                if ($existing) {
                    $lokasi_id = $existing->lokasi_id;
                } else {
                    $lokasi_id = DB::table('lokasi')->insertGetId([
                        'nama_lokasi' => $request->lokasi_lainnya,
                        'deskripsi' => 'Lokasi tambahan dari input user',
                        'created_at' => now()
                    ]);
                }
            }

            $kategori_id = $request->kategori_id;
            if (empty($kategori_id) || $kategori_id == '') {
                $detected = $this->autoDetectKategori($request->nama_barang);
                if ($detected && isset($detected['kategori_id'])) {
                    $kategori_id = $detected['kategori_id'];
                }
            }

            $updateData = [
                'tipe_laporan' => $request->tipe_laporan,
                'nama_barang' => $request->nama_barang,
                'kategori_id' => $kategori_id,
                'lokasi_id' => $lokasi_id,
                'tanggal_kejadian' => $request->tanggal_kejadian,
                'deskripsi' => $request->deskripsi,
                'status' => 'pending',
                'alasan_tolak' => null,
                'cocok_dengan' => null,
                'skor_cocok' => null,
                'updated_at' => now()
            ];

            if ($request->hasFile('file_barang')) {
                if ($laporan->foto_barang) {
                    $oldFiles = explode('|', $laporan->foto_barang);
                    foreach ($oldFiles as $oldFile) {
                        if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                            Storage::disk('public')->delete($oldFile);
                        }
                    }
                }
                
                $filePaths = [];
                foreach ($request->file('file_barang') as $file) {
                    if ($file->isValid()) {
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
                        $path = $file->storeAs('laporan', $filename, 'public');
                        $filePaths[] = $path;
                    }
                }
                $updateData['foto_barang'] = implode('|', $filePaths);
            }

            DB::beginTransaction();

            DB::table('laporan')->where('laporan_id', $id)->where('user_id', $user->user_id)->update($updateData);

            DB::table('klaim')
                ->where('laporan_id', $id)
                ->where('status', 'ditolak')
                ->delete();

            $updatedLaporan = DB::table('laporan')->where('laporan_id', $id)->first();
            
            $admins = DB::table('users')->where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $this->createNotifikasi(
                    $admin->user_id,
                    'Laporan Diperbarui oleh User',
                    $user->nama . ' memperbarui laporan: ' . $updatedLaporan->nama_barang . ' (' . $updatedLaporan->no_laporan . ') - Status direset ke Menunggu Verifikasi',
                    '/admin/detail/' . $id
                );
            }
            
            $this->createNotifikasi(
                $user->user_id,
                'Laporan Berhasil Diperbarui',
                'Laporan "' . $updatedLaporan->nama_barang . '" (' . $updatedLaporan->no_laporan . ') berhasil diperbarui dan menunggu verifikasi ulang.',
                '/user/riwayat-arsip?tab=laporan'
            );
            
            DB::commit();
            return redirect()->route('user.riwayat.arsip', ['tab' => 'laporan'])->with('success', 'Laporan berhasil diperbarui dan menunggu verifikasi ulang.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update laporan user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== EDIT KLAIM =====================
    public function editKlaim($id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');

            $klaim = DB::table('klaim')
                ->leftJoin('laporan', 'klaim.laporan_id', '=', 'laporan.laporan_id')
                ->where('klaim.klaim_id', $id)
                ->where('klaim.user_id', $user->user_id)
                ->select(
                    'klaim.*', 
                    'laporan.nama_barang', 
                    'laporan.tipe_laporan', 
                    'laporan.no_laporan',
                    'laporan.status as laporan_status'
                )
                ->first();

            if (!$klaim) {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('error', 'Klaim tidak ditemukan');
            }

            if ($klaim->status != 'pending') {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('error', 'Klaim tidak dapat diedit karena sudah diproses');
            }

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.edit_klaim', compact('klaim', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error edit klaim: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== UPDATE KLAIM =====================
    public function updateKlaim(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        $request->validate([
            'deskripsi_bukti' => 'required|string|min:10|max:5000',
            'file_bukti.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,gif,mp4,mov,avi,webm'
        ]);

        try {
            $user = Session::get('user');

            $klaim = DB::table('klaim')
                ->where('klaim_id', $id)
                ->where('user_id', $user->user_id)
                ->first();

            if (!$klaim) {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('error', 'Klaim tidak ditemukan');
            }

            if ($klaim->status != 'pending') {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('error', 'Klaim tidak dapat diedit karena sudah diproses');
            }

            $updateData = [
                'deskripsi_bukti' => $request->deskripsi_bukti,
                'updated_at' => now()
            ];

            if ($request->hasFile('file_bukti')) {
                if ($klaim->bukti) {
                    $oldFiles = explode('|', $klaim->bukti);
                    foreach ($oldFiles as $oldFile) {
                        if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                            Storage::disk('public')->delete($oldFile);
                        }
                    }
                }
                
                $filePaths = [];
                foreach ($request->file('file_bukti') as $file) {
                    if ($file->isValid()) {
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
                        $path = $file->storeAs('bukti_klaim', $filename, 'public');
                        $filePaths[] = $path;
                    }
                }
                if (!empty($filePaths)) {
                    $updateData['bukti'] = implode('|', $filePaths);
                }
            }

            DB::table('klaim')->where('klaim_id', $id)->update($updateData);

            return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('success', 'Klaim berhasil diperbarui');
            
        } catch (\Exception $e) {
            Log::error('Error update klaim: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== BATAL KLAIM =====================
    public function batalKlaim($id)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');

            $klaim = DB::table('klaim')
                ->where('klaim_id', $id)
                ->where('user_id', $user->user_id)
                ->first();

            if (!$klaim) {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('error', 'Klaim tidak ditemukan');
            }

            if ($klaim->status != 'pending') {
                return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('error', 'Klaim tidak dapat dibatalkan karena sudah diproses');
            }

            if ($klaim->bukti) {
                $files = explode('|', $klaim->bukti);
                foreach ($files as $file) {
                    if ($file && Storage::disk('public')->exists($file)) {
                        Storage::disk('public')->delete($file);
                    }
                }
            }

            DB::table('klaim')->where('klaim_id', $id)->delete();

            return redirect()->route('user.riwayat.arsip', ['tab' => 'klaim'])->with('success', 'Klaim berhasil dibatalkan');
        } catch (\Exception $e) {
            Log::error('Error batal klaim: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== PENGUMUMAN USER =====================
    public function pengumumanUser()
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $pengumuman = DB::table('pengumuman')
                ->where('is_active', 1)
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.pengumuman', compact('pengumuman', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error pengumuman user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat pengumuman.');
        }
    }

    // ===================== PROFIL USER =====================
    public function profil()
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        try {
            $user = Session::get('user');
            
            $profileDetail = DB::table('profile_mahasiswa')
                ->where('user_id', $user->user_id)
                ->first();
            
            if (!$profileDetail) {
                $profileDetail = (object) [
                    'nim' => $user->nim_nip ?? '',
                    'program_studi' => 'D3 Teknik Informatika',
                    'semester' => 1,
                    'tahun_masuk' => date('Y'),
                    'foto' => null
                ];
            }

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();
            
            return view('user.profil', compact('user', 'profileDetail', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error profil user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat profil.');
        }
    }

    // ===================== UPDATE PROFIL USER =====================
    public function updateProfil(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        $request->validate([
            'nama' => 'required|string|min:3|max:60',
            'nomor_hp' => 'required|string|min:10|max:15',
            'email' => 'nullable|email|max:100',
            'nim' => 'nullable|string|max:20',
            'program_studi' => 'nullable|string|max:50',
            'semester' => 'nullable|integer|min:1|max:14',
            'tahun_masuk' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        try {
            $user = Session::get('user');

            DB::beginTransaction();

            DB::table('users')
                ->where('user_id', $user->user_id)
                ->update([
                    'nama' => $request->nama,
                    'nomor_hp' => $request->nomor_hp,
                    'email' => $request->email,
                    'nim_nip' => $request->nim,
                    'updated_at' => now()
                ]);

            $existingProfile = DB::table('profile_mahasiswa')
                ->where('user_id', $user->user_id)
                ->first();

            if ($existingProfile) {
                DB::table('profile_mahasiswa')
                    ->where('user_id', $user->user_id)
                    ->update([
                        'nim' => $request->nim,
                        'program_studi' => $request->program_studi,
                        'semester' => $request->semester,
                        'tahun_masuk' => $request->tahun_masuk,
                        'updated_at' => now()
                    ]);
            } else {
                DB::table('profile_mahasiswa')->insert([
                    'user_id' => $user->user_id,
                    'nim' => $request->nim,
                    'program_studi' => $request->program_studi,
                    'semester' => $request->semester,
                    'tahun_masuk' => $request->tahun_masuk,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            $userBaru = DB::table('users')->where('user_id', $user->user_id)->first();
            Session::put('user', $userBaru);
            
            DB::commit();
            return back()->with('success', 'Profil berhasil diupdate');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update profil user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== UPDATE PASSWORD USER =====================
    public function updatePassword(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|max:8',
            'konfirmasi_password' => 'required|same:password_baru'
        ]);

        try {
            $user = Session::get('user');

            // ✅ CEK HASH BCRYPT TERLEBIH DAHULU
            $passwordValid = false;
            try {
                if (Hash::check($request->password_lama, $user->password)) {
                    $passwordValid = true;
                }
            } catch (\Exception $e) {
                Log::error('Hash check failed in user updatePassword: ' . $e->getMessage());
            }

            // ✅ FALLBACK: CEK PLAIN TEXT
            if (!$passwordValid && $user->password === $request->password_lama) {
                $passwordValid = true;
            }

            if (!$passwordValid) {
                return back()->with('error', 'Password lama salah');
            }

            if ($user->password === $request->password_baru) {
                return back()->with('error', 'Password baru tidak boleh sama dengan password lama');
            }

            DB::beginTransaction();

            DB::table('users')
                ->where('user_id', $user->user_id)
                ->update([
                    'password' => Hash::make($request->password_baru),
                    'updated_at' => now()
                ]);

            $userBaru = DB::table('users')->where('user_id', $user->user_id)->first();
            Session::put('user', $userBaru);
            
            DB::commit();
            return back()->with('success', 'Password berhasil diubah');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update password user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== PANDUAN USER =====================
    public function panduanUser()
    {
        $check = $this->checkLogin();
        if ($check) return $check;
        
        try {
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.panduan', compact('notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error panduan user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan.');
        }
    }

    // ===================== KONTAK USER =====================
    public function kontakUser()
    {
        $check = $this->checkLogin();
        if ($check) return $check;
        
        try {
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('user.kontak', compact('notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error kontak user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan.');
        }
    }

    // ===================== KIRIM SARAN DARI USER =====================
    public function kirimSaranUser(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) return $check;

        $request->validate([
            'nama' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:100',
            'saran' => 'required|string|min:10|max:5000'
        ]);

        try {
            $user = Session::get('user');

            DB::table('pesan_kontak')->insert([
                'nama' => $request->nama,
                'email' => $request->email,
                'kontak' => $request->email,
                'pesan' => $request->saran,
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $admins = DB::table('users')->where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $this->createNotifikasi(
                    $admin->user_id,
                    'Saran Baru dari User',
                    $user->nama . ' mengirim saran: ' . Str::limit($request->saran, 100),
                    '/admin/kontak-bantuan'
                );
            }

            return redirect()->route('user.kontak')->with('success', 'Saran Anda telah terkirim. Terima kasih atas masukannya.');
        } catch (\Exception $e) {
            Log::error('Error kirim saran user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengirim saran. Silakan coba lagi.');
        }
    }
}