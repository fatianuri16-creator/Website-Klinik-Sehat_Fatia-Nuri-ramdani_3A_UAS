
@extends('layout.admin')

@section('title', 'Edit Pasien')
@section('subtitle', 'Perbarui informasi data pasien')

@section('content')
<div class="text-start">
    <form action="{{ route('admin.pasien.update', $pasien->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                    value="{{ old('nama', $pasien->nama) }}"
                    class="form-control @error('nama') is-invalid @enderror">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="nik" class="form-label">NIK</label>
                <input type="text" id="nik" name="nik"
                    value="{{ old('nik', $pasien->nik) }}"
                    class="form-control @error('nik') is-invalid @enderror">
                @error('nik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin"
                    class="form-select @error('jenis_kelamin') is-invalid @enderror">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" @selected(old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan')>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                    value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}"
                    class="form-control @error('tanggal_lahir') is-invalid @enderror">
                @error('tanggal_lahir')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="no_hp" class="form-label">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp"
                    value="{{ old('no_hp', $pasien->no_hp) }}"
                    class="form-control @error('no_hp') is-invalid @enderror">
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="foto" class="form-label">Foto Pasien (Opsional)</label>
                <input type="file" id="foto" name="foto"
                    accept="image/*"
                    class="form-control @error('foto') is-invalid @enderror">
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($pasien->foto)
                    <div class="mt-2">
                        <small>Foto saat ini:</small><br>
                        <img src="{{ asset('storage/' . $pasien->foto) }}"
                            alt="Foto Pasien"
                            width="100"
                            class="rounded mt-2">
                    </div>
                @endif
            </div>

            <div class="col-12">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3"
                    class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pasien->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan Perubahan
            </button>

            <a href="{{ route('admin.pasien.index') }}" class="btn-custom btn-custom-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
