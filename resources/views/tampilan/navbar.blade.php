<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- Left navbar -->
    <ul class="navbar-nav">

        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">

            @if (Auth::user()->role == 'admin')
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Home
                </a>
            @else
                <a href="{{ route('user.dashboard') }}"
                    class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    Home
                </a>
            @endif

        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">
                Contact
            </a>
        </li>

    </ul>

    <!-- Right navbar -->
    <ul class="navbar-nav ml-auto align-items-center">

        <li class="nav-item mr-3">

            @if (Auth::user()->role == 'admin')
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('AdminLTE/dist/img/logoperpus.png') }}" alt="Logo Aplikasi"
                        style="height:40px;width:auto;">
                </a>
            @else
                <a href="{{ route('user.dashboard') }}">
                    <img src="{{ asset('AdminLTE/dist/img/logoperpus.png') }}" alt="Logo Aplikasi"
                        style="height:40px;width:auto;">
                </a>
            @endif

        </li>

        <li class="nav-item">

            <a class="nav-link" data-widget="fullscreen" href="#" role="button">

                <i class="fas fa-expand-arrows-alt"></i>

            </a>

        </li>

    </ul>

</nav>
