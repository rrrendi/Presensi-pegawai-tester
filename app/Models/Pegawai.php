<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pegawai extends Authenticatable
{
    use Notifiable;

    protected $table = 'pegawai';

    protected $fillable = [
        'nip', 'nama', 'email', 'password', 
        'jabatan', 'divisi', 'foto'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'pegawai_id');
    }

    public function izin()
    {
        return $this->hasMany(Izin::class, 'pegawai_id');
    }
}