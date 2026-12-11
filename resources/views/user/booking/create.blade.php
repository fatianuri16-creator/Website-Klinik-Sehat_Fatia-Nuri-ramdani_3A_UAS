
@extends('layout.user')

@section('content')
<section class="probootstrap-section bg-light text-dark">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">

                        <h2 class="mb-2">Form Booking Dokter</h2>
                        <p class="text-muted mb-4">
                            Silakan lengkapi data berikut untuk melakukan pendaftaran konsultasi.
                        </p>

                        <div class="alert alert-success">
                            <strong>Dokter:</strong> {{ $dokter->nama }}<br>
                            <strong>Spesialis:</strong> {{ $dokter->spesialis }}
                        </div>

                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="dokter_id" value="{{ $dokter->id }}">

                            <div class="mb-3">
                                <label class="form-label">Nama Pasien</label>
                                <input type="text" name="nama_pasien"
                                    class="form-select text-dark"
                                    value="{{ old('nama_pasien', Auth::user()->name) }}"
                                    required>
                                @error('nama_pasien')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor HP</label>
                                <input type="text" name="no_hp"
                                    class="form-select text-dark"
                                    value="{{ old('no_hp') }}"
                                    placeholder="Masukkan nomor HP"
                                    required>
                                @error('no_hp')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilih Jadwal Praktik</label>
                                <select name="jadwal_dokter_id" class="form-select" required>
                                    <option value="">-- Pilih Jadwal --</option>

                                    @foreach ($dokter->jadwalDokter as $jadwal)
                                        <option value="{{ $jadwal->id }}"
                                            {{ old('jadwal_dokter_id') == $jadwal->id ? 'selected' : '' }}>
                                            {{ $jadwal->hari }} |
                                            {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jadwal_dokter_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Booking</label>
                                <input type="date" name="tanggal_booking"
                                    class="form-select text-dark"
                                    value="{{ old('tanggal_booking') }}"
                                    min="{{ date('Y-m-d') }}"
                                    required>
                                @error('tanggal_booking')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Keluhan</label>
                                <textarea name="keluhan" class="form-select text-dark"
                                    rows="3"
                                    placeholder="Tuliskan keluhan yang dirasakan">{{ old('keluhan') }}</textarea>
                                @error('keluhan')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('dokter.show', $dokter->id) }}"
                                    class="btn btn-success px-4">
                                    Kembali
                                </a>

                                <button type="submit" class="btn btn-success px-4">
                                    Kirim Booking
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
@endsection
