<x-guest-layout>
    <h2 class="auth-form-title">Selamat Datang Kembali</h2>
    <p class="auth-form-sub">Masuk ke akun Anda untuk mengakses dashboard pembelajaran.</p>

    @if (session('status'))
        <div style="padding:10px 14px;border-radius:10px;background:#dcfce7;color:#166534;font-size:13px;margin-bottom:16px;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-group">
            <label for="email" class="auth-label">Alamat Email</label>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="username">
            @error('email')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-group">
            <label for="password" class="auth-label">Password</label>
            <input id="password" class="auth-input" type="password" name="password" placeholder="Masukkan password Anda" required autocomplete="current-password">
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-links">
            <label for="remember_me" style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;">
                <input id="remember_me" type="checkbox" name="remember" style="accent-color:#4f46e5;">
                <span>Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="auth-btn">Masuk ke Dashboard</button>

        @if (Route::has('register'))
            <p style="text-align:center;margin:18px 0 0;font-size:13px;color:#64748b;">
                Belum punya akun siswa?
                <a href="{{ route('register') }}" style="color:#4f46e5;font-weight:700;text-decoration:none;">Daftar Sekarang</a>
            </p>
        @endif
    </form>
</x-guest-layout>
