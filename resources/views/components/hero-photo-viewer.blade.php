<style>
    .hero-media-wrap {
        position: relative;
        width: 100%;
        margin: 18px 0 20px;
        min-height: 240px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hero-photo-card {
        position: relative;
        width: 100%;
        height: 295px;
        border-radius: 18px;
        overflow: hidden;
        border: 1.5px solid rgba(255, 255, 255, 0.24);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.34);
        background: #0B1B12;
        cursor: zoom-in;
    }
    @media (max-width: 560px) {
        .hero-media-wrap {
            margin: 14px 0 16px;
            min-height: 210px;
        }
        .hero-photo-card {
            height: 230px;
            border-radius: 14px;
        }
    }
    .hero-real-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .28s ease;
    }
    .hero-photo-card.is-contain .hero-real-photo {
        object-fit: contain;
        background: #09150E;
    }
    .hero-photo-card:hover .hero-real-photo {
        transform: scale(1.02);
    }
    .hero-photo-card.is-contain:hover .hero-real-photo {
        transform: none;
    }

    /* Subtle dark edge vignette so glass overlays stay crisp on bright photos */
    .hero-photo-card::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(10, 22, 14, 0.32) 0%, transparent 32%),
            linear-gradient(0deg, rgba(10, 22, 14, 0.42) 0%, transparent 38%);
        pointer-events: none;
    }

    .photo-glass {
        background: rgba(16, 30, 20, 0.68);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        z-index: 2;
    }

    /* TOP LEFT BADGE */
    .photo-overlay-tl {
        position: absolute;
        top: 12px;
        left: 12px;
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 9px 14px;
        border-radius: 12px;
        max-width: calc(100% - 70px);
        pointer-events: none;
    }
    .photo-overlay-tl svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        margin-top: 2px;
        opacity: .92;
    }
    .photo-tl-title {
        font-size: 13px;
        font-weight: 700;
        line-height: 1.25;
        color: #FFFFFF;
    }
    .photo-tl-date {
        font-size: 11.5px;
        font-weight: 500;
        color: rgba(236, 245, 239, 0.85);
        margin-top: 2px;
    }

    /* TOP RIGHT EXPAND BUTTON */
    .photo-overlay-tr {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform .15s ease, background-color .15s ease;
    }
    .photo-overlay-tr:hover {
        transform: scale(1.06);
        background: rgba(24, 48, 32, 0.88);
    }
    .photo-overlay-tr svg {
        width: 16px;
        height: 16px;
    }

    /* BOTTOM LEFT ICON CONTROLS */
    .photo-overlay-bl {
        position: absolute;
        bottom: 12px;
        left: 12px;
        display: flex;
        align-items: center;
        gap: 7px;
        z-index: 2;
    }
    .photo-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform .15s ease, background-color .15s ease, border-color .15s ease;
    }
    .photo-icon-btn:hover {
        transform: translateY(-1px);
        background: rgba(28, 56, 38, 0.9);
    }
    .photo-icon-btn.is-active {
        border-color: #A3D866;
        background: rgba(46, 125, 71, 0.85);
    }
    .photo-icon-btn svg {
        width: 16px;
        height: 16px;
    }

    /* BOTTOM RIGHT STATS PILL */
    .photo-overlay-br {
        position: absolute;
        bottom: 12px;
        right: 12px;
        padding: 6px 13px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        color: #F2F9F4;
        max-width: calc(100% - 104px);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        pointer-events: none;
    }

    @media (max-width: 520px) {
        .photo-overlay-tl { padding: 7px 10px; top: 9px; left: 9px; }
        .photo-tl-title { font-size: 11.5px; }
        .photo-tl-date { font-size: 10.5px; }
        .photo-overlay-tr { top: 9px; right: 9px; width: 30px; height: 30px; }
        .photo-overlay-bl { bottom: 9px; left: 9px; gap: 5px; }
        .photo-icon-btn { width: 29px; height: 29px; }
        .photo-overlay-br { bottom: 9px; right: 9px; font-size: 10.5px; padding: 5px 9px; max-width: calc(100% - 90px); }
    }

    .svg-scene-wrap {
        width: 100%;
        max-width: 380px;
        margin: 0 auto;
        position: relative;
        text-align: center;
    }
</style>

<div class="hero-media-wrap">
    <div id="hero-scene-wrap" class="svg-scene-wrap" style="{{ $activeData['photo_url'] ? 'display:none;' : '' }}">
        <svg id="hero-scene" class="scene" viewBox="0 0 360 300" role="img" aria-label="{{ __('app.tree_growth_illustration') }}">
            <ellipse cx="180" cy="278" rx="150" ry="14" fill="#0F2E22" opacity=".45"/>
            <path d="M0 270 Q90 252 180 266 T360 262 V300 H0Z" fill="#2E6A4F"/>
            <g id="tree-svg"></g>
        </svg>
    </div>

    <div id="hero-photo-wrap" class="hero-photo-card" role="button" tabindex="0"
         title="{{ __('app.click_to_zoom') }}" aria-label="{{ __('app.click_to_zoom') }}"
         style="{{ $activeData['photo_url'] ? '' : 'display:none;' }}">
        <img id="hero-tree-photo" class="hero-real-photo" src="{{ $activeData['photo_url'] ?? '' }}" alt="{{ __('app.tree_real_photo_alt') }}">

        <!-- Top Left: Title + Month/Year -->
        <div class="photo-glass photo-overlay-tl">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                <circle cx="12" cy="13" r="3"/>
            </svg>
            <div>
                <div class="photo-tl-title" id="hero-photo-tag">{{ __('app.field_photo_title', ['n' => $activeWeek]) }}</div>
                <div class="photo-tl-date" id="hero-photo-date">{{ $activeData['logged_at_month'] ?? '' }}</div>
            </div>
        </div>

        <!-- Top Right: Expand Lightbox Button -->
        <button type="button" id="btn-photo-expand" class="photo-glass photo-overlay-tr"
                title="{{ __('app.click_to_zoom') }}" aria-label="{{ __('app.click_to_zoom') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 3 21 3 21 9"/>
                <polyline points="9 21 3 21 3 15"/>
                <line x1="21" y1="3" x2="14" y2="10"/>
                <line x1="3" y1="21" x2="10" y2="14"/>
            </svg>
        </button>

        <!-- Bottom Left: Fit/Contain Control -->
        <div class="photo-overlay-bl">
            <button type="button" id="btn-photo-fit" class="photo-glass photo-icon-btn"
                    title="{{ __('app.photo_toggle_fit') }}" aria-label="{{ __('app.photo_toggle_fit') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 3H5a2 2 0 0 0-2 2v3"/>
                    <path d="M21 8V5a2 2 0 0 0-2-2h-3"/>
                    <path d="M3 16v3a2 2 0 0 0 2 2h3"/>
                    <path d="M16 21h3a2 2 0 0 0 2-2v-3"/>
                </svg>
            </button>
        </div>

        <!-- Bottom Right: Height & Health Pill -->
        <div class="photo-glass photo-overlay-br" id="hero-photo-stats">
            {{ $species->label }}: {{ $activeData['measurement_short'] }} &bull; {{ __('app.health_short') }}: {{ $activeData['health_label'] }}
        </div>
    </div>
</div>

<script>
    (function () {
        const photoWrap = document.getElementById('hero-photo-wrap');
        const fitBtn = document.getElementById('btn-photo-fit');

        if (fitBtn && photoWrap) {
            fitBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isContain = photoWrap.classList.toggle('is-contain');
                fitBtn.classList.toggle('is-active', isContain);
            });
        }
    })();
</script>
