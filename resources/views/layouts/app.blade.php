<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo-ewf.jpg') }}" alt="Logo">
            <span><strong>Pivot</strong><small>Analytics System</small></span>
        </a>

        <nav class="nav-menu">
            <p class="nav-label">UTAMA</p>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>⌂</span> Dashboard</a>
            <a class="nav-link {{ request()->routeIs('pivot.*') || request()->routeIs('fibonacci.*') ? 'active' : '' }}" href="{{ route('pivot.create') }}"><span>◈</span> Pivot & Fibonacci</a>

            <p class="nav-label">DATA & LAPORAN</p>
            <a class="nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}" href="{{ route('history.index') }}"><span>▦</span> Histori</a>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><span>▥</span> Laporan</a>
            <a class="nav-link {{ request()->routeIs('instruments.*') ? 'active' : '' }}" href="{{ route('instruments.index') }}"><span>◇</span> Instrumen</a>
            <a class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}" href="{{ route('activities.index') }}"><span>≡</span> Activity Log</a>
        </nav>

        <div class="sidebar-footer">
            <div class="system-mini">
                <div class="system-dot"></div>
                <div><strong>Sistem Internal</strong><small>Laravel + MySQL • Database Terhubung</small></div>
            </div>
        </div>
    </aside>

    <main class="main-panel">
        <header class="topbar">
            <button class="menu-btn" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <div>
                <h1>@yield('page_title', 'Dashboard')</h1>
                <p>@yield('page_subtitle', 'Sistem analisis teknikal dan penyimpanan data')</p>
            </div>
            <div class="top-actions">
                <span class="mode-badge">Internal Mode</span>
                <span class="top-date">{{ now()->translatedFormat('d M Y') }}</span>
            </div>
        </header>

        <section class="content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-danger"><strong>Periksa input:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </section>
        <footer class="site-footer">
            <div class="footer-warning">
                <div class="warning-title">⚠ PERHATIAN</div>
                <p>PT Equityworld Futures mengingatkan masyarakat untuk selalu waspada terhadap penipuan yang mengatasnamakan perusahaan melalui media apa pun. Pastikan seluruh transaksi dan setoran hanya dilakukan ke Rekening Terpisah (Segregated Account) resmi atas nama PT Equityworld Futures, bukan perseorangan.</p>
            </div>
            <div class="footer-content">
                <div class="footer-col">
                    <h3>TAUTAN CEPAT</h3>
                    <a href="#">⌂ Beranda</a>
                    <a href="#">▣ Lihat Produk</a>
                    <a href="#">✉ Kontak</a>
                </div>
                <div class="footer-col">
                    <h3>KONTAK KAMI</h3>
                    <p><b>◉ Kantor Pusat</b></p>
                    <p>Sahid Sudirman Center Lt. 9 Unit C,D,G,H & Lt. 21 Unit A,<br>Jl. Jend. Sudirman No.86, Jakarta Pusat 10220</p>
                    <p>☎ +62 21 27889280</p>
                    <p>✉ corporate@equityworld-futures.co.id</p>
                </div>
                <div class="footer-badges">
                    <div class="badge-box"><b>KOMDIGI</b><br><small>Terdaftar dan diawasi oleh Kementerian<br>Komunikasi dan Digital Republik Indonesia</small></div>
                    <div class="badge-box"><b>KAN</b><br><small>Bersertifikat ISO/IEC 27001:2022</small></div>
                </div>
            </div>
            <div class="copyright">© {{ date('Y') }} PT. Equityworld Futures. All rights reserved.</div>
        </footer>
    </main>
</div>
<script>
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    if (window.innerWidth <= 900 && sidebar.classList.contains('open') && !sidebar.contains(e.target) && !e.target.classList.contains('menu-btn')) {
        sidebar.classList.remove('open');
    }
});
</script>
@stack('scripts')
</body>
</html>
