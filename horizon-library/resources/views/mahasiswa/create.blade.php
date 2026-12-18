@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')
@section('content')
    <div class="page-heading"><div><span class="eyebrow">Komunitas kampus</span><h1>Tambah Mahasiswa</h1><p>Hubungkan anggota ke akun pengguna yang tersedia.</p></div></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('mahasiswa.store') }}">@csrf @include('mahasiswa._form')</form></section>
@endsection