@extends('layouts.app')
@section('title', 'Buku Tamu')
@section('content')
    @if ($isAdmin)
        <div class="page-heading">
            <div><span class="eyebrow">Layanan perpustakaan</span><h1>Buku Tamu</h1><p>Tampilkan QR agar pengunjung dapat membuka halaman ini dan mencatat kedatangan.</p></div>
        </div>
        <section class="panel guestbook-qr-panel">
            <div class="panel-header"><div><h2 class="section-title">QR Buku Tamu</h2><p class="section-subtitle">Pindai dengan kamera HP untuk membuka halaman konfirmasi kunjungan.</p></div></div>
            <div class="panel-body guestbook-qr-content">
                @if ($guestbookUrl)
                    <img class="guestbook-qr" src="{{ $guestbookQrPreviewUrl }}" alt="QR Code untuk {{ $guestbookUrl }}" width="320" height="320" onerror="this.hidden=true; document.getElementById('guestbook-qr-error').hidden=false;">
                    <div>
                        <strong>Link Buku Tamu</strong>
                        <p><a class="text-link" href="{{ $guestbookUrl }}">{{ $guestbookUrl }}</a></p>
                        <p class="form-hint">Coba buka link ini dari HP pada jaringan yang akan digunakan untuk memindai QR.</p>
                        <p id="guestbook-qr-error" class="field-error" role="alert" hidden>QR tidak dapat dimuat. Periksa koneksi internet atau coba lagi nanti.</p>
                        <div class="inline-actions">
                            <a class="button button-light button-small" href="{{ $guestbookQrLargeUrl }}" target="_blank" rel="noopener">Perbesar QR</a>
                            <a class="button button-light button-small" href="{{ route('guestbook.qr.download') }}">Unduh QR (SVG)</a>
                            <button class="button button-light button-small guestbook-print" type="button" onclick="window.print()">Cetak QR</button>
                        </div>
                    </div>
                @else
                    <div class="alert alert-error" role="alert">
                        Alamat jaringan server belum dapat dideteksi otomatis untuk membuat QR. Pastikan server terhubung ke jaringan lokal, lalu muat ulang halaman ini.
                    </div>
                @endif
            </div>
        </section>
    @else
        <div class="page-heading"><div><span class="eyebrow">Layanan perpustakaan</span><h1>Buku Tamu</h1><p>Konfirmasikan kedatangan Anda. Nama dan waktu akan dicatat dari akun serta waktu server.</p></div></div>
        <section class="panel form-panel">
            <div class="detail-grid">
                <div class="detail-item"><div class="detail-label">Nama</div><div class="detail-value">{{ auth()->user()->nama }}</div></div>
                <div class="detail-item"><div class="detail-label">Waktu konfirmasi</div><div class="detail-value">Dicatat otomatis saat tombol dikonfirmasi</div></div>
            </div>
            <form method="POST" action="{{ route('guestbook.store') }}" class="detail-actions">
                @csrf
                <button class="button button-gold" type="submit">Konfirmasi Kedatangan</button>
            </form>
        </section>
    @endif

    <section class="panel">
        <div class="panel-header"><div><h2 class="section-title">{{ $isAdmin ? 'Daftar Pengunjung' : 'Riwayat Kunjungan Saya' }}</h2><p class="section-subtitle">{{ $isAdmin ? 'Semua kunjungan tercatat.' : 'Hanya riwayat akun Anda yang ditampilkan.' }}</p></div></div>
        <div class="panel-body">
            <div class="table-scroll"><table class="data-table">
                <thead><tr>@if ($isAdmin)<th>Nama</th><th>Email</th>@endif<th>Tanggal</th><th>Jam kedatangan</th></tr></thead>
                <tbody>
                    @forelse ($visits as $visit)
                        <tr>
                            @if ($isAdmin)<td>{{ $visit->user?->nama ?? 'Akun tidak tersedia' }}</td><td>{{ $visit->user?->email ?? '—' }}</td>@endif
                            <td>{{ $visit->visited_at?->translatedFormat('d M Y') ?? '—' }}</td>
                            <td>{{ $visit->visited_at?->format('H:i:s') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isAdmin ? 4 : 2 }}"><div class="empty-state"><strong>Belum ada kunjungan</strong>{{ $isAdmin ? 'Data pengunjung akan muncul setelah konfirmasi.' : 'Kunjungan yang Anda konfirmasi akan tampil di sini.' }}</div></td></tr>
                    @endforelse
                </tbody>
            </table></div>
            @if ($visits->hasPages())<div class="pagination-wrap">{{ $visits->links() }}</div>@endif
        </div>
    </section>
@endsection
