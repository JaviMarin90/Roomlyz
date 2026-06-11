@extends('admin.layouts.app', ['title' => 'Facturas', 'currentRoute' => 'subscriptions'])

@section('topbar')
    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
        <div>
            <span class="eyebrow">Facturación</span>
            <h1>Facturas</h1>
            <p class="topbar__sub">Generadas automáticamente al recibir cada pago vía webhook de Stripe.</p>
        </div>
        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn--secondary">← Suscripciones</a>
    </div>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.invoices.index') }}" class="filters">
        <div class="filters__search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Buscar por número o hotel..." autocomplete="off">
        </div>
        <div class="filters__group">
            <label for="f-concept">Concepto</label>
            <select name="concept" id="f-concept">
                <option value="">Todos</option>
                <option value="subscription" @selected($filters['concept'] === 'subscription')>Suscripción</option>
                <option value="recovery" @selected($filters['concept'] === 'recovery')>Compra dominio</option>
                <option value="other" @selected($filters['concept'] === 'other')>Otros</option>
            </select>
        </div>
        <button type="submit" class="btn btn--secondary">Filtrar</button>
        @if($filters['q'] || $filters['concept'])<a href="{{ route('admin.invoices.index') }}" class="filters__clear">Limpiar</a>@endif
    </form>

    @if($invoices->isEmpty())
        <div class="panel panel--empty"><p>No hay facturas aún.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr>
                    <th>Número</th><th>Hotel</th><th>Concepto</th><th>Periodo</th>
                    <th class="text-right">Total</th><th>Fecha</th>
                    <th class="table__actions" aria-label="acciones"></th>
                </tr></thead>
                <tbody>
                    @foreach($invoices as $inv)
                        <tr>
                            <td><strong style="font-family:monospace;color:#0e3a5f">{{ $inv->number }}</strong></td>
                            <td>
                                @if($inv->hotel)
                                    <a href="{{ route('admin.hotels.edit', $inv->hotel) }}" class="table__name">{{ $inv->hotel->nombre }}</a>
                                @else
                                    <span style="color:var(--ink-soft)">— hotel borrado —</span>
                                @endif
                            </td>
                            <td>
                                @if($inv->concept === 'subscription')
                                    Suscripción <strong>{{ ucfirst($inv->plan) }}</strong>
                                @elseif($inv->concept === 'recovery')
                                    Compra dominio
                                @else
                                    {{ ucfirst($inv->concept) }}
                                @endif
                            </td>
                            <td>{{ $inv->period_label ?: '—' }}</td>
                            <td class="text-right"><strong>{{ number_format($inv->total(), 2, ',', '.') }} €</strong><br><small style="color:var(--ink-soft)">IVA {{ $inv->tax_rate_percent }}%</small></td>
                            <td>{{ $inv->issued_at?->format('d/m/Y') ?? '—' }}</td>
                            <td class="table__actions">
                                <div style="display:flex;gap:.4rem;justify-content:flex-end;flex-wrap:wrap">
                                    @if($inv->pdf_path)
                                        <a href="{{ route('admin.invoices.download', $inv) }}" class="btn btn--secondary" style="padding:.4rem .8rem;font-size:.78rem">⬇ PDF</a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.invoices.regenerate', $inv) }}" data-regen-form data-number="{{ $inv->number }}">
                                        @csrf
                                        <button type="submit" class="btn btn--secondary" style="padding:.4rem .8rem;font-size:.78rem" title="Recalcula con el IVA real de Stripe">↻ Regenerar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())<div class="pagination-wrap">{{ $invoices->links() }}</div>@endif
    @endif

    <script @nonce>
    (function () {
        // Confirmación antes de regenerar (CSP: sin onsubmit inline).
        document.querySelectorAll('[data-regen-form]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var n = form.getAttribute('data-number') || '';
                if (! confirm('¿Regenerar la factura ' + n + ' con el mismo número y los importes correctos? Toma el IVA real cobrado en Stripe.')) {
                    e.preventDefault();
                }
            });
        });
    })();
    </script>
@endsection
