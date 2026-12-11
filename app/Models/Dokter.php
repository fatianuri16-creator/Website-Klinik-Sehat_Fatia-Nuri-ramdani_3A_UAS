<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokters';

    protected $fillable = [
        'nama',
        'nik',
        'jenis_kelamin',
        'spesialis',
        'alamat',
        'no_hp',
        'foto'
    ];

    public function jadwalDokter()
    {
        return $this->hasMany(JadwalDokter::class);
    }       
}
