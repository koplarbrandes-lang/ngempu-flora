<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ __('app.profile_title', ['name' => $user->name]) }}</title>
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
            --soft: #E3EEE6;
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
                --soft: #1C3227;
                --badbg: #3B1512;
                --bad: #FDA29B;
            }
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; }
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
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -.02em;
        }
        .user-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            font: 600 14px "DM Sans", sans-serif;
            background: var(--moss);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 9px 16px;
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
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) .btn:not(.alt) {
                color: #0F1A14;
            }
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 22px;
            margin-top: 16px;
        }
        .alert-success {
            background: var(--soft);
            color: var(--moss);
            border: 1px solid var(--leaf);
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14.5px;
        }
        .alert-error {
            background: var(--badbg);
            color: var(--bad);
            border: 1px solid var(--bad);
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .two {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 14px;
        }
        @media (max-width: 600px) {
            .two { grid-template-columns: 1fr; }
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 13.5px;
            margin: 14px 0 6px;
            color: var(--ink);
        }
        input, textarea {
            font: inherit;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 12px;
            width: 100%;
        }
        input:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--leaf);
            outline-offset: 1px;
        }
        .hint {
            font-size: 12.5px;
            color: var(--muted);
            margin-top: 4px;
        }
        .photo-editor {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            background: var(--soft);
            padding: 16px;
            border-radius: 16px;
            border: 1px dashed var(--leaf);
        }
        .photo-preview-circle {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 3px solid var(--leaf);
            background: linear-gradient(135deg, #1F4D3A, #4FA36B);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 28px;
            font-weight: 700;
        }
        .photo-preview-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .stats-mini {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }
        .stats-mini-item {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 14px 16px;
        }
        .stats-mini-item b {
            display: block;
            font-family: "Bricolage Grotesque", sans-serif;
            font-size: 22px;
            color: var(--moss);
        }
        .stats-mini-item small {
            color: var(--muted);
            font-size: 13px;
        }
        @media (max-width: 560px) {
            .wrap { padding: 14px 12px 40px; }
            .brand { font-size: 17px; }
            .user-nav { width: 100%; justify-content: space-between; }
            .card { padding: 16px; border-radius: 16px; }
            .stats-mini { grid-template-columns: 1fr; }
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
            <a href="{{ route('user.dashboard') }}" class="btn alt" style="font-size:13px; padding:7px 14px;">
                {{ __('app.profile_back_dash') }}
            </a>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn alt" style="font-size:13px; padding:7px 12px;">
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

    @if (session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stats-mini">
        <div class="stats-mini-item">
            <b>{{ $totalTrees }}</b>
            <small>{{ __('app.summary_trees') }}</small>
        </div>
        <div class="stats-mini-item">
            <b>{{ $totalCO2Formatted }}</b>
            <small>{{ __('app.summary_co2') }}</small>
        </div>
    </div>

    <section class="card" style="margin-top:0;">
        <h1 style="font-family:'Bricolage Grotesque',sans-serif; font-size:24px; margin:0 0 4px; color:var(--moss);">
            {{ __('app.profile_heading') }}
        </h1>
        <p style="margin:0 0 18px; color:var(--muted); font-size:14px;">
            {{ __('app.profile_sub') }}
        </p>

        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="photo-editor">
                <div class="photo-preview-circle" id="avatar-preview-box">
                    @if ($user->photo_url)
                        <img id="avatar-preview-img" src="{{ $user->photo_url }}" alt="{{ $user->name }}">
                    @else
                        <span id="avatar-preview-initials">{{ $user->initials }}</span>
                        <img id="avatar-preview-img" src="" alt="{{ $user->name }}" style="display:none;">
                    @endif
                </div>
                <div style="flex:1; min-width:220px;">
                    <label for="photo" style="margin-top:0; color:var(--moss);">{{ __('app.profile_photo_label') }}</label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/jpg,image/webp"
                           onchange="previewAvatar(this)" style="background:var(--surface); padding:8px;">
                    <div class="hint">{{ __('app.profile_photo_hint') }}</div>

                    @if ($user->photo_url)
                        <label style="display:inline-flex; align-items:center; gap:8px; margin-top:10px; font-weight:500; font-size:13px; cursor:pointer;">
                            <input type="checkbox" name="remove_photo" value="1" style="width:auto;">
                            <span>{{ __('app.profile_photo_remove') }}</span>
                        </label>
                    @endif
                </div>
            </div>

            <div class="two" style="margin-top:6px;">
                <div>
                    <label for="name">{{ __('app.adopter_fullname_label') }}</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                </div>
                <div>
                    <label for="email">{{ __('app.adopter_email_label') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>

            <div class="two">
                <div>
                    <label for="phone">{{ __('app.adopter_phone_label') }}</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="081234567890">
                </div>
                <div>
                    <label for="city">{{ __('app.adopter_city_label') }}</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $user->city) }}" placeholder="Gianyar / Denpasar">
                </div>
            </div>

            <div>
                <label for="bio">{{ __('app.profile_bio_label') }}</label>
                <textarea id="bio" name="bio" rows="3" placeholder="{{ __('app.profile_bio_placeholder') }}">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="two" style="margin-top:6px;">
                <div>
                    <label for="password">{{ __('app.profile_password_new') }}</label>
                    <input id="password" name="password" type="password" placeholder="••••••••">
                </div>
                <div>
                    <label for="password_confirmation">{{ __('app.profile_password_confirm') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="••••••••">
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px; padding-top:16px; border-top:1px solid var(--line);">
                <a href="{{ route('user.dashboard') }}" class="btn alt">{{ __('app.cancel') }}</a>
                <button type="submit" class="btn">✓ {{ __('app.save_changes') }}</button>
            </div>
        </form>
    </section>
</div>

<script>
    function previewAvatar(input) {
        const file = input.files && input.files[0];
        const img = document.getElementById('avatar-preview-img');
        const initials = document.getElementById('avatar-preview-initials');
        if (file && img) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.style.display = 'block';
                if (initials) initials.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
</body>
</html>
