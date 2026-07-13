@extends('tampilan.app')
@section('title', 'Edit SK Legalitas')

@section('content')
    <section class="content">
        <div class="container-fluid">
            @include('tampilan.alert')

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Form Edit SK Legalitas</h3>
                </div>

                <form action="{{ route('sklegalitas.update', $sk->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Judul SK <span class="text-danger">*</span></label>
                                    <input type="text" name="judul"
                                        class="form-control @error('judul') is-invalid @enderror"
                                        value="{{ old('judul', $sk->judul) }}">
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
                                        value="{{ old('nomor_sk', $sk->nomor_sk) }}">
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
                                        value="{{ old('tanggal_sk', $sk->tanggal_sk->format('Y-m-d')) }}">
                                    @error('tanggal_sk')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ganti File</label>
                                    <input type="file" name="file" id="file"
                                        class="form-control @error('file') is-invalid @enderror"
                                        accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted">Kosongkan apabila tidak ingin mengganti file.</small>
                                    @error('file')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" rows="4" class="form-control">{{ old('keterangan', $sk->keterangan) }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <strong>File Baru :</strong> <span id="namaFile">Belum memilih file.</span>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Preview File Saat Ini</h5>
                                    </div>
                                    <div class="card-body text-center">

                                        @if ($sk->jenis_file == 'gambar')
                                            <img src="{{ asset('storage/' . $sk->file) }}" class="img-fluid img-thumbnail"
                                                style="max-height:400px;">
                                        @else
                                            <i class="fas fa-file-pdf fa-5x text-danger mb-3"></i>

                                            <br>

                                            <a href="{{ asset('storage/' . $sk->file) }}" target="_blank"
                                                class="btn btn-danger">
                                                <i class="fas fa-file-pdf"></i> Lihat PDF
                                            </a>
                                        @endif

                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="card-footer">
                        <button class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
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
                'Belum memilih file.';
        });
    </script>
@endsection
