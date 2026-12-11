<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;
use App\Models\JadwalDokter;

class JadwalDokterController extends Controller
{
    public function index(Request $request)
    {
        $dataJadwalDokter = JadwalDokter::all();

        return view('admin.jadwal-dokter.index', [
            'dataJadwalDokter' => $dataJadwalDokter
        ]);
    }

    public function create()
    {
        
        $dokter = Dokter::all();

        return view('admin.jadwal-dokter.create', [
            'dokter' => $dokter
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'dokter_id'=>'required|exists:dokters,id',
            'hari'=>'required',
            'jam_mulai'=>'required',
            'jam_selesai'=>'required|after:jam_mulai',
        ]);

        JadwalDokter::create($data);

        return redirect()->route('admin.jadwal-dokter.index')
            ->with('success', 'Jadwal dokter berhasil ditambahkan.');   
    }

    public function show($id)
    {
        $jadwalDokter = JadwalDokter::findOrFail($id);

        return view('admin.jadwal-dokter.show', [
            'jadwalDokter' => $jadwalDokter
        ]);
    }

    public function edit($id)
    {
        $jadwalDokter = JadwalDokter::findOrFail($id);
        $dokter = Dokter::orderBy('nama')->get();
    
        return view('admin.jadwal-dokter.edit', compact('jadwalDokter', 'dokter'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'dokter_id'=>'required|exists:dokters,id',
            'hari'=>'required',
            'jam_mulai'=>'required',
            'jam_selesai'=>'required|after:jam_mulai',
        ]);

        $jadwalDokter = JadwalDokter::findOrFail($id);
        $jadwalDokter->update($data);

        return redirect()->route('admin.jadwal-dokter.index')
            ->with('success', 'Data jadwal dokter berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwalDokter = JadwalDokter::findOrFail($id);
        $jadwalDokter->delete();

        return redirect()->route('admin.jadwal-dokter.index')
            ->with('success', 'Jadwal dokter berhasil dihapus.');
    }
}