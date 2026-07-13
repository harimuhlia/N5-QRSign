@extends('tampilan.app')
@section('title', 'Dashboard Admin')

@section('content')

    <div class="content-header">
        <div class="container-fluid">
        </div>
    </div>

    <section class="content">

        <div class="container-fluid">

            <div class="alert alert-success shadow-sm">

                <h5 class="mb-1">
                    <i class="fas fa-user-shield mr-2"></i>
                    Selamat Datang,
                    <strong>{{ auth()->user()->name }}</strong>
                </h5>

                Anda login sebagai <strong>Administrator</strong>.
                Kelola seluruh data aplikasi melalui dashboard ini.

            </div>

            <div class="row">

                {{-- Total User --}}
                <div class="col-lg-3 col-6">

                    <div class="small-box bg-primary">

                        <div class="inner">

                            <h3>{{ $totalUser }}</h3>

                            <p>Total User</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>

                        <a href="{{ route('user.index') }}" class="small-box-footer">

                            Lihat Data
                            <i class="fas fa-arrow-circle-right"></i>

                        </a>

                    </div>

                </div>

                {{-- Total Dokumen --}}
                <div class="col-lg-3 col-6">

                    <div class="small-box bg-success">

                        <div class="inner">

                            <h3>{{ $totalDokumen }}</h3>

                            <p>Total Dokumen</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-file-signature"></i>
                        </div>

                        <a href="{{ route('dokumen.index') }}" class="small-box-footer">

                            Lihat Data
                            <i class="fas fa-arrow-circle-right"></i>

                        </a>

                    </div>

                </div>

                {{-- QR Code --}}
                <div class="col-lg-3 col-6">

                    <div class="small-box bg-info">

                        <div class="inner">

                            <h3>{{ $totalBarcode }}</h3>

                            <p>QR Code Dibuat</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-qrcode"></i>
                        </div>

                        <a href="{{ route('dokumen.index') }}" class="small-box-footer">

                            Lihat Dokumen
                            <i class="fas fa-arrow-circle-right"></i>

                        </a>

                    </div>

                </div>

                {{-- Draft --}}
                <div class="col-lg-3 col-6">

                    <div class="small-box bg-warning">

                        <div class="inner">

                            <h3>{{ $totalDraft }}</h3>

                            <p>Dokumen Draft</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-edit"></i>
                        </div>

                        <a href="{{ route('dokumen.index') }}" class="small-box-footer">

                            Lihat Draft
                            <i class="fas fa-arrow-circle-right"></i>

                        </a>

                    </div>

                </div>

            </div>
            <div class="row">

                {{-- Dokumen Terbaru --}}
                <div class="col-lg-8">

                    <div class="card card-outline card-success">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-file-alt mr-2"></i>

                                5 Dokumen Terbaru

                            </h3>

                            <div class="card-tools">

                                <a href="{{ route('dokumen.index') }}" class="btn btn-sm btn-success">

                                    <i class="fas fa-eye"></i>
                                    Lihat Semua

                                </a>

                            </div>

                        </div>

                        <div class="card-body table-responsive p-0">

                            <table class="table table-hover text-nowrap">

                                <thead>

                                    <tr>

                                        <th width="5%">No</th>
                                        <th>Nomor Dokumen</th>
                                        <th>Judul</th>
                                        <th>Pemilik</th>
                                        <th>Status</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($dokumenTerbaru as $item)
                                        <tr>

                                            <td>{{ $loop->iteration }}</td>

                                            <td>{{ $item->nomor_dokumen }}</td>

                                            <td>{{ $item->judul }}</td>

                                            <td>{{ $item->user->name ?? '-' }}</td>

                                            <td>

                                                @if ($item->status == 'Draft')
                                                    <span class="badge badge-warning">
                                                        Draft
                                                    </span>
                                                @elseif($item->status == 'Aktif')
                                                    <span class="badge badge-success">
                                                        Aktif
                                                    </span>
                                                @else
                                                    <span class="badge badge-info">
                                                        {{ $item->status }}
                                                    </span>
                                                @endif

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="5" class="text-center text-muted">

                                                Belum ada data dokumen.

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                {{-- Quick Menu --}}
                <div class="col-lg-4">

                    <div class="card card-outline card-primary">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-bolt mr-2"></i>

                                Quick Menu

                            </h3>

                        </div>

                        <div class="card-body">

                            <a href="{{ route('user.create') }}" class="btn btn-primary btn-block mb-3">

                                <i class="fas fa-user-plus mr-2"></i>

                                Tambah User

                            </a>

                            <a href="{{ route('dokumen.create') }}" class="btn btn-success btn-block mb-3">

                                <i class="fas fa-file-medical mr-2"></i>

                                Tambah Dokumen

                            </a>

                            <a href="{{ route('setting.edit') }}" class="btn btn-warning btn-block mb-3">

                                <i class="fas fa-cogs mr-2"></i>

                                Setting Aplikasi

                            </a>

                            <a href="{{ route('sklegalitas.index') }}" class="btn btn-info btn-block">

                                <i class="fas fa-book mr-2"></i>

                                SK Legalitas

                            </a>

                        </div>

                    </div>

                </div>

            </div>
            <div class="row">

                {{-- User Terbaru --}}
                <div class="col-lg-8">

                    <div class="card card-outline card-primary">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-users mr-2"></i>

                                5 User Terbaru

                            </h3>

                            <div class="card-tools">

                                <a href="{{ route('user.index') }}" class="btn btn-sm btn-primary">

                                    <i class="fas fa-eye"></i>
                                    Lihat Semua

                                </a>

                            </div>

                        </div>

                        <div class="card-body table-responsive p-0">

                            <table class="table table-hover">

                                <thead>

                                    <tr>

                                        <th width="5%">No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($userTerbaru as $item)
                                        <tr>

                                            <td>{{ $loop->iteration }}</td>

                                            <td>{{ $item->name }}</td>

                                            <td>{{ $item->email }}</td>

                                            <td>

                                                @if ($item->role == 'admin')
                                                    <span class="badge badge-danger">
                                                        Admin
                                                    </span>
                                                @else
                                                    <span class="badge badge-success">
                                                        User
                                                    </span>
                                                @endif

                                            </td>

                                            <td>

                                                @if ($item->status == 'Aktif')
                                                    <span class="badge badge-primary">
                                                        Aktif
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary">
                                                        Nonaktif
                                                    </span>
                                                @endif

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="5" class="text-center text-muted">

                                                Belum ada data user.

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                {{-- Informasi Sistem --}}
                <div class="col-lg-4">

                    <div class="card card-outline card-secondary">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-info-circle mr-2"></i>

                                Informasi Sistem

                            </h3>

                        </div>

                        <div class="card-body">

                            <table class="table table-sm table-borderless mb-0">

                                <tr>
                                    <th width="45%">Aplikasi</th>
                                    <td>{{ $setting->nama_aplikasi ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Instansi</th>
                                    <td>{{ $setting->nama_instansi ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Website</th>
                                    <td>{{ $setting->website ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Laravel</th>
                                    <td>{{ app()->version() }}</td>
                                </tr>

                                <tr>
                                    <th>PHP</th>
                                    <td>{{ PHP_VERSION }}</td>
                                </tr>

                                <tr>
                                    <th>Server Time</th>
                                    <td>{{ now()->format('d-m-Y H:i') }}</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
