@extends('layouts.app')
@section('title','Instrumen')
@section('page_title','Master Instrumen')
@section('page_subtitle','CRUD, pencarian, dan filter data referensi instrumen')
@section('content')
<div class="card filter-card">
    <form method="GET" action="{{ route('instruments.index') }}" class="filter-grid instrument-filter-grid">
        <div class="form-group"><label>Pencarian</label><input name="search" value="{{ request('search') }}" placeholder="Symbol, nama, mata uang..."></div>
        <div class="form-group"><label>Market</label><select name="market_type"><option value="">Semua market</option>@foreach(['Forex','Commodity','Index','Crypto','Stock'] as $type)<option value="{{ $type }}" @selected(request('market_type')===$type)>{{ $type }}</option>@endforeach</select></div>
        <div class="form-group"><label>Status</label><select name="status"><option value="">Semua status</option><option value="active" @selected(request('status')==='active')>Aktif</option><option value="inactive" @selected(request('status')==='inactive')>Nonaktif</option></select></div>
        <div class="filter-actions"><button class="btn btn-primary">Terapkan</button><a class="btn btn-light" href="{{ route('instruments.index') }}">Reset</a></div>
    </form>
</div>

<div class="card table-card">
    <div class="card-header"><div><span class="eyebrow">MASTER DATA</span><h3>{{ $instruments->total() }} Instrumen</h3><p>Instrumen aktif dapat dipilih pada form Pivot dan Fibonacci.</p></div><a class="btn btn-primary" href="{{ route('instruments.create') }}">+ Tambah Instrumen</a></div>
    <div class="table-wrap"><table><thead><tr><th>Symbol</th><th>Nama</th><th>Market</th><th>Mata Uang</th><th>Status</th><th>Total Analisis</th><th>Aksi</th></tr></thead><tbody>
        @forelse($instruments as $item)<tr>
            <td><span class="symbol-pill">{{ $item->symbol }}</span></td><td><strong>{{ $item->name }}</strong><small class="table-sub">{{ \Illuminate\Support\Str::limit($item->description,55) }}</small></td><td>{{ $item->market_type }}</td><td>{{ $item->currency }}</td><td><span class="badge {{ $item->is_active ? 'badge-green':'badge-gray' }}">{{ $item->is_active ? 'Aktif':'Nonaktif' }}</span></td><td>{{ $item->calculations_count }}</td>
            <td><div class="row-actions"><a class="btn btn-light btn-xs" href="{{ route('instruments.edit',$item) }}">Edit</a><form method="POST" action="{{ route('instruments.destroy',$item) }}" onsubmit="return confirm('Hapus instrumen ini?')">@csrf @method('DELETE')<button class="btn btn-danger-soft btn-xs">Hapus</button></form></div></td>
        </tr>@empty<tr><td colspan="7" class="empty-state">Tidak ada instrumen sesuai filter.</td></tr>@endforelse
    </tbody></table></div>
    {{ $instruments->links('partials.pagination') }}
</div>
@endsection
