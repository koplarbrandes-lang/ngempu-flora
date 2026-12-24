<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ __('app.public_adopters_title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #FAFAF7;
            --surface: #FFFFFF;
            --ink: #111A14;
            --muted: #5A6D61;
            --line: #E3E9E4;
            --forest: #143823;
            --forest-dark: #0A2013;
            --leaf: #2E7D47;
            --sprout: #A3D866;
            --soft: #F0F5F1;
            --border-radius: 22px;
        }
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                --bg: #0B140F;
                --surface: #132219;
                --ink: #EDF5EF;
                --muted: #91A698;
                --line: #1F3628;
                --forest: #6EC48B;
                --forest-dark: #08120D;
                --leaf: #44A262;
                --sprout: #BDE486;
                --soft: #172A1F;
            }
        }
        * { box-sizing: border-box; }
        html { overflow-x: hidden; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font: 400 16px/1.6 "Plus Jakarta Sans", system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        h1, h2, h3, h4 {
            font-family: "Bricolage Grotesque", system-ui, sans-serif;
            letter-spacing: -.03em;
            margin: 0;
        }
        .container {
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 24px;
        }
        @media (max-width: 600px) {
            .container { padding: 0 16px; }
        }

        .btn {
            font: 600 14px "Plus Jakarta Sans", sans-serif;
            background: #143823;
            color: #FFFFFF;
            border: 0;
            border-radius: 999px;
            padding: 10px 20px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: transform .15s ease, opacity .15s ease;
        }
        .btn:hover { transform: translateY(-1px); opacity: .94; }
        .btn-alt {
            background: var(--surface);
            color: var(--ink);
            border: 1px solid var(--line);
        }

        /* HEADER BANNER */
        .page-hero {
            padding: 104px 0 42px;
            background: linear-gradient(135deg, #102B1B 0%, #1B4A2E 60%, #245B3A 100%);
            color: #FFFFFF;
            text-align: center;
        }
        .section-tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .09em;
            color: #B7E07A;
            background: rgba(255, 255, 255, 0.12);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .page-hero h1 {
            font-size: clamp(30px, 4.5vw, 46px);
            font-weight: 800;
            margin-bottom: 12px;
        }
        .page-hero p {
            color: #DFECE2;
            max-width: 62ch;
            margin: 0 auto 28px;
            font-size: 16px;
        }
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            max-width: 780px;
            margin: 0 auto;
        }
        @media (max-width: 640px) {
            .stats-bar { grid-template-columns: 1fr; }
        }
        .stat-pill {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 14px 16px;
            backdrop-filter: blur(8px);
        }
        .stat-pill .num {
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: #BCE88A;
            line-height: 1.1;
        }
        .stat-pill .lbl {
            font-size: 12.5px;
            color: #E2F1E6;
            margin-top: 4px;
        }

        /* SEARCH BAR */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin: 34px 0 24px;
        }
        .search-form {
            display: flex;
            gap: 8px;
            flex: 1;
            min-width: 260px;
            max-width: 540px;
        }
        .search-form input {
            flex: 1;
            padding: 11px 16px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--ink);
            font: inherit;
            font-size: 14.5px;
        }
        .search-form input:focus-visible {
            outline: 2px solid var(--leaf);
            outline-offset: 1px;
        }

        /* ADOPTER PROFILE CARDS */
        .adopters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
            gap: 20px;
            padding-bottom: 64px;
        }
        @media (max-width: 600px) {
            .page-hero { padding: 80px 0 28px; }
            .page-hero p { font-size: 14.5px; }
            .toolbar { margin: 22px 0 18px; }
            .search-form { min-width: 100%; }
            .adopter-card { padding: 18px; }
        }
        .adopter-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--border-radius);
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 6px 22px rgba(20, 56, 35, 0.04);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .adopter-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(20, 56, 35, 0.09);
        }
        .adopter-head {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .adopter-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            flex-shrink: 0;
            overflow: hidden;
            border: 2.5px solid var(--leaf);
            background: linear-gradient(135deg, #143823, #2E7D47);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 21px;
            font-weight: 800;
        }
        .adopter-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .adopter-name {
            font-size: 19px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
        }
        .adopter-loc {
            font-size: 13px;
            color: var(--muted);
            margin-top: 3px;
        }
        .adopter-bio {
            font-size: 13.8px;
            color: var(--muted);
            line-height: 1.55;
            margin: 0;
        }
        .impact-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            background: var(--soft);
            border-radius: 14px;
            padding: 12px 14px;
        }
        .impact-row b {
            display: block;
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 18px;
            color: var(--forest);
        }
        .impact-row small {
            font-size: 11.5px;
            color: var(--muted);
        }
        .tree-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 6px;
        }
        .tree-pill {
            font-size: 12px;
            font-weight: 600;
            background: var(--bg);
            border: 1px solid var(--line);
            color: var(--ink);
            padding: 4px 10px;
            border-radius: 999px;
        }

    </style>
