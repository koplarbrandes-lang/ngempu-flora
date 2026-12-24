@extends('layouts.admin')

@section('title', __('app.admin_certs_title'))

@push('styles')
<style>
    .search-row {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .search-row input {
        flex: 1;
        min-width: 200px;
        padding: 9px 14px;
        border-radius: 10px;
        border: 1px solid var(--line);
        font: inherit;
        background: var(--sf);
        color: var(--ink);
    }
    .cert-grid {
        display: grid;
        gap: 14px;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        margin-top: 4px;
    }
    .cert-card {
        background: var(--sf);
        border: 1.5px solid var(--line);
        border-radius: 16px;
        padding: 16px;
        transition: border-color .2s;
    }
    .cert-card:hover { border-color: var(--leaf); }
    .cert-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }
    .cert-tree-code {
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
        color: var(--moss);
        background: var(--soft);
        padding: 3px 8px;
        border-radius: 6px;
    }
    .cert-adopter {
        font-weight: 700;
        font-size: 14.5px;
        color: var(--ink);
        margin-bottom: 2px;
    }
    .cert-species {
        font-size: 12.5px;
        color: var(--mut);
        margin-bottom: 8px;
    }
    .cert-co2 {
        font-size: 13px;
        color: var(--moss);
        font-weight: 600;
        margin-bottom: 10px;
    }
    .barcode-wrap {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 10px 8px;
        margin-bottom: 10px;
        overflow: hidden;
    }
    .cert-num-code {
        font-family: monospace;
        font-size: 10.5px;
        color: var(--mut);
        text-align: center;
        margin-top: 4px;
        letter-spacing: 0.06em;
    }
    .cert-actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .cert-week-badge {
        font-size: 11px;
        background: var(--soft);
        color: var(--moss);
        border-radius: 99px;
        padding: 2px 10px;
        font-weight: 600;
        white-space: nowrap;
    }
</style>
@endpush

@section('content')
<section>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
        <div>
            <h1>📜 {{ __('app.admin_certs_title') }}</h1>
            <p class="fine" style="margin:2px 0 0;">{{ __('app.admin_certs_sub') }}</p>
        </div>
        <a href="{{ route('admin.trees') }}" class="btn alt">{{ __('app.btn_back_trees') }}</a>
    </div>

    {{-- Search --}}
    <div class="search-row">
        <form action="{{ route('admin.certificates') }}" method="GET" style="display:flex; gap:8px; flex:1; flex-wrap:wrap;">
            <input type="text" name="q" placeholder="{{ __('app.search_certs_placeholder') }}" value="{{ $search ?? '' }}" autocomplete="off">
            <button type="submit" class="btn">🔍 {{ __('app.search') }}</button>
            @if($search)
                <a href="{{ route('admin.certificates') }}" class="btn alt">✕ {{ __('app.reset') }}</a>
            @endif
        </form>
        <div class="fine">{{ __('app.total_certs_count', ['count' => $certificates->count()]) }}</div>
    </div>

    @if ($certificates->isEmpty())
        <div class="card" style="text-align:center; padding:32px;">
            <div style="font-size:40px; margin-bottom:10px;">🌱</div>
            <p>{{ __('app.certs_empty') }}{{ $search ? __('app.certs_empty_search') : '' }}.</p>
            <a href="{{ route('admin.trees.create') }}" class="btn" style="margin-top:14px;">{{ __('app.btn_add_tree') }}</a>
        </div>
    @else
        <div class="cert-grid">
            @foreach ($certificates as $cert)
                <div class="cert-card">
                    <div class="cert-card-header">
                        <span class="cert-tree-code">{{ $cert->codesLabel }}</span>
                        <span class="cert-week-badge">{{ $cert->treeCount }} {{ app()->getLocale() === 'en' ? ($cert->treeCount === 1 ? 'Tree' : 'Trees') : 'Pohon' }}</span>
                    </div>
                    <div class="cert-adopter">{{ $cert->adopterName }}</div>
                    <div class="cert-species">🌿 {{ $cert->speciesNamesUpper }} <i>• {{ $cert->speciesScientificText }}</i></div>
                    <div class="cert-co2">📅 {{ __('app.cert_box_planted') }}: {{ $cert->plantedDateShort }}</div>

                    <div class="cert-num-code" style="text-align:left; margin:8px 0 12px; padding:6px 10px; background:var(--soft); border-radius:8px; color:var(--moss); font-weight:600;">
                        {{ $cert->certificateNumber }}
                    </div>

                    {{-- Actions --}}
                    <div class="cert-actions">
                        <a href="{{ route('user.certificate', $cert->tree) }}" target="_blank" class="btn" style="flex:1; justify-content:center;">
                            {{ __('app.btn_print_cert') }}
                        </a>
                        <a href="{{ route('certificate.verify', ['codeAndToken' => $cert->tree->full_code_token]) }}" target="_blank" class="btn alt" style="padding:9px 12px;" title="{{ __('app.cert_verify_link_btn') }}">
                            🔗
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
