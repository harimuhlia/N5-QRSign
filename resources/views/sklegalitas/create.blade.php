@extends('tampilan.app')
@section('title', 'Tambah SK Legalitas')

@section('content')
    <section class="content">
        <div class="container-fluid">
            @include('tampilan.alert')

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah SK Legalitas</h3>
                </div>

                <form action="{{ route('sklegalitas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Judul SK <span class="text-danger">*</span></label>
                                    <input type="text" name="judul"
                                        class="form-control @error('judul') is-invalid @enderror"
                                        value="{{ old('judul') }}">
                                    @error('judul')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nomor SK <span class="text-danger">*</span></label>
                                    <input type="text" name="nomor_sk"
                                        class="form-control @error('nomor_sk') is-invalid @enderror"
                                        value="{{ old('nomor_sk') }}">
                                    @error('nomor_sk')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal SK <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_sk"
                                        class="form-control @error('tanggal_sk') is-invalid @enderror"
                                        value="{{ old('tanggal_sk', date('Y-m-d')) }}">
                                    @error('tanggal_sk')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Upload File <span class="text-danger">*</span></label>
                                    <input type="file" name="file" id="file"
                                        class="form-control @error('file') is-invalid @enderror"
                                        accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted">Format : PDF, JPG, JPEG, PNG (Maks. 5 MB)</small>
                                    @error('file')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" rows="4" class="form-control">{{ old('keterangan') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="alert alert-info mb-0">
                                    <strong>File :</strong> <span id="namaFile">Belum ada file dipilih.</span>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="card-footer">
                        <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                        <a href="{{ route('sklegalitas.index') }}" class="btn btn-secondary"><i
                                class="fas fa-arrow-left"></i> Kembali</a>
                    </div>

                </form>

            </div>

        </div>
    </section>
@endsection

@section('javascript')
    <script>
        document.getElementById('file').addEventListener('change', function() {
            document.getElementById('namaFile').innerHTML = this.files.length ? this.files[0].name :
                'Belum ada file dipilih.';
        });
    </script>
@endsection
