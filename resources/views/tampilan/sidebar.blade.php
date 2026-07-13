<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- Brand Logo --}}
    <a href="{{ Auth::user()->role == 'admin' ? route('dashboard') : route('user.dashboard') }}" class="brand-link">

        <img src="{{ asset('AdminLTE/dist/img/AdminLTELogo.png') }}" alt="Logo"
            class="brand-image img-circle elevation-3" style="opacity:.8">

        <span class="brand-text font-weight-light">
            <strong>N5</strong>-QRSign
        </span>

    </a>

    <div class="sidebar">

        {{-- User --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">

                @if (Auth::user()->foto_profil)
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" class="img-circle elevation-2"
                        style="width:35px;height:35px;object-fit:cover;">
                @else
                    <img src="{{ asset('AdminLTE/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2"
                        style="width:35px;height:35px;object-fit:cover;">
                @endif

            </div>

            <div class="info">

                <a href="{{ route('profile.edit') }}" class="d-block">
                    {{ Auth::user()->name }}
                </a>

                <span class="badge badge-success">
                    {{ ucfirst(Auth::user()->role) }}
                </span>

            </div>

        </div>

        {{-- Search --}}
        <div class="form-inline">

            <div class="input-group" data-widget="sidebar-search">

                <input class="form-control form-control-sidebar" type="search" placeholder="Search">

                <div class="input-group-append">

                    <button class="btn btn-sidebar">
                        <i class="fas fa-search"></i>
                    </button>

                </div>

            </div>

        </div>

        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                <li class="nav-header">
                    MENU UTAMA
                </li>

                {{-- Dashboard --}}
                @if (Auth::user()->role == 'admin')
                    <li class="nav-item">

                        <a href="{{ route('dashboard') }}"
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-tachometer-alt"></i>

                            <p>Dashboard</p>

                        </a>

                    </li>
                @else
                    <li class="nav-item">

                        <a href="{{ route('user.dashboard') }}"
                            class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-tachometer-alt"></i>

                            <p>Dashboard</p>

                        </a>

                    </li>
                @endif
                {{-- ========================= --}}
                {{-- MENU ADMIN --}}
                {{-- ========================= --}}
                @if (Auth::user()->role == 'admin')
                    {{-- Data User --}}
                    <li class="nav-item">

                        <a href="{{ route('user.index') }}"
                            class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-users"></i>

                            <p>Data User</p>

                        </a>

                    </li>

                    {{-- Dokumen --}}
                    <li class="nav-item">

                        <a href="{{ route('dokumen.index') }}"
                            class="nav-link {{ request()->routeIs('dokumen.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-file-signature"></i>

                            <p>Data Dokumen</p>

                        </a>

                    </li>

                    {{-- SK Legalitas --}}
                    <li class="nav-item">

                        <a href="{{ route('sklegalitas.index') }}"
                            class="nav-link {{ request()->routeIs('sklegalitas.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-book"></i>

                            <p>SK Legalitas</p>

                        </a>

                    </li>

                    {{-- Setting --}}
                    <li class="nav-item">

                        <a href="{{ route('setting.edit') }}"
                            class="nav-link {{ request()->routeIs('setting.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-cogs"></i>

                            <p>Setting Aplikasi</p>

                        </a>

                    </li>
                @endif


                {{-- ========================= --}}
                {{-- MENU USER --}}
                {{-- ========================= --}}
                @if (Auth::user()->role == 'user')
                    <li class="nav-item">

                        <a href="{{ route('dokumen.index') }}"
                            class="nav-link {{ request()->routeIs('dokumen.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-file-signature"></i>

                            <p>Dokumen Saya</p>

                        </a>

                    </li>
                @endif
                {{-- ====================================== --}}
                {{-- PENGATURAN --}}
                {{-- ====================================== --}}
                <li class="nav-header">
                    PENGATURAN
                </li>

                {{-- Profil Saya --}}
                <li class="nav-item">

                    <a href="{{ route('profile.edit') }}"
                        class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-user-circle"></i>

                        <p>Profil Saya</p>

                    </a>

                </li>

                {{-- Logout --}}
                <li class="nav-item">

                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <a href="#" class="nav-link text-danger"
                            onclick="event.preventDefault(); this.closest('form').submit();">

                            <i class="nav-icon fas fa-sign-out-alt"></i>

                            <p>Logout</p>

                        </a>

                    </form>

                </li>

                <li class="nav-header"></li>

                <li class="nav-item text-center mb-3">

                    <small class="text-muted">
                        Version 1.0.0
                    </small>

                </li>

            </ul>

        </nav>

    </div>

</aside>
