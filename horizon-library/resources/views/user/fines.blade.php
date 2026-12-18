@extends('layouts.app')

@section('title', 'Denda')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">Informasi denda</span>
            <h1>Denda</h1>
        </div>
    </div>

    <section class="panel">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Jumlah denda</th>
                        <th>Alasan</th>
                        <th>Status pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $entry)
                        @php $borrowing = $entry['borrowing']; @endphp
                        <tr>
                            <td>
                                <a class="cell-title" href="{{ route('books.show', $borrowing->details->first()?->book) }}">
                                    {{ $borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Judul buku tidak tersedia' }}
                                </a>
                                <span class="cell-meta">{{ $borrowing->tanggal_kembali?->format('d M Y') ?? '-' }}</span>
                            </td>
                            <td>Rp{{ number_format($entry['amount'], 0, ',', '.') }}</td>
                            <td>{{ $entry['reason'] }}</td>
                            <td>
                                <span class="badge {{ $entry['status'] === 'Belum dibayar' ? 'badge-red' : 'badge-green' }}">
                                    {{ $entry['status'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <strong>Tidak ada denda</strong>
                                    Semua peminjaman Anda sudah dalam kondisi aman.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
