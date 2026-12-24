@extends('layouts.admin')

@section('title', __('app.adopters_title'))

@section('content')
<section>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <div>
            <h1>{{ __('app.adopters_heading') }}</h1>
            <p class="fine" style="margin:2px 0 0;">{{ __('app.adopters_sub') }}</p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            <a href="{{ route('admin.adopters.create') }}" class="btn">
                {{ __('app.btn_add_adopter') }}
            </a>
            <form id="form-bulk-delete-adopters" action="{{ route('admin.adopters.bulk_destroy') }}" method="POST" style="margin:0; display:inline;">
                @csrf
                <input type="hidden" name="ids" id="bulk-delete-adopter-ids" value="">
                <button type="submit" class="btn alt" id="btn-bulk-delete-adopters" style="color:var(--bad); border-color:var(--bad); display:inline-flex; align-items:center; gap:5px;">
                    🗑️ {{ __('app.btn_delete_selected') }} <span id="count-selected-adopters" style="display:none; background:var(--bad); color:#fff; border-radius:10px; padding:1px 6px; font-size:11px;">0</span>
                </button>
            </form>
        </div>
    </div>

    <div class="card tw" style="margin-top:8px;">
        <table>
            <thead>
                <tr>
                    <th style="width:30px;"><input type="checkbox" id="check-all-adopters" aria-label="{{ __('app.select_all') }}"></th>
                    <th>{{ __('app.col_adopter_name') }}</th>
                    <th>{{ __('app.col_contact') }}</th>
                    <th>{{ __('app.col_city') }}</th>
                    <th>{{ __('app.col_adopted_trees') }}</th>
                    <th>{{ __('app.col_total_co2') }}</th>
                    <th style="text-align:right;">{{ __('app.col_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($adopters as $adopter)
                    <tr>
                        <td>
                            <input type="checkbox" class="adopter-cb" value="{{ $adopter->id }}" data-name="{{ $adopter->name }}">
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:36px; height:36px; border-radius:50%; overflow:hidden; flex-shrink:0; border:1.5px solid var(--leaf); background:var(--moss); color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700;">
                                    @if ($adopter->photo_url)
                                        <img src="{{ $adopter->photo_url }}" alt="{{ $adopter->name }}" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <span>{{ $adopter->initials }}</span>
                                    @endif
                                </div>
                                <b>{{ $adopter->name }}</b>
                            </div>
                        </td>
                        <td>
                            <span>{{ $adopter->email }}</span><br>
                            <small class="fine">{{ $adopter->phone ?? '-' }}</small>
                        </td>
                        <td>
                            <span>{{ $adopter->city ?? '-' }}</span>
                        </td>
                        <td>
                            @if ($adopter->trees->isNotEmpty())
                                <div style="display:flex; gap:4px; flex-wrap:wrap;">
                                    @foreach ($adopter->trees as $t)
                                        <a href="{{ route('tracker.show', ['codeAndToken' => $t->full_code_token]) }}" target="_blank" class="tag" style="text-decoration:none;" title="{{ $t->species->name }}">
                                            🌱 {{ $t->tree_code }} ({{ $t->species->name }})
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <span class="fine">{{ __('app.no_trees_yet') }}</span>
                            @endif
                        </td>
                        <td>
                            <b style="color:var(--moss);">{{ $adopter->total_co2_formatted }}</b>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px; justify-content:flex-end; align-items:center;">
                                <a href="{{ route('admin.trees.create', ['user_id' => $adopter->id]) }}" class="btn alt" style="padding:5px 9px; font-size:12px;" title="{{ __('app.btn_add_tree') }}">
                                    {{ __('app.btn_plus_tree') }}
                                </a>
                                <a href="{{ route('admin.adopters.edit', $adopter) }}" class="btn alt" style="padding:5px 9px; font-size:12px;" title="{{ __('app.edit') }}">
                                    {{ __('app.edit') }}
                                </a>
                                <form action="{{ route('admin.adopters.destroy', $adopter) }}" method="POST" class="form-delete-adopter" data-name="{{ $adopter->name }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn alt" style="padding:5px 8px; font-size:12px; color:var(--bad);" title="{{ __('app.modal_del_adopter_ok') }}">
                                        ✕
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:28px;" class="fine">
                            {!! __('app.adopters_empty') !!}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const T_NO_ADP_TITLE = @json(__('app.modal_no_adopter_del_title'));
    const T_NO_ADP_MSG = @json(__('app.modal_no_adopter_del_msg'));
    const T_UNDERSTOOD = @json(__('app.understood'));
    const T_BULK_ADP_TITLE = @json(__('app.modal_bulk_del_adopter_title'));
    const T_BULK_ADP_MSG = @json(__('app.modal_bulk_del_adopter_msg'));
    const T_BULK_ADP_OK = @json(__('app.modal_bulk_del_adopter_ok'));
    const T_DEL_ADP_TITLE = @json(__('app.modal_del_adopter_title'));
    const T_DEL_ADP_MSG = @json(__('app.modal_del_adopter_msg'));
    const T_DEL_ADP_OK = @json(__('app.modal_del_adopter_ok'));

    const checkAllAdopters = document.getElementById('check-all-adopters');
    const adopterCbs = document.querySelectorAll('.adopter-cb');
    const formBulkDeleteAdopters = document.getElementById('form-bulk-delete-adopters');
    const bulkDeleteAdopterIds = document.getElementById('bulk-delete-adopter-ids');
    const countSelectedAdoptersBadge = document.getElementById('count-selected-adopters');

    function updateAdopterSelectionState() {
        const selected = Array.from(adopterCbs).filter(cb => cb.checked);
        const count = selected.length;
        if (countSelectedAdoptersBadge) {
            if (count > 0) {
                countSelectedAdoptersBadge.textContent = count;
                countSelectedAdoptersBadge.style.display = 'inline-block';
            } else {
                countSelectedAdoptersBadge.style.display = 'none';
            }
        }
        if (checkAllAdopters && adopterCbs.length > 0) {
            checkAllAdopters.checked = (count === adopterCbs.length);
            checkAllAdopters.indeterminate = (count > 0 && count < adopterCbs.length);
        }
    }

    if (checkAllAdopters) {
        checkAllAdopters.addEventListener('change', () => {
            adopterCbs.forEach(cb => cb.checked = checkAllAdopters.checked);
            updateAdopterSelectionState();
        });
    }

    adopterCbs.forEach(cb => {
        cb.addEventListener('change', updateAdopterSelectionState);
    });

    if (formBulkDeleteAdopters) {
        formBulkDeleteAdopters.addEventListener('submit', async (e) => {
            e.preventDefault();
            const selected = Array.from(adopterCbs).filter(cb => cb.checked).map(cb => cb.value);
            if (selected.length === 0) {
                await showAdminConfirm({
                    type: 'warn',
                    icon: '⚠️',
                    title: T_NO_ADP_TITLE,
                    message: T_NO_ADP_MSG,
                    confirmText: T_UNDERSTOOD,
                    confirmColor: 'var(--moss)'
                });
                return;
            }

            const ok = await showAdminConfirm({
                type: 'danger',
                icon: '🗑️',
                title: T_BULK_ADP_TITLE,
                message: T_BULK_ADP_MSG.replace(':count', selected.length),
                confirmText: T_BULK_ADP_OK.replace(':count', selected.length),
                confirmColor: 'var(--bad)'
            });

            if (ok) {
                bulkDeleteAdopterIds.value = selected.join(',');
                formBulkDeleteAdopters.submit();
            }
        });
    }

    // Modal konfirmasi untuk Hapus Satuan Adopter (Tombol ✕)
    document.querySelectorAll('.form-delete-adopter').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = form.getAttribute('data-name');
            const ok = await showAdminConfirm({
                type: 'danger',
                icon: '🗑️',
                title: T_DEL_ADP_TITLE,
                message: T_DEL_ADP_MSG.replace(':name', name),
                confirmText: T_DEL_ADP_OK,
                confirmColor: 'var(--bad)'
            });
            if (ok) {
                form.submit();
            }
        });
    });
</script>
@endpush
