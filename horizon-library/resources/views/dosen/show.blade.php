@extends('layouts.app')
@section('title', 'Detail Dosen')
@section('content')
    <div class="page-heading lecturer-detail-heading"><div class="lecturer-detail-identity">@include('dosen.partials.avatar', ['lecturer' => $dosen, 'sizeClass' => 'lecturer-avatar-large'])<span><span class="eyebrow">Komunitas kampus</span><h1>{{ $dosen->nama }}</h1><p>Profil dosen kampus.</p></span></div><a class="button button-light" href="{{ route('dosen.index') }}">Kembali ke Dosen</a></div>
    <section class="panel form-panel"><div class="detail-grid">
        <div class="detail-item"><div class="detail-label">NIDN</div><div class="detail-value">{{ $dosen->NIDN }}</div></div><div class="detail-item"><div class="detail-label">Program studi / keahlian</div><div class="detail-value">{{ $dosen->prodi }}</div></div>
        <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value">{{ ucfirst($dosen->status) }}</div></div><div class="detail-item"><div class="detail-label">Email akun</div><div class="detail-value">{{ $dosen->user?->email ?: '—' }}</div></div>
    </div><div class="detail-actions"><a class="button button-gold" href="{{ route('dosen.edit', $dosen) }}">Edit Dosen</a></div></section>
@endsection