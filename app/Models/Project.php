<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'client_id',
        'engineer_id',
        'name',
        'project_code',
        'status',
        'location',
        'state',
        'city',
        'area_sqft',
        'construction_sqft',
        'project_type',
        'construction_stage',
        'floors',
        'soil_type',
        'budget',
        'start_date',
        'end_date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'area_sqft' => 'decimal:2',
            'construction_sqft' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function engineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function drawings(): HasMany
    {
        return $this->hasMany(ProjectDrawing::class)->latest();
    }

    public function estimates(): HasMany
    {
        return $this->hasMany(ProjectEstimate::class)->latest();
    }

    public function completedImageStages(): HasMany
    {
        return $this->hasMany(ProjectCompletedImageStage::class)->latest();
    }

    public function completedImages(): HasMany
    {
        return $this->hasMany(ProjectCompletedImage::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ProjectPayment::class)->latest('payment_date')->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class)->latest();
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(ProjectExpense::class)->latest('expense_date')->latest();
    }

    public function materials(): HasMany
    {
        return $this->hasMany(ProjectMaterial::class)->latest('purchase_date')->latest();
    }
}
