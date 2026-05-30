<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Invoice extends Model
{
    protected $fillable = [
        'uuid',
        'number',
        'year',
        'seq',
        'hotel_id',
        'concept',
        'plan',
        'period_label',
        'period_start',
        'period_end',
        'subtotal_cents',
        'tax_cents',
        'total_cents',
        'currency',
        'tax_regime',
        'tax_rate_percent',
        'billing_name',
        'billing_address',
        'billing_city',
        'billing_postal_code',
        'billing_country',
        'billing_vat',
        'issuer_name',
        'issuer_legal_name',
        'issuer_address',
        'issuer_street',
        'issuer_postal_code',
        'issuer_city',
        'issuer_province',
        'issuer_country',
        'issuer_vat',
        'issuer_email',
        'plan_interval',
        'stripe_payment_intent_id',
        'stripe_invoice_id',
        'status',
        'issued_at',
        'paid_at',
        'pdf_path',
    ];

    protected $casts = [
        'billing_name' => 'encrypted',
        'billing_address' => 'encrypted',
        'period_start' => 'date',
        'period_end' => 'date',
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice) {
            if (empty($invoice->uuid)) {
                $invoice->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function subtotal(): float
    {
        return $this->subtotal_cents / 100;
    }

    public function tax(): float
    {
        return $this->tax_cents / 100;
    }

    public function total(): float
    {
        return $this->total_cents / 100;
    }
}
