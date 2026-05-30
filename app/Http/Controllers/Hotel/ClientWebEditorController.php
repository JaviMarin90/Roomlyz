<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\AuditService;
use App\Services\DraftService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Editor de "Mi web" del panel del propietario.
 *
 * Diferencias clave con WebEditorController (admin):
 *   - El cliente solo ve UN idioma (su idioma_panel o idioma_default del hotel),
 *     no las pestañas multi-idioma.
 *   - El cliente NO publica al momento: cada save crea un ContentDraft pendiente
 *     que el admin tiene que aprobar desde /cambios-pendientes.
 *   - Las secciones premium están bloqueadas con candado si el hotel es basic.
 *   - Sin botón IA de descripción (solo el admin tiene acceso para no quemar tokens).
 *   - El plan que se edita es el PLAN ACTUAL del hotel (basic o premium). Si el hotel
 *     está en demo, edita el premium (que es lo que se le enseña).
 */
class ClientWebEditorController extends Controller
{
    public function __construct(private DraftService $drafts)
    {
    }

    public function show(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $plan = $this->planForHotel($hotel);
        $locale = $hotel->idioma_default ?? 'es';

        $content = HotelContent::firstOrNew(
            ['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $locale]
        );

        // Pendientes propios del cliente: si tiene cambios en revisión, los mostramos.
        $pendingDrafts = \App\Models\ContentDraft::where('hotel_id', $hotel->id)
            ->where('status', 'pending')
            ->count();

        return view('hotel.web.edit', [
            'user' => $user,
            'hotel' => $hotel,
            'plan' => $plan,
            'locale' => $locale,
            'content' => $content,
            'pendingDrafts' => $pendingDrafts,
            'isBasic' => $plan === 'basic',
            'isPremium' => $plan === 'premium',
            'isDemo' => $hotel->estado === 'demo',
        ]);
    }

    /**
     * El cliente envía el formulario. En lugar de aplicar los cambios al instante,
     * los guardamos como ContentDraft pendiente. El admin los revisa en
     * /cambios-pendientes y los aprueba o rechaza.
     */
    public function save(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;
        $plan = $this->planForHotel($hotel);
        $locale = $hotel->idioma_default ?? 'es';

        $data = $request->validate([
            // Hero
            'hero_titulo' => ['nullable', 'string', 'max:200'],
            'hero_subtitulo' => ['nullable', 'string', 'max:300'],

            // Descripción (HTML del editor)
            'descripcion' => ['nullable', 'string', 'max:30000'],

            // Contacto del hotel (datos en el modelo Hotel, no en HotelContent)
            'telefono' => ['nullable', 'string', 'max:40'],
            'email_contacto' => ['nullable', 'email:rfc', 'max:191'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_x' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],

            // Idiomas
            'idioma_default' => ['nullable', 'string', 'size:2'],
            'second_language' => ['nullable', 'string', 'size:2'],

            // Botón de reserva
            'reservation_platform' => ['nullable', Rule::in(['booking', 'airbnb', 'hotelescom', 'expedia', 'vrbo', 'direct', 'other'])],
            'reservation_url' => ['nullable', 'url', 'max:500'],
            'reservation_button_text' => ['nullable', 'string', 'max:80'],
        ]);

        $changesCreated = 0;

        // 1) Cambios sobre el HotelContent (textos)
        $contentPayload = array_filter([
            'hero_titulo' => $data['hero_titulo'] ?? null,
            'hero_subtitulo' => $data['hero_subtitulo'] ?? null,
            'descripcion' => $data['descripcion'] ?? null,
        ], fn ($v) => $v !== null);

        if (! empty($contentPayload)) {
            $draft = $this->drafts->proposeHotelContent($hotel, $plan, $locale, $contentPayload, $user);
            if ($draft) $changesCreated++;
        }

        // 2) Cambios sobre datos del Hotel (contacto + redes + idioma + botón reserva)
        $hotelPayload = array_filter([
            'telefono' => $data['telefono'] ?? null,
            'email_contacto' => $data['email_contacto'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'social_facebook' => $data['social_facebook'] ?? null,
            'social_instagram' => $data['social_instagram'] ?? null,
            'social_x' => $data['social_x'] ?? null,
            'social_tiktok' => $data['social_tiktok'] ?? null,
            'idioma_default' => $data['idioma_default'] ?? null,
            'reservation_platform' => $data['reservation_platform'] ?? null,
            'reservation_url' => $data['reservation_url'] ?? null,
            'reservation_button_text' => $data['reservation_button_text'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        if (! empty($hotelPayload)) {
            $current = $hotel->only(array_keys($hotelPayload));
            if ($current != $hotelPayload) {
                \App\Models\ContentDraft::create([
                    'hotel_id' => $hotel->id,
                    'proposed_by_user_id' => $user->id,
                    'subject_type' => 'hotel',
                    'subject_id' => $hotel->id,
                    'action' => 'update',
                    'payload_json' => $hotelPayload,
                    'previous_json' => $current,
                    'status' => 'pending',
                ]);
                $changesCreated++;
            }
        }

        AuditService::log('client.web.submitted', $hotel->id, datosNuevos: [
            'changes' => $changesCreated,
            'plan' => $plan,
        ]);

        $msg = $changesCreated > 0
            ? '✓ Cambios enviados a revisión. Un administrador los aprobará en menos de 24 horas y te avisaremos por email cuando estén online.'
            : 'No se detectaron cambios que enviar.';

        return redirect()->route('hotel.mi-web')->with('flash_success', $msg);
    }

    /**
     * Plan que se edita: el plan_activo del hotel, o premium si está en demo
     * (al demo le enseñamos la premium como ancla para que decida pagar).
     */
    private function planForHotel(Hotel $hotel): string
    {
        if (in_array($hotel->plan_activo, ['basic', 'premium'], true)) {
            return $hotel->plan_activo;
        }
        return 'premium';
    }
}
