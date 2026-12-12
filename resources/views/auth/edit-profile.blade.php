
@extends('layout.admin')

@section('title', 'Edit Profil')
@section('subtitle', 'Ubah informasi akun administrator')

@section('content')

<div class="card p-4">

    <form action="{{ route('admin.profile.update') }}" 
            method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control"
                value="{{ old('name', $user->name) }}" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ old('email', $user->email) }}" required>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Profil</label>

            @if ($user->foto)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $user->foto) }}"
                        width="100" height="100"
                        class="rounded-circle"
                        style="object-fit: cover;">
                </div>
            @endif

            <input type="file" name="foto" class="form-control" accept="image/*">

            @error('foto')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <hr>

        <p class="text-muted">Kosongkan password jika tidak ingin mengubahnya.</p>

        <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-control">
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn text-white"
            style="background-color: #14532d;">
            <i class="bi bi-save"></i> Simpan Perubahan
        </button>

        <a href="{{ route('admin.profile') }}" class="btn btn-secondary">
            Batal
        </a>

    </form>

</div>

@endsection
