<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dokter;
use App\Models\JadwalDokter; 

class JadwalDokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jadwal =[
            ['dr. Andi Pratama', 'Senin', '08:00', '14:00'],
            ['dr. Rahmawati', 'Senin', '14:00', '20:00'],
            ['dr. Rina Wijaya, Sp.A', 'Senin', '16:00', '19:00'],

            ['dr. Rahmawati', 'Selasa', '08:00', '14:00'],
            ['drg. Budi Santoso', 'Selasa', '09:00', '15:00'],
            ['dr. Hendra, Sp.PD', 'Selasa', '16:00', '19:00'],

            ['dr. Andi Pratama', 'Rabu', '08:00', '14:00'],
            ['dr. Rahmawati', 'Rabu', '14:00', '20:00'],
            ['dr. Rina Wijaya, Sp.A', 'Rabu', '16:00', '19:00'],

            ['dr. Rahmawati', 'Kamis', '08:00', '14:00'],
            ['drg. Budi Santoso', 'Kamis', '09:00', '15:00'],
            ['dr. Hendra, Sp.PD', 'Kamis', '16:00', '19:00'],

            ['dr. Andi Pratama', 'Jumat', '08:00', '14:00'],
            ['dr. Rahmawati', 'Jumat', '14:00', '20:00'],

            ['drg. Budi Santoso', 'Sabtu', '09:00', '14:00'],
            ['dr. Rina Wijaya, Sp.A', 'Sabtu', '10:00', '14:00'],

            ['dr. Andi Pratama', 'Minggu', '09:00', '15:00'],
        ];
            
        foreach ($jadwal as $item) {
            $dokter = Dokter::where('nama', $item[0])->firstOrFail();

            JadwalDokter::create([
                'dokter_id' => $dokter->id,
                'hari' => $item[1],
                'jam_mulai' => $item[2],
                'jam_selesai' => $item[3],
            ]);
    }
}
}