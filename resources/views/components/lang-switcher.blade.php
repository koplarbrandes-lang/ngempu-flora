@php
    $currentLocale = app()->getLocale();
    $variant = $variant ?? 'light';
@endphp
<div class="lang-switcher lang-switcher--{{ $variant }}" role="group" aria-label="{{ __('app.language') }}"
     style="display:inline-flex; align-items:center; gap:2px; padding:3px; border-radius:999px; background:{{ $variant === 'dark' ? 'rgba(255,255,255,0.14)' : 'var(--soft, #F0F5F1)' }}; border:1px solid {{ $variant === 'dark' ? 'rgba(255,255,255,0.22)' : 'var(--line, #D8E2DB)' }};">
    <a href="{{ route('lang.switch', ['locale' => 'id']) }}"
       title="Bahasa Indonesia"
       style="text-decoration:none; font-size:12px; font-weight:700; padding:4px 10px; border-radius:999px; transition:all .15s; line-height:1.2; display:inline-flex; align-items:center; gap:4px;
              {{ $currentLocale === 'id'
                  ? 'background:' . ($variant === 'dark' ? '#FFFFFF' : 'var(--moss, #143823)') . '; color:' . ($variant === 'dark' ? '#143823' : '#FFFFFF') . '; box-shadow:0 2px 6px rgba(0,0,0,0.12);'
                  : 'color:' . ($variant === 'dark' ? '#E2F4E6' : 'var(--mut, var(--muted, #5B6B62))') . ';' }}">
        <span>🇮🇩</span><span>ID</span>
    </a>
    <a href="{{ route('lang.switch', ['locale' => 'en']) }}"
       title="English"
       style="text-decoration:none; font-size:12px; font-weight:700; padding:4px 10px; border-radius:999px; transition:all .15s; line-height:1.2; display:inline-flex; align-items:center; gap:4px;
              {{ $currentLocale === 'en'
                  ? 'background:' . ($variant === 'dark' ? '#FFFFFF' : 'var(--moss, #143823)') . '; color:' . ($variant === 'dark' ? '#143823' : '#FFFFFF') . '; box-shadow:0 2px 6px rgba(0,0,0,0.12);'
                  : 'color:' . ($variant === 'dark' ? '#E2F4E6' : 'var(--mut, var(--muted, #5B6B62))') . ';' }}">
        <span>🇬🇧</span><span>EN</span>
    </a>
</div>
