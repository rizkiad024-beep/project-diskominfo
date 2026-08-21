@extends('layouts.portal')

@section('content')
    <div class="container page">
        <div class="page-title"><span class="eyebrow">Pelacakan Tiket</span><h1>Cek status tiket</h1><p>Masukkan nomor tiket dan alamat email yang digunakan saat membuat tiket.</p></div>
        <div class="form-card" style="max-width:560px">
            <form method="post" action="{{ route('tickets.status') }}">@csrf
                <div class="field"><label for="ticket_number">Nomor tiket</label><input id="ticket_number" name="ticket_number" value="{{ old('ticket_number') }}" placeholder="Contoh: TKT-ABC123" required autofocus>@error('ticket_number')<p class="help">{{ $message }}</p>@enderror</div>
                <div class="field"><label for="email">Alamat email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required>@error('email')<p class="help">{{ $message }}</p>@enderror</div>
                <button class="submit" type="submit">Lihat status</button>
            </form>
        </div>
        @isset($ticket)
            <div class="status-card" style="margin-top:22px">
                <div class="status-head"><div><small style="color:var(--muted);font-weight:700">NOMOR TIKET</small><div class="ticket-number">{{ $ticket->ticket_number }}</div></div><span class="status-label status-{{ $ticket->status }}">{{ match($ticket->status) {'open' => 'Terbuka', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'closed' => 'Ditutup', default => $ticket->status} }}</span></div>
                <div class="status-grid"><div><small>Subjek</small><strong>{{ $ticket->subject }}</strong></div><div><small>Kategori</small><strong>{{ $ticket->category->name }}</strong></div><div><small>Prioritas</small><strong>{{ ucfirst($ticket->priority) }}</strong></div><div><small>Dibuat pada</small><strong>{{ $ticket->created_at->translatedFormat('d M Y, H:i') }}</strong></div></div>
                <div class="status-description"><small>Detail kendala</small><p>{{ $ticket->description }}</p></div>
            </div>
        @endisset
    </div>
@endsection
