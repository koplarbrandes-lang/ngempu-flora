<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ __('app.landing_title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&display=swap" rel="stylesheet">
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
            --leaf-bright: #3E9B5B;
            --sprout: #A3D866;
            --soft: #F0F5F1;
            --gold: #D97706;
            --gold-bg: #FEF3C7;
            --border-radius: 24px;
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
                --leaf-bright: #56B774;
                --sprout: #BDE486;
                --soft: #172A1F;
                --gold: #FBBF24;
                --gold-bg: #352608;
            }
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; overflow-x: hidden; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font: 400 16px/1.65 "Plus Jakarta Sans", system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .brand-font {
            font-family: "Bricolage Grotesque", system-ui, sans-serif;
            letter-spacing: -.03em;
            margin: 0;
        }

        .container {
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 24px;
        }
        @media(max-width: 600px) {
            .container { padding: 0 16px; }
        }

        /* BRAND (for Footer) */
        .brand {
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 21px;
            font-weight: 800;
            color: var(--forest);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -.02em;
            white-space: nowrap;
        }
        .brand-logo-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(20, 56, 35, 0.18);
            display: block;
            flex-shrink: 0;
        }

        /* BUTTONS */
        .btn {
            font: 600 14px "Plus Jakarta Sans", sans-serif;
            background: #143823;
            color: #FFFFFF;
            border: 0;
            border-radius: 999px;
            padding: 10px 22px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all .2s cubic-bezier(.16, 1, .3, 1);
            box-shadow: 0 4px 12px rgba(20, 56, 35, 0.16);
        }
        .btn:hover {
            background: #0A2013;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(20, 56, 35, 0.22);
        }
        .btn:active {
            transform: translateY(0);
        }
        .btn-alt {
            background: #FFFFFF;
            color: #111A14;
            border: 1px solid var(--line);
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }
        .btn-alt:hover {
            background: var(--soft);
            border-color: #C7D4CA;
            color: var(--forest);
        }
        .btn-lg {
            padding: 13px 28px;
            font-size: 15.5px;
            border-radius: 999px;
        }

        /* HERO SECTION WITH NGEMPU FLORA GARDEN AERIAL BACKGROUND */
        .hero {
            padding: 112px 0 60px;
            text-align: center;
            position: relative;
            background: linear-gradient(180deg, rgba(10, 24, 16, 0.62) 0%, rgba(13, 30, 20, 0.72) 45%, rgba(10, 24, 16, 0.88) 100%),
                        url("{{ asset('images/hero-ngempu-garden-bg.jpg') }}") center center / cover no-repeat;
            color: #FFFFFF;
        }
        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #E2F4E6;
            font-size: 13px;
            font-weight: 600;
            padding: 7px 20px;
            border-radius: 999px;
            margin-bottom: 26px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }
        .hero h1 {
            font-size: clamp(38px, 6vw, 68px);
            line-height: 1.08;
            font-weight: 800;
            color: #FFFFFF;
            max-width: 20ch;
            margin: 0 auto 20px;
            letter-spacing: -.035em;
            text-shadow: 0 4px 24px rgba(0, 0, 0, 0.45);
        }
        .hero h1 span.gradient {
            background: linear-gradient(135deg, #A8E6A3 0%, #D8F7B5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p.lead {
            font-size: clamp(16px, 2.2vw, 19px);
            color: #E0ECE3;
            max-width: 50ch;
            margin: 0 auto 36px;
            line-height: 1.68;
            font-weight: 400;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.4);
        }
        .hero-cta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }
        .hero .btn-hero-primary {
            background: #2E7D47;
            color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 24px rgba(46, 125, 71, 0.45);
        }
        .hero .btn-hero-primary:hover {
            background: #236538;
            box-shadow: 0 10px 28px rgba(46, 125, 71, 0.6);
        }
        .hero .btn-hero-alt {
            background: rgba(255, 255, 255, 0.95);
            color: #111A14;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }
        .hero .btn-hero-alt:hover {
            background: #FFFFFF;
            color: #143823;
        }

        /* TRUST BAR INSIDE HERO */
        .trust-section {
            text-align: center;
            margin-bottom: 50px;
            padding: 0 20px;
        }
        .trust-label {
            font-size: 13.5px;
            color: #C7D8CD;
            letter-spacing: .01em;
            margin-bottom: 18px;
            font-weight: 500;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }
        .trust-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px 28px;
            flex-wrap: wrap;
        }
        .trust-badge {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            color: #E2ECE5;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            padding: 6px 16px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        /* STATS BAR */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--border-radius);
            padding: 28px 30px;
            box-shadow: 0 12px 36px rgba(0,0,0,0.03);
            text-align: left;
        }
        @media(max-width: 800px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media(max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
        .stat-item .num {
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 34px;
            font-weight: 800;
            color: var(--forest);
            line-height: 1.1;
            letter-spacing: -.02em;
        }
        .stat-item .label {
            font-size: 13.5px;
            color: var(--muted);
            margin-top: 5px;
            font-weight: 500;
        }

        /* SECTION STYLING */
        section {
            padding: 80px 0;
        }
        .section-header {
            text-align: center;
            max-width: 660px;
            margin: 0 auto 50px;
        }
        .section-tag {
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: .09em;
            color: var(--leaf);
            font-weight: 700;
            margin-bottom: 10px;
            display: inline-block;
            background: var(--soft);
            padding: 4px 14px;
            border-radius: 999px;
        }
        .section-header h2 {
            font-size: clamp(30px, 4.2vw, 44px);
            line-height: 1.14;
            color: var(--ink);
            font-weight: 800;
        }
        .section-header p {
            color: var(--muted);
            font-size: 16.5px;
            margin-top: 14px;
            line-height: 1.6;
        }

        /* KRISIS IKLIM SECTION */
        .climate-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 40px;
            align-items: center;
        }
        @media(max-width: 860px) {
            .climate-grid { grid-template-columns: 1fr; }
        }
        .climate-fact {
            display: grid;
            gap: 16px;
        }
        .fact-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-left: 4px solid var(--leaf);
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.02);
            transition: transform .2s ease;
        }
        .fact-card:hover {
            transform: translateY(-2px);
        }
        .fact-card h4 {
            font-size: 17.5px;
            color: var(--forest);
            margin-bottom: 5px;
            font-weight: 700;
        }
        .fact-card p {
            margin: 0;
            color: var(--muted);
            font-size: 14.5px;
            line-height: 1.6;
        }

        /* SPECIES COMPARISON */
        .species-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 26px;
        }
        @media(max-width: 800px) {
            .species-grid { grid-template-columns: 1fr; }
        }
        .species-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--border-radius);
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            transition: transform .25s, box-shadow .25s;
        }
        .species-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 44px rgba(20, 56, 35, 0.08);
        }
        .species-card-img-wrap {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
            background: #E8EFEA;
        }
        .species-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s cubic-bezier(.16, 1, .3, 1);
            display: block;
        }
        .species-card:hover .species-card-img {
            transform: scale(1.05);
        }
        .species-card-img-badge {
            position: absolute;
            bottom: 12px;
            left: 16px;
            background: rgba(17, 26, 20, 0.75);
            backdrop-filter: blur(8px);
            color: #FFFFFF;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
            letter-spacing: .02em;
        }
        .species-card-body {
            padding: 28px 28px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex: 1;
        }
        .species-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            z-index: 2;
        }
        .species-card.moringa::before { background: linear-gradient(90deg, #143823, #2E7D47); }
        .species-card.inca::before { background: linear-gradient(90deg, #D97706, #A3D866); }
        .species-badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 16px;
        }
        .badge-moringa { background: var(--soft); color: var(--forest); }
        .badge-inca { background: var(--gold-bg); color: var(--gold); }
        .species-card h3 {
            font-size: 28px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 4px;
        }
        .species-card .scientific {
            font-style: italic;
            color: var(--muted);
            font-size: 14.5px;
            margin-bottom: 16px;
            display: block;
        }
        .spec-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            display: grid;
            gap: 12px;
        }
        .spec-list li {
            display: flex;
            gap: 10px;
            font-size: 14.5px;
            color: var(--ink);
            line-height: 1.55;
        }
        .spec-list li b {
            color: var(--forest);
            min-width: 140px;
        }

        /* HOW IT WORKS STEPS */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        @media(max-width: 860px) {
            .steps-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media(max-width: 500px) {
            .steps-grid { grid-template-columns: 1fr; }
        }
        .step-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--border-radius);
            padding: 28px 24px;
            position: relative;
            box-shadow: 0 4px 18px rgba(0,0,0,0.02);
            transition: transform .2s ease;
        }
        .step-card:hover {
            transform: translateY(-3px);
        }
        .step-num {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #143823;
            color: #A3D866;
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 20px;
            font-weight: 800;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
        }
        .step-card h4 {
            font-size: 18px;
            margin-bottom: 6px;
            color: var(--ink);
            font-weight: 700;
        }
        .step-card p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
            line-height: 1.55;
        }

        /* LIVE ADOPTED TREES SHOWCASE */
        .showcase-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
            gap: 20px;
        }

        /* MOBILE SMARTPHONE TUNING */
        @media(max-width: 640px) {
            .hero { padding: 86px 0 38px; }
            .hero-pill { font-size: 12px; padding: 6px 14px; margin-bottom: 18px; }
            .hero h1 { font-size: clamp(28px, 8.2vw, 40px); margin-bottom: 14px; }
            .hero p.lead { font-size: 15px; margin-bottom: 26px; }
            .hero-cta { gap: 10px; margin-bottom: 34px; flex-direction: column; align-items: stretch; }
            .hero-cta .btn-lg { width: 100%; padding: 12px 20px; font-size: 14.5px; }
            .trust-section { margin-bottom: 32px; padding: 0; }
            .trust-logos { gap: 8px; }
            .trust-badge { font-size: 12px; padding: 5px 12px; }
            .stats-grid { padding: 20px 18px; gap: 14px; }
            .stat-item .num { font-size: 26px; }

            section { padding: 52px 0; }
            .section-header { margin-bottom: 32px; }
            .section-header h2 { font-size: 26px; }
            .section-header p { font-size: 15px; }

            .species-card-img-wrap { height: 190px; }
            .species-card-body { padding: 20px 18px; }
            .species-card h3 { font-size: 23px; }
            .spec-list li { flex-direction: column; gap: 2px; font-size: 14px; }
            .spec-list li b { min-width: 0; }

            .ipcc-box { padding: 26px 18px; margin-top: 28px; }
            .ipcc-box h3 { font-size: 22px; }
            .f-chip { font-size: 13px; padding: 9px 13px; width: 100%; }

            .cta-banner { padding: 42px 20px; margin: 36px 0; border-radius: 22px; }
            .cta-banner h2 { font-size: 26px; }
            .cta-banner p { font-size: 15px; margin-bottom: 24px; }
        }
        .showcase-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 18px rgba(0,0,0,0.02);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .showcase-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(20, 56, 35, 0.08);
        }
        .showcase-card h4 {
            font-size: 18px;
            color: var(--forest);
            font-weight: 700;
        }
        .tree-month-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #E8F5EC;
            color: #143823;
            font-weight: 700;
            font-size: 11.5px;
            padding: 4px 12px;
            border-radius: 999px;
            border: 1px solid #BFE3C7;
            letter-spacing: .02em;
        }
        .showcase-meta {
            font-size: 13.5px;
            color: var(--muted);
            margin: 10px 0 18px;
            line-height: 1.6;
        }

        /* IPCC FORMULA BOX */
        .ipcc-box {
            background: #143823;
            color: #F1F8F3;
            border-radius: var(--border-radius);
            padding: 44px 38px;
            margin-top: 44px;
            box-shadow: 0 16px 40px rgba(20, 56, 35, 0.2);
        }
        .ipcc-box h3 {
            font-size: 28px;
            color: #FFFFFF;
            margin-bottom: 10px;
            font-weight: 800;
        }
        .ipcc-box p {
            opacity: .9;
            font-size: 15.5px;
            max-width: 65ch;
            line-height: 1.65;
        }
        .formula-chips {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }
        .f-chip {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.18);
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 14px;
            backdrop-filter: blur(4px);
        }

        /* CTA BANNER */
        .cta-banner {
            background: linear-gradient(135deg, #0A2013 0%, #143823 60%, #1C4D32 100%);
            color: #fff;
            border-radius: 32px;
            padding: 68px 36px;
            text-align: center;
            margin: 60px 0;
            box-shadow: 0 20px 50px rgba(10, 32, 19, 0.25);
            position: relative;
            overflow: hidden;
        }
        .cta-banner::before {
            content: "";
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(163, 216, 102, 0.15) 0%, transparent 70%);
            pointer-events: none;
        }
        .cta-banner h2 {
            font-size: clamp(30px, 4.8vw, 46px);
            margin-bottom: 14px;
            color: #fff;
            font-weight: 800;
        }
        .cta-banner p {
            font-size: 17.5px;
            opacity: .9;
            max-width: 50ch;
            margin: 0 auto 34px;
            line-height: 1.6;
        }

    </style>
