<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresentationEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'presentation_attempt_id',
        'evaluated_by',
        'prompt',
        'feedback',
        'score',
        'criteria_scores',
    ];

    protected $casts = [
        'criteria_scores' => 'array',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(PresentationAttempt::class, 'presentation_attempt_id');
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }
}
