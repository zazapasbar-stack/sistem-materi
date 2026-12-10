<x-dashboard-layout title="Profil Saya" subtitle="Kelola informasi akun dan keamanan password Anda">
    <div class="grid-2">
        <!-- Informasi Profil -->
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Informasi Profil</h3>
                    <p class="panel-subtitle">Perbarui nama tampilan dan alamat email akun Anda.</p>
                </div>
                <span class="badge badge-indigo">{{ ucfirst($user->role) }}</span>
            </div>
            <div class="panel-body">
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success">Informasi profil berhasil diperbarui.</div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus>
                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </form>
            </div>
        </div>

        <!-- Update Password -->
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Ubah Password</h3>
                    <p class="panel-subtitle">Gunakan password yang kuat dan unik demi keamanan.</p>
                </div>
            </div>
            <div class="panel-body">
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success">Password berhasil diperbarui.</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="update_password_current_password" class="form-label">Password Saat Ini</label>
                        <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
                        @if($errors->updatePassword->has('current_password'))
                            <div class="form-error">{{ $errors->updatePassword->first('current_password') }}</div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="update_password_password" class="form-label">Password Baru</label>
                        <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
                        @if($errors->updatePassword->has('password'))
                            <div class="form-error">{{ $errors->updatePassword->first('password') }}</div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="update_password_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                        @if($errors->updatePassword->has('password_confirmation'))
                            <div class="form-error">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">Perbarui Password</button>
                </form>
            </div>
        </div>
    </div>
</x-dashboard-layout>
