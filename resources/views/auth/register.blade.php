@extends('layouts.portal')

@section('content')
    <div class="container page">
        <div class="page-title"><span class="eyebrow">Akun Pelapor</span><h1>Daftar akun</h1><p>Buat akun terlebih dahulu untuk membuka dan mengelola tiket Anda.</p></div>
        <div class="form-card">
            @if ($errors->any())<div class="alert alert-error">Mohon periksa kembali isian yang ditandai.</div>@endif
            <form method="post" action="{{ route('register.store') }}">@csrf
                <div class="form-grid">
                    <div class="field full"><label for="name">Nama lengkap</label><input id="name" name="name" value="{{ old('name') }}" required autofocus>@error('name')<p class="help">{{ $message }}</p>@enderror</div>
                    <div class="field full"><label for="email">Alamat email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required>@error('email')<p class="help">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" minlength="12" required><p class="help">Minimal 12 karakter, memakai huruf besar, huruf kecil, angka, dan simbol.</p>@error('password')<p class="help">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="password_confirmation">Konfirmasi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="12" required></div>
                    <div class="field full"><label><input name="privacy_consent" type="checkbox" value="1" required style="display:inline;width:auto;margin-right:6px">Saya menyetujui pemrosesan data untuk penanganan tiket sesuai kebijakan privasi instansi.</label>@error('privacy_consent')<p class="help">Persetujuan diperlukan untuk membuat akun.</p>@enderror</div>
                </div>
                <button class="submit" type="submit">Daftar dan buka tiket</button>
            </form>
            <p class="help" style="margin-top:16px">Sudah punya akun? <a class="text-link" href="{{ route('login') }}">Masuk di sini</a>.</p>
        </div>
    </div>
@endsection
