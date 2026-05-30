@extends('admin.layouts.app', ['title' => 'Suscripciones', 'currentRoute' => 'subscriptions'])

@section('topbar')
    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
        <div>
            <span class="eyebrow">Facturación</span>
            <h1>Suscripciones</h1>
            <p class="topbar__sub">Stripe es la fuente de verdad. Los cambios aquí se sincronizan via webhook.</p>
        </div>
        <a href="{{ route('admin.invoices.index') }}" class="btn btn--secondary">Ver facturas →</a>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))<div class="flash flash--success">{{ session('flash_success') }}</div>@endif
    @if($errors->any())<div class="flash flash--error">{{ $errors->first() }}</div>@endif

    @php
        // Etiqueta de estado en español y color asociado para badges.
        // Si tiene canceled_at y sigue active/trialing → "Cancela el dd/mm" (ocre).
        // Si current_period_end ya pasó y está cancelada → "Cancelado" (gris).
        $estadoLabel = function ($s) {
            $today = now();
            if ($s->canceled_at) {
                // Cancelación pendiente: aun no llego al fin de periodo.
                if (in_array($s->estado, ['active', 'trialing']) && $s->current_period_end && $s->current_period_end->isFuture()) {
                    return ['Cancela el '.$s->current_period_end->format('d/m'), '#c98a00'];
                }
                return ['Cancelado', '#6b7785'];
            }
            return match ($s->estado) {
                'active'     => ['Activo', '#2d6a3f'],
                'trialing'   => ['En prueba', '#c9a84c'],
                'past_due'   => ['Pago atrasado', '#d92d20'],
                'canceled'   => ['Cancelado', '#6b7785'],
                'unpaid'     => ['Sin pagar', '#d92d20'],
                'incomplete' => ['Incompleta', '#6b7785'],
                default      => [ucfirst($s->estado), '#6b7785'],
            };
        };

        // Etiquetas en español para el filtro.
        $estadoFilterLabels = [
            'active' => 'Activo',
            'trialing' => 'En prueba',
            'past_due' => 'Pago atrasado',
            'canceled' => 'Cancelado',
            'unpaid' => 'Sin pagar',
            'incomplete' => 'Incompleta',
        ];
    @endphp

    <div class="kpis">
        <div class="kpi kpi--accent">
            <span class="kpi__label">MRR</span>
            <span class="kpi__value"><strong>{{ number_format($stats['mrr'], 0, ',', '.') }}€</strong></span>
            <span class="kpi__hint">Activas + en prueba</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">Activas</span>
            <span class="kpi__value">{{ $stats['active'] }}</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">En prueba</span>
            <span class="kpi__value">{{ $stats['trialing'] }}</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">Pago atrasado</span>
            <span class="kpi__value" style="color:{{ $stats['past_due'] > 0 ? '#d92d20' : 'inherit' }}">{{ $stats['past_due'] }}</span>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="filters">
        <div class="filters__search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Buscar por nombre de hotel..." autocomplete="off">
        </div>
        <div class="filters__group">
            <label for="f-estado">Estado</label>
            <select name="estado" id="f-estado">
                <option value="">Todos</option>
                @foreach($estados as $e)
                    <option value="{{ $e }}" @selected($filters['estado'] === $e)>{{ $estadoFilterLabels[$e] ?? ucfirst($e) }}</option>
                @endforeach
            </select>
        </div>
        <div class="filters__group">
            <label for="f-plan">Plan</label>
            <select name="plan" id="f-plan">
                <option value="">Todos</option>
                <option value="basic" @selected($filters['plan'] === 'basic')>Básico</option>
                <option value="premium" @selected($filters['plan'] === 'premium')>Premium</option>
            </select>
        </div>
        <button type="submit" class="btn btn--secondary">Filtrar</button>
        @if($filters['q'] || $filters['estado'] || $filters['plan'])
            <a href="{{ route('admin.subscriptions.index') }}" class="filters__clear">Limpiar</a>
        @endif
    </form>

    @if($subs->isEmpty())
        <div class="panel panel--empty"><p>No hay suscripciones que mostrar.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr>
                    <th>Hotel</th><th>Plan</th><th>Frecuencia</th><th>Estado</th>
                    <th>Renueva</th><th>Cancelada</th>
                    <th class="table__actions" aria-label="acciones"></th>
                </tr></thead>
                <tbody>
                    @foreach($subs as $s)
                        @php [$estadoTxt, $estadoColor] = $estadoLabel($s); @endphp
                        <tr>
                            <td>
                                <a href="{{ route('admin.hotels.edit', $s->hotel) }}" class="table__name">{{ $s->hotel->nombre ?? '—' }}</a>
                                @if($s->hotel?->dominio_custom || $s->hotel?->dominio_demo)
                                    <small style="display:block;color:var(--ink-soft);margin-top:2px">{{ $s->hotel->dominio_custom ?: $s->hotel->dominio_demo }}</small>
                                @endif
                            </td>
                            <td><span class="badge badge--plan">{{ ucfirst($s->plan) }}</span></td>
                            <td>{{ $s->plan_interval === 'yearly' ? 'Anual' : 'Mensual' }}</td>
                            <td><span style="background:{{ $estadoColor }}1a;color:{{ $estadoColor }};border-radius:999px;padding:3px 10px;font-weight:600;font-size:.78rem;white-space:nowrap">{{ $estadoTxt }}</span></td>
                            <td>
                                {{-- Si está cancelada (pendiente o ya consumada), Renueva queda en guion --}}
                                @if($s->canceled_at)
                                    —
                                @else
                                    {{ $s->current_period_end?->format('d/m/Y') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if($s->canceled_at)
                                    <span style="color:#d92d20;font-weight:600">{{ $s->canceled_at->format('d/m/Y') }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="table__actions">
                                @if(in_array($s->estado, ['active','trialing','past_due']) && ! $s->canceled_at)
                                    <form method="POST" action="{{ route('admin.subscriptions.cancel', $s) }}" style="display:inline" onsubmit="var v=prompt('Escribe CANCELAR para confirmar la cancelación al final del periodo:'); if(v!=='CANCELAR'){return false;} this.querySelector('[name=confirmation]').value=v; return true;">
                                        @csrf
                                        <input type="hidden" name="confirmation" value="">
                                        <button type="submit" class="btn btn--secondary" style="padding:.4rem .8rem;font-size:.78rem;color:#d92d20">Cancelar</button>
                                    </form>
                                @elseif($s->canceled_at && in_array($s->estado, ['active','trialing']))
                                    <form method="POST" action="{{ route('admin.subscriptions.reactivate', $s) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn--secondary" style="padding:.4rem .8rem;font-size:.78rem">Reactivar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($subs->hasPages())<div class="pagination-wrap">{{ $subs->links() }}</div>@endif
    @endif
@endsection
