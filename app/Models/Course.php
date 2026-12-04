<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Course extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'level',
        'instructor_name',
        'description',
        'duration_hours',
        'is_published',
    ];

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class)->orderBy('order');
    }

    public function materials(): HasManyThrough
    {
        return $this->hasManyThrough(Material::class, Topic::class);
    }
}
