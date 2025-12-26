<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\PresentationEvaluation;

class PresentationAttempt extends Model
{
    use HasFactory;

	protected $fillable = [
		'video_path',
		'audio_path',
		'transcript',
		'visual_analysis',
		'presentation_id',
		'user_id',
	];

	public function presentation()
	{
		return $this->belongsTo(Presentation::class);
	}

    /**
     * Get the user that owns the presentation.
     */
	public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

	public function evaluations(): HasMany
	{
		return $this->hasMany(PresentationEvaluation::class);
	}
}
