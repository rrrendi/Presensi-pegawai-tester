<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanLokasi extends Model
{
    protected $table = 'pengaturan_lokasi';

    protected $fillable = [
        'nama_lokasi', 'latitude', 'longitude', 
        'radius_meter', 'aktif'
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }
}