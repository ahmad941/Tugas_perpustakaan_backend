@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="dashboard-banner">
        <div>
            <span class="eyebrow banner-kicker">Ruang {{ $audience ?? 'Mahasiswa' }}</span>
            <h1>Selamat datang, {{ $user->nama }}</h1>
            <p>Kelola peminjaman, denda, kunjungan, dan koleksi buku Anda di LIBRARY.</p>
        </div>
        <div class="banner-stamp" aria-hidden="true">LEARN<br>·<br>GROW</div>
    </section>

    <section class="stats-grid" aria-label="Ringkasan pengguna">
        <div class="stat-card">
            <span class="stat-mark">P</span>
            <div class="stat-label">Buku pernah dipinjam</div>
            <div class="stat-number">{{ $booksEverBorrowed }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-mark">J</span>
            <div class="stat-label">Sedang dipinjam</div>
            <div class="stat-number">{{ $booksCurrentlyBorrowed }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-mark">D</span>
            <div class="stat-label">Sudah dikembalikan</div>
            <div class="stat-number">{{ $booksReturned }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-mark">F</span>
            <div class="stat-label">Kunjungan Buku Tamu</div>
            <div class="stat-number">{{ $guestbookVisits }}</div>
        </div>
    </section>

    <div class="dashboard-grid">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Ringkasan akun</h2>
                    <p class="section-subtitle">Data transaksi yang tercatat</p>
                </div>
            </div>
            <div class="panel-body dashboard-summary">
                <a class="activity-row" href="{{ route('user.fines') }}"><span>Denda belum dibayar</span><strong>Rp{{ number_format($fineTotal, 0, ',', '.') }}</strong></a>
                <a class="activity-row" href="{{ route('books.index', ['favorites' => 1]) }}"><span>Buku favorit</span><strong>{{ $favorites->count() }}</strong></a>
                <a class="activity-row" href="{{ route('user.transactions') }}"><span>Total peminjaman</span><strong>{{ $borrowings->count() }}</strong></a>
                <a class="activity-row" href="{{ route('user.borrowings') }}"><span>Peminjaman aktif</span><strong>{{ $activeBorrowings->count() }}</strong></a>
                <a class="activity-row" href="{{ route('user.transactions') }}"><span>Transaksi dikembalikan</span><strong>{{ $returnedBorrowings->count() }}</strong></a>
                <div class="cell-meta">Jatuh tempo terdekat: {{ $nearestReturn?->tanggal_kembali?->format('d M Y') ?? 'Tidak ada' }}</div>
            </div>
        </section>
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Aktivitas terbaru</h2>
                    <p class="section-subtitle">Riwayat peminjaman terbaru pada akun Anda</p>
                </div>
                <a class="text-link" href="{{ route('user.transactions') }}">Lihat semua &rarr;</a>
            </div>
            <div class="panel-body">
                @forelse ($recentActivities as $borrowing)
                    <div class="activity-row">
                        <div>
                            <a class="cell-title" href="{{ route('borrowings.show', $borrowing) }}">
                                {{ $borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Rincian buku belum tersedia' }}
                            </a>
                            <span class="cell-meta">
                                Pinjam: {{ $borrowing->tanggal_pinjam?->format('d M Y') ?? '-' }} · Jatuh tempo: {{ $borrowing->tanggal_kembali?->format('d M Y') ?? '-' }}
                            </span>
                        </div>
                        <div class="activity-meta">
                            <span class="badge {{ $borrowing->displayStatus() === 'dikembalikan' ? 'badge-green' : ($borrowing->displayStatus() === 'terlambat' ? 'badge-red' : 'badge-gold') }}">
                                {{ ucfirst($borrowing->displayStatus()) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <strong>Belum ada peminjaman</strong>
                        Mulai jelajahi katalog dan ajukan buku yang Anda butuhkan.
                    </div>
                @endforelse
            </div>
        </section>
        <section class="panel">
            <div class="panel-header"><div><h2 class="section-title">Riwayat pengembalian</h2><p class="section-subtitle">Buku yang sudah Anda kembalikan</p></div><a class="text-link" href="{{ route('user.transactions') }}">Semua transaksi &rarr;</a></div>
            <div class="panel-body">
                @forelse ($returnedBorrowings->take(5) as $borrowing)
                    <div class="activity-row"><div><span class="cell-title">{{ $borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Rincian buku belum tersedia' }}</span><span class="cell-meta">Dikembalikan: {{ $borrowing->returned_at?->format('d M Y') ?? '—' }}</span></div></div>
                @empty
                    <div class="empty-state"><strong>Belum ada pengembalian</strong>Riwayat pengembalian Anda akan tampil di sini.</div>
                @endforelse
            </div>
        </section>
        <section class="panel">
            <div class="panel-header"><div><h2 class="section-title">Buku favorit</h2><p class="section-subtitle">Koleksi yang Anda simpan</p></div><a class="text-link" href="{{ route('books.index', ['favorites' => 1]) }}">Semua favorit &rarr;</a></div>
            <div class="panel-body">
                @forelse ($favorites->take(5) as $book)
                    <div class="activity-row"><div><a class="cell-title" href="{{ route('books.show', $book) }}">{{ $book->judul }}</a><span class="cell-meta">{{ $book->penulis }}</span></div></div>
                @empty
                    <div class="empty-state"><strong>Belum ada buku favorit</strong>Simpan buku dari halaman detail untuk menemukannya kembali.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
