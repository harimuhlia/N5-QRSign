@extends('tampilan.app')
@section('title', 'Detail Dokumen')

@section('content')

    <section class="content">

        <div class="container-fluid">

            @include('tampilan.alert')

            <div class="row">

                <div class="col-md-12">

                    <div class="card card-primary">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-file-alt"></i>
                                Informasi Dokumen
                            </h3>

                        </div>

                        <div class="card-body">

                            <table class="table table-bordered table-striped">

                                <tr>
                                    <th width="25%">Nomor Dokumen</th>
                                    <td>{{ $dokumen->nomor_dokumen }}</td>
                                </tr>

                                <tr>
                                    <th>Judul Dokumen</th>
                                    <td>{{ $dokumen->judul }}</td>
                                </tr>

                                <tr>
                                    <th>Keperluan</th>
                                    <td>{{ $dokumen->keperluan }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Dokumen</th>
                                    <td>{{ \Carbon\Carbon::parse($dokumen->tanggal_dokumen)->translatedFormat('d F Y') }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status Dokumen</th>
                                    <td>

                                        @if ($dokumen->status == 'Draft')
                                            <span class="badge badge-secondary">Draft</span>
                                        @elseif($dokumen->status == 'Menunggu')
                                            <span class="badge badge-warning">Menunggu</span>
                                        @elseif($dokumen->status == 'Disetujui')
                                            <span class="badge badge-success">Disetujui</span>
                                        @else
                                            <span class="badge badge-primary">{{ $dokumen->status }}</span>
                                        @endif

                                    </td>
                                </tr>

                                <tr>
                                    <th>UUID Verifikasi</th>
                                    <td>
                                        <code>{{ $dokumen->uuid }}</code>
                                    </td>
                                </tr>

                                <tr>

                                    <th>Link Verifikasi</th>

                                    <td>

                                        <div class="input-group">

                                            <input id="linkVerifikasi" type="text" class="form-control"
                                                value="{{ route('verifikasi', $dokumen->uuid) }}" readonly>

                                            <div class="input-group-append">

                                                <button type="button" class="btn btn-primary" onclick="copyLink()">

                                                    <i class="fas fa-copy"></i>

                                                    Copy

                                                </button>

                                            </div>

                                        </div>

                                        <small class="text-muted">
                                            Link ini akan dibuka ketika QR Code dipindai.
                                        </small>

                                    </td>

                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

            </div>
            <div class="row">

                <div class="col-md-6">

                    <div class="card card-info">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-user"></i>
                                Data Penandatangan
                            </h3>

                        </div>

                        <div class="card-body">

                            <div class="text-center mb-3">

                                @if ($dokumen->user->foto_profil)
                                    <img src="{{ asset('storage/' . $dokumen->user->foto_profil) }}"
                                        class="img-circle elevation-2" style="width:140px;height:140px;object-fit:cover;">
                                @else
                                    <img src="{{ asset('AdminLTE/dist/img/user2-160x160.jpg') }}"
                                        class="img-circle elevation-2" style="width:140px;height:140px;object-fit:cover;">
                                @endif

                            </div>

                            <table class="table table-bordered table-striped">

                                <tr>
                                    <th width="35%">Nama Lengkap</th>
                                    <td>{{ $dokumen->user->name }}</td>
                                </tr>

                                <tr>
                                    <th>NIP</th>
                                    <td>{{ $dokumen->user->nip ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Jabatan</th>
                                    <td>{{ $dokumen->user->jabatan ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>{{ $dokumen->user->jenis_kelamin ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $dokumen->user->email }}</td>
                                </tr>

                                <tr>
                                    <th>No. HP</th>
                                    <td>{{ $dokumen->user->no_hp ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Tempat Lahir</th>
                                    <td>{{ $dokumen->user->tempat_lahir ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>
                                        {{ $dokumen->user->tanggal_lahir ? \Carbon\Carbon::parse($dokumen->user->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $dokumen->user->alamat ?? '-' }}</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card card-success">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-building"></i>
                                Informasi Instansi
                            </h3>

                        </div>

<div class="card-body">

    <table class="table table-bordered table-striped">

        <tr>
            <th width="35%">Nama Instansi</th>
            <td>{{ $setting->nama_instansi ?? '-' }}</td>
        </tr>

        <tr>
            <th>Alamat Instansi</th>
            <td>{{ $setting->alamat_instansi ?? '-' }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $setting->email ?? '-' }}</td>
        </tr>

        <tr>
            <th>Telepon</th>
            <td>{{ $setting->telepon ?? '-' }}</td>
        </tr>

        <tr>
            <th>Website</th>
            <td>
                @if(!empty($setting->website))
                    <a href="{{ $setting->website }}" target="_blank">
                        {{ $setting->website }}
                    </a>
                @else
                    -
                @endif
            </td>
        </tr>

        <tr>
            <th>Nama Aplikasi</th>
            <td>{{ $setting->nama_aplikasi ?? '-' }}</td>
        </tr>

    </table>

</div>

                    </div>

                </div>

            </div>
            <div class="row">

                <div class="col-md-12">

                    <div class="card card-success">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-qrcode"></i>
                                QR Code Dokumen
                            </h3>

                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-5 text-center">

                                    @if ($dokumen->barcode)
                                        <img src="{{ asset('storage/' . $dokumen->barcode) }}"
                                            class="img-fluid img-thumbnail" style="max-width:280px;">
                                    @else
                                        <img src="{{ asset('AdminLTE/dist/img/no-image.png') }}" class="img-fluid"
                                            style="max-width:180px;opacity:.5;">

                                        <br><br>

                                        <span class="text-danger">
                                            QR Code belum dibuat.
                                        </span>
                                    @endif

                                </div>

                                <div class="col-md-7">

                                    <table class="table table-bordered table-striped">

                                        <tr>
                                            <th width="35%">Status QR Code</th>
                                            <td>

                                                @if ($dokumen->barcode)
                                                    <span class="badge badge-success">
                                                        Sudah Dibuat
                                                    </span>
                                                @else
                                                    <span class="badge badge-danger">
                                                        Belum Dibuat
                                                    </span>
                                                @endif

                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Logo Tengah</th>
                                            <td>

                                                @if ($dokumen->logo_barcode)
                                                    <span class="badge badge-primary">
                                                        Menggunakan Logo
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary">
                                                        Tanpa Logo
                                                    </span>
                                                @endif

                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Nama File</th>
                                            <td>

                                                {{ $dokumen->barcode ?? '-' }}

                                            </td>
                                        </tr>

                                        <tr>
                                            <th>UUID</th>
                                            <td>

                                                <code>{{ $dokumen->uuid }}</code>

                                            </td>
                                        </tr>

                                    </table>

                                    <div class="mt-4">

                                        <a href="{{ route('dokumen.generateBarcode', $dokumen->id) }}"
                                            class="btn btn-success" onclick="return confirm('Generate ulang QR Code?')">

                                            <i class="fas fa-qrcode"></i>

                                            {{ $dokumen->barcode ? 'Generate Ulang QR Code' : 'Generate QR Code' }}

                                        </a>

                                        @if ($dokumen->barcode)
                                            <a href="{{ route('dokumen.downloadPng', $dokumen->id) }}" class="btn btn-info">

                                                <i class="fas fa-download"></i>

                                                Download PNG

                                            </a>

                                            <a href="{{ route('dokumen.downloadJpg', $dokumen->id) }}"
                                                class="btn btn-primary">

                                                <i class="fas fa-image"></i>

                                                Download JPG

                                            </a>

                                            <a href="{{ route('verifikasi', $dokumen->uuid) }}" target="_blank"
                                                class="btn btn-dark">

                                                <i class="fas fa-external-link-alt"></i>

                                                Verifikasi

                                            </a>
                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="card-footer text-center">

                            <a href="{{ route('dokumen.index') }}" class="btn btn-secondary">

                                <i class="fas fa-arrow-left"></i>

                                Kembali

                            </a>

                            <a href="{{ route('dokumen.edit', $dokumen->id) }}" class="btn btn-warning">

                                <i class="fas fa-edit"></i>

                                Edit

                            </a>

                        </div>

                    </div>

                </div>

            </div>
        @endsection

        @section('javascript')

            <script>
                function copyLink() {

                    let copyText = document.getElementById("linkVerifikasi");

                    copyText.select();

                    copyText.setSelectionRange(0, 99999);

                    navigator.clipboard.writeText(copyText.value);

                    Swal.fire({

                        icon: 'success',

                        title: 'Berhasil',

                        text: 'Link verifikasi berhasil disalin.',

                        timer: 1500,

                        showConfirmButton: false

                    });

                }
            </script>

        @endsection
