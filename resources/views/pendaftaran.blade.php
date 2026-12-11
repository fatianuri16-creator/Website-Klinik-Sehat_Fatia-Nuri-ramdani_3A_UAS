
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Klinik Sehat</title>

    <link rel="stylesheet" href="{{ asset('css/klinik.css')}}">
</head>
<body class="page-form">

<div class="container">
    <div class="form-card">

        <h3>Pendaftaran Klinik Sehat</h3>
        <p>Silakan lengkapi data diri Anda:</p>

        <form action="{{ route('pendaftaran.simpan') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap:</label>
                <input type="text" value="{{ Auth::user()->name }}" readonly>
            </div>

            <div class="form-group">
                <label for="nik">NIK:</label>
                <input type="text" id="nik" name="nik"
                    value="{{ old('nik') }}" required>
                @error('nik')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin:</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir:</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea id="alamat" name="alamat" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP:</label>
                <input type="tel" id="no_hp" name="no_hp" required>
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png">
            </div>

            <button type="submit">Daftar Sekarang</button>
        </form>

    </div>
</div>

</body>
</html>
