<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $table = 'presensi';

    protected $fillable = [
        'pegawai_id', 'tanggal', 'waktu_masuk', 'waktu_keluar',
        'lokasi_masuk', 'lokasi_keluar', 'latitude_masuk', 
        'longitude_masuk', 'latitude_keluar', 'longitude_keluar', 'status'
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }
}