@extends('layouts.app')
@section('title', 'Detail Mahasiswa')
@section('content')
    @php
        $studentName = $mahasiswa->nama ?: $mahasiswa->user?->nama ?: 'Mahasiswa';
        $nameParts = preg_split('/\s+/u', trim($studentName), -1, PREG_SPLIT_NO_EMPTY);
        $initials = mb_strtoupper(mb_substr($nameParts[0] ?? 'M', 0, 1).(count($nameParts) > 1 ? mb_substr($nameParts[count($nameParts) - 1], 0, 1) : ''));
    @endphp
    <div class="page-heading student-detail-heading"><div class="student-detail-identity">@include('mahasiswa.partials.avatar', ['student' => $mahasiswa, 'initials' => $initials, 'sizeClass' => 'student-avatar-large'])<span><span class="eyebrow">Komunitas kampus</span><h1>{{ $studentName }}</h1><p>Profil anggota perpustakaan.</p></span></div><a class="button button-light" href="{{ route('mahasiswa.index') }}">Kembali ke Mahasiswa</a></div>
    <section class="panel form-panel"><div class="detail-grid">
        <div class="detail-item"><div class="detail-label">NIM</div><div class="detail-value">{{ $mahasiswa->NIM }}</div></div><div class="detail-item"><div class="detail-label">Program studi</div><div class="detail-value">{{ $mahasiswa->prodi }}</div></div>
        <div class="detail-item"><div class="detail-label">Angkatan</div><div class="detail-value">{{ $mahasiswa->angkatan }}</div></div><div class="detail-item"><div class="detail-label">Status</div><div class="detail-value">{{ ucfirst($mahasiswa->status) }}</div></div>
        <div class="detail-item"><div class="detail-label">Email akun</div><div class="detail-value">{{ $mahasiswa->user?->email ?: '—' }}</div></div>
    </div><div class="detail-actions"><a class="button button-gold" href="{{ route('mahasiswa.edit', $mahasiswa) }}">Edit Mahasiswa</a></div></section>
@endsection