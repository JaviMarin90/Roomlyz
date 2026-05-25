<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\ContentDraft;
use Illuminate\Http\Request;

/**
 * Selección de idiomas en los que se publica la web del hotel.
 *
 * Plan Basic: máximo 2 idiomas.
 * Plan Premium: hasta 7 idiomas (todos los soportados).
 *
 * El cambio se hace por draft (requiere aprobación admin).
 */
class LanguagesController extends Controller
{
    public function edit(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $maxLangs = $hotel->plan_activo === 'basic' ? 2 : 7;
        $allLocales = config('roomlyz.locales');
        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];

        return view('hotel.languages.edit', [
            'hotel' => $hotel,
            'maxLangs' => $maxLangs,
            'allLocales' => $allLocales,
            'enabled' => $enabled,
        ]);
    }

    public function update(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $user = $request->user('hotel');
        $maxLangs = $hotel->plan_activo === 'basic' ? 2 : 7;
        $available = array_keys(config('roomlyz.locales'));

        $data = $request->validate([
            'languages' => ['required', 'array', 'min:1', 'max:'.$maxLangs],
            'languages.*' => ['string', 'in:'.implode(',', $available)],
            'idioma_default' => ['required', 'string', 'in:'.implode(',', $available)],
        ]);

        $langs = array_values(array_unique($data['languages']));
        $default = $data['idioma_default'];

        // El idioma default DEBE estar entre los seleccionados
        if (! in_array($default, $langs, true)) {
            return back()->withErrors(['idioma_default' => 'El idioma principal debe estar entre los seleccionados.']);
        }

        // Crear draft con cambios
        $payload = [
            'languages_enabled' => $langs,
            'idioma_default' => $default,
        ];
        $previous = [
            'languages_enabled' => $hotel->languages_enabled,
            'idioma_default' => $hotel->idioma_default,
        ];

        if ($previous == $payload) {
            return back()->with('flash_success', 'No detectamos cambios.');
        }

        ContentDraft::create([
            'hotel_id' => $hotel->id,
            'proposed_by_user_id' => $user->id,
            'subject_type' => 'hotel',
            'subject_id' => $hotel->id,
            'action' => 'update',
            'payload_json' => $payload,
            'previous_json' => $previous,
            'status' => 'pending',
        ]);

        return redirect()->route('hotel.languages.edit')
            ->with('flash_success', 'Cambios de idiomas enviados para aprobación.');
    }
}
