<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Career extends Model
{
    protected $table = 'careers';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'location',
        'salary',
        'featured_image',
        'content',
        'meta_title',
        'meta_description',
        'canonical_url',
        'tags',
        'schema_json',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function applications(): HasMany
{
    return $this->hasMany(CareerApplication::class);
}
}