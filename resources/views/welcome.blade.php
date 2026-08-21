@extends('layouts.portal')

@section('content')
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-copy">
                <span class="eyebrow">Pusat bantuan</span>
                <h1>Bantuan yang jelas, setiap langkahnya.</h1>
                <p>Kirim pertanyaan atau kendala Anda dalam satu tiket. Pantau perkembangannya dan tetap terhubung dengan tim support.</p>
                <div class="actions">
                    <a class="button button-primary" href="{{ route('tickets.create') }}">Buka tiket baru <span aria-hidden="true">&rarr;</span></a>
                    <a class="button button-light" href="{{ route('tickets.check') }}">Cek status tiket</a>
                </div>
            </div>
            <div class="hero-visual" aria-hidden="true">
                <div class="ticket-preview">
                    <div class="preview-top"><span class="preview-title">Tiket bantuan</span><span class="preview-dots"><i></i><i></i><i></i></span></div>
                    <div class="ticket-code">TKT-8Q2F4A</div>
                    <div class="preview-subject">Permintaan bantuan akun</div>
                    <div class="preview-row"><span>Status tiket</span><span class="status-label status-in_progress">Diproses</span></div>
                    <div class="preview-row"><span>Progres penanganan</span><strong>68%</strong></div>
                    <div class="preview-progress"><i></i></div>
                    <div class="preview-agent"><span class="agent-avatar">TS</span><span><strong>Tim Support</strong><small>Pembaruan terakhir beberapa menit lalu</small></span></div>
                </div>
            </div>
        </div>
    </section>

    <div class="container quick-links" aria-label="Pilihan bantuan">
        <a href="{{ route('tickets.create') }}"><span class="link-icon blue">+</span><span><strong>Buka Tiket</strong><small>Sampaikan kendala atau pertanyaan</small></span><span class="link-arrow" aria-hidden="true">&rarr;</span></a>
        <a href="{{ route('tickets.check') }}"><span class="link-icon mint">#</span><span><strong>Cek Status</strong><small>Pantau progres tiket Anda</small></span><span class="link-arrow" aria-hidden="true">&rarr;</span></a>
        <a href="#categories"><span class="link-icon amber">?</span><span><strong>Kategori Bantuan</strong><small>Temukan layanan yang tepat</small></span><span class="link-arrow" aria-hidden="true">&rarr;</span></a>
    </div>

    <section id="categories" class="container section">
        <div class="section-heading"><div><span class="eyebrow">Layanan</span><h2>Pilih kategori yang sesuai</h2></div><p>Setiap tiket diteruskan ke tim yang menangani layanan tersebut, sehingga penanganannya lebih cepat dan tepat.</p></div>
        <div class="category-grid">
            @forelse ($categories as $category)
                <a class="category-card" href="{{ route('tickets.create', ['category' => $category->id]) }}">
                    <span class="category-mark">?</span>
                    <h3>{{ $category->name }}</h3>
                    <p>{{ $category->description ?: 'Bantuan dan informasi dari tim kami.' }}</p>
                    <span class="text-link">Buat tiket &rarr;</span>
                </a>
            @empty
                <div class="empty-state">Kategori bantuan belum tersedia. Silakan hubungi administrator.</div>
            @endforelse
        </div>
    </section>
@endsection
