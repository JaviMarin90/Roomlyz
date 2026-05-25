<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentDraft extends Model
{
    protected $fillable = [
        'hotel_id', 'proposed_by_user_id', 'proposed_by_admin_id',
        'subject_type', 'subject_id', 'action',
        'payload_json', 'previous_json',
        'status', 'reviewed_by_admin_id', 'reviewed_at', 'rejection_reason',
    ];

    protected $casts = [
        'payload_json' => 'array',
        'previous_json' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function proposedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposed_by_user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by_admin_id');
    }
}
