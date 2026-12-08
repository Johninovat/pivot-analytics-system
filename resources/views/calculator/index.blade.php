@extends('layouts.app')
@section('title','Pivot & Fibonacci')
@section('page_title','Pivot & Fibonacci')
@section('page_subtitle','Kalkulator level teknikal berbasis harga periode sebelumnya dan swing harga')
@section('content')
@php
    $priceRows = [
        ['date'=>'26 Jun 2026','open'=>4026.72,'high'=>4096.24,'low'=>3983.10,'close'=>4071.60],
        ['date'=>'25 Jun 2026','open'=>3996.48,'high'=>4044.06,'low'=>3963.53,'close'=>4030.11],
        ['date'=>'24 Jun 2026','open'=>4104.26,'high'=>4111.90,'low'=>3959.49,'close'=>4000.01],
        ['date'=>'23 Jun 2026','open'=>4189.85,'high'=>4198.07,'low'=>4090.88,'close'=>4110.81],
        ['date'=>'22 Jun 2026','open'=>4156.41,'high'=>4219.54,'low'=>4136.16,'close'=>4190.44],
        ['date'=>'19 Jun 2026','open'=>4207.38,'high'=>4208.35,'low'=>4121.54,'close'=>4155.57],
        ['date'=>'18 Jun 2026','open'=>4265.90,'high'=>4329.80,'low'=>4201.59,'close'=>4218.52],
        ['date'=>'17 Jun 2026','open'=>4334.54,'high'=>4381.98,'low'=>4218.59,'close'=>4257.83],
    ];
@endphp

<div class="calculator-hero">
    <div>
        <span class="eyebrow">TECHNICAL ANALYSIS</span>
        <h2>Pivot & Fibonacci Calculator</h2>
        <p>Masukkan data harga secara manual atau gunakan salah satu baris data referensi. Perhitungan dapat dilihat langsung di halaman, lalu disimpan ke histori bila diperlukan.</p>
    </div>
    <div class="calculator-hero-badge">
        <b>Technical Calculator</b>
        <span>Laravel 12 + MySQL</span>
    </div>
</div>

<div class="calc-tabs" role="tablist">
    <button type="button" class="calc-tab {{ $activeTab === 'pivot' ? 'active' : '' }}" data-calc-tab="pivot">Pivot</button>
    <button type="button" class="calc-tab {{ $activeTab === 'fibonacci' ? 'active' : '' }}" data-calc-tab="fibonacci">Fibonacci</button>
</div>

