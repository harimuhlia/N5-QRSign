@extends('tampilan.app')
@section('title', 'Tambah Dokumen')

@section('content')

    <section class="content">

        <div class="container-fluid">

            <div class="card card-primary">

                <div class="card-header">

                    <h3 class="card-title">
                        Form Tambah Dokumen
                    </h3>

                </div>

                <form action="{{ route('dokumen.store') }}" method="POST">

                    @csrf

                    <div class="card-body">

                        <div class="row">

                            @if (Auth::user()->role == 'admin')

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>Penandatangan <span class="text-danger">*</span></label>

                                        <select name="user_id" class="form-control" required>

                                            <option value="">-- Pilih Penandatangan --</option>

                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} - {{ $user->nip }}
                                                </option>
                                            @endforeach

                                        </select>

                                        @error('user_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                </div>
                            @else
                                <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>Penandatangan</label>

                                        <input type="text" class="form-control" value="{{ Auth::user()->name }}"
                                            readonly>

                                    </div>

                                </div>

                            @endif

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Nomor Dokumen <span class="text-danger">*</span></label>

                                    <input type="text" name="nomor_dokumen"
                                        class="form-control @error('nomor_dokumen') is-invalid @enderror"
                                        value="{{ old('nomor_dokumen') }}" required>

                                    @error('nomor_dokumen')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label>Judul Dokumen <span class="text-danger">*</span></label>

                                    <input type="text" name="judul"
                                        class="form-control @error('judul') is-invalid @enderror"
                                        value="{{ old('judul') }}" required>

                                    @error('judul')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>
                            <div class="col-md-12">

                                <div class="form-group">

                                    <label>Keperluan Dokumen <span class="text-danger">*</span></label>

                                    <textarea name="keperluan" rows="4" class="form-control @error('keperluan') is-invalid @enderror" required>{{ old('keperluan') }}</textarea>

                                    @error('keperluan')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Tanggal Dokumen <span class="text-danger">*</span></label>

                                    <input type="date" name="tanggal_dokumen"
                                        class="form-control @error('tanggal_dokumen') is-invalid @enderror"
                                        value="{{ old('tanggal_dokumen', date('Y-m-d')) }}" required>

                                    @error('tanggal_dokumen')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Status Dokumen</label>

                                    <input type="text" class="form-control" value="Draft" readonly>

                                    <input type="hidden" name="status" value="Draft">

                                </div>

                            </div>

                            <div class="col-md-12">

                                <div class="form-group">

                                    <div class="custom-control custom-switch">

                                        <input type="checkbox" class="custom-control-input" id="logo_barcode"
                                            name="logo_barcode" value="1" {{ old('logo_barcode') ? 'checked' : '' }}>

                                        <label class="custom-control-label" for="logo_barcode">
                                            Gunakan Logo di Tengah Barcode
                                        </label>

                                    </div>

                                    <small class="text-muted">
                                        Logo akan ditampilkan di tengah barcode saat barcode dibuat (opsional).
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer">

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Simpan
                        </button>

                        <a href="{{ route('dokumen.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </section>

@endsection
