@extends('layouts.app')
@section('title','Tambah Instrumen')
@section('page_title','Tambah Instrumen')
@section('page_subtitle','Menambahkan data referensi baru ke database')
@section('content')
<div class="card form-card narrow-card"><div class="card-header"><div><span class="eyebrow">CREATE RECORD</span><h3>Data Instrumen Baru</h3></div></div><form method="POST" action="{{ route('instruments.store') }}" class="form-stack">@csrf @include('instruments.form')<div class="form-actions"><button class="btn btn-primary">Simpan Instrumen</button><a class="btn btn-light" href="{{ route('instruments.index') }}">Batal</a></div></form></div>
@endsection
