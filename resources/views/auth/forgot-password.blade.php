@extends('layouts.portal')

@section('content')
    <div class="container page"><div class="form-card" style="max-width:560px">
        <h1>Atur ulang kata sandi</h1><p>Masukkan email akun Anda. Kami akan mengirimkan tautan pengaturan ulang bila akun tersedia.</p>
        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        <form method="post" action="{{ route('password.email') }}">@csrf
            <div class="field"><label for="email">Alamat email</label><input id="email" name="email" type="email" required autofocus>@error('email')<p class="help">{{ $message }}</p>@enderror</div>
            <button class="submit" type="submit">Kirim tautan</button>
        </form>
    </div></div>
@endsection
