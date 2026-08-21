@extends('layouts.portal')

@section('content')
    <div class="container page"><div class="form-card" style="max-width:560px">
        <h1>Verifikasi alamat email</h1>
        <p>Kami telah mengirim tautan verifikasi ke alamat email Anda. Verifikasi diperlukan sebelum Anda dapat membuat atau melihat tiket.</p>
        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        <form method="post" action="{{ route('verification.send') }}">@csrf<button class="submit" type="submit">Kirim ulang email verifikasi</button></form>
    </div></div>
@endsection
