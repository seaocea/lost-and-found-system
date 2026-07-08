<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ArsipkanLaporan extends Command
{
    protected $signature = 'laporan:arsipkan';
    protected $description = 'Arsipkan laporan yang sudah melewati batas waktu 30 hari secara otomatis';

    public function handle()
    {
        $this->info('Memulai proses arsip laporan...');

        $batasWaktu = Carbon::now()->subDays(30);
        
        $this->info('Batas waktu: ' . $batasWaktu->format('Y-m-d H:i:s'));

        // ===== PERBAIKAN: Gunakan tanggal_kejadian BUKAN created_at =====
        $laporanKadaluarsa = DB::table('laporan')
            ->where('status', 'verified')
            ->where('tanggal_kejadian', '<', $batasWaktu)
            ->get();

        $jumlah = $laporanKadaluarsa->count();

        $this->info('Menemukan ' . $jumlah . ' laporan yang akan diarsipkan.');

        if ($jumlah == 0) {
            // Tampilkan info debug
            $this->info('Tidak ada laporan yang perlu diarsipkan.');
            
            // Tampilkan 5 laporan terbaru untuk debug
            $laporanTerbaru = DB::table('laporan')
                ->where('status', 'verified')
                ->select('laporan_id', 'nama_barang', 'tanggal_kejadian')
                ->orderBy('tanggal_kejadian', 'desc')
                ->limit(5)
                ->get();
            
            $this->info('5 laporan terbaru (verified):');
            foreach ($laporanTerbaru as $l) {
                $this->info('  - ' . $l->laporan_id . ': ' . $l->nama_barang . ' (' . $l->tanggal_kejadian . ')');
            }
            
            return 0;
        }

        foreach ($laporanKadaluarsa as $laporan) {
            DB::table('laporan')
                ->where('laporan_id', $laporan->laporan_id)
                ->update([
                    'status' => 'closed',
                    'catatan_admin' => 'Laporan otomatis diarsipkan karena melewati batas waktu 30 hari.',
                    'updated_at' => now()
                ]);

            $this->info('Laporan #' . $laporan->laporan_id . ' (' . $laporan->nama_barang . ') berhasil diarsipkan.');
        }

        // Kirim notifikasi ke admin
        $admins = DB::table('users')->where('role', 'admin')->get();
        foreach ($admins as $admin) {
            DB::table('notifikasi')->insert([
                'user_id' => $admin->user_id,
                'judul' => 'Arsip Otomatis',
                'pesan' => $jumlah . ' laporan otomatis diarsipkan karena melewati batas waktu 30 hari.',
                'link' => '/admin/riwayat-arsip',
                'is_dibaca' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Kirim notifikasi ke pemilik laporan
        foreach ($laporanKadaluarsa as $laporan) {
            DB::table('notifikasi')->insert([
                'user_id' => $laporan->user_id,
                'judul' => 'Laporan Anda Diarsipkan',
                'pesan' => 'Laporan ' . $laporan->nama_barang . ' telah otomatis diarsipkan karena melewati batas waktu 30 hari.',
                'link' => '/user/galeri/detail/' . $laporan->laporan_id,
                'is_dibaca' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        $this->info('Proses arsip selesai. Total ' . $jumlah . ' laporan diarsipkan.');
        return 0;
    }
}