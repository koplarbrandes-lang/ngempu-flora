<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ __('app.adopter_dash_title', ['name' => $user->name]) }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F1F5F2;
            --surface: #FFFFFF;
            --ink: #14231B;
            --muted: #5B6B62;
            --line: #D8E2DB;
            --moss: #1F4D3A;
            --leaf: #4FA36B;
            --sprout: #B7E07A;
            --bark: #6E5644;
            --soft: #E3EEE6;
            --locked: #E8EEEA;
            --warnbg: #FEF3C7;
            --warn: #B45309;
            --badbg: #FEE4E2;
            --bad: #B42318;
            box-sizing: border-box;
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                --bg: #0F1A14;
                --surface: #16261D;
                --ink: #EAF3EC;
                --muted: #9BB0A2;
                --line: #264034;
                --moss: #8FD3A4;
                --leaf: #5DBB7B;
                --sprout: #C6EB8B;
                --bark: #A58468;
                --soft: #1C3227;
                --locked: #1A2B21;
                --warnbg: #3A2E0B;
                --warn: #FCD34D;
                --badbg: #3B1512;
                --bad: #FDA29B;
            }
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; overflow-x: hidden; }
        body {
            background: var(--bg);
            color: var(--ink);
            font: 400 15.5px/1.55 "DM Sans", system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .wrap {
            max-width: 780px;
            margin: 0 auto;
            padding: 18px 16px 50px;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .brand {
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--moss);
            text-decoration: none;
            letter-spacing: -.02em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .user-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        @media (max-width: 560px) {
            .wrap { padding: 14px 12px 42px; }
            .brand { font-size: 17px; }
            .user-nav { width: 100%; justify-content: space-between; }
            .tree-select { width: 100%; }
            .hero { padding: 20px 16px 0; border-radius: 20px; }
            .hero .meta { gap: 10px 16px; }
            .card { padding: 15px; border-radius: 16px; }
        }
        .pill {
            font-size: 13px;
            background: var(--soft);
            color: var(--moss);
            padding: 6px 14px;
            border-radius: 99px;
            font-weight: 600;
        }
        .btn {
            font: 600 14px "DM Sans", sans-serif;
            background: var(--moss);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 8px 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn.alt {
            background: var(--soft);
            color: var(--moss);
        }
        .btn:hover { opacity: .9; }

        /* USER SUMMARY METRICS */
        .summary-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(3, 1fr);
            margin-bottom: 20px;
        }
        @media(max-width: 600px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 18px;
            margin-top: 16px;
        }
        .summary-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 16px;
        }
        .summary-num {
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--moss);
            line-height: 1.1;
        }
        .summary-sub {
            color: var(--muted);
            font-size: 13px;
            margin-top: 4px;
        }

        /* TREE SELECTOR TABS */
        .tree-picker-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        .tree-select {
            font: inherit;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 8px 12px;
            font-weight: 600;
            cursor: pointer;
        }

        /* HERO TREE SCENE */
        .hero {
            background: var(--moss);
            color: #F1F8F3;
            border-radius: 24px;
            padding: 24px 22px 6px;
            overflow: hidden;
            position: relative;
        }
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) .hero {
                background: #1B3A2B;
                color: #EAF3EC;
            }
        }
        .hero h1 {
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: clamp(26px, 6vw, 38px);
            line-height: 1.08;
            font-weight: 700;
            margin: 0;
            letter-spacing: -.02em;
        }
        .hero p {
            margin: 6px 0 0;
            opacity: .88;
            font-size: 14.5px;
        }
        .hero .meta {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 14px;
            font-size: 13.5px;
            opacity: .92;
        }
        .hero .meta b {
            font-weight: 600;
            display: block;
            font-size: 14px;
        }
        .scene .t {
            transform-box: fill-box;
            transform-origin: 50% 100%;
            transition: transform .7s cubic-bezier(.3, .8, .3, 1);
        }
        .scene .c {
            transform-box: fill-box;
            transform-origin: 50% 50%;
            transition: transform .6s cubic-bezier(.3, 1.3, .5, 1);
        }

        /* WEEK SELECTOR */
        .bar {
            height: 12px;
            border-radius: 99px;
            background: var(--soft);
            overflow: hidden;
            margin-top: 14px;
        }
        .bar i {
            display: block;
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--leaf), var(--sprout));
            border-radius: 99px;
            transition: width .8s ease;
        }
        .barlab {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: var(--muted);
            margin-top: 6px;
        }
        .weeks {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 14px;
        }
        @media (min-width: 440px) {
            .weeks { grid-template-columns: repeat(6, 1fr); }
        }
        @media (min-width: 560px) {
            .weeks { grid-template-columns: repeat(8, 1fr); }
        }
        .wk {
            font: 600 14px "DM Sans", sans-serif;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--ink);
            border-radius: 12px;
            padding: 0;
            height: 50px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }
        .wk span { position: relative; z-index: 1; padding-bottom: 6px; }
        .wk::before {
            content: "";
            position: absolute;
            left: 0; right: 0; bottom: 0;
            height: var(--g, 15%);
            background: var(--soft);
            transition: background .2s;
        }
        .wk:hover:not(:disabled)::before { background: var(--sprout); }
        .wk[aria-pressed="true"] { border: 2px solid var(--moss); }
        .wk[aria-pressed="true"]::before { background: var(--leaf); }
        .wk[aria-pressed="true"] span { color: #fff; }
        .wk:disabled {
            cursor: not-allowed;
            color: var(--muted);
            background: var(--locked);
            border-style: dashed;
        }
        .wk:disabled::before { display: none; }

        /* DETAIL MINGGU */
        .detail {
            margin-top: 16px;
            border-top: 1px solid var(--line);
            padding-top: 16px;
        }
        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .detail h3 {
            margin: 0;
            font: 700 22px "Bricolage Grotesque", sans-serif;
            letter-spacing: -.02em;
        }
        .badge {
            font-size: 12px;
            padding: 3px 10px;
            border-radius: 99px;
            font-weight: 600;
        }
        .badge-real { background: var(--soft); color: var(--moss); }
        .badge-est { background: var(--locked); color: var(--muted); }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin: 14px 0;
        }
        @media (max-width: 480px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .stats .stat:last-child { grid-column: span 2; }
            .stat .num { font-size: 21px; }
        }
        .stat {
            background: var(--soft);
            border-radius: 14px;
            padding: 12px;
        }
        .stat .num {
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--moss);
            line-height: 1.1;
        }
        .stat small { color: var(--muted); font-size: 12px; }

        .admin-note-box {
            background: var(--bg);
            border-left: 4px solid var(--leaf);
            border-radius: 0 12px 12px 0;
            padding: 12px 14px;
            margin: 12px 0;
        }
        .admin-note-box b {
            display: block;
            color: var(--moss);
            font-size: 13.5px;
            margin-bottom: 2px;
        }

        .photo-preview {
            margin-top: 14px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--line);
            background: #000;
        }
        .photo-preview img {
            width: 100%;
            height: auto;
            display: block;
            max-height: 420px;
            object-fit: cover;
        }

        .calc {
            margin: 14px 0 0;
            padding: 12px 14px;
            background: var(--soft);
            border-radius: 12px;
            font-size: 13.5px;
            color: var(--ink);
        }
        .calc b { display: block; color: var(--moss); margin-bottom: 2px; }

        .chart { width: 100%; height: auto; margin-top: 8px; }
        .qr {
            display: flex;
            gap: 18px;
            align-items: center;
            flex-wrap: wrap;
        }
        #qrbox {
            background: #fff;
            padding: 8px;
            border-radius: 14px;
            border: 1px solid var(--line);
            min-width: 130px;
            min-height: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .alert-success {
            background: var(--soft);
            color: var(--moss);
            border: 1px solid var(--leaf);
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 14.5px;
        }
        footer {
            margin-top: 28px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="wrap">
    <header>
        <a href="{{ url('/') }}" class="brand" title="{{ __('app.brand_landing_title') }}">
            <img src="{{ asset('images/logo-ngempu-flora.jpg') }}" alt="Logo Ngempu Flora" style="width:34px; height:34px; border-radius:50%; object-fit:cover; box-shadow:0 2px 6px rgba(0,0,0,0.15);">
            <span>{{ __('app.adopter_dash_brand') }}</span>
        </a>
        <div class="user-nav">
            @include('components.lang-switcher')
            <a href="{{ route('user.profile') }}" class="pill" style="text-decoration:none; display:inline-flex; align-items:center; gap:7px;" title="{{ __('app.profile_edit_btn') }}">
                @if ($user->photo_url)
                    <img src="{{ $user->photo_url }}" alt="{{ $user->name }}" style="width:20px; height:20px; border-radius:50%; object-fit:cover;">
                @else
                    <span>👤</span>
                @endif
                <span>{{ $user->name }}</span>
            </a>
            <a href="{{ route('user.certificate', $selectedTree) }}" class="btn" style="font-size:12.5px; padding:6px 14px; background:var(--moss);">
                📜 {{ __('app.certificate') }}
            </a>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn alt" style="font-size:12.5px; padding:6px 12px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>{{ __('app.logout') }}</span>
                </button>
            </form>
        </div>
    </header>

    {{-- BANNER PROFIL ADOPTER (DI ATAS ALERT SELAMAT DATANG) --}}
    @include('components.adopter-profile-banner', ['user' => $user])

    @if (session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    {{-- BANNER SERTIFIKAT --}}
    <div style="background:var(--moss); border-radius:16px; padding:16px 20px; margin-bottom:18px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; color:#f1f8f3;">
        <div>
            <div style="font-weight:700; font-size:15px;">📜 {{ __('app.cert_banner_title') }}</div>
            <div style="font-size:13px; opacity:.85; margin-top:2px;">
                @if ($totalTrees > 1)
                    {!! __('app.cert_banner_sub_multi', ['count' => $totalTrees, 'codes' => e($certCodesLabel)]) !!}
                @else
                    {!! __('app.cert_banner_sub', ['code' => e($selectedTree->tree_code)]) !!}
                @endif
            </div>
        </div>
        <a href="{{ route('user.certificate', $selectedTree) }}" 
           style="background:#fff; color:var(--moss); font:600 13.5px 'DM Sans',sans-serif; padding:9px 20px; border-radius:10px; text-decoration:none; display:inline-flex; align-items:center; gap:6px; white-space:nowrap;">
            🖨️ {{ __('app.cert_open_print') }}
        </a>
    </div>

    <!-- RINGKASAN SELURUH POHON MILIK ADOPTER -->
    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-num">{{ $totalTrees }}</div>
            <div class="summary-sub">{{ __('app.summary_trees') }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-num">{{ $totalCO2Formatted }}</div>
            <div class="summary-sub">{{ __('app.summary_co2') }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-num">{{ number_format($totalLeaves) }}</div>
            <div class="summary-sub">{{ __('app.summary_leaves') }}</div>
        </div>
    </div>

    <!-- PEMILIH POHON JIKA MEMILIKI BANYAK POHON -->
    <div class="tree-picker-row">
        <div>
            <h2 style="font-family:'Bricolage Grotesque',sans-serif; font-size:20px; margin:0;">
                {{ __('app.selected_tree_monitoring') }}
            </h2>
            <small style="color:var(--muted);">{{ __('app.selected_tree_sub') }}</small>
        </div>

        @if ($trees->count() > 1)
            <select class="tree-select" onchange="window.location.href='?tree_id=' + this.value;">
                @foreach ($trees as $t)
                    <option value="{{ $t->id }}" @selected($t->id === $selectedTree->id)>
                        {{ $t->tree_code }} • {{ $t->species->name }} ({{ __('app.month_n', ['n' => $t->current_week]) }})
                    </option>
                @endforeach
            </select>
        @endif
    </div>

    <!-- HERO SECTION DENGAN SVG TUMBUH DINAMIS -->
    <section class="hero" aria-labelledby="tname">
        <h1 id="tname">{{ $selectedTree->species->name }} {{ $selectedTree->tree_code }}</h1>
        <p id="tsub"><i>{{ $selectedTree->species->display_name }}</i> • {{ __('app.adopted_by') }} <b>{{ $selectedTree->adopter_name }}</b></p>
        
        <div class="meta">
            <div>{{ __('app.planted') }}: <b>{{ $selectedTree->planted_date->translatedFormat('d F Y') }}</b></div>
            <div>{{ __('app.plot') }}: <b>{{ $selectedTree->plot ?? 'Semaya' }}</b></div>
            <div>{{ __('app.program') }}: <b>{{ __('app.months_duration', ['n' => $totalWeeks]) }}</b></div>
            <div>{{ __('app.status') }}: <b>{{ $selectedTree->isUpdatedThisMonth() ? __('app.just_updated') : __('app.month_num', ['n' => $selectedTree->current_week]) }}</b></div>
        </div>

            @include('components.hero-photo-viewer')
    </section>

    <!-- KARTU PROGRESS BULANAN -->
    <section class="card" aria-labelledby="ph">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
            <div>
                <h2 id="ph" style="font-family:'Bricolage Grotesque',sans-serif; font-size:20px; margin:0;">
                    {{ __('app.monthly_progress') }}
                </h2>
                <p class="sub" id="psub" style="margin:2px 0 0; color:var(--muted); font-size:13.5px;">
                    {{ __('app.monthly_progress_sub') }}
                </p>
            </div>
            <span class="pill" id="progress-pill" style="font-size:12px;">{{ __('app.month_of', ['current' => $activeWeek, 'total' => $totalWeeks]) }}</span>
        </div>

        <div class="bar">
            <i id="progress-bar" style="width: {{ round(($activeWeek / $totalWeeks) * 100) }}%;"></i>
        </div>
        <div class="barlab">
            <span id="progress-start-label">{{ __('app.month_n', ['n' => $activeWeek]) }}</span>
            <span>{{ __('app.target_end_month', ['n' => $totalWeeks]) }}</span>
        </div>

        <!-- TOMBOL BULAN -->
        <div class="weeks" id="weeks-container">
            @foreach ($weeklyData as $w => $data)
                <button type="button" 
                    class="wk" 
                    data-week="{{ $w }}"
                    @if(!$data['is_unlocked']) disabled title="{{ __('app.not_reached_yet') }}" @endif
                    @if($w === $activeWeek) aria-pressed="true" @endif
                    style="--g: {{ min(100, round(($w / $totalWeeks) * 100)) }}%;">
                    <span>{{ $w }}</span>
                </button>
            @endforeach
        </div>

        <!-- DETAIL BULAN TERPILIH (HASIL INPUT ADMIN) -->
        <div class="detail">
            <div class="detail-header">
                <h3 id="detail-title">{{ __('app.month_num', ['n' => $activeWeek]) }}</h3>
                <span id="detail-badge" class="badge {{ $activeData['has_real'] ? 'badge-real' : 'badge-est' }}">
                    {{ $activeData['has_real'] ? __('app.admin_field_data', ['date' => $activeData['logged_at'] ?? __('app.active_status')]) : __('app.standard_estimate') }}
                </span>
            </div>
            
            <div class="stats">
                <div class="stat">
                    <div class="num" id="stat-height">{{ $activeData['measurement_cm'] }}</div>
                    <small id="stat-label">{{ $species->label }} (cm)</small>
                </div>
                <div class="stat">
                    <div class="num" id="stat-leaves">{{ $activeData['leaf_count'] ?? '—' }}</div>
                    <small>{{ __('app.leaf_count') }}</small>
                </div>
                <div class="stat">
                    <div class="num" id="stat-co2">{{ $activeData['total_co2_formatted'] }}</div>
                    <small>{{ __('app.co2_absorbed') }}</small>
                </div>
            </div>

            <!-- CATATAN DARI ADMIN -->
            <div class="admin-note-box">
                <b>📝 {{ __('app.admin_note_heading') }}</b>
                <span id="week-note">{{ $activeData['note'] }}</span>
            </div>

            <!-- PERHITUNGAN KARBON ALLOMETRIK -->
            <div class="calc">
                <b>🌿 {{ __('app.ipcc_method_heading') }}</b>
                <span id="calc-text">
                    {{ __('app.calc_explanation_tpl', ['label' => $species->label, 'cm' => $activeData['measurement_cm'], 'biomass' => $activeData['dry_biomass_kg'], 'co2' => $activeData['total_co2_formatted']]) }}
                </span>
            </div>
        </div>
    </section>

    <!-- GRAFIK PERTUMBUHAN SVG -->
    <section class="card">
        <h2 style="font-family:'Bricolage Grotesque',sans-serif; font-size:20px; margin:0;">
            {{ __('app.growth_chart') }}
        </h2>
        <p class="sub" style="margin:2px 0 8px; color:var(--muted); font-size:13.5px;">
            {{ __('app.growth_chart_sub') }}
        </p>
        <svg id="chart-svg" class="chart" viewBox="0 0 640 180"></svg>
    </section>

    <footer>
        <p>NGEMPU FLORA — YAYASAN KEDAI MASYARAKAT</p>
    </footer>
</div>

<script>
    const TOTAL_WEEKS = {{ $totalWeeks }};
    const treeSpeciesKey = "{{ $species->key }}";
    const weeklyData = @json($weeklyData);
    let currentActiveWeek = {{ $activeWeek }};
    const T_MONTH_NUM = @json(__('app.month_num', ['n' => ':n']));
    const T_MONTH_N = @json(__('app.month_n', ['n' => ':n']));
    const T_MONTH_OF = @json(__('app.month_of', ['current' => ':current', 'total' => $totalWeeks]));
    const T_FIELD_DATA = @json(__('app.admin_field_data', ['date' => ':date']));
    const T_ACTIVE = @json(__('app.active_status'));
    const T_STD_EST = @json(__('app.standard_estimate'));
    const T_FIELD_PHOTO = @json(__('app.field_photo_title', ['n' => ':n']));
    const T_SPECIES_LABEL = @json($species->label);
    const T_HEALTH_SHORT = @json(__('app.health_short'));
    const T_CALC_JS = @json(__('app.calc_explanation_js'));

    function drawTreeShape(w) {
        const p = w / TOTAL_WEEKS;
        const th = 30 + p * 130;
        const top = 268 - th;
        const blobs = [[0,-6,26],[-34,14,22],[34,14,22],[-20,-30,20],[22,-32,20],[0,-52,18],[-52,34,16],[52,34,16]];
        const need = Math.max(1, Math.ceil(p * blobs.length));
        const scale = .6 + p * .9;
        
        let svg = `<g class="t" style="transform:scaleY(${(th / 160).toFixed(3)})">
            <path d="M172 268 L176 108 L184 108 L188 268Z" fill="var(--bark)" transform="translate(0,-8)"/>
            <path d="M180 200 Q205 185 218 160" stroke="var(--bark)" stroke-width="4" fill="none" stroke-linecap="round" opacity="${p > .4 ? 1 : 0}"/>
        </g>`;
        
        const cy = top + 10;
        const cols = ['#3E8F5C', '#4FA36B', '#66B97F', '#7FCB8F'];
        blobs.forEach((b, i) => {
            const on = i < need;
            svg += `<circle class="c" cx="${180 + b[0] * scale}" cy="${cy + b[1] * scale}" r="${b[2] * scale}" fill="${cols[i % 4]}" style="transform:scale(${on ? 1 : 0})"/>`;
        });

        if (w <= 2) {
            svg = `<path d="M180 268 V236" stroke="#B7E07A" stroke-width="4" stroke-linecap="round"/>
                   <ellipse cx="168" cy="232" rx="14" ry="8" fill="#7FCB8F" transform="rotate(-25 168 232)"/>
                   <ellipse cx="192" cy="228" rx="14" ry="8" fill="#4FA36B" transform="rotate(25 192 228)"/>`;
        }

        document.getElementById('tree-svg').innerHTML = svg;
    }

    function drawVine(w) {
        const p = w / TOTAL_WEEKS;
        const yT = 268 - (24 + p * 176);
        const n = Math.max(2, Math.round(p * 14));
        let s = '<path d="M118 270V66M242 270V66" stroke="#8B6F58" stroke-width="5" stroke-linecap="round"/><path d="M118 110H242M118 170H242M118 230H242" stroke="#8B6F58" stroke-width="2" opacity=".6"/>';
        s += `<path d="M180 268 Q150 ${(268 + yT) / 2} 180 ${yT}" stroke="#3E8F5C" stroke-width="4" fill="none" stroke-linecap="round"/>`;
        
        for (let i = 0; i < n; i++) {
            const ly = 260 - (i / n) * (260 - yT);
            const side = i % 2 === 0 ? -1 : 1;
            s += `<path d="M180 ${ly} Q${180 + side * 22} ${ly - 8} ${180 + side * 30} ${ly + 4} Q${180 + side * 15} ${ly + 14} 180 ${ly}" fill="#4FA36B"/>`;
        }

        document.getElementById('tree-svg').innerHTML = s;
    }

    function renderTree(w) {
        if (treeSpeciesKey === 'inca') {
            drawVine(w);
        } else {
            drawTreeShape(w);
        }
    }

    function selectWeek(w) {
        currentActiveWeek = w;
        const data = weeklyData[w];
        if (!data) return;

        // Update Buttons
        document.querySelectorAll('.wk').forEach(btn => {
            btn.setAttribute('aria-pressed', parseInt(btn.dataset.week) === w ? 'true' : 'false');
        });

        // Update Progress Pill, Label & Bar
        const progressPill = document.getElementById('progress-pill');
        if (progressPill) progressPill.textContent = T_MONTH_OF.replace(':current', w);
        const startLabel = document.getElementById('progress-start-label');
        if (startLabel) startLabel.textContent = T_MONTH_N.replace(':n', w);
        const progressBar = document.getElementById('progress-bar');
        if (progressBar) progressBar.style.width = Math.min(100, Math.round((w / TOTAL_WEEKS) * 100)) + '%';

        // Update Detail Texts
        document.getElementById('detail-title').textContent = T_MONTH_NUM.replace(':n', w);
        const badge = document.getElementById('detail-badge');
        if (data.has_real) {
            badge.className = 'badge badge-real';
            badge.textContent = T_FIELD_DATA.replace(':date', data.logged_at || T_ACTIVE);
        } else {
            badge.className = 'badge badge-est';
            badge.textContent = T_STD_EST;
        }

        document.getElementById('stat-height').textContent = data.measurement_cm;
        document.getElementById('stat-leaves').textContent = data.leaf_count || '—';
        document.getElementById('stat-co2').textContent = data.total_co2_formatted;
        document.getElementById('week-note').textContent = data.note;

        // Photo handling in Hero banner
        const heroSceneWrap = document.getElementById('hero-scene-wrap');
        const heroPhotoWrap = document.getElementById('hero-photo-wrap');
        const heroTreePhoto = document.getElementById('hero-tree-photo');
        const heroPhotoTag = document.getElementById('hero-photo-tag');
        const heroPhotoDate = document.getElementById('hero-photo-date');
        const heroPhotoStats = document.getElementById('hero-photo-stats');

        if (data.photo_url) {
            heroTreePhoto.src = data.photo_url;
            heroPhotoTag.textContent = T_FIELD_PHOTO.replace(':n', w);
            if (heroPhotoDate) heroPhotoDate.textContent = data.logged_at_month || '';
            if (heroPhotoStats) {
                heroPhotoStats.textContent = `${T_SPECIES_LABEL}: ${data.measurement_short || data.measurement_cm + ' cm'} • ${T_HEALTH_SHORT}: ${data.health_label || ''}`;
            }
            heroPhotoWrap.style.display = 'block';
            if (heroSceneWrap) heroSceneWrap.style.display = 'none';
        } else {
            heroPhotoWrap.style.display = 'none';
            if (heroSceneWrap) heroSceneWrap.style.display = 'block';
        }

        // Calculation text
        document.getElementById('calc-text').textContent = T_CALC_JS
            .replace(':cm', data.measurement_cm)
            .replace(':biomass', data.dry_biomass_kg)
            .replace(':co2', data.total_co2_formatted);

        // Render Tree Illustration
        renderTree(w);
        drawChart();
    }

    function drawChart() {
        const W = 640, H = 180, px = 38, py = 20;
        const pts = [];
        let maxH = 0;

        for (let w = 1; w <= TOTAL_WEEKS; w++) {
            const h = weeklyData[w].measurement_cm;
            if (h > maxH) maxH = h;
            if (w <= {{ $selectedTree->current_week }}) {
                pts.push([w, h]);
            }
        }
        maxH = Math.max(maxH, 100);

        const X = w => px + (w - 1) / (TOTAL_WEEKS - 1) * (W - px - 15);
        const Y = h => H - py - (h / maxH) * (H - py * 2);

        let s = '';
        [0, 0.5, 1].forEach(f => {
            const y = Y(maxH * f);
            s += `<line x1="${px}" x2="${W - 15}" y1="${y}" y2="${y}" stroke="var(--line)"/>
                  <text x="${px - 6}" y="${y + 4}" text-anchor="end" font-size="11" fill="var(--muted)">${Math.round(maxH * f)}</text>`;
        });

        s += `<polyline fill="none" stroke="var(--leaf)" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" points="${pts.map(p => X(p[0]) + ',' + Y(p[1])).join(' ')}"/>`;
        s += `<circle cx="${X(currentActiveWeek)}" cy="${Y(weeklyData[currentActiveWeek].measurement_cm)}" r="6" fill="var(--moss)" stroke="var(--surface)" stroke-width="3"/>`;
        s += `<text x="${px}" y="${H - 2}" font-size="11" fill="var(--muted)">${T_MONTH_N.replace(':n', 1)}</text>
              <text x="${W - 15}" y="${H - 2}" text-anchor="end" font-size="11" fill="var(--muted)">${T_MONTH_N.replace(':n', TOTAL_WEEKS)}</text>`;

        document.getElementById('chart-svg').innerHTML = s;
    }

    // Init Week Button Clicks
    document.querySelectorAll('.wk:not(:disabled)').forEach(b => {
        b.addEventListener('click', () => {
            selectWeek(parseInt(b.dataset.week));
        });
    });

    // Initial render
    renderTree(currentActiveWeek);
    drawChart();
</script>
@include('components.photo-lightbox')
</body>
</html>
