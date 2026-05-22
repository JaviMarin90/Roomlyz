<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Número correlativo legal (formato: RYZ-2026-00001)
            // Único + indexable para búsquedas rápidas.
            $table->string('number', 32)->unique();
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('seq'); // secuencia interna del año

            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();

            // Concepto de la factura
            $table->enum('concept', ['subscription', 'recovery', 'other'])->default('subscription');
            $table->string('plan', 16)->nullable(); // basic|premium|recovery
            $table->string('period_label', 60)->nullable(); // ej: "Mayo 2026" o "Pago único"
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();

            // Importes en céntimos para evitar imprecisión de float
            $table->unsignedInteger('subtotal_cents');    // base imponible
            $table->unsignedInteger('tax_cents');         // IVA (puede ser 0 si exento)
            $table->unsignedInteger('total_cents');       // total
            $table->string('currency', 3)->default('EUR');

            // Régimen fiscal aplicado
            $table->enum('tax_regime', [
                'es_iva',           // Cliente España: IVA 21% normal
                'eu_reverse',       // UE con VIES válido: inversión sujeto pasivo (exento)
                'eu_no_vat',        // UE sin VIES: IVA del país (gestionar con OSS — por ahora no aplicamos)
                'export',           // Fuera UE: exento
            ]);
            $table->unsignedTinyInteger('tax_rate_percent')->default(0); // 21 o 0

            // Snapshot de datos de facturación al momento del cobro
            // (NO referenciamos hoteles.billing_* directamente para que la factura quede
            //  inmutable aunque el hotel actualice sus datos después).
            $table->text('billing_name');           // encrypted
            $table->text('billing_address');        // encrypted
            $table->string('billing_city', 100);
            $table->string('billing_postal_code', 20);
            $table->string('billing_country', 2);
            $table->string('billing_vat', 32)->nullable();

            // Snapshot de datos de Roomlyz (también inmutable)
            $table->string('issuer_name', 150);
            $table->text('issuer_address');
            $table->string('issuer_country', 2);
            $table->string('issuer_vat', 32);

            // Stripe
            $table->string('stripe_payment_intent_id', 80)->nullable()->unique();
            $table->string('stripe_invoice_id', 80)->nullable()->unique();

            // Estado de la factura
            $table->enum('status', ['draft', 'paid', 'refunded', 'void'])->default('draft');
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            // Almacenamiento del PDF generado
            $table->string('pdf_path', 255)->nullable();

            $table->timestamps();

            $table->index('hotel_id');
            $table->index('issued_at');
            $table->index(['year', 'seq']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
