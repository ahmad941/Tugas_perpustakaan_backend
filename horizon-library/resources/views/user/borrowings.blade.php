@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">Riwayat peminjaman</span>
            <h1>Peminjaman</h1>
        </div>
    </div>

    <section class="panel">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tanggal pinjam</th>
                        <th>Jatuh tempo</th>
                        <th>Status</th>
                        <th>Pengembalian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        <tr>
                            <td>
                                <a class="cell-title" href="{{ route('books.show', $borrowing->details->first()?->book) }}">
                                    {{ $borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Judul buku tidak tersedia' }}
                                </a>
                                <span class="cell-meta">{{ $borrowing->details->sum('jumlah') }} item</span>
                            </td>
                            <td>{{ $borrowing->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $borrowing->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $borrowing->displayStatus() === 'dikembalikan' ? 'badge-green' : ($borrowing->displayStatus() === 'terlambat' ? 'badge-red' : 'badge-gold') }}">
                                    {{ ucfirst($borrowing->displayStatus()) }}
                                </span>
                            </td>
                            <td>{{ $borrowing->returned_at?->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <strong>Belum ada peminjaman</strong>
                                    Anda belum memiliki riwayat peminjaman saat ini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
