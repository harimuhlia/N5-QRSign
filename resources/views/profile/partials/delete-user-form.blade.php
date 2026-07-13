<section>

    <div class="alert alert-danger">

        <h5>
            <i class="fas fa-exclamation-triangle"></i>
            Peringatan
        </h5>

        Menghapus akun akan menghapus seluruh data yang berkaitan dengan akun ini secara permanen. Pastikan Anda telah mencadangkan data penting sebelum melanjutkan.

    </div>

    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalDeleteAccount">
        <i class="fas fa-user-times"></i> Hapus Akun
    </button>

    <div class="modal fade" id="modalDeleteAccount">

        <div class="modal-dialog">

            <div class="modal-content">

                <form method="post" action="{{ route('profile.destroy') }}">

                    @csrf
                    @method('delete')

                    <div class="modal-header bg-danger">

                        <h4 class="modal-title">
                            Konfirmasi Hapus Akun
                        </h4>

                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>

                    </div>

                    <div class="modal-body">

                        <p>
                            Apakah Anda yakin ingin menghapus akun ini?
                        </p>

                        <p class="text-danger">
                            <strong>Tindakan ini tidak dapat dibatalkan.</strong>
                        </p>

                        <div class="form-group">

                            <label>Password</label>

                            <div class="input-group">

                                <input id="delete_password" name="password" type="password" class="form-control" placeholder="Masukkan password">

                                <div class="input-group-append">

                                    <span class="input-group-text toggle-password" data-target="#delete_password" style="cursor:pointer;">
                                        <i class="fas fa-eye"></i>
                                    </span>

                                </div>

                            </div>

                            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />

                        </div>

                    </div>

                    <div class="modal-footer justify-content-between">

                        <button type="button" class="btn btn-default" data-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>

                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Ya, Hapus Akun
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>

<script>

document.querySelectorAll('.toggle-password').forEach(function(button){

    button.addEventListener('click',function(){

        let input=document.querySelector(this.dataset.target);
        let icon=this.querySelector('i');

        if(input.type==='password'){

            input.type='text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');

        }else{

            input.type='password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');

        }

    });

});

</script>