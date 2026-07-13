@extends('tampilan.app')
@section('title', 'Detail User')

@section('content')
<section class="content">
    <div class="container-fluid">

        <div class="row">

            <div class="col-md-4">

                <div class="card card-primary card-outline">

                    <div class="card-body box-profile">

                        <div class="text-center">

                           @if($user->foto_profil)

                                <img src="{{ asset('storage/'.$user->foto_profil) }}" 
                                    class="profile-user-img img-fluid rounded" 
                                    style="width: 120px; height: 160px; object-fit: cover;" 
                                    alt="Foto Profil">

                            @else

                                <img src="{{ asset('AdminLTE/dist/img/user2-160x160.jpg') }}" 
                                    class="profile-user-img img-fluid rounded" 
                                    style="width: 120px; height: 160px; object-fit: cover;" 
                                    alt="Foto Profil">

                            @endif

                        </div>

                        <p class="text-muted text-center">
                            NIP. {{ $user->nip ?? '-' }}
                        </p>

                        <ul class="list-group list-group-unbordered mb-3">

                            <li class="list-group-item">
                                <b>Nama Lengkap</b>
                                <span class="float-right">{{ $user->name }}</span>
                            </li>

                            <li class="list-group-item">
                                <b>Role</b>

                                @if($user->role == 'admin')
                                    <span class="badge badge-success float-right">Admin</span>
                                @else
                                    <span class="badge badge-primary float-right">User</span>
                                @endif

                            </li>

                            <li class="list-group-item">
                                <b>Status</b>

                                @if($user->status == 'Aktif')
                                    <span class="badge badge-success float-right">Aktif</span>
                                @else
                                    <span class="badge badge-danger float-right">Nonaktif</span>
                                @endif

                            </li>

                        </ul>

                        <a href="{{ route('user.edit',$user->id) }}" class="btn btn-warning btn-block">
                            <b>Edit User</b>
                        </a>

                    </div>

                </div>

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Tanda Tangan</h3>
                    </div>

                    <div class="card-body text-center">

                        @if($user->tanda_tangan)

                            <img src="{{ asset('storage/'.$user->tanda_tangan) }}" class="img-fluid" style="max-height:180px;">

                        @else

                            <img src="{{ asset('AdminLTE/dist/img/no-image.png') }}" class="img-fluid" style="max-height:180px;">

                        @endif

                    </div>

                </div>

            </div>

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Informasi User</h3>
                    </div>

                    <div class="card-body p-0">

                        <table class="table table-bordered">

                            <tr>
                                <th width="30%">Nama Lengkap</th>
                                <td>{{ $user->name }}</td>
                            </tr>

                            <tr>
                                <th>NIP</th>
                                <td>{{ $user->nip ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>

                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>{{ $user->jenis_kelamin ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Tempat Lahir</th>
                                <td>{{ $user->tempat_lahir ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Tanggal Lahir</th>
                                <td>{{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->translatedFormat('d F Y') : '-' }}</td>
                            </tr>

                            <tr>
                                <th>Jabatan</th>
                                <td>{{ $user->jabatan ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Nama Instansi</th>
                                <td>{{ $user->nama_instansi ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Alamat Instansi</th>
                                <td>{{ $user->alamat_instansi ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>No. HP</th>
                                <td>{{ $user->no_hp ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Alamat</th>
                                <td>{{ $user->alamat ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $user->created_at->translatedFormat('d F Y H:i') }}</td>
                            </tr>

                            <tr>
                                <th>Terakhir Diubah</th>
                                <td>{{ $user->updated_at->translatedFormat('d F Y H:i') }}</td>
                            </tr>

                        </table>

                    </div>

                    <div class="card-footer">

                        <a href="{{ route('user.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                        <a href="{{ route('user.edit',$user->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>
@endsection