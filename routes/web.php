<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =====================================================
// 1. HALAMAN PUBLIK (TIDAK PERLU LOGIN)
// =====================================================
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/galeri', [BerandaController::class, 'galeri'])->name('galeri');
Route::get('/galeri/detail/{id}', [BerandaController::class, 'detail'])->name('barang.detail');
Route::get('/arsip', [BerandaController::class, 'arsip'])->name('arsip');

// PENGUMUMAN PUBLIK
Route::get('/pengumuman', [BerandaController::class, 'semuaPengumuman'])->name('pengumuman.semua');
Route::get('/pengumuman/detail/{id}', [BerandaController::class, 'detailPengumuman'])->name('pengumuman.detail');

Route::get('/panduan', [BerandaController::class, 'panduan'])->name('panduan');
Route::get('/kontak', [BerandaController::class, 'kontak'])->name('kontak');
Route::post('/kontak/kirim', [BerandaController::class, 'kirimPesan'])->name('kontak.kirim');

// =====================================================
// 2. LOGIN & REGISTER
// =====================================================
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Register
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register/proses', [AuthController::class, 'aktivasiAkun'])->name('register.proses');

// Cek NIM/NIP untuk auto fill nama
Route::get('/cek-nim-nip', [AuthController::class, 'cekNimNip'])->name('cek.nim.nip');

// =====================================================
// RESET PASSWORD (2 LANGKAH)
// =====================================================
Route::get('/reset-password', [AuthController::class, 'resetPasswordForm'])->name('reset.password.form');
Route::post('/reset-password/verifikasi', [AuthController::class, 'verifikasiReset'])->name('reset.password.verifikasi');
Route::get('/reset-password/baru', [AuthController::class, 'resetPasswordBaruForm'])->name('reset.password.baru');
Route::post('/reset-password/baru', [AuthController::class, 'resetPasswordBaru'])->name('reset.password.baru.proses');

// =====================================================
// 3. USER (HARUS LOGIN)
// =====================================================
Route::prefix('user')->name('user.')->middleware(['auth', 'user'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    
    // Galeri
    Route::get('/galeri', [UserController::class, 'galeriUser'])->name('galeri');
    Route::get('/galeri/detail/{id}', [UserController::class, 'detailBarang'])->name('detail');
    
    // Klaim
    Route::get('/klaim/{id}', [UserController::class, 'formKlaim'])->name('klaim.form');
    Route::post('/klaim/proses', [UserController::class, 'prosesKlaim'])->name('klaim.proses');
    Route::get('/edit-klaim/{id}', [UserController::class, 'editKlaim'])->name('edit.klaim');
    Route::post('/update-klaim/{id}', [UserController::class, 'updateKlaim'])->name('update.klaim');
    Route::get('/batal-klaim/{id}', [UserController::class, 'batalKlaim'])->name('batal.klaim');
    
    // Laporan
    Route::get('/buat-laporan', [UserController::class, 'formLaporan'])->name('form.laporan');
    Route::post('/buat-laporan', [UserController::class, 'storeLaporan'])->name('store.laporan');
    
    // Fitur Temukan
    Route::get('/temukan/{id}', [UserController::class, 'formTemukan'])->name('temukan');
    Route::post('/temukan/proses', [UserController::class, 'prosesTemukan'])->name('temukan.proses');
    
    // Konfirmasi Temuan
    Route::post('/konfirmasi-temuan/{id}', [UserController::class, 'konfirmasiTemuan'])->name('konfirmasi.temuan');
    Route::post('/tolak-temuan/{id}', [UserController::class, 'tolakTemuan'])->name('tolak.temuan');
    
    // Edit Laporan
    Route::get('/edit-laporan/{id}', [UserController::class, 'editLaporan'])->name('edit.laporan');
    Route::post('/update-laporan/{id}', [UserController::class, 'updateLaporan'])->name('update.laporan');
    
    // RIWAYAT & ARSIP (GABUNGAN)
    Route::get('/riwayat-arsip', [UserController::class, 'riwayatArsip'])->name('riwayat.arsip');
    
    // DETAIL KLAIM USER
    Route::get('/detail-klaim/{id}', [UserController::class, 'detailKlaimUser'])->name('detail.klaim');
    
    // DOWNLOAD PDF PERNYATAAN
    Route::get('/download-pernyataan/{id}', [UserController::class, 'downloadPernyataan'])->name('download.pernyataan');
    
    // Profil
    Route::get('/profil', [UserController::class, 'profil'])->name('profil');
    Route::post('/profil', [UserController::class, 'updateProfil'])->name('update.profil');
    Route::post('/ganti-password', [UserController::class, 'updatePassword'])->name('update.password');
    
    // Panduan & Kontak
    Route::get('/panduan', [UserController::class, 'panduanUser'])->name('panduan');
    Route::get('/kontak', [UserController::class, 'kontakUser'])->name('kontak');
    Route::post('/kirim-saran', [UserController::class, 'kirimSaranUser'])->name('kirim.saran');
    
    // Pengumuman User
    Route::get('/pengumuman', [UserController::class, 'pengumumanUser'])->name('pengumuman');
    
    // Notifikasi User
    Route::get('/notifikasi/json', [UserController::class, 'notifikasiJson'])->name('notifikasi.json');
    Route::get('/baca-notifikasi/{id}', [UserController::class, 'bacaNotifikasi'])->name('baca.notifikasi');
    Route::post('/baca-semua-notifikasi', [UserController::class, 'bacaSemuaNotifikasi'])->name('baca.semua');
});