</head>
<body>

    <!-- FLOATING PILL NAVIGATION -->
    @include('components.public-navbar')

    <!-- HERO SECTION -->
    <header class="hero">
        <div class="container">
            <div class="hero-pill">
                <span>🌱</span> {{ __('app.hero_pill') }}
            </div>

            <h1>
                {{ __('app.hero_h1_top') }} <br>
                <span class="gradient">{{ __('app.hero_h1_gradient') }}</span>
            </h1>

            <p class="lead">
                {!! __('app.hero_lead') !!}
            </p>

            <div class="hero-cta">
                @auth
                    <a href="{{ route('user.dashboard') }}" class="btn btn-lg btn-hero-primary">
                        🌿 {{ __('app.hero_cta_dashboard') }}
                    </a>
                    <a href="#pohon" class="btn btn-lg btn-hero-alt">
                        {{ __('app.hero_cta_active_trees') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-lg btn-hero-primary">
                        {{ __('app.hero_cta_start') }}
                    </a>
                    <a href="#cara-kerja" class="btn btn-lg btn-hero-alt">
                        {{ __('app.hero_cta_learn') }}
                    </a>
                @endauth
            </div>

            <!-- TRUST BADGES SECTION -->
            <div class="trust-section">
                <div class="trust-label">
                    {{ __('app.trust_label') }}
                </div>
                <div class="trust-logos">
                    <span class="trust-badge">🌿 {{ __('app.trust_ipcc') }}</span>
                    <span class="trust-badge">🌱 {{ __('app.trust_yayasan') }}</span>
                    <span class="trust-badge">🌾 {{ __('app.trust_garden') }}</span>
                    <span class="trust-badge">🧪 {{ __('app.trust_index') }}</span>
                    <span class="trust-badge">📊 {{ __('app.trust_tracking') }}</span>
                </div>
            </div>

            <!-- LIVE IMPACT STATS BAR -->
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="num">{{ $totalTrees }}</div>
                    <div class="label">{{ __('app.stat_active_trees') }}</div>
                </div>
                <div class="stat-item">
                    <div class="num">{{ $totalCO2Formatted }}</div>
                    <div class="label">{{ __('app.stat_total_co2') }}</div>
                </div>
                <div class="stat-item">
                    <div class="num">{{ __('app.months_duration', ['n' => 12]) }}</div>
                    <div class="label">{{ __('app.stat_program_duration') }}</div>
                </div>
                <div class="stat-item">
                    <div class="num">100%</div>
                    <div class="label">{{ __('app.stat_transparency') }}</div>
                </div>
            </div>
        </div>
    </header>

    <!-- SECTION 1: KRISIS IKLIM & URGENSI ADOPSI POHON -->
    <section id="krisis">
        <div class="container">
            <div class="climate-grid">
                <div>
                    <span class="section-tag">{{ __('app.climate_tag') }}</span>
                    <h2>{{ __('app.climate_h2') }}</h2>
                    <p style="color:var(--muted); font-size:16.5px; margin-top:14px; line-height:1.7;">
                        {!! __('app.climate_p1') !!}
                    </p>
                    <p style="color:var(--muted); font-size:16.5px; line-height:1.7;">
                        {!! __('app.climate_p2') !!}
                    </p>
                </div>

                <div class="climate-fact">
                    <div class="fact-card">
                        <h4>🔥 {{ __('app.fact_warming_h4') }}</h4>
                        <p>{{ __('app.fact_warming_p') }}</p>
                    </div>
                    <div class="fact-card">
                        <h4>🌳 {{ __('app.fact_carbon_h4') }}</h4>
                        <p>{{ __('app.fact_carbon_p') }}</p>
                    </div>
                    <div class="fact-card">
                        <h4>📱 {{ __('app.fact_data_h4') }}</h4>
                        <p>{{ __('app.fact_data_p') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: DUA SPESIES JUARA (MORINGA & INCA NUT) -->
    <section id="spesies" style="background:var(--soft);">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">{{ __('app.species_tag') }}</span>
                <h2>{{ __('app.species_h2') }}</h2>
                <p>{{ __('app.species_lead') }}</p>
            </div>

            <div class="species-grid">
                <!-- CARD MORINGA -->
                <div class="species-card moringa">
                    <div class="species-card-img-wrap">
                        <img src="{{ asset('images/species-moringa.jpg') }}" alt="{{ __('app.moringa_h3') }}" class="species-card-img" onerror="this.src='{{ asset('images/logo-ngempu-flora.jpg') }}'">
                        <span class="species-card-img-badge">🌿 Moringa oleifera</span>
                    </div>

                    <div class="species-card-body">
                        <div>
                            <span class="species-badge badge-moringa">{{ __('app.moringa_badge') }}</span>
                            <h3>{{ __('app.moringa_h3') }}</h3>
                            <span class="scientific">Moringa oleifera</span>

                            <p style="color:var(--muted); font-size:15px; line-height:1.6;">
                                {!! __('app.moringa_desc') !!}
                            </p>

                            <ul class="spec-list">
                                <li><b>{{ __('app.moringa_li1_label') }}</b> {{ __('app.moringa_li1_text') }}</li>
                                <li><b>{{ __('app.moringa_li2_label') }}</b> {{ __('app.moringa_li2_text') }}</li>
                                <li><b>{{ __('app.moringa_li3_label') }}</b> {!! __('app.moringa_li3_text') !!}</li>
                                <li><b>{{ __('app.moringa_li4_label') }}</b> {{ __('app.moringa_li4_text') }}</li>
                            </ul>
                        </div>

                        <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--line);">
                            <small style="color:var(--muted); display:block; font-size:13px;">{{ __('app.moringa_params') }}</small>
                        </div>
                    </div>
                </div>

                <!-- CARD INCA NUT -->
                <div class="species-card inca">
                    <div class="species-card-img-wrap">
                        <img src="{{ asset('images/species-inca.jpg') }}" alt="{{ __('app.inca_h3') }}" class="species-card-img" onerror="this.src='{{ asset('images/logo-ngempu-flora.jpg') }}'">
                        <span class="species-card-img-badge">⭐ Plukenetia volubilis</span>
                    </div>

                    <div class="species-card-body">
                        <div>
                            <span class="species-badge badge-inca">{{ __('app.inca_badge') }}</span>
                            <h3>{{ __('app.inca_h3') }}</h3>
                            <span class="scientific">Plukenetia volubilis (Sacha Inchi)</span>

                            <p style="color:var(--muted); font-size:15px; line-height:1.6;">
                                {{ __('app.inca_desc') }}
                            </p>

                            <ul class="spec-list">
                                <li><b>{{ __('app.inca_li1_label') }}</b> {{ __('app.inca_li1_text') }}</li>
                                <li><b>{{ __('app.inca_li2_label') }}</b> {{ __('app.inca_li2_text') }}</li>
                                <li><b>{{ __('app.inca_li3_label') }}</b> {{ __('app.inca_li3_text') }}</li>
                                <li><b>{{ __('app.inca_li4_label') }}</b> {{ __('app.inca_li4_text') }}</li>
                            </ul>
                        </div>

                        <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--line);">
                            <small style="color:var(--muted); display:block; font-size:13px;">{{ __('app.inca_params') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- IPCC FORMULA BOX -->
            <div id="sains" class="ipcc-box">
                <span style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; opacity:.85;">{{ __('app.ipcc_tag') }}</span>
                <h3>{{ __('app.ipcc_h3') }}</h3>
                <p>
                    {!! __('app.ipcc_p') !!}
                </p>

                <div class="formula-chips">
                    <div class="f-chip">{!! __('app.ipcc_chip1') !!}</div>
                    <div class="f-chip">{!! __('app.ipcc_chip2') !!}</div>
                    <div class="f-chip">{!! __('app.ipcc_chip3') !!}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: CARA KERJA PROGRAM ADOPSI -->
    <section id="cara-kerja">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">{{ __('app.how_tag') }}</span>
                <h2>{{ __('app.how_h2') }}</h2>
                <p>{{ __('app.how_lead') }}</p>
            </div>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-num">1</div>
                    <h4>{{ __('app.step1_h4') }}</h4>
                    <p>{{ __('app.step1_p') }}</p>
                </div>
                <div class="step-card">
                    <div class="step-num">2</div>
                    <h4>{{ __('app.step2_h4') }}</h4>
                    <p>{{ __('app.step2_p') }}</p>
                </div>
                <div class="step-card">
                    <div class="step-num">3</div>
                    <h4>{{ __('app.step3_h4') }}</h4>
                    <p>{{ __('app.step3_p') }}</p>
                </div>
                <div class="step-card">
                    <div class="step-num">4</div>
                    <h4>{{ __('app.step4_h4') }}</h4>
                    <p>{{ __('app.step4_p') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: SHOWCASE POHON ADOPSI SAAT INI -->
    <section id="pohon" style="background:var(--soft);">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">{{ __('app.showcase_tag') }}</span>
                <h2>{{ __('app.showcase_h2') }}</h2>
                <p>{{ __('app.showcase_lead') }}</p>
            </div>

            <div class="showcase-grid">
                @foreach ($sampleTrees as $t)
                    <div class="showcase-card">
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:start;">
                                <span style="font-weight:700; color:var(--forest); font-family:'Bricolage Grotesque',sans-serif; font-size:19px;">
                                    {{ $t->tree_code }}
                                </span>
                                <span class="tree-month-badge">
                                    {{ __('app.month_num', ['n' => $t->current_month ?? $t->current_week]) }}
                                </span>
                            </div>

                            <h4 style="margin:6px 0 2px;">{{ $t->species->name }}</h4>
                            <small style="color:var(--muted); font-style:italic;">{{ $t->species->display_name }}</small>

                            <div class="showcase-meta">
                                <div>👤 {{ __('app.adopter') }}: <b>{{ explode(',', $t->adopter_name)[0] }}</b></div>
                                <div>📍 {{ __('app.plot') }}: <b>{{ $t->plot ?? 'Semaya' }}</b></div>
                                <div>📅 {{ __('app.planted') }}: <b>{{ $t->planted_date->translatedFormat('d M Y') }}</b></div>
                            </div>
                        </div>

                        @auth
                            <a href="{{ route('tracker.show', ['codeAndToken' => $t->full_code_token]) }}" class="btn btn-alt" style="width:100%; font-size:13px; border-radius:12px;">
                                {{ __('app.open_tree_monitoring') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-alt" style="width:100%; font-size:13px; border-radius:12px;">
                                🔒 {{ __('app.login_to_monitor') }}
                            </a>
                        @endauth
                    </div>
                @endforeach
            </div>

            <div style="text-align:center; margin-top:36px;">
                @auth
                    <a href="{{ route('user.dashboard') }}" class="btn btn-lg">
                        {{ __('app.open_all_trees_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-lg">
                        {{ __('app.login_to_view_trees') }}
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- SECTION 4B: PROFIL ADOPTER KOMUNITAS -->
    <section id="adopter-komunitas">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">{{ __('app.public_adopters_preview_tag') }}</span>
                <h2>{{ __('app.public_adopters_preview_h2') }}</h2>
                <p>{{ __('app.public_adopters_preview_lead') }}</p>
            </div>

            @if ($sampleAdopters->isNotEmpty())
                <div class="showcase-grid">
                    @foreach ($sampleAdopters as $profile)
                        <div class="showcase-card">
                            <div>
                                <div style="display:flex; align-items:center; gap:12px; margin-bottom:10px;">
                                    <div style="width:50px; height:50px; border-radius:50%; overflow:hidden; flex-shrink:0; border:2px solid var(--leaf); background:linear-gradient(135deg,#143823,#2E7D47); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:17px;">
                                        @if ($profile->photo_url)
                                            <img src="{{ $profile->photo_url }}" alt="{{ $profile->name }}" style="width:100%; height:100%; object-fit:cover; display:block;">
                                        @else
                                            <span>{{ $profile->initials }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 style="margin:0; font-size:17px;">{{ $profile->name }}</h4>
                                        <small style="color:var(--muted);">📍 {{ $profile->city ?: __('app.profile_city_empty') }}</small>
                                    </div>
                                </div>

                                <p style="font-size:13.5px; color:var(--muted); margin:0 0 12px; line-height:1.5;">
                                    {{ \Illuminate\Support\Str::limit($profile->bio ?: __('app.profile_bio_empty'), 95) }}
                                </p>
                            </div>

                            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid var(--line); font-size:13px;">
                                <span style="font-weight:700; color:var(--forest);">
                                    🌱 {{ __('app.public_adopters_count_trees', ['count' => $profile->trees->count()]) }}
                                </span>
                                <span style="color:var(--muted); font-weight:600;">
                                    {{ $profile->total_co2_formatted }} CO₂
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div style="text-align:center; margin-top:32px;">
                <a href="{{ route('adopters.public') }}" class="btn btn-lg btn-alt">
                    👥 {{ __('app.public_adopters_section_btn', ['count' => $totalAdopters]) }}
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION 5: CTA BANNER -->
    <section>
        <div class="container">
            <div class="cta-banner">
                <h2>{{ __('app.cta_h2') }}</h2>
                <p>
                    {{ __('app.cta_p') }}
                </p>
                <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('login') }}" class="btn btn-lg" style="background:#fff; color:#143823; box-shadow:0 8px 24px rgba(0,0,0,0.15);">
                        {{ __('app.cta_btn') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    @include('components.public-footer')

</body>
</html>
