<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sistem Pengumpulan Tugas')</title>

    <!-- Icons -->
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('template/assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('template/assets/img/favicon.png') }}">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />

    <!-- Icons -->
    <link href="{{ asset('template/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('template/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

    <!-- Material Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />

    <!-- CSS -->
    <link href="{{ asset('template/assets/css/material-dashboard.css?v=3.2.0') }}" rel="stylesheet" />
</head>

<body class="g-sidenav-show bg-gray-100">

{{-- ================= SIDEBAR ================= --}}
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-white my-2"
       id="sidenav-main">

    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-xl-none"
           id="iconSidenav"></i>

        <a class="navbar-brand px-4 py-3 m-0" href="{{ route('dashboard') }}">
            <img src="{{ asset('template/assets/img/logo-ct-dark.png') }}" width="26">
            <span class="ms-1 text-sm text-dark">KlassRoom</span>
        </a>
    </div>

    <hr class="horizontal dark mt-0 mb-2">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">

            {{-- DASHBOARD --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                   href="{{ route('dashboard') }}">
                    <i class="material-symbols-rounded opacity-5">dashboard</i>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            {{-- ADMIN --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('mapel.*') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                           href="{{ route('mapel.index') }}">
                            <i class="material-symbols-rounded opacity-5">menu_book</i>
                            <span class="nav-link-text ms-1">Kelola Mapel</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                           href="{{ route('admin.users.index') }}">
                            <i class="material-symbols-rounded opacity-5">manage_accounts</i>
                            <span class="nav-link-text ms-1">Kelola Pengguna</span>
                        </a>
                    </li>
                @endif
            @endauth

            {{-- GURU --}}
            @auth
                @if(auth()->user()->role === 'guru')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('guru.kelas.*') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                           href="{{ route('guru.kelas.index') }}">
                            <i class="material-symbols-rounded opacity-5">meeting_room</i>
                            <span class="nav-link-text ms-1">Kelas Saya</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('mapel.*') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                           href="{{ route('mapel.index') }}">
                            <i class="material-symbols-rounded opacity-5">school</i>
                            <span class="nav-link-text ms-1">Mapel Saya</span>
                        </a>
                    </li>
                @endif
            @endauth

            {{-- SISWA --}}
            @auth
                @if(auth()->user()->role === 'siswa')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswa.kelas.*') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                           href="{{ route('siswa.kelas.index') }}">
                            <i class="material-symbols-rounded opacity-5">class</i>
                            <span class="nav-link-text ms-1">Kelas Saya</span>
                        </a>
                    </li>
                @endif
            @endauth

            {{-- LOG TUGAS (Admin only) --}}
            @if(auth()->check() && auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('log-tugas.*') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                       href="{{ route('log-tugas.index') }}">
                        <i class="material-symbols-rounded opacity-5">assignment</i>
                        <span class="nav-link-text ms-1">Log Tugas</span>
                    </a>
                </li>
            @endif

        </ul>
    </div>
</aside>

{{-- ================= MAIN ================= --}}
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">

    {{-- TOP NAVBAR --}}
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl">
        <div class="container-fluid py-1 px-3">

            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                <li class="breadcrumb-item text-sm text-dark">Pages</li>
                <li class="breadcrumb-item text-sm text-dark active">@yield('title')</li>
            </ol>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item dropdown">
                    <a class="nav-link text-body p-0" href="#" data-bs-toggle="dropdown">
                        <i class="material-symbols-rounded">account_circle</i>
                        @auth
                            <span class="ms-1">{{ auth()->user()->name }}</span>
                        @endauth
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </nav>

    {{-- PAGE CONTENT --}}
    <div class="container-fluid py-4">
        @yield('content')
    </div>

</main>

{{-- JS --}}
<script src="{{ asset('template/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('template/assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('template/assets/js/material-dashboard.min.js?v=3.2.0') }}"></script>

@stack('scripts')

</body>
</html>