// =====================================================
// 4. ADMIN (HARUS LOGIN & ADMIN)
// =====================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Laporan
    Route::get('/laporan-hilang', [AdminController::class, 'laporanHilang'])->name('laporan.hilang');
    Route::get('/laporan-temuan', [AdminController::class, 'laporanTemuan'])->name('laporan.temuan');
    Route::get('/detail/{id}', [AdminController::class, 'view'])->name('detail');
    Route::get('/edit-laporan/{id}', [AdminController::class, 'editLaporan'])->name('edit.laporan');
    Route::post('/update-laporan/{id}', [AdminController::class, 'updateLaporan'])->name('update.laporan');
    
    // Hapus file laporan (AJAX)
    Route::post('/hapus-file-laporan/{id}', [AdminController::class, 'hapusFileLaporan'])->name('hapus.file');
    
    // Verifikasi Laporan
    Route::get('/verifikasi/{id}', [AdminController::class, 'verifikasi'])->name('verifikasi');
    
    // TUTUP LAPORAN - LANGSUNG SELESAI (TANPA KLAIM)
    Route::get('/tutup/{id}', [AdminController::class, 'tutup'])->name('tutup');
    
    // HAPUS LAPORAN
    Route::get('/hapus/{id}', [AdminController::class, 'hapus'])->name('hapus');
    
    // SIMPAN CATATAN LAPORAN
    Route::post('/simpan-catatan/{id}', [AdminController::class, 'simpanCatatan'])->name('simpan.catatan');
    
    // Klaim
    Route::get('/klaim-barang', [AdminController::class, 'klaimBarang'])->name('klaim.barang');
    Route::get('/klaim/detail/{id}', [AdminController::class, 'detailKlaim'])->name('detail.klaim');
    Route::post('/klaim/catatan/{id}', [AdminController::class, 'simpanCatatanKlaim'])->name('klaim.catatan');
    Route::post('/verifikasi-klaim/{id}/{status}', [AdminController::class, 'verifikasiKlaim'])->name('verifikasi.klaim');
    
    // ✅ KONFIRMASI AMBIL - METHOD POST (SUDAH BENAR)
    Route::post('/klaim/konfirmasi-ambil/{id}', [AdminController::class, 'konfirmasiAmbilBarang'])->name('klaim.konfirmasi.ambil');
    
    Route::post('/klaim/batalkan/{id}', [AdminController::class, 'batalkanKlaim'])->name('klaim.batalkan');
    
    // HAPUS KLAIM
    Route::get('/hapus-klaim/{id}', [AdminController::class, 'hapusKlaim'])->name('hapus.klaim');
    
    // Input Laporan Manual
    Route::get('/input-laporan-manual', [AdminController::class, 'inputLaporanManual'])->name('input.laporan');
    Route::post('/input-laporan-manual', [AdminController::class, 'storeLaporanManual'])->name('store.laporan');
    
    // Riwayat & Arsip
    Route::get('/riwayat-arsip', [AdminController::class, 'riwayatArsip'])->name('riwayat.arsip');
    
    // Cek menunggu diambil (2 hari) - OTOMATIS
    Route::get('/cek-menunggu-diambil', [AdminController::class, 'cekMenungguDiambil'])->name('admin.cek.menunggu');
    
    // BATALKAN COCOKOLOGI
    Route::get('/batalkan-cocokologi/{id}', [AdminController::class, 'batalkanCocokologi'])->name('batalkan.cocokologi');
    
    // KIRIM PESAN KE USER
    Route::post('/kirim-pesan-user/{id}', [AdminController::class, 'kirimPesanKeUser'])->name('kirim.pesan.user');
    
    // TEMPLATE PESAN
    Route::get('/template-pesan', [AdminController::class, 'getTemplatePesan'])->name('template.pesan');
    
    // COCOKOLOGI
    Route::get('/cek-cocokologi/{id}', [AdminController::class, 'cekCocokologi'])->name('cek.cocokologi');
    Route::get('/cek-cocokologi-manual/{id}', [AdminController::class, 'cekCocokologiManual'])->name('cek.cocokologi.manual');
    Route::post('/hubungkan-laporan/{id}', [AdminController::class, 'hubungkanLaporan'])->name('hubungkan.laporan');
    
    // Pengumuman
    Route::get('/pengumuman', [AdminController::class, 'pengumuman'])->name('pengumuman');
    Route::post('/pengumuman', [AdminController::class, 'storePengumuman'])->name('store.pengumuman');
    Route::post('/pengumuman/edit/{id}', [AdminController::class, 'updatePengumuman'])->name('update.pengumuman');
    Route::get('/pengumuman/hapus/{id}', [AdminController::class, 'hapusPengumuman'])->name('hapus.pengumuman');
    
    // Kontak & Bantuan
    Route::get('/kontak-bantuan', [AdminController::class, 'kontakBantuan'])->name('kontak.bantuan');
    Route::get('/kontak/baca/{id}', [AdminController::class, 'bacaPesan'])->name('baca.pesan');
    Route::get('/kontak/detail/{id}', [AdminController::class, 'detailPesan'])->name('detail.pesan');
    Route::get('/kontak/hapus/{id}', [AdminController::class, 'hapusPesan'])->name('hapus.pesan');
    
    // Profil
    Route::get('/profil', [AdminController::class, 'profil'])->name('profil');
    Route::post('/profil', [AdminController::class, 'updateProfil'])->name('update.profil');
    Route::post('/ganti-password', [AdminController::class, 'updatePassword'])->name('update.password');
    
    // Permintaan Akun
    Route::get('/permintaan-akun', [AdminController::class, 'permintaanAkun'])->name('permintaan.akun');
    Route::post('/permintaan-akun/setujui/{id}', [AdminController::class, 'setujuiPermintaan'])->name('setujui.permintaan');
    Route::post('/permintaan-akun/tolak/{id}', [AdminController::class, 'tolakPermintaan'])->name('tolak.permintaan');
    
    // Notifikasi Admin
    Route::get('/notifikasi/json', [AdminController::class, 'notifikasiJson'])->name('notifikasi.json');
    Route::get('/baca-notifikasi/{id}', [AdminController::class, 'bacaNotifikasi'])->name('baca.notifikasi');
    Route::post('/baca-semua-notifikasi', [AdminController::class, 'bacaSemuaNotifikasi'])->name('baca.semua');
});

// =====================================================
// 5. ALIAS ROUTE UNTUK KOMPATIBILITAS (TANPA PREFIX)
// =====================================================
Route::get('/klaim/{id}', [UserController::class, 'formKlaim'])->name('klaim.form');
Route::post('/klaim/proses', [UserController::class, 'prosesKlaim'])->name('klaim.proses');

// KIRIM PESAN PUBLIK (TANPA LOGIN)
Route::post('/kirim-pesan-publik', [UserController::class, 'kirimPesanPublik'])->name('kirim.pesan.publik');