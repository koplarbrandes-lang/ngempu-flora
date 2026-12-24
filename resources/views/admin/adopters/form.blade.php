@extends('layouts.admin')

@section('title', $isEdit ? __('app.adopter_form_edit', ['name' => $adopter->name]) : __('app.adopter_form_create'))

@push('styles')
<style>
    .two {
        display: grid;
        gap: 0 14px;
        grid-template-columns: 1fr 1fr;
    }
    @media(max-width: 600px) {
        .two { grid-template-columns: 1fr; }
    }
    .hint {
        font-size: 12.5px;
        color: var(--mut);
        margin-top: 3px;
    }
</style>
@endpush

@section('content')
<section>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <div>
            <h1>{{ $isEdit ? __('app.adopter_form_edit_heading', ['name' => $adopter->name]) : __('app.adopter_form_create') }}</h1>
            <p class="fine" style="margin:2px 0 0;">
                {{ $isEdit ? __('app.adopter_form_edit_sub') : __('app.adopter_form_create_sub') }}
            </p>
        </div>
        <a href="{{ $redirectTo === 'trees_create' ? route('admin.trees.create') : route('admin.adopters.index') }}" class="btn alt">
            ← {{ __('app.back') }}
        </a>
    </div>

    @if ($errors->any())
        <div class="alert" style="background:var(--badbg); color:var(--bad); border:1px solid var(--bad);">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="max-width:650px; margin-top:8px;">
        <form action="{{ $isEdit ? route('admin.adopters.update', $adopter) : route('admin.adopters.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            @if ($redirectTo)
                <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
            @endif

            <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap; background:var(--soft); padding:14px; border-radius:14px; border:1px dashed var(--leaf); margin-bottom:14px;">
                <div style="width:64px; height:64px; border-radius:50%; overflow:hidden; flex-shrink:0; border:2px solid var(--leaf); background:linear-gradient(135deg,#1F4D3A,#4FA36B); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:20px;">
                    @if ($isEdit && $adopter->photo_url)
                        <img src="{{ $adopter->photo_url }}" alt="{{ $adopter->name }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        <span>{{ $isEdit ? $adopter->initials : '👤' }}</span>
                    @endif
                </div>
                <div style="flex:1; min-width:200px;">
                    <label for="photo" style="margin-top:0; color:var(--moss);">{{ __('app.profile_photo_label') }}</label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/jpg,image/webp" style="background:var(--sf); padding:7px;">
                    <div class="hint">{{ __('app.profile_photo_hint') }}</div>
                </div>
            </div>

            <label for="name">{{ __('app.adopter_fullname_label') }}</label>
            <input id="name" name="name" type="text" value="{{ old('name', $adopter->name) }}" placeholder="BUDI SANTOSO" required autofocus>
            <div class="hint">{{ __('app.adopter_fullname_hint') }}</div>

            <div class="two" style="margin-top:6px;">
                <div>
                    <label for="email">{{ __('app.adopter_email_label') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $adopter->email) }}" placeholder="adopter@email.com" required>
                    <div class="hint">{{ __('app.adopter_email_hint') }}</div>
                </div>

                <div>
                    <label for="phone">{{ __('app.adopter_phone_label') }}</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $adopter->phone) }}" placeholder="081234567890">
                </div>
            </div>

            <div class="two" style="margin-top:6px;">
                <div>
                    <label for="city">{{ __('app.adopter_city_label') }}</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $adopter->city) }}" placeholder="Surabaya / Denpasar">
                </div>

                <div>
                    <label for="password">{{ __('app.adopter_password_label') }} {{ $isEdit ? __('app.adopter_password_optional') : '' }}</label>
                    <input id="password" name="password" type="text" value="{{ old('password', $isEdit ? '' : 'user123') }}" placeholder="{{ $isEdit ? '••••••••' : 'Min 6 chars' }}" {{ $isEdit ? '' : 'required' }}>
                    <div class="hint">{{ $isEdit ? __('app.adopter_password_edit_hint') : __('app.adopter_password_default_hint') }}</div>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px; padding-top:16px; border-top:1px solid var(--line);">
                <a href="{{ $redirectTo === 'trees_create' ? route('admin.trees.create') : route('admin.adopters.index') }}" class="btn alt">{{ __('app.cancel') }}</a>
                <button type="submit" class="btn">
                    {{ $isEdit ? '✓ ' . __('app.save_changes') : ($redirectTo === 'trees_create' ? __('app.btn_save_select_tree') : __('app.btn_save_new_adopter')) }}
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
