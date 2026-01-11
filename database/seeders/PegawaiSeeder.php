<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data pegawai untuk testing
        $pegawai_data = [
            [
                'nip' => '202401001',
                'nama' => 'Admin Rastek',
                'email' => 'admin@rastek.com',
                'password' => Hash::make('admin123'),
                'jabatan' => 'Administrator',
                'divisi' => 'IT',
            ],
            [
                'nip' => '202401002',
                'nama' => 'Budi Santoso',
                'email' => 'budi@rastek.com',
                'password' => Hash::make('budi123'),
                'jabatan' => 'Staff Marketing',
                'divisi' => 'Marketing',
            ],
            [
                'nip' => '202401003',
                'nama' => 'Siti Nurhaliza',
                'email' => 'siti@rastek.com',
                'password' => Hash::make('siti123'),
                'jabatan' => 'Staff Finance',
                'divisi' => 'Finance',
            ],
            [
                'nip' => '202401004',
                'nama' => 'Andi Wijaya',
                'email' => 'andi@rastek.com',
                'password' => Hash::make('andi123'),
                'jabatan' => 'Developer',
                'divisi' => 'IT',
            ],
            [
                'nip' => '202401005',
                'nama' => 'Dewi Lestari',
                'email' => 'dewi@rastek.com',
                'password' => Hash::make('dewi123'),
                'jabatan' => 'HR Manager',
                'divisi' => 'Human Resource',
            ],
        ];

        foreach ($pegawai_data as $data) {
            Pegawai::create($data);
        }

        $this->command->info('✅ Berhasil membuat ' . count($pegawai_data) . ' data pegawai');
        $this->command->info('');
        $this->command->info('Akun Login:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        foreach ($pegawai_data as $data) {
            $password = str_replace(Hash::make(''), '', explode('123', $data['password'])[0]);
            $this->command->info('NIP: ' . $data['nip'] . ' | Password: ' . strtolower(explode(' ', $data['nama'])[0]) . '123');
        }
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}