<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('component.head')
    <title>@yield('title', 'Elshaddai LMS')</title>
    @stack('styles')
</head>

<body class="g-sidenav-show bg-gray-100">
    <div class="page-loading-overlay" id="pageLoadingOverlay" style="display: none;" aria-live="polite" aria-label="Memuat halaman">
        <div class="page-loading-card">
            <div class="page-loading-logo-wrap">
                <span class="page-loading-ring"></span>
                <img src="{{ asset('img/logoEquip_trans.png') }}" alt="Equip Discipleship" class="page-loading-logo">
            </div>
            <span class="page-loading-text">Memuat...</span>
        </div>
    </div>
    @include('component.sidebar')

    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
        <!-- Navbar with hamburger menu for mobile -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl app-topbar" id="navbarBlur"
            navbar-scroll="true">
            <div class="container-fluid py-1 px-3">
                <div class="mobile-topbar-content">
                    <a href="javascript:;" class="mobile-topbar-menu" id="mobileNavbarSidenav" aria-label="Buka menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </a>
                    <div class="mobile-topbar-title">
                        <span>
                            @if(isset($kelas))
                                {{ request()->routeIs('kelas.belajar') ? 'Belajar' : 'Detail Kelas' }}
                            @elseif(request()->routeIs('profile.*'))
                                Profil
                            @else
                                @yield('title', 'Dashboard')
                            @endif
                        </span>
                        <strong>
                            @if(isset($kelas))
                                {{ $kelas->nama_kelas }}
                            @elseif(request()->routeIs('profile.*'))
                                {{ auth()->user()->nama_lengkap }}
                            @else
                                @yield('title', 'Dashboard')
                            @endif
                        </strong>
                    </div>
                    @auth
                    <form method="POST" action="{{ route('logout') }}" class="mobile-topbar-logout">
                        @csrf
                        <button type="submit" aria-label="Keluar" title="Keluar">
                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                        </button>
                    </form>
                    @endauth
                </div>

                <nav class="desktop-page-breadcrumb" aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm">
                            <a class="opacity-5 text-dark" href="{{ url('/dashboard') }}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
                            @yield('title', 'Dashboard')
                        </li>
                    </ol>
                    <h6 class="font-weight-bolder mb-0">@yield('title', 'Dashboard')</h6>
                </nav>
                <div class="ms-auto d-xl-none">
                    <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </div>

                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4 justify-content-end" id="navbar">
                    <ul class="navbar-nav justify-content-end">
                        @auth
                        <li class="nav-item d-flex align-items-center pe-4 dropdown">
                            <a href="{{ route('profile.edit') }}" class="nav-link text-body p-0" id="dropdownMenuButton"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex flex-column text-end me-3 d-none d-sm-flex"
                                        style="line-height: 1.2;">
                                        <span class="text-sm font-weight-bold text-dark">{{ auth()->user()->nama_lengkap
                                            }}</span>
                                        <div class="d-flex align-items-center justify-content-end mt-1">
                                            @php
                                            $uStat = strtolower(auth()->user()->status_user);
                                            $dcCol = str_contains($uStat, 'dm') ? 'danger' : (str_contains($uStat,
                                            'core') ? 'warning' : 'dark');
                                            $eqCol = 'secondary';
                                            switch(auth()->user()->equip_status) {
                                            case 'Volunteer': $eqCol = 'primary'; break;
                                            case 'Grow': $eqCol = 'info'; break;
                                            case 'Plant': $eqCol = 'success'; break;
                                            }
                                            $c_sUser = auth()->user()->status_user == 'Disciple Maker' ? 'DM' :
                                            (auth()->user()->status_user == 'Core Team' ? 'Core Team' :
                                            auth()->user()->status_user);
                                            @endphp
                                            <span class="badge bg-gradient-{{ $dcCol }} px-2 py-1 me-1"
                                                style="font-size: 0.65rem;">{{ $c_sUser }}</span>
                                            <span class="badge bg-gradient-{{ $eqCol }} px-2 py-1"
                                                style="font-size: 0.65rem;">{{ auth()->user()->equip_status }}</span>
                                        </div>
                                    </div>
                                    <div
                                        class="avatar avatar-sm bg-gradient-dark rounded-circle shadow-sm d-flex align-items-center justify-content-center text-white">
                                        <i class="fas fa-user-astronaut"></i>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @endauth

                        <li class="nav-item d-flex align-items-center pe-2 legacy-header-logout">
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <a href="javascript:;" onclick="document.getElementById('logout-form').submit();"
                                    class="nav-link text-body font-weight-bold px-0 d-flex align-items-center">
                                    <i class="fas fa-sign-out-alt me-sm-1 text-danger"></i>
                                    <span class="d-sm-inline d-none text-danger">Logout</span>
                                </a>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->

        <!-- Compatibility for Both Breeze Component and Classic Yield -->
        @if(isset($slot))
        {{ $slot }}
        @else
        @yield('content')
        @endif

        @include('component.footer')
    </main>

    @include('component.side-nav')

    @auth
    <nav class="mobile-bottom-nav" aria-label="Navigasi utama">
        <a href="{{ route('dashboard') }}" class="mobile-bottom-nav__item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
            <i class="fas fa-home" aria-hidden="true"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('kelas.index') }}" class="mobile-bottom-nav__item {{ request()->routeIs('kelas.*') ? 'is-active' : '' }}">
            <i class="fas fa-book-open" aria-hidden="true"></i>
            <span>Kelas</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="mobile-bottom-nav__item {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
            <i class="fas fa-user" aria-hidden="true"></i>
            <span>Profil</span>
        </a>
    </nav>
    @endauth

    <!--   Core JS Files   -->
    <script src="{{ asset('js/core/popper.min.js') }}"></script>
    <script src="{{ asset('js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="{{ asset('js/plugins/chartjs.min.js') }}"></script>

    @stack('scripts')

    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('js/soft-ui-dashboard.js?v=1.0.3') }}"></script>
    <script>
        const mobileNavbarSidenav = document.getElementById('mobileNavbarSidenav');
        const desktopNavbarSidenav = document.getElementById('iconNavbarSidenav');

        if (mobileNavbarSidenav && desktopNavbarSidenav) {
            mobileNavbarSidenav.addEventListener('click', function () {
                desktopNavbarSidenav.click();
            });
        }
    </script>
    <script>
        (function () {
            const pageLoadingOverlay = document.getElementById('pageLoadingOverlay');
            let isNavigating = false;

            if (!pageLoadingOverlay) return;

            const showPageLoader = function () {
                if (isNavigating) return;
                isNavigating = true;
                pageLoadingOverlay.style.display = 'flex';
                pageLoadingOverlay.classList.add('is-visible');
            };

            document.addEventListener('click', function (event) {
                const link = event.target.closest('a');

                if (!link || event.defaultPrevented || event.button !== 0) return;
                if (link.target === '_blank' || link.hasAttribute('download')) return;
                if (link.getAttribute('href')?.startsWith('#')) return;
                if (link.getAttribute('href')?.startsWith('javascript:')) return;

                const destination = new URL(link.href, window.location.href);
                if (destination.origin !== window.location.origin) return;
                if (destination.href === window.location.href) return;

                showPageLoader();
            });

            document.addEventListener('submit', function (event) {
                if (event.defaultPrevented) return;
                showPageLoader();
            });

            window.addEventListener('pageshow', function () {
                isNavigating = false;
                pageLoadingOverlay.classList.remove('is-visible');
                pageLoadingOverlay.style.display = 'none';
            });
        })();
    </script>
</body>

</html>
