@extends('layouts.admin')

@section('title', __('app.admin_dash_title'))

@section('content')
<section>
    <h1>{{ __('app.admin_month_progress') }}</h1>
    <p class="sub" style="color:var(--mut); margin:4px 0 16px;">
        {{ __('app.admin_updated_summary', ['updated' => $updatedCount, 'total' => $totalTrees]) }}
    </p>

    <div class="grid g4">
        <div class="card stat" style="margin:0;">
            <div class="n">{{ $totalTrees }}</div>
            <small>{{ __('app.stat_admin_active_trees') }}</small>
        </div>
        <div class="card stat" style="margin:0;">
            <div class="n">{{ $dueTrees->count() }}</div>
            <small>{{ __('app.stat_admin_due') }}</small>
        </div>
        <div class="card stat" style="margin:0;">
            <div class="n">{{ $lateTrees->count() }}</div>
            <small>{{ __('app.stat_admin_late') }}</small>
        </div>
        <div class="card stat" style="margin:0;">
            <div class="n">{{ $totalCO2Formatted }}</div>
            <small>{{ __('app.stat_admin_co2') }}</small>
        </div>
    </div>

    <div class="card" style="margin-top:16px;">
        <h2 style="font-size:18px; margin-bottom:12px;">{{ __('app.admin_trees_need_update') }}</h2>
        
        @if ($dueTrees->isNotEmpty())
            @foreach ($dueTrees as $tree)
                <div class="row">
                    <div>
                        <b>{{ $tree->tree_code }}</b> • {{ $tree->species->name }} (<i>{{ $tree->species->display_name }}</i>)<br>
                        <span class="fine">{{ $tree->adopter_name }} • {{ $tree->plot }}</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span class="tag {{ $tree->isLate() ? 'late' : 'due' }}">
                            {{ $tree->isLate() ? __('app.status_late') : __('app.status_due') }}
                        </span>
                        <a href="{{ route('admin.update', ['tree_id' => $tree->id]) }}" class="btn alt">
                            {{ __('app.btn_update') }}
                        </a>
                    </div>
                </div>
            @endforeach
        @else
            <p class="fine" style="margin:8px 0;">{{ __('app.admin_all_updated') }}</p>
        @endif
    </div>
</section>
@endsection
