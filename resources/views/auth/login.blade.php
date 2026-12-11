
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klinik Sehat</title>

    <link rel="stylesheet" href="{{ asset('css/klinik.css') }}">
</head>
<body class="page-form">

<div class="container">
    <div class="form-card">

        <h3>Login Klinik Sehat</h3>
        <p>Silakan masuk menggunakan akun Anda:</p>
        @if (session('success'))
    <p style="color: green; text-align: center;">
        {{ session('success') }}
    </p>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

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

            <button type="submit"
                class="btn btn-sm px-3 py-1"
                style="background-color: #14532d; color: white; border: 1px solid #14532d;">
                Login
            </button>
        </form>

        <p style="text-align: center; margin-top: 15px;">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color: #14532d;">
                Daftar di sini
            </a>
        </p>

    </div>
</div>

</body>
</html>
