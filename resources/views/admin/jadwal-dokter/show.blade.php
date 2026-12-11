@extends('layout.admin')
 
@section('title', 'Detail Jadwal Dokter')
@section('subtitle', 'Informasi lengkap jadwal praktik dokter')
 
@section('content')
  <div class="text-start">
    <h4 class="mb-3">{{ $jadwalDokter->dokter->nama }}</h4>
 
    <table class="table table-borderless" style="max-width: 560px;">
      <tr>
        <th style="width: 160px;">Spesialis</th>
        <td>{{ $jadwalDokter->dokter->spesialis}}</td>
      </tr>
      <tr>
        <th>Hari Praktik</th>
        <td>{{ $jadwalDokter->hari }}</td>
      </tr>
      <tr>
        <th>Jam Mulai</th>
        <td>{{ $jadwalDokter->jam_mulai }}</td>
      </tr>
      <tr>
        <th>Jam Selesai</th>
        <td>{{ $jadwalDokter->jam_selesai }}</td>
      </tr>
    </table>
      
    
    <div class="d-flex gap-2">
      <a href="{{ route('admin.jadwal-dokter.index') }}" class="btn-custom btn-custom-secondary">
        Kembali
      </a>
    </div>
  </div>
@endsection