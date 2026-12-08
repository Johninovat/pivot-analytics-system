@extends('layouts.app')
@section('title','Dashboard')
@section('page_title','Dashboard Analitik')
@section('page_subtitle','Ringkasan data, tren analisis, dan aktivitas sistem')
@section('content')
<div class="welcome-panel">
    <div><span class="eyebrow">OVERVIEW</span><h2>Pivot Analytics Dashboard</h2><p>Sistem analisis teknikal terintegrasi dengan pencatatan database. Setiap kalkulasi, perubahan master data, pembaruan catatan, dan export laporan tercatat secara terstruktur.</p></div>
    <div class="date-chip">{{ now()->translatedFormat('d F Y') }}</div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue">∑</div><div><span>Total Perhitungan</span><strong>{{ number_format($total) }}</strong><small>Seluruh data tersimpan</small></div></div>
    <div class="stat-card"><div class="stat-icon green">◈</div><div><span>Pivot Point</span><strong>{{ number_format($pivotCount) }}</strong><small>{{ $pivotPercent }}% dari total</small></div></div>
    <div class="stat-card"><div class="stat-icon purple">⌁</div><div><span>Fibonacci</span><strong>{{ number_format($fibCount) }}</strong><small>{{ $fibPercent }}% dari total</small></div></div>
    <div class="stat-card"><div class="stat-icon orange">▣</div><div><span>Bulan Ini</span><strong>{{ number_format($thisMonth) }}</strong><small>{{ $instrumentCount }} instrumen aktif</small></div></div>
</div>

<div class="dashboard-grid chart-dashboard-grid">
    <div class="card chart-card">
        <div class="card-header"><div><span class="eyebrow">TREND 6 BULAN</span><h3>Aktivitas Perhitungan</h3><p>Perbandingan jumlah Pivot dan Fibonacci per bulan.</p></div></div>
        <div class="chart-box"><canvas id="trendChart" aria-label="Grafik tren perhitungan"></canvas></div>
        <div class="chart-legend"><span><i class="legend-dot pivot-dot"></i>Pivot</span><span><i class="legend-dot fib-dot"></i>Fibonacci</span></div>
    </div>

    <div class="card chart-card">
        <div class="card-header"><div><span class="eyebrow">MASTER DATA</span><h3>Instrumen Terbanyak Dianalisis</h3><p>Enam instrumen berdasarkan jumlah histori.</p></div></div>
        <div class="chart-box"><canvas id="instrumentChart" aria-label="Grafik penggunaan instrumen"></canvas></div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header"><div><span class="eyebrow">KOMPOSISI</span><h3>Jenis Perhitungan</h3></div></div>
        <div class="metric-row"><span>Pivot Point</span><b>{{ $pivotPercent }}%</b></div><div class="progress"><i style="width:{{ $pivotPercent }}%"></i></div>
        <div class="metric-row"><span>Fibonacci</span><b>{{ $fibPercent }}%</b></div><div class="progress purple"><i style="width:{{ $fibPercent }}%"></i></div>
        <div class="quick-actions">
            <a href="{{ route('pivot.create') }}" class="quick-action"><b>+</b><span><strong>Hitung Pivot</strong><small>High, Low, Close</small></span></a>
            <a href="{{ route('fibonacci.create') }}" class="quick-action"><b>+</b><span><strong>Hitung Fibonacci</strong><small>Retracement & Extension</small></span></a>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><div><span class="eyebrow">AUDIT TRAIL</span><h3>Aktivitas Terbaru</h3></div><a class="btn btn-light btn-sm" href="{{ route('activities.index') }}">Lihat Log</a></div>
        <div class="activity-list">
            @forelse($activities as $activity)
            <div class="activity-item"><span class="activity-dot"></span><div><strong>{{ $activity->description }}</strong><small>{{ $activity->action }} • {{ $activity->created_at->diffForHumans() }}</small></div></div>
            @empty<div class="empty-state">Belum ada aktivitas.</div>@endforelse
        </div>
    </div>
</div>

