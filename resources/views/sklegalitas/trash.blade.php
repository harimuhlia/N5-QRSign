@extends('tampilan.app')
@section('title', 'Trash SK Legalitas')

@section('content')
    <section class="content">
        <div class="container-fluid">

            @include('tampilan.alert')

            <div class="card card-danger">

                <div class="card-header">

                    <h3 class="card-title">Trash SK Legalitas</h3>

                    <div class="card-tools">

                        <a href="{{ route('sklegalitas.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <table id="example1" class="table table-bordered table-striped">

                        <thead>

                            <tr>
                                <th width="5%">No</th>
                                <th>Judul</th>
                                <th>Nomor SK</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th width="20%">Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($sklegalitas as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $item->judul }}</td>

                                    <td>{{ $item->nomor_sk }}</td>

                                    <td>{{ $item->tanggal_sk->format('d-m-Y') }}</td>

                                    <td>

                                        @if ($item->jenis_file == 'pdf')
                                            <span class="badge badge-danger">PDF</span>
                                        @else
                                            <span class="badge badge-success">Gambar</span>
                                        @endif

                                    </td>

                                    <td>

                                        <form action="{{ route('sklegalitas.restore', $item->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('PUT')
                                            <button class="btn btn-success btn-sm"
                                                onclick="return confirm('Restore data ini?')">
                                                <i class="fas fa-trash-restore"></i> Restore
                                            </button>
                                        </form>

                                        <form action="{{ route('sklegalitas.forceDelete', $item->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Data akan dihapus permanen beserta file, lanjutkan?')">
                                                <i class="fas fa-times-circle"></i> Hapus Permanen
                                            </button>
                                        </form>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                        <tfoot>

                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Nomor SK</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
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
                buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        });
    </script>
@endsection
