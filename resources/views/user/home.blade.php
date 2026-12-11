
@extends('layout.user')

@section('content')

<!-- BAGIAN HOME -->
<section class="probootstrap-cover"
    style="background-image: url('{{ asset('assetsUser/images/bg_1.jpg') }}');
           background-size: cover;
           background-position: center;
           min-height: 550px;
           display: flex;
           align-items: center;">

    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">

                <h1 class="text-white fw-bold"
					style="font-size: 42px; line-height: 1.3;">
                    Selamat Datang di Klinik Sehat
                </h1>

                <p class="text-white"
					style="font-size: 18px; line-height: 1.8;">
					Pelayanan kesehatan terbaik, nyaman, dan terpercaya
					untuk Anda dan keluarga.
				</p>
                
                <a href="{{ route('pendaftaran') }}"
                class="btn"
                style="background-color: #14532d;
                        color: white;
                        border-radius: 6px;
                        padding: 12px 25px;">
                    Daftar Sekarang
                </a>


            </div>
        </div>
    </div>

</section>


<!-- BAGIAN LAYANAN KLINIK -->
<section class="probootstrap-section bg-light">
    <div class="container">

        <div class="row justify-content-center mb-5">
            <div class="col-md-8 text-center">
                <h2 class="fw-bold" style="color: #14532d;">
                    Layanan Klinik Sehat
                </h2>

                <p>
                    Kami menyediakan pelayanan kesehatan untuk
                    membantu menjaga kesehatan Anda dan keluarga.
                </p>
            </div>
        </div>

        <div class="row">

            <div class="col-md-4 mb-4">
                <div class="bg-white p-4 text-center h-100">
                    <h4 style="color: #14532d;">Pelayanan Kesehatan</h4>
                    <p>
                        Memberikan pelayanan kesehatan yang nyaman
                        dan terpercaya bagi setiap pasien.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="bg-white p-4 text-center h-100">
                    <h4 style="color: #14532d;">Dokter Profesional</h4>
                    <p>
                        Ditangani oleh dokter yang siap membantu
                        kebutuhan kesehatan Anda.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="bg-white p-4 text-center h-100">
                    <h4 style="color: #14532d;">Jadwal Praktik</h4>
                    <p>
                        Lihat informasi jadwal praktik dokter
                        untuk merencanakan kunjungan Anda.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- BAGIAN PROFIL KLINIK -->
<section class="probootstrap-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6 mb-4">
                <img src="{{ asset('assetsUser/images/img_1.jpg') }}"
                     alt="Pelayanan Klinik Sehat"
                     class="img-fluid rounded shadow-sm">
            </div>

            <div class="col-md-6">
                <h2 class="fw-bold mb-3" style="color: #14532d;">
                    Tentang Klinik Sehat
                </h2>

                <p>
                    Klinik Sehat merupakan tempat pelayanan kesehatan
                    yang berkomitmen memberikan pelayanan terbaik
                    bagi masyarakat.
                </p>

                <p>
                    Kami mengutamakan kenyamanan pasien serta
                    menyediakan informasi dokter dan jadwal praktik
                    untuk memudahkan proses kunjungan.
                </p>

                <a href="{{ url('/pendaftaran') }}"
                   class="btn"
                   style="background-color: #14532d; color: white;">
                    Daftar Sekarang
                </a>
            </div>

        </div>
    </div>
</section>


<!-- BAGIAN DOKTER KAMI -->
<section class="probootstrap-section bg-light" id="dokter-kami">
    <div class="container">

        <div class="row justify-content-center mb-5">
            <div class="col-md-8 text-center">
                <h2 class="fw-bold" style="color: #14532d;">
                    Dokter Kami
                </h2>
                <p>
                    Kenali dokter profesional yang siap memberikan
                    pelayanan kesehatan untuk Anda.
                </p>
            </div>
        </div>

        <div class="row">
            @foreach ($dataDokter as $dokter)
                <div class="col-md-4 mb-4">
                    <div class="bg-white p-4 text-center h-100 shadow-sm rounded">

                        @if ($dokter->foto)
                            <img src="{{ asset('storage/' . $dokter->foto) }}"
                                 alt="{{ $dokter->nama }}"
                                 class="img-fluid rounded mb-3"
                                 style="width: 300px; height: 350px; object-fit: cover;">
                        @endif

                        <h4 class="fw-bold" style="color: #14532d;">
                            {{ $dokter->nama }}
                        </h4>
                        <p class="mb-0">
                            {{ $dokter->spesialis }}
                        </p>

                        <a href="{{ route('dokter.show', $dokter->id) }}"
                        class="btn mt-3 text-white"
                        style="background-color: #14532d; border-color: #14532d;">
                            Detail Dokter
                        </a>
                        
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>


<!-- BAGIAN JADWAL DOKTER -->
<section class="probootstrap-section" id="jadwal-dokter">
    <div class="container">

        <div class="row justify-content-center mb-5">
            <div class="col-md-8 text-center">
                <h2 class="fw-bold" style="color: #14532d;">
                    Jadwal Praktik Dokter
                </h2>

                <p>
                    Berikut informasi jadwal praktik dokter
                    di Klinik Sehat.
                </p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background-color: #14532d; color: white;">
                    <tr>
                        <th>No</th>
                        <th>Nama Dokter</th>
                        <th>Spesialisasi</th>
                        <th>Hari</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dataJadwalDokter as $jadwal)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $jadwal->dokter->nama ?? '-' }}</td>
                            <td>{{ $jadwal->dokter->spesialis ?? '-' }}</td>
                            <td>{{ $jadwal->hari }}</td>
                            <td>{{ $jadwal->jam_mulai }}</td>
                            <td>{{ $jadwal->jam_selesai }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada jadwal praktik dokter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- BAGIAN FOOTER -->
<footer style="background-color: #14532d; color: white; padding: 45px 0 20px;">

    <div class="container">
        <div class="row">

            <div class="col-md-5 mb-4">
                <h4 class="fw-bold">Klinik Sehat</h4>
                <p>
                    Memberikan pelayanan kesehatan yang nyaman,
                    terpercaya, dan terbaik untuk Anda dan keluarga.
                </p>
            </div>

            <div class="col-md-3 mb-4">
                <h5 class="fw-bold">Menu</h5>
                <p>Beranda</p>
                <p>Dokter</p>
                <p>Jadwal Dokter</p>
                <p>Pendaftaran</p>
            </div>

            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Informasi Klinik</h5>
                <p>Klinik Sehat</p>
                <p>Pelayanan kesehatan untuk Anda dan keluarga.</p>
            </div>

        </div>

        <hr style="border-color: rgba(255,255,255,0.3);">

        <div class="text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} Klinik Sehat. All Rights Reserved.
            </p>
        </div>

    </div>
</footer>
<!-- AKHIR FOOTER -->

@endsection

