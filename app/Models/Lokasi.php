<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasi';
    protected $primaryKey = 'lokasi_id';
    public $timestamps = false;
    
    protected $fillable = ['nama_lokasi', 'deskripsi'];
    
    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'lokasi_id', 'lokasi_id');
    }
}