@extends('layouts.app')
@section('title', 'Edit Mahasiswa')
@section('content')
    <div class="page-heading"><div><span class="eyebrow">Komunitas kampus</span><h1>Edit Mahasiswa</h1><p>Perbarui data {{ $mahasiswa->nama }}.</p></div></div>
    <section class="panel form-panel"><form method="POST" action="{{ route('mahasiswa.update', $mahasiswa) }}">@csrf @method('PUT') @include('mahasiswa._form')</form></section>
@endsection