@extends('layouts.app')
@section('title','Activity Log')
@section('page_title','Activity Log')
@section('page_subtitle','Audit trail aktivitas penting yang terjadi di dalam sistem')
@section('content')
<div class="card filter-card">
    <form method="GET" action="{{ route('activities.index') }}" class="filter-grid activity-filter-grid">
        <div class="form-group"><label>Pencarian</label><input name="search" value="{{ request('search') }}" placeholder="Aksi, deskripsi, atau IP..."></div>
        <div class="form-group"><label>Jenis Aktivitas</label><select name="action"><option value="">Semua aktivitas</option>@foreach($actions as $action)<option value="{{ $action }}" @selected(request('action')===$action)>{{ $action }}</option>@endforeach</select></div>
        <div class="form-group"><label>Dari</label><input type="date" name="date_from" value="{{ request('date_from') }}"></div>
        <div class="form-group"><label>Sampai</label><input type="date" name="date_to" value="{{ request('date_to') }}"></div>
        <div class="filter-actions"><button class="btn btn-primary">Terapkan</button><a class="btn btn-light" href="{{ route('activities.index') }}">Reset</a></div>
    </form>
</div>

<div class="card table-card">
    <div class="card-header"><div><span class="eyebrow">AUDIT DATABASE</span><h3>{{ $activities->total() }} Aktivitas Tercatat</h3></div></div>
    <div class="table-wrap"><table><thead><tr><th>Waktu</th><th>Aksi</th><th>Deskripsi</th><th>IP Address</th></tr></thead><tbody>
        @forelse($activities as $activity)
        <tr><td>{{ $activity->created_at->format('d/m/Y H:i:s') }}</td><td><span class="badge badge-blue">{{ $activity->action }}</span></td><td>{{ $activity->description }}</td><td><code>{{ $activity->ip_address ?? '—' }}</code></td></tr>
        @empty<tr><td colspan="4" class="empty-state">Belum ada aktivitas yang tercatat.</td></tr>@endforelse
    </tbody></table></div>
    {{ $activities->links('partials.pagination') }}
</div>
@endsection
