<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klaim extends Model
{
    protected $table = 'klaim';
    protected $primaryKey = 'klaim_id';
    public $timestamps = true;
    
    protected $fillable = [
        'laporan_id', 'user_id', 'bukti_foto', 'deskripsi_bukti', 
        'status', 'catatan_admin'
    ];
    
    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id', 'laporan_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}