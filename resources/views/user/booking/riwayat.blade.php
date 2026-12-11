
@extends('layout.user')

@section('content')
<section class="probootstrap-section bg-light">
    <div class="container">

        <h2 class="mb-2">Riwayat Booking Saya</h2>
        <p class="text-muted mb-4">
            Berikut adalah daftar booking dokter yang telah kamu lakukan.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-success">
                            <tr>
                                <th>No.</th>
                                <th>Dokter</th>
                                <th>Spesialis</th>
                                <th>Jadwal</th>
                                <th>Tanggal Booking</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($dataBooking as $booking)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $booking->dokter->nama ?? '-' }}</td>
                                    <td>{{ $booking->dokter->spesialis ?? '-' }}</td>
                                    <td>
                                        {{ $booking->jadwalDokter->hari ?? '-' }}<br>
                                        {{ $booking->jadwalDokter->jam_mulai ?? '-' }}
                                        -
                                        {{ $booking->jadwalDokter->jam_selesai ?? '-' }}
                                    </td>
                                    <td>{{ $booking->tanggal_booking }}</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada riwayat booking.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <a href="{{ url('/') }}" class="btn btn-success">
                        Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>
@endsection
