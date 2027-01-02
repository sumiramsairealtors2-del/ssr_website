<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerApplication extends Model
{
    protected $table = 'career_applications';

    protected $fillable = [
        'career_id',
        'name',
        'email',
        'phone',
        'cv_path',
    ];

    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class);
    }
}
