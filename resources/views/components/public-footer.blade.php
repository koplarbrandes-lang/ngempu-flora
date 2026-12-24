@php
    $isLanding = request()->routeIs('landing');
    $baseHref = $isLanding ? '' : route('landing');
    $dashboardHref = auth()->check()
        ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard'))
        : route('login');
@endphp

<style>
    .nf-footer {
        position: relative;
        overflow: hidden;
        background: linear-gradient(155deg, #09170E 0%, #0F2317 55%, #0A1810 100%);
        border-top: 1.5px solid rgba(110, 196, 139, 0.38);
        padding: 64px 0 32px;
        color: #9FB5A7;
        font-size: 14px;
        font-family: "Plus Jakarta Sans", system-ui, sans-serif;
    }
    .nf-footer-glow {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background:
            radial-gradient(circle at 12% 18%, rgba(62, 155, 91, 0.14), transparent 42%),
            radial-gradient(circle at 86% 82%, rgba(110, 196, 139, 0.08), transparent 46%);
    }
    .nf-footer-waves {
        position: absolute;
        left: -40px;
        bottom: -24px;
        width: 420px;
        height: 220px;
        pointer-events: none;
        opacity: 0.07;
        color: #6EC48B;
    }
    .nf-footer-inner {
        position: relative;
        z-index: 1;
    }
    .nf-footer-grid {
        display: grid;
        grid-template-columns: 1.85fr 1fr 1fr;
        gap: 44px;
        margin-bottom: 44px;
        align-items: start;
    }
    .nf-footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 13px;
        text-decoration: none;
        margin-bottom: 16px;
    }
    .nf-footer-brand-logo {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(163, 216, 102, 0.5);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
        background: #FFFFFF;
        flex-shrink: 0;
    }
    .nf-footer-brand-name {
        font-family: "Bricolage Grotesque", system-ui, sans-serif;
        font-size: 25px;
        font-weight: 800;
        color: #FFFFFF;
        letter-spacing: -0.02em;
        line-height: 1.1;
    }
    .nf-footer-desc {
        color: #C3D4C8;
        max-width: 40ch;
        font-size: 14px;
        margin: 0 0 16px;
        line-height: 1.65;
    }
    .nf-footer-desc b,
    .nf-footer-desc strong {
        color: #FFFFFF;
        font-weight: 700;
    }
    .nf-footer-location {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12.5px;
        color: #93AA9B;
        margin-bottom: 22px;
    }
    .nf-footer-location svg {
        width: 15px;
        height: 15px;
        color: #6EC48B;
        flex-shrink: 0;
    }
    .nf-footer-socials {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .nf-social-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #B9CCC0;
        text-decoration: none;
        transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
    }
    .nf-social-btn:hover {
        background: rgba(110, 196, 139, 0.2);
        border-color: rgba(110, 196, 139, 0.55);
        color: #FFFFFF;
        transform: translateY(-2px);
    }
    .nf-social-btn svg {
        width: 17px;
        height: 17px;
    }
    .nf-footer-col h5 {
        margin: 0 0 18px;
        font-family: "Bricolage Grotesque", system-ui, sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #6EC48B;
        letter-spacing: -0.01em;
    }
    .nf-footer-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 12px;
    }
    .nf-footer-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #D2E0D6;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: color 0.15s ease, transform 0.15s ease;
    }
    .nf-footer-link svg {
        width: 15px;
        height: 15px;
        color: #54B575;
        flex-shrink: 0;
        transition: color 0.15s ease;
    }
    .nf-footer-link:hover {
        color: #FFFFFF;
        transform: translateX(2px);
    }
    .nf-footer-link:hover svg {
        color: #A3D866;
    }
    .nf-footer-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 18px;
        padding: 10px 18px;
        border-radius: 10px;
        background: rgba(110, 196, 139, 0.12);
        border: 1px solid rgba(110, 196, 139, 0.34);
        color: #FFFFFF;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        transition: background 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
    }
    .nf-footer-cta:hover {
        background: #2E7D47;
        border-color: #6EC48B;
        transform: translateY(-1px);
    }
    .nf-footer-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        font-size: 13px;
        color: #829A8B;
    }

    @media (max-width: 900px) {
        .nf-footer-grid {
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }
        .nf-footer-col-brand {
            grid-column: 1 / -1;
        }
    }
    @media (max-width: 600px) {
        .nf-footer {
            padding: 46px 0 28px;
        }
        .nf-footer-grid {
            grid-template-columns: 1fr;
            gap: 28px;
            margin-bottom: 32px;
        }
        .nf-footer-bottom {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<footer class="nf-footer">
    <div class="nf-footer-glow" aria-hidden="true"></div>
    <svg class="nf-footer-waves" viewBox="0 0 420 220" fill="none" aria-hidden="true">
        <path d="M-20 190 C 60 120, 140 210, 230 140 C 310 80, 360 130, 440 70" stroke="currentColor" stroke-width="1.5"/>
        <path d="M-20 210 C 70 140, 150 230, 240 160 C 320 100, 370 150, 440 95" stroke="currentColor" stroke-width="1.2"/>
        <path d="M-20 170 C 50 100, 130 190, 220 120 C 300 60, 350 110, 440 45" stroke="currentColor" stroke-width="1"/>
    </svg>

    <div class="container nf-footer-inner">
        <div class="nf-footer-grid">
            {{-- Column 1: Brand, Description, Location & Socials (IG, FB, YT) --}}
            <div class="nf-footer-col nf-footer-col-brand">
                <a href="{{ url('/') }}" class="nf-footer-brand" title="{{ __('app.brand_home_title') }}">
                    <img src="{{ asset('images/logo-ngempu-flora.jpg') }}" alt="Logo Ngempu Flora" class="nf-footer-brand-logo">
                    <span class="nf-footer-brand-name">Ngempu Flora</span>
                </a>

                <p class="nf-footer-desc">
                    {!! __('app.footer_desc') !!}
                </p>

                <div class="nf-footer-location">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span>{{ __('app.footer_location') }}</span>
                </div>

                <div class="nf-footer-socials" aria-label="Social Media">
                    {{-- Instagram --}}
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="nf-social-btn" aria-label="Instagram" title="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                    {{-- Facebook --}}
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="nf-social-btn" aria-label="Facebook" title="Facebook">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                        </svg>
                    </a>
                    {{-- YouTube --}}
                    <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" class="nf-social-btn" aria-label="YouTube" title="YouTube">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/>
                            <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Column 2: Quick Links --}}
            <div class="nf-footer-col">
                <h5>{{ __('app.footer_nav_title') }}</h5>
                <ul class="nf-footer-list">
                    <li>
                        <a href="{{ $baseHref }}#krisis" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 0 0 8 20C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
                            <span>{{ __('app.nav_climate') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ $baseHref }}#spesies" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg>
                            <span>{{ __('app.nav_species') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ $baseHref }}#sains" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 0 0 8 20C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
                            <span>{{ __('app.footer_nav_carbon') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ $baseHref }}#cara-kerja" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 0 0 8 20C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
                            <span>{{ __('app.nav_how') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('adopters.public') }}" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 0 0 8 20C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
                            <span>{{ __('app.nav_adopters') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tracker.index') }}" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 0 0 8 20C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
                            <span>{{ __('app.footer_nav_qr') }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 3: Portal Access --}}
            <div class="nf-footer-col">
                <h5>{{ __('app.footer_portal_title') }}</h5>
                <ul class="nf-footer-list">
                    <li>
                        <a href="{{ route('login') }}" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                            <span>{{ __('app.footer_portal_adopter') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                            <span>{{ __('app.footer_portal_staff') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="nf-footer-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>
                            <span>{{ __('app.footer_portal_admin') }}</span>
                        </a>
                    </li>
                </ul>

                <a href="{{ $dashboardHref }}" class="nf-footer-cta">
                    <span>{{ __('app.footer_portal_cta') }}</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <div class="nf-footer-bottom">
            <div>&copy; {{ date('Y') }} {{ __('app.footer_copyright') }}</div>
            <div>{{ __('app.footer_method') }}</div>
        </div>
    </div>
</footer>
