@extends('admin.layouts.app', [
    'title' => __('admin.hotels_index_title'),
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('admin.nav_hotels') }}</span>
            <h1>{{ __('admin.hotels_index_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.hotels_index_sub') }}</p>
        </div>
        <div style="display:flex;gap:0.5rem">
            <a href="{{ route('admin.hotels.create') }}" class="btn btn--primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                {{ __('admin.hotels_new') }}
            </a>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.hotels.index') }}" class="filters">
        <div class="filters__search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" name="q" value="{{ $filters['q'] }}"
                   placeholder="{{ __('admin.hotels_search_placeholder') }}" autocomplete="off">
        </div>
        <div class="filters__group">
            <label for="f-estado">{{ __('admin.hotels_filter_estado') }}</label>
            <select name="estado" id="f-estado">
                <option value="">{{ __('admin.hotels_filter_all') }}</option>
                @foreach(['demo','activo','suspendido','inactivo'] as $estado)
                    <option value="{{ $estado }}" @selected($filters['estado'] === $estado)>
                        {{ __('admin.hotel_status_'.$estado) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filters__group">
            <label for="f-plan">{{ __('admin.hotels_filter_plan') }}</label>
            <select name="plan" id="f-plan">
                <option value="">{{ __('admin.hotels_filter_all') }}</option>
                <option value="none" @selected($filters['plan'] === 'none')>{{ __('admin.plan_none') }}</option>
                @foreach(['basic','premium'] as $plan)
                    <option value="{{ $plan }}" @selected($filters['plan'] === $plan)>
                        {{ config('roomlyz.plans.'.$plan.'.name') }}
                    </option>
                @endforeach
                <option value="booking" @selected($filters['plan'] === 'booking')>Solo Booking</option>
            </select>
        </div>
        <div class="filters__group">
            <label for="f-outreach">{{ __('admin.outreach_label') }}</label>
            <select name="outreach" id="f-outreach">
                <option value="">{{ __('admin.hotels_filter_all') }}</option>
                @foreach($outreachStatuses as $status)
                    <option value="{{ $status }}" @selected($filters['outreach'] === $status)>
                        {{ __('admin.outreach_status_'.$status) }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn--secondary">Filtrar</button>
        @if($filters['q'] || $filters['estado'] || $filters['plan'] || $filters['outreach'])
            <a href="{{ route('admin.hotels.index') }}" class="filters__clear">Limpiar</a>
        @endif
    </form>

    @if($hotels->isEmpty())
        <div class="panel panel--empty">
            @if($filters['q'] || $filters['estado'] || $filters['plan'])
                <p>{{ __('admin.hotels_empty_filtered') }}</p>
            @else
                <p>{{ __('admin.hotels_empty') }}</p>
                <a href="{{ route('admin.hotels.create') }}" class="btn btn--primary">
                    {{ __('admin.hotels_new') }}
                </a>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('admin.hotels_th_name') }}</th>
                        <th>{{ __('admin.hotels_th_plan') }}</th>
                        <th>{{ __('admin.hotels_th_estado') }}</th>
                        <th class="col-outreach">{{ __('admin.outreach_label') }}</th>
                        <th>{{ __('admin.hotels_th_dominio') }}</th>
                        <th>{{ __('admin.hotels_th_demo') }}</th>
                        <th class="table__actions" aria-label="acciones"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hotels as $hotel)
                        <tr>
                            <td>
                                <a href="{{ route('admin.hotels.edit', $hotel) }}" class="table__name">
                                    {{ $hotel->nombre }}
                                </a>
                            </td>
                            <td>
                                @if($hotel->plan_activo === 'none')
                                    <span class="badge badge--mute">{{ __('admin.plan_none') }}</span>
                                @elseif($hotel->plan_activo === 'booking')
                                    <span class="badge badge--mute">Solo Booking</span>
                                @else
                                    <span class="badge badge--plan">{{ config('roomlyz.plans.'.$hotel->plan_activo.'.name') }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge--{{ $hotel->estado }}">
                                    {{ __('admin.hotel_status_'.$hotel->estado) }}
                                </span>
                            </td>
                            <td class="col-outreach">
                                @php $fs = $hotel->funnelStage(); @endphp
                                <span class="funnel-tag funnel-tag--{{ $fs['key'] }}">{{ $fs['label'] ?? __('admin.funnel_'.$fs['key']) }}</span>
                                <div class="funnel-dots" title="{{ $fs['index'] }}/{{ $fs['total'] }}" aria-hidden="true">
                                    @for($i = 1; $i <= $fs['total']; $i++)
                                        @php $done = $i <= $fs['index']; @endphp
                                        <span class="funnel-dot {{ $done ? 'is-done' : '' }} {{ $done && $fs['lost'] ? 'is-lost' : '' }}">
                                            @if($done && ! $fs['lost'])
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                            @endif
                                        </span>
                                    @endfor
                                </div>
                                @if($hotel->last_contact_at)
                                    <small class="funnel-date">{{ $hotel->last_contact_at->format('d/m/Y') }}</small>
                                @endif
                            </td>
                            <td class="table__domain">
                                @php $dom = $hotel->dominio_custom ?: ($hotel->dominio_demo ?: $hotel->dominio_original); @endphp
                                @if($dom)
                                    <a href="https://{{ $dom }}" target="_blank" rel="noopener">{{ $dom }}</a>
                                @else
                                    <span class="table__domain-meta">—</span>
                                @endif
                            </td>
                            <td class="table__date">
                                @if($hotel->demo_expires_at)
                                    {{ $hotel->demo_expires_at->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="table__actions">
                                <a href="{{ route('admin.hotels.marketing', $hotel) }}" class="table__btn" aria-label="marketing" title="Marketing">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                </a>
                                <a href="{{ route('admin.analytics.hotel', $hotel) }}" class="table__btn" aria-label="estadísticas" title="Estadísticas">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3v18h18"/><path d="M7 15l3-4 3 2 4-6"/></svg>
                                </a>
                                <a href="{{ route('admin.hotels.edit', $hotel) }}" class="table__btn" aria-label="editar" title="Editar">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($hotels->hasPages())
            <div class="pagination-wrap">
                {{ $hotels->links() }}
            </div>
        @endif
    @endif
@endsection
