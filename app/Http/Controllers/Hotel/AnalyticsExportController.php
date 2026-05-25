<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Services\Analytics\AnalyticsReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Export del cliente del hotel — solo de SU hotel (resuelto por auth).
 * El controller delega la lógica del CSV al ExportController del admin para no duplicar.
 */
class AnalyticsExportController extends Controller
{
    public function __construct(private AnalyticsReportService $reports)
    {
    }

    public function __invoke(Request $request): StreamedResponse
    {
        $hotel = $request->user('hotel')->hotel;

        $request->validate([
            'range' => ['nullable', Rule::in([7, 30, 90, 365])],
        ]);

        $range = (int) $request->input('range', 30);
        $end = Carbon::today();
        $start = $end->copy()->subDays($range - 1);

        $filename = 'estadisticas_'.$hotel->slug.'_'.$start->toDateString().'_a_'.$end->toDateString().'.csv';
        $series = $this->reports->timeSeries($hotel->id, $start, $end);
        $totals = $this->reports->totals($hotel->id, $start, $end);
        $topCountries = $this->reports->topCountries($hotel->id, $start, $end, 50);
        $topReferrers = $this->reports->topReferrers($hotel->id, $start, $end, 50);

        return new StreamedResponse(function () use ($hotel, $series, $totals, $topCountries, $topReferrers) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8

            fwrite($out, "Estadísticas · {$hotel->nombre}\n\n");

            // Evolución diaria
            fputcsv($out, ['Fecha', 'Visitas', 'Únicos', 'Clics Booking'], ';', '"', '\\');
            foreach ($series as $row) {
                fputcsv($out, [$row['date'], $row['pageviews'], $row['uniques'], $row['booking_clicks']], ';', '"', '\\');
            }

            // Totales
            fwrite($out, "\n");
            fputcsv($out, ['TOTAL VISITAS', $totals['pageviews']], ';', '"', '\\');
            fputcsv($out, ['TOTAL ÚNICOS', $totals['uniques']], ';', '"', '\\');
            fputcsv($out, ['TOTAL CLICS BOOKING', $totals['booking_clicks']], ';', '"', '\\');
            fputcsv($out, ['CLICS TELÉFONO', $totals['phone_clicks']], ';', '"', '\\');
            fputcsv($out, ['CLICS EMAIL', $totals['email_clicks']], ';', '"', '\\');
            fputcsv($out, ['CLICS WHATSAPP', $totals['whatsapp_clicks']], ';', '"', '\\');

            // Top países
            fwrite($out, "\n");
            fputcsv($out, ['Top países', 'Visitas'], ';', '"', '\\');
            foreach ($topCountries as $c) {
                fputcsv($out, [$c['code'], $c['visits']], ';', '"', '\\');
            }

            // Top referrers
            fwrite($out, "\n");
            fputcsv($out, ['Procedencia', 'Tipo', 'Visitas'], ';', '"', '\\');
            foreach ($topReferrers as $r) {
                fputcsv($out, [$r['host'], $r['type'], $r['visits']], ';', '"', '\\');
            }

            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }
}
