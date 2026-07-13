@extends('tampilan.app')
@section('title', 'Data SK Legalitas')

@section('content')

    <section class="content">

        <div class="container-fluid">

            @include('tampilan.alert')

            <div class="card">

                <div class="card-header">

                    <h3 class="card-title">

                        Data SK Legalitas

                    </h3>

                    <div class="card-tools">

                        <a href="{{ route('sklegalitas.create') }}" class="btn btn-primary btn-sm">

                            <i class="fas fa-plus"></i>

                            Tambah SK

                        </a>

                        <a href="{{ route('sklegalitas.trash') }}" class="btn btn-danger btn-sm">

                            <i class="fas fa-trash"></i>

                            Trash

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <table id="example1" class="table table-bordered table-striped">

                        <thead>

                            <tr>

                                <th width="5%">No</th>

                                <th>Judul SK</th>

                                <th>Nomor SK</th>

                                <th width="12%">Tanggal</th>

                                <th width="10%">Jenis</th>

                                {{-- <th width="10%">Preview</th> --}}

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
                                            <span class="badge badge-danger">

                                                PDF

                                            </span>
                                        @else
                                            <span class="badge badge-success">

                                                Gambar

                                            </span>
                                        @endif

                                    </td>

                                    {{-- <td class="text-center">

                                        @if ($item->jenis_file == 'gambar')
                                            <img src="{{ asset('storage/' . $item->file) }}" class="img-thumbnail"
                                                width="60">
                                        @else
                                            <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                        @endif

                                    </td> --}}

                                    <td>

                                        <a href="{{ route('sklegalitas.show', $item->id) }}" class="btn btn-info btn-sm">

                                            Detail

                                        </a>

                                        <a href="{{ route('sklegalitas.edit', $item->id) }}" class="btn btn-warning btn-sm">

                                            Edit

                                        </a>

                                        <form action="{{ route('sklegalitas.destroy', $item->id) }}" method="POST"
                                            style="display:inline-block;">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Pindahkan ke Trash ?')">

                                                Hapus

                                            </button>

                                        </form>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                        <tfoot>

                            <tr>

                                <th>No</th>

                                <th>Judul SK</th>

                                <th>Nomor SK</th>

                                <th>Tanggal</th>

                                <th>Jenis</th>

                                {{-- <th>Preview</th> --}}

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
