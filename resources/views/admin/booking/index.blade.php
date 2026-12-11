@extends('layout.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Data Booking</h3>
        <p class="text-muted">Kelola booking konsultasi dokter dari pengunjung Klinik Sehat.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-success">
                        <tr>
                            <th>No.</th>
                            <th>Nama Pasien</th>
                            <th>Nomor HP</th>
                            <th>Dokter</th>
                            <th>Jadwal Praktik</th>
                            <th>Tanggal Booking</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dataBooking as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $booking->nama_pasien }}</td>
                                <td>{{ $booking->no_hp }}</td>
                                <td>{{ $booking->dokter->nama ?? '-' }}</td>

                                <td>
                                    {{ $booking->jadwalDokter->hari ?? '-' }}<br>
                                    {{ $booking->jadwalDokter->jam_mulai ?? '-' }}
                                    -
                                    {{ $booking->jadwalDokter->jam_selesai ?? '-' }}
                                </td>

                                <td>{{ $booking->tanggal_booking }}</td>

                                <td>{{ $booking->keluhan ?? '-' }}</td>

                                <td>
                                    @if ($booking->status == 'Menunggu')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif ($booking->status == 'Dikonfirmasi')
                                        <span class="badge bg-success">
                                            Dikonfirmasi
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('admin.booking.updateStatus', $booking->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PUT')

                                        <select name="status" class="form-select form-select-sm mb-2">
                                            <option value="Menunggu"
                                                {{ $booking->status == 'Menunggu' ? 'selected' : '' }}>
                                                Menunggu
                                            </option>

                                            <option value="Dikonfirmasi"
                                                {{ $booking->status == 'Dikonfirmasi' ? 'selected' : '' }}>
                                                Dikonfirmasi
                                            </option>

                                            <option value="Ditolak"
                                                {{ $booking->status == 'Ditolak' ? 'selected' : '' }}>
                                                Ditolak
                                            </option>
                                        </select>

                                        <button type="submit" class="btn btn-success btn-sm w-100">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    Belum ada booking yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
