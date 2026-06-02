@extends('hotel.layouts.app', [
    'title' => __('panel.inv_page_title'),
    'currentRoute' => 'invoices',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.billing.index') }}" class="topbar__back">← {{ __('panel.inv_back_subscription') }}</a>
            <h1>{{ __('panel.inv_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.inv_subtitle') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if($invoices->isEmpty())
        <div class="panel panel--empty">
            <p>{{ __('panel.inv_empty') }}</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('panel.inv_col_number') }}</th>
                        <th>{{ __('panel.inv_col_date') }}</th>
                        <th>{{ __('panel.inv_col_concept') }}</th>
                        <th class="text-right">{{ __('panel.inv_col_total') }}</th>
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
                                    {{ __('panel.inv_concept_plan', ['plan' => ucfirst($invoice->plan)]) }}
                                    @if($invoice->period_label)<br><small style="color:var(--mute)">{{ $invoice->period_label }}</small>@endif
                                @elseif($invoice->concept === 'recovery')
                                    {{ __('panel.inv_concept_recovery') }}
                                @else
                                    {{ $invoice->period_label ?? '—' }}
                                @endif
                            </td>
                            <td class="text-right">
                                <strong>{{ number_format($invoice->total(), 2, ',', '.') }} €</strong>
                                @if($invoice->tax_regime === 'eu_reverse')
                                    <br><small style="color:var(--mute)">{{ __('panel.inv_vat_exempt_vies') }}</small>
                                @elseif($invoice->tax_regime === 'export')
                                    <br><small style="color:var(--mute)">{{ __('panel.inv_export') }}</small>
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
