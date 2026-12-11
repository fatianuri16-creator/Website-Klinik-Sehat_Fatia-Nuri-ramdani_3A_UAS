<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'pengunjung',
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran akun berhasil! Silakan login.');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginProcess(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect('/');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // PROFIL ADMIN
    public function profile()
    {
        $user = Auth::user();

        return view('auth.profile', compact('user'));
    }

    // EDIT PROFIL ADMIN
    public function editProfile()
    {
        $user = Auth::user();

        return view('auth.edit-profile', compact('user'));
    }

    // UPDATE PROFIL ADMIN
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('foto-profil', 'public');
            $user->foto = $foto;
        }

        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $user->save();

        return redirect()->route('admin.profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    // PROFIL USER
    public function userProfile()
    {
        $user = Auth::user();

        return view('user.profile', compact('user'));
    }

    // EDIT PROFIL USER
    public function editUserProfile()
    {
        $user = Auth::user();

        return view('user.edit-profile', compact('user'));
    }

    // UPDATE PROFIL USER
    public function updateUserProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nik' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // SIMPAN FOTO
        $foto = $user->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')
                ->store('foto-profil', 'public');
        }

        // UPDATE DATA AKUN USER
        $user->name = $request->name;
        $user->email = $request->email;
        $user->foto = $foto;

        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $user->save();

        // UPDATE BIODATA PASIEN
        $dataPasien = [
            'nama' => $request->name,
            'nik' => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ];

        // SINKRONISASI FOTO USER DAN PASIEN
        if ($foto) {
            $dataPasien['foto'] = $foto;
        }

        $user->pasien()->updateOrCreate(
            ['user_id' => $user->id],
            $dataPasien
        );

        return redirect()->route('user.profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
