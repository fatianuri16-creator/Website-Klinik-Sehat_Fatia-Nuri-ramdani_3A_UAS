@extends('layout.admin')

@section('title', 'Data Dokter')
@section('subtitle', 'Data-data dokter yang terdaftar di klinik sehat')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.dokter.create') }}" class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Tambah Dokter
    </a>
</div>

<div class="table-card-custom">
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Dokter</th>
                    <th>NIK</th>
                    <th>Jenis Kelamin</th>
                    <th>Spesialis</th>
                    <th>No.HP</th>
                    <th>Alamat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($dataDokter as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="table-product-name">{{ $item->nama }}</td>
                        <td>{{ $item->nik }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->spesialis }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->alamat }}</td>

                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <!-- Tombol Detail -->
                                <a href="{{ route('admin.dokter.show', $item->id) }}"
                                   class="btn-custom btn-custom-primary btn-custom-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>

                                <!-- Tombol Edit -->
                                <a href="{{ route('admin.dokter.edit', $item->id) }}"
                                   class="btn-custom btn-custom-warning btn-custom-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                 <!-- Tombol Hapus -->
                                <form action="{{ route('admin.dokter.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus data dokter ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada dokter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
