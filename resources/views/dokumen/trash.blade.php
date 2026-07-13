@extends('tampilan.app')
@section('title', 'Trash Dokumen')

@section('content')

    <section class="content">

        <div class="container-fluid">

            @include('tampilan.alert')

            <div class="card card-danger">

                <div class="card-header">

                    <h3 class="card-title">

                        Data Dokumen Terhapus

                    </h3>

                    <div class="card-tools">

                        <a href="{{ route('dokumen.index') }}" class="btn btn-primary btn-sm">

                            <i class="fas fa-arrow-left"></i>

                            Kembali

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <table id="example1" class="table table-bordered table-striped">

                        <thead>

                            <tr>

                                <th width="5%">No</th>

                                <th>Nomor Dokumen</th>

                                <th>Judul</th>

                                <th>Penandatangan</th>

                                <th>Tanggal Dihapus</th>

                                <th width="18%">Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($dokumens as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $item->nomor_dokumen }}</td>

                                    <td>{{ $item->judul }}</td>

                                    <td>{{ $item->user->nama_lengkap }}</td>

                                    <td>{{ $item->deleted_at->format('d-m-Y H:i') }}</td>

                                    <td>
                                        <form action="{{ route('dokumen.restore', $item->id) }}" method="POST"
                                            style="display:inline-block;">

                                            @csrf
                                            @method('PUT')

                                            <button type="submit" class="btn btn-success btn-sm">

                                                <i class="fas fa-trash-restore"></i>

                                                Restore

                                            </button>

                                        </form>

                                        <form action="{{ route('dokumen.forceDelete', $item->id) }}" method="POST"
                                            style="display:inline-block;">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Data yang dihapus permanen tidak dapat dikembalikan. Lanjutkan?')">

                                                <i class="fas fa-times-circle"></i>

                                                Hapus Permanen

                                            </button>

                                        </form>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                        <tfoot>

                            <tr>

                                <th>No</th>

                                <th>Nomor Dokumen</th>

                                <th>Judul</th>

                                <th>Penandatangan</th>

                                <th>Tanggal Dihapus</th>

                                <th>Aksi</th>

                            </tr>

                        </tfoot>

                    </table>

                </div>

            </div>

        </div>

    </section>

@endsection

@section('javascript')

    <script>
        $(function() {

            $("#example1").DataTable({

                responsive: true,

                lengthChange: false,

                autoWidth: false,

                buttons: [
                    "copy",
                    "csv",
                    "excel",
                    "pdf",
                    "print",
                    "colvis"
                ]

            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

        });
    </script>

@endsection
