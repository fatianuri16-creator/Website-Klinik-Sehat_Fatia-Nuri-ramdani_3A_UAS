<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;

class DokterController extends Controller
{
     public function index()
    {
        $dataDokter = Dokter::all();

        return view('admin.dokter.index', [
            'dataDokter' => $dataDokter
        ]);
    }

    public function show(Dokter $dokter)
    {
        $dataJadwalDokter = $dokter->jadwalDokter;
        return view('user.dokter.show', compact('dokter', 'dataJadwalDokter'));

    }
public function showAdmin($id)
{
    $dokter = Dokter::find($id);

    return view('admin.dokter.show', compact('dokter'));
}
    public function create()
    {
       
        $dokter = new Dokter();
    
        return view('admin.dokter.create', compact('dokter'));
    }

    public function edit($id)
    {
        $dokter = Dokter::find($id);
        return view('admin.dokter.edit', compact('dokter'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-dokter','public');
        }
    
        Dokter::create($data);
    
        return redirect()->route('admin.dokter.index')
            ->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $dokter = Dokter::find($id);

        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-dokter', 'public');
        }

        $dokter->update($data);

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dokter = Dokter::findOrFail($id);

        $dokter->delete();

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'nama'=>'required',
            'nik'=>'required|max:16',
            'jenis_kelamin' => 'required',
            'spesialis' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    }
}
