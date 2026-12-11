
@extends('layout.admin')

@section('title', 'Edit Dokter')
@section('subtitle', 'Ubah data dokter yang terdaftar di Klinik Sehat')

@section('content')
    <div class="text-start">
        <form action="{{ route('admin.dokter.update', $dokter->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.dokter._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Perbarui
                </button>

                <a href="{{ route('admin.dokter.index') }}"
                   class="btn-custom btn-custom-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>
@endsection
