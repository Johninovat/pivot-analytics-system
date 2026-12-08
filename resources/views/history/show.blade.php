@extends('layouts.app')
@section('title','Detail Perhitungan')
@section('page_title','Detail Perhitungan #'.$calculation->id)
@section('page_subtitle','Rekaman lengkap input, hasil kalkulasi, dan catatan analisis')
@section('content')
<div class="detail-head">
    <div><span class="badge {{ $calculation->calculation_type==='pivot' ? 'badge-blue':'badge-purple' }}">{{ strtoupper($calculation->calculation_type) }}</span><h2>{{ $calculation->instrument?->symbol ?? 'Input Manual' }}</h2><p>{{ $calculation->instrument?->name ?? 'Tanpa master instrumen' }} • {{ $calculation->calculation_date->translatedFormat('d F Y') }}</p></div>
    <div class="detail-actions"><a class="btn btn-light" href="{{ route('history.index') }}">← Kembali</a><a class="btn btn-primary" href="{{ $calculation->calculation_type==='pivot' ? route('pivot.create') : route('fibonacci.create') }}">Hitung Baru</a></div>
</div>

<div class="detail-grid">
    <div class="card">
        <div class="card-header"><div><span class="eyebrow">INPUT</span><h3>Data Perhitungan</h3></div></div>
        <div class="data-list">
            @if($calculation->open !== null)<div><span>Open</span><strong>{{ number_format((float)$calculation->open,6) }}</strong></div>@endif
            <div><span>High</span><strong>{{ number_format((float)$calculation->high,6) }}</strong></div>
            <div><span>Low</span><strong>{{ number_format((float)$calculation->low,6) }}</strong></div>
            @if($calculation->close !== null)<div><span>Close</span><strong>{{ number_format((float)$calculation->close,6) }}</strong></div>@endif
            <div><span>Trend</span><strong>{{ $calculation->trend ? ucfirst($calculation->trend) : '—' }}</strong></div>
            <div><span>Instrumen</span><strong>{{ $calculation->instrument?->symbol ?? 'Manual' }}</strong></div>
            <div><span>Dibuat</span><strong>{{ $calculation->created_at->format('d/m/Y H:i') }}</strong></div>
        </div>

        <form method="POST" action="{{ route('history.notes.update', $calculation) }}" class="form-stack notes-edit-form">
            @csrf @method('PATCH')
            <div class="form-group"><label>Catatan Analisis <small>dapat diperbarui</small></label><textarea name="notes" rows="5" placeholder="Tambahkan interpretasi atau catatan hasil...">{{ old('notes', $calculation->notes) }}</textarea></div>
            <button class="btn btn-light" type="submit">Simpan Perubahan Catatan</button>
        </form>
    </div>

    <div class="card result-card">
        <div class="card-header"><div><span class="eyebrow">OUTPUT</span><h3>Hasil Kalkulasi</h3></div></div>
        @if($calculation->calculation_type==='pivot')
            <div class="result-levels">
                @foreach($calculation->result as $label=>$value)
                <div class="result-level {{ $label==='P' ? 'highlight':'' }}"><span>{{ $label }}</span><strong>{{ number_format((float)$value,6) }}</strong></div>
                @endforeach
            </div>
        @else
            <h4 class="result-subtitle">Retracement</h4><div class="result-levels compact">@foreach($calculation->result['retracement'] ?? [] as $label=>$value)<div class="result-level"><span>{{ $label }}</span><strong>{{ number_format((float)$value,6) }}</strong></div>@endforeach</div>
            <h4 class="result-subtitle">Extension</h4><div class="result-levels compact">@foreach($calculation->result['extension'] ?? [] as $label=>$value)<div class="result-level extension"><span>{{ $label }}</span><strong>{{ number_format((float)$value,6) }}</strong></div>@endforeach</div>
        @endif
    </div>
</div>

<div class="card audit-card"><span class="eyebrow">AUDIT TRAIL</span><p>Data memiliki ID database <strong>#{{ $calculation->id }}</strong>. Output disimpan dalam kolom JSON sehingga hasil saat perhitungan dibuat tetap terdokumentasi. Perubahan catatan dan penghapusan histori dicatat pada Activity Log.</p></div>
@endsection
