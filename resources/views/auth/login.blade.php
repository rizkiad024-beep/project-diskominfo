@extends('layouts.portal')

@section('content')
    <div class="container page">
        <div class="page-title"><span class="eyebrow">Akun Pelapor</span><h1>Masuk</h1><p>Masuk untuk membuat tiket baru dengan akun Anda.</p></div>
        <div class="form-card">
            @if ($errors->any())<div class="alert alert-error">Mohon periksa kembali isian yang ditandai.</div>@endif
            <form method="post" action="{{ route('login.authenticate') }}">@csrf
                <div class="field"><label for="email">Alamat email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>@error('email')<p class="help">{{ $message }}</p>@enderror</div>
                <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" required>@error('password')<p class="help">{{ $message }}</p>@enderror</div>
                <div class="field"><label><input name="remember" type="checkbox" value="1" @checked(old('remember')) style="display:inline;width:auto;margin-right:6px">Ingat saya</label></div>
                <button class="submit" type="submit">Masuk</button>
            </form>
            <p class="help" style="margin-top:16px"><a class="text-link" href="{{ route('password.request') }}">Lupa kata sandi?</a></p>
            <p class="help" style="margin-top:16px">Belum punya akun? <a class="text-link" href="{{ route('register') }}">Daftar sekarang</a>.</p>
        </div>
    </div>
@endsection
