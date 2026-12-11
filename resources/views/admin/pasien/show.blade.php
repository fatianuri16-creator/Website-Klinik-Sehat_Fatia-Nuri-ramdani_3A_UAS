
@extends('layout.admin')

@section('title', 'Detail Pasien')
@section('subtitle', 'Informasi lengkap pasien Klinik Sehat')

@section('content')

<div class="card p-4">
    <div class="row">

        <div class="col-md-4 text-center mb-3">
            @if ($pasien->foto)
                <img src="{{ asset('storage/' . $pasien->foto) }}"
                     alt="Foto Pasien"
                     class="img-fluid rounded"
                     style="max-width: 200px;">
            @else
                <i class="bi bi-person-circle" style="font-size: 120px;"></i>
            @endif
        </div>

        <div class="col-md-8">
            <h4>{{ $pasien->nama }}</h4>
            <hr>

            <p><strong>NIK:</strong> {{ $pasien->nik }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $pasien->jenis_kelamin }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ $pasien->tanggal_lahir }}</p>
            <p><strong>Nomor HP:</strong> {{ $pasien->no_hp }}</p>
            <p><strong>Alamat:</strong> {{ $pasien->alamat }}</p>

            <a href="{{ route('admin.pasien.index') }}"
               class="btn-custom btn-custom-secondary">
                Kembali
            </a>
        </div>

    </div>
</div>

@endsection
