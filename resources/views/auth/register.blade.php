<x-guest-layout>
    <h2 class="auth-form-title">Buat Akun Baru</h2>
    <p class="auth-form-sub">Daftarkan diri Anda untuk mulai mengakses katalog materi.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-group">
            <label for="name" class="auth-label">Nama Lengkap</label>
            <input id="name" class="auth-input" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus autocomplete="name">
            @error('name')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-group">
            <label for="email" class="auth-label">Alamat Email</label>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="username">
            @error('email')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-group">
            <label for="password" class="auth-label">Password</label>
            <input id="password" class="auth-input" type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-group">
            <label for="password_confirmation" class="auth-label">Konfirmasi Password</label>
            <input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">
            @error('password_confirmation')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="auth-btn" style="margin-top:6px;">Daftar Akun</button>

        <p style="text-align:center;margin:18px 0 0;font-size:13px;color:#64748b;">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:#4f46e5;font-weight:700;text-decoration:none;">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
