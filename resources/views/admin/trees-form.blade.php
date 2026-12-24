@extends('layouts.admin')

@section('title', $isEdit ? __('app.tree_form_edit_tab', ['code' => $tree->tree_code]) : __('app.tree_form_create_title'))

@push('styles')
<style>
    .two {
        display: grid;
        gap: 0 14px;
        grid-template-columns: 1fr 1fr;
    }
    @media(max-width: 600px) {
        .two {
            grid-template-columns: 1fr;
        }
    }
    .hint {
        font-size: 12.5px;
        color: var(--mut);
        margin-top: 3px;
    }
    .token-row {
        display: flex;
        gap: 8px;
    }
    .token-row input {
        flex: 1;
    }
    .section-divider {
        margin: 20px 0 14px;
        padding-top: 16px;
        border-top: 1px dashed var(--line);
    }
</style>
@endpush

@section('content')
<section>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <div>
            <h1>{{ $isEdit ? __('app.tree_form_edit_title', ['code' => $tree->tree_code]) : __('app.tree_form_create_title') }}</h1>
            <p class="fine" style="margin:2px 0 0;">
                {{ $isEdit ? __('app.tree_form_edit_sub') : __('app.tree_form_create_sub') }}
            </p>
        </div>
        <a href="{{ route('admin.trees') }}" class="btn alt">{{ __('app.btn_back_to_list') }}</a>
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
        <form action="{{ $isEdit ? route('admin.trees.update', $tree) : route('admin.trees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <h2 style="font-size:17px; margin-bottom:8px; color:var(--moss);">{{ __('app.sec1_title') }}</h2>
            
            <div class="two">
                <div>
                    <label for="tree_code">{{ __('app.tree_code_label') }}</label>
                    <input id="tree_code" name="tree_code" type="text" 
                        value="{{ old('tree_code', $isEdit ? $tree->tree_code : $suggestedCode) }}" 
                        placeholder="TR-0156" required>
                    <div class="hint">{{ __('app.tree_code_hint') }}</div>
                </div>

                <div>
                    <label for="token">{{ __('app.qr_token_label') }}</label>
                    <div class="token-row">
                        <input id="token" name="token" type="text" 
                            value="{{ old('token', $isEdit ? $tree->token : $suggestedToken) }}" 
                            placeholder="k7f2q9" required>
                        <button type="button" class="btn alt" style="padding:0 12px;" onclick="generateToken()" title="Generate Token">
                            🎲
                        </button>
                    </div>
                    <div class="hint">{{ __('app.qr_token_hint') }}</div>
                </div>
            </div>

            <div class="two" style="margin-top:6px;">
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin:12px 0 5px;">
                        <label for="species_id" style="margin:0;">{{ __('app.species_label') }}</label>
                        @if (!$isEdit)
                            <a href="{{ route('admin.species.create', ['redirect_to' => 'trees_create']) }}" class="btn alt" style="font-size:11.5px; padding:3px 9px;">
                                {{ __('app.btn_manage_species_link') }}
                            </a>
                        @endif
                    </div>
                    <select id="species_id" name="species_id" required onchange="updateSpeciesInfo()">
                        @foreach ($species as $sp)
                            <option value="{{ $sp->id }}" 
                                data-label="{{ $sp->label }}" 
                                data-start="{{ $sp->start }}"
                                @selected(old('species_id', $tree->species_id) == $sp->id)>
                                {{ $sp->name }} ({{ $sp->display_name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="plot">{{ __('app.plot_label') }}</label>
                    <input id="plot" name="plot" type="text" 
                        value="{{ old('plot', $tree->plot) }}" 
                        placeholder="Semaya, Row 4">
                </div>
            </div>

            <div class="section-divider"></div>
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
                <h2 style="font-size:17px; margin:0; color:var(--moss);">{{ __('app.sec2_title') }}</h2>
                <a href="{{ route('admin.adopters.create', ['redirect_to' => 'trees_create']) }}" class="btn alt" style="font-size:12px; padding:4px 10px;">
                    {{ __('app.btn_register_adopter') }}
                </a>
            </div>

            <!-- PILIH ADOPTER DARI USER TERSEDIA -->
            <div style="margin-bottom:14px; background:var(--soft); padding:14px; border-radius:14px; border:1px solid var(--line);">
                <label for="user_id" style="margin-top:0; color:var(--moss);">
                    {{ __('app.select_adopter_label') }}
                </label>
                <select id="user_id" name="user_id" onchange="onAdopterSelect(this)" style="background:var(--sf); font-weight:600;">
                    <option value="" data-name="" data-city="" data-formatted="">{{ __('app.select_adopter_placeholder') }}</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" 
                            data-name="{{ $user->name }}" 
                            data-city="{{ $user->city }}" 
                            data-formatted="{{ $user->formatted_adopter_name }}"
                            @selected(old('user_id', $tree->user_id) == $user->id)>
                            👤 {{ $user->name }} {{ $user->city ? '• ' . $user->city : '' }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                <div class="hint" style="color:var(--moss);">
                    💡 {{ __('app.select_adopter_hint') }}
                </div>
            </div>

            <div class="two">
                <div>
                    <label for="adopter_name">{{ __('app.adopter_name_loc_label') }}</label>
                    <input id="adopter_name" name="adopter_name" type="text" 
                        value="{{ old('adopter_name', $tree->adopter_name) }}" 
                        placeholder="BUDI SANTOSO, Surabaya" required>
                    <div class="hint">{{ __('app.adopter_name_loc_hint') }}</div>
                </div>

                <div>
                    <label for="planted_date">{{ __('app.planted_date_label') }}</label>
                    <input id="planted_date" name="planted_date" type="date" 
                        value="{{ old('planted_date', $isEdit ? $tree->planted_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="two" style="margin-top:6px;">
                <div>
                    <label for="total_weeks">{{ __('app.total_months_label') }}</label>
                    <div style="display:flex; gap:6px; align-items:center;">
                        <button type="button" class="btn alt" style="padding:9px 14px; font-size:16px; font-weight:700;" onclick="changeWeeks(-1)">−</button>
                        <input id="total_weeks" name="total_weeks" type="number" min="1" max="120" 
                            value="{{ old('total_weeks', $isEdit ? $tree->total_weeks : 12) }}" 
                            style="text-align:center; font-weight:700; width:100%;" required>
                        <button type="button" class="btn alt" style="padding:9px 14px; font-size:16px; font-weight:700;" onclick="changeWeeks(1)">+</button>
                    </div>
                    <div class="hint">{{ __('app.total_months_hint') }}</div>
                </div>
                <div></div>
            </div>

            @if (!$isEdit)
                <div class="section-divider"></div>
                <h2 style="font-size:17px; margin-bottom:4px; color:var(--moss);">{{ __('app.sec3_title') }}</h2>
                <p class="fine" style="margin:0 0 10px;">{{ __('app.sec3_sub') }}</p>

                <div class="two">
                    <div>
                        <label for="initial_measurement_cm" id="initial_label">{{ __('app.initial_height_label') }}</label>
                        <input id="initial_measurement_cm" name="initial_measurement_cm" type="number" step="0.1" min="0" 
                            value="{{ old('initial_measurement_cm') }}" 
                            placeholder="20">
                    </div>

                    <div>
                        <label for="initial_leaf_count">{{ __('app.initial_leaves_label') }}</label>
                        <input id="initial_leaf_count" name="initial_leaf_count" type="number" min="0" 
                            value="{{ old('initial_leaf_count') }}" 
                            placeholder="8">
                    </div>
                </div>

                <div style="margin-top:8px;">
                    <label for="initial_note">{{ __('app.initial_note_label') }}</label>
                    <textarea id="initial_note" name="initial_note" rows="2" 
                        placeholder="...">{{ old('initial_note') }}</textarea>
                </div>

                <div style="margin-top:14px; background:var(--soft); padding:16px; border-radius:14px; border:1px dashed var(--leaf);">
                    <label for="initial_photo" style="margin-top:0; color:var(--moss); font-weight:700;">
                        📷 {{ __('app.initial_photo_label') }}
                    </label>
                    <input id="initial_photo" name="initial_photo" type="file" accept="image/jpeg,image/png,image/jpg,image/webp" 
                        onchange="previewInitialPhoto(this)" style="background:var(--sf); padding:8px;">
                    <div class="hint" style="margin-top:6px;">
                        {{ __('app.initial_photo_hint') }}
                    </div>
                    
                    <div id="photo-preview-wrap" style="display:none; margin-top:12px; align-items:center; gap:12px;">
                        <img id="photo-preview" src="" alt="Preview" 
                            style="width:90px; height:90px; object-fit:cover; border-radius:10px; border:2px solid var(--leaf); box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <div>
                            <b id="photo-filename" style="font-size:13px; color:var(--moss); display:block;"></b>
                            <small class="fine">{{ __('app.initial_photo_ready') }}</small>
                        </div>
                    </div>
                </div>
            @endif

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px; padding-top:16px; border-top:1px solid var(--line);">
                <a href="{{ route('admin.trees') }}" class="btn alt">{{ __('app.cancel') }}</a>
                <button type="submit" class="btn">
                    {{ $isEdit ? '✓ ' . __('app.save_changes') : __('app.btn_register_tree') }}
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function generateToken() {
        const chars = 'abcdefghjkmnpqrstuvwxyz23456789';
        let token = '';
        for (let i = 0; i < 6; i++) {
            token += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('token').value = token;
    }

    function changeWeeks(delta) {
        const input = document.getElementById('total_weeks');
        if (!input) return;
        let val = parseInt(input.value) || 12;
        val = Math.max(1, Math.min(120, val + delta));
        input.value = val;
    }

    function onAdopterSelect(sel) {
        const opt = sel.selectedOptions[0];
        if (opt && opt.value) {
            const formatted = opt.getAttribute('data-formatted') || opt.getAttribute('data-name');
            const nameInput = document.getElementById('adopter_name');
            if (nameInput) {
                nameInput.value = formatted;
                nameInput.style.borderColor = 'var(--leaf)';
                setTimeout(() => nameInput.style.borderColor = '', 1000);
            }
        }
    }

    function updateSpeciesInfo() {
        const sel = document.getElementById('species_id');
        const opt = sel.selectedOptions[0];
        const label = opt.getAttribute('data-label') || 'Ukuran';
        const start = opt.getAttribute('data-start') || '20';

        const initLabel = document.getElementById('initial_label');
        const initInput = document.getElementById('initial_measurement_cm');
        if (initLabel && initInput) {
            initLabel.textContent = label + ' Awal (cm)';
            if (!initInput.value) {
                initInput.placeholder = 'Estimasi awal: ' + start + ' cm';
            }
        }
    }

    function previewInitialPhoto(input) {
        const file = input.files && input.files[0];
        const wrap = document.getElementById('photo-preview-wrap');
        const img = document.getElementById('photo-preview');
        const nameEl = document.getElementById('photo-filename');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                nameEl.textContent = file.name;
                wrap.style.display = 'flex';
            };
            reader.readAsDataURL(file);
        } else {
            wrap.style.display = 'none';
        }
    }

    // Run on load
    updateSpeciesInfo();
</script>
@endpush