</head>
<body>

    @include('components.public-navbar')

    <header class="page-hero">
        <div class="container">
            <span class="section-tag">🌍 {{ __('app.public_adopters_tag') }}</span>
            <h1>{{ __('app.public_adopters_h1') }}</h1>
            <p>{{ __('app.public_adopters_lead') }}</p>

            <div class="stats-bar">
                <div class="stat-pill">
                    <div class="num">{{ $totalAdopters }}</div>
                    <div class="lbl">{{ __('app.public_adopters_stat_adopters') }}</div>
                </div>
                <div class="stat-pill">
                    <div class="num">{{ $totalTrees }}</div>
                    <div class="lbl">{{ __('app.public_adopters_stat_trees') }}</div>
                </div>
                <div class="stat-pill">
                    <div class="num">{{ $totalCO2Formatted }}</div>
                    <div class="lbl">{{ __('app.public_adopters_stat_co2') }}</div>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="toolbar">
            <form action="{{ route('adopters.public') }}" method="GET" class="search-form">
                <input type="text" name="q" value="{{ $search }}" placeholder="{{ __('app.public_adopters_search_placeholder') }}">
                <button type="submit" class="btn">🔍 {{ __('app.search') }}</button>
                @if ($search !== '')
                    <a href="{{ route('adopters.public') }}" class="btn btn-alt">✕ {{ __('app.reset') }}</a>
                @endif
            </form>

            <a href="{{ route('landing') }}" class="btn btn-alt">{{ __('app.back_to_landing') }}</a>
        </div>

        @if ($profiles->isEmpty())
            <div style="background:var(--surface); border:1px solid var(--line); border-radius:20px; padding:48px 24px; text-align:center; margin-bottom:60px;">
                <div style="font-size:44px; margin-bottom:10px;">🌱</div>
                <p style="color:var(--muted); margin:0 0 18px;">{{ __('app.public_adopters_empty') }}</p>
                @if ($search !== '')
                    <a href="{{ route('adopters.public') }}" class="btn">{{ __('app.reset') }}</a>
                @endif
            </div>
        @else
            <div class="adopters-grid">
                @foreach ($profiles as $profile)
                    <article class="adopter-card">
                        <div>
                            <div class="adopter-head">
                                <div class="adopter-avatar">
                                    @if ($profile->photo_url)
                                        <img src="{{ $profile->photo_url }}" alt="{{ $profile->name }}">
                                    @else
                                        <span>{{ $profile->initials }}</span>
                                    @endif
                                </div>
                                <div>
                                    <h2 class="adopter-name">{{ $profile->name }}</h2>
                                    <div class="adopter-loc">
                                        📍 {{ $profile->city ?: __('app.profile_city_empty') }}
                                        @if ($profile->joined_at)
                                            · 📅 {{ $profile->joined_at->translatedFormat('M Y') }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <p class="adopter-bio" style="margin-top:14px;">
                                {{ $profile->bio ?: __('app.profile_bio_empty') }}
                            </p>
                        </div>

                        <div>
                            <div class="impact-row">
                                <div>
                                    <b>{{ __('app.public_adopters_count_trees', ['count' => $profile->trees->count()]) }}</b>
                                    <small>{{ __('app.col_adopted_trees') }}</small>
                                </div>
                                <div>
                                    <b>{{ $profile->total_co2_formatted }}</b>
                                    <small>{{ __('app.co2_absorbed') }}</small>
                                </div>
                            </div>

                            <div style="margin-top:12px;">
                                <small style="font-weight:700; color:var(--muted); font-size:12px;">
                                    {{ __('app.public_adopters_trees_label') }}
                                </small>
                                <div class="tree-pills">
                                    @foreach ($profile->trees as $t)
                                        <span class="tree-pill" title="{{ $t->plot ?? 'Semaya' }}">
                                            🌱 {{ $t->tree_code }} · {{ $t->species->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>

    @include('components.public-footer')

</body>
</html>
