<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $fillable = [
        'topic_id',
        'order',
        'title',
        'type',
        'duration_minutes',
        'content',
        'blocks',
        'video_url',
    ];

    protected $casts = [
        'blocks' => 'array',
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}
