@php
    $isLanding = request()->routeIs('landing');
    $baseHref = $isLanding ? '' : route('landing');
@endphp

<style>
    .floating-navbar {
        position: fixed;
        top: 16px;
        left: 0;
        right: 0;
        z-index: 200;
        pointer-events: none;
    }
    .floating-nav-wrap {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .nav-pill-surface {
        pointer-events: auto;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(17, 26, 20, 0.08);
        border-radius: 999px;
        box-shadow: 0 8px 24px rgba(10, 24, 16, 0.14);
        color: #111A14;
    }
    @media (prefers-color-scheme: dark) {
        :root:not([data-theme="light"]) .nav-pill-surface {
            background: rgba(19, 34, 25, 0.94);
            border-color: rgba(255, 255, 255, 0.14);
            color: #EDF5EF;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
        }
    }

    /* LEFT PILL: LOGO + BRAND */
    .nav-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 6px 16px 6px 7px;
        text-decoration: none;
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .nav-status-pill:hover {
        transform: translateY(-1px);
    }
    .nav-brand-logo {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
        flex-shrink: 0;
        border: 1.5px solid rgba(46, 125, 71, 0.35);
    }

    /* CENTER PILL: NAVIGATION LINKS */
    .nav-center-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
    }
    .nav-center-links {
        display: flex;
        align-items: center;
        gap: 2px;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .nav-center-links a {
        color: #1F2D24;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        padding: 6px 11px;
        border-radius: 999px;
        white-space: nowrap;
        transition: background-color .15s, color .15s;
    }
    .nav-center-links a:hover,
    .nav-center-links a.active {
        background: #E8F5EC;
        color: #143823;
    }
    @media (prefers-color-scheme: dark) {
        :root:not([data-theme="light"]) .nav-center-links a {
            color: #DCE9DF;
        }
        :root:not([data-theme="light"]) .nav-center-links a:hover,
        :root:not([data-theme="light"]) .nav-center-links a.active {
            background: #224331;
            color: #A3D866;
        }
    }

    /* RIGHT PILLS: LANG + ACTION + MOBILE TOGGLE */
    .nav-right-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .nav-lang-pill {
        padding: 4px;
        display: inline-flex;
        align-items: center;
    }
    .nav-lang-pill .lang-switcher {
        border: 0 !important;
        background: transparent !important;
        padding: 0 !important;
    }
    .nav-action-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        text-decoration: none;
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
        transition: transform .15s ease, background-color .15s ease;
    }
    .nav-action-pill:hover {
        transform: translateY(-1px);
        background: #F4FAF6;
    }
    @media (prefers-color-scheme: dark) {
        :root:not([data-theme="light"]) .nav-action-pill:hover {
            background: #1C3225;
        }
    }
    .nav-btn-icon {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        display: block;
    }
    .nav-mobile-toggle {
        display: none;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        cursor: pointer;
        font-size: 17px;
        line-height: 1;
        flex-shrink: 0;
    }

    /* USER ACCOUNT ICON + DROPDOWN */
    .nav-user-dropdown {
        position: relative;
        pointer-events: auto;
        flex-shrink: 0;
    }
    .nav-user-trigger {
        width: 40px;
        height: 40px;
        padding: 0;
        border-radius: 999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform .15s ease, background-color .15s ease;
    }
    .nav-user-trigger:hover {
        transform: translateY(-1px);
        background: #F4FAF6;
    }
    .nav-user-trigger-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
    }
    .nav-user-trigger-icon {
        width: 19px;
        height: 19px;
        color: #143823;
        display: block;
    }
    .nav-user-menu {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        min-width: 215px;
        padding: 8px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(17, 26, 20, 0.1);
        box-shadow: 0 18px 40px rgba(10, 24, 16, 0.22);
        display: none;
        flex-direction: column;
        gap: 2px;
        z-index: 260;
    }
    .nav-user-menu.is-open {
        display: flex;
    }
    .nav-user-header {
        padding: 8px 10px 9px;
        border-bottom: 1px solid rgba(17, 26, 20, 0.08);
        margin-bottom: 4px;
    }
    .nav-user-name {
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 13px;
        font-weight: 700;
        color: #14231B;
        line-height: 1.25;
        word-break: break-word;
    }
    .nav-user-email {
        font-size: 11.5px;
        color: #5A6D61;
        margin-top: 2px;
        word-break: break-all;
    }
    .nav-user-item {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 11px;
        border-radius: 11px;
        border: 0;
        background: transparent;
        color: #1F2D24;
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        text-align: left;
        transition: background-color .15s ease, color .15s ease;
    }
    .nav-user-item:hover {
        background: #E8F5EC;
        color: #143823;
    }
    .nav-user-item svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    .nav-user-divider {
        height: 1px;
        background: rgba(17, 26, 20, 0.08);
        margin: 4px 2px;
    }
    .nav-user-logout {
        color: #B42318;
    }
    .nav-user-logout:hover {
        background: #FEE4E2;
        color: #912018;
    }
    @media (prefers-color-scheme: dark) {
        :root:not([data-theme="light"]) .nav-user-trigger:hover {
            background: #1C3225;
        }
        :root:not([data-theme="light"]) .nav-user-trigger-icon {
            color: #A3D866;
        }
        :root:not([data-theme="light"]) .nav-user-menu {
            background: rgba(19, 34, 25, 0.98);
            border-color: rgba(255, 255, 255, 0.14);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
        }
        :root:not([data-theme="light"]) .nav-user-header,
        :root:not([data-theme="light"]) .nav-user-divider {
            border-color: rgba(255, 255, 255, 0.1);
            background-color: rgba(255, 255, 255, 0.08);
        }
        :root:not([data-theme="light"]) .nav-user-header {
            background-color: transparent;
        }
        :root:not([data-theme="light"]) .nav-user-name {
            color: #EDF5EF;
        }
        :root:not([data-theme="light"]) .nav-user-email {
            color: #91A698;
        }
        :root:not([data-theme="light"]) .nav-user-item {
            color: #DCE9DF;
        }
        :root:not([data-theme="light"]) .nav-user-item:hover {
            background: #224331;
            color: #A3D866;
        }
        :root:not([data-theme="light"]) .nav-user-logout {
            color: #FDA29B;
        }
        :root:not([data-theme="light"]) .nav-user-logout:hover {
            background: rgba(180, 35, 24, 0.25);
            color: #FECACA;
        }
    }

    /* FLOATING MOBILE DRAWER */
    .floating-mobile-drawer {
        pointer-events: auto;
        display: none;
        flex-direction: column;
        gap: 4px;
        margin: 10px 16px 0;
        padding: 12px;
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(17, 26, 20, 0.1);
        box-shadow: 0 18px 40px rgba(10, 24, 16, 0.22);
    }
    .floating-mobile-drawer.is-open {
        display: flex;
    }
    .floating-mobile-drawer a {
        color: #14231B;
        text-decoration: none;
        font-weight: 600;
        font-size: 14.5px;
        padding: 10px 14px;
        border-radius: 12px;
    }
    .floating-mobile-drawer a:hover,
    .floating-mobile-drawer a.active {
        background: #E8F5EC;
        color: #143823;
    }
    @media (prefers-color-scheme: dark) {
        :root:not([data-theme="light"]) .floating-mobile-drawer {
            background: rgba(19, 34, 25, 0.98);
            border-color: rgba(255, 255, 255, 0.14);
        }
        :root:not([data-theme="light"]) .floating-mobile-drawer a {
            color: #EDF5EF;
        }
        :root:not([data-theme="light"]) .floating-mobile-drawer a:hover,
        :root:not([data-theme="light"]) .floating-mobile-drawer a.active {
            background: #224331;
            color: #A3D866;
        }
    }

    @media (max-width: 1060px) {
        .nav-center-pill { display: none; }
        .nav-mobile-toggle { display: inline-flex; }
    }
    @media (max-width: 520px) {
        .floating-navbar { top: 10px; }
        .floating-nav-wrap { padding: 0 12px; gap: 6px; }
        .nav-status-pill { font-size: 12.5px; gap: 6px; padding: 5px 10px 5px 6px; }
        .nav-brand-logo { width: 24px; height: 24px; }
        .nav-right-group { gap: 5px; }
        .nav-lang-pill { padding: 3px; }
        .nav-lang-pill a { padding: 3px 7px !important; font-size: 11px !important; }
        .nav-action-pill { padding: 7px 11px; font-size: 12px; gap: 5px; }
        .nav-action-pill .cta-desktop-only { display: none; }
        .nav-user-trigger { width: 34px; height: 34px; }
        .nav-user-trigger-avatar { width: 26px; height: 26px; }
        .nav-user-trigger-icon { width: 17px; height: 17px; }
        .nav-mobile-toggle { width: 34px; height: 34px; font-size: 15px; }
    }
