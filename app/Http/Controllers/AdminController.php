<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AdminController extends Controller
{
    // ===================== HELPER FUNCTIONS =====================
    private function checkLogin()
    {
        if (!Session::has('user') || Session::get('user')->role !== 'admin') {
            return redirect('/login')->with('error', 'Silakan login sebagai admin');
        }
        return null;
    }

    private function getNotifikasiCount()
    {
        $admin = session('user');
        if (!$admin || !isset($admin->user_id)) {
            return 0;
        }
        return DB::table('notifikasi')
            ->where('user_id', $admin->user_id)
            ->where('is_dibaca', false)
            ->count();
    }

    private function getNotifikasiList()
    {
        $admin = session('user');
        if (!$admin || !isset($admin->user_id)) {
            return [];
        }
        return DB::table('notifikasi')
            ->where('user_id', $admin->user_id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    // ===================== CLEAN NOTIFIKASI =====================
    private function cleanNotifikasi($text)
    {
        if (empty($text)) {
            return '';
        }
        $text = preg_replace('/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u', '', $text);
        $text = trim(preg_replace('/\s+/', ' ', $text));
        return $text;
    }

    private function createNotifikasi($userId, $judul, $pesan, $link = null)
    {
        try {
            $user = DB::table('users')->where('user_id', $userId)->where('status', 'active')->first();
            if (!$user) {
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
                'Catatan Klaim Ditambahkan',
                'Pengambilan Dibatalkan'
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

    // ===================== NOTIFIKASI KE SEMUA USER =====================
    private function notifikasiKeSemuaUser($judul, $pesan, $link = null)
    {
        try {
            $penting = [
                'Pengumuman Baru',
                'Laporan Disetujui',
                'Klaim Disetujui',
                'Klaim Ditolak',
                'Barang Siap Diambil',
                'Barang Sudah Diambil'
            ];
            
            if (!in_array($judul, $penting)) {
                return;
            }
            
            $users = DB::table('users')->where('role', 'user')->where('status', 'active')->get();
            foreach ($users as $user) {
                if ($judul == 'Pengumuman Baru') {
                    $existing = DB::table('notifikasi')
                        ->where('user_id', $user->user_id)
                        ->where('judul', 'Pengumuman Baru')
                        ->where('created_at', '>', now()->subDay())
                        ->first();
                    
                    if ($existing) {
                        continue;
                    }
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
            DB::table('notifikasi')
                ->where('is_dibaca', 1)
                ->where('created_at', '<', now()->subDays(7))
                ->delete();
            
            DB::table('notifikasi')
                ->where('judul', 'like', '%Pengumuman%')
                ->where('created_at', '<', now()->subDays(3))
                ->delete();
            
            $admins = DB::table('notifikasi')
                ->select('user_id')
                ->groupBy('user_id')
                ->havingRaw('COUNT(*) > 15')
                ->get();
            
            foreach ($admins as $admin) {
                $notifs = DB::table('notifikasi')
                    ->where('user_id', $admin->user_id)
                    ->orderBy('created_at', 'desc')
                    ->skip(15)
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

    // ===================== FUNGSI BUAT NOMOR LAPORAN =====================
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

    // ===================== HITUNG SKOR COCOKOLOGI (DIPERBAIKI) =====================
    private function hitungSkorCocok($laporan1, $laporan2)
    {
        $skor = 0;
        $alasan = [];
        
        // 1. CEK NAMA BARANG (BOBOT 50%)
        $nama1 = strtolower(trim($laporan1->nama_barang ?? ''));
        $nama2 = strtolower(trim($laporan2->nama_barang ?? ''));
        
        if (empty($nama1) || empty($nama2)) {
            return ['skor' => 0, 'alasan' => ['Nama barang tidak lengkap']];
        }
        
        // CEK NAMA SAMA PERSIS
        if ($nama1 === $nama2) {
            $skor += 50;
            $alasan[] = 'Nama sama persis (+50)';
        } 
        // CEK NAMA MENGANDUNG
        elseif (strpos($nama1, $nama2) !== false || strpos($nama2, $nama1) !== false) {
            similar_text($nama1, $nama2, $persenNama);
            if ($persenNama >= 60) {
                $skor += round(($persenNama / 100) * 40, 0);
                $alasan[] = 'Nama mirip (' . round($persenNama) . '% mirip) +' . round(($persenNama / 100) * 40, 0);
            } else {
                $alasan[] = 'Nama terlalu berbeda (' . round($persenNama) . '% mirip) - SKIP';
                return ['skor' => 0, 'alasan' => $alasan];
            }
        } 
        else {
            similar_text($nama1, $nama2, $persenNama);
            if ($persenNama >= 50) {
                $skor += round(($persenNama / 100) * 30, 0);
                $alasan[] = 'Nama mirip (' . round($persenNama) . '% mirip) +' . round(($persenNama / 100) * 30, 0);
            } else {
                $alasan[] = 'Nama berbeda (' . round($persenNama) . '% mirip) - SKIP';
                return ['skor' => 0, 'alasan' => $alasan];
            }
        }
        
        // 2. CEK KATEGORI (BOBOT 30%)
        if (isset($laporan1->kategori_id) && isset($laporan2->kategori_id)) {
            if ($laporan1->kategori_id == $laporan2->kategori_id) {
                $skor += 30;
                $alasan[] = 'Kategori sama (+30)';
            } else {
                $alasan[] = 'Kategori berbeda (0)';
            }
        }
        
        // 3. CEK LOKASI (BOBOT 10%)
        if (isset($laporan1->lokasi_id) && isset($laporan2->lokasi_id)) {
            if ($laporan1->lokasi_id == $laporan2->lokasi_id) {
                $skor += 10;
                $alasan[] = 'Lokasi sama (+10)';
            }
        }
        
        // 4. CEK KEYWORD DI DESKRIPSI (BOBOT 10%)
        $desk1 = strtolower($laporan1->deskripsi ?? '');
        $desk2 = strtolower($laporan2->deskripsi ?? '');
        
        $keywords = ['warna', 'hitam', 'putih', 'biru', 'merah', 'kuning', 'hijau', 
                     'stiker', 'gantungan', 'case', 'cover', 'layar', 'merek', 'tipe'];
        
        $match = 0;
        foreach ($keywords as $keyword) {
            if (strpos($desk1, $keyword) !== false && strpos($desk2, $keyword) !== false) {
                $match++;
            }
        }
        $skorKeyword = min(10, $match * 2);
        $skor += $skorKeyword;
        if ($skorKeyword > 0) {
            $alasan[] = 'Deskripsi cocok (+' . $skorKeyword . ')';
        }
        
        $skorFinal = round(min(100, $skor), 0);
        
        return ['skor' => $skorFinal, 'alasan' => $alasan];
    }

    // ===================== CEK COCOKOLOGI OTOMATIS =====================
    private function cekCocokologiOtomatis($laporan)
    {
        if (!isset($laporan->tipe_laporan) || !isset($laporan->laporan_id)) {
            return collect();
        }

        $tipeDicari = $laporan->tipe_laporan == 'hilang' ? 'ditemukan' : 'hilang';
        
        $cocok = DB::table('laporan')
            ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
            ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
            ->where('laporan.tipe_laporan', $tipeDicari)
            ->whereIn('laporan.status', ['pending', 'verified', 'menunggu_pengambilan'])
            ->where('laporan.laporan_id', '!=', $laporan->laporan_id)
            ->select(
                'laporan.*', 
                'users.nama as nama_pelapor',
                'kategori_barang.nama_kategori',
                'lokasi.nama_lokasi'
            )
            ->get()
            ->map(function($item) use ($laporan) {
                $hasil = $this->hitungSkorCocok($laporan, $item);
                $item->skor_cocok = $hasil['skor'];
                $item->alasan_cocok = $hasil['alasan'];
                $item->kategori_sama = isset($laporan->kategori_id) && isset($item->kategori_id) && 
                    $laporan->kategori_id == $item->kategori_id;
                $item->lokasi_sama = isset($laporan->lokasi_id) && isset($item->lokasi_id) && 
                    $laporan->lokasi_id == $item->lokasi_id;
                $item->nama_sama_persis = isset($laporan->nama_barang) && isset($item->nama_barang) && 
                    strtolower(trim($laporan->nama_barang)) === strtolower(trim($item->nama_barang));
                return $item;
            })
            ->filter(function($item) {
                return $item->skor_cocok >= 10;
            })
            ->sortByDesc(function($item) {
                return $item->skor_cocok;
            })
            ->values()
            ->take(10);

        return $cocok;
    }

    // ===================== DASHBOARD =====================
    public function dashboard()
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $this->hapusNotifikasiLama();
            
            $totalHilang = DB::table('laporan')
                ->where('tipe_laporan', 'hilang')
                ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                ->count();
                
            $totalTemuan = DB::table('laporan')
                ->where('tipe_laporan', 'ditemukan')
                ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                ->count();
                
            $totalLaporan = DB::table('laporan')
                ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                ->count();
                
            $pending = DB::table('laporan')->where('status', 'pending')->count();
            $selesai = DB::table('laporan')->where('status', 'closed')->count();

            $laporan = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->select('laporan.*', 'users.nama as nama_pelapor')
                ->whereIn('laporan.status', ['pending', 'verified', 'menunggu_pengambilan'])
                ->orderBy('laporan.created_at', 'desc')
                ->limit(10)
                ->get();

            $weeklyLabels = [];
            $weeklyHilang = [];
            $weeklyTemuan = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $weeklyLabels[] = $date->format('d M');
                $weeklyHilang[] = DB::table('laporan')
                    ->where('tipe_laporan', 'hilang')
                    ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                    ->whereDate('created_at', $date->toDateString())
                    ->count();
                $weeklyTemuan[] = DB::table('laporan')
                    ->where('tipe_laporan', 'ditemukan')
                    ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                    ->whereDate('created_at', $date->toDateString())
                    ->count();
            }

            $monthlyLabels = [];
            $monthlyHilang = [];
            $monthlyTemuan = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $monthlyLabels[] = $month->format('M Y');
                $monthlyHilang[] = DB::table('laporan')
                    ->where('tipe_laporan', 'hilang')
                    ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count();
                $monthlyTemuan[] = DB::table('laporan')
                    ->where('tipe_laporan', 'ditemukan')
                    ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count();
            }

            $yearlyLabels = [];
            $yearlyHilang = [];
            $yearlyTemuan = [];
            for ($i = 4; $i >= 0; $i--) {
                $year = now()->subYears($i);
                $yearlyLabels[] = $year->format('Y');
                $yearlyHilang[] = DB::table('laporan')
                    ->where('tipe_laporan', 'hilang')
                    ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                    ->whereYear('created_at', $year->year)
                    ->count();
                $yearlyTemuan[] = DB::table('laporan')
                    ->where('tipe_laporan', 'ditemukan')
                    ->whereIn('status', ['pending', 'verified', 'menunggu_pengambilan'])
                    ->whereYear('created_at', $year->year)
                    ->count();
            }

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.dashboard', compact(
                'totalHilang', 'totalTemuan', 'totalLaporan', 'pending', 'selesai',
                'laporan', 'weeklyLabels', 'weeklyHilang', 'weeklyTemuan',
                'monthlyLabels', 'monthlyHilang', 'monthlyTemuan',
                'yearlyLabels', 'yearlyHilang', 'yearlyTemuan',
                'notifikasiCount', 'notifikasiList'
            ));
        } catch (\Exception $e) {
            Log::error('Error dashboard admin: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat dashboard.');
        }
    }

    // ===================== LAPORAN KEHILANGAN =====================
    public function laporanHilang(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $query = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->where('laporan.tipe_laporan', 'hilang')
                ->whereIn('laporan.status', ['pending', 'verified', 'menunggu_pengambilan'])
                ->select('laporan.*', 'users.nama as nama_pelapor');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('laporan.nama_barang', 'like', '%' . $search . '%')
                      ->orWhere('users.nama', 'like', '%' . $search . '%');
                });
            }

            if ($request->filled('status') && $request->status != 'all') {
                $query->where('laporan.status', $request->status);
            }

            $laporan = $query->orderBy('laporan.created_at', 'desc')->paginate(15);
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.laporan_hilang', compact('laporan', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error laporan hilang: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== LAPORAN TEMUAN =====================
    public function laporanTemuan(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $query = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->where('laporan.tipe_laporan', 'ditemukan')
                ->whereIn('laporan.status', ['pending', 'verified', 'menunggu_pengambilan'])
                ->select('laporan.*', 'users.nama as nama_pelapor');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('laporan.nama_barang', 'like', '%' . $search . '%')
                      ->orWhere('users.nama', 'like', '%' . $search . '%');
                });
            }

            if ($request->filled('status') && $request->status != 'all') {
                $query->where('laporan.status', $request->status);
            }

            $laporan = $query->orderBy('laporan.created_at', 'desc')->paginate(15);
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.laporan_temuan', compact('laporan', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error laporan temuan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== DETAIL LAPORAN =====================
    public function view($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $laporan = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->leftJoin('profile_mahasiswa', 'users.user_id', '=', 'profile_mahasiswa.user_id')
                ->select(
                    'laporan.*',
                    'users.nama as nama_pelapor',
                    'users.nomor_hp',
                    'users.nim_nip',
                    'users.email',
                    'kategori_barang.nama_kategori',
                    'lokasi.nama_lokasi',
                    'profile_mahasiswa.program_studi',
                    'profile_mahasiswa.semester',
                    'profile_mahasiswa.tahun_masuk'
                )
                ->where('laporan.laporan_id', $id)
                ->first();

            if (!$laporan) {
                abort(404);
            }

            $previousUrl = url()->previous();
            $currentUrl = url()->current();
            $isSameDetail = str_contains($previousUrl, '/admin/detail/' . $id);
            
            if (!$isSameDetail) {
                session(['admin_detail_back_url' => $previousUrl]);
            }

            $sisaHari = null;
            $batasWaktu = null;
            if ($laporan->status == 'menunggu_pengambilan' && isset($laporan->updated_at)) {
                $updatedAt = Carbon::parse($laporan->updated_at);
                $batasWaktu = $updatedAt->copy()->addDays(2);
                $sisaHari = ceil(now()->diffInDays($batasWaktu, false));
                if ($sisaHari < 0) {
                    $sisaHari = 0;
                }
            }

            $laporanCocok = $this->cekCocokologiOtomatis($laporan);

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.detail', compact(
                'laporan', 
                'notifikasiCount', 
                'notifikasiList',
                'sisaHari',
                'batasWaktu',
                'laporanCocok'
            ));
        } catch (\Exception $e) {
            Log::error('Error detail laporan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat detail laporan.');
        }
    }

    // ===================== VERIFIKASI LAPORAN =====================
    public function verifikasi($id)
    {
        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            
            if (!$laporan) {
                return back()->with('error', 'Laporan tidak ditemukan');
            }
            
            DB::beginTransaction();
            
            DB::table('laporan')->where('laporan_id', $id)->update([
                'status' => 'verified', 
                'updated_at' => now()
            ]);

            $pelapor = DB::table('users')->where('user_id', $laporan->user_id)->first();
            $namaPelapor = $pelapor ? $pelapor->nama : 'User';

            $this->notifikasiKeSemuaUser(
                'Laporan Disetujui',
                'Laporan Anda untuk barang "' . ($laporan->nama_barang ?? '') . '" telah disetujui oleh admin.',
                '/user/galeri/detail/' . $id
            );

            $this->notifikasiKeAdmin(
                'Laporan Diverifikasi',
                $namaPelapor . ' - ' . ($laporan->nama_barang ?? ''),
                '/admin/detail/' . $id
            );
            
            DB::commit();
            return back()->with('success', 'Laporan berhasil disetujui');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error verifikasi laporan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== TUTUP LAPORAN =====================
    public function tutup($id)
    {
        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            
            if (!$laporan) {
                return back()->with('error', 'Laporan tidak ditemukan');
            }

            DB::beginTransaction();
            
            DB::table('laporan')->where('laporan_id', $id)->update([
                'status' => 'closed', 
                'catatan_admin' => 'Laporan selesai. Barang sudah diambil oleh pemilik pada ' . now()->format('d/m/Y H:i'),
                'updated_at' => now()
            ]);

            $pelapor = DB::table('users')->where('user_id', $laporan->user_id)->first();
            $namaPelapor = $pelapor ? $pelapor->nama : 'User';

            $this->notifikasiKeSemuaUser(
                'Barang Sudah Diambil',
                'Laporan Anda untuk barang "' . ($laporan->nama_barang ?? '') . '" telah selesai. Barang telah dikembalikan kepada pemilik.',
                '/user/galeri/detail/' . $id
            );
            
            $this->notifikasiKeAdmin(
                'Laporan Selesai',
                $namaPelapor . ' - ' . ($laporan->nama_barang ?? ''),
                '/admin/detail/' . $id
            );
            
            DB::commit();
            return back()->with('success', 'Laporan ditandai selesai dan masuk arsip');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error tutup laporan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== HAPUS LAPORAN =====================
    public function hapus($id)
    {
        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            
            if (!$laporan) {
                return redirect()->route('admin.dashboard')->with('error', 'Laporan tidak ditemukan');
            }
            
            if (!empty($laporan->foto_barang)) {
                foreach (explode('|', $laporan->foto_barang) as $file) {
                    if ($file && Storage::disk('public')->exists($file)) {
                        Storage::disk('public')->delete($file);
                    }
                }
            }
            
            DB::table('laporan')->where('laporan_id', $id)->delete();
            
            $this->notifikasiKeAdmin(
                'Laporan Dihapus oleh Admin',
                'Laporan "' . ($laporan->nama_barang ?? '') . '" (' . ($laporan->no_laporan ?? '#'.$laporan->laporan_id) . ') dihapus oleh admin.',
                '/admin/riwayat-arsip'
            );
            
            $previousUrl = url()->previous();
            
            if (str_contains($previousUrl, '/admin/detail/' . $id)) {
                return redirect()->route('admin.dashboard')->with('success', 'Laporan berhasil dihapus');
            } elseif (str_contains($previousUrl, 'laporan-hilang')) {
                return redirect()->route('admin.laporan.hilang')->with('success', 'Laporan berhasil dihapus');
            } elseif (str_contains($previousUrl, 'laporan-temuan')) {
                return redirect()->route('admin.laporan.temuan')->with('success', 'Laporan berhasil dihapus');
            } elseif (str_contains($previousUrl, 'riwayat-arsip')) {
                return redirect()->route('admin.riwayat.arsip')->with('success', 'Laporan berhasil dihapus');
            } elseif (str_contains($previousUrl, 'klaim-barang')) {
                return redirect()->route('admin.klaim.barang')->with('success', 'Laporan berhasil dihapus');
            }
            
            return redirect()->route('admin.dashboard')->with('success', 'Laporan berhasil dihapus');
            
        } catch (\Exception $e) {
            Log::error('Error hapus laporan: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')->with('error', 'Terjadi kesalahan saat menghapus laporan.');
        }
    }

    // ===================== EDIT LAPORAN =====================
    public function editLaporan($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            if (!$laporan) {
                abort(404);
            }

            $kategori = DB::table('kategori_barang')->get();
            $lokasi = DB::table('lokasi')->get();
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.edit_laporan', compact('laporan', 'kategori', 'lokasi', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error edit laporan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== UPDATE LAPORAN =====================
    public function updateLaporan(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori_barang,kategori_id',
            'lokasi_id' => 'required|exists:lokasi,lokasi_id',
            'tanggal_kejadian' => 'required|date|before_or_equal:today',
            'deskripsi' => 'nullable|string|max:5000',
            'foto_barang.*' => 'nullable|file|max:10240'
        ]);

        try {
            if ($request->hasFile('foto_barang')) {
                foreach ($request->file('foto_barang') as $file) {
                    $mimeType = $file->getMimeType();
                    if (str_contains($mimeType, 'video/')) {
                        $duration = $this->getVideoDurationSimple($file->getPathname());
                        if ($duration > 60) {
                            return back()->withInput()->with('error', 
                                'Durasi video "' . $file->getClientOriginalName() . '" (' . round($duration) . ' detik) melebihi batas maksimal 1 menit. Silakan potong video terlebih dahulu.'
                            );
                        }
                    }
                }
            }

            $updateData = [
                'nama_barang' => $request->nama_barang,
                'kategori_id' => $request->kategori_id,
                'lokasi_id' => $request->lokasi_id,
                'tanggal_kejadian' => $request->tanggal_kejadian,
                'deskripsi' => $request->deskripsi,
                'updated_at' => now()
            ];

            if ($request->hasFile('foto_barang')) {
                $filePaths = [];
                foreach ($request->file('foto_barang') as $file) {
                    if ($file->isValid()) {
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
                        $path = $file->storeAs('laporan', $filename, 'public');
                        $filePaths[] = $path;
                    }
                }
                $oldFiles = $request->has('old_foto') ? explode('|', $request->old_foto) : [];
                $allFiles = array_merge($oldFiles, $filePaths);
                $updateData['foto_barang'] = implode('|', $allFiles);
            }

            DB::beginTransaction();
            DB::table('laporan')->where('laporan_id', $id)->update($updateData);
            DB::commit();
            
            return redirect()->route('admin.detail', $id)->with('success', 'Laporan berhasil diupdate');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update laporan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== GET DURASI VIDEO SEDERHANA =====================
    private function getVideoDurationSimple($filePath)
    {
        if (class_exists('getID3')) {
            try {
                $getID3 = new \getID3();
                $fileInfo = $getID3->analyze($filePath);
                if (isset($fileInfo['playtime_seconds'])) {
                    return (float) $fileInfo['playtime_seconds'];
                }
            } catch (\Exception $e) {}
        }
        
        if (function_exists('shell_exec')) {
            try {
                $output = shell_exec('mediainfo --Inform="General;%Duration%" ' . escapeshellarg($filePath) . ' 2>&1');
                if ($output && is_numeric($output)) {
                    return (float) $output / 1000;
                }
            } catch (\Exception $e) {}
        }
        
        return 30;
    }

    // ===================== HAPUS FILE LAPORAN (AJAX) =====================
public function hapusFileLaporan(Request $request, $id)
{
    try {
        $filePath = $request->input('file_path');
        
        // VALIDASI FILE PATH
        if (!$filePath) {
            return response()->json([
                'success' => false, 
                'message' => 'File path kosong'
            ]);
        }
        
        $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
        
        if (!$laporan) {
            return response()->json([
                'success' => false, 
                'message' => 'Laporan tidak ditemukan'
            ]);
        }
        
        // CEK APAKAH FILE ADA DI DATABASE
        $files = explode('|', $laporan->foto_barang);
        $newFiles = array_filter($files, function($file) use ($filePath) {
            return trim($file) !== trim($filePath);
        });
        
        // HAPUS FILE FISIK - JIKA ADA
        if (!empty($filePath) && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
        
        // UPDATE DATABASE - TETAP DIUPDATE MESKIPUN FILE TIDAK ADA
        DB::table('laporan')->where('laporan_id', $id)->update([
            'foto_barang' => implode('|', $newFiles),
            'updated_at' => now()
        ]);
        
        return response()->json([
            'success' => true, 
            'message' => 'File berhasil dihapus dari database'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error hapus file laporan: ' . $e->getMessage());
        return response()->json([
            'success' => false, 
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
}

    // ===================== KLAIM BARANG =====================
    public function klaimBarang(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $query = DB::table('klaim')
                ->leftJoin('laporan', 'klaim.laporan_id', '=', 'laporan.laporan_id')
                ->leftJoin('users', 'klaim.user_id', '=', 'users.user_id')
                ->select('klaim.*', 'laporan.nama_barang', 'laporan.tipe_laporan', 'users.nama as nama_pengklaim', 'users.nomor_hp', 'laporan.status as laporan_status');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('users.nama', 'like', '%' . $search . '%')
                      ->orWhere('laporan.nama_barang', 'like', '%' . $search . '%');
                });
            }

            if ($request->filled('status') && $request->status != 'all') {
                if ($request->status == 'selesai') {
                    $query->where('klaim.status', 'disetujui')->whereNotNull('klaim.tanggal_konfirmasi_ambil');
                } else {
                    $query->where('klaim.status', $request->status);
                }
            }

            $klaim = $query->orderBy('klaim.created_at', 'desc')->paginate(15);
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.klaim_barang', compact('klaim', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error klaim barang: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== DETAIL KLAIM =====================
    public function detailKlaim($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $klaim = DB::table('klaim')
                ->leftJoin('laporan', 'klaim.laporan_id', '=', 'laporan.laporan_id')
                ->leftJoin('users', 'klaim.user_id', '=', 'users.user_id')
                ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->select(
                    'klaim.*',
                    'laporan.nama_barang',
                    'laporan.tipe_laporan',
                    'laporan.no_laporan',
                    'laporan.deskripsi as deskripsi_barang',
                    'laporan.tanggal_kejadian',
                    'laporan.status as laporan_status',
                    'laporan.foto_barang as foto_laporan',
                    'kategori_barang.nama_kategori',
                    'lokasi.nama_lokasi',
                    'users.nama as nama_pengklaim',
                    'users.nomor_hp'
                )
                ->where('klaim.klaim_id', $id)
                ->first();

            if (!$klaim) {
                abort(404);
            }

            $previousUrl = url()->previous();
            if (!str_contains($previousUrl, '/admin/klaim/detail/')) {
                session(['admin_klaim_detail_back_url' => $previousUrl]);
            }

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.detail_klaim', compact('klaim', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error detail klaim: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat detail klaim.');
        }
    }

   // ===================== VERIFIKASI KLAIM (HANYA SETUJUI, TIDAK ADA TOLAK) =====================
public function verifikasiKlaim(Request $request, $id)
{
    $check = $this->checkLogin();
    if ($check) {
        return $check;
    }

    $request->validate([
        'catatan_admin' => 'required|string|min:5|max:1000'
    ]);

    try {
        $klaim = DB::table('klaim')->where('klaim_id', $id)->first();
        if (!$klaim) {
            return redirect()->route('admin.klaim.barang')->with('error', 'Klaim tidak ditemukan');
        }

        $user = DB::table('users')->where('user_id', $klaim->user_id)->first();
        $laporan = DB::table('laporan')->where('laporan_id', $klaim->laporan_id)->first();
        $catatan = $request->catatan_admin;

        DB::beginTransaction();

        // UPDATE STATUS KLAIM MENJADI DISETUJUI
        DB::table('klaim')
            ->where('klaim_id', $id)
            ->update([
                'status' => 'disetujui',
                'catatan_admin' => $catatan,
                'updated_at' => now()
            ]);

        // UPDATE LAPORAN MENJADI MENUNGGU PENGAMBILAN
        DB::table('laporan')
            ->where('laporan_id', $klaim->laporan_id)
            ->update([
                'status' => 'menunggu_pengambilan',
                'catatan_admin' => $catatan,
                'updated_at' => now()
            ]);

        // NOTIFIKASI KE PENGEKLAIM
        $this->createNotifikasi(
            $klaim->user_id,
            'Klaim Disetujui',
            'Klaim Anda untuk barang "' . ($laporan ? $laporan->nama_barang : '') . '" telah disetujui. Silakan ambil barang di Pos Satpam. Batas waktu 2 hari.',
            '/user/galeri/detail/' . ($laporan ? $laporan->laporan_id : '')
        );

        // NOTIFIKASI KE PELAPOR TEMUAN
        if ($laporan && $laporan->user_id) {
            $this->createNotifikasi(
                $laporan->user_id,
                'Barang Siap Diambil',
                'Barang temuan Anda "' . $laporan->nama_barang . '" telah diklaim oleh ' . ($user ? $user->nama : 'pengklaim') . '. Menunggu pengambilan.',
                '/user/galeri/detail/' . $laporan->laporan_id
            );
        }

        // NOTIFIKASI KE ADMIN
        $this->notifikasiKeAdmin(
            'Klaim Disetujui',
            ($user ? $user->nama : 'User') . ' mengklaim ' . ($laporan ? $laporan->nama_barang : ''),
            '/admin/klaim-barang'
        );

        DB::commit();
        return redirect()->route('admin.klaim.barang')->with('success', 'Klaim berhasil disetujui. Barang menunggu pengambilan. Batas waktu 2 hari.');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error verifikasi klaim: ' . $e->getMessage());
        return redirect()->route('admin.klaim.barang')->with('error', 'Terjadi kesalahan, silakan coba lagi.');
    }
}
    // ===================== KONFIRMASI BARANG SUDAH DIAMBIL =====================
    public function konfirmasiAmbilBarang($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $klaim = DB::table('klaim')->where('klaim_id', $id)->first();
            if (!$klaim) {
                return redirect()->route('admin.klaim.barang')->with('error', 'Klaim tidak ditemukan');
            }

            if ($klaim->status != 'disetujui') {
                return redirect()->route('admin.klaim.barang')->with('error', 'Klaim belum disetujui.');
            }

            if ($klaim->tanggal_konfirmasi_ambil) {
                return redirect()->route('admin.klaim.barang')->with('error', 'Barang sudah dikonfirmasi diambil sebelumnya.');
            }

            $user = DB::table('users')->where('user_id', $klaim->user_id)->first();
            $laporan = DB::table('laporan')->where('laporan_id', $klaim->laporan_id)->first();

            DB::beginTransaction();

            DB::table('laporan')
                ->where('laporan_id', $klaim->laporan_id)
                ->update([
                    'status' => 'closed',
                    'catatan_admin' => 'Barang sudah diambil oleh pemilik pada ' . now()->format('d/m/Y H:i'),
                    'updated_at' => now()
                ]);

            DB::table('klaim')
                ->where('klaim_id', $id)
                ->update([
                    'tanggal_konfirmasi_ambil' => now(),
                    'updated_at' => now()
                ]);

            $this->notifikasiKeSemuaUser(
                'Barang Sudah Diambil',
                'Barang "' . ($laporan ? $laporan->nama_barang : '') . '" telah berhasil diambil dari Pos Satpam.',
                '/user/galeri/detail/' . ($laporan ? $laporan->laporan_id : '')
            );

            if ($laporan && $laporan->user_id) {
                $this->notifikasiKeSemuaUser(
                    'Barang Sudah Diambil',
                    'Barang temuan Anda "' . $laporan->nama_barang . '" telah diambil oleh pemiliknya.',
                    '/user/galeri/detail/' . $laporan->laporan_id
                );
            }

            $this->notifikasiKeAdmin(
                'Barang Sudah Diambil',
                ($user ? $user->nama : 'User') . ' telah mengambil ' . ($laporan ? $laporan->nama_barang : ''),
                '/admin/klaim-barang'
            );

            DB::commit();
            return redirect()->route('admin.klaim.barang')->with('success', 'Barang berhasil dikonfirmasi sudah diambil. Laporan selesai dan masuk arsip.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error konfirmasi ambil barang: ' . $e->getMessage());
            return redirect()->route('admin.klaim.barang')->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== BATALKAN KLAIM =====================
    public function batalkanKlaim($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $klaim = DB::table('klaim')->where('klaim_id', $id)->first();
            
            if (!$klaim) {
                return redirect()->route('admin.klaim.barang')->with('error', 'Klaim tidak ditemukan');
            }

            if ($klaim->status != 'disetujui') {
                return redirect()->route('admin.klaim.barang')->with('error', 'Klaim belum disetujui.');
            }

            if ($klaim->tanggal_konfirmasi_ambil) {
                return redirect()->route('admin.klaim.barang')->with('error', 'Barang sudah diambil, tidak bisa dibatalkan.');
            }

            $user = DB::table('users')->where('user_id', $klaim->user_id)->first();
            $laporan = DB::table('laporan')->where('laporan_id', $klaim->laporan_id)->first();

            DB::beginTransaction();

            DB::table('laporan')
                ->where('laporan_id', $klaim->laporan_id)
                ->update([
                    'status' => 'verified',
                    'cocok_dengan' => null,
                    'skor_cocok' => null,
                    'catatan_admin' => 'Klaim dibatalkan oleh admin pada ' . now()->format('d/m/Y H:i') . '. Barang tidak sesuai atau pengklaim tidak datang.',
                    'updated_at' => now()
                ]);

            DB::table('klaim')
                ->where('klaim_id', $id)
                ->update([
                    'status' => 'ditolak',
                    'catatan_admin' => 'Klaim dibatalkan oleh admin pada ' . now()->format('d/m/Y H:i') . '. Barang tidak sesuai atau pengklaim tidak datang.',
                    'updated_at' => now()
                ]);

            $this->createNotifikasi(
                $klaim->user_id,
                'Klaim Dibatalkan',
                'Klaim Anda untuk barang "' . ($laporan ? $laporan->nama_barang : '') . '" telah dibatalkan oleh admin. Status laporan kembali ke Terverifikasi.',
                '/user/galeri/detail/' . ($laporan ? $laporan->laporan_id : '')
            );

            $this->notifikasiKeAdmin(
                'Klaim Dibatalkan',
                ($user ? $user->nama : 'User') . ' - ' . ($laporan ? $laporan->nama_barang : ''),
                '/admin/klaim-barang'
            );

            DB::commit();
            return redirect()->route('admin.klaim.barang')->with('success', 'Klaim berhasil dibatalkan. Status laporan kembali ke Terverifikasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error batalkan klaim: ' . $e->getMessage());
            return redirect()->route('admin.klaim.barang')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== HAPUS KLAIM =====================
    public function hapusKlaim($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $klaim = DB::table('klaim')->where('klaim_id', $id)->first();
            
            if (!$klaim) {
                return redirect()->route('admin.klaim.barang')->with('error', 'Klaim tidak ditemukan');
            }

            if ($klaim->status == 'disetujui' && !$klaim->tanggal_konfirmasi_ambil) {
                return redirect()->route('admin.klaim.barang')->with('error', 'Klaim sedang menunggu pengambilan, tidak bisa dihapus.');
            }

            if ($klaim->status == 'disetujui' && $klaim->tanggal_konfirmasi_ambil) {
                return redirect()->route('admin.klaim.barang')->with('error', 'Klaim sudah selesai diambil, tidak bisa dihapus.');
            }

            DB::beginTransaction();

            if ($klaim->laporan_id) {
                $laporan = DB::table('laporan')->where('laporan_id', $klaim->laporan_id)->first();
                if ($laporan && $laporan->cocok_dengan) {
                    DB::table('laporan')->where('laporan_id', $laporan->laporan_id)->update([
                        'cocok_dengan' => null,
                        'skor_cocok' => null,
                        'updated_at' => now()
                    ]);
                    
                    DB::table('laporan')->where('laporan_id', $laporan->cocok_dengan)->update([
                        'cocok_dengan' => null,
                        'skor_cocok' => null,
                        'updated_at' => now()
                    ]);
                }
            }

            DB::table('klaim')->where('klaim_id', $id)->delete();

            $this->notifikasiKeAdmin(
                'Klaim Dihapus',
                'Klaim #' . $id . ' telah dihapus oleh admin.',
                '/admin/klaim-barang'
            );

            DB::commit();
            return redirect()->route('admin.klaim.barang')->with('success', 'Klaim berhasil dihapus.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error hapus klaim: ' . $e->getMessage());
            return redirect()->route('admin.klaim.barang')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== SIMPAN CATATAN KLAIM =====================
    public function simpanCatatanKlaim(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $request->validate([
            'catatan_admin' => 'required|string|min:5|max:1000'
        ]);

        try {
            $klaim = DB::table('klaim')->where('klaim_id', $id)->first();
            if (!$klaim) {
                return back()->with('error', 'Klaim tidak ditemukan');
            }

            $user = DB::table('users')->where('user_id', $klaim->user_id)->first();
            $laporan = DB::table('laporan')->where('laporan_id', $klaim->laporan_id)->first();

            DB::beginTransaction();

            DB::table('klaim')->where('klaim_id', $id)->update([
                'catatan_admin' => $request->catatan_admin,
                'updated_at' => now()
            ]);

            $this->createNotifikasi(
                $klaim->user_id,
                'Catatan Admin',
                'Admin menambahkan catatan untuk klaim Anda: ' . Str::limit($request->catatan_admin, 100),
                '/user/galeri/detail/' . ($laporan ? $laporan->laporan_id : '')
            );

            $this->notifikasiKeAdmin(
                'Catatan Klaim Ditambahkan',
                'Admin menambahkan catatan untuk klaim #' . $id . ' - ' . ($laporan ? $laporan->nama_barang : ''),
                '/admin/klaim/detail/' . $id
            );
            
            DB::commit();
            return back()->with('success', 'Catatan admin berhasil disimpan dan notifikasi telah dikirim ke pengklaim.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error simpan catatan klaim: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== INPUT LAPORAN MANUAL =====================
    public function inputLaporanManual()
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $kategori = DB::table('kategori_barang')->get();
            $lokasi = DB::table('lokasi')->get();
            $users = DB::table('users')->get();
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.input_laporan_manual', compact('kategori', 'lokasi', 'users', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error input laporan manual: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat form.');
        }
    }

    // ===================== STORE LAPORAN MANUAL =====================
    public function storeLaporanManual(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $validated = $request->validate([
            'tipe_laporan' => 'required|in:hilang,ditemukan',
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori_barang,kategori_id',
            'lokasi_id' => 'required|exists:lokasi,lokasi_id',
            'tanggal_kejadian' => 'required|date|before_or_equal:today',
            'nama_pelapor' => 'required|string|max:60',
            'nomor_hp' => 'required|string|min:10|max:13',
            'deskripsi' => 'nullable|string|max:5000',
            'foto_barang.*' => 'nullable|file|max:10240'
        ]);

        try {
            $admin = session('user');

            $lokasi_id = $request->lokasi_id;
            $lokasiLainnya = DB::table('lokasi')->where('nama_lokasi', 'Lainnya')->first();
            
            if ($request->lokasi_id == $lokasiLainnya->lokasi_id && $request->lokasi_lainnya) {
                $existing = DB::table('lokasi')->where('nama_lokasi', $request->lokasi_lainnya)->first();
                if ($existing) {
                    $lokasi_id = $existing->lokasi_id;
                } else {
                    $lokasi_id = DB::table('lokasi')->insertGetId([
                        'nama_lokasi' => $request->lokasi_lainnya,
                        'deskripsi' => 'Lokasi tambahan dari input manual',
                        'created_at' => now()
                    ]);
                }
            }

            $user = DB::table('users')->where('nama', $request->nama_pelapor)->first();

            DB::beginTransaction();

            if ($user) {
                $user_id = $user->user_id;
                if ($user->nomor_hp != $request->nomor_hp) {
                    DB::table('users')->where('user_id', $user_id)->update([
                        'nomor_hp' => $request->nomor_hp,
                        'updated_at' => now()
                    ]);
                }
            } else {
                $user_id = DB::table('users')->insertGetId([
                    'nama' => $request->nama_pelapor,
                    'nomor_hp' => $request->nomor_hp,
                    'role' => 'user',
                    'tipe_user' => 'umum',
                    'password' => Hash::make('default123'),
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $this->createNotifikasi(
                    $user_id,
                    'Akun Dibuat Otomatis',
                    'Admin telah membuat akun untuk Anda. Silakan login dengan password default: default123',
                    '/login'
                );
            }

            $filePaths = [];
            if ($request->hasFile('foto_barang')) {
                foreach ($request->file('foto_barang') as $file) {
                    if ($file->isValid()) {
                        $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                        $path = $file->storeAs('laporan', $filename, 'public');
                        $filePaths[] = $path;
                    }
                }
            }

            $no_laporan = $this->generateNoLaporan();
            
            $laporan_id = DB::table('laporan')->insertGetId([
                'user_id' => $user_id,
                'no_laporan' => $no_laporan,
                'nama_pelapor_manual' => null,
                'kontak_pelapor_manual' => null,
                'admin_nama' => $admin->nama,
                'admin_nip' => $admin->nim_nip ?? '-',
                'tipe_laporan' => $request->tipe_laporan,
                'nama_barang' => $request->nama_barang,
                'kategori_id' => $request->kategori_id,
                'lokasi_id' => $lokasi_id,
                'deskripsi' => $request->deskripsi,
                'foto_barang' => implode('|', $filePaths),
                'tanggal_kejadian' => $request->tanggal_kejadian,
                'status' => 'verified',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->notifikasiKeAdmin(
                'Laporan Baru (Manual)',
                $admin->nama . ' melaporkan: ' . $request->nama_barang . ' (' . $no_laporan . ')',
                '/admin/detail/' . $laporan_id
            );
            
            DB::commit();
            return redirect()->route('admin.input.laporan')->with('success', 'Laporan ' . $no_laporan . ' berhasil ditambahkan');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error store laporan manual: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== RIWAYAT & ARSIP (DIPERBAIKI DENGAN SEARCH LENGKAP) =====================
    public function riwayatArsip(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $periode = $request->get('periode', 'semua');
            $tahun = $request->get('tahun', date('Y'));
            $bulan = $request->get('bulan', date('m'));
            $minggu = $request->get('minggu', date('W'));

            // AMBIL SEMUA FILTER
            $search = $request->get('search');
            $jenis = $request->get('jenis');
            $kategori = $request->get('kategori');
            $status = $request->get('status');

            $batasWaktu = Carbon::now()->subDays(30);

            $queryAktif = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->select('laporan.*', 'users.nama as nama_pelapor', 'lokasi.nama_lokasi')
                ->where('laporan.created_at', '>=', $batasWaktu)
                ->whereIn('laporan.status', ['pending', 'verified', 'menunggu_pengambilan']);

            $queryArsip = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->select('laporan.*', 'users.nama as nama_pelapor', 'lokasi.nama_lokasi')
                ->where('laporan.status', 'closed');

            // APPLIKASIKAN FILTER PERIODE
            if ($periode == 'mingguan') {
                $startOfWeek = Carbon::now()->setISODate($tahun, $minggu)->startOfWeek();
                $endOfWeek = Carbon::now()->setISODate($tahun, $minggu)->endOfWeek();
                $queryAktif->whereBetween('laporan.created_at', [$startOfWeek, $endOfWeek]);
                $queryArsip->whereBetween('laporan.created_at', [$startOfWeek, $endOfWeek]);
            } elseif ($periode == 'bulanan') {
                $queryAktif->whereYear('laporan.created_at', $tahun)->whereMonth('laporan.created_at', $bulan);
                $queryArsip->whereYear('laporan.created_at', $tahun)->whereMonth('laporan.created_at', $bulan);
            } elseif ($periode == 'tahunan') {
                $queryAktif->whereYear('laporan.created_at', $tahun);
                $queryArsip->whereYear('laporan.created_at', $tahun);
            }

            // SEARCH
            if ($search) {
                $queryAktif->where(function($q) use ($search) {
                    $q->where('laporan.nama_barang', 'like', '%' . $search . '%')
                      ->orWhere('users.nama', 'like', '%' . $search . '%');
                });
                $queryArsip->where(function($q) use ($search) {
                    $q->where('laporan.nama_barang', 'like', '%' . $search . '%')
                      ->orWhere('users.nama', 'like', '%' . $search . '%');
                });
            }

            // JENIS
            if ($jenis) {
                $queryAktif->where('laporan.tipe_laporan', $jenis);
                $queryArsip->where('laporan.tipe_laporan', $jenis);
            }

            // KATEGORI
            if ($kategori) {
                $queryAktif->where('laporan.kategori_id', $kategori);
                $queryArsip->where('laporan.kategori_id', $kategori);
            }

            // STATUS (untuk aktif)
            if ($status) {
                $queryAktif->where('laporan.status', $status);
            }

            $laporanAktif = $queryAktif->orderBy('laporan.created_at', 'desc')->paginate(10);
            $laporanArsipList = $queryArsip->orderBy('laporan.created_at', 'desc')->paginate(10);

            $totalHilang = DB::table('laporan')->where('tipe_laporan', 'hilang')->count();
            $totalTemuan = DB::table('laporan')->where('tipe_laporan', 'ditemukan')->count();
            $totalSelesai = DB::table('laporan')->where('status', 'closed')->count();
            $totalSemua = DB::table('laporan')->count();

            $tahunTersedia = DB::table('laporan')
                ->select(DB::raw('DISTINCT YEAR(created_at) as tahun'))
                ->orderBy('tahun', 'desc')
                ->pluck('tahun');

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.riwayat_arsip', compact(
                'laporanAktif', 'laporanArsipList',
                'totalHilang', 'totalTemuan', 'totalSelesai', 'totalSemua',
                'tahunTersedia', 'periode', 'tahun', 'bulan', 'minggu',
                'notifikasiCount', 'notifikasiList'
            ));
        } catch (\Exception $e) {
            Log::error('Error riwayat arsip: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== CEK MENUNGGU DIAMBIL (OTOMATIS) =====================
    public function cekMenungguDiambil()
    {
        try {
            $batasWaktu = now()->subDays(2);
            
            $laporanMenunggu = DB::table('laporan')
                ->where('status', 'menunggu_pengambilan')
                ->where('updated_at', '<', $batasWaktu)
                ->get();

            foreach ($laporanMenunggu as $item) {
                DB::beginTransaction();
                
                DB::table('laporan')->where('laporan_id', $item->laporan_id)->update([
                    'status' => 'verified',
                    'cocok_dengan' => null,
                    'skor_cocok' => null,
                    'catatan_admin' => 'Otomatis dikembalikan ke Terverifikasi karena melewati batas waktu 2 hari pengambilan.',
                    'updated_at' => now()
                ]);

                DB::table('klaim')
                    ->where('laporan_id', $item->laporan_id)
                    ->where('status', 'disetujui')
                    ->update([
                        'status' => 'ditolak',
                        'catatan_admin' => 'Otomatis dibatalkan karena melewati batas waktu 2 hari pengambilan.',
                        'updated_at' => now()
                    ]);

                $this->createNotifikasi(
                    $item->user_id,
                    'Pengambilan Dibatalkan Otomatis',
                    'Pengambilan barang "' . $item->nama_barang . '" dibatalkan otomatis karena melewati batas waktu 2 hari. Status kembali ke Terverifikasi.',
                    '/user/galeri/detail/' . $item->laporan_id
                );

                DB::commit();
            }

            return response()->json(['success' => true, 'message' => 'Cek otomatis selesai']);
        } catch (\Exception $e) {
            Log::error('Error cek menunggu diambil: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }

    // ===================== PENGUMUMAN =====================
    public function pengumuman()
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $pengumuman = DB::table('pengumuman')
                ->leftJoin('users', 'pengumuman.user_id', '=', 'users.user_id')
                ->select('pengumuman.*', 'users.nama as nama_admin')
                ->orderBy('pengumuman.created_at', 'desc')
                ->get();

            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.pengumuman', compact('pengumuman', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error pengumuman: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    // ===================== STORE PENGUMUMAN =====================
    public function storePengumuman(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $request->validate([
            'judul' => 'required|string|min:3|max:100',
            'isi' => 'required|string|min:10',
            'tipe' => 'required|in:info,baru,peringatan'
        ]);

        try {
            $user = session('user');

            DB::beginTransaction();

            DB::table('pengumuman')->insert([
                'user_id' => $user->user_id,
                'judul' => $request->judul,
                'isi' => $request->isi,
                'tipe' => $request->tipe ?? 'info',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->notifikasiKeSemuaUser(
                'Pengumuman Baru',
                $request->judul,
                '/pengumuman'
            );

            $this->notifikasiKeAdmin(
                'Pengumuman Baru',
                $user->nama . ' menambahkan: ' . $request->judul,
                '/admin/pengumuman'
            );
            
            DB::commit();
            return redirect('/admin/pengumuman')->with('success', 'Pengumuman berhasil ditambahkan');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error store pengumuman: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== UPDATE PENGUMUMAN =====================
    public function updatePengumuman(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $request->validate([
            'judul' => 'required|string|min:3|max:100',
            'isi' => 'required|string|min:10',
            'tipe' => 'required|in:info,baru,peringatan'
        ]);

        try {
            DB::beginTransaction();

            DB::table('pengumuman')->where('pengumuman_id', $id)->update([
                'judul' => $request->judul,
                'isi' => $request->isi,
                'tipe' => $request->tipe,
                'updated_at' => now()
            ]);

            $user = session('user');
            $this->notifikasiKeAdmin(
                'Pengumuman Diperbarui',
                $user->nama . ' memperbarui: ' . $request->judul,
                '/admin/pengumuman'
            );
            
            DB::commit();
            return redirect('/admin/pengumuman')->with('success', 'Pengumuman berhasil diupdate');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update pengumuman: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== HAPUS PENGUMUMAN =====================
    public function hapusPengumuman($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            DB::table('pengumuman')->where('pengumuman_id', $id)->delete();
            return back()->with('success', 'Pengumuman berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Error hapus pengumuman: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus pengumuman.');
        }
    }

    // ===================== KONTAK & BANTUAN =====================
    public function kontakBantuan(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $query = DB::table('pesan_kontak')->orderBy('created_at', 'desc');
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('nama', 'like', '%' . $search . '%')
                      ->orWhere('pesan', 'like', '%' . $search . '%');
            }

            $pesan = $query->paginate(15);
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.kontak_bantuan', compact('pesan', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error kontak bantuan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    public function bacaPesan($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            DB::table('pesan_kontak')->where('id', $id)->update(['is_read' => true]);
            return back()->with('success', 'Pesan ditandai sudah dibaca');
        } catch (\Exception $e) {
            Log::error('Error baca pesan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan.');
        }
    }

    public function detailPesan($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $pesan = DB::table('pesan_kontak')->where('id', $id)->first();
            if ($pesan) {
                DB::table('pesan_kontak')->where('id', $id)->update(['is_read' => true]);
            }
            return response()->json($pesan);
        } catch (\Exception $e) {
            Log::error('Error detail pesan: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan'], 500);
        }
    }

    public function hapusPesan($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            DB::table('pesan_kontak')->where('id', $id)->delete();
            return back()->with('success', 'Pesan berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Error hapus pesan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus pesan.');
        }
    }

    // ===================== PROFIL ADMIN =====================
    public function profil()
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $admin = session('user');
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.profil', compact('admin', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error profil admin: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan.');
        }
    }

    public function updateProfil(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $request->validate([
            'nama' => 'required|string|min:3|max:60',
            'nomor_hp' => 'required|string|min:10|max:15',
            'email' => 'nullable|email|max:100',
            'nim_nip' => 'nullable|string|max:20',
        ]);

        try {
            $admin = session('user');
            
            DB::beginTransaction();
            
            DB::table('users')->where('user_id', $admin->user_id)->update([
                'nama' => $request->nama,
                'nomor_hp' => $request->nomor_hp,
                'email' => $request->email,
                'nim_nip' => $request->nim_nip,
                'updated_at' => now()
            ]);

            $userBaru = DB::table('users')->where('user_id', $admin->user_id)->first();
            Session::put('user', $userBaru);
            
            DB::commit();
            return back()->with('success', 'Profil berhasil diupdate');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update profil admin: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== UPDATE PASSWORD ADMIN =====================
    public function updatePassword(Request $request)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $validator = Validator::make($request->all(), [
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:4|max:8',
            'konfirmasi_password' => 'required|same:password_baru'
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 4 karakter.',
            'password_baru.max' => 'Password baru maksimal 8 karakter.',
            'konfirmasi_password.required' => 'Konfirmasi password wajib diisi.',
            'konfirmasi_password.same' => 'Konfirmasi password tidak sesuai dengan password yang dimasukkan.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $admin = session('user');
            
            if (!Hash::check($request->password_lama, $admin->password)) {
                return back()->with('error', 'Password lama salah');
            }

            DB::beginTransaction();

            DB::table('users')->where('user_id', $admin->user_id)->update([
                'password' => Hash::make($request->password_baru),
                'updated_at' => now()
            ]);
            
            $this->createNotifikasi($admin->user_id, 'Password Diubah', 'Password akun Anda telah berhasil diubah.', '/admin/profil');
            
            DB::commit();
            return back()->with('success', 'Password berhasil diubah');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update password admin: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    // ===================== PERMINTAAN AKUN =====================
    public function permintaanAkun()
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $permintaan = DB::table('permintaan_akun')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
            
            $notifikasiCount = $this->getNotifikasiCount();
            $notifikasiList = $this->getNotifikasiList();

            return view('admin.permintaan_akun', compact('permintaan', 'notifikasiCount', 'notifikasiList'));
        } catch (\Exception $e) {
            Log::error('Error permintaan akun: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat数据.');
        }
    }

    public function setujuiPermintaan($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $permintaan = DB::table('permintaan_akun')->where('id', $id)->first();
            if (!$permintaan) {
                return back()->with('error', 'Permintaan tidak ditemukan');
            }

            DB::beginTransaction();

            DB::table('permintaan_akun')->where('id', $id)->update([
                'status' => 'disetujui',
                'updated_at' => now()
            ]);

            $user_id = DB::table('users')->insertGetId([
                'nama' => $permintaan->nama,
                'nomor_hp' => $permintaan->nomor_hp,
                'nim_nip' => $permintaan->nim_nip,
                'role' => 'user',
                'status' => 'active',
                'tipe_user' => 'umum',
                'password' => Hash::make('default123'),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->createNotifikasi(
                $user_id,
                'Akun Disetujui',
                'Permintaan akun Anda telah disetujui. Silakan login dengan password default: default123',
                '/login'
            );

            DB::commit();
            return back()->with('success', 'Permintaan akun berhasil disetujui. Akun telah dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error setujui permintaan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function tolakPermintaan($id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        try {
            $permintaan = DB::table('permintaan_akun')->where('id', $id)->first();
            if (!$permintaan) {
                return back()->with('error', 'Permintaan tidak ditemukan');
            }

            DB::table('permintaan_akun')->where('id', $id)->update([
                'status' => 'ditolak',
                'updated_at' => now()
            ]);

            return back()->with('success', 'Permintaan akun berhasil ditolak.');
        } catch (\Exception $e) {
            Log::error('Error tolak permintaan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== COCOKOLOGI =====================
    public function cekCocokologi($id)
    {
        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            if (!$laporan) {
                return response()->json(['error' => 'Laporan tidak ditemukan'], 404);
            }

            $tipeDicari = $laporan->tipe_laporan == 'hilang' ? 'ditemukan' : 'hilang';
            
            $kategoriSaatIni = DB::table('kategori_barang')
                ->where('kategori_id', $laporan->kategori_id)
                ->value('nama_kategori');

            $cocok = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->where('laporan.tipe_laporan', $tipeDicari)
                ->whereIn('laporan.status', ['pending', 'verified', 'menunggu_pengambilan'])
                ->where('laporan.laporan_id', '!=', $id)
                ->select(
                    'laporan.*', 
                    'users.nama as nama_pelapor',
                    'kategori_barang.nama_kategori',
                    'lokasi.nama_lokasi'
                )
                ->get()
                ->map(function($item) use ($laporan) {
                    $hasil = $this->hitungSkorCocok($laporan, $item);
                    $item->skor_cocok = $hasil['skor'];
                    $item->alasan_cocok = $hasil['alasan'];
                    $item->kategori_sama = isset($laporan->kategori_id) && isset($item->kategori_id) && 
                        $laporan->kategori_id == $item->kategori_id;
                    $item->lokasi_sama = isset($laporan->lokasi_id) && isset($item->lokasi_id) && 
                        $laporan->lokasi_id == $item->lokasi_id;
                    $item->nama_sama_persis = isset($laporan->nama_barang) && isset($item->nama_barang) && 
                        strtolower(trim($laporan->nama_barang)) === strtolower(trim($item->nama_barang));
                    return $item;
                })
                ->filter(function($item) {
                    return $item->skor_cocok >= 10;
                })
                ->sortByDesc(function($item) {
                    return $item->skor_cocok;
                })
                ->values()
                ->take(10);

            return response()->json([
                'laporan_saat_ini' => $laporan,
                'kategori_saat_ini' => $kategoriSaatIni,
                'saran_cocok' => $cocok,
                'info' => 'Otomatis: Menampilkan laporan dengan skor kemiripan >= 10%'
            ]);
        } catch (\Exception $e) {
            Log::error('Error cek cocokologi: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    // ===================== CEK COCOKOLOGI MANUAL (DIPERBAIKI) =====================
    public function cekCocokologiManual($id)
    {
        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            if (!$laporan) {
                return response()->json(['error' => 'Laporan tidak ditemukan'], 404);
            }

            $tipeDicari = $laporan->tipe_laporan == 'hilang' ? 'ditemukan' : 'hilang';
            
            $cocok = DB::table('laporan')
                ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
                ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
                ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
                ->where('laporan.tipe_laporan', $tipeDicari)
                ->whereIn('laporan.status', ['pending', 'verified', 'menunggu_pengambilan'])
                ->where('laporan.laporan_id', '!=', $id)
                ->select(
                    'laporan.*',
                    'users.nama as nama_pelapor',
                    'kategori_barang.nama_kategori',
                    'lokasi.nama_lokasi'
                )
                ->get()
                ->map(function($item) use ($laporan) {
                    $hasil = $this->hitungSkorCocok($laporan, $item);
                    $item->skor_cocok = $hasil['skor'];
                    $item->alasan_cocok = $hasil['alasan'];
                    $item->kategori_sama = isset($laporan->kategori_id) && isset($item->kategori_id) && 
                        $laporan->kategori_id == $item->kategori_id;
                    $item->lokasi_sama = isset($laporan->lokasi_id) && isset($item->lokasi_id) && 
                        $laporan->lokasi_id == $item->lokasi_id;
                    $item->nama_sama_persis = isset($laporan->nama_barang) && isset($item->nama_barang) && 
                        strtolower(trim($laporan->nama_barang)) === strtolower(trim($item->nama_barang));
                    return $item;
                })
                ->filter(function($item) {
                    return $item->skor_cocok > 0 || $item->kategori_sama || $item->nama_sama_persis;
                })
                ->sortByDesc(function($item) {
                    return ($item->kategori_sama ? 30 : 0) + $item->skor_cocok;
                })
                ->values()
                ->take(20);

            return response()->json([
                'laporan_saat_ini' => $laporan,
                'kategori_saat_ini' => DB::table('kategori_barang')
                    ->where('kategori_id', $laporan->kategori_id)
                    ->value('nama_kategori'),
                'saran_cocok' => $cocok,
                'info' => 'Manual: Menampilkan semua laporan yang berpotensi cocok (termasuk kategori sama)'
            ]);
        } catch (\Exception $e) {
            Log::error('Error cek cocokologi manual: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function hubungkanLaporan(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $request->validate([
            'target_id' => 'required|exists:laporan,laporan_id'
        ]);

        try {
            $laporan1 = DB::table('laporan')->where('laporan_id', $id)->first();
            $laporan2 = DB::table('laporan')->where('laporan_id', $request->target_id)->first();

            if (!$laporan1 || !$laporan2) {
                return back()->with('error', 'Laporan tidak ditemukan.');
            }

            if ($laporan1->tipe_laporan == $laporan2->tipe_laporan) {
                return back()->with('error', 'Hanya laporan HILANG dan DITEMUKAN yang bisa dihubungkan.');
            }

            $hasil = $this->hitungSkorCocok($laporan1, $laporan2);
            $skor = $hasil['skor'];
            $alasan = implode('; ', $hasil['alasan']);

            if ($skor < 10) {
                return back()->with('error', 'Skor kemiripan terlalu rendah (' . $skor . '%). Minimal 10% untuk menghubungkan. Alasan: ' . $alasan);
            }

            DB::beginTransaction();

            DB::table('laporan')->where('laporan_id', $laporan1->laporan_id)->update([
                'cocok_dengan' => $laporan2->laporan_id,
                'skor_cocok' => $skor,
                'updated_at' => now()
            ]);

            DB::table('laporan')->where('laporan_id', $laporan2->laporan_id)->update([
                'cocok_dengan' => $laporan1->laporan_id,
                'skor_cocok' => $skor,
                'updated_at' => now()
            ]);

            $this->createNotifikasi(
                $laporan1->user_id,
                'Laporan Terhubung',
                'Laporan "' . $laporan1->nama_barang . '" (' . ($laporan1->no_laporan ?? '#'.$laporan1->laporan_id) . ') telah terhubung dengan laporan lain (Skor ' . $skor . '%). Admin akan segera memproses.',
                '/user/galeri/detail/' . $laporan1->laporan_id
            );

            $this->createNotifikasi(
                $laporan2->user_id,
                'Laporan Terhubung',
                'Laporan "' . $laporan2->nama_barang . '" (' . ($laporan2->no_laporan ?? '#'.$laporan2->laporan_id) . ') telah terhubung dengan laporan lain (Skor ' . $skor . '%). Admin akan segera memproses.',
                '/user/galeri/detail/' . $laporan2->laporan_id
            );

            $this->notifikasiKeAdmin(
                'Laporan Dihubungkan',
                'Laporan ' . ($laporan1->no_laporan ?? '#'.$laporan1->laporan_id) . ' dan ' . ($laporan2->no_laporan ?? '#'.$laporan2->laporan_id) . ' dihubungkan (Skor ' . $skor . '%)',
                '/admin/detail/' . $id
            );

            DB::commit();
            return back()->with('success', "Laporan berhasil dihubungkan! Skor kemiripan: {$skor}%");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error hubungkan laporan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== BATALKAN COCOKOLOGI =====================
    public function batalkanCocokologi($id)
    {
        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            
            if (!$laporan) {
                return back()->with('error', 'Laporan tidak ditemukan');
            }

            if (!$laporan->cocok_dengan || $laporan->cocok_dengan == 0) {
                return back()->with('error', 'Laporan ini tidak terhubung dengan laporan lain.');
            }

            $targetId = $laporan->cocok_dengan;

            DB::beginTransaction();

            DB::table('laporan')->where('laporan_id', $id)->update([
                'cocok_dengan' => null,
                'skor_cocok' => null,
                'updated_at' => now()
            ]);

            DB::table('laporan')->where('laporan_id', $targetId)->update([
                'cocok_dengan' => null,
                'skor_cocok' => null,
                'updated_at' => now()
            ]);

            $this->createNotifikasi(
                $laporan->user_id,
                'Koneksi Cocokologi Dibatalkan',
                'Koneksi laporan "' . $laporan->nama_barang . '" dengan laporan lain telah dibatalkan oleh admin.',
                '/user/galeri/detail/' . $id
            );

            $this->notifikasiKeAdmin(
                'Cocokologi Dibatalkan',
                'Koneksi laporan ' . ($laporan->no_laporan ?? '#'.$laporan->laporan_id) . ' dibatalkan oleh admin.',
                '/admin/detail/' . $id
            );
            
            DB::commit();
            return back()->with('success', 'Koneksi cocokologi berhasil dibatalkan.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error batalkan cocokologi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== KIRIM PESAN KE USER =====================
    public function kirimPesanKeUser(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $request->validate([
            'pesan' => 'required|string|min:5|max:1000',
            'tipe_pesan' => 'required|in:manual,template'
        ]);

        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            if (!$laporan) {
                return back()->with('error', 'Laporan tidak ditemukan');
            }

            $user = DB::table('users')->where('user_id', $laporan->user_id)->first();
            if (!$user) {
                return back()->with('error', 'User tidak ditemukan');
            }

            $admin = session('user');

            $this->createNotifikasi(
                $user->user_id,
                'Pesan dari Admin',
                $request->pesan,
                '/user/galeri/detail/' . $id
            );

            $this->createNotifikasi(
                $admin->user_id,
                'Pesan Terkirim ke User',
                'Pesan berhasil dikirim ke ' . $user->nama,
                '/admin/detail/' . $id
            );

            return back()->with('success', 'Pesan berhasil dikirim ke user.');
        } catch (\Exception $e) {
            Log::error('Error kirim pesan ke user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===================== TEMPLATE CHAT BOT =====================
    public function getTemplatePesan()
    {
        $templates = [
            [
                'id' => 1,
                'judul' => 'Verifikasi Disetujui',
                'pesan' => 'Laporan Anda telah diverifikasi dan disetujui. Barang Anda akan segera kami proses. Silakan tunggu informasi selanjutnya.'
            ],
            [
                'id' => 2,
                'judul' => 'Siap Diambil',
                'pesan' => 'Barang Anda sudah siap diambil di Pos Satpam. Datang dengan membawa KTM atau KTP sebagai identitas. Batas waktu pengambilan 2 hari.'
            ],
            [
                'id' => 3,
                'judul' => 'Peringatan Pengambilan',
                'pesan' => 'Batas waktu pengambilan barang Anda akan berakhir dalam 1 hari. Segera ambil barang di Pos Satpam sebelum kadaluarsa.'
            ],
            [
                'id' => 4,
                'judul' => 'Klaim Disetujui',
                'pesan' => 'Klaim Anda telah disetujui. Barang dapat diambil di Pos Satpam. Bawa identitas dan bukti klaim.'
            ],
            [
                'id' => 5,
                'judul' => 'Klaim Ditolak - Bukti Kurang',
                'pesan' => 'Klaim Anda ditolak karena bukti kepemilikan tidak cukup atau tidak sesuai. Silakan hubungi admin untuk informasi lebih lanjut.'
            ],
            [
                'id' => 6,
                'judul' => 'Informasi Tambahan',
                'pesan' => 'Ada informasi tambahan mengenai laporan Anda. Silakan hubungi admin atau datang ke Pos Satpam untuk keterangan lebih lanjut.'
            ],
            [
                'id' => 7,
                'judul' => 'Bawa Surat Pernyataan',
                'pesan' => 'Bawa surat pernyataan kepemilikan barang yang sudah diunduh dari sistem. Tunjukkan ke petugas satpam saat mengambil barang.'
            ],
            [
                'id' => 8,
                'judul' => 'Barang Sudah Diambil',
                'pesan' => 'Barang Anda sudah diambil oleh pemiliknya. Terima kasih atas laporan Anda.'
            ],
        ];

        return response()->json($templates);
    }

    // ===================== NOTIFIKASI =====================
    public function notifikasiJson()
    {
        try {
            $admin = session('user');
            if (!$admin || $admin->role !== 'admin') {
                return response()->json(['count' => 0, 'notifikasi' => []]);
            }
            
            $notifikasi = DB::table('notifikasi')
                ->where('user_id', $admin->user_id)
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
                ->map(function($item) {
                    $item->judul = $this->cleanNotifikasi($item->judul);
                    $item->pesan = $this->cleanNotifikasi($item->pesan);
                    return $item;
                });
            
            $count = DB::table('notifikasi')
                ->where('user_id', $admin->user_id)
                ->where('is_dibaca', false)
                ->count();
            
            return response()->json([
                'count' => $count,
                'notifikasi' => $notifikasi
            ]);
        } catch (\Exception $e) {
            Log::error('Error notifikasi json: ' . $e->getMessage());
            return response()->json(['count' => 0, 'notifikasi' => []]);
        }
    }

    public function bacaNotifikasi($id)
    {
        try {
            $admin = session('user');
            if (!$admin) {
                return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
            }
            
            $notif = DB::table('notifikasi')->where('notifikasi_id', $id)->first();
            
            if (!$notif) {
                return back()->with('error', 'Notifikasi tidak ditemukan');
            }
            
            if ($notif->user_id != $admin->user_id) {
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
            Log::error('Error baca notifikasi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan.');
        }
    }

    public function bacaSemuaNotifikasi()
    {
        try {
            $admin = session('user');
            DB::table('notifikasi')->where('user_id', $admin->user_id)->update([
                'is_dibaca' => true,
                'updated_at' => now()
            ]);
            return response()->json(['success' => true, 'message' => 'Semua notifikasi ditandai sudah dibaca']);
        } catch (\Exception $e) {
            Log::error('Error baca semua notifikasi: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }

    // ===================== SIMPAN CATATAN LAPORAN =====================
    public function simpanCatatan(Request $request, $id)
    {
        $check = $this->checkLogin();
        if ($check) {
            return $check;
        }

        $request->validate([
            'catatan' => 'required|string|max:1000'
        ]);

        try {
            $laporan = DB::table('laporan')->where('laporan_id', $id)->first();
            
            DB::table('laporan')->where('laporan_id', $id)->update([
                'catatan_admin' => $request->catatan, 
                'updated_at' => now()
            ]);

            if ($laporan) {
                $this->createNotifikasi(
                    $laporan->user_id,
                    'Catatan Admin',
                    'Admin menambahkan catatan untuk laporan Anda: ' . Str::limit($request->catatan, 100),
                    '/user/galeri/detail/' . $id
                );
            }
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error simpan catatan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }
}