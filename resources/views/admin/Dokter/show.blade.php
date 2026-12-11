
@extends('layout.admin')

@section('title', 'Detail Dokter')
@section('subtitle', 'Informasi lengkap dokter Klinik Sehat')

@section('content')

<div class="card p-4">
    <div class="row">

        <div class="col-md-4 text-center mb-3">
            @if ($dokter->foto)
                <img src="{{ asset('storage/' . $dokter->foto) }}"
                     alt="Foto Dokter"
                     class="img-fluid rounded"
                     style="max-width: 200px;">
            @else
                <i class="bi bi-person-circle" style="font-size: 120px;"></i>
            @endif
        </div>

        <div class="col-md-8">
            <h4>{{ $dokter->nama }}</h4>
            <hr>

            <p><strong>NIK:</strong> {{ $dokter->nik }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $dokter->jenis_kelamin }}</p>
            <p><strong>Spesialis:</strong> {{ $dokter->spesialis }}</p>
            <p><strong>Nomor HP:</strong> {{ $dokter->no_hp }}</p>
            <p><strong>Alamat:</strong> {{ $dokter->alamat }}</p>

            <a href="{{ route('admin.dokter.index') }}"
               class="btn-custom btn-custom-secondary">
                Kembali
            </a>
        </div>

    </div>
</div>

@endsection
