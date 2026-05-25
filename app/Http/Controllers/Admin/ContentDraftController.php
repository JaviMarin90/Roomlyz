<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentDraft;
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

        $drafts = ContentDraft::query()
            ->with(['hotel:id,nombre,slug,dominio_demo,dominio_custom', 'proposedByUser:id,nombre,email'])
            ->where('status', $status)
            ->orderByDesc('created_at')
            ->paginate(20);

        $pendingCount = ContentDraft::where('status', 'pending')->count();

        return view('admin.drafts.index', [
            'drafts' => $drafts,
            'pendingCount' => $pendingCount,
            'status' => $status,
        ]);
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
