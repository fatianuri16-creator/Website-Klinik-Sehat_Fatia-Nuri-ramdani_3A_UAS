
@extends('layout.user')

@section('content')

<style>
    /* Warna tulisan dalam kolom */
    .profile-card .form-control {
        color: #000000 !important;
        -webkit-text-fill-color: #000000 !important;
        background-color: #f1f3f5 !important;
        border: 1px solid #ced4da !important;
        opacity: 1 !important;
        font-size: 15px;
    }

    /* Warna label */
    .profile-card label {
        color: #000000 !important;
        font-weight: 500;
    }

    /* Warna judul */
    .profile-card h5 {
        color: #14532d;
    }

    /* Warna placeholder */
    .profile-card .form-control::placeholder {
        color: #777777 !important;
        -webkit-text-fill-color: #777777 !important;
    }
</style>

<section class="probootstrap-section bg-light">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="bg-white p-4 rounded shadow-sm profile-card">

                    <h3 class="fw-bold mb-4" style="color: #14532d;">
                        Edit Profil
                    </h3>

                    <form action="{{ route('user.profile.update') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <!-- INFORMASI AKUN -->
                        <h5 class="fw-bold mb-3">Informasi Akun</h5>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}"
                                   required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}"
                                   required>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Profil</label>
                            <input type="file"
                                   name="foto"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png">
                            @error('foto')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr>

                        <!-- BIODATA PASIEN -->
                        <h5 class="fw-bold mb-3">Biodata Pasien</h5>

                        <div class="mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text"
                                   name="nik"
                                   class="form-control"
                                   value="{{ old('nik', $user->pasien->nik ?? '') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                    class="form-control"
                                    required>
                                <option value="">Pilih jenis kelamin</option>

                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $user->pasien->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $user->pasien->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date"
                                   name="tanggal_lahir"
                                   class="form-control"
                                   value="{{ old('tanggal_lahir', $user->pasien->tanggal_lahir ?? '') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      required>{{ old('alamat', $user->pasien->alamat ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ old('no_hp', $user->pasien->no_hp ?? '') }}"
                                   required>
                        </div>

                        <hr>

                        <!-- GANTI PASSWORD -->
                        <h5 class="fw-bold mb-3">Ganti Password</h5>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Kosongkan jika tidak ingin mengganti">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Masukkan ulang password baru">
                        </div>

                        <!-- TOMBOL -->
                        <div class="mt-4">
                            <button type="submit"
                                    class="btn text-white"
                                    style="background-color: #14532d;">
                                Simpan Perubahan
                            </button>

                            <button type="submit"
                                    class="btn text-white"
                                    style="background-color: #14532d;">
                                Batal
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection
