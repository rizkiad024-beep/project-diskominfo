@extends('layouts.portal')

@section('content')
    <div class="container page"><div class="form-card" style="max-width:560px">
        <h1>Buat kata sandi baru</h1>
        <form method="post" action="{{ route('password.update') }}">@csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="field"><label for="email">Alamat email</label><input id="email" name="email" type="email" value="{{ request('email') }}" required></div>
            <div class="field"><label for="password">Kata sandi baru</label><input id="password" name="password" type="password" minlength="12" required><p class="help">Minimal 12 karakter dengan huruf besar, kecil, angka, dan simbol.</p>@error('password')<p class="help">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="password_confirmation">Konfirmasi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="12" required></div>
            <button class="submit" type="submit">Simpan kata sandi</button>
        </form>
    </div></div>
@endsection
