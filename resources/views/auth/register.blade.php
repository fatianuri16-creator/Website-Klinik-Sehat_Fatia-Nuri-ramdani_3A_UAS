
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Klinik Sehat</title>

    <link rel="stylesheet" href="{{ asset('css/klinik.css') }}">
</head>
<body class="page-form">

<div class="container">
    <div class="form-card">

        <h3>Daftar Akun Klinik Sehat</h3>
        <p>Silakan isi formulir untuk membuat akun:</p>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap:</label>
                <input type="text" id="name" name="name"
                    placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email"
                    placeholder="Masukkan email" required>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password"
                    placeholder="Masukkan password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password:</label>
                <input type="password" id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password" required>
            </div>

            <button type="submit"
                class="btn btn-sm px-3 py-1"
                style="background-color: #14532d; color: white; border: 1px solid #14532d;">
                Register
            </button>

        </form>

        <p style="text-align: center; margin-top: 15px;">
            Sudah punya akun?
           <a href="{{ route('login') }}" style="color: #14532d;">Login di sini</a>
        </p>

    </div>
</div>

</body>
</html>