<section class="calc-panel {{ $activeTab === 'pivot' ? 'active' : '' }}" data-calc-panel="pivot">
    <div class="calculator-layout">
        <div class="card calculator-main-card">
            <div class="calculator-title-row">
                <div>
                    <span class="eyebrow">PIVOT POINT</span>
                    <h3>Kalkulator Pivot Point</h3>
                    <p>Hitung titik pivot serta level support dan resistance dari harga High, Low, dan Close periode sebelumnya.</p>
                </div>
                <span class="module-code">PVT</span>
            </div>

            <form method="POST" action="{{ route('pivot.store') }}" id="pivotForm" class="form-stack">
                @csrf
                <div class="ohlc-grid">
                    <div class="price-field">
                        <label>Open</label>
                        <div class="input-with-unit"><input type="number" step="0.000001" name="open" id="pivotOpen" value="{{ old('open') }}" placeholder="4026.72"><span>$</span></div>
                    </div>
                    <div class="price-field">
                        <label>Tertinggi</label>
                        <div class="input-with-unit"><input type="number" step="0.000001" name="high" id="pivotHigh" value="{{ old('high') }}" placeholder="4096.24" required><span>$</span></div>
                    </div>
                    <div class="price-field">
                        <label>Terendah</label>
                        <div class="input-with-unit"><input type="number" step="0.000001" name="low" id="pivotLow" value="{{ old('low') }}" placeholder="3983.10" required><span>$</span></div>
                    </div>
                    <div class="price-field">
                        <label>Tutup</label>
                        <div class="input-with-unit"><input type="number" step="0.000001" name="close" id="pivotClose" value="{{ old('close') }}" placeholder="4071.60" required><span>$</span></div>
                    </div>
                </div>

                <details class="save-options">
                    <summary>Opsi penyimpanan ke histori</summary>
                    <div class="form-grid two save-options-grid">
                        <div class="form-group">
                            <label>Instrumen <small>opsional</small></label>
                            <select name="instrument_id">
                                <option value="">— Input manual —</option>
                                @foreach($instruments as $item)
                                    <option value="{{ $item->id }}" @selected(old('instrument_id')==$item->id)>{{ $item->symbol }} — {{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Analisis</label>
                            <input type="date" name="calculation_date" value="{{ old('calculation_date', now()->toDateString()) }}" required>
                        </div>
                        <div class="form-group save-notes">
                            <label>Catatan <small>opsional</small></label>
                            <textarea name="notes" rows="2" placeholder="Catatan analisis...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </details>

                <div class="calc-actions">
                    <button class="btn btn-primary" type="button" id="calculatePivotBtn">Hitung</button>
                    <button class="btn btn-light" type="reset" id="resetPivotBtn">Reset</button>
                    <span class="action-spacer"></span>
                    <button class="btn btn-ghost" type="button" id="downloadPivotBtn" disabled>Unduh CSV</button>
                    <button class="btn btn-ghost" type="button" id="printPivotBtn" disabled>Unduh PDF</button>
                    <button class="btn btn-success" type="submit">Simpan Histori</button>
                </div>
            </form>

            <div id="pivotErrorBox" class="calculator-error" hidden></div>

            <div id="pivotResultCard" class="calc-result-wrap" hidden>
                <div class="result-heading">
                    <div><span class="eyebrow">HASIL</span><h3>Level Pivot</h3></div>
                    <span class="result-method">Classic / Standard</span>
                </div>
                <div class="pivot-level-board" id="pivotLevelBoard"></div>
                <div class="level-scale" id="pivotScale"></div>
            </div>
        </div>

        <aside class="card reference-card">
            <div class="card-header">
                <div><span class="eyebrow">DATA REFERENSI</span><h3>Harga Harian LGD</h3><p>Klik “Pakai” untuk mengisi form Pivot secara otomatis.</p></div>
            </div>
            <div class="mini-price-table">
                <div class="mini-price-head"><span>Tanggal</span><span>O</span><span>H</span><span>L</span><span>C</span><span></span></div>
                @foreach($priceRows as $row)
                    <div class="mini-price-row">
                        <span>{{ $row['date'] }}</span>
                        <span>{{ number_format($row['open'],2,'.','') }}</span>
                        <span>{{ number_format($row['high'],2,'.','') }}</span>
                        <span>{{ number_format($row['low'],2,'.','') }}</span>
                        <span>{{ number_format($row['close'],2,'.','') }}</span>
                        <button type="button" class="use-price-row"
                            data-open="{{ $row['open'] }}"
                            data-high="{{ $row['high'] }}"
                            data-low="{{ $row['low'] }}"
                            data-close="{{ $row['close'] }}">Pakai</button>
                    </div>
                @endforeach
            </div>
            <div class="trade-note">
                <strong>Catatan Jam Perdagangan LGD</strong>
                <span>Senin–Jumat • Summer 06:00–03:30 WIB • Winter 06:00–04:30 WIB</span>
            </div>
        </aside>
    </div>
</section>

<section class="calc-panel {{ $activeTab === 'fibonacci' ? 'active' : '' }}" data-calc-panel="fibonacci">
    @php
        $fibMarketRows = [
            ['date'=>'07 Aug 2026','iso'=>'2026-08-07','open'=>4240.52,'high'=>4371.70,'low'=>4229.81,'close'=>4337.89],
            ['date'=>'06 Aug 2026','iso'=>'2026-08-06','open'=>4250.17,'high'=>4304.00,'low'=>4223.35,'close'=>4241.91],
            ['date'=>'05 Aug 2026','iso'=>'2026-08-05','open'=>4076.74,'high'=>4267.26,'low'=>4065.49,'close'=>4246.17],
            ['date'=>'04 Aug 2026','iso'=>'2026-08-04','open'=>4052.52,'high'=>4105.88,'low'=>4042.65,'close'=>4075.39],
            ['date'=>'03 Aug 2026','iso'=>'2026-08-03','open'=>4063.62,'high'=>4078.92,'low'=>4019.10,'close'=>4053.99],
            ['date'=>'31 Jul 2026','iso'=>'2026-07-31','open'=>4109.28,'high'=>4111.70,'low'=>4021.00,'close'=>4047.48],
            ['date'=>'30 Jul 2026','iso'=>'2026-07-30','open'=>4090.46,'high'=>4120.26,'low'=>4028.29,'close'=>4111.46],
            ['date'=>'29 Jul 2026','iso'=>'2026-07-29','open'=>4018.12,'high'=>4116.40,'low'=>3995.83,'close'=>4055.35],
        ];
    @endphp

    <div class="fib-page-heading">
        <h2>Level Fibonacci Retracement</h2>
        <p>Hitung level retracement dan proyeksi Fibonacci untuk analisis teknis Anda</p>
        <span></span>
    </div>

    <div class="fib-dual-grid">
        {{-- UPTREND --}}
        <article class="fib-trend-panel" id="uptrendPanel">
            <h3>UPTREND</h3>
            <div class="fib-diagram-box">
                <svg viewBox="0 0 520 320" class="fib-diagram" role="img" aria-label="Diagram Fibonacci Uptrend">
                    <defs>
                        <marker id="upArrow" markerWidth="8" markerHeight="8" refX="6" refY="3" orient="auto"><path d="M0,0 L0,6 L7,3 z" fill="#6fcba4"/></marker>
                        <filter id="upShadow"><feDropShadow dx="0" dy="2" stdDeviation="2" flood-opacity=".22"/></filter>
                    </defs>
                    <g stroke="#a7a7a7" stroke-width="2">
                        <line x1="42" y1="62" x2="382" y2="62" class="major"/>
                        <line x1="42" y1="98" x2="382" y2="98" opacity=".55"/>
                        <line x1="42" y1="132" x2="382" y2="132" opacity=".55"/>
                        <line x1="42" y1="166" x2="382" y2="166" class="major"/>
                        <line x1="42" y1="200" x2="382" y2="200" opacity=".55"/>
                        <line x1="42" y1="234" x2="382" y2="234" opacity=".55"/>
                        <line x1="42" y1="270" x2="382" y2="270" class="major"/>
                    </g>
                    <g fill="#666" font-size="13" font-family="Arial, sans-serif">
                        <text x="388" y="66" font-size="28" font-weight="700">0%</text>
                        <text x="388" y="102">23.6%</text><text x="388" y="136">38.2%</text>
                        <text x="388" y="173" font-size="28" font-weight="700">50%</text>
                        <text x="388" y="204">61.8%</text><text x="388" y="238">78.6%</text>
                        <text x="388" y="278" font-size="28" font-weight="700">100%</text>
                    </g>
                    <path d="M48 214 L78 270 L205 62 L265 190 L360 28" fill="none" stroke="#19a94b" stroke-width="13" stroke-linejoin="miter" stroke-linecap="round" filter="url(#upShadow)"/>
                    <path d="M63 214 L78 270 L205 62" fill="none" stroke="#0b7f31" stroke-width="3" opacity=".35"/>
                    <g stroke="#6fcba4" stroke-width="4" fill="none" marker-end="url(#upArrow)">
                        <path d="M265 190 L330 82"/><path d="M265 190 L365 88"/><path d="M265 190 L392 100"/>
                    </g>
                    <g fill="#111" font-size="27" font-weight="700"><text x="62" y="296">A</text><text x="188" y="52">B</text><text x="358" y="24">C</text></g>
                    <g fill="#333" font-size="13" font-weight="700"><text x="309" y="92">C1</text><text x="344" y="88">C2</text><text x="388" y="98">C3</text></g>
                    <text x="393" y="61" dx="-5" dy="-20" fill="#333" font-size="12" font-weight="700">Projection</text>
                    <g class="diagram-price-pills" font-size="11" font-family="Arial, sans-serif">
                        <g transform="translate(451,88)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="upDiagram236">0</text></g>
                        <g transform="translate(451,122)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="upDiagram382">0</text></g>
                        <g transform="translate(451,156)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="upDiagram500">0</text></g>
                        <g transform="translate(451,190)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="upDiagram618">0</text></g>
                        <g transform="translate(451,224)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="upDiagram786">0</text></g>
                    </g>
                    <g transform="translate(20,10)">
                        <text x="0" y="20" fill="#29b34d" font-size="28" font-weight="900">UP</text>
                        <text x="0" y="47" fill="#29b34d" font-size="28" font-weight="900">TREND</text>
                        <path d="M77 42 L100 18 L112 30 L132 8" fill="none" stroke="#29b34d" stroke-width="7"/>
                        <path d="M128 8 L139 8 L139 20" fill="none" stroke="#29b34d" stroke-width="7"/>
                    </g>
                </svg>
            </div>

            <div class="fib-card-inputs">
                <div class="price-field"><label>Terendah</label><div class="input-with-unit"><input type="number" step="0.000001" id="upLow" placeholder="Terendah"><span>$</span></div></div>
                <div class="price-field"><label>Tertinggi</label><div class="input-with-unit"><input type="number" step="0.000001" id="upHigh" placeholder="Tertinggi"><span>$</span></div></div>
            </div>
            <div class="fib-card-actions">
                <button type="button" class="fib-hit-btn" id="calculateUpBtn">↗&nbsp; Hitung</button>
                <button type="button" class="fib-reset-btn" id="resetUpBtn">↻&nbsp; Reset</button>
            </div>
            <div class="fib-inline-error" id="upError" hidden></div>
            <div class="fib-auto-status" id="upSaveStatus" data-state="idle"><i></i><span>Setiap klik Hitung akan otomatis masuk ke MySQL.</span></div>

            <h4 class="fib-trend-name">Uptrend</h4>
            <div class="fib-section-title"><h5>Tingkat Retracement</h5><span></span></div>
            <div class="fib-result-table retracement-table" id="upRetracementTable">
                <div class="fib-table-head"><span>LEVEL</span><span>HARGA</span></div>
                @foreach(['23.6%','38.2%','50%','61.8%','78.6%'] as $level)
                    <div class="fib-table-row"><span><i></i>{{ $level }}</span><strong data-up-ret="{{ str_replace(['.','%'], '', $level) }}">0.00</strong></div>
                @endforeach
            </div>

            <div class="fib-section-title projection-title"><h5>Tingkat Proyeksi</h5><span></span></div>
            <div class="fib-result-table projection-table up-projection">
                <div class="fib-table-head"><span>LEVEL</span><span>HARGA</span></div>
                @foreach(['138.2%','150%','161.8%','200%','238.2%','261.8%'] as $level)
                    <div class="fib-table-row"><span><i></i>{{ $level }}</span><strong data-up-proj="{{ str_replace(['.','%'], '', $level) }}">0.00</strong></div>
                @endforeach
            </div>
        </article>

        {{-- DOWNTREND --}}
        <article class="fib-trend-panel" id="downtrendPanel">
            <h3>DOWNTREND</h3>
            <div class="fib-diagram-box">
                <svg viewBox="0 0 520 320" class="fib-diagram" role="img" aria-label="Diagram Fibonacci Downtrend">
                    <defs>
                        <marker id="downArrow" markerWidth="8" markerHeight="8" refX="6" refY="3" orient="auto"><path d="M0,0 L0,6 L7,3 z" fill="#ef858a"/></marker>
                        <filter id="downShadow"><feDropShadow dx="0" dy="2" stdDeviation="2" flood-opacity=".22"/></filter>
                    </defs>
                    <g stroke="#a7a7a7" stroke-width="2">
                        <line x1="42" y1="62" x2="382" y2="62" class="major"/>
                        <line x1="42" y1="98" x2="382" y2="98" opacity=".55"/>
                        <line x1="42" y1="132" x2="382" y2="132" opacity=".55"/>
                        <line x1="42" y1="166" x2="382" y2="166" class="major"/>
                        <line x1="42" y1="200" x2="382" y2="200" opacity=".55"/>
                        <line x1="42" y1="234" x2="382" y2="234" opacity=".55"/>
                        <line x1="42" y1="270" x2="382" y2="270" class="major"/>
                    </g>
                    <g fill="#666" font-size="13" font-family="Arial, sans-serif">
                        <text x="388" y="69" font-size="28" font-weight="700">100%</text>
                        <text x="388" y="102">78.6%</text><text x="388" y="136">61.8%</text>
                        <text x="388" y="173" font-size="28" font-weight="700">50%</text>
                        <text x="388" y="204">38.2%</text><text x="388" y="238">23.6%</text>
                        <text x="388" y="278" font-size="28" font-weight="700">0%</text>
                    </g>
                    <path d="M48 118 L90 62 L185 260 L240 165 L340 296" fill="none" stroke="#e21f28" stroke-width="13" stroke-linejoin="miter" stroke-linecap="round" filter="url(#downShadow)"/>
                    <g stroke="#ef858a" stroke-width="4" fill="none" marker-end="url(#downArrow)">
                        <path d="M240 165 L265 218"/><path d="M240 165 L300 239"/><path d="M240 165 L338 250"/>
                    </g>
                    <g fill="#111" font-size="27" font-weight="700"><text x="82" y="51">A</text><text x="172" y="289">B</text><text x="334" y="316">C</text></g>
                    <g fill="#333" font-size="13" font-weight="700"><text x="256" y="238">C1</text><text x="291" y="260">C2</text><text x="330" y="270">C3</text></g>
                    <text x="393" y="286" fill="#333" font-size="12" font-weight="700">Projection</text>
                    <g class="diagram-price-pills" font-size="11" font-family="Arial, sans-serif">
                        <g transform="translate(451,88)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="downDiagram786">0</text></g>
                        <g transform="translate(451,122)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="downDiagram618">0</text></g>
                        <g transform="translate(451,156)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="downDiagram500">0</text></g>
                        <g transform="translate(451,190)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="downDiagram382">0</text></g>
                        <g transform="translate(451,224)"><rect width="62" height="23" rx="7"/><text x="31" y="16" text-anchor="middle" id="downDiagram236">0</text></g>
                    </g>
                    <g transform="translate(20,10)">
                        <text x="0" y="20" fill="#e21f28" font-size="28" font-weight="900">DOWN</text>
                        <text x="0" y="47" fill="#e21f28" font-size="28" font-weight="900">TREND</text>
                        <path d="M105 10 L122 27 L139 11" fill="none" stroke="#e21f28" stroke-width="7"/>
                        <path d="M139 11 L139 31" fill="none" stroke="#e21f28" stroke-width="7"/>
                    </g>
                </svg>
            </div>

            <div class="fib-card-inputs">
                <div class="price-field"><label>Tertinggi</label><div class="input-with-unit"><input type="number" step="0.000001" id="downHigh" placeholder="Tertinggi"><span>$</span></div></div>
                <div class="price-field"><label>Terendah</label><div class="input-with-unit"><input type="number" step="0.000001" id="downLow" placeholder="Terendah"><span>$</span></div></div>
            </div>
            <div class="fib-card-actions">
                <button type="button" class="fib-hit-btn" id="calculateDownBtn">↗&nbsp; Hitung</button>
                <button type="button" class="fib-reset-btn" id="resetDownBtn">↻&nbsp; Reset</button>
            </div>
            <div class="fib-inline-error" id="downError" hidden></div>
            <div class="fib-auto-status" id="downSaveStatus" data-state="idle"><i></i><span>Setiap klik Hitung akan otomatis masuk ke MySQL.</span></div>

            <h4 class="fib-trend-name">Downtrend</h4>
            <div class="fib-section-title"><h5>Tingkat Retracement</h5><span></span></div>
            <div class="fib-result-table retracement-table" id="downRetracementTable">
                <div class="fib-table-head"><span>LEVEL</span><span>HARGA</span></div>
                @foreach(['23.6%','38.2%','50%','61.8%','78.6%'] as $level)
                    <div class="fib-table-row"><span><i></i>{{ $level }}</span><strong data-down-ret="{{ str_replace(['.','%'], '', $level) }}">0.00</strong></div>
                @endforeach
            </div>

            <div class="fib-section-title projection-title"><h5>Tingkat Proyeksi</h5><span></span></div>
            <div class="fib-result-table projection-table down-projection">
                <div class="fib-table-head"><span>LEVEL</span><span>HARGA</span></div>
                @foreach(['138.2%','150%','161.8%','200%','238.2%','261.8%'] as $level)
                    <div class="fib-table-row"><span><i></i>{{ $level }}</span><strong data-down-proj="{{ str_replace(['.','%'], '', $level) }}">0.00</strong></div>
                @endforeach
            </div>
        </article>
    </div>

    <div class="fib-auto-save-card">
        <div class="fib-auto-save-icon">✓</div>
        <div>
            <strong>Penyimpanan Otomatis Aktif</strong>
            <span>Isi Terendah/Tertinggi lalu klik Hitung. Hasil dihitung oleh Laravel dan langsung disimpan ke MySQL tanpa tombol simpan tambahan.</span>
        </div>
        <a href="{{ route('history.index') }}" class="fib-history-counter">Histori Fibonacci <b id="fibHistoryCount">{{ $fibonacciHistoryCount }}</b></a>
    </div>

    <div class="fib-market-data" id="fibMarketData">
        <div class="fib-data-toolbar">
            <div class="fib-data-filters">
                <select id="fibDataInstrument"><option>LGD Daily</option></select>
                <input type="date" id="fibDateFrom" aria-label="Tanggal mulai">
                <span>-</span>
                <input type="date" id="fibDateTo" aria-label="Tanggal akhir">
                <button type="button" class="fib-toolbar-primary" id="applyFibDataFilter">⌕&nbsp; Terapkan</button>
                <button type="button" class="fib-toolbar-primary light" id="resetFibDataFilter">Reset</button>
            </div>
            <div class="fib-data-downloads">
                <button type="button" class="fib-toolbar-primary" id="downloadFibMarketCsv">⇩&nbsp; Unduh</button>
                <button type="button" class="fib-toolbar-primary" id="printFibMarket">⇩&nbsp; Unduh PDF</button>
            </div>
        </div>
        <div class="fib-market-table-wrap">
            <table class="fib-market-table">
                <thead><tr><th>TANGGAL</th><th>OPEN</th><th>HIGH</th><th>LOW</th><th>CLOSE</th></tr></thead>
                <tbody id="fibMarketTbody">
                    @foreach($fibMarketRows as $row)
                        <tr data-date="{{ $row['iso'] }}"><td>{{ $row['date'] }}</td><td>{{ rtrim(rtrim(number_format($row['open'],2,'.',''),'0'),'.') }}</td><td>{{ rtrim(rtrim(number_format($row['high'],2,'.',''),'0'),'.') }}</td><td>{{ rtrim(rtrim(number_format($row['low'],2,'.',''),'0'),'.') }}</td><td>{{ rtrim(rtrim(number_format($row['close'],2,'.',''),'0'),'.') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="fib-table-footer"><span id="fibTableCount">Menampilkan 1 - 8 dari 8 hasil</span><div class="fib-pagination"><button disabled>←</button><button class="active">1</button><button disabled>→</button></div></div>
    </div>
    <div class="fib-trade-hours"><strong>Catatan Jam Perdagangan LGD</strong><span>•&nbsp; Senin - Jum'at (Summer : 06:00 – 03:30 WIB, Winter : 06:00 – 04:30 WIB)</span></div>
</section>

<div class="calculator-disclaimer">
    <strong>Catatan:</strong> Pivot Point dan Fibonacci adalah alat bantu analisis teknikal. Level yang dihasilkan bukan jaminan arah harga dan sebaiknya digunakan bersama konteks tren, volatilitas, price action, serta manajemen risiko.
</div>
@endsection

@push('scripts')
<script>
(function () {
    const activeTab = @json($activeTab);
    const qs = (s, root=document) => root.querySelector(s);
    const qsa = (s, root=document) => [...root.querySelectorAll(s)];
    const number = id => {
        const el = document.getElementById(id);
        const value = el ? el.value.trim() : '';
        return value === '' ? NaN : Number(value);
    };
    const fmt = value => Number(value).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:6});

    function activateTab(tab) {
        qsa('[data-calc-tab]').forEach(el => el.classList.toggle('active', el.dataset.calcTab === tab));
        qsa('[data-calc-panel]').forEach(el => el.classList.toggle('active', el.dataset.calcPanel === tab));
    }
    qsa('[data-calc-tab]').forEach(button => button.addEventListener('click', () => activateTab(button.dataset.calcTab)));
    activateTab(activeTab);

    let pivotExport = null;

    function showError(boxId, message) {
        const box = document.getElementById(boxId);
        box.textContent = message;
        box.hidden = false;
    }
    function hideError(boxId) {
        const box = document.getElementById(boxId);
        if (box) box.hidden = true;
    }

    function calculatePivot() {
        hideError('pivotErrorBox');
        const open = number('pivotOpen');
        const high = number('pivotHigh');
        const low = number('pivotLow');
        const close = number('pivotClose');
        if (![high, low, close].every(Number.isFinite)) { showError('pivotErrorBox', 'Tertinggi, Terendah, dan Tutup wajib diisi dengan angka yang valid.'); return; }
        if (high <= low) { showError('pivotErrorBox', 'Nilai Tertinggi harus lebih besar daripada Terendah.'); return; }
        if (close < low || close > high) { showError('pivotErrorBox', 'Nilai Tutup harus berada di antara Terendah dan Tertinggi.'); return; }
        const p = (high + low + close) / 3;
        const range = high - low;
        const levels = [
            ['R3', high + 2 * (p - low), 'resistance'],['R2', p + range, 'resistance'],['R1', 2 * p - low, 'resistance'],
            ['P', p, 'pivot'],['S1', 2 * p - high, 'support'],['S2', p - range, 'support'],['S3', low - 2 * (high - p), 'support'],
        ];
        document.getElementById('pivotLevelBoard').innerHTML = levels.map(([label, value, type]) => `<div class="pivot-level-item ${type}"><span>${label}</span><strong>${fmt(value)}</strong><small>${type === 'pivot' ? 'Pivot Point' : type === 'support' ? 'Support' : 'Resistance'}</small></div>`).join('');
        const values = levels.map(x => x[1]);
        const min = Math.min(...values), max = Math.max(...values), span = Math.max(max - min, 0.000001);
        document.getElementById('pivotScale').innerHTML = `<div class="scale-track">${levels.map(([label,value,type]) => `<i class="${type}" style="left:${((value-min)/span)*100}%"><b>${label}</b></i>`).join('')}</div><div class="scale-labels"><span>${fmt(min)}</span><span>${fmt(max)}</span></div>`;
        document.getElementById('pivotResultCard').hidden = false;
        document.getElementById('downloadPivotBtn').disabled = false;
        document.getElementById('printPivotBtn').disabled = false;
        pivotExport = {title:'Pivot Point - Classic / Standard',rows:[['Open',Number.isFinite(open)?open:''],['High',high],['Low',low],['Close',close],...levels.map(([label,value])=>[label,value])]};
    }

    function downloadCsv(data, filename) {
        if (!data) return;
        const escape = value => `"${String(value).replaceAll('"','""')}"`;
        const lines = [[data.title,''], ['Level','Harga'], ...data.rows].map(row => row.map(v => typeof v === 'number' ? v.toFixed(6) : v).map(escape).join(','));
        const blob = new Blob(['\uFEFF' + lines.join('\n')], {type:'text/csv;charset=utf-8'});
        const url = URL.createObjectURL(blob); const a = document.createElement('a'); a.href=url; a.download=filename; a.click(); URL.revokeObjectURL(url);
    }
    function printResult(type) { document.body.dataset.printCalc = type; window.print(); delete document.body.dataset.printCalc; }

    document.getElementById('calculatePivotBtn').addEventListener('click', calculatePivot);
    document.getElementById('downloadPivotBtn').addEventListener('click', () => downloadCsv(pivotExport, 'pivot-point.csv'));
    document.getElementById('printPivotBtn').addEventListener('click', () => printResult('pivot'));
    document.getElementById('resetPivotBtn').addEventListener('click', () => setTimeout(() => { hideError('pivotErrorBox'); document.getElementById('pivotResultCard').hidden=true; document.getElementById('downloadPivotBtn').disabled=true; document.getElementById('printPivotBtn').disabled=true; pivotExport=null; }, 0));
    qsa('.use-price-row').forEach(button => button.addEventListener('click', () => { document.getElementById('pivotOpen').value=button.dataset.open; document.getElementById('pivotHigh').value=button.dataset.high; document.getElementById('pivotLow').value=button.dataset.low; document.getElementById('pivotClose').value=button.dataset.close; activateTab('pivot'); calculatePivot(); }));
    ['pivotOpen','pivotHigh','pivotLow','pivotClose'].forEach(id => document.getElementById(id).addEventListener('keydown', e => { if(e.key==='Enter'){e.preventDefault();calculatePivot();} }));

    const retrRatios = [['236','23.6%'],['382','38.2%'],['50','50%'],['618','61.8%'],['786','78.6%']];
    const projRatios = [['1382','138.2%'],['150','150%'],['1618','161.8%'],['200','200%'],['2382','238.2%'],['2618','261.8%']];
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const fibStoreUrl = @json(route('fibonacci.store'));
    const fibCalculationDate = @json(now()->toDateString());

    function setDiagramValue(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = Number(value).toLocaleString('en-US', {minimumFractionDigits:0, maximumFractionDigits:2});
    }
    function setFibStatus(prefix, state, text, historyUrl = null) {
        const box = document.getElementById(prefix+'SaveStatus');
        if (!box) return;
        box.dataset.state = state;
        const span = box.querySelector('span');
        span.textContent = text;
        const oldLink = box.querySelector('a');
        if (oldLink) oldLink.remove();
        if (historyUrl) {
            const link = document.createElement('a');
            link.href = historyUrl;
            link.textContent = 'Lihat';
            box.appendChild(link);
        }
    }
    function renderFibResult(prefix, result) {
        retrRatios.forEach(([key, label]) => {
            const value = Number(result.retracement[label]);
            const target = document.querySelector(`[data-${prefix}-ret="${key}"]`);
            if (target && Number.isFinite(value)) target.textContent = fmt(value);
            const diagramKey = key === '50' ? '500' : key;
            if (Number.isFinite(value)) setDiagramValue(prefix+'Diagram'+diagramKey, value);
        });
        projRatios.forEach(([key, label]) => {
            const value = Number(result.extension[label]);
            const target = document.querySelector(`[data-${prefix}-proj="${key}"]`);
            if (target && Number.isFinite(value)) target.textContent = fmt(value);
        });
    }
    async function computeFib(prefix, trend) {
        const high = number(prefix+'High');
        const low = number(prefix+'Low');
        const errorId = prefix+'Error';
        const button = document.getElementById(prefix === 'up' ? 'calculateUpBtn' : 'calculateDownBtn');
        hideError(errorId);
        if (![high, low].every(Number.isFinite)) { showError(errorId, 'Tertinggi dan Terendah wajib diisi dengan angka yang valid.'); return; }
        if (high <= low) { showError(errorId, 'Nilai Tertinggi harus lebih besar daripada Terendah.'); return; }

        button.disabled = true;
        const originalText = button.innerHTML;
        button.innerHTML = '⏳&nbsp; Menghitung & menyimpan...';
        setFibStatus(prefix, 'saving', 'Menghitung dan menyimpan otomatis ke MySQL...');

        try {
            const response = await fetch(fibStoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    high: high,
                    low: low,
                    trend: trend,
                    calculation_date: fibCalculationDate
                })
            });
            const payload = await response.json().catch(() => ({}));
            if (!response.ok) {
                const validationMessage = payload.errors ? Object.values(payload.errors).flat()[0] : null;
                throw new Error(validationMessage || payload.message || 'Gagal menyimpan perhitungan ke database.');
            }

            renderFibResult(prefix, payload.result);
            const count = document.getElementById('fibHistoryCount');
            if (count && payload.history_count !== undefined) count.textContent = payload.history_count;
            setFibStatus(prefix, 'saved', `Tersimpan otomatis • Histori #${payload.calculation_id}`, payload.history_url);
        } catch (error) {
            showError(errorId, error.message || 'Perhitungan gagal disimpan. Pastikan MySQL aktif dan database sudah dimigrasikan.');
            setFibStatus(prefix, 'error', 'Belum tersimpan ke MySQL. Periksa koneksi database lalu klik Hitung lagi.');
        } finally {
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }
    function resetFib(prefix) {
        document.getElementById(prefix+'High').value='';
        document.getElementById(prefix+'Low').value='';
        hideError(prefix+'Error');
        retrRatios.forEach(([key]) => {
            const target=document.querySelector(`[data-${prefix}-ret="${key}"]`);
            if(target) target.textContent='0.00';
            const diagramKey=key==='50'?'500':key;
            setDiagramValue(prefix+'Diagram'+diagramKey,0);
        });
        projRatios.forEach(([key]) => {
            const target=document.querySelector(`[data-${prefix}-proj="${key}"]`);
            if(target) target.textContent='0.00';
        });
        setFibStatus(prefix, 'idle', 'Setiap klik Hitung akan otomatis masuk ke MySQL.');
    }
    document.getElementById('calculateUpBtn').addEventListener('click',()=>computeFib('up','uptrend'));
    document.getElementById('calculateDownBtn').addEventListener('click',()=>computeFib('down','downtrend'));
    document.getElementById('resetUpBtn').addEventListener('click',()=>resetFib('up'));
    document.getElementById('resetDownBtn').addEventListener('click',()=>resetFib('down'));
    ['upLow','upHigh'].forEach(id=>document.getElementById(id).addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();computeFib('up','uptrend');}}));
    ['downLow','downHigh'].forEach(id=>document.getElementById(id).addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();computeFib('down','downtrend');}}));

    function visibleMarketRows() { return qsa('#fibMarketTbody tr').filter(row => row.style.display !== 'none'); }
    function updateMarketCount() {
        const visible=visibleMarketRows().length; const total=qsa('#fibMarketTbody tr').length;
        document.getElementById('fibTableCount').textContent = visible ? `Menampilkan 1 - ${visible} dari ${visible} hasil` : 'Tidak ada data pada rentang tanggal ini';
    }
    document.getElementById('applyFibDataFilter').addEventListener('click',()=>{
        const from=document.getElementById('fibDateFrom').value; const to=document.getElementById('fibDateTo').value;
        qsa('#fibMarketTbody tr').forEach(row=>{ const d=row.dataset.date; row.style.display=((!from||d>=from)&&(!to||d<=to))?'':'none'; }); updateMarketCount();
    });
    document.getElementById('resetFibDataFilter').addEventListener('click',()=>{ document.getElementById('fibDateFrom').value=''; document.getElementById('fibDateTo').value=''; qsa('#fibMarketTbody tr').forEach(row=>row.style.display=''); updateMarketCount(); });
    document.getElementById('downloadFibMarketCsv').addEventListener('click',()=>{
        const rows=visibleMarketRows().map(row=>qsa('td',row).map(td=>td.textContent.trim()));
        const csv=[['TANGGAL','OPEN','HIGH','LOW','CLOSE'],...rows].map(r=>r.map(v=>`"${v.replaceAll('"','""')}"`).join(',')).join('\n');
        const blob=new Blob(['\uFEFF'+csv],{type:'text/csv;charset=utf-8'}); const url=URL.createObjectURL(blob); const a=document.createElement('a'); a.href=url; a.download='lgd-daily-fibonacci.csv'; a.click(); URL.revokeObjectURL(url);
    });
    document.getElementById('printFibMarket').addEventListener('click',()=>{ document.body.dataset.printCalc='fibonacci-data'; window.print(); delete document.body.dataset.printCalc; });
    updateMarketCount();
})();
</script>
@endpush
