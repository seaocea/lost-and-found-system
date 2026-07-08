<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'laporan_id';
    public $timestamps = true;
    
    protected $fillable = [
        'user_id', 'kategori_id', 'lokasi_id', 'tipe_laporan',
        'nama_barang', 'deskripsi', 'foto_barang', 'tanggal_kejadian', 'status'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id', 'kategori_id');
    }
    
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id', 'lokasi_id');
    }
    
    public function klaim()
    {
        return $this->hasOne(Klaim::class, 'laporan_id', 'laporan_id');
    }
    
    // Scope
    public function scopeHilang($query)
    {
        return $query->where('tipe_laporan', 'hilang');
    }
    
    public function scopeTemuan($query)
    {
        return $query->where('tipe_laporan', 'ditemukan');
    }
}