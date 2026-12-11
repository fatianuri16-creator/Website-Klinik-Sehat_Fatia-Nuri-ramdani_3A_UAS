
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Sehat</title>

    <link rel="stylesheet" href="{{ asset('assetsUser/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/open-iconic-bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">
</head>

<body>

   
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark probootstrap-navbar-dark"
     style="background: #14532d !important;">

    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Klinik Sehat
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#probootstrap-nav"
            aria-controls="probootstrap-nav"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="probootstrap-nav">

            <!-- MENU NAVIGASI -->   
            <ul class="navbar-nav ms-auto me-4">

                <li class="nav-item active">
                    <a href="{{ url('/') }}" class="nav-link">Beranda</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/#dokter-kami') }}" class="nav-link">Dokter</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/#jadwal-dokter') }}" class="nav-link">Jadwal Dokter</a>
                </li>

                @if (Auth::check() && Auth::user()->role == 'pengunjung')
                    <li class="nav-item">
                        <a href="{{ route('booking.riwayat') }}" class="nav-link">
                            Riwayat Booking
                        </a>
                    </li>
                @endif

            </ul>


            <!-- MENU AKUN -->
            <div class="d-flex align-items-center">

                @if (Auth::check())

                    <a href="{{ route('user.profile') }}"
                    class="text-white me-3"
                    style="text-decoration: none;">
                        Halo, {{ Auth::user()->name }} | My Account
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-light btn-sm px-2 py-1">
                            Logout
                        </button>
                    </form>

                @else

                    <a href="{{ route('login') }}"
                       class="btn btn-light btn-sm me-2 px-3 py-1">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-light btn-sm px-3 py-1">
                        Register
                    </a>

                @endif

            </div>
            <!-- AKHIR MENU AKUN -->

        </div>
    </div>
</nav>
<!-- AKHIR NAVBAR -->


    @yield('content')


    <script src="{{ asset('assetsUser/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsUser/js/custom.js') }}"></script>

</body>
</html>
