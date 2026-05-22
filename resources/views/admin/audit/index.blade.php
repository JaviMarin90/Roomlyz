@extends('admin.layouts.app', [
    'title' => __('admin.audit_title'),
    'currentRoute' => 'audit',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('admin.nav_audit') }}</span>
            <h1>{{ __('admin.audit_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.audit_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.audit.index') }}" class="filters">
        <div class="filters__search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" name="q" value="{{ $filters['q'] }}"
                   placeholder="{{ __('admin.audit_search_placeholder') }}" autocomplete="off">
        </div>
        <div class="filters__group">
            <label for="f-user">{{ __('admin.audit_filter_user_type') }}</label>
            <select name="user_type" id="f-user">
                <option value="">{{ __('admin.hotels_filter_all') }}</option>
                @foreach(['admin', 'hotel_user', 'system', 'guest'] as $type)
                    <option value="{{ $type }}" @selected($filters['user_type'] === $type)>
                        {{ __('admin.audit_user_'.$type) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filters__group">
            <label for="f-hotel">{{ __('admin.audit_filter_hotel') }}</label>
            <select name="hotel_id" id="f-hotel">
                <option value="">{{ __('admin.hotels_filter_all') }}</option>
                @foreach($hotels as $h)
                    <option value="{{ $h->id }}" @selected((int) $filters['hotel_id'] === $h->id)>
                        {{ $h->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filters__group">
            <label for="f-from">{{ __('admin.audit_filter_from') }}</label>
            <input type="date" id="f-from" name="from" value="{{ $filters['from'] }}">
        </div>
        <div class="filters__group">
            <label for="f-to">{{ __('admin.audit_filter_to') }}</label>
            <input type="date" id="f-to" name="to" value="{{ $filters['to'] }}">
        </div>
        <button type="submit" class="btn btn--secondary">Filtrar</button>
        @if(array_filter($filters))
            <a href="{{ route('admin.audit.index') }}" class="filters__clear">Limpiar</a>
        @endif
    </form>

    @if($logs->isEmpty())
        <div class="panel panel--empty">
            <p>{{ __('admin.audit_empty') }}</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table audit-table">
                <thead>
                    <tr>
                        <th>{{ __('admin.audit_th_when') }}</th>
                        <th>{{ __('admin.audit_th_who') }}</th>
                        <th>{{ __('admin.audit_th_action') }}</th>
                        <th>{{ __('admin.audit_th_ip') }}</th>
                        <th>{{ __('admin.audit_th_details') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td class="table__date">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td>
                                <span class="badge badge--mute">{{ __('admin.audit_user_'.$log->user_type) }}</span>
                            </td>
                            <td><span class="audit-action">{{ $log->accion }}</span></td>
                            <td class="table__date">{{ $log->ip ?? '—' }}</td>
                            <td>
                                @if($log->datos_anteriores || $log->datos_nuevos)
                                    <details class="audit-details">
                                        <summary>{{ __('admin.audit_details_show') }}</summary>
                                        @if($log->datos_anteriores)
                                            <strong class="audit-details__label">Anterior</strong>
                                            <pre>{{ json_encode($log->datos_anteriores, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        @endif
                                        @if($log->datos_nuevos)
                                            <strong class="audit-details__label">Nuevo</strong>
                                            <pre>{{ json_encode($log->datos_nuevos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        @endif
                                    </details>
                                @else
                                    <span class="audit-empty-cell">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="pagination-wrap">{{ $logs->links() }}</div>
        @endif
    @endif
@endsection
