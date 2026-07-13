<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen Resmi</title>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://googleapis.com">
    <!-- Font Awesome (Lokal) -->
    <link rel="stylesheet" href="{{ asset('AdminLTE/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style (AdminLTE Lokal) -->
    <link rel="stylesheet" href="{{ asset('AdminLTE/dist/css/adminlte.min.css') }}">
    <style>
        body { background-color: #f4f6f9; }
        .verification-badge {
            font-size: 5rem;
            color: #28a745;
            animation: scaleUp 0.5s ease-in-out;
        }
        @keyframes scaleUp {
            0% { transform: scale(0); }
            100% { transform: scale(1); }
        }
        .profile-user-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
    </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">

    <!-- Content Wrapper -->
    <div class="content-wrapper pt-5">
        <div class="content">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6">
                        
                        <!-- Status Verifikasi Utama -->
                        <div class="text-center mb-4">
                            <div class="verification-badge">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h2 class="text-success font-weight-bold">Dokumen Terverifikasi</h2>
                            <p class="text-muted">Sistem Sertifikasi & Tanda Tangan Elektronik Valid</p>
                        </div>

                        <!-- Card Detail Dokumen (Gaya AdminLTE) -->
                        <div class="card card-outline card-success shadow">
                            <div class="card-header bg-white">
                                <h3 class="card-title text-bold text-secondary">
                                    <i class="fas fa-file-alt mr-2 text-success"></i> Informasi Dokumen
                                </h3>
                                <div class="card-tools">
                                    <span class="badge badge-success px-3 py-2">ASLI</span>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <table class="table table-sm table-borderless m-0">
                                    <tbody>
                                        <tr>
                                            <th style="width: 35%">Nomor Dokumen</th>
                                            <td style="width: 5%">:</td>
                                            <td class="text-bold text-dark">{{ $dokumen->nomor_dokumen }}</td>
                                        </tr>
                                        <tr>
                                            <th>Judul Dokumen</th>
                                            <td>:</td>
                                            <td>{{ $dokumen->judul }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Dokumen</th>
                                            <td>:</td>
                                            <td>{{ \Carbon\Carbon::parse($dokumen->tanggal_dokumen)->translatedFormat('d F Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Keperluan</th>
                                            <td>:</td>
                                            <td>{{ $dokumen->keperluan }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status Dokumen</th>
                                            <td>:</td>
                                            <td>
                                                <span class="badge badge-success">{{ $dokumen->status }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Card Pemilik / Penandatangan Dokumen -->
                        <div class="card card-widget widget-user shadow">
                            <!-- Ditambahkan style min-height agar header lebih tinggi dan memuat teks dengan aman -->
                            <div class="widget-user-header bg-success flex-column justify-content-center" style="min-height: 160px; height: auto; padding-bottom: 50px;">
                                <h3 class="widget-user-username font-weight-bold mb-1" style="font-size: 1.4rem;">{{ $dokumen->user->name ?? 'Tidak Diketahui' }}</h3>
                                <h6 class="widget-user-desc opacity-90 mb-2" style="font-size: 1rem;">NIP. {{ $dokumen->user->nip ?? '-' }}</h6>
                                <span class="badge badge-light text-success font-weight-bold px-3 py-1 shadow-sm" style="font-size: 0.75rem; letter-spacing: 0.5px;">PEMILIK / PENANDATANGAN</span>
                            </div>
                            
                            <!-- Ditambahkan inline style top untuk menyesuaikan posisi vertikal foto secara presisi -->
                            <div class="widget-user-image" style="top:115px; left:50%; margin-left:-60px;">

                                @if(!empty($dokumen->user->foto_profil) && Storage::disk('public')->exists($dokumen->user->foto_profil))

                                    <img src="{{ asset('storage/'.$dokumen->user->foto_profil) }}"
                                        alt="Foto Profil"
                                        class="rounded elevation-3"
                                        style="width:120px;height:150px;object-fit:cover;">

                                @else

                                    <img src="{{ asset('AdminLTE/dist/img/user2-160x160.jpg') }}"
                                        alt="Default Avatar"
                                        class="rounded elevation-3"
                                        style="width:120px;height:150px;object-fit:cover;">

                                @endif

                            </div>
                            <!-- Ditambahkan pt-5 (padding-top lebih besar) agar isi footer tidak bertabrakan dengan bagian bawah foto -->
                            <div class="card-footer bg-white pt-5" style="padding-top:95px !important;">
                                <div class="row border-top pt-4">
                                    <!-- Kolom Kiri: QR Code mini untuk validasi ulang jika dicetak -->
                                    <div class="col-sm-6 border-right text-center mb-3 mb-sm-0"">
                                        <p class="text-muted text-sm m-0">QR Code Sistem</p>
                                        @if($dokumen->barcode && Storage::disk('public')->exists($dokumen->barcode))
                                            <img src="{{ asset('storage/' . $dokumen->barcode) }}" alt="Barcode" class="img-fluid mt-2 shadow-sm" style="max-height: 90px; border: 1px solid #dee2e6; padding: 4px; background: #fff;">
                                        @else
                                            <span class="text-muted text-xs d-block mt-2">Gambar QR tidak tersedia</span>
                                        @endif
                                    </div>
                                    <!-- Kolom Kanan: Status Setelan Cetak QR -->
                                    <div class="col-sm-6 text-center d-flex flex-column justify-content-center align-items-center">
                                        <p class="text-muted text-sm m-0">Atribut Keamanan</p>
                                        <div class="mt-2">
                                            <span class="badge badge-pill badge-secondary p-2"><i class="fas fa-shield-alt mr-1"></i> Terverifikasi Pada Website Resmi</span>
                                            {{-- @if($dokumen->logo_barcode)
                                                <span class="badge badge-pill badge-secondary p-2"><i class="fas fa-shield-alt mr-1"></i> Terverifikasi Pada Website Resmi</span>
                                            @else
                                                <span class="badge badge-pill badge-light p-2 text-muted"><i class="fas fa-qrcode mr-1"></i> QR Standar</span>
                                            @endif --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Footer Halaman Publik -->
                        <div class="text-center text-muted text-xs my-5">
                            <p>&copy; {{ date('Y') }} Sistem Verifikasi Dokumen Digital.<br>Diproses secara otomatis dan aman.</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery & Bootstrap 4 (Lokal) -->
<script src="{{ asset('AdminLTE/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App (Lokal) -->
<script src="{{ asset('AdminLTE/dist/js/adminlte.min.js') }}"></script>
</body>
</html>