@extends('layout.admin')
 
@section('title', 'Ubah Jadwal Dokter')
@section('subtitle', 'Perbarui jadwal praktik dokter yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.jadwal-dokter.update', $jadwalDokter) }}" method="POST">
    @csrf
    @method('PUT')
 
       <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="dokter_id" class="form-label">Nama Dokter</label>
                <select name="dokter_id" id="dokter_id" class="form-select">
                    @foreach ($dokter as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('dokter_id', $jadwalDokter->dokter_id) == $item->id)>
                            {{ $item->nama }} - {{ $item->spesialis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="hari" class="form-label">Hari Praktik</label>
                <select name="hari" id="hari" class="form-select">
                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                        <option value="{{ $hari }}"
                            @selected(old('hari', $jadwalDokter->hari) == $hari)>
                            {{ $hari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="jam_mulai" class="form-label">Jam Mulai</label>
                <input type="time" name="jam_mulai" id="jam_mulai"
                    value="{{ old('jam_mulai', $jadwalDokter->jam_mulai) }}"
                    class="form-control">
            </div>

            <div class="col-md-6">
                <label for="jam_selesai" class="form-label">Jam Selesai</label>
                <input type="time" name="jam_selesai" id="jam_selesai"
                    value="{{ old('jam_selesai', $jadwalDokter->jam_selesai) }}"
                    class="form-control">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan Perubahan
            </button>

            <a href="{{ route('admin.jadwal-dokter.index') }}" class="btn-custom btn-custom-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection