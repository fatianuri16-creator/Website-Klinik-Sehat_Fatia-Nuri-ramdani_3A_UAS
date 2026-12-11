<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Pasien;

class PasienController extends Controller
{
    // Menampilkan seluruh data pasien
    public function index()
    {
        $dataPasien = Pasien::all();

        return view('admin.pasien.index', [
            'dataPasien' => $dataPasien
        ]);
    }

    // Menampilkan detail pasien
    public function show($id)
    {
        $pasien = Pasien::findOrFail($id);

        return view('admin.pasien.show', compact('pasien'));
    } 

    // Menampilkan form tambah pasien
    public function create()
    {
        return view('admin.pasien.create');
    }

    // Menyimpan data pasien
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('foto-pasien', 'public');
        }

        Pasien::create($data);

        return redirect()
            ->route('admin.pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    // Menampilkan form edit pasien
    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);

        return view('admin.pasien.edit', compact('pasien'));
    }

    // Memperbarui data pasien
    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {

            if ($pasien->foto) {
                Storage::disk('public')->delete($pasien->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('foto-pasien', 'public');
        }

        $pasien->update($data);

        return redirect()
            ->route('admin.pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus data pasien
    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);

        if ($pasien->foto) {
            Storage::disk('public')->delete($pasien->foto);
        }

        $pasien->delete();

        return redirect()
            ->route('admin.pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }


    // Menyimpan profil pasien dari pengunjung
    public function simpanProfil(Request $request)
    {
        if (auth()->user()->pasien) {
        return redirect('/')
        ->with('success', 'Data pasien kamu sudah terdaftar.');
        }
        
        $request->validate([
            'nik' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'user_id' => auth()->id(),
            'nama' => auth()->user()->name,
            'nik' => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('foto-pasien', 'public');
        }

        Pasien::create($data);

        return redirect('/')
            ->with('success', 'Data pasien berhasil disimpan!');
    }

}
