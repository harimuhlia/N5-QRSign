@extends('tampilan.app')
@section('title', 'Data User')

@section('content')
<section class="content">
    <div class="container-fluid">

        @include('tampilan.alert')

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">Data User</h3>

                <div class="card-tools">

                    <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah User
                    </a>

                    <a href="{{ route('user.trash') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Trash
                    </a>

                </div>

            </div>

            <div class="card-body">

                <table id="example1" class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="8%">Foto</th>
                            <th>Nama Lengkap</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Instansi</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($users as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="text-center">

                                @if($item->foto_profil)

                                    <img src="{{ asset('storage/'.$item->foto_profil) }}" class="img-circle elevation-2" width="45" height="45">

                                @else

                                    <img src="{{ asset('AdminLTE/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" width="45" height="45">

                                @endif

                            </td>

                            <td>{{ $item->nama_lengkap }}</td>

                            <td>{{ $item->nip ?? '-' }}</td>

                            <td>{{ $item->jabatan ?? '-' }}</td>

                            <td>{{ $item->nama_instansi ?? '-' }}</td>

                            <td>{{ $item->email }}</td>

                            <td>

                                @if($item->role == 'admin')

                                    <span class="badge badge-success">Admin</span>

                                @else

                                    <span class="badge badge-primary">User</span>

                                @endif

                            </td>

                            <td>

                                @if($item->status == 'Aktif')

                                    <span class="badge badge-success">Aktif</span>

                                @else

                                    <span class="badge badge-danger">Nonaktif</span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('user.show',$item->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('user.edit',$item->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('user.destroy',$item->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini ?')">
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
                            <th>Foto</th>
                            <th>Nama Lengkap</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Instansi</th>
                            <th>Email</th>
                            <th>Role</th>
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
$(function () {

    $("#example1").DataTable({
        responsive: true,
        lengthChange: false,
        autoWidth: false,
        buttons: ["copy","csv","excel","pdf","print","colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

});
</script>
@endsection