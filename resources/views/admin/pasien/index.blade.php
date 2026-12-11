
@extends('layout.admin')

@section('title', 'Data Pasien')
@section('subtitle', 'Data-data pasien yang terdaftar di Klinik Sehat')

@section('content')

  {{-- Tombol Tambah Pasien --}}
  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.pasien.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Pasien
    </a>
  </div>

  {{-- Tabel Data Pasien --}}
  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Pasien</th>
            <th>NIK</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>No. HP</th>
            <th>Alamat</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>

        <tbody>
          @forelse ($dataPasien as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>

              <td>
                @if ($item->foto)
                  <img src="{{ asset('storage/' . $item->foto) }}"
                    alt="Foto {{ $item->nama }}"
                    width="45"
                    height="45"
                    style="object-fit: cover; border-radius: 50%;">
                @else
                  <i class="bi bi-person-circle fs-3"></i>
                @endif
              </td>

              <td class="table-product-name">{{ $item->nama }}</td>
              <td>{{ $item->nik }}</td>
              <td>{{ $item->jenis_kelamin }}</td>
              <td>{{ $item->tanggal_lahir }}</td>
              <td>{{ $item->no_hp }}</td>
              <td>{{ $item->alamat }}</td>

              <td>
                <div class="d-flex justify-content-center gap-2">

                  {{-- Tombol Detail --}}
                  <a href="{{ route('admin.pasien.show', $item->id) }}"
                    class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>

                  {{-- Tombol Edit --}}
                  <a href="{{ route('admin.pasien.edit', $item->id) }}"
                    class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>

                  {{-- Tombol Hapus --}}
                  <form action="{{ route('admin.pasien.destroy', $item->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">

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
              <td colspan="9" class="text-center">Belum ada pasien.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

@endsection
