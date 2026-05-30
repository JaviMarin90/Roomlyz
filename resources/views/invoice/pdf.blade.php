<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura {{ $invoice->number }}</title>
    <style>
        @page { margin: 24mm 18mm; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            color: #1f1f1f;
            line-height: 1.5;
            margin: 0;
        }
        h1, h2, h3 { margin: 0; font-weight: 700; }
        .header { display: table; width: 100%; margin-bottom: 28pt; }
        .header__brand { display: table-cell; width: 55%; vertical-align: top; }
        .header__meta  { display: table-cell; width: 45%; vertical-align: top; text-align: right; }
        .brand-name { font-size: 18pt; color: #a04420; letter-spacing: -0.5pt; }
        .brand-tagline { color: #6f6a5e; font-size: 9pt; margin-top: 3pt; }
        .invoice-title { font-size: 14pt; color: #1f1f1f; letter-spacing: 1pt; text-transform: uppercase; }
        .invoice-number { font-family: 'DejaVu Sans Mono', monospace; font-size: 12pt; color: #a04420; margin-top: 3pt; }
        .invoice-date { color: #6f6a5e; font-size: 9pt; margin-top: 6pt; }

        .parties { display: table; width: 100%; margin-bottom: 22pt; }
        .party { display: table-cell; width: 50%; vertical-align: top; padding-right: 14pt; }
        .party h3 {
            font-size: 8pt; text-transform: uppercase; letter-spacing: 1pt;
            color: #6f6a5e; font-weight: 700; margin-bottom: 6pt;
            padding-bottom: 4pt; border-bottom: 1pt solid #c9bea3;
        }
        .party strong { display: block; color: #1f1f1f; font-size: 11pt; margin-bottom: 3pt; }
        .party p { margin: 0; color: #2b2b2b; font-size: 9.5pt; }
        .party .vat { color: #6f6a5e; font-size: 9pt; margin-top: 4pt; }

        table.lines {
            width: 100%; border-collapse: collapse;
            margin-bottom: 16pt;
        }
        table.lines thead th {
            text-align: left;
            font-size: 8pt; text-transform: uppercase; letter-spacing: 1pt;
            color: #6f6a5e; font-weight: 700;
            padding: 8pt 4pt;
            border-bottom: 1.5pt solid #c9bea3;
        }
        table.lines tbody td {
            padding: 10pt 4pt;
            border-bottom: 0.5pt solid #e1d9c5;
            vertical-align: top;
        }
        .text-right { text-align: right; }
        .desc strong { color: #1f1f1f; }
        .desc span { color: #6f6a5e; display: block; font-size: 9pt; margin-top: 2pt; }

        .totals { width: 100%; }
        .totals__inner {
            float: right;
            min-width: 240pt;
            margin-top: 4pt;
        }
        .totals table { width: 100%; border-collapse: collapse; }
        .totals td { padding: 4pt 6pt; font-size: 10pt; }
        .totals .label { color: #6f6a5e; text-align: right; }
        .totals .value { text-align: right; font-family: 'DejaVu Sans Mono', monospace; }
        .totals .total .label,
        .totals .total .value {
            font-weight: 700; font-size: 12pt;
            color: #a04420;
            border-top: 1.5pt solid #c9bea3;
            padding-top: 8pt;
        }

        .regime-note {
            clear: both;
            margin-top: 28pt;
            padding: 10pt 12pt;
            background: #faf6ee;
            border-left: 3pt solid #c8a04a;
            font-size: 9pt;
            color: #2b2b2b;
            line-height: 1.6;
        }

        .footer {
            position: fixed;
            bottom: -8mm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8pt;
            color: #6f6a5e;
            border-top: 0.5pt solid #e1d9c5;
            padding-top: 6pt;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="header__brand">
            @php $logoPath = public_path('img/logo.png'); @endphp
            @if(file_exists($logoPath))
                <img src="{{ $logoPath }}" alt="{{ $invoice->issuer_name }}" style="height:46pt;max-width:200pt;display:block;margin-bottom:6pt">
            @else
                <div class="brand-name">{{ $invoice->issuer_name }}</div>
            @endif
            <div class="brand-tagline">Webs profesionales para hoteles</div>
        </div>
        <div class="header__meta">
            <div class="invoice-title">Factura</div>
            <div class="invoice-number">{{ $invoice->number }}</div>
            <div class="invoice-date">Fecha: {{ $invoice->issued_at->format('d/m/Y') }}</div>
        </div>
    </div>

    <div class="parties">
        <div class="party">
            <h3>Emisor</h3>
            <strong>{{ $invoice->issuer_name }}</strong>
            @if($invoice->issuer_legal_name)
                <p>{{ $invoice->issuer_legal_name }}</p>
            @endif
            @if($invoice->issuer_street)
                <p>{{ $invoice->issuer_street }}</p>
            @elseif($invoice->issuer_address)
                <p>{{ $invoice->issuer_address }}</p>
            @endif
            @php
                $cityLine = trim(implode(' ', array_filter([
                    $invoice->issuer_postal_code,
                    $invoice->issuer_city,
                ])));
                if ($invoice->issuer_province) {
                    $cityLine .= ($cityLine ? ' (' : '(').$invoice->issuer_province.')';
                }
            @endphp
            @if($cityLine)<p>{{ $cityLine }}</p>@endif
            @if($invoice->issuer_country)<p>{{ $invoice->issuer_country }}</p>@endif
            @if($invoice->issuer_vat)<p class="vat">NIF / VAT: {{ $invoice->issuer_vat }}</p>@endif
            @if($invoice->issuer_email)<p class="vat">{{ $invoice->issuer_email }}</p>@endif
        </div>
        <div class="party">
            <h3>Cliente</h3>
            <strong>{{ $invoice->billing_name }}</strong>
            <p>{{ $invoice->billing_address }}</p>
            <p>{{ trim($invoice->billing_postal_code.' '.$invoice->billing_city) }}</p>
            <p>{{ $invoice->billing_country }}</p>
            @if($invoice->billing_vat)
                <p class="vat">NIF / VAT: {{ $invoice->billing_vat }}</p>
            @endif
        </div>
    </div>

    <table class="lines">
        <thead>
            <tr>
                <th>Concepto</th>
                <th class="text-right">Base</th>
                <th class="text-right">IVA ({{ $invoice->tax_rate_percent }}%)</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="desc">
                    @if($invoice->concept === 'subscription')
                        <strong>Suscripción Roomlyz · Plan {{ ucfirst($invoice->plan) }}</strong>
                        @php
                            $intervalLabel = match ($invoice->plan_interval) {
                                'yearly' => 'PLAN ANUAL',
                                'monthly' => 'PLAN MENSUAL',
                                default => 'PLAN MENSUAL',
                            };
                        @endphp
                        <span>{{ $intervalLabel }}</span>
                        @if($invoice->period_start && $invoice->period_end)
                            @php
                                // Si Stripe nos devolvió el mismo dia inicio==fin (caso raro al
                                // emitir la primera factura de inmediato), calculamos el fin como
                                // inicio + 1 mes o + 1 año según el intervalo del plan.
                                $start = $invoice->period_start;
                                $end = $invoice->period_end;
                                if ($start->equalTo($end)) {
                                    $end = $invoice->plan_interval === 'yearly'
                                        ? $start->copy()->addYear()
                                        : $start->copy()->addMonth();
                                }
                            @endphp
                            <span>{{ $start->format('d/m/Y') }} — {{ $end->format('d/m/Y') }}</span>
                        @endif
                    @elseif($invoice->concept === 'recovery')
                        <strong>Recuperación de dominio</strong>
                        <span>Pago único · Transferencia del dominio + tiempo invertido</span>
                    @else
                        <strong>{{ $invoice->period_label ?? 'Servicio Roomlyz' }}</strong>
                    @endif
                </td>
                <td class="text-right">{{ number_format($invoice->subtotal(), 2, ',', '.') }} €</td>
                <td class="text-right">{{ number_format($invoice->tax(), 2, ',', '.') }} €</td>
                <td class="text-right">{{ number_format($invoice->total(), 2, ',', '.') }} €</td>
            </tr>
        </tbody>
    </table>

    <div class="totals">
        <div class="totals__inner">
            <table>
                <tr>
                    <td class="label">Base imponible</td>
                    <td class="value">{{ number_format($invoice->subtotal(), 2, ',', '.') }} €</td>
                </tr>
                <tr>
                    <td class="label">IVA ({{ $invoice->tax_rate_percent }}%)</td>
                    <td class="value">{{ number_format($invoice->tax(), 2, ',', '.') }} €</td>
                </tr>
                <tr class="total">
                    <td class="label">Total</td>
                    <td class="value">{{ number_format($invoice->total(), 2, ',', '.') }} €</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="regime-note">
        @switch($invoice->tax_regime)
            @case('es_iva')
                Operación sujeta a IVA español al {{ $invoice->tax_rate_percent }}%. Factura emitida según Ley 37/1992 del IVA y Real Decreto 1619/2012.
                @break
            @case('eu_reverse')
                Operación intracomunitaria exenta de IVA por inversión del sujeto pasivo (art. 25 Ley 37/1992 / art. 196 Directiva 2006/112/CE). El cliente autoliquida el IVA en su país.
                @break
            @case('eu_no_vat')
                Operación intracomunitaria a particular sin VAT comunitario válido. IVA aplicado al tipo del país de origen.
                @break
            @case('export')
                Operación de exportación fuera de la UE — exenta de IVA conforme al art. 21 Ley 37/1992.
                @break
        @endswitch
    </div>

    <div class="rgpd-note" style="margin-top:24pt;padding:10pt 12pt;background:#f5f5f0;border-left:3pt solid #6f6a5e;font-size:8pt;color:#3a3a3a;line-height:1.55">
        De acuerdo con el derecho de información establecido en el artículo 12 del mismo RGPD y en base al artículo 11 de la LOPDGDD, se le facilita toda información sobre el tratamiento de sus datos personales en las siguientes URL: <strong>https://www.roomlyz.com/es/privacidad/</strong>
    </div>

    <div class="footer">
        Factura {{ $invoice->number }} · {{ $invoice->issuer_name }} · Pago procesado por Stripe el {{ $invoice->paid_at->format('d/m/Y H:i') }}
    </div>

</body>
</html>
