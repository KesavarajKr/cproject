<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vendor extends Model
{
    protected $fillable = [
        'engineer_id',
        'vendor_name',
        'company_name',
        'mobile_number',
        'address',
        'status',
        'products',
    ];

    protected function casts(): array
    {
        return [
            'products' => 'array',
        ];
    }

    public function engineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }
}
