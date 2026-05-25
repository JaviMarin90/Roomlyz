<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Models\Invoice;
use App\Models\Subscription;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * GDPR — derechos del propietario sobre sus datos:
 *  - Exportar todos sus datos en JSON
 *  - Solicitar borrado de cuenta (soft delete con periodo de gracia 90 días)
 */
class GdprController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user('hotel');
        return view('hotel.gdpr.show', [
            'user' => $user,
            'hotel' => $user->hotel,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        return new StreamedResponse(function () use ($user, $hotel) {
            $out = fopen('php://output', 'w');

            $data = [
                'export_date' => now()->toIso8601String(),
                'export_for' => 'GDPR article 20 (right to data portability)',
                'user' => [
                    'uuid' => $user->uuid,
                    'nombre' => $user->nombre,
                    'email' => $user->email,
                    'idioma_panel' => $user->idioma_panel,
                    'created_at' => $user->created_at?->toIso8601String(),
                    'ultimo_login' => $user->ultimo_login?->toIso8601String(),
                ],
                'hotel' => [
                    'uuid' => $hotel->uuid,
                    'slug' => $hotel->slug,
                    'nombre' => $hotel->nombre,
                    'property_type' => $hotel->property_type,
                    'dominio_demo' => $hotel->dominio_demo,
                    'dominio_custom' => $hotel->dominio_custom,
                    'estado' => $hotel->estado,
                    'plan_activo' => $hotel->plan_activo,
                    'idioma_default' => $hotel->idioma_default,
                    'languages_enabled' => $hotel->languages_enabled,
                    'capacity' => $hotel->capacity,
                    'bedrooms' => $hotel->bedrooms,
                    'beds' => $hotel->beds,
                    'bathrooms' => $hotel->bathrooms,
                    'billing' => [
                        'name' => $hotel->billing_name,
                        'address' => $hotel->billing_address,
                        'city' => $hotel->billing_city,
                        'postal_code' => $hotel->billing_postal_code,
                        'country' => $hotel->billing_country,
                        'vat' => $hotel->billing_vat,
                    ],
                ],
                'subscriptions' => Subscription::where('hotel_id', $hotel->id)->get()->toArray(),
                'invoices' => Invoice::where('hotel_id', $hotel->id)->select(['number', 'concept', 'plan', 'period_label', 'subtotal_cents', 'tax_cents', 'total_cents', 'currency', 'issued_at'])->get()->toArray(),
                'contents' => \App\Models\HotelContent::where('hotel_id', $hotel->id)->get()->toArray(),
                'rooms' => $hotel->rooms()->with('translations')->get()->toArray(),
                'amenities' => $hotel->amenities()->pluck('slug')->toArray(),
                'analytics_summary' => [
                    'total_pageviews' => AnalyticsEvent::where('hotel_id', $hotel->id)->where('event_type', 'pageview')->count(),
                    'note' => 'Detalle de eventos disponibles bajo solicitud explícita (alta volumetría)',
                ],
            ];

            fwrite($out, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            fclose($out);
        }, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="roomlyz-data-'.$hotel->slug.'-'.now()->format('Y-m-d').'.json"',
        ]);
    }

    public function requestDeletion(Request $request)
    {
        $user = $request->user('hotel');

        $data = $request->validate([
            'confirmation' => ['required', 'in:BORRAR,DELETE,LÖSCHEN,SUPPRIMER,ELIMINA,VERWIJDEREN,APAGAR'],
            'password' => ['required', 'string'],
        ]);

        if (! \Illuminate\Support\Facades\Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => __('panel.current_password_wrong')]);
        }

        // Marcamos al usuario como pendiente de borrado y lo desactivamos
        $user->update([
            'activo' => false,
            'deletion_requested_at' => now(),
        ]);

        AuditService::log('user.deletion.requested', $user->hotel_id);

        // Logout
        \Illuminate\Support\Facades\Auth::guard('hotel')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('hotel.login')
            ->with('flash_success', __('panel.gdpr_delete_requested'));
    }
}
