@extends('layouts.admin')

@section('title', __('app.trees_title'))

@section('content')
<section>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <div>
            <h1>{{ __('app.trees_title') }}</h1>
            <p class="fine" style="margin:2px 0 0;">{{ __('app.trees_sub') }}</p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            <a href="{{ route('admin.trees.create') }}" class="btn">
                {{ __('app.btn_add_tree') }}
            </a>
            <button type="button" class="btn alt" id="btn-print-qr">
                🖨️ {{ __('app.btn_print_selected_qr') }}
            </button>
            <form id="form-bulk-delete" action="{{ route('admin.trees.bulk_destroy') }}" method="POST" style="margin:0; display:inline;">
                @csrf
                <input type="hidden" name="ids" id="bulk-delete-ids" value="">
                <button type="submit" class="btn alt" id="btn-bulk-delete" style="color:var(--bad); border-color:var(--bad); display:inline-flex; align-items:center; gap:5px;">
                    🗑️ {{ __('app.btn_delete_selected') }} <span id="count-selected" style="display:none; background:var(--bad); color:#fff; border-radius:10px; padding:1px 6px; font-size:11px;">0</span>
                </button>
            </form>
        </div>
    </div>

    <div class="card tw" style="margin-top:8px;">
        <table>
            <thead>
                <tr>
                    <th style="width:30px;"><input type="checkbox" id="check-all" aria-label="{{ __('app.select_all') }}"></th>
                    <th>{{ __('app.col_code') }}</th>
                    <th>{{ __('app.col_species') }}</th>
                    <th>{{ __('app.col_adopter') }}</th>
                    <th>{{ __('app.col_plot') }}</th>
                    <th>{{ __('app.col_month') }}</th>
                    <th>{{ __('app.col_status') }}</th>
                    <th style="text-align:right;">{{ __('app.col_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($trees as $tree)
                    <tr>
                        <td>
                            <input type="checkbox" class="tree-cb" value="{{ $tree->id }}" data-code="{{ $tree->tree_code }}">
                        </td>
                        <td>
                            <b>{{ $tree->tree_code }}</b><br>
                            <small class="fine" style="font-family:monospace;">#{{ $tree->token }}</small>
                        </td>
                        <td>{{ $tree->species->name }}<br><small class="fine">{{ $tree->species->display_name }}</small></td>
                        <td>{{ $tree->adopter_name }}</td>
                        <td>{{ $tree->plot ?? '-' }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:6px;">
                                <span>{{ __('app.month') }} <b>{{ $tree->current_week }}</b>/{{ $tree->total_weeks }}</span>
                                <div style="display:inline-flex; gap:3px;">
                                    <form action="{{ route('admin.trees.adjust_weeks', $tree) }}" method="POST" style="margin:0; display:inline;" class="form-adjust-weeks" data-action="minus" data-code="{{ $tree->tree_code }}" data-target="{{ max(1, $tree->total_weeks - 1) }}">
                                        @csrf
                                        <input type="hidden" name="delta" value="-1">
                                        <button type="submit" class="btn alt" style="padding:2px 7px; font-size:12px; font-weight:700; line-height:1;" title="{{ __('app.decrease_1_month') }}" {{ $tree->total_weeks <= max(1, $tree->current_week) ? 'disabled style=opacity:0.3;cursor:not-allowed;' : '' }}>−</button>
                                    </form>
                                    <form action="{{ route('admin.trees.adjust_weeks', $tree) }}" method="POST" style="margin:0; display:inline;" class="form-adjust-weeks" data-action="plus" data-code="{{ $tree->tree_code }}" data-target="{{ $tree->total_weeks + 1 }}">
                                        @csrf
                                        <input type="hidden" name="delta" value="1">
                                        <button type="submit" class="btn alt" style="padding:2px 7px; font-size:12px; font-weight:700; line-height:1;" title="{{ __('app.increase_1_month') }}">+</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if ($tree->isUpdatedThisMonth())
                                <span class="tag">{{ __('app.status_updated') }}</span>
                            @elseif ($tree->isLate())
                                <span class="tag late">{{ __('app.status_late') }}</span>
                            @else
                                <span class="tag due">{{ __('app.status_due') }}</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:6px; justify-content:flex-end; align-items:center;">
                                <a href="{{ route('user.certificate', $tree) }}" target="_blank" class="btn alt" style="padding:5px 9px; font-size:12.5px;" title="{{ __('app.cert_open_print') }}">
                                    📜
                                </a>
                                <a href="{{ route('admin.update', ['tree_id' => $tree->id]) }}" class="btn alt" style="padding:5px 9px; font-size:12.5px;" title="{{ __('app.btn_monthly_history') }}">
                                    {{ __('app.btn_monthly_history') }}
                                </a>
                                <a href="{{ route('admin.trees.edit', $tree) }}" class="btn alt" style="padding:5px 9px; font-size:12.5px;" title="{{ __('app.edit') }}">
                                    {{ __('app.edit') }}
                                </a>
                                <a href="{{ route('tracker.show', ['codeAndToken' => $tree->full_code_token]) }}" target="_blank" class="btn alt" style="padding:5px 9px; font-size:12.5px;" title="{{ __('app.btn_view_adopter_dash') }}">
                                    {{ __('app.btn_adopter_link') }}
                                </a>
                                <form action="{{ route('admin.trees.destroy', $tree) }}" method="POST" class="form-delete-tree" data-code="{{ $tree->tree_code }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn alt" style="padding:5px 8px; font-size:12.5px; color:var(--bad);" title="{{ __('app.modal_del_tree_ok') }}">
                                        ✕
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:24px;" class="fine">
                            {!! __('app.trees_empty') !!}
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
    const T_NO_QR_TITLE = @json(__('app.modal_no_tree_qr_title'));
    const T_NO_QR_MSG = @json(__('app.modal_no_tree_qr_msg'));
    const T_PRINT_QR_TITLE = @json(__('app.modal_print_qr_title'));
    const T_PRINT_QR_MSG = @json(__('app.modal_print_qr_msg'));
    const T_PRINT_QR_OK = @json(__('app.modal_print_qr_ok'));
    const T_UNDERSTOOD = @json(__('app.understood'));
    const T_NO_DEL_TITLE = @json(__('app.modal_no_tree_del_title'));
    const T_NO_DEL_MSG = @json(__('app.modal_no_tree_del_msg'));
    const T_BULK_DEL_TITLE = @json(__('app.modal_bulk_del_tree_title'));
    const T_BULK_DEL_MSG = @json(__('app.modal_bulk_del_tree_msg'));
    const T_BULK_DEL_OK = @json(__('app.modal_bulk_del_tree_ok'));
    const T_DEL_TITLE = @json(__('app.modal_del_tree_title'));
    const T_DEL_MSG = @json(__('app.modal_del_tree_msg'));
    const T_DEL_OK = @json(__('app.modal_del_tree_ok'));
    const T_ADJ_PLUS_TITLE = @json(__('app.modal_adj_plus_title'));
    const T_ADJ_MINUS_TITLE = @json(__('app.modal_adj_minus_title'));
    const T_ADJ_MSG = @json(__('app.modal_adj_msg'));
    const T_ADJ_PLUS_OK = @json(__('app.modal_adj_plus_ok'));
    const T_ADJ_MINUS_OK = @json(__('app.modal_adj_minus_ok'));

    const checkAll = document.getElementById('check-all');
    const cbs = document.querySelectorAll('.tree-cb');
    const btnPrint = document.getElementById('btn-print-qr');
    const formBulkDelete = document.getElementById('form-bulk-delete');
    const bulkDeleteIds = document.getElementById('bulk-delete-ids');
    const countSelectedBadge = document.getElementById('count-selected');

    function updateSelectionState() {
        const selected = Array.from(cbs).filter(cb => cb.checked);
        const count = selected.length;
        if (countSelectedBadge) {
            if (count > 0) {
                countSelectedBadge.textContent = count;
                countSelectedBadge.style.display = 'inline-block';
            } else {
                countSelectedBadge.style.display = 'none';
            }
        }
        if (checkAll && cbs.length > 0) {
            checkAll.checked = (count === cbs.length);
            checkAll.indeterminate = (count > 0 && count < cbs.length);
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', () => {
            cbs.forEach(cb => cb.checked = checkAll.checked);
            updateSelectionState();
        });
    }

    cbs.forEach(cb => {
        cb.addEventListener('change', updateSelectionState);
    });

    if (btnPrint) {
        btnPrint.addEventListener('click', async () => {
            const selected = Array.from(cbs).filter(cb => cb.checked).map(cb => cb.value);
            if (selected.length === 0) {
                await showAdminConfirm({
                    type: 'info',
                    icon: 'ℹ️',
                    title: T_NO_QR_TITLE,
                    message: T_NO_QR_MSG,
                    confirmText: T_UNDERSTOOD,
                    confirmColor: 'var(--moss)'
                });
                return;
            }

            const ok = await showAdminConfirm({
                type: 'info',
                icon: '🖨️',
                title: T_PRINT_QR_TITLE,
                message: T_PRINT_QR_MSG.replace(':count', selected.length),
                confirmText: T_PRINT_QR_OK,
                confirmColor: 'var(--moss)'
            });

            if (ok) {
                window.location.href = "{{ route('admin.qr_codes') }}?ids=" + selected.join(',');
            }
        });
    }

    // Modal konfirmasi untuk Delete All / Bulk Delete
    if (formBulkDelete) {
        formBulkDelete.addEventListener('submit', async (e) => {
            e.preventDefault();
            const selected = Array.from(cbs).filter(cb => cb.checked).map(cb => cb.value);
            if (selected.length === 0) {
                await showAdminConfirm({
                    type: 'warn',
                    icon: '⚠️',
                    title: T_NO_DEL_TITLE,
                    message: T_NO_DEL_MSG,
                    confirmText: T_UNDERSTOOD,
                    confirmColor: 'var(--moss)'
                });
                return;
            }

            const ok = await showAdminConfirm({
                type: 'danger',
                icon: '🗑️',
                title: T_BULK_DEL_TITLE,
                message: T_BULK_DEL_MSG.replace(':count', selected.length),
                confirmText: T_BULK_DEL_OK.replace(':count', selected.length),
                confirmColor: 'var(--bad)'
            });

            if (ok) {
                bulkDeleteIds.value = selected.join(',');
                formBulkDelete.submit();
            }
        });
    }

    // Modal konfirmasi untuk Hapus Satuan Pohon (Tombol ✕)
    document.querySelectorAll('.form-delete-tree').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const code = form.getAttribute('data-code');
            const ok = await showAdminConfirm({
                type: 'danger',
                icon: '🗑️',
                title: T_DEL_TITLE.replace(':code', code),
                message: T_DEL_MSG.replace(':code', code),
                confirmText: T_DEL_OK,
                confirmColor: 'var(--bad)'
            });
            if (ok) {
                form.submit();
            }
        });
    });

    // Modal konfirmasi untuk Tambah/Kurang Bulan Durasi Pohon (+ / -)
    document.querySelectorAll('.form-adjust-weeks').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const action = form.getAttribute('data-action');
            const code = form.getAttribute('data-code');
            const target = form.getAttribute('data-target');

            const isPlus = action === 'plus';
            const ok = await showAdminConfirm({
                type: 'warn',
                icon: isPlus ? '➕' : '➖',
                title: isPlus ? T_ADJ_PLUS_TITLE : T_ADJ_MINUS_TITLE,
                message: T_ADJ_MSG.replace(':code', code).replace(':target', target),
                confirmText: isPlus ? T_ADJ_PLUS_OK : T_ADJ_MINUS_OK,
                confirmColor: isPlus ? 'var(--moss)' : 'var(--warn)'
            });

            if (ok) {
                form.submit();
            }
        });
    });
</script>
@endpush
