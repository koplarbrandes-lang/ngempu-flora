<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('app.verify_page_title', ['number' => $tree->certificate_number]) }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F1F5F2; --sf: #fff; --ink: #14231B; --mut: #5B6B62;
            --line: #D8E2DB; --moss: #1F4D3A; --leaf: #4FA36B; --soft: #E3EEE6;
        }
        * { box-sizing: border-box; margin: 0; }
        body {
            background: var(--bg);
            color: var(--ink);
            font: 400 15.5px/1.5 "DM Sans", system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .wrap { max-width: 560px; width: 100%; }
        .card {
            background: var(--sf);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 32px 28px;
            text-align: center;
        }
        .seal { font-size: 54px; margin-bottom: 12px; }
        h1 {
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 22px;
            color: var(--moss);
            letter-spacing: -.02em;
            margin-bottom: 6px;
        }
        .valid-badge {
            display: inline-block;
            background: #E3EEE6;
            color: var(--moss);
            font-weight: 700;
            font-size: 14px;
            padding: 6px 20px;
            border-radius: 99px;
            border: 2px solid var(--leaf);
            margin: 12px 0 20px;
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14.5px;
            margin-top: 16px;
        }
        .detail-table td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--line);
        }
        .detail-table td:first-child {
            color: var(--mut);
            font-weight: 600;
            width: 42%;
        }
        .detail-table td:last-child {
            font-weight: 600;
            color: var(--ink);
        }
        .cert-code {
            font-family: monospace;
            font-size: 13px;
            background: var(--soft);
            padding: 3px 8px;
            border-radius: 6px;
            color: var(--moss);
        }
        .btn {
            display: inline-block;
            margin-top: 22px;
            background: var(--moss);
            color: #fff;
            font: 600 14px "DM Sans", sans-serif;
            padding: 10px 22px;
            border-radius: 10px;
            text-decoration: none;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: var(--mut);
        }
        @media (max-width: 520px) {
            body { padding: 14px 10px; }
            .card { padding: 22px 14px; border-radius: 16px; }
            .detail-table { font-size: 13.5px; }
            .detail-table td { padding: 8px 6px; word-break: break-word; }
            .btn { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <div style="display:flex; justify-content:flex-end; margin-bottom:8px;">
            @include('components.lang-switcher')
        </div>
        <div style="margin-bottom:12px;">
            <img src="{{ asset('images/logo-ngempu-flora.jpg') }}" alt="Logo Ngempu Flora" style="width:58px; height:58px; border-radius:50%; object-fit:cover; box-shadow:0 2px 8px rgba(0,0,0,0.12);">
        </div>
        <div class="seal">✅</div>
        <h1>{{ __('app.verify_heading') }}</h1>
        <p style="color:var(--mut); font-size:14px;">
            {!! __('app.verify_desc') !!}
        </p>

        <div class="valid-badge">🌱 {{ __('app.verify_badge') }}</div>

        <table class="detail-table">
            <tr>
                <td>{{ __('app.verify_cert_no') }}</td>
                <td><span class="cert-code">{{ $tree->certificate_number }}</span></td>
            </tr>
            <tr>
                <td>{{ __('app.verify_tree_code') }}</td>
                <td>{{ $tree->tree_code }}</td>
            </tr>
            <tr>
                <td>{{ __('app.verify_adopter_name') }}</td>
                <td>{{ $tree->adopter_name }}</td>
            </tr>
            <tr>
                <td>{{ __('app.verify_species') }}</td>
                <td>{{ $species->name }} <span style="color:var(--mut); font-weight:400;"><i>{{ $species->display_name }}</i></span></td>
            </tr>
            <tr>
                <td>{{ __('app.verify_planted_date') }}</td>
                <td>{{ $tree->planted_date->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>{{ __('app.verify_plot') }}</td>
                <td>{{ $tree->plot ?? 'Semaya' }}</td>
            </tr>
            <tr>
                <td>{{ __('app.verify_progress') }}</td>
                <td>{{ __('app.month_n', ['n' => $tree->current_week]) }} / {{ $tree->total_weeks }}</td>
            </tr>
            <tr>
                <td>{{ __('app.verify_co2') }}</td>
                <td>{{ $totalCO2Formatted }}</td>
            </tr>
            @if ($latest)
            <tr>
                <td>{{ __('app.verify_last_measure') }}</td>
                <td>
                    {{ $latest->measurement_cm }} cm
                    @if ($latest->logged_at)
                        <span style="color:var(--mut); font-weight:400;">• {{ $latest->logged_at->translatedFormat('d M Y') }}</span>
                    @endif
                </td>
            </tr>
            @endif
        </table>

        <a href="{{ route('tracker.show', ['codeAndToken' => $tree->full_code_token]) }}" class="btn">
            {{ __('app.verify_monitor_btn') }}
        </a>

        <div class="footer">
            {{ __('app.verify_footer_note') }}<br>
            {{ __('app.verify_timestamp_label') }} {{ now()->translatedFormat('d F Y, H:i') }} WIB
        </div>
    </div>
</div>
</body>
</html>
