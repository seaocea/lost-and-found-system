<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class BerandaController extends Controller
{
    // ============================================================
    // 1. BERANDA UTAMA
    // ============================================================
    public function index()
    {
        $batasWaktu = Carbon::now()->subDays(30);
        
        $totalHilang = DB::table('laporan')
            ->where('tipe_laporan', 'hilang')
            ->whereIn('status', ['verified', 'menunggu_pengambilan'])
            ->where('created_at', '>=', $batasWaktu)
            ->count();
            
        $totalTemuan = DB::table('laporan')
            ->where('tipe_laporan', 'ditemukan')
            ->whereIn('status', ['verified', 'menunggu_pengambilan'])
            ->where('created_at', '>=', $batasWaktu)
            ->count();
            
        $totalLaporan = DB::table('laporan')
            ->whereIn('status', ['verified', 'menunggu_pengambilan'])
            ->where('created_at', '>=', $batasWaktu)
            ->count();
        
        $totalArsip = DB::table('laporan')
            ->where(function($q) use ($batasWaktu) {
                $q->where('status', 'closed')
                  ->orWhere(function($q2) use ($batasWaktu) {
                      $q2->where('status', 'verified')
                         ->where('created_at', '<', $batasWaktu);
                  });
            })
            ->count();
            
        $totalArsipHilang = DB::table('laporan')
            ->where('tipe_laporan', 'hilang')
            ->where(function($q) use ($batasWaktu) {
                $q->where('status', 'closed')
                  ->orWhere(function($q2) use ($batasWaktu) {
                      $q2->where('status', 'verified')
                         ->where('created_at', '<', $batasWaktu);
                  });
            })
            ->count();
            
        $totalArsipTemuan = DB::table('laporan')
            ->where('tipe_laporan', 'ditemukan')
            ->where(function($q) use ($batasWaktu) {
                $q->where('status', 'closed')
                  ->orWhere(function($q2) use ($batasWaktu) {
                      $q2->where('status', 'verified')
                         ->where('created_at', '<', $batasWaktu);
                  });
            })
            ->count();
        
        $pengumuman = DB::table('pengumuman')
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        
        // ===== BARANG TEMUAN TERBARU (3 ITEM) =====
        $barangTemuan = DB::table('laporan')
            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
            ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
            ->where('laporan.tipe_laporan', 'ditemukan')
            ->whereIn('laporan.status', ['verified', 'menunggu_pengambilan'])
            ->where('laporan.created_at', '>=', $batasWaktu)
            ->select('laporan.*', 'lokasi.nama_lokasi', 'users.nama as nama_pelapor')
            ->orderBy('laporan.created_at', 'desc')
            ->limit(3)
            ->get();
        
        // ===== BARANG HILANG TERBARU (3 ITEM) =====
        $barangHilang = DB::table('laporan')
            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
            ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
            ->where('laporan.tipe_laporan', 'hilang')
            ->whereIn('laporan.status', ['verified', 'menunggu_pengambilan'])
            ->where('laporan.created_at', '>=', $batasWaktu)
            ->select('laporan.*', 'lokasi.nama_lokasi', 'users.nama as nama_pelapor')
            ->orderBy('laporan.created_at', 'desc')
            ->limit(3)
            ->get();
        
        return view('publik.beranda', compact(
            'totalHilang', 'totalTemuan', 'totalLaporan',
            'totalArsip', 'totalArsipHilang', 'totalArsipTemuan',
            'pengumuman', 'barangTemuan', 'barangHilang'
        ));
    }
    
    // ============================================================
    // 2. GALERI
    // ============================================================
    public function galeri(Request $request)
    {
        $jenis = $request->get('jenis');
        $batasWaktu = Carbon::now()->subDays(30);
        
        $query = DB::table('laporan')
            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
            ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
            ->select(
                'laporan.*', 
                'lokasi.nama_lokasi', 
                'kategori_barang.nama_kategori'
            )
            ->whereIn('laporan.status', ['verified', 'menunggu_pengambilan'])
            ->where('laporan.created_at', '>=', $batasWaktu);
        
        if ($jenis == 'hilang') {
            $query->where('laporan.tipe_laporan', 'hilang');
        } elseif ($jenis == 'ditemukan') {
            $query->where('laporan.tipe_laporan', 'ditemukan');
        }
        
        $semuaBarang = $query->orderBy('laporan.created_at', 'desc')->paginate(12);
        
        return view('publik.galeri', compact('semuaBarang', 'jenis'));
    }
    
    // ============================================================
    // 3. DETAIL BARANG
    // ============================================================
    public function detail($id)
    {
        $barang = DB::table('laporan')
            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
            ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
            ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
            ->select(
                'laporan.*',
                'lokasi.nama_lokasi',
                'kategori_barang.nama_kategori',
                'users.nama as nama_pelapor'
            )
            ->where('laporan.laporan_id', $id)
            ->first();
        
        if (!$barang) {
            abort(404);
        }
        
        return view('publik.detail', compact('barang'));
    }
    
    // ============================================================
    // 4. PENGUMUMAN - SEMUA
    // ============================================================
    public function semuaPengumuman()
    {
        $pengumuman = DB::table('pengumuman')
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('publik.pengumuman_semua', compact('pengumuman'));
    }
    
    // ============================================================
    // 5. PENGUMUMAN - DETAIL
    // ============================================================
    public function detailPengumuman($id)
    {
        $pengumuman = DB::table('pengumuman')
            ->where('pengumuman_id', $id)
            ->where('is_active', 1)
            ->first();
        
        if (!$pengumuman) {
            abort(404);
        }
        
        return view('publik.pengumuman_detail', compact('pengumuman'));
    }
    
    // ============================================================
    // 6. ARSIP - DENGAN FILTER LENGKAP
    // ============================================================
    public function arsip(Request $request)
    {
        $search = $request->get('search');
        $tahun = $request->get('tahun');
        $jenis = $request->get('jenis');
        $batasWaktu = Carbon::now()->subDays(30);
        
        $query = DB::table('laporan')
            ->leftJoin('lokasi', 'laporan.lokasi_id', '=', 'lokasi.lokasi_id')
            ->leftJoin('kategori_barang', 'laporan.kategori_id', '=', 'kategori_barang.kategori_id')
            ->leftJoin('users', 'laporan.user_id', '=', 'users.user_id')
            ->select(
                'laporan.*', 
                'lokasi.nama_lokasi', 
                'kategori_barang.nama_kategori',
                'users.nama as nama_pelapor'
            )
            ->where(function($q) use ($batasWaktu) {
                $q->where('laporan.status', 'closed')
                  ->orWhere(function($q2) use ($batasWaktu) {
                      $q2->where('laporan.status', 'verified')
                         ->where('laporan.created_at', '<', $batasWaktu);
                  });
            });
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('laporan.nama_barang', 'like', '%'.$search.'%')
                  ->orWhere('laporan.deskripsi', 'like', '%'.$search.'%')
                  ->orWhere('users.nama', 'like', '%'.$search.'%');
            });
        }
        
        if ($tahun && $tahun != '') {
            $query->whereYear('laporan.created_at', $tahun);
        }
        
        if ($jenis && $jenis != '') {
            $query->where('laporan.tipe_laporan', $jenis);
        }
        
        $arsipBarang = $query->orderBy('laporan.created_at', 'desc')->paginate(12);
        
        $tahunTersedia = DB::table('laporan')
            ->select(DB::raw('DISTINCT YEAR(created_at) as tahun'))
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');
        
        $statistik = [
            'total' => DB::table('laporan')
                ->where(function($q) use ($batasWaktu) {
                    $q->where('status', 'closed')
                      ->orWhere(function($q2) use ($batasWaktu) {
                          $q2->where('status', 'verified')
                             ->where('created_at', '<', $batasWaktu);
                      });
                })
                ->count(),
            'hilang' => DB::table('laporan')
                ->where('tipe_laporan', 'hilang')
                ->where(function($q) use ($batasWaktu) {
                    $q->where('status', 'closed')
                      ->orWhere(function($q2) use ($batasWaktu) {
                          $q2->where('status', 'verified')
                             ->where('created_at', '<', $batasWaktu);
                      });
                })
                ->count(),
            'temuan' => DB::table('laporan')
                ->where('tipe_laporan', 'ditemukan')
                ->where(function($q) use ($batasWaktu) {
                    $q->where('status', 'closed')
                      ->orWhere(function($q2) use ($batasWaktu) {
                          $q2->where('status', 'verified')
                             ->where('created_at', '<', $batasWaktu);
                      });
                })
                ->count()
        ];
        
        return view('publik.arsip', compact(
            'arsipBarang', 'search', 'tahun', 'jenis',
            'tahunTersedia', 'statistik'
        ));
    }
    
    // ============================================================
    // 7. PANDUAN
    // ============================================================
    public function panduan()
    {
        return view('publik.panduan');
    }
    
    // ============================================================
    // 8. KONTAK
    // ============================================================
    public function kontak()
    {
        return view('publik.kontak');
    }
    
    public function kirimPesan(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:3',
            'email' => 'required|email',
            'pesan' => 'required|min:10',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min' => 'Pesan minimal 10 karakter.',
        ]);
        
        DB::table('pesan_kontak')->insert([
            'nama' => $request->nama,
            'kontak' => $request->email,
            'pesan' => $request->pesan,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return back()->with('success', 'Pesan Anda telah terkirim. Terima kasih atas masukannya.');
    }
}