@extends('layout.admin')

@section('title', 'My Account')
@section('subtitle', 'Informasi akun administrator')

@section('content')

<div class="card p-4">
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
            <p class="text-muted mb-0">Administrator</p>
        </div>
    </div>

    <hr>

    <h5>Informasi Akun</h5>

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control"
               value="{{ $user->name }}" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control"
               value="{{ $user->email }}" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Role</label>
        <input type="text" class="form-control"
               value="{{ $user->role }}" readonly>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('user.profile.edit') }}"
        class="btn text-white"
        style="background-color: #14532d;">
    <i class="bi bi-pencil-square"></i>
    Edit Profil
    </a>
</div>

@endsection