<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'user_type' => ['nullable', Rule::in(['admin', 'hotel_user', 'system', 'guest'])],
            'hotel_id' => ['nullable', 'integer', 'exists:hotels,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = AuditLog::query();

        if (! empty($validated['q'])) {
            $search = $validated['q'];
            $query->where(function ($q) use ($search) {
                $q->where('accion', 'LIKE', '%'.$search.'%')
                  ->orWhere('ip', 'LIKE', '%'.$search.'%');
            });
        }

        if (! empty($validated['user_type'])) {
            $query->where('user_type', $validated['user_type']);
        }

        if (! empty($validated['hotel_id'])) {
            $query->where('hotel_id', $validated['hotel_id']);
        }

        if (! empty($validated['from'])) {
            $query->where('created_at', '>=', $validated['from'].' 00:00:00');
        }

        if (! empty($validated['to'])) {
            $query->where('created_at', '<=', $validated['to'].' 23:59:59');
        }

        $logs = $query->orderByDesc('created_at')
            ->paginate(40)
            ->withQueryString();

        // Hoteles para el filtro
        $hotels = Hotel::query()
            ->select(['id', 'nombre', 'slug'])
            ->orderBy('nombre')
            ->get();

        return view('admin.audit.index', [
            'logs' => $logs,
            'hotels' => $hotels,
            'filters' => array_merge([
                'q' => null,
                'user_type' => null,
                'hotel_id' => null,
                'from' => null,
                'to' => null,
            ], $validated),
        ]);
    }
}
