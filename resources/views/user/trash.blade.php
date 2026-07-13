@extends('tampilan.app')
@section('title', 'Trash User')

@section('content')
<section class="content">
    <div class="container-fluid">

        @include('tampilan.alert')

        <div class="card card-danger">

            <div class="card-header">

                <h3 class="card-title">
                    Data User Trash
                </h3>

                <div class="card-tools">

                    <a href="{{ route('user.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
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
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dihapus</th>
                            <th width="18%">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $item)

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

                            <td>{{ $item->email }}</td>

                            <td>

                                @if($item->role == 'admin')

                                    <span class="badge badge-success">Admin</span>

                                @else

                                    <span class="badge badge-primary">User</span>

                                @endif

                            </td>

                            <td>{{ $item->deleted_at->format('d-m-Y H:i') }}</td>

                            <td>

                                <form action="{{ route('user.restore',$item->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('PUT')

                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-trash-restore"></i>
                                    </button>

                                </form>

                                <form action="{{ route('user.forceDelete',$item->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Data akan dihapus permanen. Lanjutkan?')">
                                        <i class="fas fa-times"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="9" class="text-center">
                                <i class="fas fa-inbox fa-2x text-secondary mb-2"></i><br>
                                Tidak ada data di dalam Trash.
                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                    <tfoot>

                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Lengkap</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dihapus</th>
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
        order: [[7, 'desc']],
        buttons: ["copy","csv","excel","pdf","print","colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

});
</script>
@endsection