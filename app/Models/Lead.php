<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    protected $fillable = [
        'engineer_id',
        'name',
        'email',
        'mobile_number',
        'address',
        'project_type',
        'status',
        'source',
        'budget_estimate',
        'notes',
        'next_follow_up_date',
    ];

    protected function casts(): array
    {
        return [
            'budget_estimate' => 'decimal:2',
            'next_follow_up_date' => 'date',
        ];
    }

    public function engineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function callUpdates(): HasMany
    {
        return $this->hasMany(LeadCallUpdate::class)->latest('update_date')->latest();
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(LeadQuotation::class)->latest('quotation_date')->latest();
    }
}
