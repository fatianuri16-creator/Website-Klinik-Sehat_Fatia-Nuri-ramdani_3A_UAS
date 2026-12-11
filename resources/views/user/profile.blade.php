
@extends('layout.user')

@section('content')

<style>
    /* Mengatur tampilan kolom profil */
    .profile-card .form-control {
        color: #000000 !important;
        -webkit-text-fill-color: #000000 !important;
        background-color: #f1f3f5 !important;
        border: 1px solid #ced4da !important;
        opacity: 1 !important;
        font-size: 15px;
    }

    /* Mengatur warna label */
    .profile-card label {
        color: #000000 !important;
        font-weight: 500;
    }

    /* Mengatur judul informasi */
    .profile-card h5 {
        color: #14532d;
    }

    /* Mengatur teks nama pengguna */
    .profile-card h4 {
        color: #000000;
    }
</style>

<section class="probootstrap-section bg-light">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="bg-white p-4 rounded shadow-sm profile-card">

                    <!-- JUDUL -->
                    <h3 class="fw-bold mb-4" style="color: #14532d;">
                        My Account
                    </h3>

                    <!-- FOTO DAN NAMA USER -->
                    <div class="d-flex align-items-center mb-4">

                        @if ($user->foto)
                            <img src="{{ asset('storage/' . $user->foto) }}"
                                 alt="Foto Profil"
                                 width="100"
                                 height="100"
                                 class="rounded-circle me-3"
                                 style="object-fit: cover;">
                        @else
                            <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
                                 alt="Foto Profil"
                                 width="100"
                                 height="100"
                                 class="rounded-circle me-3"
                                 style="object-fit: cover;">
                        @endif

                        <div>
                            <h4>{{ $user->name }}</h4>
                            <p class="text-muted mb-0">
                                Pengunjung Klinik Sehat
                            </p>
                        </div>

                    </div>

                    <hr>

                    <!-- INFORMASI AKUN -->
                    <h5 class="fw-bold mb-3">Informasi Akun</h5>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $user->name }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               class="form-control"
                               value="{{ $user->email }}"
                               readonly>
                    </div>

                    <hr>

                    <!-- BIODATA PASIEN -->
                    <h5 class="fw-bold mb-3">Biodata Pasien</h5>

                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $user->pasien->nik ?? '-' }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $user->pasien->jenis_kelamin ?? '-' }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $user->pasien->tanggal_lahir ?? '-' }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control"
                                  rows="3"
                                  readonly>{{ $user->pasien->alamat ?? '-' }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $user->pasien->no_hp ?? '-' }}"
                               readonly>
                    </div>

                    <!-- TOMBOL EDIT PROFIL -->
                    <div class="mt-4">
                        <a href="{{ route('user.profile.edit') }}"
                           class="btn text-white"
                           style="background-color: #14532d;">
                            <i class="bi bi-pencil-square"></i>
                            Edit Profil
                        </a>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection
