@extends('layouts.admin')

@section('title', __('app.species_page_title'))

@section('content')
<section>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <div>
            <h1>{{ __('app.species_page_title') }}</h1>
            <p class="fine" style="margin:2px 0 0;">{{ __('app.species_page_sub') }}</p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            <a href="{{ route('admin.species.create') }}" class="btn">
                {{ __('app.btn_add_species') }}
            </a>
        </div>
    </div>

    <div class="card tw" style="margin-top:8px;">
        <table>
            <thead>
                <tr>
                    <th>{{ __('app.col_species_name') }}</th>
                    <th>{{ __('app.col_scientific_name') }}</th>
                    <th>{{ __('app.col_metric_label') }}</th>
                    <th>{{ __('app.col_allometric') }}</th>
                    <th>{{ __('app.col_pruning_support') }}</th>
                    <th>{{ __('app.col_tree_count') }}</th>
                    <th style="text-align:right;">{{ __('app.col_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($speciesList as $sp)
                    <tr>
                        <td>
                            <b>{{ $sp->name }}</b><br>
                            <small class="fine" style="font-family:monospace;">{{ $sp->key }}</small>
                        </td>
                        <td><i>{{ $sp->display_name }}</i></td>
                        <td><span class="tag">{{ $sp->label }} (cm)</span></td>
                        <td>
                            <small class="fine">
                                A={{ $sp->param_a }}, B={{ $sp->param_b }},
                                {{ round($sp->root_share * 100) }}%
                            </small>
                        </td>
                        <td>
                            @if ($sp->has_pruning)
                                <span class="tag">{{ __('app.pruning_yes') }}</span>
                            @else
                                <span class="fine">{{ __('app.pruning_no') }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="tag">{{ __('app.trees_unit', ['count' => $sp->trees_count]) }}</span>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px; justify-content:flex-end; align-items:center;">
                                <a href="{{ route('admin.species.edit', $sp) }}" class="btn alt" style="padding:5px 10px; font-size:12.5px;" title="{{ __('app.edit') }}">
                                    {{ __('app.edit') }}
                                </a>

                                @if ($sp->trees_count > 0)
                                    <button type="button" class="btn alt" style="padding:5px 8px; font-size:12.5px; opacity:0.4; cursor:not-allowed;" disabled title="{{ __('app.species_in_use_tooltip', ['count' => $sp->trees_count]) }}">
                                        ✕
                                    </button>
                                @else
                                    <form action="{{ route('admin.species.destroy', $sp) }}" method="POST" class="form-delete-species" data-name="{{ $sp->name }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn alt" style="padding:5px 8px; font-size:12.5px; color:var(--bad);" title="{{ __('app.modal_del_species_ok') }}">
                                            ✕
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:28px;" class="fine">
                            {!! __('app.species_empty') !!}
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
    const T_DEL_SP_TITLE = @json(__('app.modal_del_species_title'));
    const T_DEL_SP_MSG = @json(__('app.modal_del_species_msg'));
    const T_DEL_SP_OK = @json(__('app.modal_del_species_ok'));

    document.querySelectorAll('.form-delete-species').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = form.getAttribute('data-name');
            const ok = await showAdminConfirm({
                type: 'danger',
                icon: '🗑️',
                title: T_DEL_SP_TITLE.replace(':name', name),
                message: T_DEL_SP_MSG.replace(':name', name),
                confirmText: T_DEL_SP_OK,
                confirmColor: 'var(--bad)'
            });
            if (ok) {
                form.submit();
            }
        });
    });
</script>
@endpush
