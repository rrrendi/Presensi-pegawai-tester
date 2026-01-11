<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $table = 'izin';

    protected $fillable = [
        'pegawai_id', 'tanggal_mulai', 'tanggal_selesai',
        'jenis_izin', 'keterangan', 'foto_bukti', 'lokasi',
        'waktu_pengajuan', 'status_persetujuan', 'catatan_admin'
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }
}