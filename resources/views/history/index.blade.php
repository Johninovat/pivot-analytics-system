@extends('layouts.app')
@section('title','Histori')
@section('page_title','Histori Perhitungan')
@section('page_subtitle','Cari, filter, ubah catatan, dan kelola data analisis tersimpan')
@section('content')
<div class="card filter-card">
    <form method="GET" action="{{ route('history.index') }}" class="filter-grid">
        <div class="form-group"><label>Pencarian</label><input type="text" name="search" value="{{ request('search') }}" placeholder="Instrumen atau catatan..."></div>
        <div class="form-group"><label>Jenis</label><select name="type"><option value="">Semua jenis</option><option value="pivot" @selected(request('type')==='pivot')>Pivot</option><option value="fibonacci" @selected(request('type')==='fibonacci')>Fibonacci</option></select></div>
        <div class="form-group"><label>Instrumen</label><select name="instrument_id"><option value="">Semua instrumen</option>@foreach($instruments as $item)<option value="{{ $item->id }}" @selected(request('instrument_id')==$item->id)>{{ $item->symbol }}</option>@endforeach</select></div>
        <div class="form-group"><label>Dari</label><input type="date" name="date_from" value="{{ request('date_from') }}"></div>
        <div class="form-group"><label>Sampai</label><input type="date" name="date_to" value="{{ request('date_to') }}"></div>
        <div class="filter-actions"><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-light" href="{{ route('history.index') }}">Reset</a></div>
    </form>
</div>

<div class="card table-card">
    <div class="card-header"><div><span class="eyebrow">DATABASE RECORDS</span><h3>{{ $calculations->total() }} Data Ditemukan</h3></div><a class="btn btn-light btn-sm" href="{{ route('reports.index', request()->query()) }}">Buka Laporan</a></div>
    <div class="table-wrap"><table><thead><tr><th>ID</th><th>Tanggal</th><th>Instrumen</th><th>Jenis</th><th>High</th><th>Low</th><th>Trend</th><th>Catatan</th><th>Aksi</th></tr></thead><tbody>
    @forelse($calculations as $row)
    <tr>
        <td>#{{ $row->id }}</td><td>{{ $row->calculation_date->format('d/m/Y') }}</td><td><span class="symbol-pill">{{ $row->instrument?->symbol ?? 'Manual' }}</span></td>
        <td><span class="badge {{ $row->calculation_type==='pivot' ? 'badge-blue':'badge-purple' }}">{{ ucfirst($row->calculation_type) }}</span></td>
        <td>{{ number_format((float)$row->high,4) }}</td><td>{{ number_format((float)$row->low,4) }}</td><td>{{ $row->trend ? ucfirst($row->trend) : '—' }}</td>
        <td>{{ \Illuminate\Support\Str::limit($row->notes ?: '—', 35) }}</td>
        <td><div class="row-actions"><a class="btn btn-light btn-xs" href="{{ route('history.show',$row) }}">Detail / Edit</a><form method="POST" action="{{ route('history.destroy',$row) }}" onsubmit="return confirm('Hapus histori ini?')">@csrf @method('DELETE')<button class="btn btn-danger-soft btn-xs" type="submit">Hapus</button></form></div></td>
    </tr>
    @empty<tr><td colspan="9" class="empty-state">Tidak ada data sesuai filter.</td></tr>@endforelse
    </tbody></table></div>
    {{ $calculations->links('partials.pagination') }}
</div>
@endsection
