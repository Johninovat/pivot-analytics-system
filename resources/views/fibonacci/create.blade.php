@extends('layouts.app')
@section('title','Fibonacci')
@section('page_title','Kalkulator Fibonacci')
@section('page_subtitle','Hitung retracement dan extension berdasarkan swing High, Low, dan arah tren')
@section('content')
<div class="module-grid">
    <div class="card form-card">
        <div class="card-header"><div><span class="eyebrow">INPUT DATA</span><h3>Swing Analysis</h3><p>Pilih arah tren untuk menentukan orientasi retracement dan extension.</p></div><span class="module-code purple-code">FIB</span></div>
        <form method="POST" action="{{ route('fibonacci.store') }}" class="form-stack">@csrf
            <div class="form-grid two">
                <div class="form-group"><label>Instrumen <small>opsional</small></label><select name="instrument_id"><option value="">— Input manual —</option>@foreach($instruments as $item)<option value="{{ $item->id }}" @selected(old('instrument_id')==$item->id)>{{ $item->symbol }} — {{ $item->name }}</option>@endforeach</select></div>
                <div class="form-group"><label>Tanggal Analisis</label><input type="date" name="calculation_date" value="{{ old('calculation_date', now()->toDateString()) }}" required></div>
            </div>
            <div class="trend-selector">
                <label class="trend-option"><input type="radio" name="trend" value="uptrend" @checked(old('trend','uptrend')==='uptrend')><span class="trend-card"><b>↗ Uptrend</b><small>Swing bergerak dari Low menuju High</small></span></label>
                <label class="trend-option"><input type="radio" name="trend" value="downtrend" @checked(old('trend')==='downtrend')><span class="trend-card"><b>↘ Downtrend</b><small>Swing bergerak dari High menuju Low</small></span></label>
            </div>
            <div class="form-grid two">
                <div class="form-group"><label>Swing High</label><input type="number" step="0.000001" name="high" value="{{ old('high') }}" required placeholder="2350.500000"></div>
                <div class="form-group"><label>Swing Low</label><input type="number" step="0.000001" name="low" value="{{ old('low') }}" required placeholder="2310.250000"></div>
            </div>
            <div class="form-group"><label>Catatan Analisis <small>opsional</small></label><textarea name="notes" rows="4" placeholder="Catatan mengenai kondisi tren, time frame, atau strategi...">{{ old('notes') }}</textarea></div>
            <div class="form-actions"><button class="btn btn-primary" type="submit">Hitung & Simpan</button><button class="btn btn-light" type="reset">Reset Form</button></div>
        </form>
    </div>

    <aside class="card info-card">
        <span class="eyebrow">LEVEL YANG DIHITUNG</span><h3>Retracement & Extension</h3><p>Sistem menghasilkan level koreksi dan proyeksi menggunakan rasio Fibonacci populer.</p>
        <div class="ratio-grid"><div><strong>23.6%</strong><small>Retracement</small></div><div><strong>38.2%</strong><small>Retracement</small></div><div><strong>50%</strong><small>Retracement</small></div><div><strong>61.8%</strong><small>Golden Ratio</small></div><div><strong>78.6%</strong><small>Retracement</small></div><div><strong>127.2%</strong><small>Extension</small></div><div><strong>161.8%</strong><small>Extension</small></div><div><strong>200%</strong><small>Extension</small></div></div>
        <div class="formula-box"><span>Range</span><strong>Range = High − Low</strong></div>
        <div class="info-note">Arah tren memengaruhi posisi matematis level. Hasil disimpan sebagai JSON pada tabel calculations.</div>
    </aside>
</div>
@endsection
