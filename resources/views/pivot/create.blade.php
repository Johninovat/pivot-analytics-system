@extends('layouts.app')
@section('title','Pivot Point')
@section('page_title','Kalkulator Pivot Point')
@section('page_subtitle','Hitung level support dan resistance berdasarkan High, Low, dan Close')
@section('content')
<div class="module-grid">
    <div class="card form-card">
        <div class="card-header"><div><span class="eyebrow">INPUT DATA</span><h3>Data Harga</h3><p>Data akan divalidasi dan hasil otomatis disimpan ke database.</p></div><span class="module-code">PVT</span></div>
        <form method="POST" action="{{ route('pivot.store') }}" class="form-stack">@csrf
            <div class="form-grid two">
                <div class="form-group"><label>Instrumen <small>opsional</small></label><select name="instrument_id"><option value="">— Input manual —</option>@foreach($instruments as $item)<option value="{{ $item->id }}" @selected(old('instrument_id')==$item->id)>{{ $item->symbol }} — {{ $item->name }}</option>@endforeach</select></div>
                <div class="form-group"><label>Tanggal Analisis</label><input type="date" name="calculation_date" value="{{ old('calculation_date', now()->toDateString()) }}" required></div>
            </div>
            <div class="form-grid three">
                <div class="form-group"><label>High</label><input type="number" step="0.000001" name="high" value="{{ old('high') }}" placeholder="2350.500000" required><small>Harga tertinggi periode</small></div>
                <div class="form-group"><label>Low</label><input type="number" step="0.000001" name="low" value="{{ old('low') }}" placeholder="2310.250000" required><small>Harga terendah periode</small></div>
                <div class="form-group"><label>Close</label><input type="number" step="0.000001" name="close" value="{{ old('close') }}" placeholder="2338.750000" required><small>Harga penutupan periode</small></div>
            </div>
            <div class="form-group"><label>Catatan Analisis <small>opsional</small></label><textarea name="notes" rows="4" placeholder="Contoh: Analisis untuk sesi perdagangan berikutnya...">{{ old('notes') }}</textarea></div>
            <div class="form-actions"><button class="btn btn-primary" type="submit">Hitung & Simpan</button><button class="btn btn-light" type="reset">Reset Form</button></div>
        </form>
    </div>

    <aside class="card info-card">
        <span class="eyebrow">METODOLOGI</span><h3>Classic Pivot Point</h3>
        <p>Metode ini menggunakan harga periode sebelumnya untuk menghasilkan titik pivot serta tiga tingkat support dan resistance.</p>
        <div class="formula-box"><span>Pivot utama</span><strong>P = (H + L + C) / 3</strong></div>
        <div class="level-list"><div><b>R3</b><span>Resistance 3</span></div><div><b>R2</b><span>Resistance 2</span></div><div><b>R1</b><span>Resistance 1</span></div><div class="primary"><b>P</b><span>Pivot Point</span></div><div><b>S1</b><span>Support 1</span></div><div><b>S2</b><span>Support 2</span></div><div><b>S3</b><span>Support 3</span></div></div>
        <div class="info-note">Validasi sistem: High harus lebih besar dari Low dan Close harus berada di antara Low–High.</div>
    </aside>
</div>
@endsection
