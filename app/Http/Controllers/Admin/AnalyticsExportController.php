<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Services\Analytics\AnalyticsReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Exporta los reports de analytics a CSV (UTF-8 con BOM para Excel-friendly).
 *
 * Scopes:
 *   - ranking     : ranking de todos los hoteles (admin global)
 *   - hotel       : evolución diaria de un hotel concreto (admin drill-down o panel)
 *   - marketing   : evolución diaria de roomlyz.com
 */
class AnalyticsExportController extends Controller
{
    public function __construct(private AnalyticsReportService $reports)
    {
    }

    public function __invoke(Request $request): StreamedResponse
    {
        $request->validate([
            'scope' => ['required', Rule::in(['ranking', 'hotel', 'marketing'])],
            'range' => ['nullable', Rule::in([7, 30, 90, 365])],
            'hotel' => ['nullable', 'integer', 'exists:hotels,id'],
        ]);

        $range = (int) $request->input('range', 30);
        $end = Carbon::today();
        $start = $end->copy()->subDays($range - 1);
        $scope = $request->input('scope');

        return match ($scope) {
            'ranking'   => $this->exportRanking($start, $end),
            'hotel'     => $this->exportHotelSeries(
                Hotel::findOrFail((int) $request->input('hotel')),
                $start, $end,
            ),
            'marketing' => $this->exportMarketingSeries($start, $end),
        };
    }

    private function exportRanking(Carbon $start, Carbon $end): StreamedResponse
    {
        $filename = 'roomlyz-ranking-hoteles_'.$start->toDateString().'_a_'.$end->toDateString().'.csv';
        $ranking = $this->reports->hotelsRanking($start, $end, 500);

        return $this->stream($filename, function ($out) use ($ranking) {
            // BOM UTF-8 para que Excel reconozca acentos
            fwrite($out, "\xEF\xBB\xBF");
            $this->writeRow($out, ['#', 'Hotel', 'Dominio', 'Visitas', 'Únicos', 'Clics Booking', 'Conversión %']);
            foreach ($ranking as $i => $row) {
                $this->writeRow($out, [
                    $i + 1,
                    $row['nombre'],
                    $row['domain'] ?? '',
                    $row['pageviews'],
                    $row['uniques'],
                    $row['booking_clicks'],
                    $row['conversion'],
                ]);
            }
        });
    }

    private function exportHotelSeries(Hotel $hotel, Carbon $start, Carbon $end): StreamedResponse
    {
        $filename = 'roomlyz-stats-'.$hotel->slug.'_'.$start->toDateString().'_a_'.$end->toDateString().'.csv';
        $series = $this->reports->timeSeries($hotel->id, $start, $end);
        $totals = $this->reports->totals($hotel->id, $start, $end);

        return $this->stream($filename, function ($out) use ($series, $totals, $hotel) {
            fwrite($out, "\xEF\xBB\xBF");
            fwrite($out, "Hotel: {$hotel->nombre}\n\n");

            $this->writeRow($out, ['Fecha', 'Visitas', 'Únicos', 'Clics Booking']);
            foreach ($series as $row) {
                $this->writeRow($out, [
                    $row['date'],
                    $row['pageviews'],
                    $row['uniques'],
                    $row['booking_clicks'],
                ]);
            }

            fwrite($out, "\n");
            $this->writeRow($out, ['TOTAL', $totals['pageviews'], $totals['uniques'], $totals['booking_clicks']]);

            fwrite($out, "\n");
            $this->writeRow($out, ['Clic Teléfono', $totals['phone_clicks']]);
            $this->writeRow($out, ['Clic Email', $totals['email_clicks']]);
            $this->writeRow($out, ['Clic WhatsApp', $totals['whatsapp_clicks']]);
        });
    }

    private function exportMarketingSeries(Carbon $start, Carbon $end): StreamedResponse
    {
        $filename = 'roomlyz-stats-marketing_'.$start->toDateString().'_a_'.$end->toDateString().'.csv';
        $series = $this->reports->timeSeries(null, $start, $end);
        $totals = $this->reports->totals(null, $start, $end);

        return $this->stream($filename, function ($out) use ($series, $totals) {
            fwrite($out, "\xEF\xBB\xBF");
            fwrite($out, "Marketing: roomlyz.com\n\n");

            $this->writeRow($out, ['Fecha', 'Visitas', 'Únicos']);
            foreach ($series as $row) {
                $this->writeRow($out, [$row['date'], $row['pageviews'], $row['uniques']]);
            }
            fwrite($out, "\n");
            $this->writeRow($out, ['TOTAL', $totals['pageviews'], $totals['uniques']]);
        });
    }

    private function stream(string $filename, \Closure $writer): StreamedResponse
    {
        return new StreamedResponse(function () use ($writer) {
            $out = fopen('php://output', 'w');
            $writer($out);
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    private function writeRow($out, array $row): void
    {
        // Usamos ; como separador (más amigable para Excel español)
        fputcsv($out, $row, ';', '"', '\\');
    }
}
