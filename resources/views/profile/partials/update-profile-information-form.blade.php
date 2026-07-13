<section>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="row">

            <div class="col-md-3 text-center">

                @if (Auth::user()->foto_profil)
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" class="img-thumbnail mb-3" width="180">
                @else
                    <img src="{{ asset('AdminLTE/dist/img/user2-160x160.jpg') }}" class="img-thumbnail mb-3"
                        width="180">
                @endif

                <div class="form-group text-left">
                    <label>Foto Profil</label>
                    <input type="file" name="foto_profil" class="form-control">
                    <x-input-error class="mt-2" :messages="$errors->get('foto_profil')" />
                </div>

                @if (Auth::user()->tanda_tangan)
                    <div class="mt-4">
                        <img src="{{ asset('storage/' . Auth::user()->tanda_tangan) }}" class="img-thumbnail"
                            width="180">
                    </div>
                @endif

                <div class="form-group text-left mt-3">
                    <label>Tanda Tangan</label>
                    <input type="file" name="tanda_tangan" class="form-control">
                    <x-input-error class="mt-2" :messages="$errors->get('tanda_tangan')" />
                </div>

            </div>

            <div class="col-md-9">

                <div class="row">

                    <div class="col-md-12">

                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $user->name) }}">
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                    </div>



                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $user->email) }}">
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>NIP</label>
                            <input type="text" name="nip" class="form-control"
                                value="{{ old('nip', $user->nip) }}">
                            <x-input-error class="mt-2" :messages="$errors->get('nip')" />
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan
                                </option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('jenis_kelamin')" />
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" class="form-control"
                                value="{{ old('no_hp', $user->no_hp) }}">
                            <x-input-error class="mt-2" :messages="$errors->get('no_hp')" />
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control"
                                value="{{ old('tempat_lahir', $user->tempat_lahir) }}">
                            <x-input-error class="mt-2" :messages="$errors->get('tempat_lahir')" />
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}">
                            <x-input-error class="mt-2" :messages="$errors->get('tanggal_lahir')" />
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Jabatan</label>
                            <input type="text" name="jabatan" class="form-control"
                                value="{{ old('jabatan', $user->jabatan) }}">
                            <x-input-error class="mt-2" :messages="$errors->get('jabatan')" />
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Nama Instansi</label>
                            <input type="text" name="nama_instansi" class="form-control"
                                value="{{ old('nama_instansi', $user->nama_instansi) }}">
                            <x-input-error class="mt-2" :messages="$errors->get('nama_instansi')" />
                        </div>

                    </div>

                    <div class="col-md-12">

                        <div class="form-group">
                            <label>Alamat Instansi</label>
                            <textarea name="alamat_instansi" rows="2" class="form-control">{{ old('alamat_instansi', $user->alamat_instansi) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('alamat_instansi')" />
                        </div>

                    </div>

                    <div class="col-md-12">

                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" rows="3" class="form-control">{{ old('alamat', $user->alamat) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                        </div>

                    </div>

                </div>

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                    <div class="alert alert-warning">

                        Email Anda belum diverifikasi.

                        <button form="send-verification" class="btn btn-link p-0">
                            Kirim Ulang Verifikasi
                        </button>

                    </div>
                @endif

                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>

                    @if (session('status') === 'profile-updated')
                        <span class="text-success ml-3">
                            Profil berhasil diperbarui.
                        </span>
                    @endif

                </div>

            </div>

        </div>

    </form>

</section>
