@extends('layouts.app')
@section('title','Edit Instrumen')
@section('page_title','Edit Instrumen')
@section('page_subtitle','Memperbarui data master '.$instrument->symbol)
@section('content')
<div class="card form-card narrow-card"><div class="card-header"><div><span class="eyebrow">UPDATE RECORD</span><h3>{{ $instrument->symbol }} — {{ $instrument->name }}</h3></div></div><form method="POST" action="{{ route('instruments.update',$instrument) }}" class="form-stack">@csrf @method('PUT') @include('instruments.form')<div class="form-actions"><button class="btn btn-primary">Simpan Perubahan</button><a class="btn btn-light" href="{{ route('instruments.index') }}">Batal</a></div></form></div>
@endsection
