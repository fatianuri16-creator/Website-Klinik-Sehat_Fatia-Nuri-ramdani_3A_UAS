@extends('layout.admin')

@section('title', 'Data Jadwal Dokter')
@section('subtitle', 'Daftar jadwal praktik dokter di klinik sehat')

@section('content')
  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.jadwal-dokter.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Jadwal
    </a>
  </div>

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Dokter</th>
            <th>Spesialis</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($dataJadwalDokter as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->dokter->nama }}</td>
              <td>{{ $item->dokter->spesialis }}</td>
              <td>{{ $item->hari }}</td>
              <td>{{ $item->jam_mulai }}</td>
              <td>{{ $item->jam_selesai }}</td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.jadwal-dokter.show', $item->id) }}" class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                  <a href="{{ route('admin.jadwal-dokter.edit', $item->id) }}" class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.jadwal-dokter.destroy', $item->id) }}" method="POST"
                        onsubmit="return confirm('Hapus jadwal dokter ini?')">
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
              <td colspan="7" class="text-center">Belum ada jadwal dokter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection