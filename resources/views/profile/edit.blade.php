@extends('tampilan.app')
@section('title', 'Profil Saya')

@section('content')

    <section class="content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-md-4">

                    <div class="card card-primary card-outline">

                        <div class="card-body box-profile">

                            <div class="text-center">

                                @if (Auth::user()->foto_profil)
                                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}"
                                        class="profile-user-img img-fluid img-circle">
                                @else
                                    <img src="{{ asset('AdminLTE/dist/img/user2-160x160.jpg') }}"
                                        class="profile-user-img img-fluid img-circle">
                                @endif

                            </div>

                            <h3 class="profile-username text-center">{{ Auth::user()->nama_lengkap ?? Auth::user()->name }}
                            </h3>

                            <p class="text-muted text-center">{{ Auth::user()->jabatan ?? '-' }}</p>

                            <ul class="list-group list-group-unbordered mb-3">

                                <li class="list-group-item">
                                    <b>Role</b>
                                    <span class="float-right">
                                        @if (Auth::user()->role == 'admin')
                                            <span class="badge badge-success">Admin</span>
                                        @else
                                            <span class="badge badge-primary">User</span>
                                        @endif
                                    </span>
                                </li>

                                <li class="list-group-item">
                                    <b>Email</b>
                                    <span class="float-right">{{ Auth::user()->email }}</span>
                                </li>

                                <li class="list-group-item">
                                    <b>Status</b>
                                    <span class="float-right">
                                        @if (Auth::user()->status == 'Aktif')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Nonaktif</span>
                                        @endif
                                    </span>
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

                <div class="col-md-8">
                    
                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">
                                Informasi Profil
                            </h3>

                        </div>
@extends('tampilan.alert')
                        <div class="card-body">
                            @include('profile.partials.update-profile-information-form')

                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">
                                Ubah Password
                            </h3>

                        </div>

                        <div class="card-body">

                            @include('profile.partials.update-password-form')

                        </div>

                    </div>

                    <div class="card card-danger">

                        <div class="card-header">

                            <h3 class="card-title">
                                Hapus Akun
                            </h3>

                        </div>

                        <div class="card-body">

                            @include('profile.partials.delete-user-form')

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
