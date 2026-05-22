<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $hotel = $request->attributes->get('hotel');

        $invoices = Invoice::query()
            ->where('hotel_id', $hotel->id)
            ->orderByDesc('issued_at')
            ->paginate(20);

        return view('hotel.invoices.index', [
            'hotel' => $hotel,
            'invoices' => $invoices,
        ]);
    }

    /**
     * Descarga el PDF. Verifica que la factura pertenece al hotel del usuario logueado
     * para evitar IDOR.
     */
    public function download(Request $request, Invoice $invoice): StreamedResponse
    {
        $hotel = $request->attributes->get('hotel');

        // SEGURIDAD: la factura solo puede descargarla el dueño del hotel asociado.
        abort_unless((int) $invoice->hotel_id === (int) $hotel->id, 403);

        if (! $invoice->pdf_path || ! Storage::disk('local')->exists($invoice->pdf_path)) {
            abort(404, 'PDF de factura no disponible.');
        }

        AuditService::log(
            accion: 'invoice.download',
            hotelId: $hotel->id,
            datosNuevos: ['number' => $invoice->number],
        );

        return Storage::disk('local')->download(
            $invoice->pdf_path,
            'factura-'.$invoice->number.'.pdf'
        );
    }
}
