@extends('hotel.layouts.app', [
    'title' => 'Facturas · Roomlyz',
    'currentRoute' => 'invoices',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.billing.index') }}" class="topbar__back">← Suscripción</a>
            <h1>Tus facturas</h1>
            <p class="topbar__sub">Descarga aquí las facturas en PDF de tus pagos.</p>
        </div>
    </div>
@endsection

@section('content')
    @if($invoices->isEmpty())
        <div class="panel panel--empty">
            <p>Aún no tienes facturas. Cuando hagas tu primer pago, aparecerá aquí.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Fecha</th>
                        <th>Concepto</th>
                        <th class="text-right">Total</th>
                        <th class="table__actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                        <tr>
                            <td>
                                <span class="audit-action">{{ $invoice->number }}</span>
                            </td>
                            <td class="table__date">{{ $invoice->issued_at?->format('d/m/Y') }}</td>
                            <td>
                                @if($invoice->concept === 'subscription')
                                    Plan {{ ucfirst($invoice->plan) }}
                                    @if($invoice->period_label)<br><small style="color:var(--mute)">{{ $invoice->period_label }}</small>@endif
                                @elseif($invoice->concept === 'recovery')
                                    Recuperación de dominio
                                @else
                                    {{ $invoice->period_label ?? '—' }}
                                @endif
                            </td>
                            <td class="text-right">
                                <strong>{{ number_format($invoice->total(), 2, ',', '.') }} €</strong>
                                @if($invoice->tax_regime === 'eu_reverse')
                                    <br><small style="color:var(--mute)">IVA exento (VIES)</small>
                                @elseif($invoice->tax_regime === 'export')
                                    <br><small style="color:var(--mute)">Exportación</small>
                                @endif
                            </td>
                            <td class="table__actions">
                                <a href="{{ route('hotel.invoices.download', $invoice) }}" class="btn btn--secondary" style="padding:0.5rem 0.85rem;font-size:0.8rem">
                                    PDF ↓
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="pagination-wrap">{{ $invoices->links() }}</div>
        @endif
    @endif
@endsection
