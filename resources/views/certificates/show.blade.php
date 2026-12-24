<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('app.cert_page_title', ['code' => $codesLabel]) }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;900&family=EB+Garamond:ital,wght@0,400;0,500;0,700;1,400;1,600&family=DM+Sans:wght@400;500;600;700&display=swap');

        :root {
            --moss:  #1F4D3A;
            --gold:  #8B6914;
            --goldb: #C9A227;
            --cream: #FAF5E8;
            --boxbg: #F3EEDB;
            --line:  #D4BC7A;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #2a2a2a;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 30px 16px 60px;
            font-family: "DM Sans", sans-serif;
        }

        .toolbar {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .toolbar a, .toolbar button {
            font: 600 14px "DM Sans", sans-serif;
            padding: 8px 18px;
            border-radius: 8px;
            cursor: pointer;
            border: 0;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .toolbar .btn-print { background: #1F4D3A; color: #fff; }
        .toolbar .btn-download { background: #C9A227; color: #163022; font-weight: 700; }
        .toolbar .btn-download:disabled { opacity: 0.7; cursor: wait; }
        .toolbar .btn-back  { background: #444; color: #fff; }

        /* CERTIFICATE PAPER (Exact A4 Landscape: 297mm x 210mm) */
        .cert {
            width: 297mm;
            max-width: 100%;
            height: 210mm;
            min-height: 210mm;
            background: var(--cream);
            position: relative;
            padding: 13mm 20mm 11mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 8px 40px rgba(0,0,0,0.5);
            overflow: hidden;
        }

        /* OUTER ORNATE DOUBLE BORDER */
        .cert::before {
            content: '';
            position: absolute;
            inset: 7.5mm;
            border: 2.5px solid var(--goldb);
            border-radius: 3px;
            pointer-events: none;
            z-index: 1;
        }
        .cert::after {
            content: '';
            position: absolute;
            inset: 10mm;
            border: 1px solid var(--goldb);
            border-radius: 2px;
            pointer-events: none;
            z-index: 1;
        }

        /* CORNER FILIGREE ORNAMENTS */
        .corner {
            position: absolute;
            width: 23mm;
            height: 23mm;
            color: var(--goldb);
            z-index: 2;
            pointer-events: none;
            background: var(--cream);
        }
        .corner svg {
            width: 100%;
            height: 100%;
            display: block;
        }
        .corner.tl { top: 6.8mm; left: 6.8mm; }
        .corner.tr { top: 6.8mm; right: 6.8mm; transform: scaleX(-1); }
        .corner.bl { bottom: 6.8mm; left: 6.8mm; transform: scaleY(-1); }
        .corner.br { bottom: 6.8mm; right: 6.8mm; transform: scale(-1); }

        /* WATERMARK */
        .watermark {
            position: absolute;
            top: 52%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-family: "Cinzel", serif;
            font-size: 46pt;
            font-weight: 900;
            color: rgba(31,77,58,0.045);
            white-space: nowrap;
            pointer-events: none;
            letter-spacing: 0.1em;
            z-index: 0;
        }

        .cert > :not(.corner):not(.watermark) { position: relative; z-index: 3; }

        /* HEADER */
        .cert-header {
            text-align: center;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .cert-logo-wrap {
            margin-bottom: 1.5mm;
        }
        .cert-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 2px 8px rgba(0,0,0,0.14);
            border: 1.5px solid var(--goldb);
        }
        .org-name {
            font-family: "Cinzel", serif;
            font-size: 11.5pt;
            font-weight: 700;
            letter-spacing: 0.22em;
            color: var(--moss);
            text-transform: uppercase;
            line-height: 1.2;
        }
        .org-sub {
            font-size: 8.2pt;
            color: var(--gold);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-top: 1mm;
            font-weight: 500;
        }
        .cert-title {
            font-family: "Cinzel", serif;
            font-size: 22pt;
            font-weight: 900;
            color: var(--moss);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin: 1.5mm 0 0.5mm;
            line-height: 1.1;
        }
        .cert-subtitle {
            font-family: "EB Garamond", serif;
            font-style: italic;
            font-size: 11pt;
            color: var(--gold);
        }
        .cert-number-badge {
            display: inline-block;
            margin-top: 1.8mm;
            padding: 0.9mm 5mm;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: rgba(201, 162, 39, 0.12);
            font-family: "DM Sans", sans-serif;
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: var(--moss);
        }

        /* DIVIDER WITH ADOPTION COUNT PILL */
        .adoption-divider {
            width: 92%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2.8mm auto 1mm;
        }
        .adoption-divider::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            height: 1.2px;
            background: linear-gradient(to right, transparent, var(--goldb) 10%, var(--goldb) 90%, transparent);
            z-index: 0;
        }
        .adoption-pill {
            position: relative;
            z-index: 1;
            background: var(--moss);
            color: #FFFFFF;
            font-family: "DM Sans", sans-serif;
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 1.5mm 6.5mm;
            border-radius: 999px;
            border: 1.5px solid var(--cream);
            box-shadow: 0 0 0 1px var(--goldb), 0 2px 6px rgba(31,77,58,0.18);
        }

        /* BODY */
        .cert-body {
            text-align: center;
            font-family: "EB Garamond", serif;
            color: #2a1e00;
            line-height: 1.48;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 1.5mm 0;
        }
        .cert-body .granted-to {
            font-family: "DM Sans", sans-serif;
            font-size: 8.8pt;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--gold);
            font-weight: 600;
            margin-bottom: 1mm;
        }
        .adopter-name {
            font-family: "Cinzel", serif;
            font-size: 22pt;
            font-weight: 700;
            color: var(--moss);
            letter-spacing: 0.05em;
            line-height: 1.15;
            margin-bottom: 2.5mm;
        }
        .cert-body p {
            font-size: 11.2pt;
            color: #2d2204;
            max-width: 82%;
            margin: 0 auto 1.4mm;
        }

        /* DETAILS GRID (4 ICON-TOPPED BOXES) */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 4mm;
            margin: 1mm 0 2.5mm;
            width: 84%;
        }
        .detail-box {
            background: var(--boxbg);
            border: 1px solid var(--line);
            border-radius: 7px;
            padding: 2.6mm 3mm;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .detail-box .di {
            color: var(--moss);
            margin-bottom: 1.2mm;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .detail-box .di svg {
            width: 19px;
            height: 19px;
            display: block;
        }
        .detail-box .dl {
            font-family: "DM Sans", sans-serif;
            font-size: 7.2pt;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--gold);
            font-weight: 700;
        }
        .detail-box .dv {
            font-family: "Cinzel", serif;
            font-size: 9.5pt;
            font-weight: 700;
            color: var(--moss);
            margin-top: 0.8mm;
            line-height: 1.2;
        }
        .detail-box .ds {
            font-family: "EB Garamond", serif;
            font-style: italic;
            font-size: 8.5pt;
            color: #5C4B21;
            margin-top: 0.3mm;
            line-height: 1.1;
        }

        /* FOOTER SIGNATURE */
        .cert-footer {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin-top: 1mm;
            text-align: center;
        }
        .issue-date {
            font-family: "EB Garamond", serif;
            font-size: 10.5pt;
            color: #524014;
            margin-bottom: 1mm;
        }
        .signature {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .sig-graphic {
            height: 15mm;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: -1.5mm;
        }
        .sig-graphic img {
            height: 15mm;
            width: auto;
            max-width: 56mm;
            object-fit: contain;
            display: block;
        }
        .sig-line {
            width: 66mm;
            height: 1px;
            background: var(--moss);
            margin-bottom: 1.5mm;
        }
        .sig-name {
            font-family: "Cinzel", serif;
            font-size: 9.5pt;
            color: var(--moss);
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .sig-title {
            font-size: 7.8pt;
            color: var(--gold);
            margin-top: 0.4mm;
            letter-spacing: 0.04em;
            font-weight: 600;
        }

        /* ============ RESPONSIVE SCREEN PREVIEW ============ */
        @media screen and (max-width: 900px) {
            body { padding: 16px 10px 40px; }
            .cert {
                width: 100%;
                height: auto;
                min-height: auto;
                padding: 28px 16px 24px;
            }
            .cert::before { inset: 8px; border-width: 2px; }
            .cert::after { inset: 12px; }
            .corner { display: none; }
            .cert-title { font-size: 15.5pt; }
            .adopter-name { font-size: 16.5pt; }
            .cert-body p { max-width: 100%; font-size: 10.5pt; }
            .detail-grid { width: 100%; grid-template-columns: repeat(2, 1fr); gap: 8px; }
            .watermark { font-size: 26pt; }
            .adoption-divider { width: 100%; }
        }

        /* ============ PRINT STYLES ============ */
        @media print {
            @page { size: A4 landscape; margin: 0; }
            html, body {
                width: 297mm;
                height: 210mm;
                margin: 0;
                padding: 0;
                background: none;
                overflow: hidden;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .toolbar { display: none !important; }
            .cert {
                width: 297mm;
                height: 210mm;
                min-height: 210mm;
                max-width: none;
                box-shadow: none;
                padding: 13mm 20mm 11mm;
                page-break-after: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

{{-- TOOLBAR (hidden when printing) --}}
<div class="toolbar">
    @include('components.lang-switcher', ['variant' => 'dark'])
    <a href="{{ url()->previous() }}" class="btn-back">{{ __('app.btn_back_to_list') }}</a>
    <button type="button" id="btn-download-cert" class="btn-download">⬇️ {{ __('app.cert_download_btn') }}</button>
    <button type="button" onclick="window.print()" class="btn-print">🖨️ {{ __('app.cert_print_btn') }}</button>
    <a href="{{ $verificationUrl }}" target="_blank" class="btn-back" style="background:#1F4D3A;">
        🔗 {{ __('app.cert_verify_link_btn') }}
    </a>
</div>

@php
    $unitTreeEn = $treeCount === 1 ? 'TREE' : 'TREES';
    $adoptionPillText = __('app.cert_adoption_pill', ['count' => $treeCount, 'unit_en' => $unitTreeEn]);
    $countBoxValue = app()->getLocale() === 'en'
        ? "{$treeCount} {$unitTreeEn}"
        : "{$treeCount} POHON";
    $issueLocationLine = __('app.cert_issue_location') . ', ' . $plantedDateFull;
    $cornerSvg = '<svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M6 92 L6 16 Q6 6 16 6 L92 6"/>
        <path d="M14 92 L14 22 Q14 14 22 14 L92 14" stroke-width="1.3"/>
        <path d="M14 48 C28 48, 34 38, 28 28 C23 21, 16 26, 20 33 C23 38, 31 36, 36 28 C41 20, 48 14, 58 14"/>
        <path d="M48 14 C48 28, 38 34, 28 28 C21 23, 26 16, 33 20 C38 23, 36 31, 28 36 C20 41, 14 48, 14 58"/>
        <path d="M22 22 C30 22, 34 26, 34 34" stroke-width="1.5"/>
        <circle cx="19" cy="19" r="2.2" fill="currentColor" stroke="none"/>
        <circle cx="64" cy="10" r="1.8" fill="currentColor" stroke="none"/>
        <circle cx="10" cy="64" r="1.8" fill="currentColor" stroke="none"/>
    </svg>';
@endphp

{{-- CERTIFICATE PAPER --}}
<div class="cert" id="certificate-paper" role="main" aria-label="{{ __('app.cert_page_title', ['code' => $codesLabel]) }}">

    {{-- Ornate Corner Filigree --}}
    <div class="corner tl">{!! $cornerSvg !!}</div>
    <div class="corner tr">{!! $cornerSvg !!}</div>
    <div class="corner bl">{!! $cornerSvg !!}</div>
    <div class="corner br">{!! $cornerSvg !!}</div>

    {{-- Watermark --}}
    <div class="watermark">YAYASAN KEDAI MASYARAKAT</div>

    {{-- Header --}}
    <div class="cert-header">
        <div class="cert-logo-wrap">
            <img src="{{ asset('images/logo-ngempu-flora.jpg') }}" alt="Logo Ngempu Flora" class="cert-logo" crossorigin="anonymous">
        </div>
        <div class="org-name">Ngempu Flora</div>
        <div class="org-sub">{{ __('app.cert_org_sub') }}</div>
        <div class="cert-title">{{ __('app.cert_heading_id') }}</div>
        <div class="cert-subtitle">{{ __('app.cert_heading_en') }}</div>
        <div class="cert-number-badge">{{ __('app.cert_number_prefix') }} {{ $certificateNumber }}</div>

        <div class="adoption-divider">
            <span class="adoption-pill">{{ $adoptionPillText }}</span>
        </div>
    </div>

    {{-- Body --}}
    <div class="cert-body">
        <div class="granted-to">{{ __('app.cert_granted_to') }}</div>
        <div class="adopter-name">{{ strtoupper($adopterName) }}</div>

        <p>{{ __('app.cert_body_1') }}</p>
        <p>
            @if ($treeCount > 1)
                {!! __('app.cert_body_2_multi', [
                    'count' => $treeCount,
                    'species_html' => $speciesBodyHtml,
                    'code_kind' => $isSeries ? __('app.cert_code_kind_series') : __('app.cert_code_kind_list'),
                    'codes' => e($codesLabel),
                    'months' => $monitoringMonths,
                ]) !!}
            @else
                {!! __('app.cert_body_2_single', [
                    'species_html' => $speciesBodyHtml,
                    'codes' => e($codesLabel),
                    'months' => $monitoringMonths,
                ]) !!}
            @endif
        </p>
    </div>

    {{-- 4 Icon-Topped Detail Cards --}}
    <div class="detail-grid">
        <div class="detail-box">
            <span class="di" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2c-2.2 2.4-3.4 4.8-3.4 7.2 0 1.4.6 2.6 1.6 3.5-2.1-.6-4.2.2-5.4 1.9 1.9 1.4 4.4 1.6 6.4.4V20h-2v2h5.6v-2h-2v-5c2 1.2 4.5 1 6.4-.4-1.2-1.7-3.3-2.5-5.4-1.9 1-.9 1.6-2.1 1.6-3.5C15.4 6.8 14.2 4.4 12 2z"/>
                </svg>
            </span>
            <div class="dl">{{ __('app.cert_box_count') }}</div>
            <div class="dv">{{ $countBoxValue }}</div>
        </div>

        <div class="detail-box">
            <span class="di" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58s1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41s-.23-1.06-.59-1.42zM6.5 8C5.67 8 5 7.33 5 6.5S5.67 5 6.5 5 8 5.67 8 6.5 7.33 8 6.5 8z"/>
                </svg>
            </span>
            <div class="dl">{{ __('app.cert_box_code') }}</div>
            <div class="dv">{{ $codesLabel }}</div>
        </div>

        <div class="detail-box">
            <span class="di" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 21V9"/>
                    <path d="M12 13C8.5 13 6 10.8 6 8c3 0 5.5 1.5 6 5z" fill="currentColor"/>
                    <path d="M12 10C15.5 10 18 7.8 18 5c-3 0-5.5 1.5-6 5z" fill="currentColor"/>
                    <path d="M8 21h8"/>
                </svg>
            </span>
            <div class="dl">{{ __('app.cert_box_species') }}</div>
            <div class="dv">{{ $speciesNamesUpper }}</div>
            <div class="ds">({{ $speciesScientificText }})</div>
        </div>

        <div class="detail-box">
            <span class="di" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/>
                    <rect x="7" y="12" width="2.5" height="2.5" rx="0.5"/>
                    <rect x="10.75" y="12" width="2.5" height="2.5" rx="0.5"/>
                    <rect x="14.5" y="12" width="2.5" height="2.5" rx="0.5"/>
                    <rect x="7" y="16" width="2.5" height="2.5" rx="0.5"/>
                </svg>
            </span>
            <div class="dl">{{ __('app.cert_box_planted') }}</div>
            <div class="dv">{{ $plantedDateShort }}</div>
        </div>
    </div>

    {{-- Footer Signature (Single Director Signature + Location Date + Signature Stroke) --}}
    <div class="cert-footer">
        <div class="issue-date">{{ $issueLocationLine }}</div>
        <div class="signature">
            <div class="sig-graphic" aria-hidden="true">
                <img src="{{ asset('images/ttd-direktur.png') }}" alt="Tanda Tangan Leonardo F. Sahuburua" crossorigin="anonymous">
            </div>
            <div class="sig-line"></div>
            <div class="sig-name">{{ __('app.cert_sig_director_name') }}</div>
            <div class="sig-title">{{ __('app.cert_sig_director_title') }}</div>
        </div>
    </div>

</div>

@php
    $body2PlainText = strip_tags(
        $treeCount > 1
            ? __('app.cert_body_2_multi', [
                'count' => $treeCount,
                'species_html' => $speciesNamesUpper . ' (' . $speciesScientificText . ')',
                'code_kind' => $isSeries ? __('app.cert_code_kind_series') : __('app.cert_code_kind_list'),
                'codes' => $codesLabel,
                'months' => $monitoringMonths,
            ])
            : __('app.cert_body_2_single', [
                'species_html' => $speciesNamesUpper . ' (' . $speciesScientificText . ')',
                'codes' => $codesLabel,
                'months' => $monitoringMonths,
            ])
    );
@endphp

<script>
(function () {
    const downloadBtn = document.getElementById('btn-download-cert');
    const certEl = document.getElementById('certificate-paper');
    if (!downloadBtn || !certEl) return;

    const certData = {
        filename: 'Sertifikat-{{ preg_replace("/[^A-Za-z0-9_-]/", "-", $codesLabel) }}.pdf',
        orgName: 'Ngempu Flora',
        orgSub: {{ Js::from(__('app.cert_org_sub')) }},
        headingId: {{ Js::from(__('app.cert_heading_id')) }},
        headingEn: {{ Js::from(__('app.cert_heading_en')) }},
        certNumber: {{ Js::from(__('app.cert_number_prefix') . ' ' . $certificateNumber) }},
        adoptionPill: {{ Js::from($adoptionPillText) }},
        grantedTo: {{ Js::from(__('app.cert_granted_to')) }},
        adopterName: {{ Js::from(strtoupper($adopterName)) }},
        body1: {{ Js::from(__('app.cert_body_1')) }},
        body2Plain: {{ Js::from($body2PlainText) }},
        boxes: [
            { label: {{ Js::from(__('app.cert_box_count')) }}, value: {{ Js::from($countBoxValue) }}, sub: '' },
            { label: {{ Js::from(__('app.cert_box_code')) }}, value: {{ Js::from($codesLabel) }}, sub: '' },
            { label: {{ Js::from(__('app.cert_box_species')) }}, value: {{ Js::from($speciesNamesUpper) }}, sub: {{ Js::from('(' . $speciesScientificText . ')') }} },
            { label: {{ Js::from(__('app.cert_box_planted')) }}, value: {{ Js::from($plantedDateShort) }}, sub: '' }
        ],
        issueLocationLine: {{ Js::from($issueLocationLine) }},
        sigName: {{ Js::from(strtoupper(__('app.cert_sig_director_name'))) }},
        sigTitle: {{ Js::from(__('app.cert_sig_director_title')) }},
        logoUrl: {{ Js::from(asset('images/logo-ngempu-flora.jpg')) }},
        sigUrl: {{ Js::from(asset('images/ttd-direktur.png')) }},
        btnDefault: '⬇️ ' + {{ Js::from(__('app.cert_download_btn')) }},
        btnLoading: '⏳ ' + {{ Js::from(__('app.cert_downloading')) }}
    };

    function triggerPdfDownload(blob) {
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = certData.filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        setTimeout(() => URL.revokeObjectURL(url), 1500);
    }

    /**
     * Build a valid A4 Landscape (297mm x 210mm = 841.89pt x 595.28pt) PDF binary directly from a canvas.
     * Works reliably online and offline with zero extra library dependencies.
     */
    function canvasToA4LandscapePdfBlob(canvas) {
        const dataUrl = canvas.toDataURL('image/jpeg', 0.96);
        const b64 = dataUrl.split(',')[1];
        const bin = atob(b64);
        const imgBytes = new Uint8Array(bin.length);
        for (let i = 0; i < bin.length; i++) {
            imgBytes[i] = bin.charCodeAt(i);
        }

        const enc = new TextEncoder();
        const parts = [];
        const offsets = [0];
        let byteLen = 0;

        function pushStr(str) {
            const bytes = enc.encode(str);
            parts.push(bytes);
            byteLen += bytes.length;
        }
        function pushBytes(bytes) {
            parts.push(bytes);
            byteLen += bytes.length;
        }

        pushStr('%PDF-1.4\n');
        pushBytes(new Uint8Array([0x25, 0xE2, 0xE3, 0xCF, 0xD3, 0x0A]));

        offsets[1] = byteLen;
        pushStr('1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n');

        offsets[2] = byteLen;
        pushStr('2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n');

        offsets[3] = byteLen;
        pushStr('3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 841.89 595.28] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>\nendobj\n');

        offsets[4] = byteLen;
        pushStr(
            '4 0 obj\n<< /Type /XObject /Subtype /Image /Width ' + canvas.width +
            ' /Height ' + canvas.height +
            ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + imgBytes.length +
            ' >>\nstream\n'
        );
        pushBytes(imgBytes);
        pushStr('\nendstream\nendobj\n');

        const streamContent = 'q\n841.89 0 0 595.28 0 0 cm\n/Im0 Do\nQ\n';
        offsets[5] = byteLen;
        pushStr('5 0 obj\n<< /Length ' + streamContent.length + ' >>\nstream\n' + streamContent + 'endstream\nendobj\n');

        const xrefStart = byteLen;
        pushStr('xref\n0 6\n');
        pushStr('0000000000 65535 f \n');
        for (let i = 1; i <= 5; i++) {
            pushStr(String(offsets[i]).padStart(10, '0') + ' 00000 n \n');
        }
        pushStr('trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n' + xrefStart + '\n%%EOF\n');

        return new Blob(parts, { type: 'application/pdf' });
    }

    function loadHtml2Canvas() {
        return new Promise((resolve, reject) => {
            if (window.html2canvas) return resolve(window.html2canvas);
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';
            script.onload = () => window.html2canvas ? resolve(window.html2canvas) : reject(new Error('html2canvas missing'));
            script.onerror = () => reject(new Error('Failed to load html2canvas'));
            document.head.appendChild(script);
        });
    }

    function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
        const words = text.split(' ');
        let line = '';
        let curY = y;
        for (let i = 0; i < words.length; i++) {
            const testLine = line + words[i] + ' ';
            if (ctx.measureText(testLine).width > maxWidth && i > 0) {
                ctx.fillText(line.trim(), x, curY);
                line = words[i] + ' ';
                curY += lineHeight;
            } else {
                line = testLine;
            }
        }
        if (line.trim()) ctx.fillText(line.trim(), x, curY);
        return curY + lineHeight;
    }

    function renderCanvasFallback() {
        return new Promise((resolve) => {
            const W = 1754, H = 1240; // A4 landscape @ 150 DPI
            const canvas = document.createElement('canvas');
            canvas.width = W;
            canvas.height = H;
            const ctx = canvas.getContext('2d');

            ctx.fillStyle = '#FAF5E8';
            ctx.fillRect(0, 0, W, H);

            ctx.strokeStyle = '#C9A227';
            ctx.lineWidth = 5;
            ctx.strokeRect(42, 42, W - 84, H - 84);
            ctx.lineWidth = 2;
            ctx.strokeRect(58, 58, W - 116, H - 116);

            // Watermark
            ctx.save();
            ctx.translate(W / 2, H / 2);
            ctx.rotate(-Math.PI / 6);
            ctx.fillStyle = 'rgba(31, 77, 58, 0.045)';
            ctx.font = 'bold 76px Georgia, serif';
            ctx.textAlign = 'center';
            ctx.fillText('YAYASAN KEDAI MASYARAKAT', 0, 0);
            ctx.restore();

            const drawContent = (logoImg, sigImg) => {
                if (logoImg) {
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(W / 2, 118, 40, 0, Math.PI * 2);
                    ctx.closePath();
                    ctx.clip();
                    ctx.drawImage(logoImg, W / 2 - 40, 78, 80, 80);
                    ctx.restore();
                }

                ctx.textAlign = 'center';
                ctx.fillStyle = '#1F4D3A';
                ctx.font = 'bold 20px Georgia, serif';
                ctx.fillText(certData.orgName.toUpperCase(), W / 2, 188);

                ctx.fillStyle = '#8B6914';
                ctx.font = '600 14px sans-serif';
                ctx.fillText(certData.orgSub.toUpperCase(), W / 2, 214);

                ctx.fillStyle = '#1F4D3A';
                ctx.font = 'bold 48px Georgia, serif';
                ctx.fillText(certData.headingId.toUpperCase(), W / 2, 272);

                ctx.fillStyle = '#8B6914';
                ctx.font = 'italic 23px Georgia, serif';
                ctx.fillText(certData.headingEn, W / 2, 306);

                ctx.fillStyle = '#1F4D3A';
                ctx.font = 'bold 16px sans-serif';
                ctx.fillText(certData.certNumber, W / 2, 344);

                // Divider line + Green Adoption Pill
                ctx.strokeStyle = '#C9A227';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.moveTo(130, 396);
                ctx.lineTo(W - 130, 396);
                ctx.stroke();

                const pillW = 460, pillH = 44, pillX = (W - pillW) / 2, pillY = 374;
                ctx.fillStyle = '#1F4D3A';
                ctx.beginPath();
                ctx.roundRect(pillX, pillY, pillW, pillH, 22);
                ctx.fill();
                ctx.strokeStyle = '#FAF5E8';
                ctx.lineWidth = 3;
                ctx.stroke();

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 15px sans-serif';
                ctx.fillText(certData.adoptionPill, W / 2, 402);

                ctx.fillStyle = '#8B6914';
                ctx.font = '600 18px sans-serif';
                ctx.fillText(certData.grantedTo.toUpperCase(), W / 2, 474);

                ctx.fillStyle = '#1F4D3A';
                ctx.font = 'bold 48px Georgia, serif';
                ctx.fillText(certData.adopterName, W / 2, 538);

                ctx.fillStyle = '#2d2204';
                ctx.font = '23px Georgia, serif';
                let nextY = wrapText(ctx, certData.body1, W / 2, 610, W - 360, 34);
                wrapText(ctx, certData.body2Plain, W / 2, nextY + 10, W - 360, 34);

                const boxW = 320, boxH = 128, gap = 28;
                const startX = (W - (boxW * 4 + gap * 3)) / 2;
                const boxY = 768;
                certData.boxes.forEach((b, idx) => {
                    const bx = startX + idx * (boxW + gap);
                    ctx.fillStyle = '#F3EEDB';
                    ctx.beginPath();
                    ctx.roundRect(bx, boxY, boxW, boxH, 10);
                    ctx.fill();
                    ctx.strokeStyle = '#D4BC7A';
                    ctx.lineWidth = 2;
                    ctx.stroke();

                    ctx.fillStyle = '#8B6914';
                    ctx.font = 'bold 14px sans-serif';
                    ctx.fillText(b.label.toUpperCase(), bx + boxW / 2, boxY + 56);

                    ctx.fillStyle = '#1F4D3A';
                    ctx.font = 'bold 20px Georgia, serif';
                    ctx.fillText(String(b.value), bx + boxW / 2, boxY + 90);

                    if (b.sub) {
                        ctx.fillStyle = '#5C4B21';
                        ctx.font = 'italic 16px Georgia, serif';
                        ctx.fillText(b.sub, bx + boxW / 2, boxY + 114);
                    }
                });

                ctx.fillStyle = '#524014';
                ctx.font = '20px Georgia, serif';
                ctx.fillText(certData.issueLocationLine, W / 2, 968);

                if (sigImg) {
                    const maxH = 88;
                    const sigW = (sigImg.width / sigImg.height) * maxH;
                    ctx.drawImage(sigImg, W / 2 - sigW / 2, 982, sigW, maxH);
                } else {
                    ctx.strokeStyle = '#1F4D3A';
                    ctx.lineWidth = 3;
                    ctx.beginPath();
                    ctx.moveTo(W / 2 - 70, 1055);
                    ctx.bezierCurveTo(W / 2 - 50, 995, W / 2 - 30, 1015, W / 2 - 42, 1058);
                    ctx.bezierCurveTo(W / 2 - 15, 1025, W / 2 + 12, 1045, W / 2 + 72, 1032);
                    ctx.stroke();
                }

                ctx.strokeStyle = '#1F4D3A';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.moveTo(W / 2 - 180, 1068);
                ctx.lineTo(W / 2 + 180, 1068);
                ctx.stroke();

                ctx.fillStyle = '#1F4D3A';
                ctx.font = 'bold 21px Georgia, serif';
                ctx.fillText(certData.sigName, W / 2, 1102);
                ctx.fillStyle = '#8B6914';
                ctx.font = '600 16px sans-serif';
                ctx.fillText(certData.sigTitle, W / 2, 1132);

                resolve(canvas);
            };

            function loadImageOptional(url) {
                return new Promise((res) => {
                    const img = new Image();
                    img.crossOrigin = 'anonymous';
                    img.onload = () => res(img);
                    img.onerror = () => res(null);
                    img.src = url;
                });
            }

            Promise.all([
                loadImageOptional(certData.logoUrl),
                loadImageOptional(certData.sigUrl)
            ]).then(([logo, sig]) => drawContent(logo, sig));
        });
    }

    downloadBtn.addEventListener('click', async function () {
        downloadBtn.disabled = true;
        downloadBtn.textContent = certData.btnLoading;
        try {
            const h2c = await loadHtml2Canvas();
            const prevWidth = certEl.style.width;
            const prevHeight = certEl.style.height;
            const prevMinHeight = certEl.style.minHeight;
            const prevMaxWidth = certEl.style.maxWidth;
            certEl.style.width = '297mm';
            certEl.style.maxWidth = 'none';
            certEl.style.height = '210mm';
            certEl.style.minHeight = '210mm';

            const canvas = await h2c(certEl, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#FAF5E8',
                logging: false
            });

            certEl.style.width = prevWidth;
            certEl.style.maxWidth = prevMaxWidth;
            certEl.style.height = prevHeight;
            certEl.style.minHeight = prevMinHeight;

            triggerPdfDownload(canvasToA4LandscapePdfBlob(canvas));
        } catch (err) {
            const fallbackCanvas = await renderCanvasFallback();
            triggerPdfDownload(canvasToA4LandscapePdfBlob(fallbackCanvas));
        } finally {
            downloadBtn.disabled = false;
            downloadBtn.textContent = certData.btnDefault;
        }
    });
})();
</script>
</body>
</html>
