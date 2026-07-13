@extends('tampilan.app')
@section('title', 'Detail SK Legalitas')

@section('content')
    <section class="content">
        <div class="container-fluid">

            @include('tampilan.alert')

            <div class="row">

                <div class="col-md-8">

                    <div class="card card-primary">

                        <div class="card-header">
                            <h3 class="card-title">Detail SK Legalitas</h3>
                        </div>

                        <div class="card-body">

                            <table class="table table-bordered">

                                <tr>
                                    <th width="25%">Judul SK</th>
                                    <td>{{ $sk->judul }}</td>
                                </tr>

                                <tr>
                                    <th>Nomor SK</th>
                                    <td>{{ $sk->nomor_sk }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal SK</th>
                                    <td>{{ $sk->tanggal_sk->translatedFormat('d F Y') }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis File</th>
                                    <td>
                                        @if ($sk->jenis_file == 'pdf')
                                            <span class="badge badge-danger">PDF</span>
                                        @else
                                            <span class="badge badge-success">Gambar</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Keterangan</th>
                                    <td>{{ $sk->keterangan ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Dibuat</th>
                                    <td>{{ $sk->created_at->translatedFormat('d F Y H:i') }}</td>
                                </tr>

                                <tr>
                                    <th>Terakhir Update</th>
                                    <td>{{ $sk->updated_at->translatedFormat('d F Y H:i') }}</td>
                                </tr>

                            </table>

                        </div>

                        <div class="card-footer">

                            <a href="{{ route('sklegalitas.edit', $sk->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <a href="{{ route('sklegalitas.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card card-success">

                        <div class="card-header">
                            <h3 class="card-title">Preview File</h3>
                        </div>

                        <div class="card-body text-center">

                            @if ($sk->jenis_file == 'gambar')
                                <img src="{{ asset('storage/' . $sk->file) }}" class="img-fluid img-thumbnail mb-3">

                                <a href="{{ asset('storage/' . $sk->file) }}" target="_blank"
                                    class="btn btn-success btn-block">
                                    <i class="fas fa-image"></i> Lihat Ukuran Asli
                                </a>
                            @else
                                <i class="fas fa-file-pdf fa-6x text-danger mb-3"></i>

                                <h5>Dokumen PDF</h5>

                                <a href="{{ asset('storage/' . $sk->file) }}" target="_blank"
                                    class="btn btn-danger btn-block">
                                    <i class="fas fa-file-pdf"></i> Buka PDF
                                </a>
                            @endif

                            <hr>

                            <p class="text-muted mb-1">
                                Dokumen legalitas ini akan ditampilkan pada halaman verifikasi QR Code sebagai bukti
                                keabsahan tanda tangan elektronik.
                            </p>

                        </div>

                    </div>

                    <div class="card card-outline card-info">

                        <div class="card-header">
                            <h3 class="card-title">Informasi</h3>
                        </div>

                        <div class="card-body">

                            <table class="table table-sm">

                                {{-- <tr>
                                    <th width="40%">Status</th>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                </tr> --}}

                                <tr>
                                    <th>Jenis</th>
                                    <td>{{ strtoupper($sk->jenis_file) }}</td>
                                </tr>

                                <tr>
                                    <th>Ukuran</th>
                                    <td>{{ number_format(Storage::disk('public')->size($sk->file) / 1024, 2) }} KB</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>
@endsection
