<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dokter;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
            Dokter::create([
                'nama' => 'dr. Andi Pratama',
                'nik'=>'3214011504880001',
                'jenis_kelamin'=>'Laki-laki',
                'spesialis'=>'Umum',
                'no_hp'=> '081234567801',
                'alamat'=> 'Jl. Veteran No. 12, Purwakarta',
            ]);

            Dokter::create([
                'nama' => 'dr. Rahmawati',
                'nik'=>'3214011504880002',
                'jenis_kelamin'=>'Perempuan',
                'spesialis'=>'Umum',
                'no_hp'=> '081234567802',
                'alamat'=> 'Jl. Merdeka No. 5, Purwakarta',

            ]);

            Dokter::create([
                'nama' => 'drg. Budi Santoso',
                'nik'=>'3214011504880003',
                'jenis_kelamin'=>'Laki-laki',
                'spesialis'=>'Gigi',
                'no_hp'=> '081234567803',
                'alamat'=> 'Jl. Ibrahim Singadilaga No. 10, Purwakarta',

            ]);

            Dokter::create([
                'nama' => 'dr. Rina Wijaya, Sp.A',
                'nik'=>'3214011504880004',
                'jenis_kelamin'=>'Perempuan',
                'spesialis'=>'Anak',
                'no_hp'=> '081234567804',
                'alamat'=> 'Jl. Sudirman No. 8, Purwakarta',

            ]);

            Dokter::create([
                'nama' => 'dr. Hendra, Sp.PD',
                'nik'=>'3214011504880005',
                'jenis_kelamin'=>'Laki-laki',
                'spesialis'=>'Penyakit Dalam',
                'no_hp'=> '081234567805',
                'alamat'=> 'Jl. Basuki Rahmat No. 19, Purwakarta',

            ]);
        
    }
}
