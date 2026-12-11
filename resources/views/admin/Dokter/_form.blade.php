
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama" class="form-label">Nama Dokter</label>
        <input type="text" id="nama" name="nama"
               value="{{ old('nama', $dokter->nama) }}"
               class="form-control @error('nama') is-invalid @enderror">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="nik" class="form-label">NIK</label>
        <input type="text" id="nik" name="nik"
               value="{{ old('nik', $dokter->nik) }}"
               class="form-control @error('nik') is-invalid @enderror">
        @error('nik')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="Jenis_Kelamin" class="form-label">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin"
                class="form-select @error('jenis_kelamin') is-invalid @enderror">
            <option value="">-- Pilih jenis kelamin --</option>
            <option value="Laki-laki" @selected(old('jenis_kelamin', $dokter->jenis_kelamin) == 'Laki-laki')>Laki-laki</option>
            <option value="Perempuan" @selected(old('jenis_kelamin', $dokter->jenis_kelamin) == 'Perempuan')>Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="spesialis" class="form-label">Spesialis</label>
        <input type="text" id="spesialis" name="spesialis"
               value="{{ old('spesialis', $dokter->spesialis) }}"
               class="form-control @error('spesialis') is-invalid @enderror">
        @error('spesialis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="no_hp" class="form-label">Nomor HP</label>
        <input type="number" id="no_hp" name="no_hp"
               value="{{ old('no_hp', $dokter->no_hp) }}"
               class="form-control @error('no_hp') is-invalid @enderror">
        @error('no_hp')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="foto" class="form-label">Foto Dokter</label>

        @if ($dokter->foto)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $dokter->foto) }}"
                     alt="Foto {{ $dokter->nama }}"
                     width="120">
            </div>
        @endif

        <input type="file" id="foto" name="foto"
               class="form-control @error('foto') is-invalid @enderror">

        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea id="alamat" name="alamat"
                  class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $dokter->alamat) }}</textarea>
        @error('alamat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
