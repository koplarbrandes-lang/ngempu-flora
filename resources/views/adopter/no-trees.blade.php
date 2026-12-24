@extends('layouts.admin')

@section('title', __('app.no_trees_title'))

@section('content')
@include('components.adopter-profile-banner', ['user' => $user])

<div style="max-width: 600px; margin: 24px auto 40px; text-align: center; background: var(--sf); border: 1px solid var(--line); border-radius: 20px; padding: 40px 24px;">
    <div style="font-size: 54px; margin-bottom: 16px;">🌱</div>
    <h2 style="font-family:'Bricolage Grotesque',sans-serif; color:var(--moss); font-size:24px; margin-bottom:8px;">
        {{ __('app.no_trees_heading') }}
    </h2>
    <p style="color:var(--mut); font-size:15px; margin-bottom:24px; line-height:1.6;">
        {!! __('app.no_trees_desc', ['name' => e($user->name)]) !!}
    </p>

    <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
        <a href="{{ route('landing') }}" class="btn alt">
            {{ __('app.back_to_landing') }}
        </a>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn" style="background:var(--badbg); color:var(--bad); border:1px solid var(--bad);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>{{ __('app.logout') }}</span>
            </button>
        </form>
    </div>
</div>
@endsection
