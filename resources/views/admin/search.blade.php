
@extends('layout.admin')

@section('title', 'Hasil Pencarian')
@section('subtitle', 'Temukan data pasien, dokter, jadwal, dan booking.')

@section('content')

<div class="card border-0 shadow-sm p-4">

    <h5 class="mb-2">Hasil pencarian: "{{ $keyword }}"</h5>

    <p class="text-muted">
        Pasien: {{ $pasien->count() }} |
        Dokter: {{ $dokter->count() }} |
        Jadwal: {{ $jadwal->count() }} |
        Booking: {{ $booking->count() }}
    </p>

    <hr>

    <h5>Data Pasien</h5>
    @forelse ($pasien as $item)
        <div class="border rounded p-3 mb-2">
            <strong>{{ $item->nama }}</strong><br>
            <small>NIK: {{ $item->nik }}</small><br>
            <a href="{{ route('admin.pasien.show', $item->id) }}">
                Lihat detail pasien
            </a>
        </div>
    @empty
        <p class="text-muted">Tidak ada pasien ditemukan.</p>
    @endforelse

    <hr>

    <h5>Data Dokter</h5>
    @forelse ($dokter as $item)
        <div class="border rounded p-3 mb-2">
            <strong>{{ $item->nama }}</strong><br>
            <small>Spesialis: {{ $item->spesialis }}</small><br>
            <a href="{{ route('admin.dokter.show', $item->id) }}">
                Lihat detail dokter
            </a>
        </div>
    @empty
        <p class="text-muted">Tidak ada dokter ditemukan.</p>
    @endforelse

    <hr>

    <h5>Jadwal Dokter</h5>
    @forelse ($jadwal as $item)
        <div class="border rounded p-3 mb-2">
            <strong>{{ $item->dokter->nama ?? 'Dokter tidak tersedia' }}</strong><br>
            <small>
                {{ $item->hari }} |
                {{ $item->jam_mulai }} - {{ $item->jam_selesai }}
            </small><br>
            <a href="{{ route('admin.jadwal-dokter.show', $item->id) }}">
                Lihat detail jadwal
            </a>
        </div>
    @empty
        <p class="text-muted">Tidak ada jadwal ditemukan.</p>
    @endforelse

    <hr>

    <h5>Data Booking</h5>
    @forelse ($booking as $item)
        <div class="border rounded p-3 mb-2">
            <strong>{{ $item->nama_pasien }}</strong><br>
            <small>
                Dokter: {{ $item->dokter->nama ?? '-' }}<br>
                Tanggal: {{ $item->tanggal_booking }}<br>
                Status: {{ $item->status }}
            </small><br>
            <a href="{{ route('admin.booking.index') }}">
                Lihat daftar booking
            </a>
        </div>
    @empty
        <p class="text-muted">Tidak ada booking ditemukan.</p>
    @endforelse

</div>

@endsection
