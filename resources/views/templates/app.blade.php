<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/thumb/0/07/Coat_of_Arms_of_Malang_%281921%29.svg/960px-Coat_of_Arms_of_Malang_%281921%29.svg.png" type="image/x-icon">
    <title>Pajak Kendaraan Bermotor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .alert-top-right {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
            min-width: 250px;
        }
    </style>
        @stack('style')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <!-- Container wrapper -->
        <div class="container">
            <!-- Navbar brand -->
            <a class="navbar-brand me-2" href="{{ route('home') }}">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/07/Coat_of_Arms_of_Malang_%281921%29.svg/960px-Coat_of_Arms_of_Malang_%281921%29.svg.png"" height="16"
                    alt="logo" loading="lazy" style="margin-top: -1px;" />
            </a>

            <!-- Toggle button -->
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarButtonsExample"
                aria-controls="navbarButtonsExample" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Collapsible wrapper -->
            <div class="collapse navbar-collapse" id="navbarButtonsExample">
                <!-- Left links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('admin.dashboard')}}">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                <a
                data-mdb-dropdown-init
                class="nav-link dropdown-toggle"
                href="#"
                id="navbarDropdownMenuLink"
                role="button"
                aria-expanded="false"
                >
                    Data Master
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <li>
                    <a class="dropdown-item" href="{{route('admin.taxusers.index')}}">Data pajak pengguna</a>
                </li>

                <li>
                    <a class="dropdown-item" href="{{route('admin.staffs.index')}}">Data petugas</a>
                </li>
                </ul>
            </li>
                    @elseif (Auth::check() && Auth::user()->role === 'staff')
                    <li class="nav-item">
                        <a class="nav-link" href="#">Data transaksi pajak</a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="#">Promo</a>
                    </li> --}}
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home.owners.tax') }}">Info pajak kendaraan</a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="#">Tiket</a>
                    </li> --}}
                    @endif
                </ul>
                <!-- Left links -->

                <div class="d-flex align-items-center">
                    {{-- Auth::check() = ngecek sudah login/blm --}}
                    @if (Auth::check())
                        <a href="{{route('logout')}}" class="btn btn-danger">Log out</a>
                    @else
                    <a href="{{ route ('login') }}" type="button" class="btn btn-link px-3 me-2">
                     Login
                    </a>
                    <a href="{{ route ('signup') }}" type="button" class="btn btn-primary me-3">
                        Sign up
                    </a>
                    @endif
                </div>
            </div>
            <!-- Collapsible wrapper -->
        </div>
        <!-- Container wrapper -->
    </nav>
    <!-- Navbar -->

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    {{-- konten dinamis JavaScript --}}
    @stack('script')
</body>