</style>

<nav class="floating-navbar" aria-label="Main navigation">
    <div class="floating-nav-wrap">
        <!-- LEFT PILL: LOGO + BRAND -->
        <a href="{{ route('landing') }}" class="nav-pill-surface nav-status-pill" title="{{ __('app.brand_home_title') }}">
            <img src="{{ asset('images/logo-ngempu-flora.jpg') }}" alt="Logo Ngempu Flora" class="nav-brand-logo">
            <span>Ngempu Flora</span>
        </a>

        <!-- CENTER FLOATING PILL -->
        <div class="nav-pill-surface nav-center-pill">
            <ul class="nav-center-links">
                <li><a href="{{ $baseHref }}#krisis">{{ __('app.nav_climate') }}</a></li>
                <li><a href="{{ $baseHref }}#spesies">{{ __('app.nav_species') }}</a></li>
                <li><a href="{{ $baseHref }}#sains">{{ __('app.nav_science') }}</a></li>
                <li><a href="{{ $baseHref }}#cara-kerja">{{ __('app.nav_how') }}</a></li>
                <li><a href="{{ $baseHref }}#pohon">{{ __('app.nav_trees') }}</a></li>
                <li><a href="{{ route('adopters.public') }}" class="{{ request()->routeIs('adopters.public') ? 'active' : '' }}">{{ __('app.nav_adopters') }}</a></li>
            </ul>
        </div>

        <!-- RIGHT FLOATING PILLS -->
        <div class="nav-right-group">
            <div class="nav-pill-surface nav-lang-pill">
                @include('components.lang-switcher')
            </div>

            @auth
                @php($navUser = Auth::user())
                <div class="nav-user-dropdown" id="nav-user-dropdown">
                    <button type="button"
                            class="nav-pill-surface nav-user-trigger"
                            id="nav-user-trigger"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-label="{{ $navUser->name }}"
                            title="{{ $navUser->name }}">
                        @if ($navUser->photo_url)
                            <img src="{{ $navUser->photo_url }}" alt="{{ $navUser->name }}" class="nav-user-trigger-avatar">
                        @else
                            <svg class="nav-user-trigger-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        @endif
                    </button>

                    <div class="nav-user-menu" id="nav-user-menu" role="menu" aria-labelledby="nav-user-trigger">
                        <div class="nav-user-header">
                            <div class="nav-user-name">{{ $navUser->name }}</div>
                            <div class="nav-user-email">{{ $navUser->email }}</div>
                        </div>

                        <a href="{{ $navUser->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}" class="nav-user-item" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="9" rx="1"/>
                                <rect x="14" y="3" width="7" height="5" rx="1"/>
                                <rect x="14" y="12" width="7" height="9" rx="1"/>
                                <rect x="3" y="16" width="7" height="5" rx="1"/>
                            </svg>
                            <span>{{ __('app.nav_menu_dashboard') }}</span>
                        </a>

                        <a href="{{ route('user.profile') }}" class="nav-user-item" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span>{{ __('app.nav_menu_profile') }}</span>
                        </a>

                        <div class="nav-user-divider"></div>

                        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="nav-user-item nav-user-logout" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                <span>{{ __('app.nav_menu_logout') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="nav-pill-surface nav-action-pill">
                    <svg class="nav-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    <span class="cta-desktop-only">{{ __('app.sign_in_prefix') }}</span>
                    <span>{{ __('app.sign_in_short') }}</span>
                </a>
            @endauth

            <button type="button" class="nav-pill-surface nav-mobile-toggle" id="public-nav-toggle" aria-label="Menu" aria-expanded="false">☰</button>
        </div>
    </div>

    <div class="floating-mobile-drawer" id="public-mobile-drawer">
        <a href="{{ $baseHref }}#krisis">{{ __('app.nav_climate') }}</a>
        <a href="{{ $baseHref }}#spesies">{{ __('app.nav_species') }}</a>
        <a href="{{ $baseHref }}#sains">{{ __('app.nav_science') }}</a>
        <a href="{{ $baseHref }}#cara-kerja">{{ __('app.nav_how') }}</a>
        <a href="{{ $baseHref }}#pohon">{{ __('app.nav_trees') }}</a>
        <a href="{{ route('adopters.public') }}" class="{{ request()->routeIs('adopters.public') ? 'active' : '' }}">{{ __('app.nav_adopters') }}</a>
    </div>
</nav>

<script>
    (function () {
        const toggle = document.getElementById('public-nav-toggle');
        const drawer = document.getElementById('public-mobile-drawer');
        if (toggle && drawer) {
            toggle.addEventListener('click', function () {
                const open = drawer.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggle.textContent = open ? '✕' : '☰';
            });
            drawer.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    drawer.classList.remove('is-open');
                    toggle.setAttribute('aria-expanded', 'false');
                    toggle.textContent = '☰';
                });
            });
        }

        const userDropdown = document.getElementById('nav-user-dropdown');
        const userTrigger = document.getElementById('nav-user-trigger');
        const userMenu = document.getElementById('nav-user-menu');
        if (userDropdown && userTrigger && userMenu) {
            const closeUserMenu = function () {
                userMenu.classList.remove('is-open');
                userTrigger.setAttribute('aria-expanded', 'false');
            };

            userTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = userMenu.classList.toggle('is-open');
                userTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (e) {
                if (!userDropdown.contains(e.target)) {
                    closeUserMenu();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeUserMenu();
                }
            });
        }
    })();
</script>
