<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $fillable = [
        'instructor_id', 'code', 'title', 'category', 'summary',
        'description', 'credits', 'level', 'learning_outcomes',
    ];

    protected function casts(): array
    {
        return ['credits' => 'integer', 'learning_outcomes' => 'array'];
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }
}
