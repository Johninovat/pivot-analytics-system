@extends('layouts.app')
@section('title','Laporan')
@section('page_title','Laporan Analisis')
@section('page_subtitle','Rekap data, filter periode, cetak, dan ekspor CSV')
@section('content')
<div class="card filter-card no-print">
    <form method="GET" action="{{ route('reports.index') }}" class="filter-grid reports-filter">
        <div class="form-group"><label>Jenis</label><select name="type"><option value="">Semua jenis</option><option value="pivot" @selected(request('type')==='pivot')>Pivot</option><option value="fibonacci" @selected(request('type')==='fibonacci')>Fibonacci</option></select></div>
        <div class="form-group"><label>Instrumen</label><select name="instrument_id"><option value="">Semua instrumen</option>@foreach($instruments as $item)<option value="{{ $item->id }}" @selected(request('instrument_id')==$item->id)>{{ $item->symbol }}</option>@endforeach</select></div>
        <div class="form-group"><label>Dari</label><input type="date" name="date_from" value="{{ request('date_from') }}"></div>
        <div class="form-group"><label>Sampai</label><input type="date" name="date_to" value="{{ request('date_to') }}"></div>
        <div class="filter-actions"><button class="btn btn-primary" type="submit">Generate</button><a class="btn btn-light" href="{{ route('reports.index') }}">Reset</a></div>
    </form>
</div>

<div class="print-header"><h2>Laporan Pivot Analytics</h2><p>Dicetak {{ now()->translatedFormat('d F Y H:i') }}</p></div>

<div class="stats-grid report-stats">
    <div class="stat-card"><div class="stat-icon blue">Σ</div><div><span>Total Data</span><strong>{{ $summary['total'] }}</strong><small>Sesuai filter</small></div></div>
    <div class="stat-card"><div class="stat-icon green">P</div><div><span>Pivot</span><strong>{{ $summary['pivot'] }}</strong><small>Perhitungan</small></div></div>
    <div class="stat-card"><div class="stat-icon purple">F</div><div><span>Fibonacci</span><strong>{{ $summary['fibonacci'] }}</strong><small>Perhitungan</small></div></div>
    <div class="stat-card"><div class="stat-icon orange">◇</div><div><span>Instrumen</span><strong>{{ $summary['instruments'] }}</strong><small>Instrumen berbeda</small></div></div>
</div>

<div class="card table-card">
    <div class="card-header"><div><span class="eyebrow">REPORT PREVIEW</span><h3>Maksimal 100 Data Terbaru</h3></div><div class="row-actions no-print"><button class="btn btn-light" type="button" onclick="window.print()">Cetak</button><a class="btn btn-success" href="{{ route('reports.export.csv', request()->query()) }}">↓ Export CSV</a></div></div>
    <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Instrumen</th><th>Jenis</th><th>High</th><th>Low</th><th>Close</th><th>Trend</th><th>Catatan</th></tr></thead><tbody>
        @forelse($rows as $row)<tr><td>{{ $row->calculation_date->format('d/m/Y') }}</td><td>{{ $row->instrument?->symbol ?? 'Manual' }}</td><td>{{ ucfirst($row->calculation_type) }}</td><td>{{ number_format((float)$row->high,4) }}</td><td>{{ number_format((float)$row->low,4) }}</td><td>{{ $row->close!==null ? number_format((float)$row->close,4) : '—' }}</td><td>{{ $row->trend ? ucfirst($row->trend) : '—' }}</td><td>{{ \Illuminate\Support\Str::limit($row->notes ?: '—', 45) }}</td></tr>
        @empty<tr><td colspan="8" class="empty-state">Belum ada data untuk laporan.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
