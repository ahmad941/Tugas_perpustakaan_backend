@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')
    <div class="page-heading"><div><span class="eyebrow">Riwayat akun</span><h1>Riwayat Transaksi</h1><p>Daftar peminjaman dan pengembalian buku pada akun Anda.</p></div></div>
    <section class="panel"><div class="table-scroll"><table class="data-table"><thead><tr><th>Buku</th><th>Tanggal pinjam</th><th>Jatuh tempo</th><th>Status</th><th>Tanggal dikembalikan</th></tr></thead><tbody>
        @forelse ($borrowings as $borrowing)
            <tr><td>{{ $borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Judul buku tidak tersedia' }}<span class="cell-meta">{{ $borrowing->details->sum('jumlah') }} item</span></td><td>{{ $borrowing->tanggal_pinjam?->format('d M Y') ?? '—' }}</td><td>{{ $borrowing->tanggal_kembali?->format('d M Y') ?? '—' }}</td><td><span class="badge {{ $borrowing->displayStatus() === 'dikembalikan' ? 'badge-green' : ($borrowing->displayStatus() === 'terlambat' ? 'badge-red' : 'badge-gold') }}">{{ ucfirst($borrowing->displayStatus()) }}</span></td><td>{{ $borrowing->returned_at?->format('d M Y') ?? '—' }}</td></tr>
        @empty<tr><td colspan="5"><div class="empty-state"><strong>Belum ada transaksi</strong>Riwayat transaksi peminjaman Anda akan tampil di sini.</div></td></tr>@endforelse
    </tbody></table></div>@if ($borrowings->hasPages())<div class="pagination-wrap">{{ $borrowings->links() }}</div>@endif</section>
@endsection
