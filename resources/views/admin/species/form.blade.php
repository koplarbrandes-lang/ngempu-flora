@extends('layouts.admin')

@section('title', $isEdit ? __('app.species_form_edit', ['name' => $species->name]) : __('app.species_form_create'))

@push('styles')
<style>
    .two {
        display: grid;
        gap: 0 14px;
        grid-template-columns: 1fr 1fr;
    }
    .three {
        display: grid;
        gap: 0 14px;
        grid-template-columns: repeat(3, 1fr);
    }
    @media(max-width: 640px) {
        .two, .three { grid-template-columns: 1fr; }
    }
    .hint {
        font-size: 12.5px;
        color: var(--mut);
        margin-top: 3px;
    }
    .section-divider {
        margin: 20px 0 14px;
        padding-top: 16px;
        border-top: 1px dashed var(--line);
    }
    .check-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 14px;
        background: var(--soft);
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid var(--line);
        cursor: pointer;
    }
    .check-row input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin: 0;
        accent-color: var(--moss);
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<section>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <div>
            <h1>{{ $isEdit ? __('app.species_form_edit', ['name' => $species->name]) : __('app.species_form_create') }}</h1>
            <p class="fine" style="margin:2px 0 0;">
                {{ $isEdit ? __('app.species_form_edit_sub') : __('app.species_form_create_sub') }}
            </p>
        </div>
        <a href="{{ $redirectTo === 'trees_create' ? route('admin.trees.create') : route('admin.species.index') }}" class="btn alt">
            {{ __('app.btn_back_to_list') }}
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

    <div class="card" style="max-width:760px; margin-top:8px;">
        <form action="{{ $isEdit ? route('admin.species.update', $species) : route('admin.species.store') }}" method="POST">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            @if ($redirectTo)
                <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
            @endif

            <h2 style="font-size:17px; margin-bottom:8px; color:var(--moss);">{{ __('app.species_sec1_title') }}</h2>

            <div class="two">
                <div>
                    <label for="name">{{ __('app.species_name_label') }}</label>
                    <input id="name" name="name" type="text"
                        value="{{ old('name', $species->name) }}"
                        placeholder="{{ __('app.species_name_placeholder') }}" required autofocus>
                    <div class="hint">{{ __('app.species_name_hint') }}</div>
                </div>

                <div>
                    <label for="display_name">{{ __('app.species_display_label') }}</label>
                    <input id="display_name" name="display_name" type="text"
                        value="{{ old('display_name', $species->display_name) }}"
                        placeholder="{{ __('app.species_display_placeholder') }}" required>
                    <div class="hint">{{ __('app.species_display_hint') }}</div>
                </div>
            </div>

            <div class="two" style="margin-top:6px;">
                <div>
                    <label for="label">{{ __('app.species_metric_label') }}</label>
                    <input id="label" name="label" type="text"
                        value="{{ old('label', $isEdit ? $species->getRawOriginal('label') : $species->getRawOriginal('label')) }}"
                        placeholder="{{ __('app.species_metric_placeholder') }}" required>
                    <div class="hint">{{ __('app.species_metric_hint') }}</div>
                </div>

                <div>
                    <label for="key">{{ __('app.species_key_label') }}</label>
                    <input id="key" name="key" type="text"
                        value="{{ old('key', $species->key) }}"
                        placeholder="trembesi">
                    <div class="hint">{{ __('app.species_key_hint') }}</div>
                </div>
            </div>

            <label class="check-row" for="has_pruning">
                <input id="has_pruning" name="has_pruning" type="checkbox" value="1"
                    @checked(old('has_pruning', $species->has_pruning))>
                <span style="font-weight:600; font-size:14px;">{{ __('app.species_pruning_label') }}</span>
            </label>

            <div class="section-divider"></div>
            <h2 style="font-size:17px; margin-bottom:4px; color:var(--moss);">{{ __('app.species_sec2_title') }}</h2>
            <p class="fine" style="margin:0 0 10px;">{{ __('app.species_sec2_sub') }}</p>

            <div class="three">
                <div>
                    <label for="start">{{ __('app.species_start_label') }}</label>
                    <input id="start" name="start" type="number" step="0.01" min="0"
                        value="{{ old('start', $species->start) }}" required>
                </div>
                <div>
                    <label for="gain">{{ __('app.species_gain_label') }}</label>
                    <input id="gain" name="gain" type="number" step="0.01" min="0"
                        value="{{ old('gain', $species->gain) }}" required>
                </div>
                <div>
                    <label for="tau">{{ __('app.species_tau_label') }}</label>
                    <input id="tau" name="tau" type="number" step="0.01" min="0.1"
                        value="{{ old('tau', $species->tau) }}" required>
                </div>
            </div>

            <div class="three" style="margin-top:6px;">
                <div>
                    <label for="param_a">{{ __('app.species_param_a_label') }}</label>
                    <input id="param_a" name="param_a" type="number" step="0.000001" min="0"
                        value="{{ old('param_a', $species->param_a) }}" required>
                </div>
                <div>
                    <label for="param_b">{{ __('app.species_param_b_label') }}</label>
                    <input id="param_b" name="param_b" type="number" step="0.01" min="0"
                        value="{{ old('param_b', $species->param_b) }}" required>
                </div>
                <div>
                    <label for="root_share">{{ __('app.species_root_share_label') }}</label>
                    <input id="root_share" name="root_share" type="number" step="0.01" min="0" max="5"
                        value="{{ old('root_share', $species->root_share) }}" required>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px; padding-top:16px; border-top:1px solid var(--line);">
                <a href="{{ $redirectTo === 'trees_create' ? route('admin.trees.create') : route('admin.species.index') }}" class="btn alt">{{ __('app.cancel') }}</a>
                <button type="submit" class="btn">
                    {{ $isEdit ? '✓ ' . __('app.save_changes') : ($redirectTo === 'trees_create' ? __('app.btn_save_select_species') : __('app.btn_save_new_species')) }}
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
