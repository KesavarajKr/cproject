<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectExpense extends Model
{
    protected $fillable = [
        'project_id',
        'expense_date',
        'description',
        'amount',
        'attachment_name',
        'attachment_path',
        'attachment_type',
        'attachment_size',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function hasAttachment(): bool
    {
        return filled($this->attachment_path);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
