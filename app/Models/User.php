<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = true;
    
    protected $fillable = [
        'nama', 'nomor_hp', 'role', 'password', 'status'
    ];
    
    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'user_id', 'user_id');
    }
    
    public function klaims()
    {
        return $this->hasMany(Klaim::class, 'user_id', 'user_id');
    }
}