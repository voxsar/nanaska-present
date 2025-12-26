<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\PresentationAttempt;
use App\Models\PresentationEvaluation;

class Presentation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'file_path',
        'video_path',
        'audio_path',
        'status',
    ];

    /**
     * Get the evaluation for the presentation.
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(PresentationAttempt::class);
    }

	//many through
    public function evaluations(): HasManyThrough
    {
        return $this->hasManyThrough(PresentationEvaluation::class, PresentationAttempt::class);
    }
}
