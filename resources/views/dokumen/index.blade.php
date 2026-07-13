@extends('tampilan.app')
@section('title', 'Data Dokumen')

@section('content')

    <section class="content">

        <div class="container-fluid">

            @include('tampilan.alert')

            <div class="card">

                <div class="card-header">

                    @if (Auth::user()->role == 'admin')
                        <h3 class="card-title">
                            Tabel Seluruh Dokumen
                        </h3>
                    @else
                        <h3 class="card-title">
                            Dokumen Saya
                        </h3>
                    @endif

                    <div class="card-tools">

                        <a href="{{ route('dokumen.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i>
                            Tambah Dokumen
                        </a>

                        <a href="{{ route('dokumen.trash') }}" class="btn btn-danger btn-sm">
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
                                <th>Nomor Dokumen</th>
                                <th>Judul Dokumen</th>
                                <th>Penandatangan</th>
                                <th>Tanggal</th>
                                <th>Barcode</th>
                                <th>Status</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dokumens as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nomor_dokumen }}</td>
                                    <td>{{ $item->judul }}</td>
                                    <td>{{ $item->user->nama_lengkap }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_dokumen)->format('d-m-Y') }}</td>
                                    <td>

                                        @if ($item->barcode)
                                            <span class="badge badge-success">
                                                Sudah Dibuat
                                            </span>
                                        @else
                                            <span class="badge badge-danger">
                                                Belum Dibuat
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == 'Draft')
                                            <span class="badge badge-secondary">
                                                Draft
                                            </span>
                                        @elseif($item->status == 'Menunggu')
                                            <span class="badge badge-warning">
                                                Menunggu
                                            </span>
                                        @else
                                            <span class="badge badge-success">
                                                Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('dokumen.show', $item->id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('dokumen.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        @if ($item->barcode)
                                            <a href="{{ route('dokumen.generateBarcode', $item->id) }}"
                                                class="btn btn-warning btn-sm" title="Generate Ulang QR Code"
                                                onclick="return confirm('Generate ulang QR Code?')">

                                                <i class="fas fa-sync-alt"></i>

                                            </a>
                                        @else
                                            <a href="{{ route('dokumen.generateBarcode', $item->id) }}"
                                                class="btn btn-success btn-sm" title="Generate QR Code"
                                                onclick="return confirm('Generate QR Code?')">

                                                <i class="fas fa-qrcode"></i>

                                            </a>
                                        @endif

                                        <form action="{{ route('dokumen.destroy', $item->id) }}" method="POST"
                                            style="display:inline-block;">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus dokumen ini?')">
                                                <i class="fas fa-trash"></i>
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

                                <th>Judul Dokumen</th>

                                <th>Penandatangan</th>

                                <th>Tanggal</th>

                                <th>Barcode</th>

                                <th>Status</th>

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
