<section>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="row">

            <div class="col-md-12">

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Demi keamanan akun, gunakan password yang kuat dan mudah Anda ingat.
                </div>

            </div>

            <div class="col-md-12">

                <div class="form-group">
                    <label>Password Lama <span class="text-danger">*</span></label>

                    <div class="input-group">

                        <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">

                        <div class="input-group-append">
                            <span class="input-group-text toggle-password" data-target="#update_password_current_password" style="cursor:pointer;">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>

                    </div>

                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />

                </div>

            </div>

            <div class="col-md-6">

                <div class="form-group">
                    <label>Password Baru <span class="text-danger">*</span></label>

                    <div class="input-group">

                        <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">

                        <div class="input-group-append">
                            <span class="input-group-text toggle-password" data-target="#update_password_password" style="cursor:pointer;">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>

                    </div>

                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />

                </div>

            </div>

            <div class="col-md-6">

                <div class="form-group">
                    <label>Konfirmasi Password Baru <span class="text-danger">*</span></label>

                    <div class="input-group">

                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">

                        <div class="input-group-append">
                            <span class="input-group-text toggle-password" data-target="#update_password_password_confirmation" style="cursor:pointer;">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>

                    </div>

                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />

                </div>

            </div>

            <div class="col-md-12">

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-key"></i> Update Password
                </button>

                @if (session('status') === 'password-updated')

                    <span class="text-success ml-3">
                        Password berhasil diperbarui.
                    </span>

                @endif

            </div>

        </div>

    </form>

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