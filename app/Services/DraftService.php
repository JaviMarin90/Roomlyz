<?php

namespace App\Services;

use App\Mail\DraftDecisionOwnerMail;
use App\Mail\DraftPendingAdminMail;
use App\Models\Admin;
use App\Models\ContentDraft;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Workflow de aprobación: el propietario propone cambios → se guardan como drafts
 * pendientes → admin (Javier) los aprueba o rechaza.
 *
 * Soporta cambios sobre:
 *   - hotel_content (textos por idioma de un plan)
 *   - hotel (datos básicos del hotel)
 *   - room_translation (textos de habitación por idioma)
 *
 * Si no hay cambios reales (payload idéntico al estado actual), no se crea draft.
 */
class DraftService
{
    public function __construct(
        private TranslationQueueService $translations,
    ) {
    }

    /**
     * Propone cambios sobre un HotelContent. Si no había contenido previo,
     * es una "create" implícita (subject_id puede ser 0).
     *
     * @return ContentDraft|null  null si el payload no cambia nada
     */
    public function proposeHotelContent(Hotel $hotel, string $plan, string $idioma, array $payload, ?User $user = null): ?ContentDraft
    {
        $current = HotelContent::where(['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $idioma])->first();
        $previous = $current ? $current->only(array_keys($payload)) : null;

        // Si no hay diferencias, no creamos draft
        if ($previous && $this->shallowEquals($previous, $payload)) {
            return null;
        }

        return ContentDraft::create([
            'hotel_id' => $hotel->id,
            'proposed_by_user_id' => $user?->id,
            'subject_type' => 'hotel_content',
            'subject_id' => $current?->id ?? 0,
            'action' => $current ? 'update' : 'create',
            'payload_json' => array_merge(['_plan' => $plan, '_idioma' => $idioma], $payload),
            'previous_json' => $previous,
            'status' => 'pending',
        ]);
    }

    public function proposeRoom(\App\Models\Hotel $hotel, ?\App\Models\Room $room, array $payload, ?User $user = null): ?ContentDraft
    {
        $previous = $room ? $room->only(array_keys($payload)) : null;
        if ($previous && $this->shallowEquals($previous, $payload)) return null;
        return ContentDraft::create([
            'hotel_id' => $hotel->id,
            'proposed_by_user_id' => $user?->id,
            'subject_type' => 'room',
            'subject_id' => $room?->id ?? 0,
            'action' => $room ? 'update' : 'create',
            'payload_json' => $payload,
            'previous_json' => $previous,
            'status' => 'pending',
        ]);
    }

    public function proposeAmenities(\App\Models\Hotel $hotel, array $amenityIds, ?User $user = null): ?ContentDraft
    {
        $current = $hotel->amenities()->pluck('amenities.id')->sort()->values()->all();
        $proposed = collect($amenityIds)->map(fn ($i) => (int) $i)->sort()->values()->all();
        if ($current == $proposed) return null;
        return ContentDraft::create([
            'hotel_id' => $hotel->id,
            'proposed_by_user_id' => $user?->id,
            'subject_type' => 'hotel_amenities',
            'subject_id' => 0,
            'action' => 'update',
            'payload_json' => ['amenities' => $proposed],
            'previous_json' => ['amenities' => $current],
            'status' => 'pending',
        ]);
    }

    public function proposeGallery(\App\Models\Hotel $hotel, array $newGallery, ?User $user = null): ?ContentDraft
    {
        // Comparamos contra la galeria publicada del plan ACTIVO del hotel (no premium fijo),
        // si el plan es basic comparamos con basic; si premium con premium; si demo (none),
        // con premium (que es lo que ve en /).
        $plan = $hotel->plan_activo === 'basic' ? 'basic' : 'premium';
        $content = HotelContent::where(['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $hotel->idioma_default ?? 'es'])->first();
        $current = $content && is_array($content->galeria_fotos) ? $content->galeria_fotos : [];
        // Normalizamos para comparar: solo los paths, sin claves extra
        $norm = fn ($arr) => array_map(fn ($i) => is_array($i) ? ($i['path'] ?? null) : $i, $arr);
        if ($norm(array_values($current)) === $norm(array_values($newGallery))) return null;
        return ContentDraft::create([
            'hotel_id' => $hotel->id,
            'proposed_by_user_id' => $user?->id,
            'subject_type' => 'hotel_gallery',
            'subject_id' => 0,
            'action' => 'update',
            'payload_json' => ['gallery' => array_values($newGallery)],
            'previous_json' => ['gallery' => array_values($current)],
            'status' => 'pending',
        ]);
    }

    public function proposeRestaurant(\App\Models\Hotel $hotel, ?array $restaurantInfo, ?User $user = null): ?ContentDraft
    {
        $content = HotelContent::where(['hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $hotel->idioma_default ?? 'es'])->first();
        $current = $content?->restaurant_info ?? null;
        if ($current == $restaurantInfo) return null;
        return ContentDraft::create([
            'hotel_id' => $hotel->id,
            'proposed_by_user_id' => $user?->id,
            'subject_type' => 'hotel_restaurant',
            'subject_id' => 0,
            'action' => 'update',
            'payload_json' => ['restaurant' => $restaurantInfo],
            'previous_json' => ['restaurant' => $current],
            'status' => 'pending',
        ]);
    }

    /**
     * Aprueba un draft pendiente: aplica los cambios al modelo real.
     * Si es un hotel_content, dispara también la cola de traducción a otros idiomas.
     */
    public function approve(ContentDraft $draft, Admin $admin): bool
    {
        if ($draft->status !== 'pending') {
            return false;
        }

        return DB::transaction(function () use ($draft, $admin) {
            $payload = $draft->payload_json ?? [];

            switch ($draft->subject_type) {
                case 'hotel_content':
                    $plan = $payload['_plan'] ?? 'premium';
                    $idioma = $payload['_idioma'] ?? 'es';
                    unset($payload['_plan'], $payload['_idioma']);

                    $content = HotelContent::updateOrCreate(
                        ['hotel_id' => $draft->hotel_id, 'plan' => $plan, 'idioma' => $idioma],
                        $payload
                    );

                    // Si se editó el premium en el idioma default del hotel, encolar traducciones
                    $hotel = Hotel::find($draft->hotel_id);
                    if ($hotel && $plan === 'premium' && $idioma === ($hotel->idioma_default ?? 'es')) {
                        $this->translations->enqueueHotelContent($hotel, $plan, $idioma);
                    }
                    break;

                case 'hotel':
                    $hotel = Hotel::find($draft->hotel_id);
                    if ($hotel) $hotel->update($payload);
                    break;

                case 'room':
                    $hotel = Hotel::find($draft->hotel_id);
                    if (! $hotel) break;
                    $translations = $payload['_translations'] ?? [];
                    unset($payload['_translations']);

                    if ($draft->subject_id) {
                        $room = \App\Models\Room::find($draft->subject_id);
                        if ($room) $room->update($payload);
                    } else {
                        $room = \App\Models\Room::create(array_merge($payload, [
                            'hotel_id' => $hotel->id,
                        ]));
                    }

                    if ($room && is_array($translations)) {
                        foreach ($translations as $loc => $tr) {
                            if (! is_array($tr) || empty(trim((string) ($tr['nombre'] ?? '')))) continue;
                            \App\Models\RoomTranslation::updateOrCreate(
                                ['room_id' => $room->id, 'idioma' => $loc],
                                [
                                    'nombre' => $tr['nombre'],
                                    'subtitulo' => $tr['subtitulo'] ?? null,
                                    'descripcion_html' => $tr['descripcion_html'] ?? null,
                                ]
                            );
                        }
                    }
                    break;

                case 'hotel_amenities':
                    $hotel = Hotel::find($draft->hotel_id);
                    if (! $hotel) break;
                    $ids = $payload['amenities'] ?? [];
                    $sync = [];
                    $i = 10;
                    foreach ($ids as $id) {
                        $sync[(int) $id] = ['disponible' => true, 'orden' => $i];
                        $i += 10;
                    }
                    $hotel->amenities()->sync($sync);
                    break;

                case 'hotel_gallery':
                    $hotel = Hotel::find($draft->hotel_id);
                    if (! $hotel) break;
                    $gallery = $payload['gallery'] ?? [];
                    // Aplicar a TODOS los idiomas habilitados del premium + limitar a 5 en basic
                    $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
                        ? $hotel->languages_enabled
                        : [$hotel->idioma_default ?? 'es'];
                    foreach ($enabled as $loc) {
                        HotelContent::where(['hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $loc])
                            ->update(['galeria_fotos' => $gallery]);
                        HotelContent::where(['hotel_id' => $hotel->id, 'plan' => 'basic', 'idioma' => $loc])
                            ->update(['galeria_fotos' => array_slice($gallery, 0, 5)]);
                    }
                    // Limpiamos el buffer de galeria pendiente del hotel (ya aplicado).
                    $hotel->update(['pending_gallery' => null]);
                    break;

                case 'hotel_restaurant':
                    $hotel = Hotel::find($draft->hotel_id);
                    if (! $hotel) break;
                    $info = $payload['restaurant'] ?? null;
                    $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
                        ? $hotel->languages_enabled
                        : [$hotel->idioma_default ?? 'es'];
                    foreach ($enabled as $loc) {
                        HotelContent::where(['hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $loc])
                            ->update(['restaurant_info' => $info]);
                    }
                    break;
            }

            $draft->update([
                'status' => 'approved',
                'reviewed_by_admin_id' => $admin->id,
                'reviewed_at' => now(),
            ]);

            AuditService::log('draft.approved', $draft->hotel_id, datosNuevos: [
                'draft_id' => $draft->id,
                'type' => $draft->subject_type,
            ]);

            $this->notifyOwnerDecision($draft, 'approved', null);

            return true;
        });
    }

    public function reject(ContentDraft $draft, Admin $admin, ?string $reason = null): bool
    {
        if ($draft->status !== 'pending') return false;

        $draft->update([
            'status' => 'rejected',
            'reviewed_by_admin_id' => $admin->id,
            'reviewed_at' => now(),
            'rejection_reason' => $reason,
        ]);

        AuditService::log('draft.rejected', $draft->hotel_id, datosNuevos: [
            'draft_id' => $draft->id,
            'reason' => $reason,
        ]);

        $this->notifyOwnerDecision($draft, 'rejected', $reason);

        return true;
    }

    /**
     * Notifica al admin (Javier) que hay un nuevo draft pendiente.
     * Llamado desde Observer al crear ContentDraft.
     *
     * Usa la Mailable DraftPendingAdminMail con el layout bonito comun.
     */
    public function notifyAdminNewDraft(ContentDraft $draft): void
    {
        $adminEmail = (string) config('roomlyz.superadmin_email', 'javier@roomlyz.com');
        if (! $adminEmail) {
            return;
        }

        // Cuenta cuantos drafts pendientes tiene este hotel para mostrarlo
        // en el email (util para que el admin sepa que puede aprobar en lote).
        $pendingCount = ContentDraft::where('hotel_id', $draft->hotel_id)
            ->where('status', 'pending')
            ->count();

        try {
            Mail::to($adminEmail)->send(new DraftPendingAdminMail($draft, $pendingCount));
        } catch (\Throwable $e) {
            Log::warning('Notify admin draft failed', ['err' => $e->getMessage()]);
        }
    }

    /**
     * Notifica al owner que su draft fue aprobado/rechazado.
     * - In-app notification (UserNotification).
     * - Email con layout bonito (Mailable DraftDecisionOwnerMail) en su idioma.
     */
    private function notifyOwnerDecision(ContentDraft $draft, string $decision, ?string $reason): void
    {
        $owner = $draft->proposedByUser;
        if (! $owner) {
            return;
        }

        // Notificación in-app
        \App\Models\UserNotification::create([
            'user_id' => $owner->id,
            'type' => 'draft_'.$decision,
            'title' => $decision === 'approved' ? '✓ Tu cambio se ha publicado' : 'Tu cambio no fue aprobado',
            'body' => $decision === 'approved'
                ? 'El cambio que propusiste para '.$draft->hotel->nombre.' ya está online.'
                : ('Hemos revisado tu propuesta y no pudimos publicarla.'.($reason ? ' Motivo: '.$reason : '')),
            'action_url' => null,
        ]);

        if (! $owner->email) {
            return;
        }

        try {
            Mail::to($owner->email)->send(new DraftDecisionOwnerMail($draft, $owner, $decision, $reason));
        } catch (\Throwable $e) {
            Log::warning('Notify owner decision failed', ['err' => $e->getMessage()]);
        }
    }

    /** Comparación shallow ignorando whitespace en strings. */
    private function shallowEquals(array $a, array $b): bool
    {
        $a = array_intersect_key($a, $b);
        foreach ($a as $k => $v) {
            $av = is_string($v) ? trim($v) : $v;
            $bv = is_string($b[$k] ?? null) ? trim($b[$k]) : ($b[$k] ?? null);
            if ($av != $bv) return false;
        }
        return true;
    }
}
