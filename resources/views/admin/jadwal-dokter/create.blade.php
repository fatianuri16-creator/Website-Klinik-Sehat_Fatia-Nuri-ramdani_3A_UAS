@extends('layout.admin')

@section('title', 'Tambah Jadwal Dokter')
@section('subtitle', 'Isi formulir di bawah ini untuk menambahkan jadwal praktik dokter')

@section('content')
       <div class="text-start">
    <form action="{{ route('admin.jadwal-dokter.store') }}" method="POST">
      @csrf

      <div class="row g-3 mb-4">

        <div class="col-md-6">
          <label for="dokter_id" class="form-label">Nama Dokter</label>
          <select id="dokter_id" name="dokter_id"
                  class="form-select @error('dokter_id') is-invalid @enderror">
            <option value="">-- Pilih Dokter --</option>
            @foreach ($dokter as $item)
              <option value="{{ $item->id }}"
                @selected(old('dokter_id') == $item->id)>
                {{ $item->nama }} - {{ $item->spesialis }}
              </option>
            @endforeach
          </select>
          @error('dokter_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="hari" class="form-label">Hari Praktik</label>
          <select id="hari" name="hari"
                  class="form-select @error('hari') is-invalid @enderror">
            <option value="">-- Pilih Hari --</option>
            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
              <option value="{{ $hari }}" @selected(old('hari') == $hari)>
                {{ $hari }}
              </option>
            @endforeach
          </select>
          @error('hari')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="jam_mulai" class="form-label">Jam Mulai</label>
          <input type="time" id="jam_mulai" name="jam_mulai"
                 value="{{ old('jam_mulai') }}"
                 class="form-control @error('jam_mulai') is-invalid @enderror">
          @error('jam_mulai')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="jam_selesai" class="form-label">Jam Selesai</label>
          <input type="time" id="jam_selesai" name="jam_selesai"
                 value="{{ old('jam_selesai') }}"
                 class="form-control @error('jam_selesai') is-invalid @enderror">
          @error('jam_selesai')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.jadwal-dokter.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection