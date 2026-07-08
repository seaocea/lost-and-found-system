<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LokasiSeeder extends Seeder
{
    public function run()
    {
        $lokasi = [
            ['nama_lokasi' => 'Kantin TI', 'deskripsi' => 'Kantin Teknik Informatika'],
            ['nama_lokasi' => 'Kantin Sipil', 'deskripsi' => 'Kantin Teknik Sipil'],
            ['nama_lokasi' => 'Kantin Admin', 'deskripsi' => 'Kantin Administrasi'],
            ['nama_lokasi' => 'Musholla TI', 'deskripsi' => 'Musholla Teknik Informatika'],
            ['nama_lokasi' => 'Musholla Gedung GKT', 'deskripsi' => 'Musholla Gedung Kuliah Terpadu'],
            ['nama_lokasi' => 'ATM Center', 'deskripsi' => 'Pusat ATM Kampus'],
            ['nama_lokasi' => 'Ruang Dosen Prodi', 'deskripsi' => 'Ruang Dosen Program Studi'],
            ['nama_lokasi' => 'Ruang BEM', 'deskripsi' => 'Ruang Badan Eksekutif Mahasiswa'],
            ['nama_lokasi' => 'Ruang Himakom', 'deskripsi' => 'Ruang Himpunan Mahasiswa Komputer'],
            ['nama_lokasi' => 'Perpustakaan', 'deskripsi' => 'Perpustakaan Kampus'],
            ['nama_lokasi' => 'Lab. Bahasa', 'deskripsi' => 'Laboratorium Bahasa'],
        ];

        foreach ($lokasi as $item) {
            $existing = DB::table('lokasi')->where('nama_lokasi', $item['nama_lokasi'])->first();
            if (!$existing) {
                DB::table('lokasi')->insert([
                    'nama_lokasi' => $item['nama_lokasi'],
                    'deskripsi' => $item['deskripsi'],
                    'created_at' => Carbon::now()
                ]);
            }
        }
    }
}