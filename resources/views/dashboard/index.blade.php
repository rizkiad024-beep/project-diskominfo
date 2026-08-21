@extends('layouts.portal')

@php
    $statusLabels = ['open' => 'Terbuka', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'closed' => 'Ditutup'];
    $priorityLabels = ['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi'];
@endphp

@section('content')
<div class="container dashboard-page" id="realtime-dashboard" data-live-url="{{ route('dashboard.live') }}">
    <div class="dashboard-heading">
        <div><span class="eyebrow">Ruang pelanggan</span><h1>Dashboard bantuan</h1><p>Pantau semua komplain dan komunikasi Anda di satu tempat.</p></div>
        <a class="submit" href="{{ route('tickets.create') }}">+ Buat tiket</a>
    </div>

    @if(session('ticket-number'))<div class="alert alert-success">Tiket <strong>{{ session('ticket-number') }}</strong> berhasil dibuat dan sudah muncul di dashboard.</div>@endif
    @if(session('message-sent'))<div class="alert alert-success">{{ session('message-sent') }}</div>@endif

    <section class="profile-strip"><div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->email }}</span></div><div class="live-indicator"><i></i><span>Live update aktif</span></div></section>

    <div class="dashboard-layout">
        <section class="tickets-panel">
            <div class="panel-heading"><div><h2>Daftar komplain</h2><p>Data diperbarui otomatis setiap 12 detik.</p></div><span class="ticket-total">{{ $tickets->count() }} tiket</span></div>
            <div class="table-scroll"><table class="ticket-table"><thead><tr><th>Nama / Gmail</th><th>No. token</th><th>Jenis masalah</th><th>Waktu komplain</th><th>Prioritas</th><th>Status</th></tr></thead><tbody id="ticket-list">
                @forelse($tickets as $ticket)<tr><td><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></td><td><code>{{ $ticket->ticket_number }}</code></td><td><strong>{{ $ticket->category->name }}</strong><small>{{ $ticket->subject }}</small></td><td>{{ $ticket->created_at->format('d M Y, H:i') }}</td><td><span class="priority priority-{{ $ticket->priority }}">{{ $priorityLabels[$ticket->priority] }}</span></td><td><span class="status-label status-{{ $ticket->status }}">{{ $statusLabels[$ticket->status] }}</span></td></tr>@empty<tr><td colspan="6" class="no-tickets">Belum ada komplain. <a href="{{ route('tickets.create') }}">Buat tiket pertama Anda.</a></td></tr>@endforelse
            </tbody></table></div>
        </section>

        <aside class="side-stack">
            <section class="notification-panel"><div class="panel-heading"><div><h2>Notifikasi</h2><p>Pembaruan terbaru Anda</p></div><span class="notification-count">{{ $notifications->count() }}</span></div><div class="notification-list" id="notification-list">@forelse($notifications as $notification)<article class="notification notification-{{ $notification->type }}"><strong>{{ $notification->title }}</strong><p>{{ $notification->message }}</p><small>{{ $notification->created_at->diffForHumans() }}</small></article>@empty<p class="empty-copy">Belum ada notifikasi.</p>@endforelse</div></section>
            <section class="feed-panel"><div class="panel-heading"><div><h2>Live feed</h2><p>Aktivitas tiket terkini</p></div></div><div id="live-feed">@forelse($tickets->take(4) as $ticket)<article class="feed-item"><span class="feed-dot"></span><div><strong>{{ $ticket->ticket_number }} · {{ $statusLabels[$ticket->status] }}</strong><p>{{ $ticket->subject }}</p><small>{{ $ticket->updated_at->diffForHumans() }}</small></div></article>@empty<p class="empty-copy">Aktivitas tiket akan tampil di sini.</p>@endforelse</div></section>
        </aside>
    </div>

    @if($selectedTicket)
    <section class="chat-panel"><div class="panel-heading"><div><h2>Chat dengan tim support</h2><p>{{ $selectedTicket->ticket_number }} · {{ $selectedTicket->subject }}</p></div><span class="status-label status-{{ $selectedTicket->status }}">{{ $statusLabels[$selectedTicket->status] }}</span></div><div class="chat-messages">@forelse($selectedTicket->messages->sortBy('created_at') as $message)<article class="chat-bubble {{ $message->is_staff ? 'support' : 'customer' }}"><strong>{{ $message->is_staff ? 'Tim Support' : $message->user->name }}</strong><p>{{ $message->body }}</p><small>{{ $message->created_at->format('d M, H:i') }}</small></article>@empty<p class="empty-copy">Mulai percakapan untuk memberi detail tambahan kepada tim support.</p>@endforelse</div><form class="chat-form" method="post" action="{{ route('tickets.messages.store', $selectedTicket) }}">@csrf<label class="sr-only" for="message">Pesan</label><textarea id="message" name="body" maxlength="2000" placeholder="Tulis pesan untuk tim support..." required></textarea><button class="submit" type="submit">Kirim</button></form></section>
    @endif
</div>
<script>
(() => { const root = document.getElementById('realtime-dashboard'); if (!root) return; const labels={open:'Terbuka',in_progress:'Diproses',resolved:'Selesai',closed:'Ditutup'}, priorities={low:'Rendah',medium:'Sedang',high:'Tinggi'}; const escape = value => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c])); const refresh = async () => { try { const response=await fetch(root.dataset.liveUrl,{headers:{Accept:'application/json'}}); if(!response.ok)return; const data=await response.json(); document.getElementById('live-feed').innerHTML=data.tickets.slice(0,4).map(t=>`<article class="feed-item"><span class="feed-dot"></span><div><strong>${escape(t.number)} · ${labels[t.status]}</strong><p>${escape(t.subject)}</p><small>${escape(t.updated)}</small></div></article>`).join('') || '<p class="empty-copy">Aktivitas tiket akan tampil di sini.</p>'; document.getElementById('notification-list').innerHTML=data.notifications.map(n=>`<article class="notification notification-${escape(n.type)}"><strong>${escape(n.title)}</strong><p>${escape(n.message)}</p><small>${escape(n.time)}</small></article>`).join('') || '<p class="empty-copy">Belum ada notifikasi.</p>'; } catch (_) {} }; setInterval(refresh,12000); })();
</script>
@endsection
