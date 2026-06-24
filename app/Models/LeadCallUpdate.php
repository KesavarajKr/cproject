<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadCallUpdate extends Model
{
    protected $fillable = [
        'lead_id',
        'engineer_id',
        'update_date',
        'contact_mode',
        'summary',
        'outcome',
        'next_follow_up_date',
    ];

    protected function casts(): array
    {
        return [
            'update_date' => 'date',
            'next_follow_up_date' => 'date',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function engineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }
}
