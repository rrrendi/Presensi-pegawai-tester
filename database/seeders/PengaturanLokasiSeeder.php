<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PengaturanLokasi;

class PengaturanLokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasi_data = [
            [
                'nama_lokasi' => 'Kantor Pusat PT Rastek Inovasi Digital',
                'latitude' => -6.9738655,  // Contoh: Jakarta
                'longitude' => 107.5477293, // Ganti dengan koordinat kantor sebenarnya
                'radius_meter' => 100,
                'aktif' => true,
            ],
            [
                'nama_lokasi' => 'STMIK Mardira Indonesia',
                'latitude' => -6.9466182,     // Contoh: Bandung
                'longitude' => 107.5940564,    // Ganti dengan koordinat sebenarnya
                'radius_meter' => 150,
                'aktif' => true,
            ],
        ];

        foreach ($lokasi_data as $data) {
            PengaturanLokasi::create($data);
        }

        $this->command->info('✅ Berhasil membuat ' . count($lokasi_data) . ' lokasi kantor');
        $this->command->warn('');
        $this->command->warn('⚠️  PENTING: Ganti koordinat latitude & longitude dengan lokasi kantor yang sebenarnya!');
        $this->command->warn('   Edit file: database/seeders/PengaturanLokasiSeeder.php');
    }
}