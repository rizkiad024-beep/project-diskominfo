@extends('layouts.portal')

@section('content')
    <div class="container page">
        <div class="page-title"><span class="eyebrow">Pusat Bantuan</span><h1>Buka tiket baru</h1><p>Lengkapi informasi berikut agar kami dapat membantu Anda.</p></div>
        <div class="form-card">
            @if (session('ticket-number'))
                <div class="alert alert-success">Tiket Anda berhasil dibuat. Nomor tiket: <span class="ticket-number">{{ session('ticket-number') }}</span><br>Simpan nomor ini untuk mengecek status tiket.</div>
            @endif
            @if ($errors->any())<div class="alert alert-error">Mohon periksa kembali isian yang ditandai.</div>@endif
            @if ($categories->isEmpty())
                <div class="alert alert-error">Belum ada kategori bantuan aktif. Silakan hubungi staf kami.</div>
            @else
                <form method="post" action="{{ route('tickets.store') }}">@csrf
                    <div class="form-grid">
                        <div class="field full"><label>Pelapor</label><input value="{{ auth()->user()->name }} ({{ auth()->user()->email }})" disabled></div>
                        <div class="field"><label for="category_id">Kategori bantuan</label><select id="category_id" name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', request('category')) == $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<p class="help">{{ $message }}</p>@enderror</div>
                        <div class="field"><label for="priority">Prioritas</label><select id="priority" name="priority" required><option value="low" @selected(old('priority') === 'low')>Rendah</option><option value="medium" @selected(old('priority', 'medium') === 'medium')>Sedang</option><option value="high" @selected(old('priority') === 'high')>Tinggi</option></select></div>
                        <div class="field full"><label for="subject">Subjek</label><input id="subject" name="subject" value="{{ old('subject') }}" maxlength="255" required>@error('subject')<p class="help">{{ $message }}</p>@enderror</div>
                        <div class="field full"><label for="description">Detail kendala</label><textarea id="description" name="description" maxlength="5000" required>{{ old('description') }}</textarea><p class="help">Jelaskan kendala, pesan error, dan langkah yang sudah Anda coba.</p>@error('description')<p class="help">{{ $message }}</p>@enderror</div>
                    </div>
                    <button class="submit" type="submit">Kirim tiket</button>
                </form>
            @endif
        </div>
    </div>
@endsection
