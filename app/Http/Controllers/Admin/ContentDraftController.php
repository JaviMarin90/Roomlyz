<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentDraft;
use App\Models\Hotel;
use App\Services\DraftService;
use Illuminate\Http\Request;

class ContentDraftController extends Controller
{
    public function __construct(private DraftService $drafts)
    {
    }

    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');
        if (! in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $status = 'pending';
        }

        // OJO: Hotel usa getRouteKeyName()='uuid', así que necesitamos uuid
        // en el select del eager-load para que route('...', $hotel) funcione.
        // Sin uuid, la vista al renderizar el botón "Aprobar todo" peta con
        // UrlGenerationException -> 500.
        $drafts = ContentDraft::query()
            ->with([
                'hotel:id,uuid,nombre,slug,dominio_demo,dominio_custom',
                'proposedByUser:id,nombre,email',
            ])
            ->where('status', $status)
            ->orderByDesc('created_at')
            ->get();

        // Agrupamos por hotel para mostrar la lista en bloques con un boton
        // "Aprobar todos" por hotel. Mas eficiente cuando un cliente envia
        // varios cambios a la vez (telefono + hero + descripcion + galeria).
        $grouped = $drafts->groupBy('hotel_id')->map(function ($items) {
            $first = $items->first();
            return [
                'hotel' => $first->hotel,
                'count' => $items->count(),
                'latest_at' => $items->max('created_at'),
                'items' => $items->sortByDesc('created_at')->values(),
            ];
        })->sortByDesc('latest_at')->values();

        $pendingCount = ContentDraft::where('status', 'pending')->count();

        return view('admin.drafts.index', [
            'grouped' => $grouped,
            'pendingCount' => $pendingCount,
            'status' => $status,
        ]);
    }

    /**
     * Aprueba TODOS los drafts pendientes de un hotel en una sola accion.
     * Util cuando un cliente envia varios cambios juntos.
     */
    public function approveAllForHotel(Hotel $hotel)
    {
        $admin = auth('admin')->user();

        $pending = ContentDraft::where('hotel_id', $hotel->id)
            ->where('status', 'pending')
            ->orderBy('created_at') // los mas antiguos primero (orden de propuesta)
            ->get();

        $approved = 0;
        $skipped = 0;
        foreach ($pending as $draft) {
            if ($this->drafts->approve($draft, $admin)) {
                $approved++;
            } else {
                $skipped++;
            }
        }

        $msg = "✓ Aprobados {$approved} cambio(s) de «{$hotel->nombre}».";
        if ($skipped > 0) {
            $msg .= " ({$skipped} ya estaban procesados)";
        }

        return redirect()->route('admin.drafts.index')->with('flash_success', $msg);
    }

    public function show(ContentDraft $draft)
    {
        $draft->load(['hotel', 'proposedByUser']);

        return view('admin.drafts.show', [
            'draft' => $draft,
        ]);
    }

    public function approve(ContentDraft $draft)
    {
        $admin = auth('admin')->user();
        $ok = $this->drafts->approve($draft, $admin);

        return redirect()->route('admin.drafts.index')
            ->with('flash_success', $ok ? 'Cambio aprobado y publicado. Las traducciones a otros idiomas se generarán automáticamente.' : 'No se pudo aprobar (¿ya estaba procesado?).');
    }

    public function reject(Request $request, ContentDraft $draft)
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);
        $admin = auth('admin')->user();
        $this->drafts->reject($draft, $admin, $data['reason'] ?? null);

        return redirect()->route('admin.drafts.index')->with('flash_success', 'Cambio rechazado.');
    }
}