<div class="card table-card">
    <div class="card-header"><div><span class="eyebrow">DATABASE</span><h3>Perhitungan Terbaru</h3></div><a class="btn btn-light btn-sm" href="{{ route('history.index') }}">Lihat Semua</a></div>
    <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Instrumen</th><th>Jenis</th><th>High</th><th>Low</th><th>Trend</th><th></th></tr></thead><tbody>
    @forelse($recent as $row)<tr><td>{{ $row->calculation_date->format('d/m/Y') }}</td><td><span class="symbol-pill">{{ $row->instrument?->symbol ?? 'Manual' }}</span></td><td><span class="badge {{ $row->calculation_type === 'pivot' ? 'badge-blue' : 'badge-purple' }}">{{ ucfirst($row->calculation_type) }}</span></td><td>{{ number_format((float)$row->high,4) }}</td><td>{{ number_format((float)$row->low,4) }}</td><td>{{ $row->trend ? ucfirst($row->trend) : '—' }}</td><td><a href="{{ route('history.show',$row) }}">Detail →</a></td></tr>
    @empty<tr><td colspan="7" class="empty-state">Belum ada perhitungan.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const trendData = @json($monthlyTrend);
    const instrumentData = @json($instrumentUsage);

    function setupCanvas(canvas) {
        const dpr = window.devicePixelRatio || 1;
        const rect = canvas.getBoundingClientRect();
        canvas.width = Math.max(300, rect.width * dpr);
        canvas.height = 260 * dpr;
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);
        return { ctx, width: canvas.width / dpr, height: canvas.height / dpr };
    }

    function lineChart(canvas, rows) {
        const {ctx, width, height} = setupCanvas(canvas);
        const pad = {l: 42, r: 18, t: 18, b: 42};
        const plotW = width - pad.l - pad.r;
        const plotH = height - pad.t - pad.b;
        const max = Math.max(1, ...rows.flatMap(r => [r.pivot, r.fibonacci]));
        ctx.font = '11px Arial';
        ctx.strokeStyle = '#e5eaf1'; ctx.fillStyle = '#7a8799'; ctx.lineWidth = 1;
        for (let i=0;i<=4;i++) {
            const y = pad.t + plotH * i / 4;
            ctx.beginPath(); ctx.moveTo(pad.l,y); ctx.lineTo(width-pad.r,y); ctx.stroke();
            ctx.fillText(String(Math.round(max * (1-i/4))), 8, y+4);
        }
        rows.forEach((r,i) => {
            const x = pad.l + (rows.length === 1 ? plotW/2 : plotW*i/(rows.length-1));
            ctx.fillStyle='#7a8799'; ctx.textAlign='center'; ctx.fillText(r.label, x, height-14);
        });
        const drawSeries = (key, stroke) => {
            ctx.strokeStyle=stroke; ctx.fillStyle=stroke; ctx.lineWidth=2.5; ctx.beginPath();
            rows.forEach((r,i) => {
                const x = pad.l + (rows.length === 1 ? plotW/2 : plotW*i/(rows.length-1));
                const y = pad.t + plotH - (r[key]/max)*plotH;
                if(i===0) ctx.moveTo(x,y); else ctx.lineTo(x,y);
            }); ctx.stroke();
            rows.forEach((r,i) => {
                const x = pad.l + (rows.length === 1 ? plotW/2 : plotW*i/(rows.length-1));
                const y = pad.t + plotH - (r[key]/max)*plotH;
                ctx.beginPath(); ctx.arc(x,y,3.5,0,Math.PI*2); ctx.fill();
            });
        };
        drawSeries('pivot','#2f6ddd');
        drawSeries('fibonacci','#7357d8');
    }

    function barChart(canvas, rows) {
        const {ctx, width, height} = setupCanvas(canvas);
        const pad={l:54,r:20,t:12,b:24};
        const data = rows.length ? rows : [{label:'Belum ada',count:0}];
        const max=Math.max(1,...data.map(r=>r.count));
        const gap=10, barH=(height-pad.t-pad.b-gap*(data.length-1))/data.length;
        ctx.font='11px Arial';
        data.forEach((r,i)=>{
            const y=pad.t+i*(barH+gap);
            ctx.fillStyle='#edf1f6'; ctx.fillRect(pad.l,y,width-pad.l-pad.r,barH);
            const w=(r.count/max)*(width-pad.l-pad.r);
            ctx.fillStyle='#2f6ddd'; ctx.fillRect(pad.l,y,w,barH);
            ctx.fillStyle='#536176'; ctx.textAlign='right'; ctx.fillText(r.label,pad.l-8,y+barH/2+4);
            ctx.textAlign='left'; ctx.fillText(String(r.count),Math.min(width-pad.r-18,pad.l+w+7),y+barH/2+4);
        });
    }

    function renderCharts() {
        lineChart(document.getElementById('trendChart'), trendData);
        barChart(document.getElementById('instrumentChart'), instrumentData);
    }
    renderCharts();
    let timer; window.addEventListener('resize', () => { clearTimeout(timer); timer=setTimeout(renderCharts,150); });
})();
</script>
@endpush
