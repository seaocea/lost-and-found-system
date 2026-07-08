<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $primaryKey = 'pengumuman_id';
    public $timestamps = true;
    
    protected $fillable = [
        'user_id', 'judul', 'isi', 'tipe', 'is_active'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}