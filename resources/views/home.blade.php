<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rasio Pemain | Analisis Euclidean</title>
    <link rel="stylesheet" href="{{ asset('css/football.css') }}">
    <script src="{{ asset('js/football.js') }}" defer></script>
</head>
<body>
@php($selectedPanel = $activeTab ?? 'manual')
<header class="topbar">
    <div class="container top-inner">
        <a class="brand" href="{{ route('home') }}">
            <svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="13" fill="none" stroke="currentColor" stroke-width="2"/><path d="m16 9 6 4-2 7h-8l-2-7zM16 9V3m6 10 6-2m-8 9 4 6m-12-6-4 6m2-13-6-2" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            <span>Rasio Pemain</span>
        </a>
        <span class="top-caption">Analisis Kompleksitas Algoritma</span>
    </div>
</header>
<main class="container">
    <section class="intro" aria-labelledby="page-title">
        <div class="intro-copy">
            <div class="eyebrow">Studi kasus FIFA</div>
            <h1 id="page-title">Rasio statistik pemain</h1>
            <p>Sederhanakan dua atribut pemain dengan FPB Euclidean dan bandingkan hasilnya.</p>
        </div>
        <svg class="pitch" viewBox="0 0 340 180" role="img" aria-label="Diagram lapangan dengan jalur umpan ilustratif">
            <rect width="340" height="180" fill="#245340"/>
            <path d="M0 0h43v180H0zm85 0h43v180H85zm85 0h43v180h-43zm85 0h43v180h-43z" fill="#2b5c47"/>
            <g fill="none" stroke="#b8d0b7" stroke-width="1.4">
                <rect x="15" y="15" width="310" height="150"/>
                <path d="M170 15v150M15 52h43v76H15m310-76h-43v76h43M15 71h16v38H15m310-38h-16v38h16"/>
                <circle cx="170" cy="90" r="24"/>
            </g>
            <path d="M93 117 156 78 245 65" fill="none" stroke="#f1c87a" stroke-width="2" stroke-dasharray="5 5"/>
            <g fill="#f1c87a" stroke="#245340" stroke-width="2"><circle cx="93" cy="117" r="6"/><circle cx="156" cy="78" r="6"/><circle cx="245" cy="65" r="6"/></g>
        </svg>
    </section>
    <nav class="tabs" role="tablist" aria-label="Fitur analisis">
        @foreach (['manual' => 'Hitung rasio', 'csv' => 'Data pemain', 'benchmark' => 'Benchmark'] as $key => $label)
            <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $selectedPanel === $key ? 'true' : 'false' }}" tabindex="{{ $selectedPanel === $key ? '0' : '-1' }}">{{ $label }}</button>
        @endforeach
    </nav>
    @if ($errors->any())
        <div class="error" role="alert"><strong>Periksa masukan:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <section role="tabpanel" id="panel-manual" aria-labelledby="tab-manual" @if ($selectedPanel !== 'manual') hidden @endif>
        <div class="section-heading"><div class="eyebrow">Kalkulator</div><h2>Hitung rasio</h2><p>Masukkan dua bilangan bulat nonnegatif.</p></div>
        <div class="calculator">
            <form class="surface" method="post" action="{{ route('ratio.calculate') }}">@csrf
                <div class="fields">
                    <label>Nilai pertama<input name="numerator" type="number" min="0" max="9007199254740991" step="1" value="{{ old('numerator', $manual['a'] ?? 84) }}" required></label>
                    <label>Nilai kedua<input name="denominator" type="number" min="0" max="9007199254740991" step="1" value="{{ old('denominator', $manual['b'] ?? 60) }}" required></label>
                </div>
                <fieldset><legend>Metode Euclidean</legend>
                    <div class="methods">
                        @foreach (['iterative' => ['Iteratif', 'Menggunakan perulangan'], 'recursive' => ['Rekursif', 'Memanggil fungsi kembali']] as $value => $method)
                            <label class="method"><input type="radio" name="algorithm" value="{{ $value }}" {{ ($algorithm ?? 'iterative') === $value ? 'checked' : '' }}><span><strong>{{ $method[0] }}</strong><small>{{ $method[1] }}</small></span></label>
                        @endforeach
                    </div>
                </fieldset>
                <button class="primary" type="submit">Sederhanakan rasio <span aria-hidden="true">→</span></button>
            </form>
            <aside class="score" aria-live="polite">
                <div class="score-label">{{ isset($manual) ? 'Hasil perhitungan' : 'Contoh perhitungan' }}</div>
                @isset($manual)
                    <div class="score-ratio">{{ $manual['ratio'] }}</div>
                    <div class="score-detail">FPB = {{ $manual['gcd'] }} · {{ $algorithm === 'recursive' ? 'Rekursif' : 'Iteratif' }}</div>
                @else
                    <div class="score-ratio">7 : 5</div>
                    <div class="score-detail">84 : 60 dibagi FPB 12</div>
                @endisset
            </aside>
        </div>
        <p class="note">Rasio 0 : 0 tidak terdefinisi.</p>
    </section>
    <section role="tabpanel" id="panel-csv" aria-labelledby="tab-csv" @if ($selectedPanel !== 'csv') hidden @endif>
        <div class="section-heading"><div class="eyebrow">Dataset FIFA</div><h2>Bandingkan pemain</h2><p>Pilih dua pemain dan dua atribut dari file CSV.</p></div>
        <div class="surface">
            <label for="csvFile">File CSV</label>
            <div class="upload" id="uploadZone"><input id="csvFile" type="file" accept=".csv,text/csv"><p id="fileStatus">Pilih file atau seret CSV ke area ini. Maksimal 15 MB.</p></div>
            <p id="csvError" class="error" role="status"></p>
            <div id="csvConfig" hidden>
                <div class="csv-fields">
                    <label>Kolom nama<select id="playerCol"></select></label>
                    <label>Nilai pertama<select id="numCol"></select></label>
                    <label>Nilai kedua<select id="denCol"></select></label>
                </div>
                <div class="fields">
                    <label>Pemain pertama<select id="playerOne"></select></label>
                    <label>Pemain kedua<select id="playerTwo"></select></label>
                </div>
                <label class="method-select">Metode<select id="csvMethod"><option value="iterative">Iteratif</option><option value="recursive">Rekursif</option></select></label>
                <button class="primary" id="compareBtn" type="button">Bandingkan rasio <span aria-hidden="true">→</span></button>
            </div>
            <form id="compareForm" method="post" action="{{ route('ratio.compare') }}" hidden>@csrf
                <input type="hidden" name="algorithm"><input type="hidden" name="numerator_label"><input type="hidden" name="denominator_label"><div id="compareValues"></div>
            </form>
            @isset($players)
                <div class="table-scroll"><table><thead><tr><th>Pemain</th><th>{{ $numeratorLabel }}</th><th>{{ $denominatorLabel }}</th><th>FPB</th><th>Rasio</th></tr></thead>
                <tbody>@foreach ($players as $player)<tr><td>{{ $player['name'] }}</td><td>{{ $player['a'] }}</td><td>{{ $player['b'] }}</td><td>{{ $player['gcd'] }}</td><td><strong>{{ $player['ratio'] }}</strong></td></tr>@endforeach</tbody></table></div>
            @endisset
        </div>
        <p class="note">Atribut seperti shooting dan passing adalah rating gim jika tersedia dalam CSV.</p>
    </section>
    <section role="tabpanel" id="panel-benchmark" aria-labelledby="tab-benchmark" @if ($selectedPanel !== 'benchmark') hidden @endif>
        <div class="section-heading"><div class="eyebrow">Eksperimen</div><h2>Benchmark algoritma</h2><p>Bandingkan waktu iteratif dan rekursif pada pasangan Fibonacci.</p></div>
        <div class="surface">
            <div class="bench-form"><label>Indeks maksimum (8–40)<input id="maxN" type="number" min="8" max="40" step="1" value="32"></label><button class="primary" id="runBenchmark" data-url="{{ route('benchmark') }}" type="button">Jalankan pengukuran</button></div>
            <p id="benchStatus" class="note" role="status">Belum ada pengukuran.</p>
            <div id="chartArea" hidden><div class="legend"><span>Iteratif</span><span>Rekursif</span></div><canvas id="benchChart" aria-label="Grafik waktu algoritma"></canvas>
                <div class="table-scroll"><table><thead><tr><th>n</th><th>Iteratif (ms)</th><th>Rekursif (ms)</th></tr></thead><tbody id="benchRows"></tbody></table></div>
            </div>
        </div>
        <p class="note">Waktu ditampilkan per panggilan dan dapat berubah sesuai beban perangkat.</p>
    </section>
    <footer>Euclidean GCD <span>Kompleksitas waktu O(log(min(a,b)))</span></footer>
</main>
</body>
</html>
