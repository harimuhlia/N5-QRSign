@extends('tampilan.app')
@section('title', 'Setting Aplikasi')

@section('content')

    <section class="content">

        <div class="container-fluid">

            @include('tampilan.alert')

            <form action="{{ route('setting.update') }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-8">

                        <div class="card card-primary">

                            <div class="card-header">

                                <h3 class="card-title">
                                    Identitas Aplikasi
                                </h3>

                            </div>

                            <div class="card-body">

                                <div class="row">

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label>Nama Aplikasi</label>

                                            <input type="text" name="nama_aplikasi"
                                                class="form-control @error('nama_aplikasi') is-invalid @enderror"
                                                value="{{ old('nama_aplikasi', $setting->nama_aplikasi) }}">

                                            @error('nama_aplikasi')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror

                                        </div>

                                    </div>

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label>Nama Instansi</label>

                                            <input type="text" name="nama_instansi"
                                                class="form-control @error('nama_instansi') is-invalid @enderror"
                                                value="{{ old('nama_instansi', $setting->nama_instansi) }}">

                                            @error('nama_instansi')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror

                                        </div>

                                    </div>

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label>Email</label>

                                            <input type="email" name="email" class="form-control"
                                                value="{{ old('email', $setting->email) }}">

                                        </div>

                                    </div>

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label>Telepon</label>

                                            <input type="text" name="telepon" class="form-control"
                                                value="{{ old('telepon', $setting->telepon) }}">

                                        </div>

                                    </div>

                                    <div class="col-md-12">

                                        <div class="form-group">

                                            <label>Website</label>

                                            <input type="text" name="website" class="form-control"
                                                value="{{ old('website', $setting->website) }}">

                                        </div>

                                    </div>

                                    <div class="col-md-12">

                                        <div class="form-group">

                                            <label>Alamat Instansi</label>

                                            <textarea name="alamat_instansi" rows="3" class="form-control">{{ old('alamat_instansi', $setting->alamat_instansi) }}</textarea>

                                        </div>

                                    </div>
                                    <div class="col-md-12">

                                        <div class="form-group">

                                            <label>Footer Aplikasi</label>

                                            <textarea name="footer" rows="3" class="form-control">{{ old('footer', $setting->footer) }}</textarea>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="card-footer">

                                <button type="submit" class="btn btn-primary">

                                    <i class="fas fa-save"></i>

                                    Simpan Perubahan

                                </button>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card card-info">

                            <div class="card-header">

                                <h3 class="card-title">

                                    Logo Aplikasi

                                </h3>

                            </div>

                            <div class="card-body text-center">

                                @if ($setting->logo_aplikasi)
                                    <img src="{{ asset('storage/' . $setting->logo_aplikasi) }}"
                                        class="img-fluid img-thumbnail mb-3" style="max-height:180px;">
                                @else
                                    <img src="{{ asset('AdminLTE/dist/img/AdminLTELogo.png') }}"
                                        class="img-fluid img-thumbnail mb-3" style="max-height:180px;">
                                @endif

                                <input type="file" name="logo_aplikasi" class="form-control">

                            </div>

                        </div>

                        <div class="card card-warning">

                            <div class="card-header">

                                <h3 class="card-title">

                                    Favicon

                                </h3>

                            </div>

                            <div class="card-body text-center">

                                @if ($setting->favicon)
                                    <img src="{{ asset('storage/' . $setting->favicon) }}"
                                        class="img-fluid img-thumbnail mb-3" style="max-height:100px;">
                                @else
                                    <img src="{{ asset('AdminLTE/dist/img/AdminLTELogo.png') }}"
                                        class="img-fluid img-thumbnail mb-3" style="max-height:100px;">
                                @endif

                                <input type="file" name="favicon" class="form-control">

                            </div>

                        </div>

                        <div class="card card-success">

                            <div class="card-header">

                                <h3 class="card-title">

                                    Logo QR Code

                                </h3>

                            </div>

                            <div class="card-body text-center">

                                @if ($setting->logo_barcode)
                                    <img src="{{ asset('storage/' . $setting->logo_barcode) }}"
                                        class="img-fluid img-thumbnail mb-3" style="max-height:120px;">
                                @else
                                    <img src="{{ asset('AdminLTE/dist/img/AdminLTELogo.png') }}"
                                        class="img-fluid img-thumbnail mb-3" style="max-height:120px;">
                                @endif

                                <input type="file" name="logo_barcode" class="form-control">

                                <small class="text-muted d-block mt-2">

                                    Logo ini akan digunakan di tengah QR Code (opsional).

                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </section>

@endsection
