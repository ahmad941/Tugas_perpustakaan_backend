@extends('layouts.app')

@section('title', 'Mahasiswa')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">Komunitas kampus</span>
            <h1>Mahasiswa</h1>
            <p>Direktori anggota mahasiswa perpustakaan.</p>
        </div>
        <a class="button button-gold" href="{{ route('mahasiswa.create') }}">+ Tambah Mahasiswa</a>
    </div>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Direktori mahasiswa</h2>
                <p class="section-subtitle">{{ $mahasiswa->total() }} anggota</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="toolbar">
                <form class="filter-form student-search-form" method="GET" action="{{ route('mahasiswa.index') }}">
                    <div class="filter-search">
                        <label class="field" for="student-search">
                            <span>Cari mahasiswa</span>
                            <input id="student-search" name="q" type="search" value="{{ request('q') }}" placeholder="Nama atau NIM...">
                        </label>
                    </div>
                    <button class="button button-light" type="submit">Cari</button>
                    @if (request()->filled('q'))
                        <a class="button button-light" href="{{ route('mahasiswa.index') }}">Reset</a>
                    @endif
                </form>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr><th>Mahasiswa</th><th>NIM</th><th>Program studi</th><th>Angkatan</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswa as $student)
                            @php
                                $studentName = $student->nama ?: $student->user?->nama ?: 'Mahasiswa';
                                $nameParts = preg_split('/\s+/u', trim($studentName), -1, PREG_SPLIT_NO_EMPTY);
                                $initials = mb_strtoupper(mb_substr($nameParts[0] ?? 'M', 0, 1).(count($nameParts) > 1 ? mb_substr($nameParts[count($nameParts) - 1], 0, 1) : ''));
                            @endphp
                            <tr>
                                <td>
                                    <div class="student-profile">
                                        <a class="student-avatar-link" href="{{ route('mahasiswa.show', $student) }}" aria-label="Lihat profil {{ $studentName }}">@include('mahasiswa.partials.avatar', ['student' => $student, 'initials' => $initials])</a>
                                        <span class="student-profile-copy">
                                            <a class="cell-title" href="{{ route('mahasiswa.show', $student) }}">{{ $studentName }}</a>
                                            <span class="cell-meta">{{ $student->user?->email ?: 'Anggota mahasiswa' }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td>{{ $student->NIM }}</td>
                                <td>{{ $student->prodi }}</td>
                                <td>{{ $student->angkatan }}</td>
                                <td><span class="badge {{ strtolower($student->status) === 'aktif' ? 'badge-green' : 'badge-gold' }}">{{ ucfirst($student->status) }}</span></td>
                                <td>
                                    <div class="inline-actions">
                                        <a class="button button-light button-small" href="{{ route('mahasiswa.show', $student) }}">Detail</a>
                                        <a class="button button-light button-small" href="{{ route('mahasiswa.edit', $student) }}">Edit</a>
                                        <form method="POST" action="{{ route('mahasiswa.destroy', $student) }}" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger button-small" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="empty-state"><strong>Mahasiswa tidak ditemukan</strong>Coba periksa nama atau NIM yang dicari.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($mahasiswa->hasPages())
                <div class="pagination-wrap">
                    <span>Menampilkan {{ $mahasiswa->firstItem() }}–{{ $mahasiswa->lastItem() }} dari {{ $mahasiswa->total() }} mahasiswa</span>
                    {{ $mahasiswa->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
