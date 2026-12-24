{{-- Adopter Profile Banner (Photo + Personal Info + Link to Profile Panel) --}}
<style>
    .adopter-profile-banner {
        background: var(--surface, var(--sf, #FFFFFF));
        border: 1px solid var(--line, #D8E2DB);
        border-radius: 20px;
        padding: 18px 20px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        box-shadow: 0 6px 20px rgba(20, 56, 35, 0.05);
    }
    .adopter-profile-left {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
        min-width: 240px;
    }
    .adopter-avatar-wrap {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        flex-shrink: 0;
        overflow: hidden;
        border: 2.5px solid var(--leaf, #4FA36B);
        background: linear-gradient(135deg, #1F4D3A, #4FA36B);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: "Bricolage Grotesque", sans-serif;
        font-size: 24px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(20, 56, 35, 0.22);
    }
    .adopter-avatar-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .adopter-profile-info {
        min-width: 0;
        flex: 1;
    }
    .adopter-profile-top {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .adopter-profile-name {
        font-family: "Bricolage Grotesque", sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: var(--ink, #14231B);
        margin: 0;
        line-height: 1.2;
    }
    .adopter-profile-badge {
        font-size: 11.5px;
        font-weight: 600;
        background: var(--soft, #E3EEE6);
        color: var(--moss, #1F4D3A);
        padding: 3px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .adopter-profile-bio {
        margin: 4px 0 8px;
        font-size: 13.5px;
        color: var(--muted, var(--mut, #5B6B62));
        line-height: 1.45;
    }
    .adopter-profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 14px;
        font-size: 12.5px;
        color: var(--muted, var(--mut, #5B6B62));
    }
    .adopter-profile-meta span {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        word-break: break-word;
    }
    .adopter-profile-actions {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }
    @media (max-width: 560px) {
        .adopter-profile-banner { padding: 15px; border-radius: 16px; gap: 12px; }
        .adopter-profile-left { align-items: flex-start; gap: 12px; }
        .adopter-avatar-wrap { width: 56px; height: 56px; font-size: 20px; }
        .adopter-profile-name { font-size: 18px; }
        .adopter-profile-actions { width: 100%; }
        .adopter-profile-actions .btn { width: 100%; justify-content: center; }
    }
</style>

<section class="adopter-profile-banner" aria-label="{{ __('app.profile_heading') }}">
    <div class="adopter-profile-left">
        <div class="adopter-avatar-wrap">
            @if ($user->photo_url)
                <img src="{{ $user->photo_url }}" alt="{{ $user->name }}">
            @else
                <span>{{ $user->initials }}</span>
            @endif
        </div>

        <div class="adopter-profile-info">
            <div class="adopter-profile-top">
                <h2 class="adopter-profile-name">{{ $user->name }}</h2>
                <span class="adopter-profile-badge">{{ __('app.profile_badge') }}</span>
            </div>

            <p class="adopter-profile-bio">
                {{ $user->bio ?: __('app.profile_bio_empty') }}
            </p>

            <div class="adopter-profile-meta">
                <span>✉️ {{ $user->email }}</span>
                <span>📍 {{ $user->city ?: __('app.profile_city_empty') }}</span>
                <span>📱 {{ $user->phone ?: __('app.profile_phone_empty') }}</span>
                @if ($user->created_at)
                    <span>📅 {{ __('app.profile_joined', ['date' => $user->created_at->translatedFormat('M Y')]) }}</span>
                @endif
            </div>
        </div>
    </div>

    <div class="adopter-profile-actions">
        <a href="{{ route('user.profile') }}" class="btn alt" style="font-size:13px; padding:8px 14px; border:1px solid var(--line, #D8E2DB);">
            {{ __('app.profile_edit_btn') }}
        </a>
    </div>
</section>
