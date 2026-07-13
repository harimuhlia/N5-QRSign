@extends('tampilan.app')

@section('title', 'Dashboard User')

@section('content')

    <div class="content-header">
        <div class="container-fluid">

            <section class="content">

                <div class="container-fluid">

                    <div class="alert alert-success">

                        <h5>
                            <i class="icon fas fa-user-circle"></i>
                            Selamat Datang,
                            <strong>{{ auth()->user()->name }}</strong>
                        </h5>

                        Silakan kelola dokumen digital Anda melalui menu
                        <strong>Dokumen Saya</strong>.

                    </div>

                    <div class="row">

                        <div class="col-lg-3 col-6">

                            <div class="small-box bg-primary">

                                <div class="inner">
                                    <h3>{{ $totalDokumen }}</h3>
                                    <p>Total Dokumen</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>

                            </div>

                        </div>

                        <div class="col-lg-3 col-6">

                            <div class="small-box bg-warning">

                                <div class="inner">
                                    <h3>{{ $draft }}</h3>
                                    <p>Draft</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-edit"></i>
                                </div>

                            </div>

                        </div>

                        <div class="col-lg-3 col-6">

                            <div class="small-box bg-info">

                                <div class="inner">
                                    <h3>{{ $menunggu }}</h3>
                                    <p>Menunggu</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>

                            </div>

                        </div>

                        <div class="col-lg-3 col-6">

                            <div class="small-box bg-success">

                                <div class="inner">
                                    <h3>{{ $aktif }}</h3>
                                    <p>Aktif</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card card-outline card-primary">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-history mr-2"></i>

                                5 Dokumen Terbaru

                            </h3>

                        </div>

                        <div class="card-body table-responsive p-0">

                            <table class="table table-hover">

                                <thead>

                                    <tr>

                                        <th>No</th>
                                        <th>Nomor Dokumen</th>
                                        <th>Judul</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($dokumenTerbaru as $item)
                                        <tr>

                                            <td>{{ $loop->iteration }}</td>

                                            <td>{{ $item->nomor_dokumen }}</td>

                                            <td>{{ $item->judul }}</td>

                                            <td>

                                                @if ($item->status == 'Draft')
                                                    <span class="badge badge-warning">
                                                        Draft
                                                    </span>
                                                @elseif($item->status == 'Menunggu')
                                                    <span class="badge badge-info">
                                                        Menunggu
                                                    </span>
                                                @else
                                                    <span class="badge badge-success">
                                                        Aktif
                                                    </span>
                                                @endif

                                            </td>

                                            <td>

                                                {{ \Carbon\Carbon::parse($item->tanggal_dokumen)->format('d-m-Y') }}

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="5" class="text-center text-muted">

                                                Belum ada dokumen.

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </section>

        @endsection
