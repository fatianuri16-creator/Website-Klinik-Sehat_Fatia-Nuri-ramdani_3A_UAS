@extends('layout.user')

@section('content')

<section class="probootstrap-section bg-light">
    <div class="container">

        <h2 class="mb-4">Detail Dokter</h2>

        <!-- PROFIL DOKTER -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center">

                    <div class="col-md-5 text-center mb-3 mb-md-0">
                        @if ($dokter->foto)
                            <img src="{{ asset('storage/' . $dokter->foto) }}"
                                 alt="{{ $dokter->nama }}"
                                 class="img-fluid rounded"
                                 style="width: 300px; height: 350px; object-fit: cover;">
                        @endif
                    </div>

                    <div class="col-md-7">
                        <h3>{{ $dokter->nama }}</h3>

                        <p class="text-success fw-bold">
                            {{ $dokter->spesialis }}
                        </p>

                        <p>Jenis Kelamin: {{ $dokter->jenis_kelamin }}</p>
                        <p>Alamat: {{ $dokter->alamat }}</p>
                        <p>Nomor HP: {{ $dokter->no_hp }}</p>
                    </div>

                </div>
            </div>
        </div>

        <!-- JADWAL PRAKTIK -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h4 class="mb-3">Jadwal Praktik</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-success">
                            <tr>
                                <th>Hari</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($dataJadwalDokter as $jadwal)
                                <tr>
                                    <td>{{ $jadwal->hari }}</td>
                                    <td>{{ $jadwal->jam_mulai }}</td>
                                    <td>{{ $jadwal->jam_selesai }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        Belum ada jadwal praktik.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('booking.create', $dokter->id) }}"
                        class="btn px-4 py-2 text-white"
                        style="background-color: #14532d; border-color: #14532d;">
                        <i class="bi bi-calendar-check me-2"></i>
                        Daftar Sekarang
                    </a>
                </div>


            </div>
        </div>

    </div>
</section>

@endsection