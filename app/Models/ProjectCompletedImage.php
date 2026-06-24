<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectCompletedImage extends Model
{
    protected $fillable = [
        'project_id',
        'stage_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(ProjectCompletedImageStage::class, 'stage_id');
    }
}
